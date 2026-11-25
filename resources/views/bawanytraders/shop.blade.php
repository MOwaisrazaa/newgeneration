@extends('bawanytraders.layouts.app')

@section('title', 'All Products | Bawany Traders Official')
@section('meta_description', 'Explore all products at Bawany Traders Official – smart gadgets, home essentials, kitchen accessories, kids items, storage solutions and everyday products with reliable delivery across Pakistan.')

@section('content')

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 15px 0; background: var(--light-gray); border-bottom: 1px solid var(--border-gray);">
    <div class="container" style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-muted);">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none;">Home</a>
      <span>/</span>
      <span style="color: var(--text-dark); font-weight: 600;">Products Catalog</span>
    </div>
  </div>

  <!-- CATALOG LAYOUT SECTION -->
  <section style="background-color: var(--white); padding: 30px 0 60px 0;">
    <div class="container">
      
      <!-- Catalog Banner -->
      <div class="catalog-hero-banner" style="background: linear-gradient(135deg, #0B1325 0%, #1A263E 100%); padding: 30px 35px; border-radius: 16px; margin-bottom: 30px; color: var(--white); display: flex; justify-content: space-between; align-items: center;">
        <div>
          <h1 style="font-size: 1.5rem; margin-bottom: 8px;">Explore Our Complete Collection</h1>
          <p style="opacity: 0.85; font-size: 0.95rem; margin: 0;">Shop premium smart accessories in Pakistan.</p>
        </div>
        <div style="font-size: 3rem; opacity: 0.25;">
          <i class="fas fa-boxes"></i>
        </div>
      </div>

      <div class="shop-catalog-layout">
        
        <!-- Sidebar Filters -->
        <aside class="filter-sidebar">
          
          <!-- Categories Filter -->
          <div class="filter-group">
            <h4 class="filter-group-title">Categories</h4>
            <ul class="filter-list">
              <li class="filter-item">
                <a href="{{ route('bawany.collection', array_filter(['q' => request('q'), 'sort' => request('sort')])) }}" 
                   class="filter-item-label" 
                   style="text-decoration: none; display: flex; justify-content: space-between; width: 100%; font-weight: {{ empty($selectedCategory) || $selectedCategory === 'all' ? '700' : '500' }}; color: {{ empty($selectedCategory) || $selectedCategory === 'all' ? 'var(--primary-teal)' : 'var(--text-dark)' }};">
                  <span>All Categories</span>
                </a>
              </li>
              @foreach($categories as $cat)
                <li class="filter-item">
                  <a href="{{ route('bawany.collection', array_filter(['category' => $cat->slug, 'q' => request('q'), 'sort' => request('sort')])) }}" 
                     class="filter-item-label" 
                     style="text-decoration: none; display: flex; justify-content: space-between; width: 100%; font-weight: {{ $selectedCategory === $cat->slug ? '700' : '500' }}; color: {{ $selectedCategory === $cat->slug ? 'var(--primary-teal)' : 'var(--text-dark)' }};">
                    <span>{{ $cat->name }}</span>
                  </a>
                </li>
              @endforeach
            </ul>
          </div>

          <!-- Sidebar Assurance Badge -->
          <div class="sidebar-badge-box">
            <div class="sidebar-badge-icon"><i class="fas fa-shield-alt"></i></div>
            <h5>Best Quality. Best Prices.</h5>
            <p>100% authentic products with official warranty and nationwide fast shipping.</p>
            <a href="{{ route('bawany.about') }}" class="sidebar-badge-link">Shop with Confidence</a>
          </div>

        </aside>

        <!-- Main Products Side -->
        <main class="catalog-main">
          
          @if($searchQuery)
            <div style="margin-bottom: 20px; background: #eef9f9; padding: 12px 20px; border-radius: 8px; color: var(--primary-teal); border-left: 4px solid var(--primary-teal);">
              Showing search results for "<strong>{{ $searchQuery }}</strong>"
            </div>
          @endif

          <!-- Utility Bar -->
          <div class="catalog-utility-bar">
            <div class="catalog-results-count">
              Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results
            </div>
            <div class="catalog-controls">
              <select class="catalog-sort-select" aria-label="Sort catalog order" onchange="location = this.value;">
                <option value="{{ route('bawany.collection', array_filter(['category' => request('category'), 'q' => request('q'), 'sort' => 'latest'])) }}" {{ $sort === 'latest' ? 'selected' : '' }}>Sort by: Latest</option>
                <option value="{{ route('bawany.collection', array_filter(['category' => request('category'), 'q' => request('q'), 'sort' => 'price_low'])) }}" {{ $sort === 'price_low' ? 'selected' : '' }}>Sort by: Price Low to High</option>
                <option value="{{ route('bawany.collection', array_filter(['category' => request('category'), 'q' => request('q'), 'sort' => 'price_high'])) }}" {{ $sort === 'price_high' ? 'selected' : '' }}>Sort by: Price High to Low</option>
                <option value="{{ route('bawany.collection', array_filter(['category' => request('category'), 'q' => request('q'), 'sort' => 'name_asc'])) }}" {{ $sort === 'name_asc' ? 'selected' : '' }}>Sort by: Name A-Z</option>
              </select>
            </div>
          </div>

          <!-- Products Grid -->
        @php
          $activeWishlistSlugs = \App\Services\WishlistService::getWishlistSlugs();
        @endphp
        <div class="catalog-products-grid" data-stagger="true">
          @forelse($products as $prod)
            @php
              $isWishlisted = in_array($prod['slug'], $activeWishlistSlugs);
            @endphp
            <div class="product-card reveal-on-scroll" id="prod-{{ $prod['slug'] }}">
              @if(!empty($prod['sale_price']) && $prod['sale_price'] < $prod['price'])
                @php
                  $discountPct = round((($prod['price'] - $prod['sale_price']) / $prod['price']) * 100);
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
                    @if(!empty($prod['is_free']))
                      <span class="price-current" style="color: #2563eb; font-weight: 600;">FREE</span>
                    @elseif(!empty($prod['sale_price']) && $prod['sale_price'] < $prod['price'])
                      <span class="price-old">Rs. {{ number_format($prod['price']) }}</span>
                      <span class="price-current">Rs. {{ number_format($prod['sale_price']) }}</span>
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
                <i class="fas fa-search" style="font-size: 2.5rem; color: var(--text-muted); margin-bottom: 15px;"></i>
                <h3>No Products Found</h3>
                <p style="color: var(--text-muted);">Try adjusting your category filter or search keywords.</p>
              </div>
            @endforelse
          </div>

          <!-- Pagination Container -->
          <div style="margin-top: 40px;">
            {{ $products->links('bawanytraders.components.pagination') }}
          </div>

        </main>

      </div>
    </div>
  </section>

@endsection
