<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'code' => 'PRD-ORDER',
            'name' => 'Mac Test',
            'category' => 'mac',
            'price' => 250000,
            'stock' => 3,
            'status' => 'active',
            'specifications' => [['name' => 'Dung lượng', 'value' => '256GB']],
            'colors' => [['name' => 'Silver', 'hex' => '#cccccc']],
            'images' => [],
        ], $attributes));
    }

    private function order(array $item = []): array
    {
        return [
            'request_id' => (string) Str::uuid(),
            'customer_name' => 'Test Customer',
            'customer_phone' => '0912345678',
            'delivery_method' => 'delivery',
            'address' => 'Test address',
            'city' => 'Hanoi',
            'coupon_code' => 'TOPZONE',
            'items' => [array_merge([
                'product_id' => 'PRD-ORDER',
                'quantity' => 2,
                'storage' => '256GB',
                'color' => 'Silver',
                'unit_price' => 250000,
            ], $item)],
        ];
    }

    public function test_order_is_persisted_with_server_prices_and_stock_is_deducted_once(): void
    {
        $this->product();
        $request = $this->order();

        $response = $this->postJson('/api/orders', $request)->assertCreated()
            ->assertJsonPath('total', 400000)
            ->assertJsonPath('status', 'pending');
        $this->assertDatabaseHas('store_orders', [
            'customer_name' => 'Test Customer',
            'customer_email' => null,
            'subtotal' => 500000,
            'discount' => 100000,
            'total' => 400000,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('san_pham', ['ma_hang_hoa' => 'PRD-ORDER', 'so_luong_trong_kho' => 1]);

        $this->postJson('/api/orders', $request)->assertCreated()
            ->assertJsonPath('order_number', $response->json('order_number'));
        $this->assertDatabaseCount('store_orders', 1);
        $this->assertDatabaseHas('san_pham', ['ma_hang_hoa' => 'PRD-ORDER', 'so_luong_trong_kho' => 1]);

        $request['customer_name'] = 'Changed Customer';
        $this->postJson('/api/orders', $request)->assertUnprocessable();
    }

    public function test_email_is_optional_and_validated_when_provided(): void
    {
        $this->product();
        $request = $this->order(['quantity' => 1]);
        $request['customer_email'] = 'customer@example.com';

        $this->postJson('/api/orders', $request)->assertCreated();
        $this->assertDatabaseHas('store_orders', ['customer_email' => 'customer@example.com']);

        $request['customer_email'] = 'another@example.com';
        $this->postJson('/api/orders', $request)->assertUnprocessable();
        $request['request_id'] = (string) Str::uuid();
        $request['customer_email'] = 'invalid-email';
        $this->postJson('/api/orders', $request)->assertUnprocessable()
            ->assertJsonValidationErrors('customer_email');
        $this->assertDatabaseCount('store_orders', 1);
        $this->assertDatabaseHas('san_pham', ['ma_hang_hoa' => 'PRD-ORDER', 'so_luong_trong_kho' => 2]);
    }

    public function test_order_rejects_stale_price_variant_and_unavailable_products(): void
    {
        $product = $this->product();
        foreach ([
            ['unit_price' => 1],
            ['storage' => '512GB'],
            ['color' => 'Black'],
            ['quantity' => 4],
            ['product_id' => 'MISSING'],
        ] as $item) {
            $this->postJson('/api/orders', $this->order($item))->assertUnprocessable();
        }
        $product->status = 'hidden';
        $product->save();
        $this->postJson('/api/orders', $this->order())->assertUnprocessable();
        $this->assertDatabaseCount('store_orders', 0);
        $this->assertDatabaseHas('san_pham', ['ma_hang_hoa' => 'PRD-ORDER', 'so_luong_trong_kho' => 3]);
    }

    public function test_combined_variants_cannot_exceed_stock(): void
    {
        $this->product();
        $order = $this->order();
        $order['items'][] = $order['items'][0];
        $this->postJson('/api/orders', $order)->assertUnprocessable();
        $this->assertDatabaseCount('store_orders', 0);
        $this->assertDatabaseHas('san_pham', ['ma_hang_hoa' => 'PRD-ORDER', 'so_luong_trong_kho' => 3]);
    }

    public function test_admin_order_list_shows_saved_customer_and_order_details(): void
    {
        $this->withoutVite();
        $this->product();
        $order = $this->order();
        $order['customer_email'] = 'customer@example.com';
        $this->postJson('/api/orders', $order)->assertCreated();

        $this->get(route('admin.cart'))
            ->assertOk()
            ->assertSee('Test Customer')
            ->assertSee('0912345678')
            ->assertSee('customer@example.com')
            ->assertSee('Test address, Hanoi')
            ->assertSee('Mac Test (x2)')
            ->assertSee('2 sản phẩm')
            ->assertSee('400.000 ₫')
            ->assertSee('Chờ xác nhận')
            ->assertSee('Chưa ghi nhận')
            ->assertSee('#TZ1')
            ->assertSee(route('admin.cart.show', 1));
    }

    public function test_admin_can_view_a_saved_invoice_and_missing_orders_return_404(): void
    {
        $this->withoutVite();
        $this->product();
        $order = $this->order();
        $order['customer_email'] = 'customer@example.com';
        $this->postJson('/api/orders', $order)->assertCreated();

        $this->get(route('admin.cart.show', 1))
            ->assertOk()
            ->assertSee('HOÁ ĐƠN #TZ1')
            ->assertSee('Test Customer')
            ->assertSee('0912345678')
            ->assertSee('customer@example.com')
            ->assertSee('Test address, Hanoi')
            ->assertSee('Mac Test')
            ->assertSee('256GB · Silver')
            ->assertSee('250.000 ₫')
            ->assertSee('500.000 ₫')
            ->assertSee('100.000 ₫')
            ->assertSee('400.000 ₫')
            ->assertSee('2 sản phẩm')
            ->assertSee('Chờ xác nhận')
            ->assertSee('Chưa ghi nhận')
            ->assertSee(route('admin.cart'));

        $this->get(route('admin.cart.show', 999))->assertNotFound();
        $this->get('/admin/cart/not-an-order')->assertNotFound();
    }

    public function test_admin_invoice_shows_when_customer_email_is_missing(): void
    {
        $this->withoutVite();
        $this->product();
        $this->postJson('/api/orders', $this->order())->assertCreated();

        $this->get(route('admin.cart.show', 1))
            ->assertOk()
            ->assertSee('Chưa cung cấp');
    }

    public function test_admin_order_list_displays_an_empty_state(): void
    {
        $this->withoutVite();

        $this->get(route('admin.cart'))
            ->assertOk()
            ->assertSee('Chưa có đơn hàng nào.');
    }
}
