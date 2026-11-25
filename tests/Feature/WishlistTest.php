<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;

class WishlistTest extends TestCase
{
    public function test_wishlist_persistence_flow()
    {
        $products = Product::take(4)->get();
        if ($products->count() < 4) {
            $products = collect([
                Product::create(['name' => 'Product A', 'slug' => 'product-a', 'weekly_price' => 1000]),
                Product::create(['name' => 'Product B', 'slug' => 'product-b', 'weekly_price' => 2000]),
                Product::create(['name' => 'Product C', 'slug' => 'product-c', 'weekly_price' => 3000]),
                Product::create(['name' => 'Product D', 'slug' => 'product-d', 'weekly_price' => 4000]),
            ]);
        }

        $c0 = $products[0];
        $c1 = $products[1];
        $c2 = $products[2];
        $c3 = $products[3];

        // 1. Initial state: Add A, B, C, D to wishlist cookie
        $initialCookie = implode(',', [$c0->slug, $c1->slug, $c2->slug, $c3->slug]);
        $response = $this->withUnencryptedCookie('wishlist', rawurlencode($initialCookie))
            ->get(route('bawany.wishlist'));

        $response->assertStatus(200);
        $response->assertSee($c0->name);
        $response->assertSee($c1->name);
        $response->assertSee($c2->name);
        $response->assertSee($c3->name);

        // 2. Remove Product B
        $afterRemoveB = implode(',', [$c0->slug, $c2->slug, $c3->slug]);
        $response2 = $this->withUnencryptedCookie('wishlist', rawurlencode($afterRemoveB))
            ->get(route('bawany.wishlist'));

        $response2->assertStatus(200);
        $response2->assertSee($c0->name);
        $response2->assertDontSee($c1->name);
        $response2->assertSee($c2->name);
        $response2->assertSee($c3->name);

        // 3. Remove Product A & Product D
        $afterRemoveAD = implode(',', [$c2->slug]);
        $response3 = $this->withUnencryptedCookie('wishlist', rawurlencode($afterRemoveAD))
            ->get(route('bawany.wishlist'));

        $response3->assertStatus(200);
        $response3->assertDontSee($c0->name);
        $response3->assertDontSee($c1->name);
        $response3->assertSee($c2->name);
        $response3->assertDontSee($c3->name);

        // 4. Remove Product C -> Empty state
        $response4 = $this->withUnencryptedCookie('wishlist', '')
            ->get(route('bawany.wishlist'));

        $response4->assertStatus(200);
        $response4->assertSee('Your wishlist is empty');

        // 5. Add Product B again
        $response5 = $this->withUnencryptedCookie('wishlist', rawurlencode($c1->slug))
            ->get(route('bawany.wishlist'));

        $response5->assertStatus(200);
        $response5->assertSee($c1->name);
    }

    public function test_authenticated_user_five_items_removal_persistence()
    {
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        $products = collect();
        for ($i = 1; $i <= 5; $i++) {
            $products->push(Product::firstOrCreate(
                ['slug' => "test-prod-{$i}"],
                ['name' => "Test Product {$i}", 'weekly_price' => 1000 * $i, 'monthly_price' => 2000 * $i, 'description' => 'Test Desc']
            ));
        }

        // Add all 5 products to DB wishlist
        foreach ($products as $c) {
            \App\Models\Shoppingcart::create([
                'user_id' => $user->id,
                'course_id' => $c->id,
                'price_type' => 'wishlist',
                'quantity' => 1,
                'price' => $c->weekly_price,
            ]);
        }

        // Verify initial 5 items on page load
        $res = $this->get(route('bawany.wishlist'));
        $res->assertStatus(200);
        foreach ($products as $c) {
            $res->assertSee($c->name);
        }

        // Sequentially remove item 1..5 via toggle endpoint
        foreach ($products as $index => $c) {
            $toggleRes = $this->postJson(route('bawany.wishlist.toggle'), ['slug' => $c->slug]);
            $toggleRes->assertStatus(200)
                ->assertJson(['success' => true, 'action' => 'removed']);

            $expectedRemainingCount = 5 - ($index + 1);
            $toggleRes->assertJson(['count' => $expectedRemainingCount]);

            // Page refresh verification
            $refresh = $this->get(route('bawany.wishlist'));
            $refresh->assertStatus(200);
            $refresh->assertDontSee($c->name);
        }

        // After all 5 removed, page refresh must show 0 items / empty wishlist
        $finalRefresh = $this->get(route('bawany.wishlist'));
        $finalRefresh->assertStatus(200);
        $finalRefresh->assertSee('Your wishlist is empty');
    }

    public function test_single_item_removal_does_not_resurrect()
    {
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        $products = collect();
        for ($i = 1; $i <= 5; $i++) {
            $products->push(Product::firstOrCreate(
                ['slug' => "single-prod-{$i}"],
                ['name' => "Single Product {$i}", 'weekly_price' => 1000 * $i, 'monthly_price' => 2000 * $i, 'description' => 'Test Desc']
            ));
        }

        foreach ($products as $c) {
            \App\Models\Shoppingcart::create([
                'user_id' => $user->id,
                'course_id' => $c->id,
                'price_type' => 'wishlist',
                'quantity' => 1,
                'price' => $c->weekly_price,
            ]);
        }

        // Remove Product 3 only
        $target = $products[2]; // Product 3
        $toggleRes = $this->postJson(route('bawany.wishlist.toggle'), ['slug' => $target->slug]);
        $toggleRes->assertStatus(200)
            ->assertJson(['success' => true, 'action' => 'removed', 'count' => 4]);

        // Refresh page
        $refresh = $this->get(route('bawany.wishlist'));
        $refresh->assertStatus(200);

        // Product 3 must NOT return, 1, 2, 4, 5 must remain
        $refresh->assertSee($products[0]->name);
        $refresh->assertSee($products[1]->name);
        $refresh->assertDontSee($target->name);
        $refresh->assertSee($products[3]->name);
        $refresh->assertSee($products[4]->name);
    }
}
