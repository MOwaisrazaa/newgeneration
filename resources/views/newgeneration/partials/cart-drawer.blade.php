<!-- ==========================================
     SLIDE-IN SHOPPING CART DRAWER (PHASE 23.1)
     ========================================== -->
<div class="ng-cd-overlay" id="ngCartDrawerOverlay" aria-hidden="true"></div>

<aside class="ng-cd-drawer"
       id="ngCartDrawer"
       role="dialog"
       aria-modal="true"
       aria-labelledby="ngCartDrawerTitle"
       aria-hidden="true">

  <!-- 1. Header -->
  <div class="ng-cd-header">
    <div class="ng-cd-header-left">
      <h2 class="ng-cd-title" id="ngCartDrawerTitle">Shopping Cart</h2>
    </div>
    <button type="button"
            class="ng-cd-close-btn"
            id="ngCartDrawerClose"
            aria-label="Close shopping cart">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>
  </div>

  <!-- 2. Scrollable Content Area -->
  <div class="ng-cd-scroll-area" id="ngCartScrollArea">
    <!-- Empty Cart State (Upper Portion) -->
    <div class="ng-cd-empty" id="ngCartEmptyBox" style="display: none;">
      <svg class="ng-cd-empty-svg" width="120" height="120" viewBox="0 0 120 120" fill="none" aria-hidden="true">
        <path d="M18 24H30L42 78H92L102 38H34" stroke="#D1D5DB" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="48" cy="94" r="6" stroke="#D1D5DB" stroke-width="4.5"/>
        <circle cx="86" cy="94" r="6" stroke="#D1D5DB" stroke-width="4.5"/>
        <line x1="56" y1="48" x2="76" y2="68" stroke="#D1D5DB" stroke-width="4.5" stroke-linecap="round"/>
        <line x1="76" y1="48" x2="56" y2="68" stroke="#D1D5DB" stroke-width="4.5" stroke-linecap="round"/>
      </svg>
      <p class="ng-cd-empty-msg">NO PRODUCTS IN THE CART.</p>
      <a href="{{ route('bawany.collection') }}" class="ng-cd-return-btn" id="ngCartReturnShopBtn">Return To Shop</a>
    </div>

    <!-- Authoritative Livewire Cart Items -->
    <div class="ng-cd-livewire-host" id="ngCartDrawerBody">
      @livewire('shoppingcart')
    </div>
  </div>

  <!-- 3. Persistent Order Summary & Bottom Action Buttons -->
  <div class="ng-cd-footer">
    <div class="ng-cd-summary-card">
      <div class="ng-cd-summary-head">
        <h3 class="ng-cd-summary-title">Order Summary</h3>
        <a href="{{ route('shopping-cart') }}" class="ng-cd-viewcart-link">View Full Cart</a>
      </div>
      <div class="ng-cd-summary-row">
        <span class="ng-cd-summary-label">Invoice Total:</span>
        <span class="ng-cd-summary-val" id="ngCartInvoiceTotal">Rs. 0</span>
      </div>
      <div class="ng-cd-summary-row">
        <span class="ng-cd-summary-label">Delivery Charges:</span>
        <span class="ng-cd-summary-val" id="ngCartDeliveryVal">Calculated at Checkout</span>
      </div>
    </div>

    <div class="ng-cd-actions-bar" id="ngCartDrawerActions">
      <button type="button" class="ng-cd-btn ng-cd-btn-continue" id="ngCartContinueBtn">
        CONTINUE SHOPPING
      </button>
      <a href="{{ route('checkout') }}" class="ng-cd-btn ng-cd-btn-checkout" id="ngCartCheckoutBtn">
        CHECKOUT
      </a>
    </div>
  </div>
</aside>
