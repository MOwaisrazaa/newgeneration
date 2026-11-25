<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Models\Shoppingcart;
use App\Models\Product;
use App\Models\User;

class WishlistService
{
    /**
     * Get active wishlist product slugs for given user or request.
     * For logged-in users, database is the single source of truth.
     * For guests, cookie is used with backward-compatibility for legacy cookie keys.
     */
    public static function getWishlistSlugs(?User $user = null, ?Request $request = null): array
    {
        $request = $request ?? request();
        $currentUser = $user ?? (auth()->check() ? auth()->user() : null);

        if ($currentUser) {
            $dbProductIds = Shoppingcart::where('user_id', $currentUser->id)
                ->where('price_type', 'wishlist')
                ->pluck('course_id');

            if ($dbProductIds->isEmpty()) {
                return [];
            }

            return \App\Models\Product::storefront()->whereIn('id', $dbProductIds)->pluck('slug')->toArray();
        }

        // Guest user: check bawany_wishlist, fallback to bawany_wishlist, then wishlist
        $cookieVal = $request->cookie('bawany_wishlist');
        if ($cookieVal === null || $cookieVal === '') {
            $legacyVal = $request->cookie('bawany_wishlist') ?? $request->cookie('wishlist');
            if ($legacyVal !== null && $legacyVal !== '') {
                $cookieVal = $legacyVal;
                if (function_exists('cookie')) {
                    cookie()->queue(cookie('bawany_wishlist', $legacyVal, 525600, null, null, false, false));
                }
            }
        }
        $cookieVal = rawurldecode((string) $cookieVal);
        $cookieSlugs = array_values(array_filter(array_map('trim', explode(',', $cookieVal))));

        if (empty($cookieSlugs)) {
            return [];
        }

        return \App\Models\Product::storefront()->whereIn('slug', $cookieSlugs)->pluck('slug')->toArray();
    }

    /**
     * Get wishlist count for given user or request.
     */
    public static function getWishlistCount(?User $user = null, ?Request $request = null): int
    {
        return count(self::getWishlistSlugs($user, $request));
    }

    /**
     * Merge guest wishlist cookies into authenticated user database records ONCE at login.
     */
    public static function mergeGuestWishlist(User $user, Request $request): void
    {
        $cookieVal = $request->cookie('bawany_wishlist');
        if ($cookieVal === null || $cookieVal === '') {
            $cookieVal = $request->cookie('bawany_wishlist');
        }
        if ($cookieVal === null || $cookieVal === '') {
            $cookieVal = $request->cookie('wishlist') ?? '';
        }
        $cookieVal = rawurldecode($cookieVal);
        $cookieSlugs = array_values(array_filter(array_map('trim', explode(',', $cookieVal))));

        if (!empty($cookieSlugs)) {
            $productsToSync = Product::whereIn('slug', $cookieSlugs)->get();
            foreach ($productsToSync as $product) {
                Shoppingcart::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'course_id' => $product->id,
                        'price_type' => 'wishlist',
                    ],
                    [
                        'quantity' => 1,
                        'price' => (float) ($product->weekly_price ?? 0),
                    ]
                );
            }
        }

        // Clear guest cookies after merging into user account
        if (function_exists('cookie')) {
            cookie()->queue(cookie()->forget('bawany_wishlist'));
            cookie()->queue(cookie()->forget('bawany_wishlist'));
            cookie()->queue(cookie()->forget('wishlist'));
        }
    }
}
