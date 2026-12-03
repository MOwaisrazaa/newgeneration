<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'New Generation | Premium Gadgets & Smart Accessories')</title>
  <meta name="description" content="@yield('meta_description', 'Shop the latest smart gadgets, home essentials, kitchen accessories, kids items and everyday products in Pakistan at New Generation.')">

  <!-- Favicon -->
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('bawanytraders/assets/favicon-32x32.png') }}?v=7">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('bawanytraders/assets/favicon-16x16.png') }}?v=7">
  <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('bawanytraders/assets/favicon-48x48.png') }}?v=7">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('bawanytraders/assets/apple-touch-icon.png') }}?v=7">
  <link rel="shortcut icon" href="{{ asset('bawanytraders/assets/favicon.ico') }}?v=7">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="{{ asset('bawanytraders/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('bawanytraders/image-skeleton.css') }}">
  <!-- FontAwesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  @livewireStyles
  @stack('styles')
  @stack('head')
</head>
@php
  $showLoginLoader = session('show_login_loader', false);
@endphp
<body class="{{ $showLoginLoader ? 'preloader-active' : '' }}">

  @if($showLoginLoader)
  <!-- PRELOADER / WELCOME SCREEN -->
  <div id="preloader">
    <div class="preloader-bg-particles">
      <span class="p-dot"></span>
      <span class="p-dot"></span>
      <span class="p-dot"></span>
      <span class="p-dot"></span>
      <span class="p-dot"></span>
      <span class="p-dot"></span>
    </div>
    
    <div class="preloader-card">
      <div class="hud-corner tl"></div>
      <div class="hud-corner tr"></div>
      <div class="hud-corner bl"></div>
      <div class="hud-corner br"></div>
      <div class="hologram-scanline"></div>

      <div class="preloader-content">
        <div class="preloader-logo-wrapper">
          <div class="spinner-ring outer-ring"></div>
          <div class="spinner-ring inner-ring"></div>
          <img src="{{ asset('bawanytraders/images/logo.png') }}" alt="New Generation Logo" class="preloader-logo">
          <div class="preloader-glow"></div>
        </div>
        
        <div class="preloader-text">
          <span class="preloader-title" id="preloaderTitle">
            <span class="preloader-letter">N</span>
            <span class="preloader-letter">E</span>
            <span class="preloader-letter">W</span>
          </span>
          <span class="preloader-subtitle">GENERATION</span>
        </div>
        
        <div class="preloader-progress-box">
          <div class="preloader-progress-container">
            <div class="preloader-progress-bar"></div>
          </div>
          <div class="preloader-status">
            <span class="preloader-loading-text">Connecting to Server...</span>
            <span class="preloader-percentage" id="preloaderPercent">0%</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif

  @php
    $isEmptyCheckoutPresentation = request()->routeIs('shopping-cart')
      && session('error') === 'Your cart is empty or invalid.'
      && (int) ($cartCount ?? 0) <= 0;
    $hideStorefrontChrome = request()->routeIs('checkout') || $isEmptyCheckoutPresentation;
  @endphp

  <!-- Header -->
  @unless($hideStorefrontChrome)
    @include('newgeneration.partials.header')
  @endunless

  <!-- Flash Messages / Toast Container -->
  @if (session('success'))
    <div style="max-width: 1200px; margin: 15px auto 0; padding: 0 15px;">
      <div style="background: rgba(46, 204, 113, 0.15); border-left: 4px solid #2ecc71; color: #2ecc71; padding: 12px 20px; border-radius: 8px; font-weight: 500;">
        <i class="fas fa-check-circle" style="margin-right: 8px;"></i> {{ session('success') }}
      </div>
    </div>
  @endif

  @if (session('error') && !str_contains(strtolower((string) session('error')), 'sign in') && !$isEmptyCheckoutPresentation)
    <div style="max-width: 1200px; margin: 15px auto 0; padding: 0 15px;">
      <div style="background: rgba(231, 76, 60, 0.15); border-left: 4px solid #e74c3c; color: #e74c3c; padding: 12px 20px; border-radius: 8px; font-weight: 500;">
        <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> {{ session('error') }}
      </div>
    </div>
  @endif

  <!-- Main Content View -->
  <main id="main-content">
    @yield('content')
  </main>

  <!-- Footer -->
  @unless($hideStorefrontChrome)
    @include('newgeneration.partials.footer')
  @endunless

  <!-- Floating WhatsApp Button -->
  @unless($hideStorefrontChrome)
    @include('newgeneration.partials.whatsapp-float')
  @endunless

  <!-- Slide-In Shopping Cart Drawer -->
  @unless(request()->routeIs('shopping-cart'))
    @include('newgeneration.partials.cart-drawer')
  @endunless

  <!-- Scripts -->
  <script src="{{ asset('bawanytraders/script.js') }}"></script>
  <script src="{{ asset('bawanytraders/image-skeleton.js') }}"></script>
  @livewireScripts
  @stack('scripts')
</body>
</html>
