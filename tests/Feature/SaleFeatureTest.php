<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Tests\TestCase;

class SaleFeatureTest extends TestCase
{
    private function createAdmin(): User
    {
        $superRole = \App\Models\Role::updateOrCreate(['name' => 'Super Admin']);
        $user = User::factory()->create();
        $user->roles()->attach($superRole);
        return $user;
    }

    public function test_sale_product_save_and_storefront_display()
    {
        $admin = $this->createAdmin();
        $category = \App\Models\Category::firstOrCreate(['slug' => 'baby-care'], ['name' => 'Baby Care']);

        $product = Product::firstOrCreate(
            ['slug' => 'test-sale-product-a'],
            [
                'name' => 'Test Sale Product A',
                'category_id' => $category->id,
                'weekly_price' => 1250,
                'monthly_price' => 1250,
                'sale_price' => null,
                'stock' => 10,
                'low_stock_threshold' => 2,
                'status' => 'active',
                'description' => 'Test product description',
            ]
        );

        $res = $this->actingAs($admin)->put(route('admin.products.update', $product->id), [
            'name' => 'Test Sale Product A',
            'sku' => $product->sku,
            'category_id' => $category->id,
            'weekly_price' => 1250,
            'sale_price' => 990,
            'stock' => 10,
            'low_stock_threshold' => 2,
            'status' => 'active',
        ]);

        $res->assertRedirect(route('admin.products'));

        $product->refresh();
        $this->assertEquals(1250, $product->weekly_price);
        $this->assertEquals(990, $product->sale_price);

        // Storefront detail page verification
        $pdpRes = $this->get(route('bawany.product', $product->slug));
        $pdpRes->assertStatus(200);
        $pdpRes->assertSee('Rs 1,250');
        $pdpRes->assertSee('Rs 990');

        // Storefront category page verification
        $catRes = $this->get(route('bawany.babycare'));
        $catRes->assertStatus(200);
        $catRes->assertSee('SALE');
        $catRes->assertSee('Rs 1,250');
        $catRes->assertSee('Rs 990');
    }

    public function test_non_sale_product_display()
    {
        $admin = $this->createAdmin();
        $category = \App\Models\Category::firstOrCreate(['slug' => 'baby-care'], ['name' => 'Baby Care']);

        $product = Product::firstOrCreate(
            ['slug' => 'test-sale-product-b'],
            [
                'name' => 'Test Sale Product B',
                'category_id' => $category->id,
                'weekly_price' => 1250,
                'monthly_price' => 1250,
                'sale_price' => 990,
                'stock' => 10,
                'low_stock_threshold' => 2,
                'status' => 'active',
                'description' => 'Test product description',
            ]
        );

        $res = $this->actingAs($admin)->put(route('admin.products.update', $product->id), [
            'name' => 'Test Sale Product B',
            'sku' => $product->sku,
            'category_id' => $category->id,
            'weekly_price' => 1250,
            'sale_price' => '',
            'stock' => 10,
            'low_stock_threshold' => 2,
            'status' => 'active',
        ]);

        $res->assertRedirect(route('admin.products'));

        $product->refresh();
        $this->assertEquals(1250, $product->weekly_price);
        $this->assertNull($product->sale_price);
    }

    public function test_sale_price_validation_error()
    {
        $admin = $this->createAdmin();
        $category = \App\Models\Category::firstOrCreate(['slug' => 'baby-care'], ['name' => 'Baby Care']);

        $product = Product::firstOrCreate(
            ['slug' => 'test-sale-val-product'],
            [
                'name' => 'Test Sale Validation Product',
                'category_id' => $category->id,
                'weekly_price' => 1000,
                'monthly_price' => 1000,
                'sale_price' => null,
                'stock' => 10,
                'low_stock_threshold' => 2,
                'status' => 'active',
                'description' => 'Test product description',
            ]
        );

        $res = $this->actingAs($admin)->put(route('admin.products.update', $product->id), [
            'name' => 'Test Sale Validation Product',
            'sku' => $product->sku,
            'category_id' => $category->id,
            'weekly_price' => 1000,
            'sale_price' => 1200,
            'stock' => 10,
            'low_stock_threshold' => 2,
            'status' => 'active',
        ]);

        $res->assertSessionHasErrors(['sale_price' => 'Sale price must be lower than the regular price.']);
    }
}
