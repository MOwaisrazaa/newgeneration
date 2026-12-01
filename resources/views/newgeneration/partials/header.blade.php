<!-- ==========================================
     HEADER SECTION (NEW GENERATION)
     ========================================== -->
<header>
  <!-- Top Bar Ticker (Scrolling Announcement Strip) -->
  @if(store_setting('show_top_info_bar', '1') == '1')
    @php
      $topEmail = store_setting('store_email', 'info@bawanytraders.pk');
      $supportPhone = store_setting('header_support_phone', store_setting('primary_phone', '0314-0270274'));
      $phoneDigits = preg_replace('/[^0-9+]/', '', $supportPhone);
      $announcementText = 'Join Our Community Group Today Send Your Name, City & Area to';
      $showSocial = store_setting('show_header_social_icons', '1') == '1';
      $facebookUrl = store_setting('facebook_url');
      $instagramUrl = store_setting('instagram_url');
      $tiktokUrl = store_setting('tiktok_url');
    @endphp
    <div class="top-bar-ticker ng-announcement-bar">
      <div class="ng-marquee-viewport" aria-label="Store announcement">
        <div class="ng-marquee-track">
          @for($m = 0; $m < 6; $m++)
            <span class="ng-marquee-item">
              {{ $announcementText }} <strong class="ng-marquee-highlight">{{ $supportPhone }}</strong>
            </span>
            <span class="ng-marquee-sep" aria-hidden="true">|</span>
          @endfor
        </div>
      </div>
      {{-- Preserved email/social metadata (visually hidden in Phase 5 announcement strip) --}}
      <div class="ng-sr-hidden-meta" hidden>
        @if(!empty($topEmail))<a href="mailto:{{ $topEmail }}">{{ $topEmail }}</a>@endif
        @if($showSocial)
          @if(!empty($facebookUrl) && $facebookUrl !== '#')<a href="{{ $facebookUrl }}">Facebook</a>@endif
          @if(!empty($instagramUrl) && $instagramUrl !== '#')<a href="{{ $instagramUrl }}">Instagram</a>@endif
          @if(!empty($tiktokUrl) && $tiktokUrl !== '#')<a href="{{ $tiktokUrl }}">TikTok</a>@endif
        @endif
      </div>
    </div>
  @endif

  <!-- Main Navigation Bar (Compact Single-Row) -->
  <div class="main-nav">
    <div class="container">
      <div class="ng-nav-left">
        <!-- Hamburger Menu for Mobile -->
        <button class="mobile-toggle" id="mobileToggle" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobileDrawer">
          <i class="fas fa-bars"></i>
        </button>

        <!-- Category Dropdown Button (Desktop 4-square white outline icon -> opens off-canvas sidebar) -->
        <div class="category-dropdown ng-desktop-only-cat">
          <button type="button" class="ng-cat-trigger-btn" id="categoryBtn" aria-label="Open categories &amp; navigation menu" title="Categories &amp; Menu" aria-expanded="false" aria-controls="mobileDrawer">
            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="3.5" y="3.5" width="7" height="7" rx="1.2"></rect>
              <rect x="13.5" y="3.5" width="7" height="7" rx="1.2"></rect>
              <rect x="3.5" y="13.5" width="7" height="7" rx="1.2"></rect>
              <circle cx="17" cy="17" r="3.5"></circle>
            </svg>
          </button>
          <!-- Category Menu -->
          <div class="category-menu" id="categoryMenu">
            @php
              $iconMap = [
                'electronics' => 'fas fa-laptop',
                'smart-watches' => 'fas fa-clock',
                'audio-earbuds' => 'fas fa-headphones',
                'charging-cables' => 'fas fa-bolt',
                'smart-home' => 'fas fa-home',
                'car-accessories' => 'fas fa-car',
              ];
            @endphp
            @foreach($headerCategories ?? [] as $cat)
              @php
                $icon = $iconMap[$cat->slug] ?? 'fas fa-tag';
              @endphp
              <a href="{{ route('bawany.collection', ['category' => $cat->slug]) }}"><i class="{{ $icon }}" style="margin-right: 10px; width: 15px;"></i> {{ $cat->name }}</a>
            @endforeach
          </div>
        </div>

        <!-- Brand Logo -->
        <a href="{{ route('home') }}" class="logo" id="brandLogo">
          <img src="{{ asset('bawanytraders/images/logo.png') }}" alt="New Generation" class="logo-img">
          <div class="logo-text-wrapper">
            <span class="logo-title">NEW</span>
            <span class="logo-subtitle">GENERATION</span>
          </div>
        </a>
      </div>

      <!-- Inline Navigation Links (Desktop) -->
      <nav class="ng-inline-nav-links" aria-label="Main navigation">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('bawany.collection') }}" class="{{ request()->routeIs('bawany.collection') && !request('category') ? 'active' : '' }}">All Products</a>
        <div class="ng-nav-dropdown" id="ngProductCatDropdown">
          <button type="button"
                  class="ng-nav-dropdown-trigger {{ request('category') ? 'active' : '' }}"
                  id="ngProductCatTrigger"
                  aria-expanded="false"
                  aria-haspopup="true"
                  aria-controls="ngProductCatPanel">
            <span>Product Categories</span>
            <svg class="ng-nav-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="ng-nav-dropdown-panel" id="ngProductCatPanel" role="menu" aria-label="Product Categories">
            <div class="ng-nav-dropdown-list">
              @foreach($headerCategories ?? [] as $cat)
                @php
                  $catImage = $cat->image_url;
                  $isFallbackLogo = \Illuminate\Support\Str::endsWith($catImage, '/logo.png') && file_exists(public_path('bawanytraders/images/logo-dark.png'));
                  $displayCatImage = $isFallbackLogo ? asset('bawanytraders/images/logo-dark.png') : $catImage;
                  $fallbackCatImage = file_exists(public_path('bawanytraders/images/logo-dark.png'))
                    ? asset('bawanytraders/images/logo-dark.png')
                    : asset('bawanytraders/images/logo.png');
                @endphp
                <a href="{{ route('bawany.collection', ['category' => $cat->slug]) }}"
                   class="ng-nav-cat-row {{ request('category') == $cat->slug ? 'active' : '' }}"
                   role="menuitem">
                  <span class="ng-nav-cat-thumb-wrap {{ $isFallbackLogo ? 'is-fallback' : '' }}">
                    <img src="{{ $displayCatImage }}"
                         alt="{{ $cat->name }}"
                         class="ng-nav-cat-thumb {{ $isFallbackLogo ? 'is-fallback' : '' }}"
                         onerror="this.onerror=null; this.src='{{ $fallbackCatImage }}'; this.classList.add('is-fallback'); this.parentElement.classList.add('is-fallback');">
                  </span>
                  <span class="ng-nav-cat-name">{{ $cat->name }}</span>
                </a>
              @endforeach
            </div>
          </div>
        </div>
        <span class="ng-nav-pending-link" aria-disabled="true" title="Wholesale &amp; Bulk Buying page pending">Wholesale &amp; Bulk Buying</span>
        <span class="ng-nav-pending-link" aria-disabled="true" title="Reviews page pending">Reviews</span>
        <a href="{{ route('bawany.contact') }}" class="{{ request()->routeIs('bawany.contact') ? 'active' : '' }}">Contact Us</a>
      </nav>

      <!-- Action Items (Search, Phone, Wishlist, Account, Cart — Clean White Outline Icons) -->
      <div class="nav-actions">
        <button type="button" class="ng-icon-action-btn ng-desktop-only-cat" id="desktopSearchToggleBtn" aria-label="Search products" title="Search" aria-expanded="false" aria-controls="desktopExpandableSearch">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="7"></circle>
            <line x1="20" y1="20" x2="16.65" y2="16.65"></line>
          </svg>
        </button>
        <button type="button" class="mobile-search-toggle-btn" id="mobileSearchToggleBtn" aria-label="Toggle mobile search">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="7"></circle>
            <line x1="20" y1="20" x2="16.65" y2="16.65"></line>
          </svg>
        </button>
        <a href="tel:{{ $phoneDigits ?? '03140270274' }}" class="nav-action-item ng-desktop-only-cat" aria-label="Call {{ $supportPhone ?? '0314-0270274' }}" title="Call {{ $supportPhone ?? '0314-0270274' }}">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
          </svg>
        </a>
        @php
          $initialWishlistCount = (int) \App\Services\WishlistService::getWishlistCount();
          $initialCartCount = (int) ($cartCount ?? 0);
        @endphp
        <a href="{{ route('bawany.wishlist') }}" class="nav-action-item" id="wishlistAction" aria-label="Wishlist" title="Wishlist">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
          </svg>
          <span class="badge{{ $initialWishlistCount <= 0 ? ' ng-badge-hidden' : '' }}" id="wishlistBadge"@if($initialWishlistCount <= 0) style="display: none;"@endif>{{ $initialWishlistCount }}</span>
        </a>
        @auth
          <div class="nav-action-item account-dropdown-container" id="accountDropdownContainer">
            <button type="button" class="account-dropdown-toggle" id="accountDropdownToggle" aria-haspopup="true" aria-expanded="false" aria-label="User Account Menu" title="{{ auth()->user()->name }}">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
              </svg>
            </button>
            <div class="account-dropdown-menu" id="accountDropdownMenu">
              <div class="account-dropdown-header">
                <span class="user-name">{{ auth()->user()->name }}</span>
                <span class="user-email">{{ auth()->user()->email }}</span>
              </div>
              <a href="{{ route('profile') }}" class="account-dropdown-item">
                <i class="fas fa-user-circle"></i>
                <span>My Profile</span>
              </a>
              <form action="{{ route('logout') }}" method="POST" class="account-dropdown-form">
                @csrf
                <button type="submit" class="account-dropdown-item logout-btn">
                  <i class="fas fa-sign-out-alt"></i>
                  <span>Logout</span>
                </button>
              </form>
            </div>
          </div>
        @else
          <div class="nav-action-item ng-guest-account-wrap" id="ngGuestAccountWrap">
            <a href="{{ route('sign-in') }}"
               class="nav-action-item ng-guest-account-trigger"
               id="accountAction"
               aria-label="Account"
               aria-haspopup="true"
               aria-expanded="false"
               aria-controls="ngGuestAccountDropdown"
               title="Account">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
              </svg>
            </a>
            <div class="ng-guest-account-dropdown" id="ngGuestAccountDropdown" role="region" aria-label="Account options">
              <div class="ng-ga-header">
                <div class="ng-ga-avatar" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                  </svg>
                </div>
                <div class="ng-ga-header-text">
                  <div class="ng-ga-welcome">Welcome</div>
                  <div class="ng-ga-sub">Sign in for faster checkout and order tracking</div>
                </div>
              </div>
              <div class="ng-ga-body">
                <a href="{{ route('sign-in') }}" class="ng-ga-btn ng-ga-btn-login">Login</a>
                <a href="{{ route('sign-up') }}" class="ng-ga-btn ng-ga-btn-signup">Sign Up</a>
              </div>
            </div>
          </div>
        @endauth
        <a href="{{ route('shopping-cart') }}" class="nav-action-item" id="cartAction" aria-label="Shopping Cart" title="Shopping Cart">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
          <span class="badge{{ $initialCartCount <= 0 ? ' ng-badge-hidden' : '' }}" id="cartBadge"@if($initialCartCount <= 0) style="display: none;"@endif>{{ $initialCartCount }}</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Expandable Desktop Pill Search Bar -->
  <div class="ng-desktop-search-drawer" id="desktopExpandableSearch">
    <div class="container">
      <form action="{{ route('bawany.collection') }}" method="GET" class="ng-desktop-search-pill">
        <select name="category" id="searchCategory" aria-label="Select category filter">
          <option value="all">All Categories</option>
          @foreach($headerCategories ?? [] as $cat)
            <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
        <input type="text" name="q" value="{{ request('q') }}" id="searchInput" placeholder="{{ store_setting('header_search_placeholder', 'Search for products, brands and more...') }}" aria-label="Search inputs" autocomplete="off">
        <button type="submit" class="ng-desktop-search-submit" id="searchBtn" aria-label="Execute search">
          <i class="fas fa-search"></i>
        </button>
        <button type="button" class="ng-desktop-search-close" id="desktopSearchCloseBtn" aria-label="Close search">
          <i class="fas fa-times"></i>
        </button>
      </form>
    </div>
  </div>

  <!-- Expandable Mobile Search Bar Container -->
  <div class="mobile-expandable-search" id="mobileExpandableSearch">
    <div class="container">
      <form action="{{ route('bawany.collection') }}" method="GET" class="mobile-search-form">
        <input type="text" class="mobile-search-input" name="q" value="{{ request('q') }}" id="mobileSearchInput" placeholder="{{ store_setting('header_search_placeholder', 'Search for products, brands and more...') }}" aria-label="Search products" autocomplete="off">
        <button type="submit" class="mobile-search-submit-btn" aria-label="Execute search">
          <i class="fas fa-search"></i>
        </button>
      </form>
    </div>
  </div>
