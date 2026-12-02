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
                <div class="ng-co-float-wrap">
                  <input type="email" id="emailAddress" wire:model.defer="email" class="ng-co-float-input" placeholder=" " autocomplete="email" required>
                  <label for="emailAddress" class="ng-co-float-label">Email Address <span class="ng-co-req">*</span></label>
                </div>
                @error('email') <div class="ng-co-error">{{ $message }}</div> @enderror
              </div>
            </div>
          </section>

          <!-- Delivery Section -->
          <section class="ng-co-section" aria-labelledby="ngCoDeliveryHeading">
            <h2 class="ng-co-heading" id="ngCoDeliveryHeading">Delivery</h2>
            <div class="ng-co-fields">

              <div class="ng-co-field">
                <div class="ng-co-float-wrap">
                  <input type="text" id="fullName" wire:model.defer="fullName" class="ng-co-float-input" placeholder=" " autocomplete="name" required>
                  <label for="fullName" class="ng-co-float-label">Full Name <span class="ng-co-req">*</span></label>
                </div>
                @error('fullName') <div class="ng-co-error">{{ $message }}</div> @enderror
              </div>

              <div class="ng-co-field">
                <div class="ng-co-float-wrap">
                  <input type="tel" id="phoneNumber" wire:model.defer="phone" class="ng-co-float-input" placeholder=" " autocomplete="tel" required>
                  <label for="phoneNumber" class="ng-co-float-label">Mobile Number <span class="ng-co-req">*</span></label>
                </div>
                @error('phone') <div class="ng-co-error">{{ $message }}</div> @enderror
              </div>

              <div class="ng-co-row-2">
                <div class="ng-co-field">
                  <div class="ng-co-float-wrap">
                    <input type="text" id="city" wire:model.live.debounce.400ms="city" class="ng-co-float-input" placeholder=" " autocomplete="address-level2" required>
                    <label for="city" class="ng-co-float-label">City <span class="ng-co-req">*</span></label>
                  </div>
                  @error('city') <div class="ng-co-error">{{ $message }}</div> @enderror
                </div>
                <div class="ng-co-field">
                  <div class="ng-co-float-wrap">
                    <input type="text" id="area" wire:model.defer="area" class="ng-co-float-input" placeholder=" ">
                    <label for="area" class="ng-co-float-label">Area</label>
                  </div>
                  @error('area') <div class="ng-co-error">{{ $message }}</div> @enderror
                </div>
              </div>

              <div class="ng-co-field">
                <div class="ng-co-float-wrap ng-co-float-wrap-ta">
                  <textarea id="addressLine1" wire:model.defer="address" class="ng-co-float-input ng-co-float-ta ng-co-textarea-addr" placeholder=" " autocomplete="street-address" required></textarea>
                  <label for="addressLine1" class="ng-co-float-label ng-co-float-label-ta">Address <span class="ng-co-req">*</span></label>
                </div>
                @error('address') <div class="ng-co-error">{{ $message }}</div> @enderror
              </div>

              <div class="ng-co-field">
                <div class="ng-co-float-wrap">
                  <input type="text" id="addressLine2" wire:model.defer="address2" class="ng-co-float-input" placeholder=" ">
                  <label for="addressLine2" class="ng-co-float-label">Nearest Landmark</label>
                </div>
                @error('address2') <div class="ng-co-error">{{ $message }}</div> @enderror
              </div>

              <div class="ng-co-row-2">
                <div class="ng-co-field">
                  <div class="ng-co-float-wrap">
                    <select id="country" wire:model.live="country" class="ng-co-float-input ng-co-select is-has-value" required>
                      <option value="PK">Pakistan</option>
                      <option value="AE">United Arab Emirates</option>
                      <option value="SA">Saudi Arabia</option>
                    </select>
                    <label for="country" class="ng-co-float-label is-floated">Country / Region <span class="ng-co-req">*</span></label>
                  </div>
                  @error('country') <div class="ng-co-error">{{ $message }}</div> @enderror
                </div>
                <div class="ng-co-field">
                  <div class="ng-co-float-wrap">
                    <input type="text" id="zipCode" wire:model.defer="postalCode" class="ng-co-float-input" placeholder=" " autocomplete="postal-code">
                    <label for="zipCode" class="ng-co-float-label">Postal Code (Optional)</label>
                  </div>
                  @error('postalCode') <div class="ng-co-error">{{ $message }}</div> @enderror
                </div>
              </div>

              <div class="ng-co-field">
                <div class="ng-co-float-wrap ng-co-float-wrap-ta">
                  <textarea id="orderNotes" wire:model.defer="orderNotes" class="ng-co-float-input ng-co-float-ta ng-co-textarea-notes" placeholder=" " maxlength="200"></textarea>
                  <label for="orderNotes" class="ng-co-float-label ng-co-float-label-ta">Special Instructions</label>
                </div>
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
            <a href="{{ route('shopping-cart') }}">View Cart</a>
          </div>
        </div>

        <!-- RIGHT COLUMN: Order Summary, Payment Method, Discount, Totals, Complete Order -->
        <div class="ng-co-right">

          <!-- Order Summary -->
          <section class="ng-co-section" aria-labelledby="ngCoSummaryHeading">
            <h2 class="ng-co-heading" id="ngCoSummaryHeading">Order Summary</h2>

            <div class="ng-co-items">
              @foreach($cartItems as $item)
                @php
                  $imgSrc = !empty($item['image_path'])
                    ? asset(ltrim(str_replace('\\', '/', $item['image_path']), '/'))
                    : asset('bawanytraders/images/logo.png');
                  $courseId = $item['course_id'] ?? null;
                @endphp
                <div class="ng-co-item" data-course-id="{{ $courseId }}">
                  <div class="ng-co-item-thumb">
                    <img src="{{ $imgSrc }}" alt="{{ $item['name'] }}">
                  </div>
                  <div class="ng-co-item-info">
                    <div class="ng-co-item-name" title="{{ $item['name'] }}">{{ $item['name'] }}</div>
                    <div class="ng-co-item-price-row">
                      <span class="ng-co-item-price">Rs. {{ number_format($item['price'] * $item['quantity']) }}</span>
                      @if(!empty($item['regular_price']) && (float)$item['regular_price'] > (float)$item['price'])
                        @php $discPct = (int) round((( (float)$item['regular_price'] - (float)$item['price'] ) / (float)$item['regular_price']) * 100); @endphp
                        <span class="ng-co-item-old-price">Rs. {{ number_format((float)$item['regular_price'] * $item['quantity']) }}</span>
                        @if($discPct > 0)
                          <span class="ng-co-item-disc">{{ $discPct }}% Off</span>
                        @endif
                      @endif
                    </div>
                    @if($courseId)
                      <div class="ng-co-item-controls">
                        <div class="ng-co-qty-pill" role="group" aria-label="Quantity for {{ $item['name'] }}">
                          <button type="button"
                                  class="ng-co-qty-btn"
                                  data-co-qty-minus="{{ $courseId }}"
                                  data-co-cur-qty="{{ (int) $item['quantity'] }}"
                                  aria-label="Decrease quantity of {{ $item['name'] }}"
                                  {{ (int) $item['quantity'] <= 1 ? 'disabled' : '' }}>
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                          </button>
                          <span class="ng-co-qty-val" aria-live="polite">{{ (int) $item['quantity'] }}</span>
                          <button type="button"
                                  class="ng-co-qty-btn"
                                  data-co-qty-plus="{{ $courseId }}"
                                  aria-label="Increase quantity of {{ $item['name'] }}">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                          </button>
                        </div>
                        <button type="button"
                                class="ng-co-remove-btn"
                                data-co-remove="{{ $courseId }}"
                                title="Remove {{ $item['name'] }}"
                                aria-label="Remove {{ $item['name'] }} from cart">
                          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            <line x1="10" y1="11" x2="10" y2="17"></line>
                            <line x1="14" y1="11" x2="14" y2="17"></line>
                          </svg>
                        </button>
                      </div>
                    @endif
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
              <div class="ng-co-float-wrap ng-co-coupon-float">
                <input type="text" id="couponCodeInput" wire:model.defer="couponCode" class="ng-co-float-input ng-co-coupon-input" placeholder=" ">
                <label for="couponCodeInput" class="ng-co-float-label">Discount code</label>
              </div>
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
