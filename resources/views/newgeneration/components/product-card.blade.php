@props(['product'])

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
                <span class="price-current" style="color: #0d9488; font-weight: 700;">Rs. {{ number_format($salePrice) }}</span>
                <span class="price-old" style="color: #6b7280; text-decoration: line-through; margin-left: 6px; font-size: 0.85em;">Rs. {{ number_format($regularPrice) }}</span>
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
