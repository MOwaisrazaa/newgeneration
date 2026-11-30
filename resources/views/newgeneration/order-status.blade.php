@extends('bawanytraders.layouts.app')

@section('title', 'Order Status — Bawany Traders Official')

@section('content')
@php
    $orderedItems = $orderedItems ?? [];
    $recommendations = $recommendations ?? collect();
    $billingAddress = $billingAddress ?? [];
    $statusTone = $statusTone ?? 'success';
    $isSuccess = $statusTone === 'success';
    $orderNo = $orderNumber ?? ('BWT-' . now()->format('Y') . '-' . sprintf('%05d', $order->id));
    $orderDateStr = $orderDate ?? optional($order->created_at)->format('F j, Y g:i A');
    $deliveryEstimate = $estimatedDelivery ?? (now()->addDays(3)->format('M j') . ' - ' . now()->addDays(5)->format('M j, Y'));
    $custEmail = $billingAddress['email'] ?? $order->user->email ?? 'customer@example.com';
    $custPhone = $billingAddress['phone'] ?? $order->user->phone ?? '';

    $delMethodRaw = strtolower(
        $order->shipping_method
        ?? $order->delivery_method
        ?? ($billingAddress['delivery_method'] ?? '')
        ?? ($billingAddress['shipping_method'] ?? '')
        ?? ($billingAddress['delivery_option'] ?? '')
    );
    $isStorePickup = isset($isStorePickup) ? $isStorePickup : in_array($delMethodRaw, ['pickup', 'store_pickup', 'store pickup', 'self_pickup', 'click_and_collect']);
    $deliveryMethodLabel = $deliveryMethodLabel ?? ($isStorePickup ? 'Store Pickup' : ($delMethodRaw === 'express' ? 'Express Shipping' : 'Home Delivery'));

    $storePickupAddress = $pickupLocation ?? \App\Services\StoreSettingsService::getFormattedAddress();
    if (empty($storePickupAddress)) {
        $storePickupAddress = store_setting('footer_address', store_setting('address_line_1', 'Shop # 12, Main Market, DHA Phase 6, Lahore, Pakistan'));
    }

    $fullAddressParts = array_filter([
        $billingAddress['address'] ?? null,
        $billingAddress['address2'] ?? null,
        $billingAddress['area'] ?? null,
        trim(($billingAddress['city'] ?? '') . (!empty($billingAddress['state']) ? ', ' . $billingAddress['state'] : '')),
        trim(($billingAddress['country'] ?? '') . (!empty($billingAddress['postal_code']) ? ' ' . $billingAddress['postal_code'] : '')),
    ]);
    $custAddressStr = !empty($fullAddressParts)
        ? implode(', ', $fullAddressParts)
        : ($order->shipping_address ?? optional($order->user)->address ?? 'Address Not Specified');

    $payMethodName = $paymentLabel ?? ($paymentMethod->name ?? 'Online Payment');
    $subtotalVal = (float) ($subtotal ?? $order->total ?? 0);
    $finalVal = (float) ($totalAmount ?? $order->final_total ?? $order->total ?? 0);
    $discountVal = (float) ($order->discount ?? 0);
    $shippingVal = (float) ($billingAddress['shipping_cost'] ?? $order->shipping_cost ?? max(0, $finalVal - ($subtotalVal - $discountVal)));
    $couponCodeStr = $order->coupon_code ?? null;
    $itemCount = count($orderedItems);

    // Map order status for progress stepper
    $rawStatus = strtolower($order->status ?? 'pending');
    $stepStatus = 1; // Default 1: Order Confirmed
    if (in_array($rawStatus, ['processing', 'packed', 'preparing', 'paid'])) {
        $stepStatus = 2;
    } elseif (in_array($rawStatus, ['shipped', 'dispatch', 'in_transit', 'out_for_delivery', 'ready'])) {
        $stepStatus = 3;
    } elseif (in_array($rawStatus, ['completed', 'delivered', 'picked_up'])) {
        $stepStatus = 4;
    }

    // Payment Method Branding & Visual Logic
    $pmKey = strtolower($order->payment_method ?? '');
    $pmLogo = null;
    $pmFaIcon = 'fa-credit-card';
    $pmLucideIcon = 'credit-card';

    if (in_array($pmKey, ['cod', 'cash', 'cash_on_delivery'])) {
        $pmLogo = asset('assets/payment-methods/cash.svg');
        $pmFaIcon = 'fa-money-bill-wave';
        $pmLucideIcon = 'banknote';
    } elseif (in_array($pmKey, ['jazzcash', 'jazz_cash'])) {
        $pmLogo = asset('assets/payment-methods/jazzcash.png');
        $pmFaIcon = 'fa-mobile-screen-button';
        $pmLucideIcon = 'smartphone';
    } elseif (in_array($pmKey, ['easypaisa', 'easy_paisa'])) {
        $pmLogo = asset('assets/payment-methods/easypaisa.png');
        $pmFaIcon = 'fa-wallet';
        $pmLucideIcon = 'wallet';
    } elseif (in_array($pmKey, ['bank_transfer', 'banktransfer', 'bank'])) {
        $pmLogo = asset('assets/payment-methods/banktransfer.svg');
        $pmFaIcon = 'fa-building-columns';
        $pmLucideIcon = 'building-2';
    } else {
        $pmLogo = asset('assets/payment-methods/card.svg');
        $pmFaIcon = 'fa-credit-card';
        $pmLucideIcon = 'credit-card';
    }
