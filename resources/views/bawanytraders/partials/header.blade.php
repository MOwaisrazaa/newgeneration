<!-- ==========================================
     HEADER SECTION (BAWANY TRADERS OFFICIAL)
     ========================================== -->
<header>
  <!-- Top Bar Ticker -->
  @if(store_setting('show_top_info_bar', '1') == '1')
    <div class="top-bar-ticker">
      <div class="container">
        @php
          $topEmail = store_setting('store_email', 'info@bawanytraders.pk');
          $announcement = store_setting('topbar_announcement_text') ?: store_setting('topbar_free_shipping_text', 'JOIN OUR COMMUNITY GROUP TODAY - SEND YOUR NAME, CITY & AREA TO 0314-0270274');
          $showSocial = store_setting('show_header_social_icons', '1') == '1';
          $facebookUrl = store_setting('facebook_url');
          $instagramUrl = store_setting('instagram_url');
          $tiktokUrl = store_setting('tiktok_url');
        @endphp

        <div class="ticker-left">
          @if(!empty($topEmail))
            <a href="mailto:{{ $topEmail }}"><i class="far fa-envelope"></i> {{ $topEmail }}</a>
          @endif
        </div>

        <div class="ticker-center">
          @if(!empty($announcement))
            <div class="ticker-wrapper">
              <div class="ticker-text">{{ $announcement }}</div>
            </div>
          @endif
        </div>

        <div class="ticker-right">
          @if($showSocial)
            @if(!empty($facebookUrl) && $facebookUrl !== '#')
              <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            @endif
            @if(!empty($instagramUrl) && $instagramUrl !== '#')
              <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            @endif
            @if(!empty($tiktokUrl) && $tiktokUrl !== '#')
              <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
            @endif
          @endif
        </div>
      </div>
    </div>
  @endif

  <!-- Main Navigation Bar -->
  <div class="main-nav">
    <div class="container">
      <!-- Hamburger Menu for Mobile -->
      <button class="mobile-toggle" id="mobileToggle" aria-label="Open navigation menu">
        <i class="fas fa-bars"></i>
      </button>

      <!-- Brand Logo -->
      <a href="{{ route('home') }}" class="logo" id="brandLogo">
        <img src="{{ asset('bawanytraders/images/logo.png') }}" alt="Bawany Traders" class="logo-img">
        <div class="logo-text-wrapper">
          <span class="logo-title">BAWANY</span>
          <span class="logo-subtitle">TRADERS OFFICIAL</span>
        </div>
      </a>

      <!-- Search Container -->
      <form action="{{ route('bawany.collection') }}" method="GET" class="search-container">
        <select class="search-category" name="category" id="searchCategory" aria-label="Select category filter">
          <option value="all">All Categories</option>
          @foreach($headerCategories ?? [] as $cat)
            <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
        <input type="text" class="search-input" name="q" value="{{ request('q') }}" id="searchInput" placeholder="{{ store_setting('header_search_placeholder', 'Search for products, brands and more...') }}" aria-label="Search inputs">
        <button type="submit" class="search-btn" id="searchBtn" aria-label="Execute search">
          <i class="fas fa-search"></i>
        </button>
      </form>

      <!-- Action Items (Wishlist, Cart, Account) -->
      <div class="nav-actions">
        <button type="button" class="mobile-search-toggle-btn" id="mobileSearchToggleBtn" aria-label="Toggle mobile search">
          <i class="fas fa-search"></i>
        </button>
        <a href="{{ route('bawany.wishlist') }}" class="nav-action-item" id="wishlistAction">
          <i class="far fa-heart"></i>
          <span>Wishlist</span>
          <span class="badge" id="wishlistBadge">{{ \App\Services\WishlistService::getWishlistCount() }}</span>
        </a>
        <a href="{{ route('shopping-cart') }}" class="nav-action-item" id="cartAction">
          <i class="fas fa-shopping-cart"></i>
          <span>Cart</span>
          <span class="badge" id="cartBadge">{{ $cartCount ?? 0 }}</span>
        </a>
        @auth
          <div class="nav-action-item account-dropdown-container" id="accountDropdownContainer">
            <button type="button" class="account-dropdown-toggle" id="accountDropdownToggle" aria-haspopup="true" aria-expanded="false" aria-label="User Account Menu">
              <i class="fas fa-user-circle"></i>
              <span>{{ Str::limit(auth()->user()->name, 8) }}</span>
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
          <a href="{{ route('sign-in') }}" class="nav-action-item" id="accountAction">
            <i class="far fa-user"></i>
            <span>Account</span>
          </a>
        @endauth
      </div>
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

  <!-- Sub Navigation Bar -->
  <nav class="sub-nav">
    <div class="container">
      <!-- Category Dropdown Button -->
      <div class="category-dropdown">
        <button class="category-btn" id="categoryBtn">
          <i class="fas fa-bars"></i>
          <span>Shop by Categories</span>
          <i class="fas fa-chevron-down" style="font-size: 0.75rem;"></i>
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

      <!-- Navigation Links -->
      <div class="nav-links">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('bawany.collection') }}" class="{{ request()->routeIs('bawany.collection') ? 'active' : '' }}">All Products</a>
        <a href="{{ route('bawany.deals') }}" class="{{ request()->routeIs('bawany.deals') ? 'active' : '' }}">Deals</a>
        <a href="{{ route('bawany.about') }}" class="{{ request()->routeIs('bawany.about') ? 'active' : '' }}">About Us</a>
        <a href="{{ route('bawany.contact') }}" class="{{ request()->routeIs('bawany.contact') ? 'active' : '' }}">Contact Us</a>
        <a href="{{ route('bawany.track-order') }}" class="{{ request()->routeIs('bawany.track-order') ? 'active' : '' }}">{{ store_setting('track_order_btn_label', 'Track Order') }}</a>
      </div>
    </div>
  </nav>
</header>

<!-- Mobile Sidebar / Drawer -->
<div class="drawer-overlay" id="drawerOverlay"></div>
<div class="mobile-nav-drawer" id="mobileDrawer">
  <!-- 1. Drawer Header -->
  <div class="drawer-header">
    <a href="{{ route('home') }}" class="logo">
      <img src="{{ asset('bawanytraders/images/logo.png') }}" alt="Bawany Traders" class="logo-img">
      <div class="logo-text-wrapper">
        <span class="logo-title">BAWANY</span>
        <span class="logo-subtitle">TRADERS OFFICIAL</span>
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
  color: var(--primary-teal, #00969a) !important;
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
  color: #0d9488 !important;
  width: 18px !important;
  text-align: center !important;
  margin-bottom: 0 !important;
}

.account-dropdown-item:hover {
  background-color: #e6f4f4 !important;
  color: #0d9488 !important;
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
    background-color: var(--primary-teal, #00969a) !important;
    border-color: var(--primary-teal, #00969a) !important;
    color: #ffffff !important;
  }

  .mobile-expandable-search {
    width: 100% !important;
    background: #0b1325 !important;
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
    border: 1.5px solid var(--primary-teal, #00969a) !important;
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
    background: var(--primary-teal, #00969a) !important;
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
    background: #007d80 !important;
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
});
</script>
