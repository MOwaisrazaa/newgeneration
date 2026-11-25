@extends('bawanytraders.layouts.app')

@section('title', 'Checkout | Bawany Traders Official')

@section('content')

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 12px 0; background: var(--bg-light); border-bottom: 1px solid var(--border-color); width: 100%; box-sizing: border-box;">
    <div class="container" style="display: flex; align-items: center; gap: 8px; font-size: 0.88rem; color: var(--text-muted); flex-wrap: wrap;">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none;">Home</a>
      <span>/</span>
      <a href="{{ route('shopping-cart') }}" style="color: var(--primary-teal); text-decoration: none;">Cart</a>
      <span>/</span>
      <span style="color: var(--text-dark); font-weight: 600;">Checkout</span>
    </div>
  </div>

  <section class="checkout-page-section" style="padding: 30px 0 60px; width: 100%; box-sizing: border-box; overflow-x: hidden;">
    <div class="container">
      
      <!-- Checkout Hero Banner -->
      <div class="checkout-hero-banner">
        <div class="hero-banner-text">
          <h1 class="hero-banner-title">Complete Order Checkout</h1>
          <p class="hero-banner-desc">Enter your shipping details and select your preferred payment method.</p>
        </div>
        <div class="hero-banner-icon">
          <i class="fas fa-lock"></i>
        </div>
      </div>

      <!-- Livewire Checkout Component -->
      @livewire('checkout')

    </div>
  </section>

@endsection
