@extends('bawanytraders.layouts.app')

@section('title', $page->title . ' | Bawany Traders Official')

@section('content')

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 15px 0; background: var(--bg-light); border-bottom: 1px solid var(--border-color);">
    <div class="container" style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-muted);">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none;">Home</a>
      <span>/</span>
      <span style="color: var(--text-dark); font-weight: 600;">{{ $page->title }}</span>
    </div>
  </div>

  <section style="padding: 40px 0 60px;">
    <div class="container">
      
      <div style="background: linear-gradient(135deg, #0B1325 0%, #1A263E 100%); padding: 35px; border-radius: 16px; margin-bottom: 35px; color: var(--white);">
        <h1 style="font-size: 2rem; margin-bottom: 8px;">{{ $page->title }}</h1>
        @if($page->description)
          <p style="opacity: 0.85; font-size: 0.95rem; margin: 0;">{{ $page->description }}</p>
        @endif
      </div>

      @if($products->count() > 0)
        <div class="products-grid" data-stagger="true">
          @foreach($products as $prod)
            <div class="product-card reveal-on-scroll">
              @php
                $hasPageSale = !empty($prod['has_valid_sale']) || (!empty($prod['sale_price']) && (float)$prod['sale_price'] > 0 && (float)$prod['price'] > 0 && (float)$prod['sale_price'] < (float)$prod['price']);
              @endphp
              @if($hasPageSale)
                @php
                  $regularVal = (float)($prod['price'] ?? $prod['weekly_price'] ?? 0);
                  $saleVal = (float)$prod['sale_price'];
                  $discountPct = (!empty($prod['discount_pct']) && $prod['discount_pct'] > 0) ? $prod['discount_pct'] : (int)round((($regularVal - $saleVal) / $regularVal) * 100);
                @endphp
                <div class="product-badge">-{{ $discountPct }}%</div>
              @endif

              <div class="product-image-container skeleton-active" data-image-skeleton>
                <div class="product-img-bg" style="background-image: url('{{ $prod['image'] }}');"></div>
                <a href="{{ route('bawany.product', $prod['slug']) }}">
                  <img src="{{ $prod['image'] }}" alt="{{ $prod['name'] }}" class="product-image product-img-main skeleton-img" loading="lazy">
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
                <span class="product-category">{{ $prod['type'] }}</span>
                <h3 class="product-title">
                  <a href="{{ route('bawany.product', $prod['slug']) }}">{{ $prod['name'] }}</a>
                </h3>

                <div class="product-price">
                  @if(!empty($prod['is_free']))
                    <span class="price-current" style="color: #2563eb; font-weight: 600;">FREE</span>
                  @elseif($hasPageSale)
                    <span class="price-current" style="color: #0d9488; font-weight: 700;">Rs. {{ number_format($prod['sale_price']) }}</span>
                    <span class="price-old" style="color: #6b7280; text-decoration: line-through; margin-left: 6px; font-size: 0.85em;">Rs. {{ number_format($prod['price']) }}</span>
                  @else
                    <span class="price-current">Rs. {{ number_format($prod['price']) }}</span>
                  @endif
                </div>

                <div style="display: flex; gap: 8px; margin-top: 12px;">
                  @if(!empty($prod['is_free']))
                    <a href="{{ route('bawany.product', $prod['slug']) }}" class="add-to-cart-btn" style="flex: 1; text-align: center; text-decoration: none; background: #1f2937; width: 100%;"><i class="fas fa-eye"></i> View Details</a>
                  @else
                    <form action="{{ route('bawany.cart.add', $prod['slug']) }}" method="POST" style="flex: 1;">
                      @csrf
                      <button type="submit" class="add-to-cart-btn" style="width: 100%;">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                      </button>
                    </form>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif

    </div>
  </section>

@endsection