</header>

<!-- Shared Off-Canvas Sidebar / Drawer (Desktop + Mobile) -->
<div class="drawer-overlay" id="drawerOverlay"></div>
<div class="mobile-nav-drawer" id="mobileDrawer" role="dialog" aria-modal="true" aria-label="Store navigation">
  <!-- 1. Drawer Header -->
  <div class="drawer-header">
    <a href="{{ route('home') }}" class="logo">
      <img src="{{ asset('bawanytraders/images/logo.png') }}" alt="New Generation" class="logo-img">
      <div class="logo-text-wrapper">
        <span class="logo-title">NEW</span>
        <span class="logo-subtitle">GENERATION</span>
      </div>
    </a>
    <button class="drawer-close" id="drawerClose" aria-label="Close menu">&times;</button>
  </div>

  <!-- 2. Search Bar Removed From Mobile Sidebar -->

  <!-- 3. Segmented Tab Switcher -->
  <div class="sidebar-tabs-container">
    <button type="button" class="sidebar-tab-btn active" id="tabBtnCategories" onclick="switchSidebarTab('categories')">
      CATEGORIES
    </button>
    <button type="button" class="sidebar-tab-btn" id="tabBtnMenu" onclick="switchSidebarTab('menu')">
      MENU
    </button>
  </div>

  <!-- 4. Scrollable Content Area -->
  <div class="drawer-content-scrollable">
    
    <!-- CATEGORIES TAB PANEL -->
    <div class="sidebar-tab-panel active" id="sidebarTabCategories">
      <div class="sidebar-categories-list">
        @foreach($headerCategories ?? [] as $cat)
          <a href="{{ route('bawany.collection', ['category' => $cat->slug]) }}" class="sidebar-cat-item {{ request('category') == $cat->slug ? 'active' : '' }}">
            <div class="cat-thumb-wrapper">
              <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" class="cat-thumb-img" onerror="this.onerror=null; this.src='{{ asset('bawanytraders/images/logo.png') }}';">
            </div>
            <span class="cat-item-name">{{ $cat->name }}</span>
            <i class="fas fa-chevron-right cat-item-arrow"></i>
          </a>
        @endforeach
      </div>
    </div>

    <!-- MENU TAB PANEL -->
    <div class="sidebar-tab-panel" id="sidebarTabMenu" style="display: none;">
      <div class="sidebar-menu-list">
        <a href="{{ route('home') }}" class="sidebar-menu-item {{ request()->routeIs('home') ? 'active' : '' }}">
          <div class="menu-item-left">
            <i class="fas fa-home menu-item-icon"></i>
            <span>Home</span>
          </div>
        </a>
        <a href="{{ route('bawany.collection') }}" class="sidebar-menu-item {{ request()->routeIs('bawany.collection') && !request('category') ? 'active' : '' }}">
          <div class="menu-item-left">
            <i class="fas fa-boxes-stacked menu-item-icon"></i>
            <span>All Products</span>
          </div>
        </a>
        <a href="{{ route('bawany.deals') }}" class="sidebar-menu-item {{ request()->routeIs('bawany.deals') ? 'active' : '' }}">
          <div class="menu-item-left">
            <i class="fas fa-tags menu-item-icon"></i>
            <span>Deals</span>
          </div>
        </a>
        <div class="sidebar-menu-item sidebar-menu-item--pending" aria-disabled="true" title="Wholesale &amp; Bulk Buying page pending">
          <div class="menu-item-left">
            <i class="fas fa-warehouse menu-item-icon"></i>
            <span>Wholesale &amp; Bulk Buying</span>
          </div>
          <span class="sidebar-pending-tag">Soon</span>
        </div>
        <div class="sidebar-menu-item sidebar-menu-item--pending" aria-disabled="true" title="Reviews page pending">
          <div class="menu-item-left">
            <i class="fas fa-star menu-item-icon"></i>
            <span>Reviews</span>
          </div>
          <span class="sidebar-pending-tag">Soon</span>
        </div>
        <a href="{{ route('bawany.wishlist') }}" class="sidebar-menu-item {{ request()->routeIs('bawany.wishlist') ? 'active' : '' }}">
          <div class="menu-item-left">
            <i class="far fa-heart menu-item-icon"></i>
            <span>Wishlist</span>
          </div>
          <span class="sidebar-wishlist-badge">{{ \App\Services\WishlistService::getWishlistCount() }}</span>
        </a>
        <a href="{{ route('bawany.about') }}" class="sidebar-menu-item {{ request()->routeIs('bawany.about') ? 'active' : '' }}">
          <div class="menu-item-left">
            <i class="fas fa-info-circle menu-item-icon"></i>
            <span>About Us</span>
          </div>
        </a>
        <a href="{{ route('bawany.contact') }}" class="sidebar-menu-item {{ request()->routeIs('bawany.contact') ? 'active' : '' }}">
          <div class="menu-item-left">
            <i class="fas fa-envelope menu-item-icon"></i>
            <span>Contact Us</span>
          </div>
        </a>
        <a href="{{ route('bawany.track-order') }}" class="sidebar-menu-item {{ request()->routeIs('bawany.track-order') ? 'active' : '' }}">
          <div class="menu-item-left">
            <i class="fas fa-truck-fast menu-item-icon"></i>
            <span>{{ store_setting('track_order_btn_label', 'Track Order') }}</span>
          </div>
        </a>
      </div>
    </div>

  </div>

  <!-- 5. Bottom Auth Footer -->
  <div class="drawer-footer-auth">
    @auth
      <a href="{{ route('profile') }}" class="sidebar-auth-btn user-dashboard">
        <i class="fas fa-user-circle"></i>
        <span>My Profile</span>
      </a>
      <form action="{{ route('logout') }}" method="POST" class="sidebar-logout-form">
        @csrf
        <button type="submit" class="sidebar-auth-btn user-logout">
          <i class="fas fa-sign-out-alt"></i>
          <span>Logout</span>
        </button>
      </form>
    @else
      <a href="{{ route('sign-in') }}" class="sidebar-auth-btn auth-login">Login</a>
      <a href="{{ route('sign-in') }}" class="sidebar-auth-btn auth-signup">Sign Up</a>
    @endauth
  </div>
