<div class="ng-co-wrapper" data-checkout-page>
  <div class="ng-co-container">
    @if(session()->has('error'))
      <div class="ng-co-alert-error" role="alert">
        <i class="fas fa-exclamation-circle"></i>
        <span>{{ session('error') }}</span>
      </div>
    @endif

    <form wire:submit.prevent="createOrder" class="ng-co-form">
      <div class="ng-co-grid">

        <!-- LEFT COLUMN: Contact, Delivery, Delivery Option, Policy Links -->
        <div class="ng-co-left">

          <!-- Contact Section -->
          <section class="ng-co-section" aria-labelledby="ngCoContactHeading">
            <h2 class="ng-co-heading" id="ngCoContactHeading">Contact</h2>
            <div class="ng-co-fields">
              <div class="ng-co-field">
                <label for="emailAddress" class="ng-co-label">Email Address <span class="ng-co-req">*</span></label>
                <input type="email" id="emailAddress" wire:model.defer="email" class="ng-co-input" placeholder="customer@example.com" required>
                @error('email') <div class="ng-co-error">{{ $message }}</div> @enderror
              </div>
            </div>
          </section>

          <!-- Delivery Section -->
          <section class="ng-co-section" aria-labelledby="ngCoDeliveryHeading">
            <h2 class="ng-co-heading" id="ngCoDeliveryHeading">Delivery</h2>
            <div class="ng-co-fields">

              <div class="ng-co-field">
                <label for="fullName" class="ng-co-label">Full Name <span class="ng-co-req">*</span></label>
                <input type="text" id="fullName" wire:model.defer="fullName" class="ng-co-input" placeholder="Full Name" required>
                @error('fullName') <div class="ng-co-error">{{ $message }}</div> @enderror
              </div>

              <div class="ng-co-field">
                <label for="phoneNumber" class="ng-co-label">Mobile Number <span class="ng-co-req">*</span></label>
                <input type="tel" id="phoneNumber" wire:model.defer="phone" class="ng-co-input" placeholder="0300 1234567" required>
                @error('phone') <div class="ng-co-error">{{ $message }}</div> @enderror
              </div>

              <div class="ng-co-row-2">
                <div class="ng-co-field">
                  <label for="city" class="ng-co-label">City <span class="ng-co-req">*</span></label>
                  <input type="text" id="city" wire:model.live.debounce.400ms="city" class="ng-co-input" placeholder="e.g. Karachi, Lahore, Islamabad" required>
                  @error('city') <div class="ng-co-error">{{ $message }}</div> @enderror
                </div>
                <div class="ng-co-field">
                  <label for="area" class="ng-co-label">Area</label>
                  <input type="text" id="area" wire:model.defer="area" class="ng-co-input" placeholder="e.g. Gulberg, Clifton">
                  @error('area') <div class="ng-co-error">{{ $message }}</div> @enderror
                </div>
              </div>

              <div class="ng-co-field">
                <label for="addressLine1" class="ng-co-label">Address <span class="ng-co-req">*</span></label>
                <textarea id="addressLine1" wire:model.defer="address" class="ng-co-textarea ng-co-textarea-addr" placeholder="House #, Street, Block / Sector" required></textarea>
                @error('address') <div class="ng-co-error">{{ $message }}</div> @enderror
              </div>

              <div class="ng-co-field">
                <label for="addressLine2" class="ng-co-label">Nearest Landmark (Optional)</label>
                <input type="text" id="addressLine2" wire:model.defer="address2" class="ng-co-input" placeholder="Near ABC Landmark">
                @error('address2') <div class="ng-co-error">{{ $message }}</div> @enderror
              </div>

              <div class="ng-co-row-2">
                <div class="ng-co-field">
                  <label for="country" class="ng-co-label">Country / Region <span class="ng-co-req">*</span></label>
                  <select id="country" wire:model.live="country" class="ng-co-input ng-co-select" required>
                    <option value="PK">Pakistan</option>
                    <option value="AE">United Arab Emirates</option>
                    <option value="SA">Saudi Arabia</option>
                  </select>
                  @error('country') <div class="ng-co-error">{{ $message }}</div> @enderror
                </div>
                <div class="ng-co-field">
                  <label for="zipCode" class="ng-co-label">Postal Code (Optional)</label>
                  <input type="text" id="zipCode" wire:model.defer="postalCode" class="ng-co-input" placeholder="75500">
                  @error('postalCode') <div class="ng-co-error">{{ $message }}</div> @enderror
                </div>
              </div>

              <div class="ng-co-field">
                <label for="orderNotes" class="ng-co-label">Special Instructions (Optional)</label>
                <textarea id="orderNotes" wire:model.defer="orderNotes" class="ng-co-textarea ng-co-textarea-notes" placeholder="Add any special instructions for delivery..." maxlength="200"></textarea>
              </div>

              <label class="ng-co-checkbox-label">
                <input type="checkbox" id="useBilling" wire:model="useBilling" class="ng-co-checkbox">
                <span>Use as billing address</span>
              </label>

            </div>
          </section>

          <!-- Delivery Option -->
          <section class="ng-co-section" aria-labelledby="ngCoShipOptHeading">
            <h3 class="ng-co-subheading" id="ngCoShipOptHeading">Delivery Option</h3>
            <div class="ng-co-ship-grid">
              @if($this->isKarachi())
                <label class="ng-co-radio-card {{ $deliveryMethod === 'express' ? 'is-selected' : '' }}">
                  <input type="radio" name="deliveryMethod" wire:model.live="deliveryMethod" value="express" class="ng-co-radio">
                  <div class="ng-co-radio-body">
                    <span class="ng-co-radio-title">Express Fast Shipping</span>
                    <span class="ng-co-radio-sub">1–2 business days delivery</span>
                  </div>
                  <span class="ng-co-radio-price">Rs. 250</span>
                </label>

                <label class="ng-co-radio-card {{ $deliveryMethod === 'pickup' ? 'is-selected' : '' }}">
                  <input type="radio" name="deliveryMethod" wire:model.live="deliveryMethod" value="pickup" class="ng-co-radio">
                  <div class="ng-co-radio-body">
                    <span class="ng-co-radio-title">Store Pickup</span>
                    <span class="ng-co-radio-sub">Pick up directly from store</span>
                  </div>
                  <span class="ng-co-radio-price">Rs. 0</span>
                </label>
              @else
                <label class="ng-co-radio-card is-selected">
                  <input type="radio" name="deliveryMethod" wire:model.live="deliveryMethod" value="express" checked class="ng-co-radio">
                  <div class="ng-co-radio-body">
                    <span class="ng-co-radio-title">Out of City Shipping</span>
                    <span class="ng-co-radio-sub">Up to 1 kg — adjusted based on item size &amp; weight</span>
                  </div>
                  <span class="ng-co-radio-price">Rs. 300</span>
                </label>
              @endif
            </div>
          </section>

          <!-- Policy & Support Links -->
          <div class="ng-co-policy-links">
            <a href="{{ route('bawany.privacy') }}">Privacy Policy</a>
            <a href="{{ route('bawany.terms') }}">Terms &amp; Conditions</a>
            <a href="{{ route('bawany.contact') }}">Support</a>
          </div>
        </div>

        <!-- RIGHT COLUMN: Order Summary, Payment Method, Discount, Totals, Complete Order -->
        <div class="ng-co-right">

          <!-- Order Summary -->
          <section class="ng-co-section" aria-labelledby="ngCoSummaryHeading">
            <div class="ng-co-summary-header">
              <h2 class="ng-co-heading" id="ngCoSummaryHeading">Order Summary</h2>
              <a href="{{ route('shopping-cart') }}" class="ng-co-edit-cart">Edit Cart</a>
            </div>

            <div class="ng-co-items">
              @foreach($cartItems as $item)
                @php
                  $imgSrc = !empty($item['image_path'])
                    ? asset(ltrim(str_replace('\\', '/', $item['image_path']), '/'))
                    : asset('bawanytraders/images/logo.png');
                @endphp
                <div class="ng-co-item">
                  <div class="ng-co-item-thumb">
                    <img src="{{ $imgSrc }}" alt="{{ $item['name'] }}">
                  </div>
                  <div class="ng-co-item-info">
                    <div class="ng-co-item-name">{{ $item['name'] }}</div>
                    <div class="ng-co-item-price">Rs. {{ number_format($item['price'] * $item['quantity']) }}</div>
                    <div class="ng-co-item-qty">Qty: {{ $item['quantity'] }}</div>
                  </div>
                </div>
              @endforeach
            </div>
          </section>

          <!-- Choose Payment Method -->
          <section class="ng-co-section" aria-labelledby="ngCoPaymentHeading">
            <h2 class="ng-co-heading" id="ngCoPaymentHeading">Choose Payment Method</h2>

            @if(count($paymentMethods) > 0)
              <div class="ng-co-payment-list">
                @foreach($paymentMethods as $pm)
                  @php
                    $isCurSelected = ($paymentMethod === $pm->key) ||
                      ($paymentMethod === 'cod' && $pm->key === 'cash') ||
                      ($paymentMethod === 'cash' && $pm->key === 'cod') ||
                      ($paymentMethod === 'card' && $pm->key === 'stripe') ||
                      ($paymentMethod === 'stripe' && $pm->key === 'card') ||
                      ($paymentMethod === 'bank' && $pm->key === 'banktransfer') ||
                      ($paymentMethod === 'banktransfer' && $pm->key === 'bank');
                  @endphp
                  <label class="ng-co-pay-card {{ $isCurSelected ? 'is-selected' : '' }}">
                    <div class="ng-co-pay-top">
                      <input type="radio" name="paymentMethod" wire:model.live="paymentMethod" value="{{ $pm->key }}" class="ng-co-radio" {{ $isCurSelected ? 'checked' : '' }}>
                      <div class="ng-co-pay-icon">
                        @if(isset($pm->logo_url) && $pm->logo_url)
                          <img src="{{ $pm->logo_url }}" alt="{{ $pm->name }}">
                        @else
                          <i class="{{ $pm->icon ?: 'fas fa-credit-card' }}"></i>
                        @endif
                      </div>
                      <div class="ng-co-pay-text">
                        <span class="ng-co-pay-name">{{ $pm->name }}</span>
                        @if(!empty($pm->description))
                          <span class="ng-co-pay-desc">{{ $pm->description }}</span>
                        @endif
                      </div>
                    </div>

                    @if(!empty(trim($pm->instructions)))
                      <div class="ng-co-pay-instructions" style="display: {{ $isCurSelected ? 'block' : 'none' }};">
                        <div class="ng-co-pay-inst-title"><i class="fas fa-info-circle"></i> Payment Instructions</div>
                        <div class="ng-co-pay-inst-body">{!! nl2br(e(trim($pm->instructions))) !!}</div>
                      </div>
                    @endif
                  </label>
                @endforeach
              </div>
            @else
              <div class="ng-co-alert-warn">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>No Payment Methods Available</strong>
              </div>
            @endif
            @error('paymentMethod') <div class="ng-co-error">{{ $message }}</div> @enderror
          </section>

          <!-- Discount Code -->
          <section class="ng-co-section ng-co-coupon-sec">
            <div class="ng-co-coupon-row">
              <input type="text" wire:model.defer="couponCode" class="ng-co-input ng-co-coupon-input" placeholder="Discount code" aria-label="Discount code">
              <button type="button" wire:click="applyCoupon" class="ng-co-apply-btn" wire:loading.attr="disabled" wire:target="applyCoupon">
                <span wire:loading.remove wire:target="applyCoupon">Apply</span>
                <span wire:loading wire:target="applyCoupon">...</span>
              </button>
            </div>
            @if($couponError)
              <div class="ng-co-error">{{ $couponError }}</div>
            @endif
            @if($couponSuccess)
              <div class="ng-co-coupon-success">
                <span><i class="fas fa-check"></i> {{ $couponSuccess }}</span>
                <button type="button" wire:click="removeCoupon" class="ng-co-coupon-remove">Remove</button>
              </div>
            @endif
          </section>

          <!-- Order Totals -->
          <section class="ng-co-totals">
            <div class="ng-co-total-row">
              <span>Subtotal ({{ collect($cartItems)->sum('quantity') }} {{ Str::plural('item', collect($cartItems)->sum('quantity')) }}):</span>
              <span>Rs. {{ number_format($total) }}</span>
            </div>
            <div class="ng-co-total-row">
              <span>Shipping:</span>
              <span>Rs. {{ number_format($shippingCost) }}</span>
            </div>
            @if($discount > 0)
              <div class="ng-co-total-row ng-co-total-discount">
                <span>Discount {{ $appliedCoupon ? '(' . $appliedCoupon->code . ')' : '' }}:</span>
                <span>- Rs. {{ number_format($discount) }}</span>
              </div>
            @endif
            <div class="ng-co-total-sep" aria-hidden="true"></div>
            <div class="ng-co-total-final">
              <span>Total:</span>
              <span>Rs. {{ number_format(max(0, $total - $discount + $shippingCost)) }}</span>
            </div>
          </section>

          <!-- Complete Order Button -->
          <button type="submit" class="ng-co-submit-btn" wire:loading.attr="disabled" wire:target="createOrder">
            <span wire:loading.remove wire:target="createOrder">COMPLETE ORDER</span>
            <span wire:loading wire:target="createOrder">PROCESSING ORDER...</span>
          </button>

          <!-- Privacy Notice -->
          <p class="ng-co-privacy-note">
            Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our
            <a href="{{ route('bawany.privacy') }}">privacy policy</a>.
          </p>
        </div>

      </div>
    </form>
  </div>
</div>
