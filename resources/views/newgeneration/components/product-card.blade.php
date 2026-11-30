@props(['product', 'variant' => 'default'])

@php
    // Safe extraction of fields whether product is passed as array or Eloquent model
    if (is_array($product)) {
        $slug = $product['slug'] ?? $product['id'] ?? '';
        $name = $product['name'] ?? '';
        $regularPrice = (float) ($product['price'] ?? $product['weekly_price'] ?? 0);
        $rawSalePrice = isset($product['sale_price']) && $product['sale_price'] !== null && $product['sale_price'] !== '' ? (float) $product['sale_price'] : null;
        $image = $product['image'] ?? asset('bawanytraders/assets/baby_products.png');
        $tag = $product['badge'] ?? null;
        $ratingCount = (int) ($product['rating_count'] ?? $product['reviews'] ?? 0);
        $averageRating = (float) ($product['average_rating'] ?? $product['rating'] ?? 0.0);
        $discountPct = (int) ($product['discount_pct'] ?? 0);
    } else {
        $slug = $product->slug;
        $name = $product->name;
        $regularPrice = (float) ($product->price ?? $product->regular_price ?? 0);
        $rawSalePrice = isset($product->sale_price) ? (float) $product->sale_price : null;
        $image = $product->image_url ?? $product->image;
        $ratingCount = (int) ($product->rating_count ?? 0);
        $averageRating = (float) ($product->average_rating ?? 0.0);
        $discountPct = (int) ($product->discount_pct ?? 0);
        
        $tag = null;
        if ($regularPrice > 20000) {
            $tag = 'Best Seller';
        } elseif ($regularPrice < 1000) {
            $tag = 'New';
        }
    }

    $isOnSale = (!is_null($rawSalePrice) && (float)$rawSalePrice > 0 && $regularPrice > 0 && (float)$rawSalePrice < $regularPrice);
    $salePrice = $isOnSale ? (float)$rawSalePrice : null;

    if ($isOnSale && $discountPct <= 0 && $regularPrice > 0) {
        $discountPct = (int) round((($regularPrice - $salePrice) / $regularPrice) * 100);
    }

    $activeWishlistSlugs = \App\Services\WishlistService::getWishlistSlugs();
    $isWishlisted = in_array($slug, $activeWishlistSlugs);

    $detailUrl = route('bawany.product', ['slug' => $slug]);
    $addCartUrl = route('bawany.cart.add', ['slug' => $slug]);
    $ratingVal = (int) round($averageRating > 0 ? $averageRating : 5);
@endphp

@if($variant === 'featured')
<div class="product-card ng-fc-card reveal-on-scroll" id="prod-{{ $slug }}">
    <div class="product-img-wrapper skeleton-active ng-fc-img-wrap" data-image-skeleton>
        <div class="product-img-bg" style="background-image: url('{{ $image }}');"></div>
        <a href="{{ $detailUrl }}" aria-label="{{ $name }}">
            <img src="{{ $image }}" alt="{{ $name }}" class="product-img-main skeleton-img" loading="lazy">
        </a>
        <div class="skeleton-fallback">
            <svg class="skeleton-fallback-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                <polyline points="21 15 16 10 5 21"></polyline>
            </svg>
            <span class="skeleton-fallback-text">Image unavailable</span>
        </div>
    </div>

    <div class="product-info ng-fc-info">
        <h3 class="product-title ng-fc-title" title="{{ $name }}">
            <a href="{{ $detailUrl }}" aria-label="{{ $name }}">{{ $name }}</a>
        </h3>

        <div class="ng-fc-divider" aria-hidden="true"></div>

        <div class="product-price ng-fc-price">
            @if($isOnSale)
                <span class="price-old ng-fc-price-old">Rs. {{ number_format($regularPrice) }}</span>
                <span class="price-current ng-fc-price-current">Rs. {{ number_format($salePrice) }}</span>
            @else
                <span class="price-current ng-fc-price-current">Rs. {{ number_format($regularPrice) }}</span>
            @endif
        </div>

        <div class="ng-fc-actions">
            <a href="{{ $detailUrl }}"
               class="ng-fc-icon-btn ng-fc-quickview-btn"
               title="Quick View"
               aria-label="Quick View {{ $name }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </a>

            <button type="button"
                    class="wishlist-btn-corner ng-fc-icon-btn ng-fc-wishlist-btn {{ $isWishlisted ? 'active' : '' }}"
                    data-wishlist-slug="{{ $slug }}"
                    data-product-slug="{{ $slug }}"
                    data-name="{{ $name }}"
                    title="Wishlist"
                    aria-label="Toggle wishlist for {{ $name }}"
                    onclick="toggleWishlist('{{ $slug }}', this)">
                <i class="{{ $isWishlisted ? 'fas' : 'far' }} fa-heart"></i>
            </button>

            <form action="{{ $addCartUrl }}" method="POST" class="ng-fc-cart-form">
                @csrf
                <button type="submit" class="add-to-cart-btn ng-fc-cart-btn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span>Add to cart</span>
                </button>
            </form>
        </div>
    </div>
</div>
@else
<div class="product-card reveal-on-scroll" id="prod-{{ $slug }}">
    @if($isOnSale)
        <span class="product-badge">-{{ $discountPct }}%</span>
    @elseif($tag)
        <span class="product-badge">{{ $tag }}</span>
    @endif
    
    <button type="button" 
            class="wishlist-btn-corner {{ $isWishlisted ? 'active' : '' }}" 
            data-wishlist-slug="{{ $slug }}" 
            data-product-slug="{{ $slug }}" 
            data-name="{{ $name }}"
            aria-label="Toggle wishlist" 
            onclick="toggleWishlist('{{ $slug }}', this)">
        <i class="{{ $isWishlisted ? 'fas' : 'far' }} fa-heart"></i>
    </button>
    
    <div class="product-img-wrapper skeleton-active" data-image-skeleton>
        <div class="product-img-bg" style="background-image: url('{{ $image }}');"></div>
        <a href="{{ $detailUrl }}">
            <img src="{{ $image }}" alt="{{ $name }}" class="product-img-main skeleton-img" loading="lazy">
        </a>
        <div class="skeleton-fallback">
            <svg class="skeleton-fallback-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                <polyline points="21 15 16 10 5 21"></polyline>
            </svg>
            <span class="skeleton-fallback-text">Image unavailable</span>
        </div>
    </div>
    
    <div class="product-info">
        <h3 class="product-title">
            <a href="{{ $detailUrl }}">{{ $name }}</a>
        </h3>
        
        <div class="product-rating">
            @if($ratingCount > 0)
                @for($i = 1; $i <= 5; $i++)
                    <i class="{{ $i <= $ratingVal ? 'fas' : 'far' }} fa-star"></i>
                @endfor
                <span class="rating-count">({{ $ratingCount }})</span>
            @else
                <span class="rating-empty-label" style="color: #718096; font-weight: 600; font-size: 0.78rem;">No reviews yet</span>
            @endif
        </div>
        
        <div class="product-price">
            @if($isOnSale)
                <span class="price-current">Rs. {{ number_format($salePrice) }}</span>
                <span class="price-old">Rs. {{ number_format($regularPrice) }}</span>
            @else
                <span class="price-current">Rs. {{ number_format($regularPrice) }}</span>
            @endif
        </div>

        <form action="{{ $addCartUrl }}" method="POST" style="margin-top: auto; width: 100%;">
            @csrf
            <button type="submit" class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
        </form>
    </div>
</div>
@endif
