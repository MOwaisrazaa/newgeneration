<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoiceNumber }} — Bawany Traders Official</title>
    <base href="{{ url('/') }}/">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playball&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        @page {
            size: A4 portrait;
            margin: 8mm 10mm;
        }
        
        * {
            box-sizing: border-box;
        }

        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            background: #ffffff !important;
            font-family: 'Plus Jakarta Sans', DejaVu Sans, Arial, Helvetica, sans-serif;
            color: #0f172a;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            font-size: 11px;
            line-height: 1.4;
        }

        .pdf-invoice-wrapper {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            padding: 0;
            background: #ffffff;
            box-sizing: border-box;
        }

        .avoid-break {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        p {
            margin: 0;
        }

        @media print {
            body, html {
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
            }

            .invoice-actions,
            .storefront-header,
            .storefront-footer,
            header, footer, nav {
                display: none !important;
            }

            .pdf-invoice-wrapper {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body>

    <div class="pdf-invoice-wrapper">
        <!-- 1. HEADER ROW -->
        <table style="width: 100%; margin-bottom: 14px; border-collapse: collapse;" class="avoid-break">
            <tr>
                <!-- Left: Logo & Store Address -->
                <td style="width: 58%; vertical-align: top; text-align: left;">
                    <table style="border-collapse: collapse; margin-bottom: 6px;">
                        <tr>
                            <td style="width: 42px; vertical-align: middle;">
                                <div style="width: 36px; height: 36px; border-radius: 50%; background: #0b1325; text-align: center; padding: 2px;">
                                    <img src="{{ $storeLogo }}" alt="BT Logo" style="width: 32px; height: 32px; object-fit: contain; display: block; margin: 0 auto;">
                                </div>
                            </td>
                            <td style="padding-left: 8px; vertical-align: middle;">
                                <div style="font-size: 18px; font-weight: 900; color: #0f172a; line-height: 1; letter-spacing: -0.5px;">BAWANY</div>
                                <div style="font-size: 9px; font-weight: 800; color: #0d9488; letter-spacing: 1px; margin-top: 2px;">TRADERS OFFICIAL</div>
                            </td>
                        </tr>
                    </table>
                    
                    <div style="font-size: 11px; color: #475569; line-height: 1.4;">
                        <p style="margin: 0; font-weight: 700; color: #0f172a;">Bawany Traders Official</p>
                        <p style="margin: 1px 0;">{{ $storeAddress }}</p>
                        <p style="margin: 1px 0;"><strong>Phone:</strong> {{ $storePhone }}</p>
                        <p style="margin: 1px 0;"><strong>Email:</strong> {{ $storeEmail }}</p>
                        <p style="margin: 1px 0;"><strong>Website:</strong> {{ $storeWebsite }}</p>
                    </div>
                </td>

                <!-- Right: INVOICE Title, Date & QR Code -->
                <td style="width: 42%; vertical-align: top; text-align: right;">
                    <div style="font-size: 26px; font-weight: 900; color: #0f172a; margin: 0 0 2px 0; letter-spacing: -0.5px;">INVOICE</div>
                    <div style="font-size: 12px; font-weight: 800; color: #0d9488; font-family: monospace; margin-bottom: 4px;">{{ $invoiceNumber }}</div>
                    <div style="display: inline-block; background: #e6f7f7; border: 1px solid #b2ebec; color: #0d9488; padding: 2px 10px; border-radius: 6px; font-weight: 700; font-size: 11px; margin-bottom: 8px;">
                        {{ $invoiceDate }}
                    </div>
                    
                    <table style="border-collapse: collapse; margin-left: auto; border: 1px solid #e2e8f0; border-radius: 8px; background: #ffffff;">
                        <tr>
                            <td style="width: 48px; height: 48px; padding: 4px; vertical-align: middle; text-align: center;">
                                {!! $qrCodeSvg !!}
                            </td>
                            <td style="padding: 4px 8px 4px 4px; vertical-align: middle; text-align: left;">
                                <div style="font-size: 9px; font-weight: 800; color: #0f172a; line-height: 1.2;">Scan to<br>View Order</div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div style="border-top: 1px solid #e2e8f0; margin: 12px 0;"></div>

        <!-- 2. BILL TO & SHIP TO -->
        <table style="width: 100%; margin-bottom: 14px; border-collapse: collapse;" class="avoid-break">
            <tr>
                <!-- Bill To (49%) -->
                <td style="width: 49%; vertical-align: top; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px;">
                    <div style="font-size: 10px; font-weight: 800; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                        BILL TO
                    </div>
                    <div style="font-size: 11px; color: #334155; line-height: 1.4; word-wrap: break-word; overflow-wrap: break-word;">
                        <p style="margin: 0; font-weight: 800; color: #0f172a;">{{ $custFullName }}</p>
                        <p style="margin: 1px 0;">{{ $custEmail }}</p>
                        <p style="margin: 1px 0;">{{ $custPhone }}</p>
                        <p style="margin: 1px 0; white-space: pre-line;">{{ $formattedAddress }}</p>
                    </div>
                </td>

                <td style="width: 2%;"></td>

                <!-- Ship To (49%) -->
                <td style="width: 49%; vertical-align: top; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px;">
                    <div style="font-size: 10px; font-weight: 800; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                        SHIP TO
                    </div>
                    <div style="font-size: 11px; color: #334155; line-height: 1.4; word-wrap: break-word; overflow-wrap: break-word;">
                        <p style="margin: 0; font-weight: 800; color: #0f172a;">{{ $custFullName }}</p>
                        <p style="margin: 1px 0; white-space: pre-line;">{{ $formattedAddress }}</p>
                    </div>
                </td>
            </tr>
        </table>

        <!-- 3. ORDER INFORMATION ROW (4 EQUAL COLUMNS) -->
        <table style="width: 100%; margin-bottom: 14px; border-collapse: collapse; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;" class="avoid-break">
            <tr>
                <td style="width: 25%; padding: 8px 10px; vertical-align: top;">
                    <span style="display: block; font-size: 9px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">ORDER ID</span>
                    <strong style="font-size: 11px; color: #0f172a; font-family: monospace;">{{ $orderId }}</strong>
                </td>
                <td style="width: 25%; padding: 8px 10px; vertical-align: top;">
                    <span style="display: block; font-size: 9px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">ORDER DATE</span>
                    <strong style="font-size: 11px; color: #0f172a;">{{ $orderDateTime }}</strong>
                </td>
                <td style="width: 25%; padding: 8px 10px; vertical-align: top;">
                    <span style="display: block; font-size: 9px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">PAYMENT METHOD</span>
                    <strong style="font-size: 11px; color: #0f172a;">{{ $paymentLabel }}</strong>
                </td>
                <td style="width: 25%; padding: 8px 10px; vertical-align: top;">
                    <span style="display: block; font-size: 9px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">SHIPPING METHOD</span>
                    <strong style="font-size: 11px; color: #0f172a;">{{ $shippingMethod }}</strong>
                </td>
            </tr>
        </table>

        <!-- 4. INVOICE ITEMS TABLE -->
        <table style="width: 100%; table-layout: fixed; border-collapse: collapse; margin-bottom: 14px; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;" class="avoid-break">
            <thead>
                <tr style="background: #0f172a; color: #ffffff; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">
                    <th style="padding: 8px 10px; width: 35px; text-align: center;">#</th>
                    <th style="padding: 8px 10px; text-align: left;">PRODUCT</th>
                    <th style="padding: 8px 10px; width: 100px; text-align: right;">PRICE</th>
                    <th style="padding: 8px 10px; width: 45px; text-align: center;">QTY</th>
                    <th style="padding: 8px 10px; width: 110px; text-align: right;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr style="border-bottom: 1px solid #f1f5f9; background: {{ $loop->even ? '#f8fafc' : '#ffffff' }}; font-size: 11px;">
                        <td style="padding: 8px 10px; text-align: center; font-weight: 700; color: #64748b; vertical-align: middle;">{{ $item['sn'] }}</td>
                        <td style="padding: 8px 10px; vertical-align: middle;">
                            <table style="border-collapse: collapse; width: 100%;">
                                <tr>
                                    @if(!empty($item['image']))
                                    <td style="width: 32px; vertical-align: middle;">
                                        <div style="width: 28px; height: 28px; border-radius: 4px; border: 1px solid #e2e8f0; background: #ffffff; padding: 1px; text-align: center;">
                                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" style="width: 26px; height: 26px; object-fit: contain; display: block; margin: 0 auto;">
                                        </div>
                                    </td>
                                    @endif
                                    <td style="padding-left: {{ !empty($item['image']) ? '6px' : '0' }}; vertical-align: middle; word-wrap: break-word; overflow-wrap: break-word;">
                                        <div style="font-weight: 800; color: #0f172a; line-height: 1.3;">{{ $item['name'] }}</div>
                                        @if(!empty($item['options']))
                                            <div style="font-size: 10px; color: #64748b; margin-top: 1px;">{{ $item['options'] }}</div>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td style="padding: 8px 10px; text-align: right; font-weight: 700; color: #0f172a; vertical-align: middle;">PKR {{ number_format($item['price']) }}</td>
                        <td style="padding: 8px 10px; text-align: center; font-weight: 700; color: #0f172a; vertical-align: middle;">{{ $item['quantity'] }}</td>
                        <td style="padding: 8px 10px; text-align: right; font-weight: 800; color: #0f172a; vertical-align: middle;">PKR {{ number_format($item['line_total']) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 16px; text-align: center; color: #64748b;">No items found for this invoice.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- 5. TOTALS & THANK YOU SECTION -->
        <table style="width: 100%; margin-bottom: 16px; border-collapse: collapse;" class="avoid-break">
            <tr>
                <!-- Left: Thank You Card (55%) -->
                <td style="width: 55%; vertical-align: top; background: #f0fdfa; border: 1px solid #b2ebec; border-radius: 8px; padding: 10px 12px;">
                    <div style="font-size: 11px; font-weight: 800; color: #0f172a; margin-bottom: 2px;">
                        Thank you for shopping with Bawany Traders Official!
                    </div>
                    <div style="font-size: 10px; color: #64748b;">
                        We appreciate your trust in us.
                    </div>
                </td>

                <td style="width: 5%;"></td>

                <!-- Right: Calculations Table (40%) -->
                <td style="width: 40%; vertical-align: top;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 11px;">
                        <tr>
                            <td style="padding: 3px 0; color: #475569;">Subtotal</td>
                            <td style="padding: 3px 0; text-align: right; font-weight: 700; color: #0f172a;">PKR {{ number_format($subtotal) }}</td>
                        </tr>
                        @if($discount > 0)
                            <tr>
                                <td style="padding: 3px 0; color: #0d9488;">Discount {{ $couponCode ? '(' . $couponCode . ')' : '' }}</td>
                                <td style="padding: 3px 0; text-align: right; font-weight: 700; color: #0d9488;">- PKR {{ number_format($discount) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td style="padding: 3px 0; color: #475569;">Shipping Charges</td>
                            <td style="padding: 3px 0; text-align: right; font-weight: 700; color: #0d9488;">{{ $shippingCost > 0 ? 'PKR ' . number_format($shippingCost) : 'FREE' }}</td>
                        </tr>
                        @if($tax > 0)
                            <tr>
                                <td style="padding: 3px 0; color: #475569;">Tax</td>
                                <td style="padding: 3px 0; text-align: right; font-weight: 700; color: #0f172a;">PKR {{ number_format($tax) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td colspan="2" style="border-top: 1px solid #e2e8f0; padding-top: 4px;"></td>
                        </tr>
                        <tr style="font-size: 13px; font-weight: 900; color: #0f172a;">
                            <td style="padding: 4px 0;">Total Amount</td>
                            <td style="padding: 4px 0; text-align: right; color: #0d9488;">PKR {{ number_format($finalTotal) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- 6. TERMS & CONDITIONS AND SIGNATURE -->
        <table style="width: 100%; border-top: 1px solid #e2e8f0; padding-top: 10px; margin-top: 10px; border-collapse: collapse;" class="avoid-break">
            <tr>
                <!-- Terms & Conditions (65%) -->
                <td style="width: 65%; vertical-align: bottom;">
                    <div style="font-size: 10px; font-weight: 800; color: #0f172a; margin-bottom: 3px;">Terms & Conditions</div>
                    <ul style="font-size: 9px; color: #64748b; margin: 0; padding-left: 14px; line-height: 1.35;">
                        @foreach($termsList as $term)
                            <li>{{ $term }}</li>
                        @endforeach
                    </ul>
                </td>

                <!-- Signature (35%) -->
                <td style="width: 35%; vertical-align: bottom; text-align: center;">
                    @if($signatureImage)
                        <img src="{{ $signatureImage }}" alt="Authorized Signature" style="height: 36px; width: auto; object-fit: contain; margin-bottom: 2px;">
                    @else
                        <div style="font-size: 18px; font-family: 'Great Vibes', 'Playball', cursive, sans-serif; color: #0d9488; margin-bottom: 2px;">
                            Bawany Traders Official
                        </div>
                    @endif
                    <div style="border-top: 1px solid #cbd5e1; width: 120px; margin: 2px auto 3px auto;"></div>
                    <div style="font-size: 10px; font-weight: 800; color: #0f172a;">Authorized Signature</div>
                    <div style="font-size: 9px; color: #64748b;">Bawany Traders Official</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
