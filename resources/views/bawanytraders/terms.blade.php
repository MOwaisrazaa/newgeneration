@extends('bawanytraders.layouts.app')

@section('title', 'Terms & Conditions | Bawany Traders Official')

@section('content')

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 15px 0; background: var(--bg-light); border-bottom: 1px solid var(--border-color);">
    <div class="container" style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-muted);">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none;">Home</a>
      <span>/</span>
      <span style="color: var(--text-dark); font-weight: 600;">Terms & Conditions</span>
    </div>
  </div>

  <section style="padding: 40px 0 60px;">
    <div class="container" style="max-width: 900px;">
      
      <div style="background: var(--white); padding: 40px; border-radius: 16px; border: 1px solid var(--border-color); line-height: 1.7; color: var(--text-dark);">
        <h1 style="font-size: 1.8rem; margin-bottom: 20px; border-bottom: 2px solid var(--primary-teal); padding-bottom: 10px;">Terms & Conditions</h1>
        
        <p>Welcome to <strong>BAWANY TRADERS OFFICIAL</strong>. By accessing our website, browsing our product catalog, or placing an order, you agree to comply with and be bound by the following terms and conditions.</p>

        <h3 style="font-size: 1.2rem; margin-top: 25px; margin-bottom: 10px;">1. Order Placement & Pricing</h3>
        <p>All prices listed on our storefront are in Pakistani Rupees (Rs.). We reserve the right to modify prices or adjust availability based on stock updates.</p>

        <h3 style="font-size: 1.2rem; margin-top: 25px; margin-bottom: 10px;">2. Payment Methods</h3>
        <p>We accept Advance Payment via Bank Transfer, EasyPaisa, JazzCash, and online payment methods. Full payment must be completed before order processing and dispatch.</p>

        <h3 style="font-size: 1.2rem; margin-top: 25px; margin-bottom: 10px;">3. Returns & Exchange Policy</h3>
        <p>Damaged or defective items reported within 7 days of delivery are eligible for replacement or return according to our customer guarantee policy.</p>

        <h3 style="font-size: 1.2rem; margin-top: 25px; margin-bottom: 10px;">4. Customer Service Contact</h3>
        <p>For assistance with terms or orders, contact us at <strong>{{ store_setting('store_phone', '0314-0270274') }}</strong>.</p>
      </div>

    </div>
  </section>

@endsection
