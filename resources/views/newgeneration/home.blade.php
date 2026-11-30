@extends('bawanytraders.layouts.app')

@section('title', (store_setting('public_store_name') ?: store_setting('store_name', 'Bawany Traders')) . ' | ' . store_setting('store_tagline', 'Premium & Smart Gadgets'))
@section('meta_description', 'Shop the latest and smart gadgets and home accessories in Pakistan at Bawany Traders Official.')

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
                      <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?: 'Bawany Banner' }}" class="slide-img skeleton-img">
                    </picture>
                  </a>
                @else
                  <picture>
                    @if(!empty($banner->mobile_image_name))
                      <source media="(max-width: 767.98px)" srcset="{{ $banner->mobile_image_url }}">
                    @endif
                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?: 'Bawany Banner' }}" class="slide-img skeleton-img">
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
       SHOP BY CATEGORY SECTION
       ========================================== -->
  <section class="category-section">
    <div class="container">
      <h2 class="section-title reveal-on-scroll">Shop By Category</h2>
      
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
                <a href="{{ route('bawany.collection', ['category' => $cat->slug]) }}" class="category-card" id="cat1-{{ $cat->slug }}">
                  <div class="category-img-wrapper skeleton-active" data-image-skeleton>
                    <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" class="skeleton-img" loading="lazy">
                  </div>
                  <span class="category-title">{{ $cat->name }}</span>
                </a>
              @endforeach
            </div>

            <!-- Group 2 (Duplicate for Seamless Infinite Loop - only when enough items exist to scroll) -->
            @if(($headerCategories ? $headerCategories->count() : 0) > 4)
            <div class="category-group" aria-hidden="true">
              @foreach($headerCategories ?? [] as $cat)
                <a href="{{ route('bawany.collection', ['category' => $cat->slug]) }}" class="category-card" id="cat2-{{ $cat->slug }}">
                  <div class="category-img-wrapper skeleton-active" data-image-skeleton>
                    <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" class="skeleton-img" loading="lazy">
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
       ALL PRODUCTS SECTION
       ========================================== -->
  <section class="section-padding">
    <div class="container">
      <!-- Section Header -->
      <div class="all-products-header" style="text-align: center; margin-bottom: 36px;">
        <span style="display: inline-block; font-size: 0.75rem; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase; color: #0d9488; background: rgba(13, 148, 136, 0.1); padding: 5px 16px; border-radius: 20px; margin-bottom: 8px; border: 1px solid rgba(13, 148, 136, 0.2);">OUR COLLECTION</span>
        <h2 style="font-family: 'Space Grotesk', 'Poppins', sans-serif; font-size: 1.9rem; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.5px;">All Products</h2>
        <div style="width: 50px; height: 3.5px; background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%); border-radius: 4px; margin: 10px auto 0 auto; box-shadow: 0 2px 6px rgba(13, 148, 136, 0.3);"></div>
      </div>

        @php
          $activeWishlistSlugs = \App\Services\WishlistService::getWishlistSlugs();
        @endphp
        <div class="products-grid" data-stagger="true">
          @forelse($products as $prod)
            @php
              $isWishlisted = in_array($prod['slug'], $activeWishlistSlugs);
            @endphp
            <div class="product-card reveal-on-scroll" id="prod-{{ $prod['slug'] }}">
              @php
                $hasSale = !empty($prod['has_valid_sale']) || (!empty($prod['sale_price']) && (float)$prod['sale_price'] > 0 && (float)$prod['price'] > 0 && (float)$prod['sale_price'] < (float)$prod['price']);
              @endphp
              @if($hasSale)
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
                    $hasSale = !empty($prod['has_valid_sale']) || (!empty($prod['sale_price']) && (float)$prod['sale_price'] > 0 && (float)$prod['price'] > 0 && (float)$prod['sale_price'] < (float)$prod['price']);
                  @endphp
                  @if(!empty($prod['is_free']))
                    <span class="price-current" style="color: #2563eb; font-weight: 600;">FREE</span>
                  @elseif($hasSale)
                    <span class="price-current" style="color: #0d9488; font-weight: 700;">Rs. {{ number_format($prod['sale_price']) }}</span>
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
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px 20px;">
              <p>No products available currently.</p>
            </div>
          @endforelse
        </div>

        <!-- Centered View All Products Button -->
        <div class="home-view-all-container" style="text-align: center; margin-top: 32px; margin-bottom: 10px;">
          <a href="{{ route('bawany.collection') }}" class="btn-home-view-all" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%); color: #ffffff; padding: 12px 32px; border-radius: 30px; font-weight: 700; font-size: 0.95rem; text-decoration: none; box-shadow: 0 4px 14px rgba(13, 148, 136, 0.25); transition: all 0.3s ease;">
            <span>View All Products</span> <i class="fas fa-arrow-right" style="font-size: 0.85rem;"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

@endsection
