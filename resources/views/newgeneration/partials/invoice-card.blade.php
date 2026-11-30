<div class="invoice-sheet ng-invoice-card" id="printable-invoice" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 40px 48px; box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04); position: relative; width: 210mm; min-height: 297mm; margin: 0 auto; box-sizing: border-box; font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; color: #0f172a;">
    
    <!-- 1. HEADER ROW: STORE BRANDING & INVOICE META -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 30px; margin-bottom: 24px;" class="ng-inv-header-row">
        <!-- Left: Logo & Store Address -->
        <div style="max-width: 480px;" class="ng-inv-header-left">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;" class="ng-inv-logo-wrapper">
                <div style="width: 44px; height: 44px; border-radius: 50%; background: #153D30; display: flex; align-items: center; justify-content: center; flex-shrink: 0; padding: 2px; box-sizing: border-box;" class="ng-inv-logo-circle">
                    <img src="{{ $storeLogo }}" alt="NG Logo" class="ng-invoice-logo" style="width: 48px; height: 48px; object-fit: contain; display: block;">
                </div>
                <div>
                    <div style="font-size: 1.4rem; font-weight: 900; color: #0f172a; line-height: 1; letter-spacing: -0.02em;" class="ng-inv-brand-name">NEW</div>
                    <div style="font-size: 0.7rem; font-weight: 800; color: #176B4D; letter-spacing: 0.12em; margin-top: 3px;" class="ng-inv-brand-tagline">GENERATION</div>
                </div>
            </div>
            
            <div style="font-size: 0.84rem; color: #475569; line-height: 1.5;" class="ng-inv-contact">
                <p style="margin: 0; font-weight: 700; color: #0f172a;">New Generation</p>
                <p style="margin: 2px 0;">{{ $storeAddress }}</p>
                <p style="margin: 2px 0;"><strong>Phone:</strong> {{ $storePhone }}</p>
                <p style="margin: 2px 0;"><strong>Email:</strong> <a href="mailto:{{ $storeEmail }}" style="color: inherit; text-decoration: none;">{{ $storeEmail }}</a></p>
                <p style="margin: 2px 0;"><strong>Website:</strong> <a href="https://{{ str_replace(['http://', 'https://'], '', $storeWebsite) }}" target="_blank" rel="noopener noreferrer" style="color: inherit; text-decoration: none;">{{ $storeWebsite }}</a></p>
            </div>
        </div>

        <!-- Right: INVOICE Title, Date & QR Code -->
        <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end;" class="ng-inv-header-right">
            <h1 style="font-size: 2.2rem; font-weight: 900; color: #0f172a; margin: 0 0 4px 0; letter-spacing: -0.02em;" class="ng-inv-title">INVOICE</h1>
            <div style="font-size: 1.05rem; font-weight: 800; color: #176B4D; font-family: monospace; margin-bottom: 6px;" class="ng-inv-number">{{ $invoiceNumber }}</div>
            <div style="background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.25); color: #176B4D; padding: 4px 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; display: inline-block; margin-bottom: 14px;" class="ng-inv-date">
                {{ $invoiceDate }}
            </div>

            <!-- QR Code Block -->
            <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 14px; background: #ffffff; display: flex; align-items: center; gap: 12px; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);" class="ng-inv-qr-card">
                <div style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;" class="ng-inv-qr-svg">
                    {!! $qrCodeSvg !!}
                </div>
                <div style="text-align: left;" class="ng-inv-qr-text">
                    <div style="font-size: 0.78rem; font-weight: 800; color: #0f172a; line-height: 1.25;">Scan to<br>View Order</div>
                </div>
            </div>
        </div>
    </div>

    <div style="border-top: 1px solid #e2e8f0; margin: 20px 0;"></div>

    <!-- 2. CUSTOMER DETAILS GRID: BILL TO & SHIP TO -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;" class="ng-inv-address-grid">
        <!-- Bill To -->
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px;" class="ng-inv-address-card">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; color: #176B4D;">
                <i data-lucide="user" style="width: 16px; height: 16px;"></i>
                <span style="font-size: 0.82rem; font-weight: 800; color: #0f172a; text-transform: uppercase; letter-spacing: 0.04em;">Bill To</span>
            </div>
            <div style="font-size: 0.88rem; color: #334155; line-height: 1.5;">
                <p style="margin: 0; font-weight: 800; color: #0f172a;">{{ $custFullName }}</p>
                <p style="margin: 2px 0;">{{ $custEmail }}</p>
                <p style="margin: 2px 0;">{{ $custPhone }}</p>
                <p style="margin: 2px 0; white-space: pre-line;">{{ $formattedAddress }}</p>
            </div>
        </div>

        <!-- Ship To -->
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px;" class="ng-inv-address-card">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; color: #176B4D;">
                <i data-lucide="map-pin" style="width: 16px; height: 16px;"></i>
                <span style="font-size: 0.82rem; font-weight: 800; color: #0f172a; text-transform: uppercase; letter-spacing: 0.04em;">Ship To</span>
            </div>
            <div style="font-size: 0.88rem; color: #334155; line-height: 1.5;">
                <p style="margin: 0; font-weight: 800; color: #0f172a;">{{ $custFullName }}</p>
                <p style="margin: 2px 0; white-space: pre-line;">{{ $formattedAddress }}</p>
            </div>
        </div>
    </div>

    <!-- 3. ORDER INFORMATION ROW (4 EQUAL BLOCKS) -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; margin-bottom: 24px;" class="ng-inv-meta-grid">
        <div>
            <span style="display: block; font-size: 0.72rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 4px;">Order ID</span>
            <strong style="font-size: 0.9rem; color: #0f172a; font-family: monospace;">{{ $orderId }}</strong>
        </div>
        <div>
            <span style="display: block; font-size: 0.72rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 4px;">Order Date</span>
            <strong style="font-size: 0.88rem; color: #0f172a;">{{ $orderDateTime }}</strong>
        </div>
        <div>
            <span style="display: block; font-size: 0.72rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 4px;">Payment Method</span>
            <strong style="font-size: 0.88rem; color: #0f172a;">{{ $paymentLabel }}</strong>
        </div>
        <div>
            <span style="display: block; font-size: 0.72rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 4px;">Shipping Method</span>
            <strong style="font-size: 0.88rem; color: #0f172a;">{{ $shippingMethod }}</strong>
        </div>
    </div>

    <!-- 4. INVOICE ITEMS TABLE -->
    <div style="border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; margin-bottom: 24px;" class="ng-inv-table-wrapper">
        <table style="width: 100%; border-collapse: collapse; font-size: 0.88rem; text-align: left;" class="ng-inv-table">
            <thead>
                <tr style="background: #0f172a; color: #ffffff; font-size: 0.76rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em;">
                    <th style="padding: 12px 16px; width: 40px; text-align: center;" class="col-sn">#</th>
                    <th style="padding: 12px 16px;" class="col-prod">PRODUCT</th>
                    <th style="padding: 12px 16px; text-align: right; width: 120px;" class="col-price">PRICE</th>
                    <th style="padding: 12px 16px; text-align: center; width: 60px;" class="col-qty">QTY</th>
                    <th style="padding: 12px 16px; text-align: right; width: 130px;" class="col-total">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr style="border-bottom: 1px solid #f1f5f9; background: {{ $loop->even ? '#f8fafc' : '#ffffff' }};">
                        <td style="padding: 14px 16px; text-align: center; font-weight: 700; color: #64748b;" class="col-sn">{{ $item['sn'] }}</td>
                        <td style="padding: 14px 16px;" class="col-prod">
                            <div style="display: flex; align-items: center; gap: 12px;" class="ng-inv-product-flex">
                                <div style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 6px; border: 1px solid #e2e8f0; background: #ffffff; flex-shrink: 0; padding: 2px; box-sizing: border-box; overflow: hidden;" class="ng-inv-product-img">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; display: block; margin: 0 auto;">
                                </div>
                                <div>
                                    <div style="font-weight: 800; color: #0f172a; line-height: 1.3;" class="ng-inv-product-name">{{ $item['name'] }}</div>
                                    @if(!empty($item['options']))
                                        <div style="font-size: 0.76rem; color: #64748b; margin-top: 2px;" class="ng-inv-product-opts">{{ $item['options'] }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="padding: 14px 16px; text-align: right; font-weight: 700; color: #0f172a;" class="col-price">PKR {{ number_format($item['price']) }}</td>
                        <td style="padding: 14px 16px; text-align: center; font-weight: 700; color: #0f172a;" class="col-qty">{{ $item['quantity'] }}</td>
                        <td style="padding: 14px 16px; text-align: right; font-weight: 800; color: #0f172a;" class="col-total">PKR {{ number_format($item['line_total']) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: #64748b;">No items found for this invoice.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- 5. TOTALS & THANK YOU SECTION -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 30px; margin-bottom: 28px;" class="ng-inv-totals-row">
        <!-- Left: Thank You Card -->
        <div style="flex: 1; max-width: 440px; background: rgba(13, 148, 136, 0.06); border: 1px solid rgba(13, 148, 136, 0.2); border-radius: 14px; padding: 18px 20px; display: flex; align-items: flex-start; gap: 14px;" class="ng-inv-thankyou-card">
            <div style="width: 36px; height: 36px; border-radius: 10px; background: #176B4D; color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 10px rgba(13, 148, 136, 0.25);">
                <i data-lucide="shopping-bag" style="width: 18px; height: 18px;"></i>
            </div>
            <div>
                <h4 style="font-size: 0.92rem; font-weight: 800; color: #0f172a; margin: 0 0 4px 0;">Thank you for shopping with New Generation!</h4>
                <p style="font-size: 0.8rem; color: #64748b; margin: 0;">We appreciate your trust in us.</p>
            </div>
        </div>

        <!-- Right: Calculations Table -->
        <div style="width: 300px; font-size: 0.9rem;" class="ng-inv-calc-box">
            <div style="display: flex; justify-content: space-between; padding: 4px 0; color: #475569;">
                <span>Subtotal</span>
                <strong style="color: #0f172a;">PKR {{ number_format($subtotal) }}</strong>
            </div>

            @if($discount > 0)
                <div style="display: flex; justify-content: space-between; padding: 4px 0; color: #176B4D;">
                    <span>Discount {{ $couponCode ? '(' . $couponCode . ')' : '' }}</span>
                    <strong>- PKR {{ number_format($discount) }}</strong>
                </div>
            @endif

            <div style="display: flex; justify-content: space-between; padding: 4px 0; color: #475569;">
                <span>Shipping Charges</span>
                <strong style="color: #176B4D;">{{ $shippingCost > 0 ? 'PKR ' . number_format($shippingCost) : 'FREE' }}</strong>
            </div>

            @if($tax > 0)
                <div style="display: flex; justify-content: space-between; padding: 4px 0; color: #475569;">
                    <span>Tax</span>
                    <strong style="color: #0f172a;">PKR {{ number_format($tax) }}</strong>
                </div>
            @endif

            <div style="border-top: 1px solid #e2e8f0; margin: 8px 0;"></div>

            <div style="display: flex; justify-content: space-between; padding: 4px 0; font-size: 1.2rem; font-weight: 900; color: #0f172a;" class="ng-inv-total-amount">
                <span>Total Amount</span>
                <span style="color: #176B4D;">PKR {{ number_format($finalTotal) }}</span>
            </div>
        </div>
    </div>

    <div style="border-top: 1px solid #e2e8f0; margin: 20px 0 24px 0;"></div>

    <!-- 6. TERMS & CONDITIONS AND AUTHORIZED SIGNATURE -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 30px;" class="ng-inv-footer-row">
        <!-- Left: Terms & Conditions -->
        <div style="flex: 1; max-width: 520px;" class="ng-inv-terms-block">
            <h4 style="font-size: 0.88rem; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Terms & Conditions</h4>
            <ul style="font-size: 0.78rem; color: #64748b; margin: 0; padding-left: 16px; line-height: 1.5;">
                @foreach($termsList as $term)
                    <li>{{ $term }}</li>
                @endforeach
            </ul>
        </div>

        <!-- Right: Signature -->
        <div style="text-align: center; min-width: 180px;" class="ng-inv-sig-block">
            @if($signatureImage)
                <img src="{{ $signatureImage }}" alt="Authorized Signature" style="height: 48px; width: auto; object-fit: contain; margin-bottom: 4px;">
            @else
                <div style="font-family: 'Great Vibes', cursive, 'Playball', sans-serif; font-size: 1.6rem; color: #176B4D; margin-bottom: 2px;">
                    New Generation
                </div>
            @endif
            <div style="border-top: 1px solid #cbd5e1; width: 140px; margin: 4px auto;"></div>
            <div style="font-size: 0.78rem; font-weight: 800; color: #0f172a; margin-top: 2px;">Authorized Signature</div>
            <div style="font-size: 0.72rem; color: #64748b;">New Generation</div>
        </div>
    </div>

</div>
