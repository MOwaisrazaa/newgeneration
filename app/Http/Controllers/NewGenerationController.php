<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Blog;
use App\Models\Order;
use App\Models\Shoppingcart;
use App\Models\User;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class NewGenerationController extends Controller
{
    private function resolveImagePath(?string $imagePath): string
    {
        if (!$imagePath) {
            return asset('bawanytraders/images/logo.png');
        }

        if (str_starts_with($imagePath, 'bawanytraders/')) {
            $translated = str_replace('bawanytraders/', 'bawanytraders/', $imagePath);
            if (file_exists(public_path($translated))) {
                return asset($translated);
            }
        }

        return asset($imagePath);
    }

    private function productViewModel(Product $product): array
    {
        $slug = $product->slug;
        $category = $product->category?->name ?? 'General';
        $imagePath = $product->image_path ?: 'bawanytraders/assets/shop_hero.png';
        $categoryFilter = $product->category?->slug ?? 'all';

        $regularPrice = $product->regular_price;
        $salePrice = $product->has_valid_sale ? $product->sale_price : null;
        $effectivePrice = $product->effective_price;
        $hasValidSale = $product->has_valid_sale;
        $discountPct = $product->discount_percentage;

        $desc = $product->getAttributes()['description'] ?? '';
        $descriptionStr = is_string($desc) ? $desc : '';
        
        $longDesc = $product->getAttributes()['long_description'] ?? '';
        $longDescriptionStr = is_string($longDesc) && !empty($longDesc) ? $longDesc : $descriptionStr;

        $colors = is_array($product->colors) ? $product->colors : [];
        $specs = [];
        if (!empty($product->instructor)) {
            $decoded = is_string($product->instructor) ? json_decode($product->instructor, true) : $product->instructor;
            if (is_array($decoded)) {
                if (isset($decoded['specs']) && is_array($decoded['specs'])) {
                    $specs = $decoded['specs'];
                }
                if (empty($colors) && isset($decoded['colors']) && is_array($decoded['colors'])) {
                    $colors = $decoded['colors'];
                }
            }
        }

        $primaryImageUrl = $this->resolveImagePath($imagePath);
        $galleryUrls = [$primaryImageUrl];
        $rawGallery = is_array($product->gallery) ? $product->gallery : [];
        foreach ($rawGallery as $gPath) {
            if ($gPath) {
                $resolved = $this->resolveImagePath($gPath);
                if ($resolved && !in_array($resolved, $galleryUrls)) {
                    $galleryUrls[] = $resolved;
                }
            }
        }

        return [
            'db_id' => $product->id,
            'id' => $slug,
            'slug' => $slug,
            'sku' => $product->sku ?: ('BT-' . strtoupper(substr(md5($slug), 0, 6))),
            'name' => $product->name,
            'type' => $category,
            'price' => $regularPrice,
            'weekly_price' => $regularPrice,
            'sale_price' => $salePrice,
            'effective_price' => $effectivePrice,
            'has_valid_sale' => $hasValidSale,
            'discount_pct' => $discountPct,
            'is_free' => (bool) ($product->is_free || $effectivePrice <= 0),
            'stock' => (int) $product->stock,
            'status' => $product->status,
            'is_featured' => (bool) $product->is_featured,
            'rating' => $product->average_rating,
            'reviews' => $product->rating_count,
            'average_rating' => $product->average_rating,
            'rating_count' => $product->rating_count,
            'category_slug' => $categoryFilter,
            'category_name' => $category,
            'image' => $primaryImageUrl,
            'gallery' => $galleryUrls,
            'description' => $descriptionStr,
            'long_description' => $longDescriptionStr,
            'intro_video_url' => $product->intro_video_url,
            'colors' => $colors,
            'specs' => $specs,
        ];
    }

    public function product(string $slug)
    {
        $productModel = Product::with('category')->where('slug', $slug)->firstOrFail();

        $relatedProducts = Product::storefront()
            ->where('category_id', $productModel->category_id)
            ->where('id', '!=', $productModel->id)
            ->active()
            ->take(4)
            ->get();

        if ($relatedProducts->count() < 4) {
            $extra = Product::storefront()
                ->where('id', '!=', $productModel->id)
                ->active()
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->take(4 - $relatedProducts->count())
                ->get();
            $relatedProducts = $relatedProducts->concat($extra);
        }

        // Ratings query
        $sort = request('sort', 'newest');
        $ratingsQuery = $productModel->approvedRatings()
            ->with('user:id,name,email');

        switch ($sort) {
            case 'oldest':
                $ratingsQuery->orderBy('created_at', 'asc');
                break;
            case 'highest_rating':
                $ratingsQuery->orderBy('rating', 'desc')->orderBy('created_at', 'desc');
                break;
            case 'lowest_rating':
                $ratingsQuery->orderBy('rating', 'asc')->orderBy('created_at', 'desc');
                break;
            case 'newest':
            default:
                $ratingsQuery->orderBy('created_at', 'desc');
                break;
        }

        $approvedRatings = $ratingsQuery->paginate(5)->withQueryString();
        $allApprovedRatings = $productModel->approvedRatings()->get();

        $ratingCount = $allApprovedRatings->count();
        $averageRating = $ratingCount > 0 ? round($allApprovedRatings->avg('rating'), 1) : 0;

        $ratingBreakdown = [
            5 => $allApprovedRatings->where('rating', 5)->count(),
            4 => $allApprovedRatings->where('rating', 4)->count(),
            3 => $allApprovedRatings->where('rating', 3)->count(),
            2 => $allApprovedRatings->where('rating', 2)->count(),
            1 => $allApprovedRatings->where('rating', 1)->count(),
        ];

        $userHasPurchased = false;
        $userReview = null;

        if (auth()->check()) {
            $user = auth()->user();
            $userHasPurchased = \App\Models\Order::where('user_id', $user->id)
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->where(function($q) use ($productModel) {
                    $q->where('cart_items', 'like', '%"course_id":' . $productModel->id . '%')
                      ->orWhere('cart_items', 'like', '%"course_id": ' . $productModel->id . '%')
                      ->orWhere('cart_items', 'like', '%"id":' . $productModel->id . '%')
                      ->orWhere('cart_items', 'like', '%"id": ' . $productModel->id . '%')
                      ->orWhere('cart_items', 'like', '%"id":"' . $productModel->slug . '"%')
                      ->orWhere('cart_items', 'like', '%"slug":"' . $productModel->slug . '"%');
                })
                ->exists();

            $userReview = $productModel->ratings()->where('user_id', $user->id)->first();
        }

        return view('newgeneration.product-details', [
            'product' => $this->productViewModel($productModel),
            'relatedProducts' => $relatedProducts->map(fn($p) => $this->productViewModel($p)),
            'cartCount' => $this->cartCount(),
            'approvedRatings' => $approvedRatings,
            'ratingCount' => $ratingCount,
            'averageRating' => $averageRating,
            'ratingBreakdown' => $ratingBreakdown,
            'userHasPurchased' => $userHasPurchased,
            'userReview' => $userReview,
            'sort' => $sort,
        ]);
    }

    private function sessionCart(): array
    {
        $cart = session()->get('bawany_cart');
        if ($cart === null || !is_array($cart)) {
            $cart = session()->get('bawany_cart', []);
            if (!empty($cart) && is_array($cart)) {
                session()->put('bawany_cart', array_values($cart));
            }
        }
        return is_array($cart) ? array_values($cart) : [];
    }

    private function saveSessionCart(array $items): void
    {
        $cleanItems = array_values($items);
        session()->put('bawany_cart', $cleanItems);
        session()->put('bawany_cart', $cleanItems);
    }

    private function cartCount(): int
    {
        if (auth()->check()) {
            return Shoppingcart::where('user_id', auth()->id())->cart()->count();
        }

        return count($this->sessionCart());
    }

    private function categoryPage(string $categoryName, string $title, string $description, string $heroImage, string $heroPosition = 'center', string $pageKey = 'collection')
    {
        $products = Product::storefront()
            ->with(['category', 'approvedRatings'])
            ->active()
            ->whereHas('category', function ($query) use ($categoryName) {
                $query->where('name', $categoryName)
                      ->orWhere('slug', $categoryName);
            })
            ->latest('id')
            ->get()
            ->map(fn (Product $product) => $this->productViewModel($product))
            ->values();

        return view('newgeneration.category', [
            'pageTitle' => $title,
            'pageDescription' => $description,
            'heroImage' => $heroImage,
            'heroPosition' => $heroPosition,
            'collectionLabel' => $categoryName,
            'pageKey' => $pageKey,
            'products' => $products,
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function home()
    {
        $products = Product::storefront()
            ->with(['category', 'approvedRatings'])
            ->active()
            ->latest('id')
            ->take(20)
            ->get();

        $smartWatchesProducts = Product::storefront()
            ->with(['category', 'approvedRatings'])
            ->active()
            ->whereHas('category', function ($query) {
                $query->where('slug', 'smart-watches');
            })
            ->latest('id')
            ->take(4)
            ->get()
            ->map(fn (Product $product) => $this->productViewModel($product));

        $audioProducts = Product::storefront()
            ->with(['category', 'approvedRatings'])
            ->active()
            ->whereHas('category', function ($query) {
                $query->where('slug', 'audio-earbuds');
            })
            ->latest('id')
            ->take(4)
            ->get()
            ->map(fn (Product $product) => $this->productViewModel($product));

        $chargingProducts = Product::storefront()
            ->with(['category', 'approvedRatings'])
            ->active()
            ->whereHas('category', function ($query) {
                $query->where('slug', 'charging-cables');
            })
            ->latest('id')
            ->take(4)
            ->get()
            ->map(fn (Product $product) => $this->productViewModel($product));

        $blogs = \Illuminate\Support\Facades\Schema::hasTable('blogs') ? Blog::latest('id')->take(3)->get() : collect();

        $homepageSections = \Illuminate\Support\Facades\Schema::hasTable('homepage_sections') ? \App\Models\HomepageSection::query()
            ->with(['products' => function($query) {
                $query->with(['category', 'approvedRatings'])->active()->orderByDesc('homepage_section_product.created_at');
            }])
            ->where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(function ($section) {
                return [
                    'title' => $section->title,
                    'slug' => $section->slug,
                    'bg_theme' => $section->bg_theme,
                    'products' => $section->products->take(4)->map(fn (Product $product) => $this->productViewModel($product))
                ];
            }) : collect();

        $heroBanners = \Illuminate\Support\Facades\Schema::hasTable('carousel_slides')
            ? \App\Models\CarouselSlide::where('is_active', true)->orderBy('order')->orderBy('id')->get()
            : collect();

        return view('newgeneration.home', [
            'products' => $products->map(fn (Product $product) => $this->productViewModel($product)),
            'smartWatchesProducts' => $smartWatchesProducts,
            'audioProducts' => $audioProducts,
            'chargingProducts' => $chargingProducts,
            'babyCareProducts' => $smartWatchesProducts,
            'bikesProducts' => $audioProducts,
            'carsProducts' => $chargingProducts,
            'blogs' => $blogs,
            'cartCount' => $this->cartCount(),
            'homepageSections' => $homepageSections,
            'heroBanners' => $heroBanners,
        ]);
    }

    public function collection()
    {
        $query = trim((string) request('q', ''));
        $categorySlug = trim((string) request('category', ''));
        $sort = trim((string) request('sort', 'latest'));

        $saleCol = \Illuminate\Support\Facades\Schema::hasColumn('products', 'sale_price') ? 'sale_price' : 'monthly_price';
        $effectivePriceSql = "CASE WHEN {$saleCol} IS NOT NULL AND {$saleCol} > 0 AND weekly_price > 0 AND {$saleCol} < weekly_price THEN {$saleCol} ELSE COALESCE(weekly_price, 0) END";

        $boundsRow = Product::storefront()
            ->active()
            ->selectRaw("MIN({$effectivePriceSql}) as min_p, MAX({$effectivePriceSql}) as max_p")
            ->first();
        $catalogMinPrice = max(0, (int) floor((float) ($boundsRow->min_p ?? 0)));
        $catalogMaxPrice = max($catalogMinPrice + 100, (int) ceil((float) ($boundsRow->max_p ?? 15000)));

        $rawMin = request('min_price');
        $rawMax = request('max_price');
        $minPrice = ($rawMin !== null && $rawMin !== '' && is_numeric($rawMin) && (float) $rawMin >= 0)
            ? (int) floor((float) $rawMin)
            : null;
        $maxPrice = ($rawMax !== null && $rawMax !== '' && is_numeric($rawMax) && (float) $rawMax >= 0)
            ? (int) ceil((float) $rawMax)
            : null;

        if (!is_null($minPrice) && !is_null($maxPrice) && $minPrice > $maxPrice) {
            [$minPrice, $maxPrice] = [$maxPrice, $minPrice];
        }

        $productsQuery = Product::storefront()
            ->with('category')
            ->active()
            ->when($categorySlug !== '' && $categorySlug !== 'all', function ($q) use ($categorySlug) {
                $q->whereHas('category', function ($catQuery) use ($categorySlug) {
                    $catQuery->where('slug', $categorySlug);
                });
            })
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($inner) use ($query) {
                    $inner->where('name', 'like', '%' . $query . '%')
                        ->orWhere('slug', 'like', '%' . $query . '%')
                        ->orWhere('description', 'like', '%' . $query . '%');
                });
            })
            ->when(!is_null($minPrice), function ($builder) use ($effectivePriceSql, $minPrice) {
                $builder->whereRaw("({$effectivePriceSql}) >= ?", [$minPrice]);
            })
            ->when(!is_null($maxPrice), function ($builder) use ($effectivePriceSql, $maxPrice) {
                $builder->whereRaw("({$effectivePriceSql}) <= ?", [$maxPrice]);
            });

        switch ($sort) {
            case 'price_low':
                $productsQuery->orderBy('weekly_price', 'asc');
                break;
            case 'price_high':
                $productsQuery->orderBy('weekly_price', 'desc');
                break;
            case 'name_asc':
                $productsQuery->orderBy('name', 'asc');
                break;
            case 'latest':
            default:
                $productsQuery->orderBy('id', 'desc');
                break;
        }

        $products = $productsQuery->paginate(24)->withQueryString();
        $products->getCollection()->transform(fn (Product $product) => $this->productViewModel($product));

        $categories = \App\Models\Category::orderBy('name', 'asc')->get();

        return view('newgeneration.shop', [
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $categorySlug,
            'cartCount' => $this->cartCount(),
            'searchQuery' => $query,
            'sort' => $sort,
            'catalogMinPrice' => $catalogMinPrice,
            'catalogMaxPrice' => $catalogMaxPrice,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
        ]);
    }

    public function showCustomPage(string $slug)
    {
        $page = \App\Models\NavigationPage::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $products = $page->products()
            ->latest('id')
            ->get()
            ->map(fn (\App\Models\Product $product) => $this->productViewModel($product))
            ->values();

        return view('newgeneration.page', [
            'page' => $page,
            'products' => $products,
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function smartwatches()
    {
        return $this->categoryPage(
            'Smart Watches',
            'Smart Watches — New Generation',
            'Shop high quality smartwatches with AMOLED displays, heart rate monitoring and sport tracking.',
            'bawanytraders/images/cat-watches.png',
            'center',
            'smart-watches'
        );
    }

    public function audio()
    {
        return $this->categoryPage(
            'Audio / Earbuds',
            'Audio & Wireless Earbuds — New Generation',
            'Experience immersive sound with ANC wireless earbuds and portable Bluetooth speakers.',
            'bawanytraders/images/cat-audio.png',
            'center',
            'audio-earbuds'
        );
    }

    public function charging()
    {
        return $this->categoryPage(
            'Charging & Cables',
            'Charging & Fast Cables — New Generation',
            'High capacity power banks, GaN fast chargers, and durable USB-C braided cables.',
            'bawanytraders/images/cat-charging.png',
            'center',
            'charging-cables'
        );
    }

    public function smarthome()
    {
        return $this->categoryPage(
            'Smart Home',
            'Smart Home Devices — New Generation',
            'Security cameras, phone stands, and smart living tech accessories.',
            'bawanytraders/images/cat-smarthome.png',
            'center',
            'smart-home'
        );
    }

    public function caraccessories()
    {
        return $this->categoryPage(
            'Car Accessories',
            'Car Accessories — New Generation',
            'Fast car chargers, magnetic mounts, and essential automotive tech gadgets.',
            'bawanytraders/images/cat-car.png',
            'center',
            'car-accessories'
        );
    }

    public function electronics()
    {
        return $this->categoryPage(
            'Electronics',
            'Electronics — New Generation',
            'Computer accessories, mechanical gaming keyboards, and quiet wireless mice.',
            'bawanytraders/images/cat-smarthome.png',
            'center',
            'electronics'
        );
    }

    public function babycare()
    {
        return $this->smartwatches();
    }

    public function bikes()
    {
        return $this->audio();
    }

    public function cars()
    {
        return $this->caraccessories();
    }

    public function deals()
    {
        $dealProducts = Product::storefront()
            ->with(['category', 'approvedRatings'])
            ->active()
            ->where(function($q) {
                $q->where(function($sub) {
                    $sub->whereNotNull('monthly_price')
                        ->where('monthly_price', '>', 0)
                        ->whereColumn('monthly_price', '<', 'weekly_price');
                });
            })
            ->latest('id')
            ->get();

        if ($dealProducts->isEmpty()) {
            $dealProducts = Product::storefront()
                ->with(['category', 'approvedRatings'])
                ->active()
                ->latest('id')
                ->take(8)
                ->get();
        }

        return view('newgeneration.deals', [
            'products' => $dealProducts->map(fn (Product $product) => $this->productViewModel($product)),
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function wishlist(Request $request)
    {
        $slugs = \App\Services\WishlistService::getWishlistSlugs(auth()->user(), $request);

        $products = collect();
        if (!empty($slugs)) {
            $products = \App\Models\Product::storefront()->whereIn('slug', $slugs)->get();
        }

        return view('newgeneration.wishlist', [
            'products' => $products->map(fn($p) => $this->productViewModel($p)),
            'cartCount' => $this->cartCount(),
            'wishlistCount' => count($products),
        ]);
    }

    public function toggleWishlist(Request $request)
    {
        $slug = trim((string) $request->input('slug', ''));
        $product = \App\Models\Product::where('slug', $slug)->first();

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
        }

        if (auth()->check()) {
            $userId = auth()->id();
            $deletedCount = \App\Models\Shoppingcart::where('user_id', $userId)
                ->where('course_id', $product->id)
                ->where('price_type', 'wishlist')
                ->delete();

            if ($deletedCount > 0) {
                $action = 'removed';
            } else {
                \App\Models\Shoppingcart::create([
                    'user_id' => $userId,
                    'course_id' => $product->id,
                    'price_type' => 'wishlist',
                    'quantity' => 1,
                    'price' => (float) ($product->weekly_price ?? 0),
                ]);
                $action = 'added';
            }

            $activeSlugs = \App\Services\WishlistService::getWishlistSlugs(auth()->user(), $request);
            $count = count($activeSlugs);

            return response()->json([
                'success' => true,
                'action' => $action,
                'slug' => $slug,
                'count' => $count,
                'activeSlugs' => $activeSlugs,
                'isAuth' => true,
            ]);
        }

        // Guest handling with backward compatibility
        $cookieVal = $request->cookie('bawany_wishlist') ?? $request->cookie('bawany_wishlist') ?? $request->cookie('wishlist') ?? '';
        $slugs = array_values(array_filter(array_map('trim', explode(',', rawurldecode($cookieVal)))));

        if (in_array($slug, $slugs, true)) {
            $slugs = array_values(array_diff($slugs, [$slug]));
            $action = 'removed';
        } else {
            $slugs[] = $slug;
            $slugs = array_values(array_unique($slugs));
            $action = 'added';
        }

        $newCookieVal = rawurlencode(implode(',', $slugs));
        $cookie = cookie('bawany_wishlist', $newCookieVal, 525600, null, null, false, false);
        $legacyCookie = cookie('bawany_wishlist', $newCookieVal, 525600, null, null, false, false);

        return response()->json([
            'success' => true,
            'action' => $action,
            'slug' => $slug,
            'count' => count($slugs),
            'activeSlugs' => $slugs,
            'isAuth' => false,
        ])->withCookie($cookie)->withCookie($legacyCookie);
    }

    public function wishlistState(Request $request)
    {
        $activeSlugs = \App\Services\WishlistService::getWishlistSlugs(auth()->user(), $request);
        $count = count($activeSlugs);

        return response()->json([
            'success' => true,
            'count' => $count,
            'activeSlugs' => $activeSlugs,
            'isAuth' => auth()->check(),
        ]);
    }

    public function trackOrder(Request $request)
    {
        $order = null;
        $error = null;
        $orderNumberInput = trim((string) $request->query('order_number', ''));
        $emailInput = trim((string) $request->query('email', ''));
        $phoneInput = trim((string) $request->query('phone', ''));
        $userOrders = collect();
        $selectedOrderId = null;

        if (auth()->check()) {
            $userOrders = Order::where('user_id', auth()->id())
                ->latest()
                ->get()
                ->map(function (Order $userOrder) {
                    return $this->buildTrackOrderContext($userOrder);
                })
                ->values();

            if ($orderNumberInput !== '') {
                $selectedOrderId = (int) preg_replace('/\D+/', '', $orderNumberInput);
                $order = $selectedOrderId > 0
                    ? Order::where('user_id', auth()->id())->find($selectedOrderId)
                    : null;

                if (!$order && $userOrders->isNotEmpty()) {
                    $order = Order::where('user_id', auth()->id())->latest()->first();
                }
            } elseif ($userOrders->isNotEmpty()) {
                $order = Order::where('user_id', auth()->id())->latest()->first();
            }
        } elseif ($orderNumberInput !== '') {
            $orderId = (int) preg_replace('/\D+/', '', $orderNumberInput);

            if ($orderId > 0) {
                $order = Order::find($orderId);

                if ($order) {
                    $billingAddress = json_decode($order->billing_address ?? '{}', true);
                    if (!is_array($billingAddress)) {
                        $billingAddress = [];
                    }

                    $emailMatches = $emailInput !== '' && strtolower((string) ($billingAddress['email'] ?? '')) === strtolower($emailInput);
                    $phoneMatches = $phoneInput !== '' && preg_replace('/\D+/', '', (string) ($billingAddress['phone'] ?? '')) === preg_replace('/\D+/', '', $phoneInput);
                    $ownsOrder = auth()->check() && (int) $order->user_id === (int) auth()->id();

                    if (!($ownsOrder || $emailMatches || $phoneMatches)) {
                        $order = null;
                        $error = 'Please enter the same email or phone number used at checkout.';
                    }
                }
            }
        }

        if ($orderNumberInput !== '' && !$order) {
            $error = $error ?: 'No order was found for the details you entered.';
        }

        return view('newgeneration.track-order', [
            'cartCount' => $this->cartCount(),
            'order' => $order ? $this->buildTrackOrderContext($order) : null,
            'orders' => $userOrders,
            'error' => $error,
            'isAuthenticated' => auth()->check(),
            'query' => [
                'order_number' => $orderNumberInput,
                'email' => $emailInput,
                'phone' => $phoneInput,
            ],
        ]);
    }

    public function blogs()
    {
        $blogs = Blog::latest('id')->paginate(12);

        return view('newgeneration.blogs', [
            'blogs' => $blogs,
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function blogDetail(string $slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();

        return view('newgeneration.blog-detail', [
            'blog' => $blog,
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function about()
    {
        $productCount = Product::active()->count();

        $customerCount = User::all()->reject(function ($u) {
            return $u->isAdmin() || $u->isSuperAdmin();
        })->count();

        $hasStatus = \Illuminate\Support\Facades\Schema::hasColumn('ratings', 'status');
        $rawAvg = Rating::when($hasStatus, function ($q) {
            $q->where('status', 'approved');
        })->where(function ($q) use ($hasStatus) {
            if ($hasStatus) {
                $q->where('status', 'approved');
            }
            $q->orWhere('is_approved', true)
              ->orWhere('show_publicly', true);
        })->avg('rating');

        $storeRating = $rawAvg ? round((float) $rawAvg, 1) : 0.0;

        $deliveredOrdersCount = Order::whereIn('status', ['delivered', 'completed'])->count();

        return view('newgeneration.about', [
            'cartCount' => $this->cartCount(),
            'productCount' => $productCount,
            'customerCount' => $customerCount,
            'storeRating' => $storeRating,
            'deliveredOrdersCount' => $deliveredOrdersCount,
        ]);
    }

    public function contact()
    {
        return view('newgeneration.contact', [
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function storeContactForm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $dept = \App\Models\SupportDepartment::where('code', 'support')->first()
                ?? \App\Models\SupportDepartment::first();

            $maxNum = \App\Models\SupportTicket::where('ticket_number', 'LIKE', '#TKT-%')
                ->get()
                ->map(function ($t) {
                    return (int) str_replace('#TKT-', '', $t->ticket_number);
                })
                ->max();

            $nextVal = ($maxNum && $maxNum >= 10000) ? ($maxNum + 1) : 10001;
            $ticketNumber = '#TKT-' . $nextVal;

            $ticket = \App\Models\SupportTicket::create([
                'ticket_number' => $ticketNumber,
                'user_id' => auth()->check() ? auth()->id() : null,
                'customer_name' => $request->input('name'),
                'customer_email' => $request->input('email'),
                'department_id' => $dept?->id,
                'subject' => $request->input('subject'),
                'priority' => 'medium',
                'status' => 'open',
            ]);

            \App\Models\TicketMessage::create([
                'ticket_id' => $ticket->id,
                'user_id' => auth()->check() ? auth()->id() : null,
                'sender_name' => $request->input('name'),
                'sender_email' => $request->input('email'),
                'is_admin_reply' => false,
                'is_internal_note' => false,
                'message' => $request->input('message'),
            ]);

            \Illuminate\Support\Facades\DB::commit();

            return back()->with('success', 'Message Sent Successfully. Thank you! New Generation support team will get back to you soon.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Contact Form Store Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to send your message. Please try again later.')->withInput();
        }
    }

    public function shippingReturns()
    {
        return view('newgeneration.shipping-returns', [
            'cartCount' => $this->cartCount(),
            'footer' => \App\Models\FooterSetting::getSettings(),
        ]);
    }

    public function shippingDelivery()
    {
        return redirect()->route('bawany.shipping-returns', [], 301);
    }

    public function returnsRefunds()
    {
        return redirect()->route('bawany.shipping-returns', [], 301);
    }

    public function faq()
    {
        $publishedFaqs = \App\Models\Faq::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('newgeneration.faq', [
            'cartCount' => $this->cartCount(),
            'publishedFaqs' => $publishedFaqs,
        ]);
    }

    public function storeFaqQuestion(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:1000',
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        \App\Models\Faq::create([
            'user_id' => auth()->check() ? auth()->id() : null,
            'name' => auth()->check() ? auth()->user()->name : ($request->input('name') ?: 'Guest'),
            'email' => auth()->check() ? auth()->user()->email : $request->input('email'),
            'question' => $request->input('question'),
        ]);

        return redirect()->back()->with('success', 'Your question has been submitted successfully! Our team will answer it shortly.');
    }

    public function termsConditions()
    {
        return view('newgeneration.terms', [
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function privacyPolicy()
    {
        return view('newgeneration.privacy', [
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function cart()
    {
        return view('newgeneration.cart', [
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function checkout()
    {
        return view('newgeneration.checkout', [
            'cartCount' => $this->cartCount(),
        ]);
    }

    private function buildTrackOrderContext(Order $order): array
    {
        $status = strtolower($order->status ?: 'pending');
        $statusMap = [
            'pending'   => ['Pending', 1, 'Your order has been received and is awaiting processing.'],
            'paid'      => ['Processing', 2, 'Your order is confirmed and is being processed.'],
            'processing'=> ['Processing', 2, 'Your order is confirmed and is being processed.'],
            'shipped'   => ['Shipped', 3, 'Your order has been shipped and is on the way.'],
            'completed' => ['Delivered', 4, 'Your order has been delivered successfully.'],
            'delivered' => ['Delivered', 4, 'Your order has been delivered successfully.'],
            'failed'    => ['Cancelled', 0, 'Your order was cancelled.'],
            'rejected'  => ['Cancelled', 0, 'Your order was cancelled.'],
            'cancelled' => ['Cancelled', 0, 'Your order was cancelled.'],
        ];

        [$label, $step, $message] = $statusMap[$status] ?? ['Processing', 2, 'Your order is being processed.'];

        $items = collect(json_decode($order->cart_items, true) ?: [])
            ->map(function (array $item) {
                $product = isset($item['course_id']) ? Product::find($item['course_id']) : null;
                if (!$product) {
                    return null;
                }

                $quantity = (int) ($item['quantity'] ?? 1);
                $price = (float) ($item['price'] ?? $product->weekly_price ?? 0);

                return [
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'image' => $product->image_path ? $this->resolveImagePath($product->image_path) : asset('bawanytraders/images/logo.png'),
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $price * $quantity,
                ];
            })
            ->filter()
            ->values();

        $billing = json_decode($order->billing_address ?? '{}', true);
        if (!is_array($billing)) {
            $billing = [];
        }

        return [
            'rawOrder' => $order,
            'orderNumber' => '#BT-' . $order->id,
            'orderId' => $order->id,
            'status' => $status,
            'statusLabel' => $label,
            'statusStep' => $step,
            'statusStage' => $step > 0 ? "Step {$step} of 4" : 'Step 0 of 4',
            'statusMessage' => $message,
            'orderDate' => optional($order->created_at)->format('F j, Y') ?? now()->format('F j, Y'),
            'deliveryWindow' => $status === 'completed' ? 'Delivered' : '2 - 4 working days',
            'estimatedDelivery' => $status === 'completed' ? 'Delivered' : '2 - 4 working days',
            'total' => (float) ($order->final_total ?? $order->total ?? 0),
            'paymentMethod' => $this->formatPaymentLabel($order->payment_method),
            'address' => trim(implode(', ', array_filter([
                $billing['address'] ?? null,
                $billing['city'] ?? null,
                $billing['country'] ?? null,
            ]))),
            'email' => $billing['email'] ?? null,
            'phone' => $billing['phone'] ?? null,
            'items' => $items,
        ];
    }

    private function formatPaymentLabel(?string $paymentMethod): string
    {
        $method = trim((string) $paymentMethod);

        if ($method === '') {
            return 'Online Payment';
        }

        $normalized = strtolower($method);

        return match (true) {
            str_contains($normalized, 'cash') => 'Cash on Delivery',
            str_contains($normalized, 'cod') => 'Cash on Delivery',
            str_contains($normalized, 'easypaisa') => 'Easypaisa',
            str_contains($normalized, 'jazzcash') => 'JazzCash',
            str_contains($normalized, 'bank') => 'Bank Transfer',
            str_contains($normalized, 'card') => 'Card Payment',
            str_contains($normalized, 'paypal') => 'PayPal',
            default => ucwords($method),
        };
    }

    public function addToCart(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->orWhere('id', $slug)->firstOrFail();

        $price = $product->effective_price;

        if ($product->is_free || $price <= 0) {
            return back()->with('error', 'This product is free and cannot be added to cart.');
        }

        $quantity = max(1, (int) $request->input('quantity', 1));

        if (auth()->check()) {
            $existing = Shoppingcart::where('user_id', auth()->id())
                ->where('course_id', $product->id)
                ->cart()
                ->first();

            if ($existing) {
                $existing->quantity = (int) $existing->quantity + $quantity;
                $existing->price = $price;
                $existing->save();
            } else {
                Shoppingcart::create([
                    'user_id' => auth()->id(),
                    'course_id' => $product->id,
                    'price' => $price,
                    'quantity' => $quantity
                ]);
            }
        } else {
            $cart = $this->sessionCart();
            $existingIndex = collect($cart)->search(fn ($item) => (int) ($item['course_id'] ?? 0) === (int) $product->id);

            if ($existingIndex !== false) {
                $cart[$existingIndex]['quantity'] = (int) ($cart[$existingIndex]['quantity'] ?? 1) + $quantity;
                $cart[$existingIndex]['price'] = $price;
            } else {
                $cart[] = [
                    'id' => $product->id,
                    'course_id' => $product->id,
                    'lecture_id' => null,
                    'name' => $product->name,
                    'type' => 'Product',
                    'price' => $price,
                    'quantity' => $quantity,
                    'image_path' => $product->image_path,
                ];
            }

            $this->saveSessionCart($cart);
        }

        if ($request->expectsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            $imagePath = $product->image_path ?: 'bawanytraders/images/logo.png';
            $cleanImage = ltrim(str_replace('\\', '/', $imagePath), '/');

            return response()->json([
                'success' => true,
                'message' => 'Added to cart.',
                'cartCount' => $this->cartCount(),
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'image' => asset($cleanImage),
                    'price' => 'Rs. ' . number_format($price),
                    'quantity' => $quantity,
                    'view_cart_url' => route('shopping-cart'),
                ]
            ]);
        }

        return back()->with('success', 'Added to cart.');
    }
}
