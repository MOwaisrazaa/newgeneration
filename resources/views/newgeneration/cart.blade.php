@extends('bawanytraders.layouts.app')

@section('title', 'Shopping Cart | Bawany Traders Official')

@section('content')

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
      <div class="cart-hero-banner" style="background: linear-gradient(135deg, #0b132a 0%, #142342 50%, #0f172a 100%); border-top: 3.5px solid #0d9488; padding: 26px 32px; border-radius: 16px; margin-bottom: 30px; color: #ffffff; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.25); flex-wrap: wrap; gap: 16px;">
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

@endsection
