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
        
        <!-- Prop 1: Customer Support -->
        <div class="trust-item reveal-on-scroll">
          <div class="trust-icon-wrapper" aria-hidden="true">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
              <defs>
                <linearGradient id="ngBenefitGradSupport" x1="6" y1="6" x2="42" y2="42" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#176B4D"/>
                  <stop offset="100%" stop-color="#6ECB63"/>
                </linearGradient>
              </defs>
              <path d="M10 25V23C10 15.268 16.268 9 24 9C31.732 9 38 15.268 38 23V25" stroke="url(#ngBenefitGradSupport)" stroke-width="2" stroke-linecap="round"/>
              <rect x="7" y="23" width="6" height="12" rx="3" stroke="url(#ngBenefitGradSupport)" stroke-width="2"/>
              <rect x="35" y="23" width="6" height="12" rx="3" stroke="url(#ngBenefitGradSupport)" stroke-width="2"/>
              <path d="M38 35C38 38.866 34.866 42 31 42H25" stroke="url(#ngBenefitGradSupport)" stroke-width="2" stroke-linecap="round"/>
              <rect x="20" y="39.5" width="6" height="4" rx="2" stroke="url(#ngBenefitGradSupport)" stroke-width="1.8"/>
            </svg>
          </div>
          <div class="trust-text">
            <h4>Customer Support</h4>
          </div>
        </div>

        <!-- Prop 2: Best Prices -->
        <div class="trust-item reveal-on-scroll">
          <div class="trust-icon-wrapper" aria-hidden="true">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
              <defs>
                <linearGradient id="ngBenefitGradPrices" x1="6" y1="6" x2="42" y2="42" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#176B4D"/>
                  <stop offset="100%" stop-color="#6ECB63"/>
                </linearGradient>
              </defs>
              <path d="M24 7L27.9 10.1L32.8 9.6L34.7 14.2L39.3 16.1L38.8 21L41.9 24.9L38.8 28.8L39.3 33.7L34.7 35.6L32.8 40.2L27.9 39.7L24 42.8L20.1 39.7L15.2 40.2L13.3 35.6L8.7 33.7L9.2 28.8L6.1 24.9L9.2 21L8.7 16.1L13.3 14.2L15.2 9.6L20.1 10.1L24 7Z" stroke="url(#ngBenefitGradPrices)" stroke-width="2" stroke-linejoin="round"/>
              <line x1="18.5" y1="30.5" x2="29.5" y2="19.5" stroke="url(#ngBenefitGradPrices)" stroke-width="2" stroke-linecap="round"/>
              <circle cx="19" cy="20" r="2.2" stroke="url(#ngBenefitGradPrices)" stroke-width="1.9"/>
              <circle cx="29" cy="30" r="2.2" stroke="url(#ngBenefitGradPrices)" stroke-width="1.9"/>
            </svg>
          </div>
          <div class="trust-text">
            <h4>Best Prices</h4>
          </div>
        </div>

        <!-- Prop 3: Secure Payment -->
        <div class="trust-item reveal-on-scroll">
          <div class="trust-icon-wrapper" aria-hidden="true">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
              <defs>
                <linearGradient id="ngBenefitGradSecure" x1="6" y1="8" x2="42" y2="42" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#176B4D"/>
                  <stop offset="100%" stop-color="#6ECB63"/>
                </linearGradient>
              </defs>
              <path d="M26 36H10C7.791 36 6 34.209 6 32V15C6 12.791 7.791 11 10 11H34C36.209 11 38 12.791 38 15V21" stroke="url(#ngBenefitGradSecure)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <line x1="6" y1="18" x2="38" y2="18" stroke="url(#ngBenefitGradSecure)" stroke-width="2"/>
              <line x1="11" y1="27" x2="18" y2="27" stroke="url(#ngBenefitGradSecure)" stroke-width="2" stroke-linecap="round"/>
              <path d="M34 22L41 25V31C41 35.8 37.9 39.7 34 41C30.1 39.7 27 35.8 27 31V25L34 22Z" stroke="url(#ngBenefitGradSecure)" stroke-width="2" stroke-linejoin="round"/>
              <path d="M31.2 31.2L33.2 33.2L37 29.2" stroke="url(#ngBenefitGradSecure)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="trust-text">
            <h4>Secure Payment</h4>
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
      <div class="ng-tabs-row" role="tablist" aria-label="Featured product categories">
        <button type="button" class="ng-tab-pill active" role="tab" aria-selected="true" data-tab="tab-watches">Smart Watches</button>
        <button type="button" class="ng-tab-pill" role="tab" aria-selected="false" data-tab="tab-audio">Audio &amp; Earbuds</button>
        <button type="button" class="ng-tab-pill" role="tab" aria-selected="false" data-tab="tab-charging">Charging &amp; Cables</button>
      </div>

      @php
        $featuredTabs = [
          [
            'id' => 'tab-watches',
            'active' => true,
            'items' => $smartWatchesProducts ?? [],
            'empty' => 'No Smart Watches available right now.',
            'moreUrl' => route('bawany.smartwatches'),
          ],
          [
            'id' => 'tab-audio',
            'active' => false,
            'items' => $audioProducts ?? [],
            'empty' => 'No Audio & Earbuds available right now.',
            'moreUrl' => route('bawany.audio'),
          ],
          [
            'id' => 'tab-charging',
            'active' => false,
            'items' => $chargingProducts ?? [],
            'empty' => 'No Charging & Cables available right now.',
            'moreUrl' => route('bawany.charging'),
          ],
        ];
      @endphp

      @foreach($featuredTabs as $fTab)
        <div class="ng-tab-panel {{ $fTab['active'] ? 'active' : '' }}" id="{{ $fTab['id'] }}" role="tabpanel">
          <div class="ng-fc-carousel-wrap">
            <button type="button" class="ng-fc-carousel-arrow prev" aria-label="Previous products" hidden>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="15 18 9 12 15 6"></polyline>
              </svg>
            </button>
            <div class="products-grid ng-fc-track" data-stagger="true">
              @forelse($fTab['items'] as $prod)
                @include('newgeneration.components.product-card', ['product' => $prod, 'variant' => 'featured'])
              @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 30px 20px;">
                  <p>{{ $fTab['empty'] }}</p>
                </div>
              @endforelse
            </div>
            <button type="button" class="ng-fc-carousel-arrow next" aria-label="Next products" hidden>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="9 18 15 12 9 6"></polyline>
              </svg>
            </button>
          </div>
          <div class="ng-fc-more-wrap">
            <a href="{{ $fTab['moreUrl'] }}" class="ng-outline-pill-btn ng-fc-more-btn">
              <span>See More Products</span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="9 18 15 12 9 6"></polyline>
              </svg>
            </a>
          </div>
        </div>
      @endforeach
    </div>
  </section>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const updateCarouselArrows = function (panel) {
        if (!panel) return;
        const track = panel.querySelector('.ng-fc-track');
        const prevBtn = panel.querySelector('.ng-fc-carousel-arrow.prev');
        const nextBtn = panel.querySelector('.ng-fc-carousel-arrow.next');
        if (!track || !prevBtn || !nextBtn) return;

        const hasOverflow = track.scrollWidth > track.clientWidth + 4;
        prevBtn.hidden = !hasOverflow;
        nextBtn.hidden = !hasOverflow;
        if (hasOverflow) {
          prevBtn.disabled = track.scrollLeft <= 2;
          nextBtn.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
        }
      };

      document.querySelectorAll('.ng-featured-section .ng-tab-panel').forEach(function (panel) {
        const track = panel.querySelector('.ng-fc-track');
        const prevBtn = panel.querySelector('.ng-fc-carousel-arrow.prev');
        const nextBtn = panel.querySelector('.ng-fc-carousel-arrow.next');
        if (!track || !prevBtn || !nextBtn) return;

        prevBtn.addEventListener('click', function () {
          const step = Math.max(280, track.clientWidth * 0.75);
          track.scrollBy({ left: -step, behavior: 'smooth' });
        });
        nextBtn.addEventListener('click', function () {
          const step = Math.max(280, track.clientWidth * 0.75);
          track.scrollBy({ left: step, behavior: 'smooth' });
        });
        track.addEventListener('scroll', function () {
          updateCarouselArrows(panel);
        }, { passive: true });

        updateCarouselArrows(panel);
      });

      document.querySelectorAll('.ng-featured-section .ng-tab-pill').forEach(function (tabBtn) {
        tabBtn.addEventListener('click', function () {
          setTimeout(function () {
            updateCarouselArrows(document.querySelector('.ng-featured-section .ng-tab-panel.active'));
          }, 50);
        });
      });

      window.addEventListener('resize', function () {
        updateCarouselArrows(document.querySelector('.ng-featured-section .ng-tab-panel.active'));
      });
    });
  </script>
  @endif

  <!-- ==========================================
       SHOP BY PRICE SECTION
       ========================================== -->
  @php
    $priceThresholds = ['500', '1,000', '1,500', '2,000', '3,000', '5,000'];
  @endphp
  <section class="ng-price-section" aria-label="Shop By Price">
    <div class="container">
      <div class="ng-price-grid">
        @foreach($priceThresholds as $idx => $amount)
          @php $gradId = 'ngPriceGrad' . $idx; @endphp
          <div class="ng-price-badge" tabindex="0" role="group" aria-label="Shop under PKR {{ $amount }}">
            <svg viewBox="0 0 180 154" fill="none" xmlns="http://www.w3.org/2000/svg" class="ng-price-badge-svg" aria-hidden="true">
              <defs>
                <linearGradient id="{{ $gradId }}" x1="25" y1="78" x2="155" y2="144" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" class="ng-pb-stop-top"/>
                  <stop offset="100%" class="ng-pb-stop-bot"/>
                </linearGradient>
              </defs>

              <!-- Rounded arch upper outline -->
              <path d="M36 74V62C36 32.1766 60.1766 8 90 8C119.823 8 144 32.1766 144 62V74"
                    fill="#FFFFFF"
                    stroke="var(--ng-pb-arch)"
                    stroke-width="2.5"/>

              <!-- Subtle inner arch accent -->
              <path d="M43 70V62C43 36.0426 64.0426 15 90 15C115.957 15 137 36.0426 137 62V70"
                    stroke="var(--ng-pb-arch-soft)"
                    stroke-width="1"
                    stroke-dasharray="3 3"/>

              <!-- Bold SHOP heading -->
              <text x="90" y="51"
                    text-anchor="middle"
                    font-family="'Space Grotesk', 'Poppins', sans-serif"
                    font-size="25"
                    font-weight="800"
                    letter-spacing="0.5"
                    fill="var(--ng-pb-shop)">SHOP</text>

              <!-- Lower rounded price box -->
              <rect x="24" y="76" width="132" height="68" rx="13" fill="url(#{{ $gradId }})"/>
              <rect x="28" y="80" width="124" height="60" rx="10"
                    stroke="rgba(255,255,255,0.55)"
                    stroke-width="1"
                    stroke-dasharray="3 2.5"/>

              <!-- Ribbon tails behind ribbon -->
              <polygon points="10,60 28,60 28,84 10,84 18,72" fill="var(--ng-pb-ribbon-tail)"/>
              <polygon points="170,60 152,60 152,84 170,84 162,72" fill="var(--ng-pb-ribbon-tail)"/>

              <!-- Horizontal UNDER ribbon -->
              <rect x="18" y="57" width="144" height="24" rx="4" fill="var(--ng-pb-ribbon)"/>
              <line x1="32" y1="69" x2="54" y2="69" stroke="rgba(255,255,255,0.6)" stroke-width="1.2" stroke-linecap="round"/>
              <line x1="126" y1="69" x2="148" y2="69" stroke="rgba(255,255,255,0.6)" stroke-width="1.2" stroke-linecap="round"/>
              <text x="90" y="73.5"
                    text-anchor="middle"
                    font-family="'Space Grotesk', 'Poppins', sans-serif"
                    font-size="13.5"
                    font-weight="700"
                    letter-spacing="1.6"
                    fill="#FFFFFF">UNDER</text>

              <!-- PKR currency label + Prominent numerical amount -->
              <text x="90" y="123" text-anchor="middle" fill="#FFFFFF" font-family="'Space Grotesk', 'Poppins', sans-serif">
                <tspan font-size="13" font-weight="600" opacity="0.95">PKR </tspan>
                <tspan font-size="25" font-weight="800">{{ $amount }}</tspan>
              </text>
            </svg>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ==========================================
       NEW ARRIVALS / ALL PRODUCTS SECTION
       ========================================== -->
  <section class="ng-new-arrivals-section">
    <div class="container ng-na-panel">
      <div class="ng-na-heading-row">
        <span class="ng-na-line" aria-hidden="true"></span>
        <h2 class="ng-na-title">New Arrivals</h2>
        <span class="ng-na-line" aria-hidden="true"></span>
      </div>

      <div class="products-grid ng-na-grid" data-stagger="true">
        @forelse(collect($products)->take(8) as $prod)
          @include('newgeneration.components.product-card', ['product' => $prod, 'variant' => 'featured'])
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 40px 20px;">
            <p>No products available currently.</p>
          </div>
        @endforelse
      </div>

      <!-- Centered View All Button -->
      <div class="home-view-all-container ng-na-view-all-wrap">
        <a href="{{ route('bawany.collection') }}" class="ng-na-view-all-btn">
          <span>View All</span>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       HOT SELLING PRODUCTS SECTION
       ========================================== -->
  @php
    $hotSection = collect($homepageSections ?? [])->first(function ($sec) {
      $slug = strtolower((string) ($sec['slug'] ?? ''));
      $title = strtolower((string) ($sec['title'] ?? ''));
      return str_contains($slug, 'hot') || str_contains($slug, 'best') || str_contains($slug, 'trend') || str_contains($slug, 'popular')
        || str_contains($title, 'hot') || str_contains($title, 'best') || str_contains($title, 'trend') || str_contains($title, 'popular');
    });
    $hotSellingItems = collect($hotSellingProducts ?? $bestSellingProducts ?? ($hotSection['products'] ?? []));
  @endphp
  <section class="ng-hot-section" aria-label="Hot Selling Products">
    <div class="container ng-hs-panel">
      <div class="ng-hs-heading-row">
        <span class="ng-hs-line" aria-hidden="true"></span>
        <h2 class="ng-hs-title">Hot Selling Products</h2>
        <span class="ng-hs-line" aria-hidden="true"></span>
      </div>

      <div class="ng-fc-carousel-wrap ng-hs-carousel-wrap">
        <button type="button" class="ng-fc-carousel-arrow prev" aria-label="Previous hot selling products" hidden>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="15 18 9 12 15 6"></polyline>
          </svg>
        </button>

        @if($hotSellingItems->count() > 0)
          <div class="products-grid ng-fc-track ng-hs-track" data-stagger="true">
            @foreach($hotSellingItems as $prod)
              @include('newgeneration.components.product-card', ['product' => $prod, 'variant' => 'featured'])
            @endforeach
          </div>
        @else
          <div class="ng-hs-empty-state">
            <p>Hot selling products will appear here once a dedicated best-selling collection is configured.</p>
          </div>
        @endif

        <button type="button" class="ng-fc-carousel-arrow next" aria-label="Next hot selling products" hidden>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>
      </div>

      <div class="ng-hs-view-all-wrap">
        <a href="{{ route('bawany.collection') }}" class="ng-na-view-all-btn ng-hs-view-all-btn">
          <span>View All</span>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION A — HOME ESSENTIALS ORGANIZERS
       ========================================== -->
  @php
    $homeEssentialsItems = collect($products ?? [])->filter(function ($p) {
      $cat = strtolower((string) ($p['category_slug'] ?? ''));
      return in_array($cat, ['home-accessories', 'home-essentials', 'storage-organization', 'organizers'], true);
    })->take(8)->values();

    $youMayAlsoLikeItems = collect($products ?? [])->slice(8, 8)->values();

    $discoveryChips = [
      ['label' => 'Smart Watches', 'q' => 'Watch', 'icon' => 'clock'],
      ['label' => 'Earbuds', 'q' => 'Earbuds', 'icon' => 'headphones'],
      ['label' => 'Table Lamp', 'q' => 'Lamp', 'icon' => 'sun'],
      ['label' => 'Home Accessories', 'q' => 'Organizer', 'icon' => 'home'],
      ['label' => 'Kids Accessories', 'q' => 'Kids', 'icon' => 'gift'],
    ];
  @endphp

  <section class="ng-lavender-section" aria-label="Home Essentials Organizers">
    <div class="container ng-lv-panel">
      <div class="ng-lv-heading-row">
        <span class="ng-lv-line" aria-hidden="true"></span>
        <h2 class="ng-lv-title">Home Essentials Organizers</h2>
        <span class="ng-lv-line" aria-hidden="true"></span>
      </div>

      @if($homeEssentialsItems->count() > 0)
        <div class="products-grid ng-na-grid ng-lv-grid" data-stagger="true">
          @foreach($homeEssentialsItems as $prod)
            @include('newgeneration.components.product-card', ['product' => $prod, 'variant' => 'featured'])
          @endforeach
        </div>
      @else
        <div class="ng-lv-empty-state">
          <p>No Home Essentials items are currently available in this collection.</p>
        </div>
      @endif

      <div class="ng-na-view-all-wrap">
        <a href="{{ route('bawany.collection', ['category' => 'home-accessories']) }}" class="ng-na-view-all-btn ng-lv-view-all-btn">
          <span>View All</span>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION B — YOU MAY ALSO LIKE
       ========================================== -->
  <section class="ng-ymal-section" aria-label="You May Also Like">
    <div class="container ng-na-panel ng-ymal-panel">
      <div class="ng-na-heading-row">
        <span class="ng-na-line" aria-hidden="true"></span>
        <h2 class="ng-na-title">You May Also Like</h2>
        <span class="ng-na-line" aria-hidden="true"></span>
      </div>

      @if($youMayAlsoLikeItems->count() > 0)
        <div class="products-grid ng-na-grid" data-stagger="true">
          @foreach($youMayAlsoLikeItems as $prod)
            @include('newgeneration.components.product-card', ['product' => $prod, 'variant' => 'featured'])
          @endforeach
        </div>
      @else
        <div class="ng-ymal-empty-state">
          <p>Explore our full catalog for more products.</p>
        </div>
      @endif

      <div class="ng-na-view-all-wrap">
        <a href="{{ route('bawany.collection') }}" class="ng-na-view-all-btn">
          <span>View All</span>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION C — PRODUCT DISCOVERY SEARCH BANNER
       ========================================== -->
  <section class="ng-discovery-section" aria-label="Product Discovery Search">
    <div class="container">
      <div class="ng-discovery-banner">
        <div class="ng-discovery-left">
          <h2 class="ng-discovery-urdu" dir="rtl" lang="ur">تلاش کریں اپنی پسندیدہ اشیاء</h2>
          <p class="ng-discovery-subtitle">Explore our products at the best prices</p>

          <div class="ng-discovery-trending-label">
            <span aria-hidden="true">&#128293;</span>
            <span>POPULAR SEARCHES</span>
          </div>

          <div class="ng-discovery-chips">
            @foreach($discoveryChips as $chip)
              <a href="{{ route('bawany.collection', ['q' => $chip['q']]) }}" class="ng-discovery-chip">
                @if($chip['icon'] === 'clock')
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15 14"></polyline></svg>
                @elseif($chip['icon'] === 'headphones')
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
                @elseif($chip['icon'] === 'sun')
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><line x1="12" y1="2" x2="12" y2="5"></line><line x1="12" y1="19" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.05" y2="7.05"></line><line x1="16.95" y1="16.95" x2="19.07" y2="19.07"></line></svg>
                @elseif($chip['icon'] === 'home')
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                @else
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect></svg>
                @endif
                <span>{{ $chip['label'] }}</span>
              </a>
            @endforeach
          </div>

          <button type="button" class="ng-discovery-focus-btn" onclick="var i=document.getElementById('ngDiscoverySearchInput'); if(i){i.focus(); i.scrollIntoView({behavior:'smooth', block:'center'});}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="11" cy="11" r="7"></circle>
              <line x1="20" y1="20" x2="16.65" y2="16.65"></line>
            </svg>
            <span>Search &rarr;</span>
          </button>
        </div>

        <div class="ng-discovery-right">
          <div class="ng-discovery-glass">
            <div class="ng-discovery-glass-top">
              <div class="ng-discovery-dots" aria-hidden="true">
                <span></span><span></span><span></span>
              </div>
              <span class="ng-discovery-badge">&#9733; Quick Search</span>
            </div>

            <form action="{{ route('bawany.collection') }}" method="GET" class="ng-discovery-form">
              <span class="ng-discovery-input-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="11" cy="11" r="7"></circle>
                  <line x1="20" y1="20" x2="16.65" y2="16.65"></line>
                </svg>
              </span>
              <input type="text"
                     name="q"
                     id="ngDiscoverySearchInput"
                     class="ng-discovery-input"
                     placeholder="Try searching for Smart Watches, Lamps, Earbuds..."
                     aria-label="Search New Generation products"
                     required>
              <button type="submit" class="ng-discovery-submit">
                <span>Search</span>
                <span aria-hidden="true">&rarr;</span>
              </button>
            </form>

            <div class="ng-discovery-preview">
              <div class="ng-discovery-preview-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="11" cy="11" r="7"></circle>
                  <line x1="20" y1="20" x2="16.65" y2="16.65"></line>
                </svg>
              </div>
              <div class="ng-discovery-preview-text">
                <h4>Search products</h4>
                <p>Discover smart gadgets, home essentials &amp; everyday accessories</p>
              </div>
            </div>

            <div class="ng-discovery-mini-chips">
              @foreach($discoveryChips as $chip)
                <a href="{{ route('bawany.collection', ['q' => $chip['q']]) }}" class="ng-discovery-mini-chip">{{ $chip['label'] }}</a>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const hsWrap = document.querySelector('.ng-hs-carousel-wrap');
      if (!hsWrap) return;
      const track = hsWrap.querySelector('.ng-hs-track');
      const prevBtn = hsWrap.querySelector('.ng-fc-carousel-arrow.prev');
      const nextBtn = hsWrap.querySelector('.ng-fc-carousel-arrow.next');
      if (!track || !prevBtn || !nextBtn) return;

      const updateHsArrows = function () {
        const hasOverflow = track.scrollWidth > track.clientWidth + 4;
        prevBtn.hidden = !hasOverflow;
        nextBtn.hidden = !hasOverflow;
        if (hasOverflow) {
          prevBtn.disabled = track.scrollLeft <= 2;
          nextBtn.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
        }
      };

      prevBtn.addEventListener('click', function () {
        track.scrollBy({ left: -Math.max(280, track.clientWidth * 0.75), behavior: 'smooth' });
      });
      nextBtn.addEventListener('click', function () {
        track.scrollBy({ left: Math.max(280, track.clientWidth * 0.75), behavior: 'smooth' });
      });
      track.addEventListener('scroll', updateHsArrows, { passive: true });
      window.addEventListener('resize', updateHsArrows);
      updateHsArrows();
    });
  </script>

@endsection
