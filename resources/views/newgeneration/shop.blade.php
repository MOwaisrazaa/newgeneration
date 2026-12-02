@extends('newgeneration.layouts.app')

@section('title', 'Shop | New Generation')
@section('meta_description', 'Explore all products at New Generation – smart gadgets, home essentials, kitchen accessories, kids items, storage solutions and everyday products with reliable delivery across Pakistan.')

@section('content')
<section class="ng-shop-page">
  <div class="ng-shop-container">

    <!-- Compact Breadcrumb -->
    <nav class="ng-shop-breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">HOME</a>
      <span aria-hidden="true">/</span>
      <span>SHOP</span>
    </nav>

    @php
      $boundMin = (int) ($catalogMinPrice ?? 0);
      $boundMax = (int) ($catalogMaxPrice ?? 15000);
      $curMin = !is_null($minPrice ?? null) ? max($boundMin, min($boundMax, (int) $minPrice)) : $boundMin;
      $curMax = !is_null($maxPrice ?? null) ? max($boundMin, min($boundMax, (int) $maxPrice)) : $boundMax;
      if ($curMin > $curMax) {
        $curMin = $boundMin;
      }
      $isPriceFiltered = (!is_null($minPrice ?? null) && $curMin > $boundMin) || (!is_null($maxPrice ?? null) && $curMax < $boundMax);
      $baseQuery = array_filter([
        'category' => request('category'),
        'q' => request('q'),
        'sort' => request('sort'),
        'min_price' => request('min_price'),
        'max_price' => request('max_price'),
      ], fn ($v) => $v !== null && $v !== '');
    @endphp

    <!-- Header Row: Left Title + Center Price Filter + Right Grid Layout Controls -->
    <div class="ng-shop-header-row">
      <div class="ng-shop-title-group">
        <h1 class="ng-shop-heading">Shop</h1>
        @if($searchQuery)
          <span class="ng-shop-active-filter">
            Search: &ldquo;{{ $searchQuery }}&rdquo;
            <a href="{{ route('bawany.collection', array_diff_key($baseQuery, ['q' => 1])) }}" aria-label="Clear search">&times;</a>
          </span>
        @endif
      </div>

      <!-- Center: Dual-Handle Price Range Filter -->
      <form action="{{ route('bawany.collection') }}" method="GET" class="ng-shop-price-filter" id="shopPriceForm" aria-label="Filter products by price">
        @if(request('category'))
          <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        @if(request('q'))
          <input type="hidden" name="q" value="{{ request('q') }}">
        @endif
        @if(request('sort'))
          <input type="hidden" name="sort" value="{{ request('sort') }}">
        @endif

        <div class="ng-shop-price-top">
          <span class="ng-shop-price-label">Price</span>
          <div class="ng-shop-slider-wrap" data-bound-min="{{ $boundMin }}" data-bound-max="{{ $boundMax }}">
            <div class="ng-shop-slider-track"></div>
            <div class="ng-shop-slider-range" id="shopSliderRange"></div>
            <input type="range"
                   class="ng-shop-range-input ng-shop-range-min"
                   id="shopRangeMin"
                   min="{{ $boundMin }}"
                   max="{{ $boundMax }}"
                   value="{{ $curMin }}"
                   aria-label="Minimum price slider">
            <input type="range"
                   class="ng-shop-range-input ng-shop-range-max"
                   id="shopRangeMax"
                   min="{{ $boundMin }}"
                   max="{{ $boundMax }}"
                   value="{{ $curMax }}"
                   aria-label="Maximum price slider">
          </div>
          @if($isPriceFiltered)
            <a href="{{ route('bawany.collection', array_diff_key($baseQuery, ['min_price' => 1, 'max_price' => 1])) }}"
               class="ng-shop-price-reset"
               title="Reset price filter"
               aria-label="Reset price filter">Reset</a>
          @endif
        </div>

        <div class="ng-shop-price-inputs">
          <label class="ng-shop-price-box">
            <span class="ng-shop-currency">Rs.</span>
            <input type="number"
                   name="min_price"
                   id="shopMinPriceInput"
                   class="ng-shop-price-num"
                   min="{{ $boundMin }}"
                   max="{{ $boundMax }}"
                   value="{{ $curMin }}"
                   aria-label="Minimum price">
          </label>
          <span class="ng-shop-price-dash" aria-hidden="true">-</span>
          <label class="ng-shop-price-box">
            <span class="ng-shop-currency">Rs.</span>
            <input type="number"
                   name="max_price"
                   id="shopMaxPriceInput"
                   class="ng-shop-price-num"
                   min="{{ $boundMin }}"
                   max="{{ $boundMax }}"
                   value="{{ $curMax }}"
                   aria-label="Maximum price">
          </label>
        </div>
      </form>

      <!-- 4 / 3 / 2 Column Grid Switcher (Desktop) -->
      <div class="ng-shop-grid-controls" role="group" aria-label="Product grid column layout">
        <button type="button" class="ng-shop-grid-btn is-active" data-cols="4" aria-label="Four columns layout" aria-pressed="true" title="4 Columns">
          <svg width="58" height="26" viewBox="0 0 58 26" fill="none" aria-hidden="true">
            <rect x="0.75" y="0.75" width="56.5" height="24.5" rx="2" stroke="currentColor" stroke-width="1.2"/>
            <rect x="5" y="4.5" width="9" height="17" rx="0.8" fill="currentColor"/>
            <rect x="17.5" y="4.5" width="9" height="17" rx="0.8" fill="currentColor"/>
            <rect x="30" y="4.5" width="9" height="17" rx="0.8" fill="currentColor"/>
            <rect x="42.5" y="4.5" width="9" height="17" rx="0.8" fill="currentColor"/>
          </svg>
        </button>
        <button type="button" class="ng-shop-grid-btn" data-cols="3" aria-label="Three columns layout" aria-pressed="false" title="3 Columns">
          <svg width="44" height="26" viewBox="0 0 44 26" fill="none" aria-hidden="true">
            <rect x="0.75" y="0.75" width="42.5" height="24.5" rx="2" stroke="currentColor" stroke-width="1.2"/>
            <rect x="5" y="4.5" width="9" height="17" rx="0.8" fill="currentColor"/>
            <rect x="17.5" y="4.5" width="9" height="17" rx="0.8" fill="currentColor"/>
            <rect x="30" y="4.5" width="9" height="17" rx="0.8" fill="currentColor"/>
          </svg>
        </button>
        <button type="button" class="ng-shop-grid-btn" data-cols="2" aria-label="Two columns layout" aria-pressed="false" title="2 Columns">
          <svg width="30" height="26" viewBox="0 0 30 26" fill="none" aria-hidden="true">
            <rect x="0.75" y="0.75" width="28.5" height="24.5" rx="2" stroke="currentColor" stroke-width="1.2"/>
            <rect x="4.75" y="4.5" width="8.75" height="17" rx="0.8" fill="currentColor"/>
            <rect x="16.5" y="4.5" width="8.75" height="17" rx="0.8" fill="currentColor"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Sorting Pills + Compact Category Popover -->
    <div class="ng-shop-toolbar">
      <div class="ng-shop-sort-wrap">
        <span class="ng-shop-sort-label">Sort By:</span>
        <div class="ng-shop-sort-pills" role="navigation" aria-label="Sort products">
          <a href="{{ route('bawany.collection', array_merge($baseQuery, ['sort' => 'latest'])) }}"
             class="ng-shop-sort-pill {{ ($sort === 'latest' || empty($sort)) ? 'is-active' : '' }}">New Arrivals</a>
          <a href="{{ route('bawany.collection', array_merge($baseQuery, ['sort' => 'price_low'])) }}"
             class="ng-shop-sort-pill {{ $sort === 'price_low' ? 'is-active' : '' }}">Price: Low to High</a>
          <a href="{{ route('bawany.collection', array_merge($baseQuery, ['sort' => 'price_high'])) }}"
             class="ng-shop-sort-pill {{ $sort === 'price_high' ? 'is-active' : '' }}">Price: High to Low</a>
          <a href="{{ route('bawany.collection', array_merge($baseQuery, ['sort' => 'name_asc'])) }}"
             class="ng-shop-sort-pill {{ $sort === 'name_asc' ? 'is-active' : '' }}">Name: A to Z</a>
        </div>
      </div>

      @php
        $activeCatObj = (!empty($selectedCategory) && $selectedCategory !== 'all')
          ? $categories->firstWhere('slug', $selectedCategory)
          : null;
      @endphp
      <div class="ng-shop-cat-popover" id="shopCategoryPopover">
        <button type="button"
                class="ng-shop-cat-trigger {{ $activeCatObj ? 'is-active' : '' }}"
                id="shopCategoryBtn"
                aria-haspopup="true"
                aria-expanded="false"
                aria-controls="shopCategoryMenu">
          <span>{{ $activeCatObj ? $activeCatObj->name : 'Categories' }}</span>
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="6 9 12 15 18 9"></polyline>
          </svg>
        </button>
        <div class="ng-shop-cat-menu" id="shopCategoryMenu" role="menu" aria-label="Filter by category">
          <a href="{{ route('bawany.collection', array_diff_key($baseQuery, ['category' => 1])) }}"
             class="ng-shop-cat-item {{ empty($selectedCategory) || $selectedCategory === 'all' ? 'is-active' : '' }}"
             role="menuitem">All Categories</a>
          @foreach($categories as $cat)
            <a href="{{ route('bawany.collection', array_merge($baseQuery, ['category' => $cat->slug])) }}"
               class="ng-shop-cat-item {{ $selectedCategory === $cat->slug ? 'is-active' : '' }}"
               role="menuitem">{{ $cat->name }}</a>
          @endforeach
        </div>
      </div>
    </div>

    <div class="ng-shop-divider" aria-hidden="true"></div>

    <!-- Products Grid -->
    @php
      $activeWishlistSlugs = \App\Services\WishlistService::getWishlistSlugs();
    @endphp
    <div class="ng-shop-grid" id="shopProductsGrid" data-shop-cols="4">
      @forelse($products as $prod)
        @php
          $slug = $prod['slug'] ?? '';
          $name = $prod['name'] ?? '';
          $regularPrice = (float) ($prod['price'] ?? 0);
          $rawSalePrice = isset($prod['sale_price']) && $prod['sale_price'] !== null && $prod['sale_price'] !== '' ? (float) $prod['sale_price'] : null;
          $isOnSale = (!is_null($rawSalePrice) && $rawSalePrice > 0 && $regularPrice > 0 && $rawSalePrice < $regularPrice);
          $isWishlisted = in_array($slug, $activeWishlistSlugs);
          $detailUrl = route('bawany.product', $slug);
          $addCartUrl = route('bawany.cart.add', $slug);
          $isOutOfStock = isset($prod['stock_quantity']) && (int) $prod['stock_quantity'] <= 0;
        @endphp
        <article class="product-card ng-shop-card" id="prod-{{ $slug }}">
          <div class="ng-shop-img-wrap skeleton-active" data-image-skeleton>
            @if($isOnSale)
              @php $discountPct = (int) round((($regularPrice - $rawSalePrice) / $regularPrice) * 100); @endphp
              <span class="ng-shop-badge">-{{ $discountPct }}%</span>
            @elseif($isOutOfStock)
              <span class="ng-shop-badge ng-shop-badge-oos">Out of Stock</span>
            @endif
            <a href="{{ $detailUrl }}" class="ng-shop-img-link" aria-label="{{ $name }}">
              <img src="{{ $prod['image'] }}" alt="{{ $name }}" class="ng-shop-img skeleton-img" loading="lazy">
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

          <div class="ng-shop-info">
            <h2 class="ng-shop-title" title="{{ $name }}">
              <a href="{{ $detailUrl }}">{{ $name }}</a>
            </h2>

            <div class="ng-shop-card-sep" aria-hidden="true"></div>

            <div class="ng-shop-price">
              @if(!empty($prod['is_free']))
                <span class="ng-shop-price-cur ng-shop-price-free">FREE</span>
              @elseif($isOnSale)
                <span class="ng-shop-price-old">Rs. {{ number_format($regularPrice) }}</span>
                <span class="ng-shop-price-cur">Rs. {{ number_format($rawSalePrice) }}</span>
              @else
                <span class="ng-shop-price-cur">Rs. {{ number_format($regularPrice) }}</span>
              @endif
            </div>

            <div class="ng-shop-actions">
              <a href="{{ $detailUrl }}" class="ng-shop-icon-btn" title="View Product" aria-label="View {{ $name }}">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
              </a>

              <button type="button"
                      class="ng-shop-icon-btn ng-shop-wish-btn {{ $isWishlisted ? 'active' : '' }}"
                      data-wishlist-slug="{{ $slug }}"
                      data-product-slug="{{ $slug }}"
                      data-name="{{ $name }}"
                      title="Wishlist"
                      aria-label="Toggle wishlist for {{ $name }}"
                      onclick="toggleWishlist('{{ $slug }}', this)">
                <i class="{{ $isWishlisted ? 'fas' : 'far' }} fa-heart"></i>
              </button>

              @if(!empty($prod['is_free']))
                <a href="{{ $detailUrl }}" class="ng-shop-cart-btn ng-shop-cart-link">
                  <span>View Details</span>
                </a>
              @elseif($isOutOfStock)
                <button type="button" class="ng-shop-cart-btn is-disabled" disabled>
                  <span>Out of Stock</span>
                </button>
              @else
                <form action="{{ $addCartUrl }}" method="POST" class="ng-shop-cart-form">
                  @csrf
                  <button type="submit" class="add-to-cart-btn ng-shop-cart-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M3.5 5h2.4l1.9 9.2a1.6 1.6 0 0 0 1.56 1.3h8.34a1.6 1.6 0 0 0 1.56-1.25L20.5 8H6.6"></path>
                      <line x1="8.2" y1="11.6" x2="18.6" y2="11.6"></line>
                      <circle cx="9.8" cy="19.2" r="1.25"></circle>
                      <circle cx="17.4" cy="19.2" r="1.25"></circle>
                    </svg>
                    <span>Add to cart</span>
                  </button>
                </form>
              @endif
            </div>
          </div>
        </article>
      @empty
        <div class="ng-shop-empty">
          <i class="fas fa-search"></i>
          <h3>No Products Found</h3>
          <p>Try adjusting your category filter or search keywords.</p>
        </div>
      @endforelse
    </div>

    <!-- Pagination -->
    <div class="ng-shop-pagination">
      {{ $products->links('newgeneration.components.pagination') }}
    </div>

  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var grid = document.getElementById('shopProductsGrid');
  var btns = document.querySelectorAll('.ng-shop-grid-btn');
  if (grid && btns.length) {
    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var cols = btn.getAttribute('data-cols') || '4';
        grid.setAttribute('data-shop-cols', cols);
        btns.forEach(function (b) {
          var active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
      });
    });
  }

  var catWrap = document.getElementById('shopCategoryPopover');
  var catBtn = document.getElementById('shopCategoryBtn');
  if (catWrap && catBtn) {
    catBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      var isOpen = catWrap.classList.toggle('is-open');
      catBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) {
      if (!catWrap.contains(e.target)) {
        catWrap.classList.remove('is-open');
        catBtn.setAttribute('aria-expanded', 'false');
      }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && catWrap.classList.contains('is-open')) {
        catWrap.classList.remove('is-open');
        catBtn.setAttribute('aria-expanded', 'false');
        catBtn.focus();
      }
    });
  }

  var priceForm = document.getElementById('shopPriceForm');
  var rangeMin = document.getElementById('shopRangeMin');
  var rangeMax = document.getElementById('shopRangeMax');
  var inputMin = document.getElementById('shopMinPriceInput');
  var inputMax = document.getElementById('shopMaxPriceInput');
  var rangeFill = document.getElementById('shopSliderRange');

  if (priceForm && rangeMin && rangeMax && inputMin && inputMax && rangeFill) {
    var boundMin = parseInt(rangeMin.min, 10) || 0;
    var boundMax = parseInt(rangeMax.max, 10) || 15000;
    var span = Math.max(1, boundMax - boundMin);

    function paintTrack() {
      var minVal = parseInt(rangeMin.value, 10);
      var maxVal = parseInt(rangeMax.value, 10);
      var leftPct = ((minVal - boundMin) / span) * 100;
      var rightPct = ((maxVal - boundMin) / span) * 100;
      rangeFill.style.left = leftPct + '%';
      rangeFill.style.width = Math.max(0, rightPct - leftPct) + '%';
    }

    function syncFromSlider(isMin) {
      var minVal = parseInt(rangeMin.value, 10);
      var maxVal = parseInt(rangeMax.value, 10);
      if (minVal > maxVal) {
        if (isMin) {
          minVal = maxVal;
          rangeMin.value = minVal;
        } else {
          maxVal = minVal;
          rangeMax.value = maxVal;
        }
      }
      inputMin.value = minVal;
      inputMax.value = maxVal;
      paintTrack();
    }

    function syncFromInput(isMin) {
      var minVal = parseInt(inputMin.value, 10);
      var maxVal = parseInt(inputMax.value, 10);
      if (isNaN(minVal)) minVal = boundMin;
      if (isNaN(maxVal)) maxVal = boundMax;
      minVal = Math.max(boundMin, Math.min(boundMax, minVal));
      maxVal = Math.max(boundMin, Math.min(boundMax, maxVal));
      if (minVal > maxVal) {
        if (isMin) minVal = maxVal;
        else maxVal = minVal;
      }
      inputMin.value = minVal;
      inputMax.value = maxVal;
      rangeMin.value = minVal;
      rangeMax.value = maxVal;
      paintTrack();
    }

    rangeMin.addEventListener('input', function () { syncFromSlider(true); });
    rangeMax.addEventListener('input', function () { syncFromSlider(false); });
    rangeMin.addEventListener('change', function () { priceForm.submit(); });
    rangeMax.addEventListener('change', function () { priceForm.submit(); });

    inputMin.addEventListener('input', function () { syncFromInput(true); });
    inputMax.addEventListener('input', function () { syncFromInput(false); });
    inputMin.addEventListener('change', function () { syncFromInput(true); priceForm.submit(); });
    inputMax.addEventListener('change', function () { syncFromInput(false); priceForm.submit(); });

    paintTrack();
  }
});
</script>
@endsection
