<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_product_is_available_in_the_public_catalog(): void
    {
        $this->post(route('admin.products.store'), [
            'name' => 'Mac Test',
            'category' => 'mac',
            'price' => '12345',
            'stock' => '3',
            'status' => 'active',
            'colors' => json_encode([['name' => 'Silver', 'hex' => '#cccccc']]),
            'specification_names' => ['Dung lượng'],
            'specification_values' => ['256GB'],
            'description' => '<p>Chi tiết thật</p>',
        ])->assertRedirect(route('admin.products'));

        $this->get(route('admin.products'))->assertOk()->assertSee('Mac Test')->assertSee('Mac');
        $id = Product::query()->firstOrFail()->id;
        $this->getJson('/api/catalog/products')->assertOk()->assertJsonCount(1)
            ->assertJsonPath('0.id', $id)->assertJsonPath('0.name', 'Mac Test')
            ->assertJsonPath('0.category', 'mac');
        $this->getJson('/api/catalog/products/'.$id)->assertOk()
            ->assertJsonPath('specifications.0.value', '256GB')
            ->assertJsonPath('colors.0.name', 'Silver')
            ->assertJsonPath('description', '<p>Chi tiết thật</p>');
    }

    public function test_catalog_excludes_inactive_products_and_sanitizes_legacy_descriptions(): void
    {
        foreach (['active', 'draft', 'hidden'] as $status) {
            Product::create([
                'code' => 'PRD-'.$status,
                'name' => $status,
                'category' => 'iphone',
                'price' => 100,
                'stock' => 1,
                'status' => $status,
                'description' => '<p onclick="alert(1)">Safe</p><script>alert(1)</script><img src="http://old-host/storage/products/descriptions/abc123.png">',
                'specifications' => [],
                'images' => ['http://old-host/storage/products/images/abc123.png'],
                'colors' => [['name' => 'Black', 'hex' => '#000000', 'images' => ['http://old-host/storage/products/colors/def456.png']]],
            ]);
        }

        $this->getJson('/api/catalog/products')->assertOk()->assertJsonCount(1)
            ->assertJsonPath('0.id', 'PRD-active')
            ->assertJsonPath('0.images.0', url('storage/products/images/abc123.png'))
            ->assertJsonPath('0.colors.0.images.0', url('storage/products/colors/def456.png'))
            ->assertJsonPath('0.description', '<p>Safe</p><img src="'.url('storage/products/descriptions/abc123.png').'" class="description-media" alt="Product description image">');
        $this->getJson('/api/catalog/products/PRD-draft')->assertNotFound();
        $this->getJson('/api/catalog/products/PRD-hidden')->assertNotFound();
        $this->getJson('/api/catalog/products/missing')->assertNotFound();
    }
}
