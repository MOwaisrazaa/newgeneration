@extends('bawanytraders.layouts.app')

@section('title', 'Track Your Order | Bawany Traders Official')

@section('content')

  <!-- ==========================================
       BREADCRUMB SECTION
       ========================================== -->
  <div class="breadcrumb-container" style="padding: 15px 0; background-color: #f8fafc;">
    <div class="container">
      <div class="about-breadcrumb" style="font-size: 0.85rem; color: #00969A; font-weight: 500;">
        <a href="{{ route('home') }}" style="color: #00969A; text-decoration: none;">Home</a> 
        <i class="fas fa-chevron-right" style="font-size: 0.7rem; margin: 0 8px; color: #00969A;"></i> 
        <span style="color: #00969A;">Track Order</span>
      </div>
    </div>
  </div>

  <!-- ==========================================
       HERO & INPUT FORM SECTION
       ========================================== -->
  <section class="track-hero-section" style="padding: 20px 0 20px 0; background-color: #f8fafc;">
    <div class="container">
      
      <!-- Hero Grid Layout -->
      <div class="track-hero-grid">
        <div class="track-hero-content">
          <h1 class="track-title">Track Your Order</h1>
          <p class="track-subtitle">Stay updated with your order status in real time.<br>Enter your order details below to see the latest updates.</p>
        </div>
        <div class="track-hero-visual">
          <img src="{{ asset('bawanytraders/images/track-illustration.png') }}" alt="Tracking Illustration" class="track-ill-img" onerror="this.src='{{ asset('bawanytraders/images/logo.png') }}'">
        </div>
      </div>

      <!-- Input Form Card -->
      <div class="track-form-card">
        <form class="track-form" action="{{ route('bawany.track-order') }}" method="GET" id="orderTrackForm">
          <div class="track-form-grid">
            <div class="track-form-group">
              <label for="orderId" class="track-form-label">Order ID / Tracking Number</label>
              <input type="text" id="orderId" name="order_number" class="track-input" placeholder="e.g. BT-1001" value="{{ $query['order_number'] ?? '' }}" required>
            </div>
            <div class="track-form-group">
              <label for="emailOrPhone" class="track-form-label">Email / Phone Number</label>
              <input type="text" id="emailOrPhone" name="phone" class="track-input" placeholder="e.g. email or 03XX XXXXXXX" value="{{ $query['phone'] ?? $query['email'] ?? '' }}" required>
            </div>
            <div class="track-form-group track-btn-group">
              <button type="submit" class="track-submit-btn">
                <i class="fas fa-search"></i> Track Order
              </button>
            </div>
          </div>
        </form>

        @if($error)
          <div style="margin-top: 20px; background: rgba(231, 76, 60, 0.12); border-left: 4px solid #e74c3c; color: #e74c3c; padding: 12px 20px; border-radius: 8px; font-size: 0.9rem; font-weight: 500;">
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> {{ $error }}
          </div>
        @endif

        <div class="track-form-footer">
          <span class="track-help-text">Need help? <a href="{{ route('bawany.contact') }}" class="track-help-link">Contact Support <i class="fas fa-external-link-alt" style="font-size: 0.75rem;"></i></a></span>
        </div>
      </div>

    </div>
  </section>

  <!-- ==========================================
       ORDER DETAILS & TIMELINE SECTION
       ========================================== -->
  @if($order)
  <section class="track-details-section" id="trackingResultContainer" style="padding: 0 0 50px 0; background-color: #f8fafc;">
    <div class="container">
      
      <!-- Order Summary Card -->
      <div class="order-summary-card">
        <div class="order-info-header-grid">
          <div class="info-block">
            <span class="info-label">Order Number</span>
            <h4 class="info-value">{{ $order['orderNumber'] }} 
              <button class="copy-order-btn" title="Copy Order ID" aria-label="Copy Order ID" onclick="navigator.clipboard.writeText('{{ $order['orderNumber'] }}')">
                <i class="far fa-copy"></i>
              </button>
            </h4>
          </div>
          <div class="info-block">
            <span class="info-label">Order Date</span>
            <h4 class="info-value">{{ $order['orderDate'] }}</h4>
          </div>
          <div class="info-block">
            <span class="info-label">Estimated Delivery</span>
            <h4 class="info-value">{{ $order['estimatedDelivery'] }}</h4>
          </div>
          <div class="info-block address-block">
            <span class="info-label">Delivery Address</span>
            <div class="address-wrapper">
              <span class="address-name"><i class="fas fa-map-marker-alt" style="color: #00969A; margin-right: 6px;"></i> {{ $order['email'] ?? 'Customer' }}</span>
              <span class="address-line">{{ $order['address'] ?: 'Delivery address registered with order' }}</span>
            </div>
          </div>
        </div>

        <div class="order-info-footer-row">
          <div class="pm-block">
            <span class="pm-badge"><i class="far fa-money-bill-alt" style="color: #137333; margin-right: 8px;"></i> Payment Method</span>
            <span class="pm-value">{{ $order['paymentMethod'] }}</span>
          </div>
          <div class="total-block">
            <span class="total-label">Order Total</span>
            <span class="total-value">Rs. {{ number_format($order['total']) }}</span>
          </div>
        </div>

        <!-- Stepper Timeline -->
        @php
          $step = $order['statusStep'];
          $linePercent = $step >= 4 ? 100 : ($step == 3 ? 75 : ($step == 2 ? 50 : 25));
        @endphp
        <div class="track-stepper">
          <div class="stepper-line">
            <div class="stepper-line-fill" style="width: {{ $linePercent }}%;"></div>
          </div>
          
          <div class="stepper-step {{ $step >= 1 ? 'completed' : 'pending' }}">
            <div class="step-icon"><i class="fas fa-check"></i></div>
            <div class="step-label">Order Confirmed</div>
            <div class="step-date">{{ $order['orderDate'] }}</div>
          </div>
          
          <div class="stepper-step {{ $step >= 2 ? 'completed' : 'pending' }}">
            <div class="step-icon"><i class="fas fa-box"></i></div>
            <div class="step-label">Processing</div>
            <div class="step-date">{{ $step >= 2 ? 'In Progress' : '--' }}</div>
          </div>
          
          <div class="stepper-step {{ $step >= 3 ? 'completed' : 'pending' }}">
            <div class="step-icon"><i class="fas fa-truck"></i></div>
            <div class="step-label">Shipped</div>
            <div class="step-date">{{ $step >= 3 ? 'On the way' : '--' }}</div>
          </div>
          
          <div class="stepper-step {{ $step >= 4 ? 'completed' : 'pending' }}">
            <div class="step-icon"><i class="fas fa-home"></i></div>
            <div class="step-label">Delivered</div>
            <div class="step-date">{{ $step >= 4 ? 'Completed' : '--' }}</div>
          </div>
        </div>

        <!-- Stepper Status Banner -->
        <div class="stepper-status-banner-centered">
          <div class="status-badge-capsule">
            <i class="fas fa-shipping-fast" style="margin-right: 6px;"></i> {{ $order['statusMessage'] }}
          </div>
        </div>

      </div>

      <!-- Two Column Details: Tracking Log and Items -->
      <div class="track-layout-grid">
        
        <!-- Left: Tracking Updates Log -->
        <div class="track-log-card">
          <h3 class="track-section-title">Tracking Updates</h3>
          
          <div class="track-log-timeline">
            @if($step >= 3)
            <div class="timeline-log-item active">
              <div class="log-marker"><i class="fas fa-truck"></i></div>
              <div class="log-content-wrapper">
                <div class="log-text-block">
                  <h4 class="log-title">Shipment In Transit</h4>
                  <p class="log-desc">Your order has been handed over to courier and is in transit.</p>
                </div>
                <div class="log-time-block">
                  <span class="log-date">{{ $order['orderDate'] }}</span>
                </div>
              </div>
            </div>
            @endif

            @if($step >= 2)
            <div class="timeline-log-item active">
              <div class="log-marker"><i class="fas fa-box"></i></div>
              <div class="log-content-wrapper">
                <div class="log-text-block">
                  <h4 class="log-title">Packed & Ready</h4>
                  <p class="log-desc">Your items have been verified and packed at our warehouse.</p>
                </div>
                <div class="log-time-block">
                  <span class="log-date">{{ $order['orderDate'] }}</span>
                </div>
              </div>
            </div>
            @endif

            <div class="timeline-log-item active">
              <div class="log-marker"><i class="far fa-clipboard"></i></div>
              <div class="log-content-wrapper">
                <div class="log-text-block">
                  <h4 class="log-title">Order Received</h4>
                  <p class="log-desc">Your order has been received and confirmed in our system.</p>
                </div>
                <div class="log-time-block">
                  <span class="log-date">{{ $order['orderDate'] }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Order Items List -->
        <div class="track-items-card">
          <h3 class="track-section-title">Order Items <span>({{ count($order['items']) }})</span></h3>
          
          <div class="track-items-list">
            @foreach($order['items'] as $item)
            <div class="track-item-row">
              <div class="item-img-wrapper">
                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" onerror="this.src='{{ asset('bawanytraders/images/logo.png') }}'">
              </div>
              <div class="item-info">
                <h4><a href="{{ route('bawany.product', $item['slug']) }}" style="color: inherit; text-decoration: none;">{{ $item['name'] }}</a></h4>
                <span class="item-qty">Qty: {{ $item['quantity'] }}</span>
              </div>
              <div class="item-price">Rs. {{ number_format($item['total']) }}</div>
            </div>
            @endforeach
          </div>
        </div>

      </div>

      <!-- Support & Help Grid -->
      <div class="track-help-section">
        <h3 class="help-section-title">Need help with your order?</h3>
        <p class="help-section-subtitle">We are here to assist you with any queries.</p>
        
        <div class="help-cards-grid">
          <a href="{{ route('bawany.contact') }}" class="help-card">
            <div class="help-card-left">
              <div class="help-icon-box"><i class="fas fa-headset"></i></div>
              <div class="help-text">
                <h4>Contact Support</h4>
                <p>Talk to our support team</p>
              </div>
            </div>
            <i class="fas fa-chevron-right help-arrow"></i>
          </a>

          <a href="{{ route('bawany.shipping') }}" class="help-card">
            <div class="help-card-left">
              <div class="help-icon-box"><i class="fas fa-sync-alt"></i></div>
              <div class="help-text">
                <h4>Return Policy</h4>
                <p>Learn about our returns</p>
              </div>
            </div>
            <i class="fas fa-chevron-right help-arrow"></i>
          </a>

          <a href="{{ route('bawany.faq') }}" class="help-card">
            <div class="help-card-left">
              <div class="help-icon-box"><i class="far fa-question-circle"></i></div>
              <div class="help-text">
                <h4>FAQ</h4>
                <p>Find quick answers</p>
              </div>
            </div>
            <i class="fas fa-chevron-right help-arrow"></i>
          </a>
        </div>
      </div>

    </div>
  </section>
  @endif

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
