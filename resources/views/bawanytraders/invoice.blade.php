<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoiceNumber }} — Bawany Traders Official</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Lora:ital,wght@0,400..700;1,400..700&family=Pinyon+Script&family=Playball&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body, html {
            margin: 0;
            padding: 0;
            background-color: #0b1325 !important;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: #0f172a;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .bwt-invoice-page-wrapper {
            background-color: #0b1325;
            padding: 40px 16px 60px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }

        .bwt-invoice-container {
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
        }

        .bwt-invoice-actions-bar {
            margin-top: 24px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-invoice-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
            font-family: inherit;
            border: none;
        }

        .btn-invoice-action.btn-outline {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0f172a;
        }

        .btn-invoice-action.btn-outline:hover {
            background: #f8fafc;
            border-color: #0d9488;
            color: #0d9488;
            transform: translateY(-1px);
        }

        .btn-invoice-action.btn-primary {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-invoice-action.btn-primary:hover {
            background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(13, 148, 136, 0.35);
        }

        @media screen and (max-width: 768px) {
            .bwt-invoice-page-wrapper {
                padding: 10px 6px 40px !important;
            }
            .bwt-invoice-container {
                width: 100% !important;
                max-width: 100% !important;
            }
            .invoice-sheet, .bwt-invoice-card {
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                min-height: auto !important;
                padding: 14px 12px !important;
                border-radius: 12px !important;
                box-sizing: border-box !important;
            }
            .bwt-invoice-actions-bar {
                flex-direction: column !important;
                width: 100% !important;
                gap: 10px !important;
                margin-top: 16px !important;
            }
            .btn-invoice-action {
                width: 100% !important;
            }

            /* Header Row */
            .bwt-inv-header-row {
                display: flex !important;
                justify-content: space-between !important;
                align-items: flex-start !important;
                gap: 8px !important;
                margin-bottom: 16px !important;
            }
            .bwt-inv-header-left {
                max-width: 58% !important;
            }
            .bwt-inv-header-right {
                max-width: 42% !important;
                text-align: right !important;
                align-items: flex-end !important;
            }
            .bwt-inv-logo-circle {
                width: 32px !important;
                height: 32px !important;
                padding: 2px !important;
            }
            .bwt-invoice-logo {
                width: 40px !important;
                height: 40px !important;
                /* max-width: 100% !important; */
            }
            .bwt-inv-brand-name {
                font-size: 1.05rem !important;
            }
            .bwt-inv-brand-tagline {
                font-size: 0.56rem !important;
            }
            .bwt-inv-contact {
                font-size: 0.72rem !important;
                line-height: 1.35 !important;
                word-break: break-word !important;
                overflow-wrap: anywhere !important;
            }
            .bwt-inv-contact p {
                margin: 1px 0 !important;
            }
            .bwt-inv-title {
                font-size: 1.35rem !important;
                margin-bottom: 2px !important;
            }
            .bwt-inv-number {
                font-size: 0.72rem !important;
                word-break: break-all !important;
                margin-bottom: 4px !important;
            }
            .bwt-inv-date {
                font-size: 0.68rem !important;
                padding: 2px 6px !important;
                margin-bottom: 8px !important;
                border-radius: 6px !important;
            }
            .bwt-inv-qr-card {
                padding: 6px 8px !important;
                gap: 6px !important;
                border-radius: 8px !important;
            }
            .bwt-inv-qr-svg {
                width: 44px !important;
                height: 44px !important;
            }
            .bwt-inv-qr-svg svg {
                width: 44px !important;
                height: 44px !important;
            }
            .bwt-inv-qr-text {
                font-size: 0.62rem !important;
                line-height: 1.15 !important;
            }

            /* Address Grid */
            .bwt-inv-address-grid {
                gap: 10px !important;
                margin-bottom: 14px !important;
            }
            .bwt-inv-address-card {
                padding: 10px 12px !important;
                border-radius: 10px !important;
            }
            .bwt-inv-address-card div {
                font-size: 0.76rem !important;
                line-height: 1.35 !important;
                word-break: break-word !important;
                overflow-wrap: anywhere !important;
            }

            /* Meta Info Grid */
            .bwt-inv-meta-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 8px !important;
                padding: 10px 10px !important;
                margin-bottom: 14px !important;
                border-radius: 10px !important;
            }
            .bwt-inv-meta-grid span {
                font-size: 0.64rem !important;
                margin-bottom: 2px !important;
            }
            .bwt-inv-meta-grid strong {
                font-size: 0.76rem !important;
                word-break: break-word !important;
            }

            /* Items Table */
            .bwt-inv-table-wrapper {
                margin-bottom: 14px !important;
                border-radius: 8px !important;
                overflow-x: auto !important;
            }
            .bwt-inv-table {
                font-size: 0.72rem !important;
                width: 100% !important;
            }
            .bwt-inv-table th {
                padding: 8px 6px !important;
                font-size: 0.64rem !important;
            }
            .bwt-inv-table td {
                padding: 8px 6px !important;
                word-break: break-word !important;
            }
            .bwt-inv-product-flex {
                gap: 6px !important;
            }
            .bwt-inv-product-img {
                width: 28px !important;
                height: 28px !important;
                border-radius: 4px !important;
            }
            .bwt-inv-product-name {
                font-size: 0.72rem !important;
                line-height: 1.2 !important;
                word-break: break-word !important;
            }
            .bwt-inv-product-opts {
                font-size: 0.65rem !important;
            }
            .col-sn {
                width: 24px !important;
                padding: 8px 2px !important;
            }
            .col-price {
                width: 75px !important;
            }
            .col-qty {
                width: 35px !important;
            }
            .col-total {
                width: 80px !important;
            }

            /* Totals Section */
            .bwt-inv-totals-row {
                gap: 12px !important;
                margin-bottom: 16px !important;
            }
            .bwt-inv-thankyou-card {
                padding: 10px 12px !important;
                gap: 10px !important;
                border-radius: 10px !important;
            }
            .bwt-inv-thankyou-card h4 {
                font-size: 0.78rem !important;
            }
            .bwt-inv-thankyou-card p {
                font-size: 0.7rem !important;
            }
            .bwt-inv-calc-box {
                font-size: 0.76rem !important;
            }
            .bwt-inv-total-amount {
                font-size: 1.05rem !important;
            }

            /* Footer Row */
            .bwt-inv-footer-row {
                gap: 14px !important;
            }
            .bwt-inv-terms-block h4 {
                font-size: 0.78rem !important;
            }
            .bwt-inv-terms-block ul {
                font-size: 0.68rem !important;
                padding-left: 12px !important;
                line-height: 1.4 !important;
            }
            .bwt-inv-sig-block {
                min-width: 140px !important;
            }
        }

        @media screen and (max-width: 540px) {
            .bwt-inv-address-grid {
                grid-template-columns: 1fr !important;
            }
            .bwt-inv-totals-row {
                flex-direction: column !important;
            }
            .bwt-inv-calc-box {
                width: 100% !important;
            }
            .bwt-inv-footer-row {
                flex-direction: column-reverse !important;
                align-items: center !important;
            }
            .bwt-inv-terms-block {
                width: 100% !important;
            }
            .bwt-inv-sig-block {
                width: 100% !important;
                margin-bottom: 8px !important;
            }
        }

        @media print {
            body, html, .bwt-invoice-page-wrapper {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .bwt-invoice-actions-bar,
            header, footer, nav, .site-header, .site-footer {
                display: none !important;
            }
            .bwt-invoice-container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .bwt-invoice-card, .invoice-sheet {
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                width: 100% !important;
                padding: 12mm !important;
            }
        }
    </style>
</head>
<body>

    <div class="bwt-invoice-page-wrapper">
        <div class="bwt-invoice-container">
            
            <!-- MAIN INVOICE CARD (A4 PREVIEW) -->
            @include('bawanytraders.partials.invoice-card')

            <!-- BOTTOM ACTION BUTTONS BAR (Excluded from print) -->
            <div class="bwt-invoice-actions-bar invoice-actions">
                <a href="{{ route('orders.invoice.pdf', $order->id) }}" class="btn-invoice-action btn-outline">
                    <i data-lucide="download" style="width: 18px; height: 18px; color: #0d9488;"></i>
                    Download Invoice (PDF)
                </a>

                <button type="button" onclick="window.print()" class="btn-invoice-action btn-outline">
                    <i data-lucide="printer" style="width: 18px; height: 18px; color: #0d9488;"></i>
                    Print Invoice
                </button>

                <a href="{{ $trackingUrl }}" class="btn-invoice-action btn-primary">
                    Track Your Order
                    <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
                </a>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
