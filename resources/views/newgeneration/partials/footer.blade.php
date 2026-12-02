<!-- ==========================================
     FOOTER SECTION (NEW GENERATION — PHASE 18)
     ========================================== -->
<footer class="ng-footer">
  <div class="container ng-footer-inner">
    <div class="ng-footer-grid" data-stagger="true">

      <!-- Column 1: Brand details -->
      <div class="footer-column footer-brand ng-footer-col-brand reveal-on-scroll">
        <a href="{{ route('home') }}" class="ng-footer-logo-link" aria-label="NEW GENERATION Home">
          @php
            $footerLogoPath = file_exists(public_path('bawanytraders/images/logo-dark.png'))
              ? asset('bawanytraders/images/logo-dark.png')
              : asset('bawanytraders/images/logo.png');
          @endphp
          <span class="ng-footer-logo-mark" style="-webkit-mask-image: url('{{ $footerLogoPath }}'); mask-image: url('{{ $footerLogoPath }}');" role="img" aria-label="NEW GENERATION"></span>
          <span class="ng-footer-logo-text" aria-hidden="true">
            <span class="ng-footer-logo-title">NEW</span>
            <span class="ng-footer-logo-subtitle">GENERATION</span>
          </span>
        </a>
        <p class="ng-footer-desc">NEW GENERATION offers quality gadgets, home essentials, electronics and everyday accessories at great value. Our goal is to provide reliable products and a convenient shopping experience.</p>
      </div>

      <!-- Column 2: Quick Links (17%) -->
      <div class="footer-column ng-footer-col-links reveal-on-scroll">
        <h3>QUICK LINKS</h3>
        <ul class="footer-links-list">
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('bawany.about') }}">About Us</a></li>
          @auth
            <li><a href="{{ route('profile') }}">Account</a></li>
          @else
            <li><a href="{{ route('sign-in') }}">Account</a></li>
          @endauth
          <li><a href="{{ route('bawany.contact') }}">Contact Us</a></li>
          <li><a href="{{ route('bawany.track-order') }}">Track Order</a></li>
        </ul>
      </div>

      <!-- Column 3: Our Store (17%) -->
      <div class="footer-column ng-footer-col-store reveal-on-scroll">
        <h3>OUR STORE</h3>
        <ul class="footer-links-list">
          <li><a href="{{ route('bawany.terms') }}">Terms &amp; Conditions</a></li>
          <li><a href="{{ route('bawany.privacy') }}">Privacy Policy</a></li>
          <li><a href="{{ route('bawany.contact') }}">Support</a></li>
          <li><a href="{{ route('bawany.faq') }}">Help Center / FAQ</a></li>
          <li><a href="{{ route('bawany.shipping-returns') }}">Shipping &amp; Returns</a></li>
        </ul>
      </div>

      <!-- Column 4: Newsletter & Social (32%) -->
      <div class="footer-column ng-footer-col-news reveal-on-scroll">
        <h3>SIGN UP TO NEWSLETTERS</h3>
        <form class="newsletter-form ng-footer-newsletter-form" id="newsletterForm">
          <input type="email" class="newsletter-input ng-footer-newsletter-input" id="newsletterInput" placeholder="Enter Your Email" required aria-label="Email address for subscription">
          <button type="submit" class="newsletter-btn ng-footer-newsletter-btn">Subscribe</button>
        </form>

        <div class="ng-footer-social-wrap">
          <span class="ng-footer-follow-label">Follow Us:</span>
          <div class="social-links ng-footer-social-links">
            @if(store_setting('facebook_enabled', '1') == '1' && store_setting('facebook_url'))
              <a href="{{ store_setting('facebook_url') }}" class="social-link ng-footer-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            @endif
            @if(store_setting('instagram_enabled', '1') == '1' && store_setting('instagram_url'))
              <a href="{{ store_setting('instagram_url') }}" class="social-link ng-footer-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            @endif
            @if(store_setting('youtube_enabled', '1') == '1' && store_setting('youtube_url'))
              <a href="{{ store_setting('youtube_url') }}" class="social-link ng-footer-social-btn" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
            @endif
            @if(store_setting('tiktok_enabled', '1') == '1' && store_setting('tiktok_url'))
              <a href="{{ store_setting('tiktok_url') }}" class="social-link ng-footer-social-btn" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
            @endif
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Copyright Bottom Strip -->
  <div class="footer-bottom ng-footer-bottom">
    <div class="container ng-footer-bottom-inner">
      @php
        $copyName = store_setting('copyright_name', store_setting('public_store_name', 'NEW GENERATION'));
        $copyText = store_setting('copyright_text', 'All Rights Reserved.');
      @endphp
      <p>{{ date('Y') }} &copy; <a href="{{ route('home') }}" class="ng-footer-copy-link">{{ $copyName }}</a>. {{ $copyText }}</p>
      <p>Powered by <a href="https://snipezon.com" target="_blank" rel="noopener noreferrer" class="ng-footer-attr-link">snipezon.com</a></p>
    </div>
  </div>
</footer>
