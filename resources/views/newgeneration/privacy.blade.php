@extends('bawanytraders.layouts.app')

@section('title', 'Privacy Policy | Bawany Traders Official')

@section('content')

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 15px 0; background: var(--bg-light); border-bottom: 1px solid var(--border-color);">
    <div class="container" style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-muted);">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none;">Home</a>
      <span>/</span>
      <span style="color: var(--text-dark); font-weight: 600;">Privacy Policy</span>
    </div>
  </div>

  <section style="padding: 40px 0 60px;">
    <div class="container" style="max-width: 900px;">
      
      <div style="background: var(--white); padding: 40px; border-radius: 16px; border: 1px solid var(--border-color); line-height: 1.7; color: var(--text-dark);">
        <h1 style="font-size: 1.8rem; margin-bottom: 20px; border-bottom: 2px solid var(--primary-teal); padding-bottom: 10px;">Privacy Policy & Data Security</h1>
        
        <p>At <strong>BAWANY TRADERS OFFICIAL</strong>, protecting your privacy and personal data is our utmost priority. This Privacy Policy outlines how we collect, use, and safeguard your information when you interact with our e-commerce platform and purchase our products.</p>

        <h3 style="font-size: 1.2rem; margin-top: 25px; margin-bottom: 10px;">1. Information We Collect</h3>
        <p>When you place an order or contact us, we collect necessary personal details such as your name, email address, contact phone number, shipping address, and order history strictly for processing your purchases and customer service.</p>

        <h3 style="font-size: 1.2rem; margin-top: 25px; margin-bottom: 10px;">2. How We Use Your Data</h3>
        <ul>
          <li>Fulfilling and delivering your orders.</li>
          <li>Sending order confirmations, tracking details, and support ticket replies.</li>
          <li>Improving store catalog selection and customer experience.</li>
        </ul>

        <h3 style="font-size: 1.2rem; margin-top: 25px; margin-bottom: 10px;">3. Data Protection & Security</h3>
        <p>We implement robust encryption and security controls to safeguard your details. We do not sell, rent, or trade your personal information to third parties.</p>

        <h3 style="font-size: 1.2rem; margin-top: 25px; margin-bottom: 10px;">4. Contact Us</h3>
        <p>If you have any questions regarding your data privacy, please email us at <strong>{{ store_setting('store_email', 'info@bawanytradersofficial.com') }}</strong>.</p>
      </div>

    </div>
  </section>

@endsection
