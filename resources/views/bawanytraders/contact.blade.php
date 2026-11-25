@extends('bawanytraders.layouts.app')

@section('title', 'Contact Us | Bawany Traders Official')
@section('meta_description', 'Contact Bawany Traders Official at Shop No. F-6, Central Mall (near Gull Plaza), Saddar, Karachi for product inquiries, order support and customer assistance.')

@section('content')

  <!-- ==========================================
       CONTACT HERO BANNER
       ========================================== -->
  <section class="about-hero">
    <div class="container">
      <div class="about-breadcrumb">
        <a href="{{ route('home') }}">HOME</a> <i class="fas fa-chevron-right" style="font-size: 0.75rem; margin: 0 5px;"></i> <span>CONTACT US</span>
      </div>
      <h1 class="about-title-large">Contact Us</h1>
      <div class="about-sep-line"></div>
      <p class="about-hero-text">We're here to help! Reach out to us for any inquiries, support or feedback.</p>
    </div>
  </section>

  <!-- ==========================================
       CONTACT INFO ROW
       ========================================== -->
  <section class="section-padding" style="background-color: var(--white); padding-bottom: 20px;">
    <div class="container">
      <div class="contact-info-grid">
        
        <!-- Info Card 1: Visit Office -->
        @php
          $storeName = store_setting('public_store_name') ?: store_setting('store_name', 'BAWANY TRADERS OFFICIAL');
          $officeAddress = \App\Services\StoreSettingsService::getFormattedAddress();
        @endphp
        @if(!empty($officeAddress))
        <div class="contact-info-card">
          <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
          <h4>Visit Our Office</h4>
          @if(!empty($storeName))
            <strong>{{ $storeName }}</strong>
          @endif
          <p>{{ $officeAddress }}</p>
        </div>
        @endif

        <!-- Info Card 2: Call Us -->
        @php
          $phone = store_setting('primary_phone') ?: store_setting('store_phone', '0311-2678863');
          $phoneSanitized = preg_replace('/[^0-9+]/', '', $phone);
          $businessHours = \App\Services\StoreSettingsService::getBusinessHours();
        @endphp
        @if(!empty($phone))
        <div class="contact-info-card">
          <div class="contact-info-icon"><i class="fas fa-phone-alt"></i></div>
          <h4>Call Us</h4>
          <strong><a href="tel:{{ $phoneSanitized }}" style="color: inherit; text-decoration: none;">{{ $phone }}</a></strong>
          @if(!empty($businessHours))
            <p>{{ $businessHours }}</p>
          @endif
        </div>
        @endif

        <!-- Info Card 3: Email Us -->
        @php
          $email = store_setting('support_email') ?: store_setting('store_email', 'info@bawanytraders.pk');
        @endphp
        @if(!empty($email))
        <div class="contact-info-card">
          <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
          <h4>Email Us</h4>
          <strong><a href="mailto:{{ $email }}" style="color: inherit; text-decoration: none;">{{ $email }}</a></strong>
          <p>We reply within 24 hours</p>
        </div>
        @endif

        <!-- Info Card 4: WhatsApp Us -->
        @php
          $whatsappEnabled = store_setting('whatsapp_enabled', '1') == '1';
          $whatsappUrl = \App\Services\StoreSettingsService::getWhatsAppUrl();
          $whatsappDisplay = \App\Services\StoreSettingsService::getWhatsAppDisplayNumber();
        @endphp
        @if($whatsappEnabled && !empty($whatsappUrl))
        <div class="contact-info-card">
          <div class="contact-info-icon"><i class="fab fa-whatsapp"></i></div>
          <h4>WhatsApp Us</h4>
          <strong><a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" style="color: inherit; text-decoration: none;">{{ $whatsappDisplay }}</a></strong>
          <p>Chat with us on WhatsApp for quick assistance.</p>
        </div>
        @endif

      </div>
    </div>
  </section>

  <!-- ==========================================
       FORM & MAP SECTION
       ========================================== -->
  <section class="section-padding" style="background-color: var(--white); padding-top: 20px;">
    <div class="container">
      
      @if(session('success'))
        <div style="background: rgba(0, 150, 154, 0.12); border-left: 4px solid var(--primary-teal); color: var(--primary-teal); padding: 15px 20px; border-radius: 8px; font-weight: 600; margin-bottom: 25px;">
          <i class="fas fa-check-circle" style="margin-right: 8px;"></i> {{ session('success') }}
        </div>
      @endif

      <div class="contact-main-grid">
        
        <!-- Send Us a Message -->
        <div class="contact-form-card">
          <h3>Send Us a Message</h3>
          <p>Fill in the form below and our team will get back to you as soon as possible.</p>
          
          <form action="{{ route('bawany.contact.store') }}" method="POST">
            @csrf
            <div class="form-row-2">
              <div class="form-group">
                <label for="contactName">Your Name *</label>
                <input type="text" id="contactName" name="name" value="{{ old('name', auth()->user()?->name) }}" required placeholder="Enter your name">
                @error('name') <span style="color: #e74c3c; font-size: 0.8rem; display: block; margin-top: 4px;">{{ $message }}</span> @enderror
              </div>
              <div class="form-group">
                <label for="contactEmail">Your Email *</label>
                <input type="email" id="contactEmail" name="email" value="{{ old('email', auth()->user()?->email) }}" required placeholder="Enter your email">
                @error('email') <span style="color: #e74c3c; font-size: 0.8rem; display: block; margin-top: 4px;">{{ $message }}</span> @enderror
              </div>
            </div>
            
            <div class="form-group">
              <label for="contactSubject">Subject *</label>
              <input type="text" id="contactSubject" name="subject" value="{{ old('subject') }}" required placeholder="e.g. Order Support / Product Inquiry">
              @error('subject') <span style="color: #e74c3c; font-size: 0.8rem; display: block; margin-top: 4px;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
              <label for="contactMessage">Your Message *</label>
              <textarea id="contactMessage" name="message" rows="5" required placeholder="Write your message here...">{{ old('message') }}</textarea>
              @error('message') <span style="color: #e74c3c; font-size: 0.8rem; display: block; margin-top: 4px;">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-teal" style="padding: 12px 30px; font-size: 1rem; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
              <i class="fas fa-paper-plane"></i> Send Message
            </button>
          </form>
        </div>

        <!-- Our Location Map -->
        <div class="contact-map-card">
          <div>
            <h3>Our Location</h3>
            <div class="map-container-img">
              <a href="https://www.google.com/maps/search/?api=1&query=Central+Mall+Saddar+Karachi+Bawany+Traders+Official" target="_blank" title="View on Google Maps" style="display: block; width: 100%; height: 100%;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.3129598687796!2d67.02641887609204!3d24.85324544555811!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e76a603a11f%3A0xe5a14d59f3d9bb6c!2sCentral%20Mall%2C%20Saddar%20Karachi!5e0!3m2!1sen!2spk!4v1783522200000!5m2!1sen!2spk" width="100%" height="100%" style="border:0; pointer-events: none;" allowfullscreen="" loading="lazy"></iframe>
              </a>
            </div>
          </div>
          
          <div class="easy-find-bar">
            <div class="easy-find-icon"><i class="fas fa-car"></i></div>
            <div class="easy-find-text">
              <h6>Easy to Find Us</h6>
              <p>We are located in Central Mall, Saddar. Parking available for all customers.</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================
       FAQS ACCORDION SECTION
       ========================================== -->
  <section class="section-padding" style="border-top: 1px solid var(--border-gray); background-color: #F8FAFC;">
    <div class="container">
      <span class="section-badge" style="display: block; text-align: center; margin: 0 auto 10px auto;">NEED MORE HELP?</span>
      <h2 class="section-title" style="text-align: center; margin-bottom: 40px; font-size: 2.2rem; font-weight: 800; font-family: 'Space Grotesk', sans-serif;">Frequently Asked Questions</h2>
      
      <div class="faq-grid">
        <!-- Column 1 -->
        <div class="faq-column">
          <details class="faq-accordion" open>
            <summary class="faq-summary">
              <span>What are your delivery areas?</span>
              <i class="fas fa-chevron-down"></i>
            </summary>
            <div class="faq-content">
              <p>We deliver nationwide across Pakistan! No matter where you are located, we will ship premium gadgets safely to your doorstep.</p>
            </div>
          </details>

          <details class="faq-accordion">
            <summary class="faq-summary">
              <span>How can I track my order?</span>
              <i class="fas fa-chevron-down"></i>
            </summary>
            <div class="faq-content">
              <p>Once your package leaves our warehouse, you will receive a tracking link via email/SMS. You can also click the "Track Order" link in our header and enter your order number.</p>
            </div>
          </details>
        </div>

        <!-- Column 2 -->
        <div class="faq-column">
          <details class="faq-accordion" open>
            <summary class="faq-summary">
              <span>What is your return policy?</span>
              <i class="fas fa-chevron-down"></i>
            </summary>
            <div class="faq-content">
              <p>We offer a hassle-free replacement warranty on all products. If your item arrives damaged or defective, contact us immediately for a swift exchange.</p>
            </div>
          </details>

          <details class="faq-accordion">
            <summary class="faq-summary">
              <span>What payment methods do you accept?</span>
              <i class="fas fa-chevron-down"></i>
            </summary>
            <div class="faq-content">
              <p>We accept advance payments via JazzCash, Easypaisa, Bank Transfer, and Credit/Debit cards for safe and protected order processing.</p>
            </div>
          </details>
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
