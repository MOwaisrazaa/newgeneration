<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Slip #BT-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }} with Images - New Generation</title>
    <style>
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            margin: 0;
            padding: 0;
            background: #f1f5f9;
            color: #000000;
            font-family: Arial, 'DejaVu Sans', sans-serif;
            font-size: 8.5px;
            line-height: 1.3;
        }

        /* Screen-only top action bar */
        .top-action-bar {
            background: #0f172a;
            color: #ffffff;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            font-size: 12px;
        }

        .top-action-bar h2 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.15s ease;
        }

        .btn-print {
            background: #0d9488;
            color: #ffffff;
        }

        .btn-print:hover {
            background: #0f766e;
        }

        .btn-close {
            background: #334155;
            color: #ffffff;
        }

        .btn-close:hover {
            background: #475569;
        }

        /* 72mm Receipt Container (Matching Original Slip) */
        .slip-container {
            width: 72mm;
            max-width: 72mm;
            margin: 20px auto;
            background: #ffffff;
            padding: 3mm 2.5mm;
            border: 1px solid #cbd5e1;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            color: #000000;
        }

        .thermal-block {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
            table-layout: fixed;
        }

        .items-table th {
            padding: 2px 0;
            font-size: 8.5px;
            font-weight: 700;
            border-bottom: 1px solid #000000;
            text-align: left;
        }

        .items-table td {
            padding: 3px 0;
            vertical-align: top;
            border-bottom: 1px dotted #aaaaaa;
        }

        .order-product-image {
            width: 38px;
            height: 38px;
            max-width: 38px;
            max-height: 38px;
            object-fit: contain;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            display: block;
            margin: 0 auto;
            background: #ffffff;
        }

        .no-image-box {
            width: 38px;
            height: 38px;
            border: 1px dashed #94a3b8;
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6.5px;
            line-height: 1.1;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            text-align: center;
            background: #f8fafc;
            margin: 0 auto;
        }

        /* Print Media Settings for 72mm Thermal Receipt */
        @page {
            size: auto;
            margin: 0;
        }

        @media print {
            html, body {
                width: 72mm !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                font-family: Arial, 'DejaVu Sans', sans-serif !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print {
                display: none !important;
            }

            .slip-container {
                width: 72mm !important;
                max-width: 72mm !important;
                margin: 0 !important;
                padding: 3mm 2.5mm !important;
                box-sizing: border-box !important;
                background: #ffffff !important;
                border: none !important;
                box-shadow: none !important;
            }

            .thermal-block {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }
        }
    </style>
</head>
<body>

    <!-- Screen Toolbar (Hidden during print) -->
    <div class="top-action-bar no-print">
        <h2>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8" rx="1"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/></svg>
            Print Order Slip (72mm Thermal with Images) &mdash; #BT-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
        </h2>
        <div style="display: flex; align-items: center; gap: 8px;">
            <button type="button" onclick="window.print()" class="action-btn btn-print">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8" rx="1"/></svg>
                Print Slip
            </button>
            <button type="button" onclick="window.close()" class="action-btn btn-close">
                Close
            </button>
        </div>
    </div>

    <!-- 72mm Printable Order Slip Layout -->
    <div class="slip-container">
        
        <!-- Header Section -->
        <div class="thermal-block" style="text-align: center; border-bottom: 1px dashed #000000; padding-bottom: 6px; margin-bottom: 6px;">
            <h1 style="margin: 0; font-size: 16px; font-weight: 800; color: #000000; letter-spacing: 0.5px; text-transform: uppercase;">NEW GENERATION</h1>
            <div style="font-size: 11px; font-weight: 700; margin-top: 2px; color: #000000; text-transform: uppercase;">ORDER SLIP (WITH IMAGES)</div>
            <div style="font-size: 9.5px; font-weight: 700; margin-top: 4px; color: #000000;">#BT-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
            <div style="font-size: 8.5px; color: #111111; margin-top: 1px;">Date: {{ optional($order->created_at)->format('d M, Y h:i A') ?? 'N/A' }}</div>
        </div>

        <!-- Customer & Shipping Section (Stacked Vertically) -->
        <div class="thermal-block" style="border-bottom: 1px dashed #000000; padding-bottom: 6px; margin-bottom: 6px;">
            <div style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; margin-bottom: 3px; color: #000000; border-bottom: 1px solid #000000; padding-bottom: 2px;">CUSTOMER &amp; SHIPPING</div>
            <div style="font-size: 8.5px; color: #000000;">
                <div style="margin-bottom: 1px;"><strong>Name:</strong> {{ $custName }}</div>
                <div style="margin-bottom: 1px;"><strong>Phone:</strong> {{ $custPhone }}</div>
                @if(!empty($custEmail) && $custEmail !== 'N/A')
                <div style="margin-bottom: 1px;"><strong>Email:</strong> {{ $custEmail }}</div>
                @endif
                <div style="margin-bottom: 1px; word-break: break-word;"><strong>Address:</strong> {{ $billing['address'] ?? $billing['shipping_address'] ?? $billing['address_line_1'] ?? 'N/A' }}</div>
                @php
                    $cityVal = $billing['city'] ?? '';
                    $stateVal = $billing['state'] ?? $billing['region'] ?? '';
                    $zipVal = $billing['postal_code'] ?? $billing['zip'] ?? $billing['zip_code'] ?? '';
                @endphp
                @if(!empty($cityVal) || !empty($stateVal) || !empty($zipVal))
                <div style="margin-bottom: 1px;"><strong>City/Region:</strong> {{ $cityVal }}{{ (!empty($cityVal) && !empty($stateVal)) ? ', ' : '' }}{{ $stateVal }}{{ !empty($zipVal) ? ' ('.$zipVal.')' : '' }}</div>
                @endif
            </div>
        </div>

        <!-- Order Information Section -->
        <div class="thermal-block" style="border-bottom: 1px dashed #000000; padding-bottom: 6px; margin-bottom: 6px;">
            <div style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; margin-bottom: 3px; color: #000000; border-bottom: 1px solid #000000; padding-bottom: 2px;">ORDER INFO</div>
            <div style="font-size: 8.5px; color: #000000;">
                <div style="margin-bottom: 1px;"><strong>Payment Method:</strong> {{ $pmLabel }}</div>
                <div style="margin-bottom: 1px;"><strong>Status:</strong> {{ ucfirst($order->status) }}</div>
            </div>
        </div>

        <!-- Items Table Section (With Product Images) -->
        <div class="thermal-block" style="border-bottom: 1px dashed #000000; padding-bottom: 6px; margin-bottom: 6px;">
            <div style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; margin-bottom: 4px; color: #000000;">ORDER ITEMS</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 42px; text-align: center;">Image</th>
                        <th style="padding-left: 4px; text-align: left;">Product</th>
                        <th style="width: 28px; text-align: center;">Qty</th>
                        <th style="width: 58px; text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $idx => $item)
                    <tr>
                        <!-- Product Thumbnail -->
                        <td style="text-align: center;">
                            @if(!empty($item['image_src']))
                                <img src="{{ $item['image_src'] }}"
                                     alt="{{ $item['name'] }}"
                                     class="order-product-image"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="no-image-box" style="display: none;">No Image</div>
                            @else
                                <div class="no-image-box">No Image</div>
                            @endif
                        </td>

                        <!-- Product Details -->
                        <td style="padding-left: 4px; word-break: break-word; overflow-wrap: break-word;">
                            <div style="font-weight: 700; color: #000000; font-size: 8.5px; line-height: 1.2;">{{ $item['name'] }}</div>
                            @if(!empty($item['options']))
                            <div style="font-size: 7.5px; color: #444444; margin-top: 1px;">{{ $item['options'] }}</div>
                            @endif
                            <div style="font-size: 7.5px; color: #333333; margin-top: 1px;">Unit: PKR {{ number_format($item['price'], 2) }}</div>
                        </td>

                        <!-- Quantity -->
                        <td style="text-align: center; font-weight: 700; font-size: 8.5px;">
                            {{ $item['quantity'] }}
                        </td>

                        <!-- Amount -->
                        <td style="text-align: right; font-weight: 700; color: #000000; font-size: 8.5px;">
                            PKR {{ number_format($item['total'] ?? ($item['price'] * $item['quantity']), 2) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals Summary Section -->
        <div class="thermal-block" style="border-bottom: 1px dashed #000000; padding-bottom: 6px; margin-bottom: 6px;">
            <table style="width: 100%; border-collapse: collapse; font-size: 8.5px;">
                <tr>
                    <td style="padding: 2px 0; font-weight: 600; color: #111111;">Subtotal:</td>
                    <td style="padding: 2px 0; font-weight: 600; text-align: right; color: #000000;">PKR {{ number_format($subtotalVal, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-weight: 600; color: #111111;">Shipping Charges:</td>
                    <td style="padding: 2px 0; font-weight: 600; text-align: right; color: #000000;">PKR {{ number_format($shippingVal, 2) }}</td>
                </tr>
                @if($discountVal > 0)
                <tr>
                    <td style="padding: 2px 0; font-weight: 600; color: #000000;">Discount:</td>
                    <td style="padding: 2px 0; font-weight: 700; text-align: right; color: #000000;">- PKR {{ number_format($discountVal, 2) }}</td>
                </tr>
                @endif
                @if(!empty($order->coupon_code))
                <tr>
                    <td style="padding: 2px 0; font-weight: 600; color: #111111;">Coupon Code:</td>
                    <td style="padding: 2px 0; font-weight: 700; text-align: right; color: #000000;">{{ $order->coupon_code }}</td>
                </tr>
                @endif
                <tr style="border-top: 1px solid #000000;">
                    <td style="padding: 4px 0 2px 0; font-size: 10.5px; font-weight: 800; color: #000000;">FINAL TOTAL:</td>
                    <td style="padding: 4px 0 2px 0; font-size: 13px; font-weight: 800; text-align: right; color: #000000;">PKR {{ number_format($finalTotalVal, 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer / Support Section -->
        <div class="thermal-block" style="text-align: center; font-size: 8px; color: #000000; padding-top: 2px;">
            <div style="font-weight: 600;">Thank you for shopping with</div>
            <div style="font-weight: 800; font-size: 9.5px; margin-top: 1px;">New Generation</div>
            <div style="margin-top: 3px; font-size: 7.5px; color: #222222;">
                Support: {{ store_setting('primary_phone', store_setting('store_phone', '0314-0270274')) }}
            </div>
            <div style="font-size: 7.5px; color: #222222;">
                info@bawanytraders.pk
            </div>
        </div>

    </div>

    <!-- Script to ensure images finish loading before triggering print dialog -->
    <script>
        window.addEventListener('load', function() {
            var images = Array.from(document.querySelectorAll('.order-product-image'));
            if (images.length === 0) {
                setTimeout(function() {
                    window.print();
                }, 300);
                return;
            }

            var promises = images.map(function(img) {
                if (img.complete) return Promise.resolve();
                return new Promise(function(resolve) {
                    img.addEventListener('load', resolve);
                    img.addEventListener('error', resolve);
                });
            });

            Promise.all(promises).then(function() {
                setTimeout(function() {
                    window.print();
                }, 350);
            });
        });
    </script>
</body>
</html>
