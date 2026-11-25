<div class="cart-page-section" data-cart-page style="padding: 10px 0 60px 0;">
    <style>
        .cart-summary-sidebar {
            position: relative;
        }
        @media (min-width: 992px) {
            .cart-summary-sidebar {
                position: sticky;
                top: 100px;
                align-self: flex-start;
            }
        }
        .summary-card-redesigned {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.06), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        }
        .summary-title-new {
            font-size: 1.2rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1.5px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .pay-badge-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 5px 10px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.72rem;
            font-weight: 700;
            color: #334155;
            height: 32px;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }
        .pay-badge-item:hover {
            border-color: #0d9488;
            box-shadow: 0 2px 8px rgba(13, 148, 136, 0.15);
        }
        .cart-item-subtotal-val {
            font-weight: 800;
            font-size: 1.05rem;
            color: #0d9488;
        }

        /* MOBILE RESPONSIVE OVERRIDES FOR SHOPPING CART PAGE */
        @media (max-width: 767.98px) {
            .cart-page-section {
                padding: 5px 0 35px 0 !important;
            }
            .cart-layout-grid {
                display: flex !important;
                flex-direction: column !important;
                align-items: stretch !important;
                width: 100% !important;
                gap: 20px !important;
            }
            .cart-items-column {
                width: 100% !important;
                max-width: 100% !important;
            }
            .cart-summary-sidebar {
                width: 100% !important;
                max-width: 100% !important;
                position: relative !important;
                top: 0 !important;
            }
            .cart-header-wrapper {
                margin-bottom: 14px !important;
                gap: 10px !important;
            }
            .cart-page-title {
                font-size: 1.25rem !important;
                font-weight: 600 !important;
                line-height: 1.25 !important;
            }
            #clearCartBtn {
                white-space: nowrap !important;
                flex-shrink: 0 !important;
                font-size: 0.82rem !important;
                padding: 4px 8px !important;
            }

            /* CART ITEM CARD MOBILE LAYOUT */
            .cart-item {
                position: relative !important;
                display: flex !important;
                flex-wrap: wrap !important;
                padding: 14px 14px 16px !important;
                margin-bottom: 14px !important;
                gap: 0 !important;
                border-radius: 14px !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            .cart-item-img-wrapper {
                order: 1 !important;
                width: 80px !important;
                height: 80px !important;
                flex-shrink: 0 !important;
                margin-right: 12px !important;
                border-radius: 10px !important;
                background: #f8fafc !important;
                border: 1px solid #f1f5f9 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            .cart-item-img-wrapper img {
                width: 100% !important;
                height: 100% !important;
                object-fit: contain !important;
            }

            .cart-item-details {
                order: 2 !important;
                flex: 1 !important;
                min-width: 0 !important;
                padding-right: 28px !important;
            }
            .cart-item-title {
                font-size: 1.05rem !important; /* ~17px-18px */
                font-weight: 700 !important;
                color: #0f172a !important;
                line-height: 1.3 !important;
                margin-bottom: 4px !important;
                display: -webkit-box !important;
                -webkit-line-clamp: 2 !important;
                -webkit-box-orient: vertical !important;
                overflow: hidden !important;
                word-break: break-word !important;
            }
            .cart-item-stock {
                font-size: 0.78rem !important;
            }
            .cart-item-meta {
                font-size: 0.75rem !important;
                display: block !important;
                margin-top: 2px !important;
            }

            .cart-item-delete {
                order: 3 !important;
                position: absolute !important;
                top: 10px !important;
                right: 10px !important;
                padding: 6px !important;
                font-size: 1.1rem !important;
                color: #94a3b8 !important;
                line-height: 1 !important;
            }

            .cart-item-pricing {
                order: 4 !important;
                width: 100% !important;
                margin-top: 12px !important;
                padding-top: 10px !important;
                border-top: 1px dashed #f1f5f9 !important;
                text-align: left !important;
                display: flex !important;
                align-items: center !important;
                gap: 8px !important;
            }
            .cart-price-label-mobile {
                display: inline-block !important;
            }
            .cart-current-price {
                font-size: 1rem !important;
                font-weight: 800 !important;
                color: #0f172a !important;
            }

            .cart-qty-control {
                order: 5 !important;
                margin-top: 12px !important;
            }
            .cart-qty-btn {
                width: 32px !important;
                height: 32px !important;
            }
            .cart-qty-val {
                width: 34px !important;
                height: 32px !important;
                font-size: 0.9rem !important;
            }

            .cart-subtotal-column {
                order: 6 !important;
                margin-top: 12px !important;
                margin-left: auto !important;
                text-align: right !important;
            }
            .cart-subtotal-label-mobile {
                display: inline-block !important;
            }
            .cart-item-subtotal-val {
                font-size: 1.1rem !important;
                font-weight: 800 !important;
                color: #0d9488 !important;
            }

            /* BOTTOM ACTION BUTTON (CONTINUE SHOPPING) */
            .cart-bottom-actions {
                margin-top: 18px !important;
                width: 100% !important;
            }
            .btn-continue-shopping {
                width: 100% !important;
                height: 46px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                font-size: 0.92rem !important;
                font-weight: 700 !important;
                border-radius: 10px !important;
                box-sizing: border-box !important;
            }

            /* ORDER SUMMARY CARD MOBILE */
            .summary-card-redesigned {
                padding: 18px 16px !important;
                border-radius: 16px !important;
                width: 100% !important;
                max-width: 100% !important;
                box-sizing: border-box !important;
            }
            .summary-title-new {
                font-size: 1.15rem !important;
                margin-bottom: 16px !important;
                padding-bottom: 10px !important;
            }
            .checkout-btn {
                height: 50px !important;
                font-size: 1.02rem !important;
                border-radius: 10px !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }
            .accepted-payment-methods {
                margin-top: 18px !important;
                padding-top: 14px !important;
            }
            .payment-methods-grid {
                gap: 6px !important;
            }
            .pay-badge-item {
                height: 32px !important;
                padding: 4px 10px !important;
                font-size: 0.72rem !important;
            }
        }
    </style>

    @if($cartitems->count() > 0)
        <div class="cart-layout-grid">
            
            <!-- Left Column: Cart Items -->
            <div class="cart-items-column">
                <div class="cart-header-wrapper" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                    <h2 class="cart-page-title" style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0;">
                        Shopping Cart (<span id="cartHeaderCount">{{ $cartitems->count() }}</span> {{ Str::plural('item', $cartitems->count()) }})
                    </h2>
                    <button type="button" class="btn btn-outline-danger" id="clearCartBtn" wire:click="clearCart" style="border: none; background: transparent; color: #ef4444; font-weight: 600; cursor: pointer; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="far fa-trash-alt"></i> Clear Cart
                    </button>
                </div>

                <div class="cart-items-list" id="cartItemsList">
                    @foreach($cartitems as $cartitem)
                        @php
                            $isObject = is_object($cartitem);
                            $itemId = $isObject ? ($cartitem->id ?? null) : ($cartitem['id'] ?? null);
                            $productObj = $isObject ? ($cartitem->product ?? $cartitem->course ?? null) : ($cartitem['product'] ?? $cartitem['course'] ?? null);
                            $productObj = is_array($productObj) ? (object) $productObj : $productObj;

                            $name = $productObj ? ($productObj->name ?? 'Product') : 'Product';
                            $img = null;

                            if ($productObj instanceof \App\Models\Product) {
                                $img = $productObj->image_url;
                            } elseif ($productObj && !empty($productObj->image_path)) {
                                $img = asset(ltrim($productObj->image_path, '/'));
                            }
                            if (!$img) {
                                $img = asset('bawanytraders/assets/baby_products.png');
                            }

                            if ($productObj instanceof \App\Models\Product) {
                                $unitPrice = $productObj->effective_price;
                                $regularPrice = $productObj->regular_price;
                                $hasSale = $productObj->has_valid_sale;
                            } else {
                                $unitPrice = (float) ($isObject ? ($cartitem->price ?? 0) : ($cartitem['price'] ?? 0));
                                $regularPrice = $unitPrice;
                                $hasSale = false;
                            }

                            $quantity = (int) ($isObject ? ($cartitem->quantity ?? 1) : ($cartitem['quantity'] ?? 1));
                            $lineSubtotal = $unitPrice * $quantity;
                            $courseId = $isObject ? ($cartitem->course_id ?? $itemId) : ($cartitem['course_id'] ?? $itemId);
                        @endphp

                        <div class="cart-item" wire:key="cart-item-{{ $itemId }}" data-id="{{ $itemId }}" data-price="{{ (int) $unitPrice }}" data-original-price="{{ (int) $regularPrice }}" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; margin-bottom: 14px; display: flex; align-items: center; gap: 16px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
                            
                            <div class="cart-item-img-wrapper" style="width: 72px; height: 72px; flex-shrink: 0; border-radius: 10px; overflow: hidden; border: 1px solid #f1f5f9; background: #f8fafc;">
                                <img src="{{ $img }}" alt="{{ $name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            
                            <div class="cart-item-details" style="flex: 1; min-width: 0;">
                                <h3 class="cart-item-title" style="font-size: 0.98rem; font-weight: 700; color: #0f172a; margin-bottom: 4px; line-height: 1.3;">{{ $name }}</h3>
                                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                    <span class="cart-item-stock" style="font-size: 0.75rem; font-weight: 700; color: #059669; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fas fa-check-circle"></i> In Stock
                                    </span>
                                    <span class="cart-item-meta" style="font-size: 0.75rem; color: #64748b;">Category: Storefront Product</span>
                                </div>
                            </div>
                            
                            <div class="cart-item-pricing" style="text-align: right; min-width: 100px;">
                                <div class="cart-price-badges">
                                    <span class="cart-price-label-mobile" style="font-size: 0.8rem; color: #64748b; font-weight: 600; display: none;">Price: </span>
                                    <span class="cart-current-price" style="font-weight: 700; font-size: 0.95rem; color: #0f172a;">Rs. {{ number_format($unitPrice) }}</span>
                                    @if($hasSale)
                                        <div style="font-size: 0.75rem; color: #94a3b8; text-decoration: line-through; display: inline-block;">Rs. {{ number_format($regularPrice) }}</div>
                                    @endif
                                </div>
                            </div>

                            <div class="cart-qty-control" style="display: flex; align-items: center; border: 1px solid #cbd5e1; border-radius: 8px; overflow: hidden; background: #f8fafc;">
                                <button type="button" class="cart-qty-btn minus" aria-label="Decrease quantity" wire:click="decrementQuantity({{ $courseId }})" wire:loading.attr="disabled" style="width: 32px; height: 32px; border: none; background: transparent; cursor: pointer; color: #475569; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-minus" style="font-size: 0.75rem;"></i>
                                </button>
                                <input type="text" class="cart-qty-val" value="{{ $quantity }}" readonly aria-label="Item quantity" style="width: 36px; height: 32px; border: none; background: transparent; text-align: center; font-weight: 700; font-size: 0.9rem; color: #0f172a;">
                                <button type="button" class="cart-qty-btn plus" aria-label="Increase quantity" wire:click="incrementQuantity({{ $courseId }})" wire:loading.attr="disabled" style="width: 32px; height: 32px; border: none; background: transparent; cursor: pointer; color: #475569; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-plus" style="font-size: 0.75rem;"></i>
                                </button>
                            </div>

                            <div class="cart-subtotal-column" style="text-align: right; min-width: 110px;">
                                <span class="cart-subtotal-label-mobile" style="font-size: 0.75rem; color: #64748b; font-weight: 600; display: none;">Total: </span>
                                <span class="cart-item-subtotal cart-item-subtotal-val">Rs. {{ number_format($lineSubtotal) }}</span>
                            </div>

                            <button type="button" class="cart-item-delete" aria-label="Delete item from cart" wire:click="removeFromCart({{ $courseId }})" title="Remove item" style="border: none; background: transparent; color: #94a3b8; cursor: pointer; padding: 6px; font-size: 1rem; transition: color 0.2s ease;">
                                <i class="far fa-trash-alt"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <!-- Bottom Action Buttons -->
                <div class="cart-bottom-actions" style="margin-top: 24px; display: flex; justify-content: space-between; align-items: center;">
                    <a href="{{ route('bawany.collection') }}" class="btn btn-navy btn-continue-shopping" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; text-decoration: none; border-radius: 8px; font-weight: 600; background: #0f172a; color: #ffffff; font-size: 0.9rem; transition: all 0.2s ease;">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>

            <!-- Right Column: Summary -->
            <div class="cart-summary-sidebar">
                <div class="summary-card-redesigned">
                    <h2 class="summary-title-new">
                        <span>Order Summary</span>
                        <i class="fas fa-receipt" style="color: #0d9488; opacity: 0.8; font-size: 1.1rem;"></i>
                    </h2>

                    @php
                        $shippingFee = (float) store_setting('shipping_flat_rate', 250);
                    @endphp
                    <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 16px;">
                        <div class="summary-row" style="display: flex; justify-content: space-between; align-items: center; font-size: 0.92rem; color: #475569;">
                            <span class="summary-label">Subtotal ({{ $cartitems->count() }} {{ Str::plural('item', $cartitems->count()) }})</span>
                            <span class="summary-val" style="font-weight: 700; color: #0f172a;">Rs. {{ number_format((float)$totalAmount) }}</span>
                        </div>
                        <div class="summary-row" style="display: flex; justify-content: space-between; align-items: center; font-size: 0.92rem; color: #475569;">
                            <span class="summary-label">Shipping Charges</span>
                            <span class="summary-val" style="font-weight: 700; color: #0f172a;">Rs. {{ number_format($shippingFee) }}</span>
                        </div>
                    </div>

                    <div style="border-top: 1.5px dashed #e2e8f0; margin-bottom: 18px;"></div>

                    <div class="summary-row total-row" style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 22px;">
                        <span class="summary-label" style="font-size: 1.05rem; font-weight: 800; color: #0f172a;">Total</span>
                        <span class="summary-val total-price-val" style="font-size: 1.4rem; font-weight: 800; color: #0f172a;">Rs. {{ number_format((float)$totalAmount + $shippingFee) }}</span>
                    </div>
                    
                    <a href="{{ route('checkout') }}" class="btn btn-teal checkout-btn" style="display: flex; align-items: center; justify-content: center; width: 100%; gap: 8px; padding: 14px 0; text-decoration: none; border-radius: 10px; font-weight: 700; font-size: 1.02rem; background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%); color: #ffffff; box-shadow: 0 4px 14px rgba(13, 148, 136, 0.35); transition: all 0.2s ease;">
                        <i class="fas fa-lock"></i> Proceed to Checkout
                    </a>

                    <!-- REFINED WE ACCEPT PAYMENT SECTION -->
                    <div class="accepted-payment-methods" style="margin-top: 22px; padding-top: 16px; border-top: 1px dashed #e2e8f0; text-align: center;">
                        <span class="payment-title" style="font-size: 0.72rem; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; display: block; margin-bottom: 10px;">We Accept</span>
                        <div class="payment-methods-grid" style="display: flex; gap: 6px; align-items: center; justify-content: center; flex-wrap: wrap;">
                            
                            <!-- Easypaisa -->
                            <div class="pay-badge-item" title="Easypaisa">
                                <img src="{{ asset('bawanytraders/assets/easypaisa-logo.png') }}" alt="Easypaisa" style="height: 18px; max-width: 58px; object-fit: contain;">
                            </div>

                            <!-- JazzCash -->
                            <div class="pay-badge-item" title="JazzCash">
                                <img src="{{ asset('bawanytraders/assets/jazzcash-logo.png') }}" alt="JazzCash" style="height: 18px; max-width: 58px; object-fit: contain;">
                            </div>

                            <!-- Meezan / Bank -->
                            <div class="pay-badge-item" title="Bank Transfer">
                                <img src="{{ asset('bawanytraders/assets/meezan-logo.png') }}" alt="Bank Transfer" style="height: 18px; max-width: 58px; object-fit: contain;">
                            </div>

                            <!-- Credit / Debit Cards -->
                            <div class="pay-badge-item" title="Credit / Debit Cards">
                                <i class="far fa-credit-card" style="color: #0d9488; font-size: 0.9rem;"></i>
                                <span>Cards</span>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    @else
        <!-- Empty State -->
        <div class="wishlist-empty-state" id="cartEmptyState" style="padding: 60px 20px; text-align: center; background: #ffffff; border-radius: 16px; border: 1.5px dashed #cbd5e1; margin-top: 20px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
            <div class="empty-icon-wrapper" style="font-size: 3.5rem; color: #94a3b8; margin-bottom: 15px;">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 8px; color: #0f172a;">Your cart is empty</h2>
            <p style="color: #64748b; margin-bottom: 25px;">Explore our catalog of premium products to start shopping!</p>
            <a href="{{ route('bawany.collection') }}" class="btn btn-teal" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; text-decoration: none; border-radius: 8px; font-weight: 700; background: #0d9488; color: #ffffff;">
                <i class="fas fa-shopping-bag"></i> Go to Shop
            </a>
        </div>
    @endif
</div>
