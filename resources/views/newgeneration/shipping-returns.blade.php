@extends('bawanytraders.layouts.app')

@section('title', 'Shipping & Returns Policy | Bawany Traders Official')

@section('content')

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 15px 0; background: var(--bg-light); border-bottom: 1px solid var(--border-color);">
    <div class="container" style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-muted);">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none;">Home</a>
      <span>/</span>
      <span style="color: var(--text-dark); font-weight: 600;">Shipping & Returns</span>
    </div>
  </div>

  <section style="padding: 40px 0 60px;">
    <div class="container" style="max-width: 900px;">
      
      <div style="background: var(--white); padding: 40px; border-radius: 16px; border: 1px solid var(--border-color); line-height: 1.7; color: var(--text-dark);">
        <h1 style="font-size: 1.8rem; margin-bottom: 20px; border-bottom: 2px solid var(--primary-teal); padding-bottom: 10px;">Shipping & Delivery Policy</h1>
        
        <p>At <strong>BAWANY TRADERS OFFICIAL</strong>, we strive to dispatch your orders as quickly as possible. All orders are carefully packed and dispatched through premier courier services across Pakistan.</p>

        <h3 style="font-size: 1.2rem; margin-top: 25px; margin-bottom: 10px;"><i class="fas fa-truck" style="color: var(--primary-teal); margin-right: 8px;"></i>Delivery Timelines</h3>
        <p>Orders in major cities (Karachi, Lahore, Islamabad, Rawalpindi) typically arrive in 2 to 3 business days. Other regions are delivered within 3 to 5 business days.</p>

        <h3 style="font-size: 1.2rem; margin-top: 25px; margin-bottom: 10px;"><i class="fas fa-undo" style="color: var(--primary-teal); margin-right: 8px;"></i>Returns & Warranty Coverage</h3>
        <p>If you receive a defective or damaged product, please notify our team within 7 days of receiving the package for a quick replacement or return process.</p>

        <h3 style="font-size: 1.2rem; margin-top: 25px; margin-bottom: 10px;"><i class="fas fa-headset" style="color: var(--primary-teal); margin-right: 8px;"></i>Need Support?</h3>
        <p>If you have any questions regarding your shipment, track your parcel on our <a href="{{ route('bawany.track-order') }}" style="color: var(--primary-teal); text-decoration: underline;">Order Tracker</a> page or contact us at <strong>{{ store_setting('store_phone', '0314-0270274') }}</strong>.</p>
      </div>

    </div>
  </section>

@endsection
