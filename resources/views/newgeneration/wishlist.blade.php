@extends('bawanytraders.layouts.app')

@section('title', 'My Wishlist | Bawany Traders Official')
@section('meta_description', 'Manage your saved favorite items, view ratings and stock status, and add them to your cart at Bawany Traders Official.')

@section('content')

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 15px 0; background: var(--light-gray); border-bottom: 1px solid var(--border-gray);">
    <div class="container" style="display: flex; align-items: center; gap: 10px; font-size: 0.85rem; color: var(--text-muted);">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none; font-weight: 500;">Home</a>
      <span>&gt;</span>
      <span style="color: var(--dark-navy); font-weight: 600;">Wishlist</span>
    </div>
  </div>

  <!-- MAIN WISHLIST SECTION -->
  <section class="container" style="padding-top: 30px; padding-bottom: 60px;">
    
    <!-- Wishlist Header -->
    <div class="wishlist-header">
      <div class="wishlist-header-left">
        <h1>My Wishlist <span class="wishlist-count-badge" id="wishlistHeaderBadge">{{ count($products) }} {{ Str::plural('Item', count($products)) }}</span></h1>
        <p class="wishlist-subtitle">Items you love. Don't wait too long!</p>
      </div>
      <div class="wishlist-header-right">
        <a href="{{ route('bawany.collection') }}" class="btn-continue-shopping" style="padding: 10px 20px; text-decoration: none; font-size: 0.9rem;">
          <i class="fas fa-shopping-bag" style="margin-right: 8px;"></i> Explore Catalog
        </a>
      </div>
    </div>

    @if(count($products) > 0)
      <!-- Wishlist Grid -->
      <div class="wishlist-grid" id="wishlistContainerGrid">
        @foreach($products as $prod)
          <div class="wishlist-card" id="wishlist-card-{{ $prod['slug'] }}">
            <button type="button" class="wishlist-remove-btn" aria-label="Remove item" onclick="removeFromWishlist('{{ $prod['slug'] }}')">
              <i class="fas fa-times"></i>
            </button>

            <div class="wishlist-card-img skeleton-active" data-image-skeleton>
              <a href="{{ route('bawany.product', $prod['slug']) }}">
                <img src="{{ $prod['image'] }}" alt="{{ $prod['name'] }}" class="skeleton-img" loading="lazy">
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

            <h4>
              <a href="{{ route('bawany.product', $prod['slug']) }}">{{ $prod['name'] }}</a>
            </h4>

            <div class="wishlist-rating-row">
              <div class="wishlist-stars" style="color: #ffc107;">
                @php
                  $ratingVal = round($prod['average_rating'] ?? 5);
                @endphp
                @for($i = 1; $i <= 5; $i++)
                  <i class="{{ $i <= $ratingVal ? 'fas' : 'far' }} fa-star"></i>
                @endfor
              </div>
              <span class="wishlist-review-count">({{ $prod['rating_count'] ?? 0 }})</span>
            </div>

            <div class="wishlist-price-box">
              @if(!empty($prod['is_free']))
                <span class="wishlist-current-price" style="color: #2563eb; font-weight: 600;">FREE</span>
              @elseif(!empty($prod['sale_price']) && $prod['sale_price'] < $prod['price'])
                @php
                  $discountPct = round((($prod['price'] - $prod['sale_price']) / $prod['price']) * 100);
                @endphp
                <span class="wishlist-current-price">Rs. {{ number_format($prod['sale_price']) }}</span>
                <span class="wishlist-original-price">Rs. {{ number_format($prod['price']) }}</span>
                <span class="wishlist-discount-badge">-{{ $discountPct }}%</span>
              @else
                <span class="wishlist-current-price">Rs. {{ number_format($prod['price']) }}</span>
              @endif
            </div>

            <div class="wishlist-stock">
              @if(($prod['stock'] ?? 1) > 0)
                <i class="fas fa-circle" style="color: #2ecc71;"></i> In Stock
              @else
                <i class="fas fa-circle" style="color: #e74c3c;"></i> Out of Stock
              @endif
            </div>

            <div class="wishlist-card-actions">
              @if(!empty($prod['is_free']))
                <a href="{{ route('bawany.product', $prod['slug']) }}" class="btn-add-to-cart-outline" style="flex: 1; text-align: center; text-decoration: none; display: block;"><i class="fas fa-eye"></i> View Details</a>
              @else
                <form action="{{ route('bawany.cart.add', $prod['slug']) }}" method="POST" style="flex: 1;">
                  @csrf
                  <button type="submit" class="btn-add-to-cart-outline" style="width: 100%;">
                    <i class="fas fa-shopping-cart"></i> Move to Cart
                  </button>
                </form>
              @endif
              <button type="button" class="wishlist-heart-btn active" aria-label="Saved to wishlist" onclick="removeFromWishlist('{{ $prod['slug'] }}')">
                <i class="fas fa-heart"></i>
              </button>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Explore Banner -->
      <div class="wishlist-explore-banner" style="margin-top: 40px;">
        <div class="explore-heart-icon">
          <i class="far fa-heart"></i>
        </div>
        <div class="explore-text">
          <h3>Looking for more?</h3>
          <p>Explore more products and find something you'll love.</p>
        </div>
        <a href="{{ route('bawany.collection') }}" class="btn-continue-shopping" style="text-decoration: none;">Continue Shopping</a>
      </div>
    @else
      <!-- Empty State -->
      <div class="wishlist-empty-state" style="padding: 60px 20px; text-align: center; background: var(--white); border-radius: 16px; border: 1px dashed var(--border-gray); margin-top: 20px;">
        <div class="empty-icon-wrapper" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 15px;">
          <i class="far fa-heart"></i>
        </div>
        <h2 style="font-size: 1.5rem; margin-bottom: 8px; color: var(--dark-navy);">Your wishlist is empty</h2>
        <p style="color: var(--text-muted); margin-bottom: 25px;">Explore our catalog of premium baby care and exciting ride-on toys to save your favorite items!</p>
        <a href="{{ route('bawany.collection') }}" class="btn btn-teal" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; text-decoration: none; border-radius: 8px; font-weight: 600;">
          <i class="fas fa-shopping-bag"></i> Explore Catalog
        </a>
      </div>
    @endif

  </section>

  @push('scripts')
    <script>
      function removeFromWishlist(slug) {
        fetch('{{ route('bawany.wishlist.toggle') }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({ slug: slug })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const card = document.getElementById('wishlist-card-' + slug);
            if (card) card.remove();
            
            const badge = document.getElementById('wishlistBadge');
            if (badge) badge.textContent = data.count;
            
            const headerBadge = document.getElementById('wishlistHeaderBadge');
            if (headerBadge) headerBadge.textContent = data.count + ' ' + (data.count === 1 ? 'Item' : 'Items');
            
            if (data.count === 0) location.reload();
            
            if (typeof showToast === 'function') {
              showToast('Removed item from wishlist.', 'fa-heart');
            }
          }
        })
        .catch(err => console.error(err));
      }
    </script>
  @endpush

@endsection
