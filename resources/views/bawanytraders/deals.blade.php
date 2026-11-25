@extends('bawanytraders.layouts.app')

@section('title', 'Hot Deals | Bawany Traders')

@section('content')

  <!-- BREADCRUMB SECTION -->
  <div class="breadcrumb-container" style="padding: 20px 0; background-color: #f8fafc; border-bottom: 1px solid var(--border-gray);">
    <div class="container">
      <div class="about-breadcrumb" style="font-size: 0.85rem; color: var(--text-muted);">
        <a href="{{ route('home') }}" style="color: var(--text-muted); text-decoration: none;">Home</a> 
        <i class="fas fa-chevron-right" style="font-size: 0.7rem; margin: 0 8px;"></i> 
        <span style="color: var(--dark-navy); font-weight: 600;">Deals</span>
      </div>
    </div>
  </div>

  <!-- COMING SOON BANNER CARD -->
  <section class="deals-banner-section" style="padding: 60px 0; background-color: #f8fafc;">
    <div class="container">
      <div class="deals-coming-soon-card reveal-on-scroll reveal-scale">
        <div class="deals-cs-grid">
          
          <!-- Left Column (Content) -->
          <div class="deals-cs-content">
            <span class="deals-badge">Exciting Offers Ahead</span>
            <h1 class="deals-main-title">Hot Deals <br><span>Coming Soon!</span></h1>
            <p class="deals-subtitle">We're preparing exclusive discounts and unbeatable offers just for you.</p>
            
            <div class="deals-launch-box">
              <span class="launch-label">Deals launch in:</span>
              <div class="countdown-timer">
                <div class="countdown-item">
                  <span class="countdown-num" id="days">00</span>
                  <span class="countdown-label"><i class="far fa-calendar-alt"></i> DAYS</span>
                </div>
                <div class="countdown-item">
                  <span class="countdown-num" id="hours">00</span>
                  <span class="countdown-label"><i class="far fa-clock"></i> HOURS</span>
                </div>
                <div class="countdown-item">
                  <span class="countdown-num" id="minutes">00</span>
                  <span class="countdown-label"><i class="far fa-clock"></i> MINUTES</span>
                </div>
                <div class="countdown-item">
                  <span class="countdown-num" id="seconds">00</span>
                  <span class="countdown-label"><i class="far fa-clock"></i> SECONDS</span>
                </div>
              </div>
            </div>
            
            <div class="deals-notify-box">
              <p class="notify-title"><i class="far fa-bell"></i> Be the first to know when the best deals go live!</p>
              <form class="deals-notify-form" id="dealsNotifyForm" onsubmit="event.preventDefault(); alert('Thank you for subscribing! We will notify you when deals go live.');">
                <input type="email" class="notify-input" placeholder="Enter your email address" required aria-label="Notify email address">
                <button type="submit" class="notify-btn">Notify Me</button>
              </form>
              <span class="notify-subtext"><i class="fas fa-user-shield"></i> No spam, ever. Unsubscribe anytime.</span>
            </div>
          </div>
          
          <!-- Right Column (3D Visual) -->
          <div class="deals-cs-visual">
            <div class="deals-image-wrapper">
              <img src="{{ asset('bawanytraders/images/deals-illustration.png') }}" alt="Hot Deals Coming Soon" class="deals-3d-img">
            </div>
          </div>
          
        </div>
        
        <!-- Progress Bar -->
        <div class="deals-progress-container">
          <div class="progress-header">
            <span><i class="fas fa-rocket"></i> Preparing Amazing Offers</span>
            <span class="progress-percentage">78%</span>
          </div>
          <div class="progress-bar-track">
            <div class="progress-bar-fill" style="width: 78%;"></div>
          </div>
          <p class="progress-subtext">Our team is working hard to bring you the best value on top products.</p>
        </div>
        
      </div>
    </div>
  </section>

  <!-- DEALS FEATURES SECTION -->
  <section class="deals-features-section" style="padding: 40px 0; background-color: var(--white); border-bottom: 1px solid var(--border-gray);">
    <div class="container">
      <div class="deals-features-row">
        <!-- Feature 1 -->
        <div class="deals-feature-card">
          <div class="deals-feature-icon">
            <i class="fas fa-tags"></i>
          </div>
          <div class="deals-feature-info">
            <h5>Best Prices</h5>
            <p>Unbeatable deals on top brands</p>
          </div>
        </div>
        <!-- Feature 2 -->
        <div class="deals-feature-card">
          <div class="deals-feature-icon">
            <i class="fas fa-shield-alt"></i>
          </div>
          <div class="deals-feature-info">
            <h5>100% Authentic</h5>
            <p>Original products you can trust</p>
          </div>
        </div>
        <!-- Feature 3 -->
        <div class="deals-feature-card">
          <div class="deals-feature-icon">
            <i class="fas fa-truck"></i>
          </div>
          <div class="deals-feature-info">
            <h5>Fast Delivery</h5>
            <p>Quick & reliable shipping</p>
          </div>
        </div>
        <!-- Feature 4 -->
        <div class="deals-feature-card">
          <div class="deals-feature-icon">
            <i class="fas fa-headset"></i>
          </div>
          <div class="deals-feature-info">
            <h5>Trusted Support</h5>
            <p>We're here to help you always</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- DEAL PRODUCTS SECTION -->
  <section style="padding: 50px 0; background-color: #f8fafc;">
    <div class="container">
      <div style="margin-bottom: 30px;">
        <h2 style="font-size: 1.75rem; font-weight: 700; color: var(--dark-navy);">Current Deal Products</h2>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Grab these limited-time discounted items before stock runs out!</p>
      </div>
      
      @php
        $wishlistSlugs = \App\Services\WishlistService::getWishlistSlugs();
      @endphp

      <div class="products-grid" data-stagger="true">
        @forelse($products as $prod)
          @php
            $isWishlisted = in_array($prod['slug'], $wishlistSlugs);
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
              <div class="product-badge">-{{ $discountPct }}% OFF</div>
            @endif

            <button type="button" class="wishlist-btn-corner {{ $isWishlisted ? 'active' : '' }}" data-wishlist-slug="{{ $prod['slug'] }}" aria-label="Toggle wishlist" onclick="toggleWishlist('{{ $prod['slug'] }}', this)">
              <i class="{{ $isWishlisted ? 'fas' : 'far' }} fa-heart" id="wishlistIcon-{{ $prod['slug'] }}"></i>
            </button>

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
              <span class="product-category" style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">{{ $prod['type'] }}</span>
              <h3 class="product-title">
                <a href="{{ route('bawany.product', $prod['slug']) }}">{{ $prod['name'] }}</a>
              </h3>

              <div class="product-price">
                @if(!empty($prod['is_free']))
                  <span class="price-current" style="color: #2563eb; font-weight: 600;">FREE</span>
                @elseif($hasSale)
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
                      <i class="fas fa-shopping-cart"></i> Claim Deal
                    </button>
                  </form>
                @endif
              </div>
            </div>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: #fff; border-radius: 12px; border: 1px dashed #cbd5e1;">
            <i class="fas fa-tags" style="font-size: 2.5rem; color: #94a3b8; margin-bottom: 12px;"></i>
            <p style="color: var(--text-muted); font-size: 1rem;">No active deal products at the moment. Check back soon!</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- PROPS BAR SECTION -->
  <section class="props-bar-section">
    <div class="container">
      <div class="props-bar">
        <div class="prop-item">
          <i class="fas fa-shield-alt"></i>
          <div class="prop-text">
            <h6>100% Authentic Products</h6>
            <p>Sourced directly from brands</p>
          </div>
        </div>
        <div class="prop-item">
          <i class="fas fa-credit-card"></i>
          <div class="prop-text">
            <h6>Advance Payment</h6>
            <p>Pay securely before order processing</p>
          </div>
        </div>
        <div class="prop-item">
          <i class="fas fa-lock"></i>
          <div class="prop-text">
            <h6>Secure Payment</h6>
            <p>Safe and protected payment methods</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- COUNTDOWN SCRIPT -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const targetDate = new Date();
      targetDate.setDate(targetDate.getDate() + 3);
      targetDate.setHours(targetDate.getHours() + 14);

      function updateCountdown() {
        const now = new Date().getTime();
        const distance = targetDate - now;

        if (distance < 0) {
          document.getElementById('days').innerText = '00';
          document.getElementById('hours').innerText = '00';
          document.getElementById('minutes').innerText = '00';
          document.getElementById('seconds').innerText = '00';
          return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        const daysEl = document.getElementById('days');
        const hoursEl = document.getElementById('hours');
        const minsEl = document.getElementById('minutes');
        const secsEl = document.getElementById('seconds');

        if (daysEl) daysEl.innerText = String(days).padStart(2, '0');
        if (hoursEl) hoursEl.innerText = String(hours).padStart(2, '0');
        if (minsEl) minsEl.innerText = String(minutes).padStart(2, '0');
        if (secsEl) secsEl.innerText = String(seconds).padStart(2, '0');
      }

      updateCountdown();
      setInterval(updateCountdown, 1000);
    });
  </script>

@endsection
