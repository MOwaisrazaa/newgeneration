@extends('newgeneration.layouts.app')

@section('title', $pageTitle)
@section('meta_description', $pageDescription)

@section('content')

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 15px 0; background: var(--light-gray); border-bottom: 1px solid var(--border-gray);">
    <div class="container" style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-muted);">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none;">Home</a>
      <span>/</span>
      <a href="{{ route('bawany.collection') }}" style="color: var(--primary-teal); text-decoration: none;">Categories</a>
      <span>/</span>
      <span style="color: var(--text-dark); font-weight: 600;">{{ $collectionLabel }}</span>
    </div>
  </div>

  <!-- CATEGORY HERO & PRODUCTS SECTION -->
  <section style="background-color: var(--white); padding: 30px 0 60px 0;">
    <div class="container">
      
      <!-- Category Banner -->
      <div class="catalog-hero-banner" style="background: linear-gradient(135deg, #153D30 0%, #1A263E 100%); padding: 35px; border-radius: 16px; margin-bottom: 35px; color: var(--white);">
        <h1 style="font-size: 2rem; margin-bottom: 8px;">{{ $collectionLabel }}</h1>
        <p style="opacity: 0.85; font-size: 0.95rem; margin: 0; max-width: 700px;">{{ $pageDescription }}</p>
      </div>

      <!-- Products Grid -->
        @php
          $activeWishlistSlugs = \App\Services\WishlistService::getWishlistSlugs();
        @endphp
        @forelse($products as $prod)
          @php
            $isWishlisted = in_array($prod['slug'], $activeWishlistSlugs);
          @endphp
          <div class="product-card reveal-on-scroll" id="prod-{{ $prod['slug'] }}">
            @php
              $hasCatSaleBadge = !empty($prod['has_valid_sale']) || (!empty($prod['sale_price']) && (float)$prod['sale_price'] > 0 && (float)$prod['price'] > 0 && (float)$prod['sale_price'] < (float)$prod['price']);
            @endphp
            @if($hasCatSaleBadge)
              @php
                $regularVal = (float)($prod['price'] ?? $prod['weekly_price'] ?? 0);
                $saleVal = (float)$prod['sale_price'];
                $discountPct = (!empty($prod['discount_pct']) && $prod['discount_pct'] > 0) ? $prod['discount_pct'] : (int)round((($regularVal - $saleVal) / $regularVal) * 100);
              @endphp
              <span class="product-badge">-{{ $discountPct }}%</span>
            @endif

            <button type="button" class="wishlist-btn-corner {{ $isWishlisted ? 'active' : '' }}" data-wishlist-slug="{{ $prod['slug'] }}" aria-label="Toggle wishlist" onclick="toggleWishlist('{{ $prod['slug'] }}', this)">
              <i class="{{ $isWishlisted ? 'fas' : 'far' }} fa-heart"></i>
            </button>

            <div class="product-img-wrapper skeleton-active" data-image-skeleton>
              <div class="product-img-bg" style="background-image: url('{{ $prod['image'] }}');"></div>
              <a href="{{ route('bawany.product', $prod['slug']) }}">
                <img src="{{ $prod['image'] }}" alt="{{ $prod['name'] }}" class="product-img-main skeleton-img" loading="lazy">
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
                <a href="{{ route('bawany.product', $prod['slug']) }}">{{ $prod['name'] }}</a>
              </h3>
              
              <div class="product-rating">
                @php
                  $ratingVal = round($prod['average_rating'] ?? 5);
                @endphp
                @for($i = 1; $i <= 5; $i++)
                  <i class="{{ $i <= $ratingVal ? 'fas' : 'far' }} fa-star"></i>
                @endfor
                <span class="rating-count">({{ $prod['rating_count'] ?? 0 }})</span>
              </div>
              
              <div class="product-price">
                @php
                  $hasCatSale = !empty($prod['has_valid_sale']) || (!empty($prod['sale_price']) && (float)$prod['sale_price'] > 0 && (float)$prod['price'] > 0 && (float)$prod['sale_price'] < (float)$prod['price']);
                @endphp
                @if(!empty($prod['is_free']))
                  <span class="price-current" style="color: #2563eb; font-weight: 600;">FREE</span>
                @elseif($hasCatSale)
                  <span class="price-current" style="color: #176B4D; font-weight: 700;">Rs. {{ number_format($prod['sale_price']) }}</span>
                  <span class="price-old" style="color: #6b7280; text-decoration: line-through; margin-left: 6px; font-size: 0.85em;">Rs. {{ number_format($prod['price']) }}</span>
                @else
                  <span class="price-current">Rs. {{ number_format($prod['price']) }}</span>
                @endif
              </div>

              @if(!empty($prod['is_free']))
                <a href="{{ route('bawany.product', $prod['slug']) }}" class="add-to-cart-btn" style="display: block; text-align: center; text-decoration: none; background: #1f2937;"><i class="fas fa-eye"></i> View Details</a>
              @else
                <form action="{{ route('bawany.cart.add', $prod['slug']) }}" method="POST">
                  @csrf
                  <button type="submit" class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                </form>
              @endif
            </div>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: var(--white); border-radius: 12px; border: 1px dashed var(--border-gray);">
            <i class="fas fa-box-open" style="font-size: 2.5rem; color: var(--text-muted); margin-bottom: 15px;"></i>
            <h3>No Products in this Category</h3>
            <p style="color: var(--text-muted);">Please check back soon for updates to our {{ $collectionLabel }} inventory.</p>
          </div>
        @endforelse
      </div>

    </div>
  </section>

@endsection
