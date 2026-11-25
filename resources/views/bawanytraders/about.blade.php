@extends('bawanytraders.layouts.app')

@section('title', 'About Us | Bawany Traders Official')
@section('meta_description', 'Learn more about Bawany Traders Official, your trusted online store in Pakistan for smart gadgets, home essentials, kitchen accessories, kids products, storage solutions and everyday lifestyle items.')
@section('content')

  <!-- ==========================================
       ABOUT HERO BANNER
       ========================================== -->
  <section class="about-hero">
    <div class="container">
      <div class="about-breadcrumb">
        <a href="{{ route('home') }}">Home</a> <i class="fas fa-chevron-right" style="font-size: 0.75rem; margin: 0 5px;"></i> <span>About Us</span>
      </div>
      <h1 class="about-title-large">About<br><span class="text-teal">Bawany Traders</span></h1>
      <div class="about-sep-line"></div>
      <p class="about-hero-text">Your trusted destination for premium gadgets, electronics and smart accessories. We bring the latest technology to make your everyday life smarter and easier.</p>
    </div>
  </section>

  <!-- ==========================================
       OUR STORY / WHO WE ARE
       ========================================== -->
  <section class="section-padding" style="background-color: var(--white); padding: 80px 0;">
    <div class="container">
      <div class="about-content-grid">
        
        <!-- Showcase Image -->
        <div class="about-img-container reveal-on-scroll reveal-left">
          <img src="{{ asset('bawanytraders/images/about-showcase.png') }}" alt="Bawany Traders Flagship Store Showcase">
        </div>

        <!-- Story Text -->
        <div class="about-text reveal-on-scroll reveal-right">
          <span class="section-badge">OUR STORY</span>
          <h2 class="about-section-heading">Built on Trust. Driven by Passion.</h2>
          <p class="about-text-p">Bawany Traders was founded with a simple mission - to deliver 100% authentic technology products with a focus on quality, affordability and excellent customer service.</p>
          <p class="about-text-p">From the latest smartwatches to must-have accessories, we carefully curate every product to ensure you get the best value and latest innovation under one roof.</p>
          
          <!-- Features list -->
          <div class="about-feature-grid">
            <div class="about-feature-item">
              <div class="about-feature-icon"><i class="fas fa-award"></i></div>
              <div class="about-feature-text">
                <h5>100% Authentic</h5>
                <p>Genuine products from trusted brands.</p>
              </div>
            </div>

            <div class="about-feature-item">
              <div class="about-feature-icon"><i class="fas fa-tags"></i></div>
              <div class="about-feature-text">
                <h5>Best Prices</h5>
                <p>Competitive prices and regular deals.</p>
              </div>
            </div>

            <div class="about-feature-item">
              <div class="about-feature-icon"><i class="fas fa-shield-alt"></i></div>
              <div class="about-feature-text">
                <h5>Secure Shopping</h5>
                <p>Safe payments and data protection.</p>
              </div>
            </div>

            <div class="about-feature-item">
              <div class="about-feature-icon"><i class="fas fa-headset"></i></div>
              <div class="about-feature-text">
                <h5>Customer Support</h5>
                <p>We're here to help you every step of the way.</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================
       STATS SECTION
       ========================================== -->
  <section class="about-stats-section">
    <div class="container">
      <div class="about-stats-card">
        <div class="stat-col">
          <div class="stat-number">{{ number_format($customerCount ?? 0) }}</div>
          <div class="stat-title">Happy Customers</div>
          <div class="stat-desc">Across Pakistan</div>
        </div>
        <div class="stat-col">
          <div class="stat-number">{{ number_format($productCount ?? 0) }}</div>
          <div class="stat-title">Products</div>
          <div class="stat-desc">And Growing</div>
        </div>
        <div class="stat-col">
          <div class="stat-number">{{ number_format($storeRating ?? 0, 1) }}/5</div>
          <div class="stat-title">Store Rating</div>
          <div class="stat-desc">Based on Reviews</div>
        </div>
        <div class="stat-col">
          <div class="stat-number">{{ number_format($deliveredOrdersCount ?? 0) }}</div>
          <div class="stat-title">Orders Delivered</div>
          <div class="stat-desc">Successfully</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       OUR VALUES SECTION
       ========================================== -->
  <section class="section-padding" style="border-top: 1px solid var(--border-gray); background-color: #F8FAFC; padding: 80px 0;">
    <div class="container">
      <span class="section-badge" style="display: block; text-align: center; margin: 0 auto 10px auto;">OUR VALUES</span>
      <h2 class="section-title" style="text-align: center; margin-bottom: 40px; font-size: 2.2rem; font-weight: 800; font-family: 'Space Grotesk', sans-serif;">What We Stand For</h2>
      
      <div class="values-grid">
        <div class="value-card-v2">
          <div class="value-icon-v2"><i class="fas fa-gem"></i></div>
          <h4>Quality First</h4>
          <p>We never compromise on product quality.</p>
        </div>

        <div class="value-card-v2">
          <div class="value-icon-v2"><i class="fas fa-users"></i></div>
          <h4>Customer Focused</h4>
          <p>You are at the heart of everything we do.</p>
        </div>

        <div class="value-card-v2">
          <div class="value-icon-v2"><i class="fas fa-award"></i></div>
          <h4>Integrity</h4>
          <p>Honesty and transparency in every step.</p>
        </div>

        <div class="value-card-v2">
          <div class="value-icon-v2"><i class="fas fa-rocket"></i></div>
          <h4>Innovation</h4>
          <p>Bringing the latest tech to your doorstep.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       OUR TEAM SECTION
       ========================================== -->
  <section class="section-padding" style="border-top: 1px solid var(--border-gray); background-color: var(--white); padding: 80px 0;">
    <div class="container">
      <div class="about-team-grid">
        
        <!-- Team Text Info -->
        <div class="about-team-info">
          <span class="section-badge">OUR TEAM</span>
          <h2 class="about-section-heading">The People Behind Bawany Traders</h2>
          <p class="about-text-p">A dedicated team of tech enthusiasts working tirelessly to bring you the best gadgets and an unbeatable shopping experience.</p>
          <a href="{{ route('bawany.contact') }}" class="btn btn-teal" style="display: inline-block; padding: 12px 30px; font-size: 1rem; text-decoration: none; border-radius: 8px;">Get in Touch <i class="fas fa-arrow-right" style="margin-left: 8px;"></i></a>
        </div>

        <!-- Team Photo Image -->
        <div class="team-img-container">
          <img src="{{ asset('bawanytraders/images/about-team.png') }}" alt="Bawany Traders Official Operations Team">
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================
       PROPS BAR SECTION
       ========================================== -->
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

@endsection
