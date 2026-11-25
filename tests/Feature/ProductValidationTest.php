<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProductValidationTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::updateOrCreate(['name' => 'Admin']);
        $this->adminUser = User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admintest@example.com',
        ]);
        $this->adminUser->roles()->attach($adminRole);

        $this->category = Category::create([
            'name' => 'Smart Gadgets',
            'slug' => 'smart-gadgets',
        ]);
    }

    /**
     * Scenario 1: Submit the form with all fields empty.
     */
    public function test_1_submit_form_with_all_fields_empty()
    {
        $response = $this->actingAs($this->adminUser)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), []);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors([
            'name' => 'Product name is required.',
            'category_id' => 'Please select a category.',
            'weekly_price' => 'Product price is required.',
            'stock' => 'Stock quantity is required.',
            'low_stock_threshold' => 'Low stock threshold is required.',
            'status' => 'Product status is required.',
        ]);

        // Follow redirect and ensure errors are rendered on form
        $formRes = $this->actingAs($this->adminUser)->get(route('admin.products.create'));
        $formRes->assertStatus(200);
        $formRes->assertSee('Product name is required.');
        $formRes->assertSee('Please select a category.');
        $formRes->assertSee('Product price is required.');
    }

    /**
     * Scenario 2: Leave only Product Name empty.
     */
    public function test_2_leave_only_product_name_empty()
    {
        $response = $this->actingAs($this->adminUser)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => '',
                'category_id' => $this->category->id,
                'weekly_price' => 1500,
                'stock' => 10,
                'low_stock_threshold' => 5,
                'status' => 'active',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors(['name' => 'Product name is required.']);
        $response->assertSessionDoesntHaveErrors(['category_id', 'weekly_price', 'stock', 'low_stock_threshold', 'status']);
    }

    /**
     * Scenario 3: Leave only a genuinely required price field empty.
     */
    public function test_3_leave_only_required_price_field_empty()
    {
        $response = $this->actingAs($this->adminUser)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Valid Product Name',
                'category_id' => $this->category->id,
                'weekly_price' => '',
                'stock' => 10,
                'low_stock_threshold' => 5,
                'status' => 'active',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors(['weekly_price' => 'Product price is required.']);
        $response->assertSessionDoesntHaveErrors(['name', 'category_id', 'stock', 'low_stock_threshold', 'status']);
    }

    /**
     * Scenario 4: Leave required category selection empty.
     */
    public function test_4_leave_required_category_selection_empty()
    {
        $response = $this->actingAs($this->adminUser)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Gadget Without Category',
                'category_id' => '',
                'weekly_price' => 1500,
                'stock' => 10,
                'low_stock_threshold' => 5,
                'status' => 'active',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors(['category_id' => 'Please select a category.']);
    }

    /**
     * Scenario 5: Leave optional fields empty (and verify success without 500 error).
     */
    public function test_5_leave_optional_fields_empty_saves_successfully()
    {
        $response = $this->actingAs($this->adminUser)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Clean Minimal Product',
                'category_id' => $this->category->id,
                'weekly_price' => 2500,
                'stock' => 20,
                'low_stock_threshold' => 5,
                'status' => 'active',
                // Optional fields left completely null/empty:
                'sku' => '',
                'description' => '',
                'long_description' => '',
                'sale_price' => '',
                'cost_price' => '',
                'intro_video_url' => '',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.products'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'name' => 'Clean Minimal Product',
            'category_id' => $this->category->id,
            'weekly_price' => 2500,
            'description' => '',
            'image_path' => '',
        ]);
    }

    /**
     * Scenario 6: Enter invalid numeric values.
     */
    public function test_6_enter_invalid_numeric_values()
    {
        $response = $this->actingAs($this->adminUser)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Negative Price Product',
                'category_id' => $this->category->id,
                'weekly_price' => -100,
                'sale_price' => -20,
                'cost_price' => -5,
                'stock' => -3,
                'low_stock_threshold' => -1,
                'status' => 'active',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors([
            'weekly_price' => 'Product price must be at least 0.',
            'sale_price' => 'Sale price must be at least 0.',
            'cost_price' => 'Cost price must be at least 0.',
            'stock' => 'Stock quantity must be at least 0.',
            'low_stock_threshold' => 'Low stock threshold must be at least 0.',
        ]);
    }

    /**
     * Scenario 7: Upload an unsupported image format.
     */
    public function test_7_upload_unsupported_image_format()
    {
        $badFile = UploadedFile::fake()->create('document.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->adminUser)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'PDF Image Product',
                'category_id' => $this->category->id,
                'weekly_price' => 1000,
                'stock' => 10,
                'low_stock_threshold' => 5,
                'status' => 'active',
                'image_path' => $badFile,
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors(['image_path' => 'Please upload a JPG, PNG, or WEBP image.']);
    }

    /**
     * Scenario 8: Upload an image exceeding the existing size limit (4MB).
     */
    public function test_8_upload_image_exceeding_4mb_size_limit()
    {
        $largeFile = UploadedFile::fake()->create('huge-photo.jpg', 5000, 'image/jpeg'); // 5MB > 4MB

        $response = $this->actingAs($this->adminUser)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Large Image Product',
                'category_id' => $this->category->id,
                'weekly_price' => 1000,
                'stock' => 10,
                'low_stock_threshold' => 5,
                'status' => 'active',
                'image_path' => $largeFile,
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors(['image_path' => 'Image size must not exceed 4MB.']);
    }

    /**
     * Scenario 9: Submit an invalid video URL.
     */
    public function test_9_submit_invalid_video_url()
    {
        $response = $this->actingAs($this->adminUser)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Bad Video URL Product',
                'category_id' => $this->category->id,
                'weekly_price' => 1000,
                'stock' => 10,
                'low_stock_threshold' => 5,
                'status' => 'active',
                'intro_video_url' => 'not-a-valid-url-at-all',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors(['intro_video_url' => 'Please enter a valid video URL (e.g. https://www.youtube.com/watch?v=...).']);
    }

    /**
     * Scenario 10, 11, 12, 13: Multiple invalid fields, verify errors rendered under fields and old data preserved.
     */
    public function test_10_multiple_invalid_fields_and_preserve_entered_data()
    {
        $response = $this->actingAs($this->adminUser)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => '', // invalid: empty
                'category_id' => $this->category->id, // valid
                'weekly_price' => -200, // invalid: negative
                'sale_price' => 500, // valid numeric
                'cost_price' => 300, // valid numeric
                'stock' => 25, // valid numeric
                'low_stock_threshold' => 5, // valid numeric
                'status' => 'active', // valid
                'description' => 'Preserved short description text',
                'long_description' => '<p>Preserved detailed specs HTML</p>',
                'intro_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'is_featured' => '1',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors(['name', 'weekly_price']);

        // Check that following the redirect shows inline validation and preserves data
        $formRes = $this->actingAs($this->adminUser)->get(route('admin.products.create'));
        $formRes->assertStatus(200);
        $formRes->assertSee('Product name is required.');
        $formRes->assertSee('Product price must be at least 0.');
        $formRes->assertSee('Preserved short description text');
        $formRes->assertSee('&lt;p&gt;Preserved detailed specs HTML&lt;/p&gt;', false);
        $formRes->assertSee('https://www.youtube.com/watch?v=dQw4w9WgXcQ');
        $formRes->assertSee('is-invalid');
    }

    /**
     * Scenario 14, 15, 16: Submit completely valid product, verify saved without duplicates.
     */
    public function test_14_completely_valid_product_saves_without_duplicate()
    {
        $validImage = UploadedFile::fake()->image('gadget.png', 400, 400);

        $initialCount = Product::where('name', 'Completely Valid Gadget')->count();
        $this->assertEquals(0, $initialCount);

        $response = $this->actingAs($this->adminUser)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Completely Valid Gadget',
                'sku' => 'GT-VAL-101',
                'category_id' => $this->category->id,
                'weekly_price' => 4500,
                'sale_price' => 3999,
                'cost_price' => 2500,
                'stock' => 30,
                'low_stock_threshold' => 8,
                'status' => 'active',
                'is_featured' => 1,
                'description' => 'Top notch multi-function gadget.',
                'long_description' => '<p>Complete specifications and usage manual.</p>',
                'intro_video_url' => 'https://www.youtube.com/watch?v=example1234',
                'image_path' => $validImage,
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.products'));
        $response->assertSessionHas('success');

        $this->assertEquals(1, Product::where('name', 'Completely Valid Gadget')->count());
        $this->assertDatabaseHas('products', [
            'name' => 'Completely Valid Gadget',
            'sku' => 'GT-VAL-101',
            'category_id' => $this->category->id,
            'weekly_price' => 4500,
            'sale_price' => 3999,
            'cost_price' => 2500,
            'stock' => 30,
            'low_stock_threshold' => 8,
            'status' => 'active',
            'is_featured' => 1,
        ]);
    }
}
