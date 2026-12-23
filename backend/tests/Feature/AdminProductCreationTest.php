<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductCreationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('the_loai', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 30)->unique();
            $table->string('name', 100);
            $table->timestamps();
        });

        DB::table('the_loai')->insert([
            ['slug' => 'iphone', 'name' => 'Iphone'],
            ['slug' => 'ipad', 'name' => 'Ipad'],
            ['slug' => 'mac', 'name' => 'Mac'],
            ['slug' => 'watch', 'name' => 'Watch'],
            ['slug' => 'tai_nghe_loa', 'name' => 'Tai nghe - Loa'],
            ['slug' => 'phu_kien', 'name' => 'Phụ kiện'],
        ]);
    }

    public function test_category_options_come_from_database_and_keep_the_selected_value(): void
    {
        DB::table('the_loai')->where('slug', 'iphone')->update(['name' => 'Điện thoại']);
        DB::table('the_loai')->insert(['slug' => 'other', 'name' => 'Khác']);

        $this->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Điện thoại')
            ->assertSee('Tai nghe - Loa')
            ->assertSee('value="other"  disabled', false)
            ->assertSee('Khác (chưa được hỗ trợ)');

        $this->post(route('admin.products.store'), [
            'name' => 'Tai nghe',
            'category' => 'headphone',
            'price' => '100',
            'stock' => '1',
            'status' => 'draft',
        ])->assertRedirect(route('admin.products'));

        $this->assertDatabaseHas('san_pham', ['ten_hang_hoa' => 'Tai nghe', 'the_loai' => 'tai_nghe_loa']);
        $product = Product::query()->firstOrFail();
        $this->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('value="headphone" selected', false);

        $this->withSession(['_old_input' => ['category' => 'accessories']])
            ->get(route('admin.products.edit', $product))
            ->assertSee('value="accessories" selected', false);
    }

    public function test_admin_can_create_product_and_see_it_in_the_database_backed_list(): void
    {
        Storage::fake('public');

        $response = $this->post(route('admin.products.store'), [
            'name' => 'Nova Phone X Pro',
            'category' => 'iphone',
            'price' => '1299.99',
            'stock' => '12',
            'status' => 'active',
            'ngay_nhap_hang' => '2026-12-01',
            'ngay_xuat_hang' => '2026-12-10',
            'specification_names' => ['Storage'],
            'specification_values' => ['256 GB'],
            'colors' => json_encode([['name' => 'Midnight', 'hex' => '#101010']]),
            'description' => '<p>Premium phone</p><img src="__DESCRIPTION_MEDIA_0__" onerror="alert(1)"><script>alert(1)</script>',
            'images' => [$this->fakePng('product.png')],
            'description_media' => [$this->fakePng('description.png')],
        ]);

        $response->assertRedirect(route('admin.products'));
        $this->assertDatabaseHas('san_pham', [
            'ma_hang_hoa' => 'PRD-000001',
            'ten_hang_hoa' => 'Nova Phone X Pro',
            'the_loai' => 'iphone',
            'gia_ca' => '1299.99',
            'so_luong_trong_kho' => 12,
            'status' => 'active',
            'ngay_nhap_hang' => '2026-12-01',
            'ngay_xuat_hang' => '2026-12-10',
        ]);

        $product = Product::query()->firstOrFail();
        $this->assertSame([['name' => 'Storage', 'value' => '256 GB']], $product->specifications);
        $this->assertSame([['name' => 'Midnight', 'hex' => '#101010']], $product->colors);
        $this->assertStringContainsString('/storage/products/descriptions/', $product->description);
        $this->assertStringNotContainsString('onerror', $product->description);
        $this->assertStringNotContainsString('<script', $product->description);

        foreach ($product->images as $imageUrl) {
            Storage::disk('public')->assertExists($this->storagePathFromUrl($imageUrl));
        }
        Storage::disk('public')->assertExists($this->storagePathFromUrl($this->descriptionMediaUrl($product->description)));

        $this->get(route('admin.products'))
            ->assertOk()
            ->assertSee('Nova Phone X Pro')
            ->assertSee('PRD-000001')
            ->assertSee('iPhone')
            ->assertSee('2026-12-01')
            ->assertSee('2026-12-10');
    }

    public function test_admin_can_edit_a_product_with_its_existing_values_and_save_changes(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/images/existing.png', 'existing image');
        Storage::disk('public')->put('products/descriptions/existing.png', 'existing description image');
        $imageUrl = url('storage/products/images/existing.png');
        $descriptionMediaUrl = url('storage/products/descriptions/existing.png');

        $product = Product::create([
            'code' => 'PRD-000001',
            'name' => 'Old phone',
            'category' => 'iphone',
            'price' => '999.00',
            'stock' => 4,
            'status' => 'draft',
            'ngay_nhap_hang' => '2026-12-02',
            'ngay_xuat_hang' => '2026-12-12',
            'description' => '<p>Old description</p><img src="'.$descriptionMediaUrl.'">',
            'specifications' => [['name' => 'Storage', 'value' => '128 GB']],
            'colors' => [['name' => 'Black', 'hex' => '#000000']],
            'images' => [$imageUrl],
        ]);

        $this->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('value="Old phone"', false)
            ->assertSee('value="128 GB"', false)
            ->assertSee('Old description');

        $response = $this->put(route('admin.products.update', $product), [
            'name' => 'Updated phone',
            'category' => 'ipad',
            'price' => '1099.00',
            'stock' => '8',
            'status' => 'active',
            'ngay_nhap_hang' => '2026-12-03',
            'ngay_xuat_hang' => '2026-12-15',
            'specification_names' => ['Storage'],
            'specification_values' => ['256 GB'],
            'colors' => json_encode([['name' => 'Silver', 'hex' => '#cccccc']]),
            'description' => '<p>Updated description</p><img src="'.$descriptionMediaUrl.'">',
        ]);

        $response->assertRedirect(route('admin.products'));
        $product->refresh();
        $this->assertSame('Updated phone', $product->name);
        $this->assertSame('ipad', $product->category);
        $this->assertSame('1099.00', $product->price);
        $this->assertSame(8, $product->stock);
        $this->assertSame('active', $product->status);
        $this->assertSame('2026-12-03', $product->ngay_nhap_hang->format('Y-m-d'));
        $this->assertSame('2026-12-15', $product->ngay_xuat_hang->format('Y-m-d'));
        $this->assertSame([['name' => 'Storage', 'value' => '256 GB']], $product->specifications);
        $this->assertSame([['name' => 'Silver', 'hex' => '#cccccc']], $product->colors);
        $this->assertSame([$imageUrl], $product->images);
        $this->assertStringContainsString('Updated description', $product->description);
        $this->assertStringContainsString($descriptionMediaUrl, $product->description);
        Storage::disk('public')->assertExists('products/images/existing.png');

        $this->get(route('admin.products'))
            ->assertOk()
            ->assertSee('Updated phone')
            ->assertSee('iPad')
            ->assertSee(route('admin.products.edit', $product), false);
    }

    public function test_product_api_uses_the_san_pham_table_for_crud(): void
    {
        $response = $this->postJson('/api/products', [
            'name' => 'Nova Accessories',
            'category' => 'accessories',
            'price' => '49.99',
            'stock' => 7,
            'status' => 'active',
            'specifications' => [['name' => 'Material', 'value' => 'Aluminum']],
            'colors' => [['name' => 'Silver', 'hex' => '#cccccc']],
            'images' => ['https://example.test/product.png'],
        ]);

        $response->assertCreated()
            ->assertJsonPath('code', 'PRD-000001')
            ->assertJsonPath('category', 'accessories');

        $productCode = $response->json('id');
        $this->assertDatabaseHas('san_pham', [
            'ma_hang_hoa' => $productCode,
            'ten_hang_hoa' => 'Nova Accessories',
            'the_loai' => 'phu_kien',
            'gia_ca' => '49.99',
            'so_luong_trong_kho' => 7,
        ]);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Nova Accessories']);

        $this->putJson('/api/products/'.$productCode, ['name' => 'Updated Accessories'])
            ->assertOk()
            ->assertJsonPath('name', 'Updated Accessories');

        $this->deleteJson('/api/products/'.$productCode)->assertNoContent();
        $this->assertDatabaseMissing('san_pham', ['ma_hang_hoa' => $productCode]);
    }

    public function test_color_images_are_saved_per_color_and_can_be_changed(): void
    {
        Storage::fake('public');
        $fields = [
            'name' => 'Phone',
            'category' => 'iphone',
            'price' => '100',
            'stock' => '1',
            'status' => 'draft',
            'colors' => json_encode([
                ['name' => 'Black', 'hex' => '#000000'],
                ['name' => 'White', 'hex' => '#FFFFFF'],
            ]),
            'color_images' => [
                [$this->fakePng('black-1.png'), $this->fakePng('black-2.png')],
                [$this->fakePng('white.png')],
            ],
        ];

        $this->post(route('admin.products.store'), $fields)->assertRedirect(route('admin.products'));
        $product = Product::query()->firstOrFail();
        $colors = $product->colors;
        $this->assertCount(2, $colors[0]['images']);
        $this->assertCount(1, $colors[1]['images']);
        foreach (array_merge($colors[0]['images'], $colors[1]['images']) as $url) {
            Storage::disk('public')->assertExists($this->storagePathFromUrl($url));
        }

        $this->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee(str_replace('/', '\\/', $colors[0]['images'][0]));

        $fields['colors'] = json_encode([
            ['name' => 'White', 'hex' => '#FFFFFF', 'images' => $colors[1]['images']],
            ['name' => 'Black', 'hex' => '#000000', 'images' => [$colors[0]['images'][1]]],
        ]);
        $fields['color_images'] = [0 => [$this->fakePng('white-new.png')]];
        $this->put(route('admin.products.update', $product), $fields)->assertRedirect(route('admin.products'));
        $updated = $product->fresh()->colors;
        $this->assertSame($colors[1]['images'][0], $updated[0]['images'][0]);
        $this->assertCount(2, $updated[0]['images']);
        $this->assertSame([$colors[0]['images'][1]], $updated[1]['images']);
        Storage::disk('public')->assertExists($this->storagePathFromUrl($updated[0]['images'][1]));

        $fields['colors'] = json_encode([
            ['name' => 'White', 'hex' => '#FFFFFF', 'images' => array_fill(0, 20, $updated[0]['images'][0])],
        ]);
        $this->put(route('admin.products.update', $product), $fields)->assertSessionHasErrors('color_images');
        $this->assertSame($updated, $product->fresh()->colors);
    }

    public function test_color_images_reject_invalid_uploads_and_unrecognized_saved_urls(): void
    {
        Storage::fake('public');
        $fields = [
            'name' => 'Phone',
            'category' => 'iphone',
            'price' => '100',
            'stock' => '1',
            'status' => 'draft',
            'colors' => json_encode([['name' => 'Black', 'hex' => '#000000']]),
        ];

        $this->post(route('admin.products.store'), array_merge($fields, [
            'color_images' => [1 => [$this->fakePng('wrong-color.png')]],
        ]))->assertSessionHasErrors('color_images');
        $this->post(route('admin.products.store'), array_merge($fields, [
            'color_images' => [[UploadedFile::fake()->createWithContent('invalid.txt', 'not an image')]],
        ]))->assertSessionHasErrors('color_images.0.0');
        $this->post(route('admin.products.store'), array_merge($fields, [
            'color_images' => [array_fill(0, 21, $this->fakePng('too-many.png'))],
        ]))->assertSessionHasErrors('color_images.0');
        $this->post(route('admin.products.store'), array_merge($fields, [
            'colors' => json_encode([['name' => 'Black', 'hex' => '#000000', 'images' => ['https://example.test/image.png']]]),
        ]))->assertSessionHasErrors('colors');
        $this->assertDatabaseCount('san_pham', 0);
    }

    private function descriptionMediaUrl(string $description): string
    {
        preg_match('/src="[^"]*\/storage\/([^"]+)"/', $description, $matches);

        return '/storage/'.$matches[1];
    }

    private function fakePng(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/rXcAAAAASUVORK5CYII=')
        );
    }

    private function storagePathFromUrl(string $url): string
    {
        preg_match('/\/storage\/(.+)$/', $url, $matches);

        return $matches[1];
    }
}
