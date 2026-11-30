@extends('newgeneration.layouts.app')

@section('title', (store_setting('public_store_name') ?: store_setting('store_name', 'New Generation')) . ' | ' . store_setting('store_tagline', 'Premium & Smart Gadgets'))
@section('meta_description', 'Shop the latest and smart gadgets and home accessories in Pakistan at New Generation.')

@section('content')

  <!-- ==========================================
       HERO BANNER SECTION (CAROUSEL SLIDER)
       ========================================== -->
  <section class="hero-section">
    <div class="container">
      <div class="hero-slider">
        <div class="slide-track">
          @if(isset($heroBanners) && $heroBanners->count() > 0)
            @foreach($heroBanners as $banner)
              <div class="slide {{ $loop->first ? 'active' : '' }} skeleton-active" data-image-skeleton>
                @if(!empty($banner->cta_url))
                  <a href="{{ $banner->cta_url }}">
                    <picture>
                      @if(!empty($banner->mobile_image_name))
                        <source media="(max-width: 767.98px)" srcset="{{ $banner->mobile_image_url }}">
                      @endif
                      <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?: 'New Generation Banner' }}" class="slide-img skeleton-img">
                    </picture>
                  </a>
                @else
                  <picture>
                    @if(!empty($banner->mobile_image_name))
                      <source media="(max-width: 767.98px)" srcset="{{ $banner->mobile_image_url }}">
                    @endif
                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?: 'New Generation Banner' }}" class="slide-img skeleton-img">
                  </picture>
                @endif
              </div>
            @endforeach
          @else
            <!-- Fallback Static Slides -->
            <div class="slide active skeleton-active" data-image-skeleton>
              <img src="{{ asset('bawanytraders/images/hero-banner1.png') }}" alt="Discover Premium Gadgets" class="slide-img skeleton-img">
            </div>
            <div class="slide skeleton-active" data-image-skeleton>
              <img src="{{ asset('bawanytraders/images/hero-banner2.jpg') }}" alt="Next-Gen Gadgets For Smart Living" class="slide-img skeleton-img">
            </div>
            <div class="slide skeleton-active" data-image-skeleton>
              <img src="{{ asset('bawanytraders/images/hero-banner3.jpg') }}" alt="Must-Have Gadgets for Everyday Life" class="slide-img skeleton-img">
            </div>
            <div class="slide skeleton-active" data-image-skeleton>
              <img src="{{ asset('bawanytraders/images/hero-banner4.jpg') }}" alt="Next-Level Gadgets For Modern Living" class="slide-img skeleton-img">
            </div>
          @endif
        </div>

        <!-- Carousel Dots -->
        <div class="carousel-dots">
          @if(isset($heroBanners) && $heroBanners->count() > 0)
            @foreach($heroBanners as $banner)
              <div class="dot {{ $loop->first ? 'active' : '' }}"></div>
            @endforeach
          @else
            <div class="dot active"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
          @endif
        </div>

        <!-- Slider Arrows -->
        <button class="slider-arrow prev-arrow" id="prevSlide" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
        <button class="slider-arrow next-arrow" id="nextSlide" aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SHOP BY CATEGORIES SECTION
       ========================================== -->
  <section class="category-section">
    <div class="container">
      <h2 class="section-title reveal-on-scroll">Shop By Categories</h2>
      
      <div class="category-slider-wrapper reveal-on-scroll reveal-scale">
        <!-- Minimalist Left Navigation Arrow -->
        <button class="category-arrow prev" id="catPrevBtn" aria-label="Previous categories">
          <i class="fas fa-chevron-left"></i>
        </button>

        <!-- Scroll Slider Container -->
        <div class="category-slider-container" id="categorySlider">
          <div class="category-track">
            <!-- Group 1 -->
            <div class="category-group">
              @foreach($headerCategories ?? [] as $cat)
                @php
                  $catImgUrl = $cat->image_url;
                  $isFallbackLogo = str_ends_with($catImgUrl, '/logo.png');
                  if ($isFallbackLogo && file_exists(public_path('bawanytraders/images/logo-dark.png'))) {
                      $catImgUrl = asset('bawanytraders/images/logo-dark.png');
                  }
                @endphp
                <a href="{{ route('bawany.collection', ['category' => $cat->slug]) }}" class="category-card" id="cat1-{{ $cat->slug }}">
                  <div class="category-img-wrapper skeleton-active" data-image-skeleton>
                    <img src="{{ $catImgUrl }}" alt="{{ $cat->name }}" class="skeleton-img {{ $isFallbackLogo ? 'ng-cat-fallback-img' : '' }}" loading="lazy">
                  </div>
                  <span class="category-title">{{ $cat->name }}</span>
                </a>
              @endforeach
            </div>

            <!-- Group 2 (Duplicate for Seamless Infinite Loop - only when enough items exist to scroll) -->
            @if(($headerCategories ? $headerCategories->count() : 0) > 4)
            <div class="category-group" aria-hidden="true">
              @foreach($headerCategories ?? [] as $cat)
                @php
                  $catImgUrl = $cat->image_url;
                  $isFallbackLogo = str_ends_with($catImgUrl, '/logo.png');
                  if ($isFallbackLogo && file_exists(public_path('bawanytraders/images/logo-dark.png'))) {
                      $catImgUrl = asset('bawanytraders/images/logo-dark.png');
                  }
                @endphp
                <a href="{{ route('bawany.collection', ['category' => $cat->slug]) }}" class="category-card" id="cat2-{{ $cat->slug }}">
                  <div class="category-img-wrapper skeleton-active" data-image-skeleton>
                    <img src="{{ $catImgUrl }}" alt="{{ $cat->name }}" class="skeleton-img {{ $isFallbackLogo ? 'ng-cat-fallback-img' : '' }}" loading="lazy">
                  </div>
                  <span class="category-title">{{ $cat->name }}</span>
                </a>
              @endforeach
            </div>
            @endif

          </div>
        </div>

        <!-- Minimalist Right Navigation Arrow -->
        <button class="category-arrow next" id="catNextBtn" aria-label="Next categories">
          <i class="fas fa-chevron-right"></i>
        </button>
      </div>
    </div>
  </section>

  <!-- ==========================================
       TRUST / VALUE PROPS SECTION
       ========================================== -->
  <section class="trust-bar">
    <div class="container">
      <div class="trust-grid" data-stagger="true">
        
        <!-- Prop 1: 100% Authentic Products -->
        <div class="trust-item reveal-on-scroll">
          <div class="trust-icon-wrapper">
            <i class="fas fa-shield-alt"></i>
          </div>
          <div class="trust-text">
            <h4>100% Authentic Products</h4>
            <p>Sourced from official brands only</p>
          </div>
        </div>

        <!-- Prop 2: Advance Payment -->
        <div class="trust-item reveal-on-scroll">
          <div class="trust-icon-wrapper">
            <i class="fas fa-credit-card"></i>
          </div>
          <div class="trust-text">
            <h4>Advance Payment</h4>
            <p>Pay securely before order processing</p>
          </div>
        </div>

        <!-- Prop 3: Secure Payment -->
        <div class="trust-item reveal-on-scroll">
          <div class="trust-icon-wrapper">
            <i class="fas fa-lock"></i>
          </div>
          <div class="trust-text">
            <h4>Secure Payment</h4>
            <p>Safe and protected payment methods</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================
       FEATURED COLLECTIONS (TABBED)
       ========================================== -->
  @if(($smartWatchesProducts ?? collect())->count() > 0 || ($audioProducts ?? collect())->count() > 0 || ($chargingProducts ?? collect())->count() > 0)
  <section class="ng-featured-section">
    <div class="container">
      <div class="ng-section-header">
        <span class="ng-section-eyebrow">CURATED FOR YOU</span>
        <h2 class="ng-section-title">Featured Collections</h2>
        <div class="ng-section-rule"></div>
      </div>

      <div class="ng-tabs-row" role="tablist" aria-label="Featured product categories">
        <button type="button" class="ng-tab-pill active" role="tab" aria-selected="true" data-tab="tab-watches">Smart Watches</button>
        <button type="button" class="ng-tab-pill" role="tab" aria-selected="false" data-tab="tab-audio">Audio &amp; Earbuds</button>
        <button type="button" class="ng-tab-pill" role="tab" aria-selected="false" data-tab="tab-charging">Charging &amp; Cables</button>
      </div>

      <div class="ng-tab-panel active" id="tab-watches" role="tabpanel">
        <div class="products-grid" data-stagger="true">
          @forelse($smartWatchesProducts ?? [] as $prod)
            @include('newgeneration.components.product-card', ['product' => $prod])
          @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 30px 20px;">
              <p>No Smart Watches available right now.</p>
            </div>
          @endforelse
        </div>
        <div style="text-align: center; margin-top: 28px;">
          <a href="{{ route('bawany.smartwatches') }}" class="ng-outline-pill-btn">
            <span>See More Smart Watches</span> <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="ng-tab-panel" id="tab-audio" role="tabpanel">
        <div class="products-grid" data-stagger="true">
          @forelse($audioProducts ?? [] as $prod)
            @include('newgeneration.components.product-card', ['product' => $prod])
          @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 30px 20px;">
              <p>No Audio &amp; Earbuds available right now.</p>
            </div>
          @endforelse
        </div>
        <div style="text-align: center; margin-top: 28px;">
          <a href="{{ route('bawany.audio') }}" class="ng-outline-pill-btn">
            <span>See More Audio &amp; Earbuds</span> <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="ng-tab-panel" id="tab-charging" role="tabpanel">
        <div class="products-grid" data-stagger="true">
          @forelse($chargingProducts ?? [] as $prod)
            @include('newgeneration.components.product-card', ['product' => $prod])
          @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 30px 20px;">
              <p>No Charging &amp; Cables available right now.</p>
            </div>
          @endforelse
        </div>
        <div style="text-align: center; margin-top: 28px;">
          <a href="{{ route('bawany.charging') }}" class="ng-outline-pill-btn">
            <span>See More Charging &amp; Cables</span> <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </section>
  @endif

  <!-- ==========================================
       NEW ARRIVALS / ALL PRODUCTS SECTION
       ========================================== -->
  <section class="ng-new-arrivals-section">
    <div class="container">
      <div class="ng-section-header">
        <span class="ng-section-eyebrow">OUR COLLECTION</span>
        <h2 class="ng-section-title">New Arrivals</h2>
        <div class="ng-section-rule"></div>
      </div>

      <div class="products-grid" data-stagger="true">
        @forelse($products as $prod)
          @include('newgeneration.components.product-card', ['product' => $prod])
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 40px 20px;">
            <p>No products available currently.</p>
          </div>
        @endforelse
      </div>

      <!-- Centered View All Products Button -->
      <div class="home-view-all-container" style="text-align: center; margin-top: 34px;">
        <a href="{{ route('bawany.collection') }}" class="ng-solid-pill-btn">
          <span>View All Products</span> <i class="fas fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </section>

@endsection