@endphp

@push('head')
<style>
    /* Mobile Responsive Overrides for Order Confirmation Page */
    @media (max-width: 768px) {
        .bwt-order-confirmation-wrapper {
            padding: 16px 0 32px !important;
        }
        .bwt-order-confirmation-wrapper .section-container {
            padding: 0 14px !important;
        }

        /* 1. Success Hero Banner */
        .bwt-confirm-hero-card {
            padding: 20px 16px !important;
            margin-bottom: 20px !important;
            border-radius: 16px !important;
        }
        .bwt-hero-bg-circle {
            width: 140px !important;
            height: 140px !important;
            top: -60px !important;
            right: -60px !important;
            opacity: 0.5 !important;
        }
        .bwt-hero-inner {
            flex-direction: column-reverse !important;
            align-items: flex-start !important;
            gap: 16px !important;
        }
        .bwt-hero-text {
            max-width: 100% !important;
            width: 100% !important;
        }
        .bwt-hero-text h1 {
            font-size: 1.4rem !important;
            line-height: 1.25 !important;
            margin: 0 0 8px 0 !important;
        }
        .bwt-hero-text p {
            font-size: 0.88rem !important;
            line-height: 1.5 !important;
        }
        .bwt-hero-icon-box {
            width: 48px !important;
            height: 48px !important;
            align-self: flex-start !important;
        }
        .bwt-hero-icon-box i, .bwt-hero-icon-box svg {
            font-size: 1.25rem !important;
            width: 24px !important;
            height: 24px !important;
        }

        /* 2. Payment Instructions */
        .bwt-payment-instructions {
            padding: 16px !important;
            margin-bottom: 20px !important;
            border-radius: 14px !important;
        }
        .bwt-payment-instructions-inner {
            padding: 12px 14px !important;
            font-size: 0.88rem !important;
            line-height: 1.5 !important;
        }

        /* 3. Main Grid */
        .bwt-order-main-grid {
            grid-template-columns: 1fr !important;
            gap: 20px !important;
        }
        .bwt-order-left-column, .bwt-order-right-column {
            gap: 20px !important;
        }

        /* 4. Cards Padding */
        .bwt-confirm-card {
            padding: 18px 16px !important;
            border-radius: 14px !important;
        }

        /* 5. Order Information Layout */
        .bwt-order-info-grid {
            grid-template-columns: 1fr !important;
            gap: 10px !important;
        }
        .bwt-info-box {
            grid-column: span 1 !important;
            padding: 12px 14px !important;
        }
        .bwt-info-box .address-val {
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
            white-space: normal !important;
            line-height: 1.4 !important;
        }

        /* 6. Customer Guarantees Layout */
        .bwt-guarantees-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 10px !important;
        }
        .bwt-guarantee-item {
            padding: 10px 10px !important;
            gap: 8px !important;
            flex-direction: column !important;
            align-items: flex-start !important;
        }
        .bwt-guarantee-item h4 {
            font-size: 0.8rem !important;
            line-height: 1.25 !important;
        }
        .bwt-guarantee-item p {
            font-size: 0.72rem !important;
            line-height: 1.3 !important;
        }

        /* 7. Product Recommendations Layout */
        .bwt-recommendations-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 10px !important;
        }
        .bwt-recommendations-grid > div {
            padding: 10px !important;
        }
        .bwt-recommendations-grid .bwt-rec-img-wrap {
            width: 100% !important;
            height: 130px !important;
            padding: 8px !important;
            overflow: hidden !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            background: #ffffff !important;
            border-radius: 10px !important;
            margin-bottom: 10px !important;
            border: 1px solid #f1f5f9 !important;
        }
        .bwt-recommendations-grid .bwt-rec-img {
            width: 100% !important;
            height: 100% !important;
            max-width: 100% !important;
            max-height: 100% !important;
            object-fit: contain !important;
            object-position: center !important;
        }

        /* 8. Newsletter Section */
        .bwt-confirm-newsletter-bar {
            flex-direction: column !important;
            align-items: stretch !important;
            padding: 20px 16px !important;
            gap: 16px !important;
            margin-top: 24px !important;
            border-radius: 14px !important;
        }
        .bwt-newsletter-info {
            gap: 12px !important;
        }
        .bwt-newsletter-info h3 {
            font-size: 1.02rem !important;
            line-height: 1.3 !important;
        }
        .bwt-newsletter-info p {
            font-size: 0.8rem !important;
        }
        .bwt-newsletter-form {
            max-width: 100% !important;
            width: 100% !important;
            flex-direction: column !important;
            gap: 10px !important;
        }
        .bwt-newsletter-form input {
            width: 100% !important;
            box-sizing: border-box !important;
        }
        .bwt-newsletter-form button {
            width: 100% !important;
            padding: 12px !important;
        }
    }

    @media (max-width: 360px) {
        .bwt-guarantees-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush

<div class="bwt-order-confirmation-wrapper" style="background-color: #f8fafc; padding: 40px 0 60px; font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;">
    <div class="section-container" style="max-width: 1240px; margin: 0 auto; padding: 0 20px;">

        <!-- 1. TOP CONFIRMATION HERO BANNER -->
        <div class="bwt-confirm-hero-card" style="background: linear-gradient(135deg, #0b132a 0%, #1e293b 100%); border: 1px solid rgba(13, 148, 136, 0.3); border-radius: 20px; padding: 36px 40px; margin-bottom: 28px; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(11, 19, 42, 0.15);">
            <div class="bwt-hero-bg-circle" style="position: absolute; top: -50px; right: -50px; width: 220px; height: 220px; background: rgba(13, 148, 136, 0.12); border-radius: 50%; pointer-events: none;"></div>
            
            <div class="bwt-hero-inner" style="display: flex; align-items: center; justify-content: space-between; gap: 30px; position: relative; z-index: 2;">
                <div class="bwt-hero-text" style="flex: 1; max-width: 680px;">
                    @if($statusTone === 'pending')
                        <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.4); color: #fbbf24; padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; margin-bottom: 14px;">
                            <i class="fas fa-clock" data-lucide="clock" style="font-size: 0.88rem; width: 15px; height: 15px;"></i> PAYMENT PENDING
                        </div>
                        <h1 style="font-size: 2.1rem; font-weight: 800; color: #ffffff; margin: 0 0 8px 0; line-height: 1.2;">Thank You! Your Order Has Been Received.</h1>
                        <p style="font-size: 0.98rem; color: #cbd5e1; margin: 0; line-height: 1.6;">
                            Order Reference: <strong style="color: #2dd4bf; font-family: monospace; font-size: 1.05rem;">{{ $orderNo }}</strong>.<br>
                            Please complete your payment using the instructions below. Once verified, we will process your shipment.
                        </p>
                    @else
                        <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(13, 148, 136, 0.2); border: 1px solid #0d9488; color: #2dd4bf; padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; margin-bottom: 14px;">
                            <i class="fas fa-circle-check" data-lucide="check-circle" style="font-size: 0.88rem; width: 15px; height: 15px;"></i> ORDER CONFIRMED
                        </div>
                        <h1 style="font-size: 2.1rem; font-weight: 800; color: #ffffff; margin: 0 0 8px 0; line-height: 1.2;">Thank You! Your Order Has Been Confirmed.</h1>
                        <p style="font-size: 0.98rem; color: #cbd5e1; margin: 0; line-height: 1.6;">
                            Order Reference: <strong style="color: #2dd4bf; font-family: monospace; font-size: 1.05rem;">{{ $orderNo }}</strong>.<br>
                            We have received your order and are currently preparing it for delivery.
                        </p>
                    @endif
                </div>

                <div class="bwt-hero-icon-box" style="width: 72px; height: 72px; border-radius: 50%; background: rgba(13, 148, 136, 0.2); border: 2px solid #0d9488; color: #2dd4bf; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 0 20px rgba(13, 148, 136, 0.4);">
                    <i class="fas {{ $statusTone === 'pending' ? 'fa-credit-card' : 'fa-check' }}" data-lucide="{{ $statusTone === 'pending' ? 'credit-card' : 'check' }}" style="font-size: 1.8rem; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                </div>
            </div>
        </div>

        <!-- 2. PAYMENT INSTRUCTIONS BANNER (IF PENDING) -->
        @if(isset($message) && $message && $statusTone === 'pending')
            <div class="bwt-payment-instructions" style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 5px solid #0d9488; border-radius: 16px; padding: 24px 28px; margin-bottom: 28px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(13, 148, 136, 0.1); color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-circle-info" data-lucide="info" style="font-size: 1.1rem; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;"></i>
                    </div>
                    <h3 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin: 0;">Payment Instructions</h3>
                </div>
                <div class="bwt-payment-instructions-inner" style="background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 12px; padding: 18px 20px; font-size: 0.93rem; color: #334155; line-height: 1.65; white-space: pre-line;">
                    {{ $message }}
                </div>
            </div>
        @endif

        <!-- 3. MAIN CONTENT GRID (TWO COLUMNS DESKTOP) -->
        <div class="bwt-order-main-grid" style="display: grid; grid-template-columns: 1fr 380px; gap: 28px; align-items: start;">

            <!-- ================= LEFT COLUMN ================= -->
            <div class="bwt-order-left-column" style="display: flex; flex-direction: column; gap: 28px;">

                <!-- A. Order Information Card -->
                <div class="bwt-confirm-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px 28px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                        <i class="fas fa-file-invoice" data-lucide="file-text" style="font-size: 1.25rem; width: 22px; height: 22px; color: #0d9488; display: flex; align-items: center; justify-content: center;"></i>
                        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin: 0;">Order Information</h3>
                    </div>

                    <!-- Structured Grid Container -->
                    <div class="bwt-order-info-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                        
                        <!-- Box 1: Order Number -->
                        <div class="bwt-info-box" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; gap: 12px;">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: #ffffff; border: 1px solid #cbd5e1; color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-box-archive" data-lucide="package" style="font-size: 1.1rem; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;"></i>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 600;">Order Number</div>
                                <div style="font-size: 0.92rem; font-weight: 700; color: #0f172a; font-family: monospace;">{{ $orderNo }}</div>
                            </div>
                        </div>

                        <!-- Box 2: Order Date -->
                        <div class="bwt-info-box" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; gap: 12px;">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: #ffffff; border: 1px solid #cbd5e1; color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-calendar-days" data-lucide="calendar" style="font-size: 1.1rem; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;"></i>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 600;">Order Date</div>
                                <div style="font-size: 0.92rem; font-weight: 700; color: #0f172a;">{{ $orderDateStr }}</div>
                            </div>
                        </div>

                        <!-- Box 3: Payment Method -->
                        <div class="bwt-info-box" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; gap: 12px;">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: #ffffff; border: 1px solid #cbd5e1; color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0; padding: 4px; overflow: hidden;">
                                @if($pmLogo && file_exists(public_path(parse_url($pmLogo, PHP_URL_PATH))))
                                    <img src="{{ $pmLogo }}" alt="{{ $payMethodName }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                @else
                                    <i class="fas {{ $pmFaIcon }}" data-lucide="{{ $pmLucideIcon }}" style="font-size: 1.1rem; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;"></i>
                                @endif
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 600;">Payment Method</div>
                                <div style="font-size: 0.92rem; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                                    {{ $payMethodName }}
                                </div>
                            </div>
                        </div>

                        <!-- Box 4: Delivery Method -->
                        <div class="bwt-info-box" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; gap: 12px;">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: #ffffff; border: 1px solid #cbd5e1; color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas {{ $isStorePickup ? 'fa-store' : 'fa-truck-fast' }}" data-lucide="{{ $isStorePickup ? 'store' : 'truck' }}" style="font-size: 1.1rem; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;"></i>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 600;">Delivery Method</div>
                                <div style="font-size: 0.92rem; font-weight: 700; color: #0f172a;">{{ $deliveryMethodLabel }}</div>
                            </div>
                        </div>

                        <!-- Box 5: Shipping / Pickup Address (Full Width) -->
                        <div class="bwt-info-box full-width" style="grid-column: span 2; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; gap: 12px;">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: #ffffff; border: 1px solid #cbd5e1; color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas {{ $isStorePickup ? 'fa-store' : 'fa-location-dot' }}" data-lucide="{{ $isStorePickup ? 'store' : 'map-pin' }}" style="font-size: 1.1rem; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;"></i>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 600;">{{ $isStorePickup ? 'Pickup Location' : 'Shipping Address' }}</div>
                                <div class="address-val" style="font-size: 0.92rem; font-weight: 700; color: #0f172a; line-height: 1.4;">{{ $isStorePickup ? $storePickupAddress : $custAddressStr }}</div>
                            </div>
                        </div>

                        <!-- Box 6 (Home Delivery only): Estimated Delivery -->
                        @if(!$isStorePickup)
                            <div class="bwt-info-box full-width" style="grid-column: span 2; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; gap: 12px;">
                                <div style="width: 36px; height: 36px; border-radius: 8px; background: #ffffff; border: 1px solid #cbd5e1; color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fas fa-clock" data-lucide="clock" style="font-size: 1.1rem; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;"></i>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 600;">Estimated Delivery</div>
                                    <div style="font-size: 0.92rem; font-weight: 700; color: #0f172a;">{{ $deliveryEstimate }}</div>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

                <!-- B. Order Progress Stepper -->
                <x-order-progress :order="$order" />

                <!-- C. Customer Guarantees Card -->
                <div class="bwt-confirm-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px 28px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);">
                    <div style="margin-bottom: 18px;">
                        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;">We’re Here for You</h3>
                        <p style="font-size: 0.85rem; color: #64748b; margin: 0;">Shop with confidence at Bawany Traders Official.</p>
                    </div>

                    <div class="bwt-guarantees-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                        <div class="bwt-guarantee-item" style="display: flex; align-items: flex-start; gap: 12px; background: #f8fafc; padding: 14px 16px; border-radius: 12px; border: 1px solid #e2e8f0;">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(13, 148, 136, 0.1); color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-shield-halved" data-lucide="shield-check" style="font-size: 1.15rem; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 0.88rem; font-weight: 700; color: #0f172a; margin: 0 0 2px 0;">100% Genuine Products</h4>
                                <p style="font-size: 0.78rem; color: #64748b; margin: 0; line-height: 1.35;">Guaranteed authentic quality for all items.</p>
                            </div>
                        </div>

                        <div class="bwt-guarantee-item" style="display: flex; align-items: flex-start; gap: 12px; background: #f8fafc; padding: 14px 16px; border-radius: 12px; border: 1px solid #e2e8f0;">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(13, 148, 136, 0.1); color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-truck-fast" data-lucide="truck" style="font-size: 1.15rem; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 0.88rem; font-weight: 700; color: #0f172a; margin: 0 0 2px 0;">Safe & Fast Dispatch</h4>
                                <p style="font-size: 0.78rem; color: #64748b; margin: 0; line-height: 1.35;">Reliable courier delivery across Pakistan.</p>
                            </div>
                        </div>

                        <div class="bwt-guarantee-item" style="display: flex; align-items: flex-start; gap: 12px; background: #f8fafc; padding: 14px 16px; border-radius: 12px; border: 1px solid #e2e8f0;">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(13, 148, 136, 0.1); color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-headset" data-lucide="headphones" style="font-size: 1.15rem; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 0.88rem; font-weight: 700; color: #0f172a; margin: 0 0 2px 0;">Dedicated Support</h4>
                                <p style="font-size: 0.78rem; color: #64748b; margin: 0; line-height: 1.35;">Questions? We're available to assist you.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- D. You May Also Like Section -->
                @if($recommendations && $recommendations->count() > 0)
                    <div class="bwt-confirm-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px 28px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);">
                        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin: 0 0 20px 0;">You May Also Like</h3>

                        <div class="bwt-recommendations-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
                            @foreach($recommendations->take(4) as $recProduct)
                                @php
                                    $pRoute = route('bawany.product', $recProduct->slug);
                                    $recImg = $recProduct->image_url ?? asset($recProduct->image_path ?: 'bawanytraders/assets/baby_lotion.png');
                                @endphp
                                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 12px; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.2s;">
                                    <div>
                                        <div class="bwt-rec-img-wrap" style="width: 100%; height: 110px; background: #ffffff; border-radius: 10px; padding: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; border: 1px solid #f1f5f9; overflow: hidden;">
                                            <img class="bwt-rec-img" src="{{ $recImg }}" alt="{{ $recProduct->name }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                        </div>
                                        <h4 style="font-size: 0.84rem; font-weight: 700; color: #0f172a; margin: 0 0 6px 0; line-height: 1.25; height: 2.5em; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">{{ $recProduct->name }}</h4>
                                    </div>
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 8px;">
                                        <span style="font-size: 0.88rem; font-weight: 800; color: #0d9488;">PKR {{ number_format((float) ($recProduct->weekly_price ?? 0)) }}</span>
                                        <a href="{{ $pRoute }}" style="width: 32px; height: 32px; border-radius: 8px; background: #ffffff; border: 1px solid #cbd5e1; color: #0d9488; display: flex; align-items: center; justify-content: center; text-decoration: none;" title="View Product">
                                            <i class="fas fa-cart-shopping" data-lucide="shopping-cart" style="font-size: 0.95rem; width: 16px; height: 16px; display: flex; align-items: center; justify-content: center;"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>


            <!-- ================= RIGHT COLUMN ================= -->
            <div class="bwt-order-right-column" style="display: flex; flex-direction: column; gap: 20px;">

                <!-- A. Order Summary Card -->
                <div class="bwt-confirm-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);">
                    <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin: 0 0 18px 0;">Order Summary</h3>

                    <!-- Order Items List -->
                    <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 20px; max-height: 320px; overflow-y: auto; padding-right: 4px;">
                        @forelse($orderedItems as $item)
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 48px; height: 48px; border-radius: 8px; border: 1px solid #e2e8f0; padding: 4px; background: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                    </div>
                                    <div>
                                        <h4 style="font-size: 0.85rem; font-weight: 700; color: #0f172a; margin: 0 0 2px 0; line-height: 1.2; max-width: 170px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $item['name'] }}</h4>
                                        <span style="font-size: 0.75rem; color: #64748b;">Qty: {{ $item['quantity'] }}</span>
                                    </div>
                                </div>
                                <span style="font-size: 0.88rem; font-weight: 700; color: #0f172a;">PKR {{ number_format((float) $item['line_total']) }}</span>
                            </div>
                        @empty
                            <div style="font-size: 0.85rem; color: #64748b; text-align: center; padding: 12px;">Order item details</div>
                        @endforelse
                    </div>

                    <!-- Price Calculations -->
                    <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.88rem; color: #475569;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #64748b;">Subtotal ({{ $itemCount }} {{ Str::plural('item', $itemCount) }})</span>
                            <span style="font-weight: 700; color: #0f172a;">PKR {{ number_format($subtotalVal) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #64748b;">Shipping Charges</span>
                            <span style="font-weight: 700; color: #0f172a;">PKR {{ number_format($shippingVal) }}</span>
                        </div>

                        @if($discountVal > 0)
                            <div style="display: flex; justify-content: space-between; color: #0d9488;">
                                <span>Discount {{ $couponCodeStr ? '(' . $couponCodeStr . ')' : '' }}</span>
                                <span style="font-weight: 700;">- PKR {{ number_format($discountVal) }}</span>
                            </div>
                        @endif

                        <div style="margin: 8px 0; height: 1px; background: #e2e8f0;"></div>

                        <div style="display: flex; justify-content: space-between; font-size: 1.15rem; font-weight: 800; color: #0f172a;">
                            <span>Total</span>
                            <span style="color: #0d9488;">PKR {{ number_format($finalVal) }}</span>
                        </div>
                    </div>
                </div>

                <!-- B. Action Buttons -->
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @php
                        $tRoute = route('bawany.track-order', array_filter(['order_number' => $orderNo, 'email' => $custEmail, 'phone' => $custPhone]));
                    @endphp
                    <!-- 1. Track Order Button (Primary Teal Button) -->
                    <a href="{{ $tRoute }}" style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 14px; background: #0d9488; color: #ffffff; font-weight: 700; font-size: 0.95rem; border-radius: 12px; text-decoration: none; box-shadow: 0 4px 14px rgba(13, 148, 136, 0.3); transition: background 0.2s;">
                        <i class="fas fa-location-dot" data-lucide="map-pin" style="font-size: 1.05rem; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;"></i>
                        Track Order
                    </a>

                    <!-- 2. Dual Stacked Buttons: Download Invoice & Print Receipt -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 12px; background: #ffffff; border: 1px solid #cbd5e1; color: #0f172a; font-weight: 700; font-size: 0.85rem; border-radius: 10px; text-decoration: none; transition: all 0.2s;">
                            <i class="fas fa-download" data-lucide="download" style="font-size: 0.95rem; width: 16px; height: 16px; color: #0d9488; display: flex; align-items: center; justify-content: center;"></i>
                            Download Invoice
                        </a>

                        <button type="button" onclick="window.print()" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 12px; background: #ffffff; border: 1px solid #cbd5e1; color: #0f172a; font-weight: 700; font-size: 0.85rem; border-radius: 10px; cursor: pointer; transition: all 0.2s;">
                            <i class="fas fa-print" data-lucide="printer" style="font-size: 0.95rem; width: 16px; height: 16px; color: #0d9488; display: flex; align-items: center; justify-content: center;"></i>
                            Print Receipt
                        </button>
                    </div>

                    <!-- 3. Continue Shopping Button -->
                    <a href="{{ route('home') }}" style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 12px; background: #ffffff; border: 1px solid #0d9488; color: #0d9488; font-weight: 700; font-size: 0.9rem; border-radius: 10px; text-decoration: none; transition: all 0.2s;">
                        <i class="fas fa-bag-shopping" data-lucide="shopping-bag" style="font-size: 0.95rem; width: 16px; height: 16px; display: flex; align-items: center; justify-content: center;"></i>
                        Continue Shopping
                    </a>
                </div>

            </div>

        </div>

        <!-- 4. NEWSLETTER AREA -->
        <div class="bwt-confirm-newsletter-bar" style="margin-top: 36px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px 32px; display: flex; align-items: center; justify-content: space-between; gap: 24px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);">
            <div class="bwt-newsletter-info" style="display: flex; align-items: center; gap: 16px;">
                <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(13, 148, 136, 0.1); border: 1px solid rgba(13, 148, 136, 0.2); color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas fa-envelope-circle-check" data-lucide="mail-check" style="font-size: 1.4rem; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;"></i>
                </div>
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin: 0 0 2px 0;">Stay Updated with Bawany Traders Official</h3>
                    <p style="font-size: 0.82rem; color: #64748b; margin: 0;">Subscribe to our newsletter for exclusive offers and new arrivals.</p>
                </div>
            </div>

            <form class="bwt-newsletter-form" action="{{ route('home') }}" method="GET" style="display: flex; gap: 10px; flex: 1; max-width: 460px;">
                <input type="email" placeholder="Enter your email address" required style="flex: 1; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 10px; outline: none; font-size: 0.88rem; background: #f8fafc;">
                <button type="submit" style="padding: 12px 24px; background: #0d9488; color: #ffffff; font-weight: 700; font-size: 0.88rem; border: none; border-radius: 10px; cursor: pointer; white-space: nowrap; transition: background 0.2s;">
                    Subscribe
                </button>
            </form>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endpush