</div>

<script>
  window.switchSidebarTab = function(tabName) {
    const btnCat = document.getElementById('tabBtnCategories');
    const btnMenu = document.getElementById('tabBtnMenu');
    const panelCat = document.getElementById('sidebarTabCategories');
    const panelMenu = document.getElementById('sidebarTabMenu');

    if (tabName === 'categories') {
      if (btnCat) btnCat.classList.add('active');
      if (btnMenu) btnMenu.classList.remove('active');
      if (panelCat) panelCat.style.display = 'block';
      if (panelMenu) panelMenu.style.display = 'none';
    } else {
      if (btnMenu) btnMenu.classList.add('active');
      if (btnCat) btnCat.classList.remove('active');
      if (panelMenu) panelMenu.style.display = 'block';
      if (panelCat) panelCat.style.display = 'none';
    }
  };
</script>

<style>
/* Account Dropdown Styles */
.account-dropdown-container {
  position: relative !important;
  display: flex !important;
  flex-direction: column !important;
  align-items: center !important;
}

.account-dropdown-toggle {
  background: transparent !important;
  border: none !important;
  padding: 0 !important;
  margin: 0 !important;
  color: rgba(255, 255, 255, 0.85) !important;
  cursor: pointer !important;
  display: flex !important;
  flex-direction: column !important;
  align-items: center !important;
  font-size: 0.75rem !important;
  font-weight: 600 !important;
  font-family: inherit !important;
  line-height: 1.1 !important;
  transition: color 0.2s ease !important;
  text-decoration: none !important;
}

