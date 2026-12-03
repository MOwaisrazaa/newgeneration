@extends('newgeneration.layouts.app')

@section('title', 'Shopping Cart | New Generation')

@section('content')
@php
  $isEmptyCheckoutRedirect = session('error') === 'Your cart is empty or invalid.' && (int) ($cartCount ?? 0) <= 0;
@endphp

@if($isEmptyCheckoutRedirect)
  <div class="ng-ec-page">
    <!-- Minimal Centered Logo Header -->
    <div class="ng-co-header ng-ec-header" role="banner">
      <div class="ng-co-header-inner">
        <a href="{{ route('home') }}" class="ng-co-logo-link ng-ec-logo-link" aria-label="NEW GENERATION Home">
          @php
            $ecLogoPath = file_exists(public_path('bawanytraders/images/logo-dark.png'))
              ? asset('bawanytraders/images/logo-dark.png')
              : asset('bawanytraders/images/logo.png');
          @endphp
          <span class="ng-co-logo-mark ng-ec-logo-mark" style="-webkit-mask-image: url('{{ $ecLogoPath }}'); mask-image: url('{{ $ecLogoPath }}');" role="img" aria-label="NEW GENERATION"></span>
          <span class="ng-co-logo-text" aria-hidden="true">
            <span class="ng-co-logo-title ng-ec-logo-title">NEW</span>
            <span class="ng-co-logo-subtitle ng-ec-logo-subtitle">GENERATION</span>
          </span>
        </a>
      </div>
    </div>

    <!-- Full-Width Empty Cart Section -->
    <section class="ng-ec-band" aria-label="Empty Shopping Cart">
      <div class="ng-ec-band-inner">
        <svg class="ng-ec-cart-svg" width="148" height="148" viewBox="0 0 148 148" fill="none" aria-hidden="true">
          <path d="M22 30H38L52 96H114L126 48H42" stroke="#D1D5DB" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="60" cy="116" r="7.5" stroke="#D1D5DB" stroke-width="5.5"/>
          <circle cx="106" cy="116" r="7.5" stroke="#D1D5DB" stroke-width="5.5"/>
          <line x1="70" y1="60" x2="94" y2="84" stroke="#D1D5DB" stroke-width="5.5" stroke-linecap="round"/>
          <line x1="94" y1="60" x2="70" y2="84" stroke="#D1D5DB" stroke-width="5.5" stroke-linecap="round"/>
        </svg>
        <h1 class="ng-ec-title">Your Cart Is Empty</h1>
        <a href="{{ route('bawany.collection') }}" class="ng-ec-btn">Start Shopping</a>
      </div>
    </section>

    <div class="ng-ec-bottom-white" aria-hidden="true"></div>
  </div>
@else

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 12px 0; background: var(--bg-light); border-bottom: 1px solid var(--border-color);">
    <div class="container" style="display: flex; align-items: center; gap: 10px; font-size: 0.88rem; color: var(--text-muted);">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none;">Home</a>
      <span>/</span>
      <span style="color: var(--text-dark); font-weight: 600;">Shopping Cart</span>
    </div>
  </div>

  <section class="cart-main-section" style="padding: 30px 0 50px;">
    <div class="container">
      <!-- PREMIUM CART HEADER BANNER -->
      <div class="cart-hero-banner" style="background: linear-gradient(135deg, #0b132a 0%, #142342 50%, #0f172a 100%); border-top: 3.5px solid #176B4D; padding: 26px 32px; border-radius: 16px; margin-bottom: 30px; color: #ffffff; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.25); flex-wrap: wrap; gap: 16px;">
        <div class="cart-hero-content" style="display: flex; align-items: center; gap: 18px;">
          <div class="cart-hero-icon" style="background: rgba(13, 148, 136, 0.18); border: 1.5px solid rgba(13, 148, 136, 0.4); width: 54px; height: 54px; border-radius: 14px; display: flex; align-items: center; justify-content: center; color: #00d2b5; font-size: 1.5rem; flex-shrink: 0; box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <div class="cart-hero-text">
            <h1 class="cart-hero-title" style="font-size: 1.65rem; font-weight: 800; margin-bottom: 4px; color: #ffffff; letter-spacing: -0.3px;">Your Shopping Cart</h1>
            <p class="cart-hero-desc" style="color: #94a3b8; font-size: 0.9rem; margin: 0;">Review your selected items and proceed to secure checkout.</p>
          </div>
        </div>
        <div class="cart-hero-ssl" style="display: flex; align-items: center; gap: 8px; background: rgba(255, 255, 255, 0.07); border: 1px solid rgba(255, 255, 255, 0.12); padding: 8px 16px; border-radius: 30px; font-size: 0.82rem; font-weight: 600; color: #e2e8f0; backdrop-filter: blur(4px);">
          <i class="fas fa-shield-alt" style="color: #00d2b5; font-size: 0.95rem;"></i>
          <span>256-Bit SSL Encrypted</span>
        </div>
      </div>

      <!-- Livewire Cart Component -->
      @livewire('shoppingcart')

    </div>
  </section>

  <style>
    @media (max-width: 767.98px) {
      .cart-main-section {
        padding: 15px 0 35px !important;
      }
      .cart-hero-banner {
        padding: 16px 18px !important;
        margin-bottom: 20px !important;
        border-radius: 14px !important;
        gap: 12px !important;
      }
      .cart-hero-content {
        gap: 12px !important;
        width: 100% !important;
      }
      .cart-hero-icon {
        width: 44px !important;
        height: 44px !important;
        font-size: 1.2rem !important;
        border-radius: 12px !important;
      }
      .cart-hero-title {
        font-size: 1.55rem !important;
        font-weight: 600 !important;
        line-height: 1.25 !important;
        margin-bottom: 2px !important;
        letter-spacing: -0.2px !important;
      }
      .cart-hero-desc {
        font-size: 0.88rem !important; /* ~14px */
        line-height: 1.35 !important;
      }
      .cart-hero-ssl {
        padding: 5px 12px !important;
        font-size: 0.8rem !important; /* ~13px */
        width: fit-content !important;
      }
    }
  </style>
@endif

@endsection
