<div class="checkout-body-wrapper" data-checkout-page>
    <section class="checkout-main-section" style="padding: 10px 0 60px 0;">
        <div class="container">
            
            @if(session()->has('error'))
                <div style="background-color: #FDEDEC; border: 1px solid #F5B7B1; color: #78281F; padding: 14px 20px; border-radius: 8px; margin-bottom: 25px; font-weight: 500; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-exclamation-circle" style="font-size: 1.2rem;"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Progress Steps Bar -->
            <div class="checkout-steps-bar" style="margin-bottom: 35px;">
                <div class="step-item active" id="stepIndicator1">
                    <div class="step-number"><i class="fas fa-check"></i><span>1</span></div>
                    <div class="step-label">Shipping<br>Address</div>
                </div>
                <div class="step-divider active" id="stepDivider1"></div>
                <div class="step-item active" id="stepIndicator2">
                    <div class="step-number"><i class="fas fa-check"></i><span>2</span></div>
                    <div class="step-label">Payment<br>Method</div>
                </div>
                <div class="step-divider active" id="stepDivider2"></div>
                <div class="step-item active" id="stepIndicator3">
                    <div class="step-number"><span>3</span></div>
                    <div class="step-label">Review<br>Order</div>
                </div>
                <div class="step-divider" id="stepDivider3"></div>
                <div class="step-item" id="stepIndicator4">
                    <div class="step-number"><span>4</span></div>
                    <div class="step-label">Order<br>Complete</div>
                </div>
            </div>

            <form wire:submit.prevent="createOrder">
                <div class="checkout-grid-container">
                    
                    <!-- Left Column: Checkout Forms -->
                    <div class="checkout-forms-column">
                        
                        <!-- 1. Customer & Shipping Address -->
                        <div class="checkout-card-section" id="checkoutSectionShipping">
                            <h2 class="section-heading"><span class="section-number">1</span> Customer & Shipping Address</h2>
                            
                            <div class="shipping-section-content" style="margin-top: 20px;">
                                <style>
                                    .shipping-section-content {
                                        display: block !important;
                                        width: 100% !important;
                                        max-width: none !important;
                                    }

                                    .shipping-address-grid {
                                        display: grid;
                                        width: 100%;
                                        max-width: none;
                                        grid-template-columns: repeat(2, minmax(0, 1fr));
                                        grid-template-areas:
                                            "fullname email"
                                            "phone city"
                                            "address1 area"
                                            "address2 zip"
                                            "country country"
                                            "checkbox checkbox";
                                        gap: 20px 22px;
                                    }

                                    .field-fullname { grid-area: fullname; }
                                    .field-email    { grid-area: email; }
                                    .field-phone    { grid-area: phone; }
                                    .field-city     { grid-area: city; }
                                    .field-address1 { grid-area: address1; }
                                    .field-area     { grid-area: area; }
                                    .field-address2 { grid-area: address2; }
                                    .field-zip      { grid-area: zip; }
                                    .field-country  { grid-area: country; }
                                    .field-checkbox { grid-area: checkbox; }

                                    .shipping-address-grid .form-group {
                                        display: flex;
                                        flex-direction: column;
                                        margin-bottom: 0 !important;
                                    }

                                    .shipping-address-grid label {
                                        display: block;
                                        font-size: 0.85rem;
                                        font-weight: 600;
                                        color: var(--dark-navy, #0F172A);
                                        margin-bottom: 6px;
                                        line-height: 1.3;
                                    }

                                    .shipping-address-grid .shipping-input {
                                        width: 100%;
                                        height: 46px;
                                        padding: 0 14px;
                                        background-color: #F8FAFC;
                                        border: 1px solid var(--border-color, #E2E8F0);
                                        border-radius: 8px;
                                        font-size: 0.9rem;
                                        color: var(--dark-navy, #0F172A);
                                        font-family: inherit;
                                        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
                                        box-sizing: border-box;
                                    }

                                    .shipping-address-grid select.shipping-input {
                                        appearance: none;
                                        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
                                        background-repeat: no-repeat;
                                        background-position: right 14px center;
                                        padding-right: 36px;
                                    }

                                    .shipping-address-grid .shipping-input:focus {
                                        outline: none;
                                        border-color: var(--primary-teal, #00969A);
                                        background-color: #FFFFFF;
                                        box-shadow: 0 0 0 3px rgba(0, 150, 154, 0.12);
                                    }

                                    .shipping-address-grid .shipping-input::placeholder {
                                        color: #94A3B8;
                                    }

                                    .shipping-address-grid .form-error-msg {
                                        color: #E74C3C;
                                        font-size: 0.8rem;
                                        margin-top: 5px;
                                        font-weight: 500;
                                    }

                                    .shipping-address-grid .checkbox-group {
                                        margin-top: 4px;
                                    }

                                    .shipping-address-grid .billing-checkbox-label {
                                        display: inline-flex;
                                        align-items: center;
                                        gap: 10px;
                                        font-size: 0.88rem;
                                        color: var(--dark-navy, #0F172A);
                                        font-weight: 500;
                                        cursor: pointer;
                                        user-select: none;
                                    }

                                    .shipping-address-grid .billing-checkbox {
                                        accent-color: var(--primary-teal, #00969A);
                                        width: 17px;
                                        height: 17px;
                                        cursor: pointer;
                                    }

                                    @media (max-width: 768px) {
                                        .shipping-address-grid {
                                            grid-template-columns: 1fr;
                                            grid-template-areas: none;
                                            gap: 16px;
                                        }

                                        .field-fullname, .field-email, .field-phone, .field-city,
                                        .field-address1, .field-area, .field-address2, .field-zip,
                                        .field-country, .field-checkbox {
                                            grid-area: auto;
                                        }
                                    }
                                </style>

                                <div class="shipping-address-grid">
                                    <!-- 1. Full Name -->
                                    <div class="form-group field-fullname">
                                        <label for="fullName">Full Name *</label>
                                        <input type="text" id="fullName" wire:model.defer="fullName" class="form-control shipping-input" placeholder="Kashif Ali" required>
                                        @error('fullName') <div class="form-error-msg">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- 2. Email Address -->
                                    <div class="form-group field-email">
                                        <label for="emailAddress">Email Address *</label>
                                        <input type="email" id="emailAddress" wire:model.defer="email" class="form-control shipping-input" placeholder="customer@example.com" required>
                                        @error('email') <div class="form-error-msg">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- 3. Phone Number -->
                                    <div class="form-group field-phone">
                                        <label for="phoneNumber">Phone Number *</label>
                                        <input type="tel" id="phoneNumber" wire:model.defer="phone" class="form-control shipping-input" placeholder="0300 1234567" required>
                                        @error('phone') <div class="form-error-msg">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- 4. Address Line 1 -->
                                    <div class="form-group field-address1">
                                        <label for="addressLine1">Address Line 1 *</label>
                                        <input type="text" id="addressLine1" wire:model.defer="address" class="form-control shipping-input" placeholder="House #123, Street 5, Block A" required>
                                        @error('address') <div class="form-error-msg">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- 5. Address Line 2 -->
                                    <div class="form-group field-address2">
                                        <label for="addressLine2">Address Line 2 (Optional)</label>
                                        <input type="text" id="addressLine2" wire:model.defer="address2" class="form-control shipping-input" placeholder="Near ABC Landmark">
                                        @error('address2') <div class="form-error-msg">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- 6. City -->
                                    <div class="form-group field-city">
                                        <label for="city">City *</label>
                                        <input type="text" id="city" wire:model.live.debounce.400ms="city" class="form-control shipping-input" placeholder="Karachi" required>
                                        @error('city') <div class="form-error-msg">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- 7. Area -->
                                    <div class="form-group field-area">
                                        <label for="area">Area</label>
                                        <input type="text" id="area" wire:model.defer="area" class="form-control shipping-input" placeholder="Gulberg III">
                                        @error('area') <div class="form-error-msg">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- 8. Postal Code -->
                                    <div class="form-group field-zip">
                                        <label for="zipCode">Postal Code (Optional)</label>
                                        <input type="text" id="zipCode" wire:model.defer="postalCode" class="form-control shipping-input" placeholder="54000">
                                        @error('postalCode') <div class="form-error-msg">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- 9. Country / Region -->
                                    <div class="form-group field-country">
                                        <label for="country">Country / Region *</label>
                                        <select id="country" wire:model.live="country" class="form-control shipping-input" required>
                                            <option value="PK">Pakistan</option>
                                            <option value="AE">United Arab Emirates</option>
                                            <option value="SA">Saudi Arabia</option>
                                        </select>
                                        @error('country') <div class="form-error-msg">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- 10. Checkbox -->
                                    <div class="checkbox-group field-checkbox">
                                        <label class="billing-checkbox-label">
                                            <input type="checkbox" id="useBilling" wire:model="useBilling" class="billing-checkbox">
                                            <span>Use as billing address</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Delivery Option -->
                        <div class="checkout-card-section" style="margin-top: 25px;">
                            <h2 class="section-heading"><span class="section-number">2</span> Delivery Option</h2>
                            <div class="delivery-options-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-top: 20px;">
                                
                                @if($this->isKarachi())
                                    <label class="delivery-option-card {{ $deliveryMethod === 'express' ? 'active' : '' }}" style="border: 2px solid {{ $deliveryMethod === 'express' ? 'var(--primary-teal)' : 'var(--border-color)' }}; padding: 16px; border-radius: 10px; cursor: pointer; display: flex; flex-direction: column; justify-content: space-between; background: {{ $deliveryMethod === 'express' ? '#f0fbfb' : '#fff' }}; transition: all 0.2s;">
                                        <input type="radio" name="deliveryMethod" wire:model.live="deliveryMethod" value="express" style="display: none;">
                                        <div style="font-weight: 700; font-size: 0.95rem; color: var(--dark-navy); margin-bottom: 4px;">Express Fast Shipping</div>
                                        <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 8px;">1–2 business days delivery</div>
                                        <div style="font-weight: 700; color: var(--dark-navy); font-size: 0.88rem;">Rs. 250</div>
                                    </label>

                                    <label class="delivery-option-card {{ $deliveryMethod === 'pickup' ? 'active' : '' }}" style="border: 2px solid {{ $deliveryMethod === 'pickup' ? 'var(--primary-teal)' : 'var(--border-color)' }}; padding: 16px; border-radius: 10px; cursor: pointer; display: flex; flex-direction: column; justify-content: space-between; background: {{ $deliveryMethod === 'pickup' ? '#f0fbfb' : '#fff' }}; transition: all 0.2s;">
                                        <input type="radio" name="deliveryMethod" wire:model.live="deliveryMethod" value="pickup" style="display: none;">
                                        <div style="font-weight: 700; font-size: 0.95rem; color: var(--dark-navy); margin-bottom: 4px;">Store Pickup</div>
                                        <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 8px;">Pick up directly from store</div>
                                        <div style="font-weight: 700; color: var(--dark-navy); font-size: 0.88rem;">Rs. 0</div>
                                    </label>
                                @else
                                    <label class="delivery-option-card active" style="border: 2px solid var(--primary-teal); padding: 16px; border-radius: 10px; cursor: pointer; display: flex; flex-direction: column; justify-content: space-between; background: #f0fbfb; transition: all 0.2s;">
                                        <input type="radio" name="deliveryMethod" wire:model.live="deliveryMethod" value="express" checked style="display: none;">
                                        <div>
                                            <div style="font-weight: 700; font-size: 0.95rem; color: var(--dark-navy); margin-bottom: 4px;">Out of City Shipping</div>
                                            <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 4px;">Up to 1 kg</div>
                                            <div style="font-weight: 700; color: var(--dark-navy); font-size: 0.88rem; margin-bottom: 10px;">Rs. 300</div>
                                            <div style="font-size: 0.78rem; color: #0d9488; font-weight: 600; background: rgba(13, 148, 136, 0.08); padding: 8px 10px; border-radius: 6px; border: 1px solid rgba(13, 148, 136, 0.2);">
                                                <i class="fas fa-info-circle" style="margin-right: 4px;"></i>
                                                Delivery charges will be adjusted based on item size, weight, and dimensions.
                                            </div>
                                        </div>
                                    </label>
                                @endif

                            </div>
                        </div>

                        <!-- 3. Payment Method -->
                        <div class="checkout-card-section" id="checkoutSectionPayment" style="margin-top: 25px;">
                            <h2 class="section-heading"><span class="section-number">3</span> Payment Method</h2>
                            
                            @if(count($paymentMethods) > 0)
                                <div class="payment-methods-list" style="margin-top: 20px; display: flex; flex-direction: column; gap: 12px;">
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

                                        <label class="payment-option-card {{ $isCurSelected ? 'active' : '' }}" style="border: 2px solid {{ $isCurSelected ? 'var(--primary-teal)' : 'var(--border-color)' }}; border-radius: 12px; padding: 16px; display: flex; flex-direction: column; gap: 0; background: {{ $isCurSelected ? '#f0fbfb' : '#fff' }}; cursor: pointer; transition: all 0.2s;">
                                            <div style="display: flex; align-items: center; gap: 15px; width: 100%;">
                                                <input type="radio" name="paymentMethod" wire:model.live="paymentMethod" value="{{ $pm->key }}" style="accent-color: var(--primary-teal); width: 18px; height: 18px; flex-shrink: 0;" {{ $isCurSelected ? 'checked' : '' }}>
                                                <div class="payment-card-body" style="display: flex; justify-content: space-between; align-items: center; flex: 1; min-width: 0;">
                                                    <div class="method-text">
                                                        <span class="method-title" style="font-weight: 700; font-size: 0.95rem; color: var(--dark-navy); display: block;">{{ $pm->name }}</span>
                                                        @if(!empty($pm->description))
                                                            <span class="method-desc" style="font-size: 0.8rem; color: var(--text-muted); margin-top: 2px; display: block;">{{ $pm->description }}</span>
                                                        @endif
                                                    </div>
                                                    <div class="method-icon" style="flex-shrink: 0; margin-left: 10px;">
                                                        @if(isset($pm->logo_url) && $pm->logo_url)
                                                            <img src="{{ $pm->logo_url }}" alt="{{ $pm->name }}" style="height: 28px; object-fit: contain;">
                                                        @else
                                                            <i class="{{ $pm->icon ?: 'fas fa-credit-card' }}" style="color: var(--primary-teal); font-size: 1.4rem;"></i>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            @if(!empty(trim($pm->instructions)))
                                                <div class="payment-instructions-box" style="display: {{ $isCurSelected ? 'block' : 'none' }}; margin-top: 14px; padding: 12px 14px; background: #e6f7f7; border-left: 4px solid var(--primary-teal, #00969A); border-radius: 8px; width: 100%; box-sizing: border-box;">
                                                    <div style="font-weight: 700; font-size: 0.82rem; color: var(--primary-teal, #00969A); margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                                                        <i class="fas fa-info-circle"></i>
                                                        <span>Payment Instructions</span>
                                                    </div>
                                                    <div style="font-size: 0.85rem; color: var(--dark-navy, #0F172A); line-height: 1.55; font-weight: 500; word-break: break-word;">
                                                        {!! nl2br(e(trim($pm->instructions))) !!}
                                                    </div>
                                                </div>
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                            @else
                                <div style="padding: 20px; background: #FFF3CD; border: 1px solid #FFEEBA; border-radius: 10px; color: #856404; font-size: 0.9rem; margin-top: 15px;">
                                    <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i>
                                    <strong>No Payment Methods Available</strong>
                                </div>
                            @endif

                            @error('paymentMethod') <div style="color: #e74c3c; font-size: 0.8rem; margin-top: 8px;">{{ $message }}</div> @enderror

                            <!-- Encryption Security Note -->
                            <div class="payment-security-note" style="margin-top: 20px; display: flex; align-items: center; gap: 8px; color: var(--text-muted); font-size: 0.82rem; font-weight: 500;">
                                <i class="fas fa-lock" style="color: var(--primary-teal);"></i>
                                <span>Your payment information is end-to-end encrypted and completely secure.</span>
                            </div>
                        </div>

                        <!-- 4. Order Notes -->
                        <div class="checkout-card-section" style="margin-top: 25px;">
                            <h2 class="section-heading"><span class="section-number">4</span> Order Notes <span style="font-weight: normal; font-size: 0.85rem; color: var(--text-muted);">(Optional)</span></h2>
                            <div style="margin-top: 15px;">
                                <textarea id="orderNotes" wire:model.defer="orderNotes" placeholder="Add any special instructions for delivery or order fulfillment..." maxlength="200" style="width: 100%; height: 90px; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; outline: none; font-family: inherit; font-size: 0.9rem; resize: none;"></textarea>
                                <span style="display: block; text-align: right; font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Max 200 characters</span>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column: Order Summary & Coupon -->
                    <div class="checkout-summary-column">
                        <div class="summary-card" style="position: sticky; top: 100px; padding: 25px; background: var(--white); border-radius: 12px; border: 1px solid var(--border-color);">
                            <h2 class="summary-title" style="font-size: 1.25rem; font-weight: 700; color: var(--dark-navy); margin-bottom: 20px;">Order Summary</h2>
                            
                            <!-- Items List -->
                            <div class="checkout-summary-products-list" style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px;">
                                @foreach($cartItems as $item)
                                    <div class="checkout-mini-prod-row" style="display: flex; align-items: center; gap: 12px; justify-content: space-between;">
                                        <div style="display: flex; align-items: center; gap: 12px; flex: 1;">
                                            <div class="mini-prod-img" style="width: 46px; height: 46px; border: 1px solid var(--border-color); border-radius: 8px; display: flex; align-items: center; justify-content: center; padding: 4px; background: #fff; flex-shrink: 0;">
                                                @if(!empty($item['image_path']))
                                                    <img src="{{ asset(str_starts_with($item['image_path'], 'bawanytraders/') ? str_replace('bawanytraders/', 'bawanytraders/', $item['image_path']) : $item['image_path']) }}" alt="{{ $item['name'] }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                @else
                                                    <img src="{{ asset('bawanytraders/images/logo.png') }}" alt="{{ $item['name'] }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                @endif
                                            </div>
                                            <div class="mini-prod-info" style="flex: 1;">
                                                <h4 style="font-size: 0.85rem; font-weight: 600; color: var(--dark-navy); margin: 0; line-height: 1.3;">{{ $item['name'] }}</h4>
                                                <span style="font-size: 0.78rem; color: var(--text-muted);">Qty: {{ $item['quantity'] }}</span>
                                            </div>
                                        </div>
                                        <span style="font-size: 0.88rem; font-weight: 700; color: var(--text-dark); white-space: nowrap;">Rs. {{ number_format($item['price'] * $item['quantity']) }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div style="margin: 15px 0; height: 1px; background-color: var(--border-color);"></div>

                            <!-- Financial Rows -->
                            <div class="summary-row" style="margin-bottom: 10px; font-size: 0.9rem; display: flex; justify-content: space-between;">
                                <span class="summary-label">Subtotal ({{ collect($cartItems)->sum('quantity') }} items)</span>
                                <span class="summary-val">Rs. {{ number_format($total) }}</span>
                            </div>

                            <div class="summary-row" style="margin-bottom: 10px; font-size: 0.9rem; display: flex; justify-content: space-between;">
                                <span class="summary-label">Shipping Charges</span>
                                <span class="summary-val" style="font-weight: 700; color: var(--text-dark);">
                                    Rs. {{ number_format($shippingCost) }}
                                </span>
                            </div>

                            @if($discount > 0)
                                <div class="summary-row" style="margin-bottom: 10px; font-size: 0.9rem; color: #2ecc71; display: flex; justify-content: space-between;">
                                    <span class="summary-label">Discount {{ $appliedCoupon ? '(' . $appliedCoupon->code . ')' : '' }}</span>
                                    <span class="summary-val">- Rs. {{ number_format($discount) }}</span>
                                </div>
                            @endif

                            <div style="margin: 15px 0; height: 1px; background-color: var(--border-color);"></div>

                            <div class="summary-row total-row" style="margin-bottom: 20px; font-size: 1.2rem; display: flex; justify-content: space-between; font-weight: 800; color: var(--dark-navy);">
                                <span class="summary-label">Total</span>
                                <span class="summary-val total-price-val" style="color: var(--primary-teal);">Rs. {{ number_format(max(0, $total - $discount + $shippingCost)) }}</span>
                            </div>

                            <!-- Coupon Code Form -->
                            <div class="coupon-apply-row" style="display: flex; gap: 10px; margin-bottom: 15px;">
                                <input type="text" wire:model.defer="couponCode" placeholder="Enter promo code" style="flex: 1; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.85rem; outline: none; text-transform: uppercase;">
                                <button type="button" wire:click="applyCoupon" class="btn btn-navy" style="padding: 10px 18px; font-size: 0.85rem; font-weight: 600; cursor: pointer; border-radius: 8px;">
                                    <span wire:loading.remove wire:target="applyCoupon">Apply</span>
                                    <span wire:loading wire:target="applyCoupon">...</span>
                                </button>
                            </div>

                            @if($couponError)
                                <div style="color: #e74c3c; font-size: 0.8rem; margin-bottom: 15px;">{{ $couponError }}</div>
                            @endif

                            @if($couponSuccess)
                                <div style="display: flex; align-items: center; justify-content: space-between; background: #eef9f9; border: 1px solid var(--primary-teal); border-radius: 8px; padding: 10px 14px; margin-bottom: 20px;">
                                    <span style="font-size: 0.82rem; color: var(--primary-teal); font-weight: 600;"><i class="fas fa-check" style="margin-right: 6px;"></i> {{ $couponSuccess }}</span>
                                    <button type="button" wire:click="removeCoupon" style="background: none; border: none; color: #e74c3c; font-size: 0.8rem; font-weight: 700; cursor: pointer;">Remove</button>
                                </div>
                            @endif

                            <!-- Submit Place Order Button -->
                            <button type="submit" class="btn btn-teal checkout-btn" style="width: 100%; padding: 14px 0; font-size: 1rem; font-weight: 700; border: none; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 10px;" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="createOrder">
                                    <i class="fas fa-lock"></i> Place Order
                                </span>
                                <span wire:loading wire:target="createOrder">
                                    <i class="fas fa-spinner fa-spin"></i> Processing Order...
                                </span>
                            </button>

                            <a href="{{ route('shopping-cart') }}" style="display: block; text-align: center; margin-top: 16px; font-size: 0.85rem; font-weight: 600; color: var(--primary-teal); text-decoration: none;">
                                <i class="fas fa-arrow-left" style="margin-right: 6px;"></i> Return to Cart
                            </a>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </section>
</div>