.account-dropdown-toggle i {
  font-size: 1.2rem !important;
  margin-bottom: 3px !important;
  color: #ffffff !important;
  transition: color 0.2s ease, text-shadow 0.2s ease !important;
}

.account-dropdown-toggle:hover,
.account-dropdown-toggle:hover i,
.account-dropdown-container.active .account-dropdown-toggle,
.account-dropdown-container.active .account-dropdown-toggle i {
  color: var(--primary-teal, #176B4D) !important;
}

.account-dropdown-menu {
  position: absolute !important;
  top: calc(100% + 10px) !important;
  right: 0 !important;
  width: 190px !important;
  background-color: #ffffff !important;
  border: 1.5px solid rgba(0, 150, 154, 0.3) !important;
  border-radius: 12px !important;
  padding: 8px !important;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2), 0 4px 12px rgba(0, 0, 0, 0.08) !important;
  z-index: 99999 !important;
  display: none !important;
  box-sizing: border-box !important;
}

.account-dropdown-container.active .account-dropdown-menu {
  display: block !important;
  animation: fadeInDropdown 0.2s ease-out forwards !important;
}

@keyframes fadeInDropdown {
  from {
    opacity: 0;
    transform: translateY(-6px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.account-dropdown-header {
  padding: 6px 8px 8px 8px !important;
  border-bottom: 1px solid #f1f5f9 !important;
  margin-bottom: 6px !important;
}

.account-dropdown-header .user-name {
  display: block !important;
  font-size: 0.85rem !important;
  font-weight: 700 !important;
  color: #0f172a !important;
  white-space: nowrap !important;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
}

.account-dropdown-header .user-email {
  display: block !important;
  font-size: 0.72rem !important;
  color: #64748b !important;
  white-space: nowrap !important;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
}

.account-dropdown-item {
  display: flex !important;
  align-items: center !important;
  gap: 10px !important;
  width: 100% !important;
  padding: 8px 12px !important;
  font-size: 0.84rem !important;
  font-weight: 600 !important;
  color: #0f172a !important;
  text-decoration: none !important;
  background: transparent !important;
  border: none !important;
  border-radius: 8px !important;
  cursor: pointer !important;
  box-sizing: border-box !important;
  text-align: left !important;
  transition: background-color 0.15s ease, color 0.15s ease !important;
}

.account-dropdown-item i {
  font-size: 0.9rem !important;
  color: #176B4D !important;
  width: 18px !important;
  text-align: center !important;
  margin-bottom: 0 !important;
}

.account-dropdown-item:hover {
  background-color: #e6f4f4 !important;
  color: #176B4D !important;
}

.account-dropdown-form {
  margin: 0 !important;
  padding: 0 !important;
  width: 100% !important;
}

.account-dropdown-item.logout-btn {
  color: #dc2626 !important;
}

.account-dropdown-item.logout-btn i {
  color: #dc2626 !important;
}

.account-dropdown-item.logout-btn:hover {
  background-color: #fef2f2 !important;
  color: #b91c1c !important;
}

@media (max-width: 992px) {
  .account-dropdown-container {
    width: 38px !important;
    height: 38px !important;
    border-radius: 50% !important;
    border: 1px solid rgba(0, 150, 154, 0.45) !important;
    background-color: rgba(0, 150, 154, 0.12) !important;
    justify-content: center !important;
  }
  .account-dropdown-toggle {
    width: 100% !important;
    height: 100% !important;
    justify-content: center !important;
  }
  .account-dropdown-toggle > span {
    display: none !important;
  }
  .account-dropdown-toggle i {
    margin-bottom: 0 !important;
  }
  .account-dropdown-menu {
    right: -5px !important;
    width: 175px !important;
  }
}

/* Mobile Navbar Search Icon & Expandable Search Bar */
.mobile-search-toggle-btn {
  display: none !important;
}

.mobile-expandable-search {
  display: none;
}

@media (max-width: 992px) {
  .mobile-search-toggle-btn {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 38px !important;
    height: 38px !important;
    border-radius: 50% !important;
    border: 1px solid rgba(0, 150, 154, 0.45) !important;
    background-color: rgba(0, 150, 154, 0.12) !important;
    color: #ffffff !important;
    font-size: 0.9rem !important;
    cursor: pointer !important;
    padding: 0 !important;
    margin: 0 2px 0 0 !important;
    transition: all 0.2s ease !important;
    outline: none !important;
  }

  .mobile-search-toggle-btn.active,
  .mobile-search-toggle-btn:hover {
    background-color: var(--primary-teal, #176B4D) !important;
    border-color: var(--primary-teal, #176B4D) !important;
    color: #ffffff !important;
  }

  .mobile-expandable-search {
    width: 100% !important;
    background: #153D30 !important;
    padding: 10px 0 !important;
    box-sizing: border-box !important;
    border-top: 1px solid rgba(0, 150, 154, 0.2) !important;
    border-bottom: 1px solid rgba(0, 150, 154, 0.2) !important;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25) !important;
  }

  .mobile-expandable-search.active {
    display: block !important;
    animation: slideDownMobileSearch 0.2s ease-out forwards !important;
  }

  @keyframes slideDownMobileSearch {
    from {
      opacity: 0;
      transform: translateY(-6px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .mobile-search-form {
    display: flex !important;
    align-items: center !important;
    width: 100% !important;
    height: 42px !important;
    background: #ffffff !important;
    border: 1.5px solid var(--primary-teal, #176B4D) !important;
    border-radius: 25px !important;
    padding: 2px 4px 2px 14px !important;
    box-sizing: border-box !important;
  }

  .mobile-search-input {
    flex: 1 !important;
    height: 100% !important;
    border: none !important;
    outline: none !important;
    background: transparent !important;
    font-size: 0.88rem !important;
    font-weight: 500 !important;
    color: #0f172a !important;
    font-family: inherit !important;
    padding: 0 !important;
  }

  .mobile-search-input::placeholder {
    color: #94a3b8 !important;
    font-size: 0.82rem !important;
  }

  .mobile-search-submit-btn {
    width: 34px !important;
    height: 34px !important;
    border-radius: 50% !important;
    background: var(--primary-teal, #176B4D) !important;
    color: #ffffff !important;
    border: none !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    font-size: 0.85rem !important;
    transition: background 0.2s ease !important;
    flex-shrink: 0 !important;
  }

  .mobile-search-submit-btn:hover {
    background: #153D30 !important;
  }

  .drawer-search-box {
    display: none !important;
  }

  /* Visually center logo in available gap between left menu icon and right search+cart icons */
  .main-nav .logo {
    transform: translate(calc(-50% - 14px), -50%) !important;
  }
}
</style>

<script>
window.headerCategoryNames = @json($headerCategories ? $headerCategories->pluck('name')->filter()->values() : []);
document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.getElementById('accountDropdownToggle');
  const container = document.getElementById('accountDropdownContainer');

  if (toggle && container) {
    toggle.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      const isActive = container.classList.contains('active');
      container.classList.toggle('active');
      toggle.setAttribute('aria-expanded', !isActive);
    });

    document.addEventListener('click', function (e) {
      if (!container.contains(e.target)) {
        container.classList.remove('active');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  const searchToggle = document.getElementById('mobileSearchToggleBtn');
  const expandableSearch = document.getElementById('mobileExpandableSearch');
  const searchInput = document.getElementById('mobileSearchInput');

  if (searchToggle && expandableSearch) {
    searchToggle.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      const isActive = expandableSearch.classList.contains('active');
      if (isActive) {
        expandableSearch.classList.remove('active');
        searchToggle.classList.remove('active');
      } else {
        expandableSearch.classList.add('active');
        searchToggle.classList.add('active');
        if (searchInput) {
          setTimeout(function() {
            searchInput.focus();
          }, 100);
        }
      }
    });

    document.addEventListener('click', function (e) {
      if (!expandableSearch.contains(e.target) && !searchToggle.contains(e.target)) {
        expandableSearch.classList.remove('active');
        searchToggle.classList.remove('active');
      }
    });
  }

  // Phase 8: Product Categories Navbar Dropdown (independent of 4-square sidebar)
  const catDropdown = document.getElementById('ngProductCatDropdown');
  const catTrigger = document.getElementById('ngProductCatTrigger');
  const catPanel = document.getElementById('ngProductCatPanel');

  if (catDropdown && catTrigger && catPanel) {
    let hoverCloseTimer = null;
    let openedByHoverAt = 0;

    const openCatDropdown = (fromHover = false) => {
      if (hoverCloseTimer) {
        clearTimeout(hoverCloseTimer);
        hoverCloseTimer = null;
      }
      if (fromHover && !catDropdown.classList.contains('is-open')) {
        openedByHoverAt = Date.now();
      }
      catDropdown.classList.add('is-open');
      catTrigger.setAttribute('aria-expanded', 'true');
    };

    const closeCatDropdown = (restoreFocus = false) => {
      if (hoverCloseTimer) {
        clearTimeout(hoverCloseTimer);
        hoverCloseTimer = null;
      }
      openedByHoverAt = 0;
      catDropdown.classList.remove('is-open');
      catTrigger.setAttribute('aria-expanded', 'false');
      if (restoreFocus) {
        catTrigger.focus();
      }
    };

    catTrigger.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      if (catDropdown.classList.contains('is-open')) {
        if (openedByHoverAt && (Date.now() - openedByHoverAt) < 400) {
          openedByHoverAt = 0;
          return;
        }
        closeCatDropdown();
      } else {
        openCatDropdown(false);
      }
    });

    catDropdown.addEventListener('mouseenter', function () {
      if (window.innerWidth > 992) {
        openCatDropdown(true);
      }
    });

    catDropdown.addEventListener('mouseleave', function () {
      if (window.innerWidth > 992) {
        hoverCloseTimer = setTimeout(function () {
          closeCatDropdown();
        }, 140);
      }
    });

    catPanel.addEventListener('mouseenter', function () {
      if (hoverCloseTimer) {
        clearTimeout(hoverCloseTimer);
        hoverCloseTimer = null;
      }
    });

    const catItems = Array.from(catPanel.querySelectorAll('.ng-nav-cat-row'));
    catItems.forEach(function (item, idx) {
      item.addEventListener('click', function () {
        closeCatDropdown();
      });
      item.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowDown') {
          e.preventDefault();
          catItems[(idx + 1) % catItems.length].focus();
        } else if (e.key === 'ArrowUp') {
          e.preventDefault();
          catItems[(idx - 1 + catItems.length) % catItems.length].focus();
        } else if (e.key === 'Home') {
          e.preventDefault();
          catItems[0].focus();
        } else if (e.key === 'End') {
          e.preventDefault();
          catItems[catItems.length - 1].focus();
        } else if (e.key === 'Escape') {
          e.preventDefault();
          closeCatDropdown(true);
        }
      });
    });

    catTrigger.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        openCatDropdown();
        if (catItems.length > 0) {
          catItems[0].focus();
        }
      } else if (e.key === 'Escape' && catDropdown.classList.contains('is-open')) {
        e.preventDefault();
        closeCatDropdown(true);
      }
    });

    document.addEventListener('click', function (e) {
      if (!catDropdown.contains(e.target)) {
        closeCatDropdown();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && catDropdown.classList.contains('is-open')) {
        closeCatDropdown(true);
      }
    });

    const sidebarTrigger = document.getElementById('categoryBtn');
    if (sidebarTrigger) {
      sidebarTrigger.addEventListener('click', function () {
        closeCatDropdown();
      });
    }
  }

  // Phase 10: Keep wishlist and cart badges hidden when count <= 0 across reactive updates
  const syncBadgeVisibility = function (badge) {
    if (!badge) return;
    const count = parseInt((badge.textContent || '').trim(), 10);
    if (!Number.isFinite(count) || count <= 0) {
      badge.classList.add('ng-badge-hidden');
      badge.style.display = 'none';
    } else {
      badge.classList.remove('ng-badge-hidden');
      badge.style.display = 'inline-flex';
    }
  };

  ['wishlistBadge', 'cartBadge'].forEach(function (id) {
    const badgeEl = document.getElementById(id);
    if (!badgeEl) return;
    syncBadgeVisibility(badgeEl);
    const observer = new MutationObserver(function () {
      syncBadgeVisibility(badgeEl);
    });
    observer.observe(badgeEl, { childList: true, characterData: true, subtree: true });
  });

  // Phase 19: Guest Profile Hover & Keyboard Dropdown
  const guestWrap = document.getElementById('ngGuestAccountWrap');
  const guestTrigger = document.getElementById('accountAction');
  const guestDropdown = document.getElementById('ngGuestAccountDropdown');

  if (guestWrap && guestTrigger && guestDropdown) {
    let guestCloseTimer = null;
    let guestHoverAt = 0;

    const openGuestDropdown = (fromHover = false) => {
      if (guestCloseTimer) {
        clearTimeout(guestCloseTimer);
        guestCloseTimer = null;
      }
      if (fromHover && !guestWrap.classList.contains('is-open')) {
        guestHoverAt = Date.now();
      }
      guestWrap.classList.add('is-open');
      guestTrigger.setAttribute('aria-expanded', 'true');
    };

    const closeGuestDropdown = (restoreFocus = false) => {
      if (guestCloseTimer) {
        clearTimeout(guestCloseTimer);
        guestCloseTimer = null;
      }
      guestHoverAt = 0;
      guestWrap.classList.remove('is-open');
      guestTrigger.setAttribute('aria-expanded', 'false');
      if (restoreFocus) {
        guestTrigger.focus();
      }
    };

    guestWrap.addEventListener('mouseenter', function () {
      if (window.innerWidth > 992) {
        openGuestDropdown(true);
      }
    });

    guestWrap.addEventListener('mouseleave', function () {
      if (window.innerWidth > 992) {
        guestCloseTimer = setTimeout(function () {
          closeGuestDropdown();
        }, 150);
      }
    });

    guestDropdown.addEventListener('mouseenter', function () {
      if (guestCloseTimer) {
        clearTimeout(guestCloseTimer);
        guestCloseTimer = null;
      }
    });

    guestTrigger.addEventListener('click', function (e) {
      if (window.innerWidth > 992) {
        e.preventDefault();
        e.stopPropagation();
        if (guestWrap.classList.contains('is-open')) {
          if (guestHoverAt && (Date.now() - guestHoverAt) < 400) {
            guestHoverAt = 0;
            return;
          }
          closeGuestDropdown();
        } else {
          openGuestDropdown(false);
        }
      }
    });

    guestWrap.addEventListener('focusin', function () {
      if (window.innerWidth > 992) {
        openGuestDropdown(false);
      }
    });

    guestWrap.addEventListener('focusout', function (e) {
      if (window.innerWidth > 992 && !guestWrap.contains(e.relatedTarget)) {
        closeGuestDropdown();
      }
    });

    document.addEventListener('click', function (e) {
      if (!guestWrap.contains(e.target)) {
        closeGuestDropdown();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && guestWrap.classList.contains('is-open')) {
        closeGuestDropdown(true);
      }
    });
  }
});
</script>
