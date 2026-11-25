<!-- ==========================================
     FOOTER SECTION (BAWANY TRADERS OFFICIAL)
     ========================================== -->
<footer>
  <div class="container">
    <div class="footer-top" data-stagger="true">

      <!-- Column 1: Brand details -->
      <div class="footer-column footer-brand reveal-on-scroll">
        <a href="{{ route('home') }}" class="logo">
          <img src="{{ asset('bawanytraders/images/logo.png') }}" alt="Bawany Traders" class="logo-img">
          <div class="logo-text-wrapper">
            <span class="logo-title" style="color: var(--white);">BAWANY</span>
            <span class="logo-subtitle">TRADERS OFFICIAL</span>
          </div>
        </a>
        @php
          $footerDesc = store_setting('footer_description') ?: store_setting('short_store_description', 'Your trusted destination for the latest gadgets, electronics & smart accessories in Pakistan.');
        @endphp
        <p>{{ $footerDesc }}</p>
        <div class="social-links">
          @if(store_setting('facebook_enabled', '1') == '1' && store_setting('facebook_url'))
            <a href="{{ store_setting('facebook_url') }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          @endif
          @if(store_setting('instagram_enabled', '1') == '1' && store_setting('instagram_url'))
            <a href="{{ store_setting('instagram_url') }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          @endif
          @if(store_setting('youtube_enabled', '1') == '1' && store_setting('youtube_url'))
            <a href="{{ store_setting('youtube_url') }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          @endif
          @if(store_setting('tiktok_enabled', '1') == '1' && store_setting('tiktok_url'))
            <a href="{{ store_setting('tiktok_url') }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
          @endif
        </div>
      </div>

      <!-- Column 2: Useful Links -->
      <div class="footer-column reveal-on-scroll">
        <h3>Useful Links</h3>
        <ul class="footer-links-list">
          <li><a href="{{ route('bawany.about') }}">About Us</a></li>
          <li><a href="{{ route('bawany.track-order') }}">Track Order</a></li>
          <li><a href="{{ route('bawany.privacy') }}">Privacy Policy</a></li>
          <li><a href="{{ route('bawany.terms') }}">Terms & Conditions</a></li>
          <li><a href="{{ route('bawany.contact') }}">Contact Us</a></li>
        </ul>
      </div>

      <!-- Column 3: Customer Service -->
      <div class="footer-column reveal-on-scroll">
        <h3>Customer Service</h3>
        <ul class="footer-links-list">
          <li><a href="{{ route('bawany.faq') }}">Help Center / FAQ</a></li>
          <li><a href="{{ route('bawany.contact') }}">Support Ticket</a></li>
          <li><a href="{{ route('bawany.shipping') }}">Shipping Policy</a></li>
          @php
            $footerPhone = store_setting('footer_phone') ?: (store_setting('primary_phone') ?: store_setting('store_phone', '0311-2678863'));
            $phoneSanitized = preg_replace('/[^0-9+]/', '', $footerPhone);
          @endphp
          @if(!empty($footerPhone))
            <li><a href="tel:{{ $phoneSanitized }}"><i class="fas fa-phone-alt"></i> {{ $footerPhone }}</a></li>
          @endif
        </ul>
      </div>

      <!-- Column 4: Newsletter -->
      <div class="footer-column reveal-on-scroll">
        <h3>{{ store_setting('newsletter_heading', 'Newsletter') }}</h3>
        <p style="font-size: 0.85rem; margin-bottom: 15px; line-height: 1.5;">{{ store_setting('newsletter_description', 'Subscribe to get updates on new arrivals, exclusive deals & offers.') }}</p>
        <form class="newsletter-form" id="newsletterForm">
          <input type="email" class="newsletter-input" id="newsletterInput" placeholder="Enter your email" required aria-label="Email address for subscription">
          <button type="submit" class="newsletter-btn" aria-label="{{ store_setting('newsletter_button_label', 'Subscribe') }}">
            <i class="fas fa-paper-plane"></i>
          </button>
        </form>
      </div>

    </div>

    <!-- Copyright Bottom -->
    <div class="footer-bottom">
      <div class="container">
        @php
          $copyName = store_setting('copyright_name', store_setting('public_store_name', 'BAWANY TRADERS OFFICIAL'));
          $copyText = store_setting('copyright_text', 'All Rights Reserved.');
        @endphp
        <p>&copy; {{ date('Y') }} <a href="{{ route('home') }}" class="footer-brand-link">{{ $copyName }}</a>. {{ $copyText }}</p>
        <p>Powered by <a href="https://snipezon.com" target="_blank" style="color: var(--primary-teal); text-decoration: none; font-weight: 600;">snipezon.com</a></p>
      </div>
    </div>
  </div>
</footer>
