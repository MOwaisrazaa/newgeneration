@extends('admin.newgeneration-layout')

@section('title', 'Order Details #' . $order->id)

@push('head')
<style>
    .order-detail-card {
        background: #ffffff;
        border: 1.5px solid var(--gt-border);
        border-radius: 16px;
        padding: 24px;
        box-shadow: var(--gt-shadow);
        box-sizing: border-box;
    }

    .order-detail-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1.5px solid var(--gt-border);
    }

    .order-detail-header i {
        color: var(--gt-primary);
        width: 20px;
        height: 20px;
    }

    .order-detail-title {
        font-size: 1rem;
        font-weight: 800;
        color: var(--gt-primary);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .info-table {
        width: 100%;
        border-collapse: collapse;
    }

    .info-table tr {
        border-bottom: 1px solid rgba(215, 166, 74, 0.15);
    }

    .info-table tr:last-child {
        border-bottom: none;
    }

    .info-table th {
        width: 38%;
        padding: 12px 8px;
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--gt-text-muted);
        text-align: left;
    }

    .info-table td {
        padding: 12px 8px;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--gt-text);
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
    }

    .status-badge-delivered { background: #ecfdf5; color: #047857; border: 1px solid rgba(16, 185, 129, 0.2); }
    .status-badge-processing { background: #fffbeb; color: #b45309; border: 1px solid rgba(245, 158, 11, 0.2); }
    .status-badge-shipped { background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(59, 130, 246, 0.2); }
    .status-badge-pending { background: #f3f4f6; color: #4b5563; border: 1px solid rgba(107, 114, 128, 0.2); }
    .status-badge-cancelled { background: #fef2f2; color: #b91c1c; border: 1px solid rgba(239, 68, 68, 0.2); }

    .item-thumb {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid var(--gt-border);
        background: #fffcf8;
        flex-shrink: 0;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .items-table th {
        background: #fffaf3;
        padding: 12px 16px;
        font-size: 0.78rem;
        font-weight: 800;
        color: var(--gt-primary);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1.5px solid var(--gt-border);
        text-align: left;
    }

    .items-table td {
        padding: 14px 16px;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--gt-text);
        border-bottom: 1px solid rgba(215, 166, 74, 0.15);
        vertical-align: middle;
    }

    .items-table tr:last-child td {
        border-bottom: none;
    }

    .items-table tfoot td {
        padding: 12px 16px;
        font-size: 0.9rem;
    }

    .gt-btn-outline {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1.5px solid var(--gt-border, #e2e8f0) !important;
        border-radius: 10px !important;
        padding: 0 16px !important;
        height: 38px !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important;
        box-sizing: border-box !important;
        line-height: 1 !important;
    }

    .gt-btn-outline:hover {
        background: #f8fafc !important;
        border-color: var(--gt-primary, #00969a) !important;
        color: var(--gt-primary, #00969a) !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0, 150, 154, 0.12) !important;
    }

    .gt-btn-primary {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        background: var(--gt-primary, #00969a) !important;
        color: #ffffff !important;
        border: 1.5px solid var(--gt-primary, #00969a) !important;
        border-radius: 10px !important;
        padding: 0 16px !important;
        height: 38px !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 2px 4px rgba(0, 150, 154, 0.2) !important;
        box-sizing: border-box !important;
        line-height: 1 !important;
    }

    .gt-btn-primary:hover {
        background: #007d80 !important;
        border-color: #007d80 !important;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 150, 154, 0.3) !important;
    }

    .gt-btn-print {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        background: #0b1325 !important;
        color: #ffffff !important;
        border: 1.5px solid #0b1325 !important;
        border-radius: 10px !important;
        padding: 0 16px !important;
        height: 38px !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        text-decoration: none !important;
        box-shadow: 0 2px 4px rgba(11, 19, 37, 0.15) !important;
        box-sizing: border-box !important;
        line-height: 1 !important;
    }

    .gt-btn-print:hover {
        background: #152238 !important;
        border-color: #152238 !important;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(11, 19, 37, 0.25) !important;
    }

    .gt-btn-edit-address {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        background: rgba(0, 150, 154, 0.08) !important;
        color: var(--gt-primary, #00969a) !important;
        border: 1.5px solid rgba(0, 150, 154, 0.3) !important;
        border-radius: 8px !important;
        padding: 0 12px !important;
        height: 34px !important;
        font-size: 0.8rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        box-sizing: border-box !important;
        line-height: 1 !important;
    }

    .gt-btn-edit-address:hover {
        background: var(--gt-primary, #00969a) !important;
        color: #ffffff !important;
        border-color: var(--gt-primary, #00969a) !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(0, 150, 154, 0.25) !important;
    }

    .order-status-select {
        height: 38px !important;
        padding: 0 12px !important;
        background: #ffffff !important;
        border: 1.5px solid var(--gt-border, #e2e8f0) !important;
        border-radius: 10px !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        color: var(--gt-text, #0f172a) !important;
        outline: none !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        box-sizing: border-box !important;
    }

    .order-status-select:focus {
        border-color: var(--gt-primary, #00969a) !important;
        box-shadow: 0 0 0 3px rgba(0, 150, 154, 0.15) !important;
    }

    #printable-order-slip {
        display: none;
    }

    @media (max-width: 991px) {
        .order-details-grid {
            grid-template-columns: 1fr !important;
        }
    }

    @media print {
        @page {
            size: auto;
            margin: 0;
        }

        html, body {
            width: 72mm !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            font-family: Arial, 'DejaVu Sans', sans-serif !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body * {
            visibility: hidden !important;
        }

        #printable-order-slip, #printable-order-slip * {
            visibility: visible !important;
        }

        #printable-order-slip {
            display: block !important;
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 72mm !important;
            max-width: 72mm !important;
            margin: 0 !important;
            padding: 3mm 2.5mm !important;
            box-sizing: border-box !important;
            background: #ffffff !important;
            color: #000000 !important;
            font-family: Arial, 'DejaVu Sans', sans-serif !important;
        }

        .thermal-block {
            break-inside: avoid;
            page-break-inside: avoid;
        }
    }
</style>
@endpush

@section('content')

<!-- Header Bar -->
<x-admin-page-header title="Order Details">
    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
        <a href="{{ route('admin.orders') }}" class="gt-btn-outline">
            <i data-lucide="arrow-left" style="width:16px; height:16px;"></i>
            Back to Orders
        </a>
        <button type="button" onclick="window.print()" class="gt-btn-print">
            <i data-lucide="printer" style="width:16px; height:16px;"></i>
            Print Order Slip
        </button>
        <a href="{{ route('admin.order.print-images', $order->id) }}" target="_blank" class="gt-btn-print" style="background: #0d9488 !important; border-color: #0d9488 !important;">
            <i data-lucide="image" style="width:16px; height:16px;"></i>
            Print Order Slip with Images
        </a>
        <form action="{{ route('admin.order.update-status', $order->id) }}" method="POST" style="display:inline-flex;align-items:center;gap:8px;margin:0;">
            @csrf
            <select name="status" class="order-status-select">
                <option value="pending" {{ in_array($order->status, ['pending', 'awaiting_payment']) ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ in_array($order->status, ['paid', 'processing']) ? 'selected' : '' }}>Processing</option>
                <option value="shipped" {{ in_array($order->status, ['shipped', 'out_for_delivery']) ? 'selected' : '' }}>Shipped</option>
                <option value="completed" {{ in_array($order->status, ['completed', 'delivered']) ? 'selected' : '' }}>Delivered</option>
                <option value="rejected" {{ in_array($order->status, ['rejected', 'cancelled']) ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="gt-btn-primary">
                <i data-lucide="save" style="width:16px; height:16px;"></i>
                Update Status
            </button>
        </form>
    </div>
</x-admin-page-header>

<!-- Breadcrumb bar -->
<div style="margin-bottom: 24px; font-size: 0.85rem; color: var(--gt-text-muted); font-weight: 600; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
    <a href="{{ route('admin.dashboard') }}" style="color: var(--gt-text-muted); text-decoration: none;">Dashboard</a>
    <i data-lucide="chevron-right" style="width: 14px; height: 14px;"></i>
    <a href="{{ route('admin.orders') }}" style="color: var(--gt-text-muted); text-decoration: none;">Orders</a>
    <i data-lucide="chevron-right" style="width: 14px; height: 14px;"></i>
    <span style="color: var(--gt-primary); font-weight: 700;">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
</div>

<!-- 2-Column Grid: Order Info & Customer Info -->
<div class="order-details-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 28px;">

    <!-- Left Card: Order Information -->
    <div class="order-detail-card">
        <div class="order-detail-header">
            <i data-lucide="shopping-bag"></i>
            <span class="order-detail-title">Order Information</span>
        </div>
        <table class="info-table">
            <tr>
                <th>Order ID</th>
                <td style="font-weight: 800; color: var(--gt-primary);">#BT-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <th>Order Date</th>
                <td>{{ optional($order->created_at)->format('M d, Y h:i A') ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    @if(in_array($order->status, ['completed', 'delivered']))
                        <span class="status-badge status-badge-delivered">Delivered</span>
                    @elseif(in_array($order->status, ['paid', 'processing']))
                        <span class="status-badge status-badge-processing">Processing</span>
                    @elseif(in_array($order->status, ['shipped', 'out_for_delivery']))
                        <span class="status-badge status-badge-shipped">Shipped</span>
                    @elseif(in_array($order->status, ['rejected', 'cancelled']))
                        <span class="status-badge status-badge-cancelled">Cancelled</span>
                    @else
                        <span class="status-badge status-badge-pending">{{ ucfirst($order->status) }}</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Payment Method</th>
                <td>
                    @php
                        $pm = strtolower((string)($order->payment_method ?? 'cod'));
                        if (in_array($pm, ['cash', 'cod'])) {
                            $pmLabel = 'Cash on Delivery';
                        } elseif ($pm === 'jazzcash') {
                            $pmLabel = 'JazzCash';
                        } elseif ($pm === 'easypaisa') {
                            $pmLabel = 'Easypaisa';
                        } elseif (in_array($pm, ['bank', 'banktransfer'])) {
                            $pmLabel = 'Bank Transfer';
                        } elseif (in_array($pm, ['card', 'stripe'])) {
                            $pmLabel = 'Credit / Debit Card';
                        } else {
                            $pmLabel = ucfirst((string)($order->payment_method ?? 'COD'));
                        }
                    @endphp
                    <span style="font-weight: 700; color: var(--gt-primary);">{{ $pmLabel }}</span>
                </td>
            </tr>
            @php
                $billing = is_array($billingAddress) ? $billingAddress : [];
                $subtotalVal = (float)($order->total ?? 0);
                $discountVal = (float)($order->discount ?? 0);
                $shippingVal = (float) ($billing['shipping_cost'] ?? $order->shipping_cost ?? max(0, (float)($order->final_total ?? $subtotalVal) - ($subtotalVal - $discountVal)));
                $finalTotalVal = (float)($order->final_total ?? ($subtotalVal - $discountVal + $shippingVal));
            @endphp
            <tr>
                <th>Subtotal</th>
                <td>PKR {{ number_format($subtotalVal, 2) }}</td>
            </tr>
            <tr>
                <th>Shipping Charges</th>
                <td>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <span style="font-weight: 700; color: var(--gt-text);">PKR {{ number_format($shippingVal, 2) }}</span>
                        <button type="button" onclick="openEditShippingModal()" class="gt-btn-edit-address" style="height: 28px; padding: 0 10px; font-size: 0.75rem;">
                            <i data-lucide="edit-3" style="width: 12px; height: 12px;"></i>
                            Edit Charges
                        </button>
                    </div>
                </td>
            </tr>
            @if($discountVal > 0)
            <tr>
                <th>Discount</th>
                <td style="color: var(--gt-danger); font-weight: 700;">- PKR {{ number_format($discountVal, 2) }}</td>
            </tr>
            @endif
            @if(!empty($order->coupon_code))
            <tr>
                <th>Coupon Used</th>
                <td style="color: var(--gt-primary); font-weight: 700;">{{ $order->coupon_code }}</td>
            </tr>
            @endif
            <tr>
                <th>Total Amount</th>
                <td style="font-size: 1.1rem; font-weight: 800; color: var(--gt-primary);">
                    PKR {{ number_format($finalTotalVal, 2) }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Right Card: Customer Information -->
    <div class="order-detail-card">
        <div class="order-detail-header" style="justify-content: space-between;">
            <div style="display:flex;align-items:center;gap:10px;">
                <i data-lucide="user"></i>
                <span class="order-detail-title">Customer Information</span>
            </div>
            <button type="button" onclick="openEditAddressModal()" class="gt-btn-edit-address">
                <i data-lucide="edit-3" style="width: 14px; height: 14px;"></i>
                Edit Address
            </button>
        </div>
        <table class="info-table">
            @php
                $billing = is_array($billingAddress) ? $billingAddress : [];
                $firstName = $billing['first_name'] ?? $billing['name'] ?? '';
                $lastName = $billing['last_name'] ?? '';
                $fullName = trim($firstName . ' ' . $lastName);
                $custName = !empty($fullName) ? $fullName : (optional($order->user)->name ?? 'Guest Customer');
                $custEmail = $billing['email'] ?? optional($order->user)->email ?? 'N/A';
                $custPhone = $billing['phone'] ?? optional($order->user)->phone ?? 'N/A';
            @endphp
            <tr>
                <th>Customer Name</th>
                <td style="font-weight: 700; color: var(--gt-text);">{{ $custName }}</td>
            </tr>
            <tr>
                <th>Email Address</th>
                <td>{{ $custEmail }}</td>
            </tr>
            <tr>
                <th>Phone Number</th>
                <td>{{ $custPhone }}</td>
            </tr>
            <tr>
                <th>Shipping Address</th>
                <td>{{ $billing['address'] ?? $billing['shipping_address'] ?? $billing['address_line_1'] ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>City</th>
                <td>{{ $billing['city'] ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>State / Region</th>
                <td>{{ $billing['state'] ?? $billing['region'] ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Country</th>
                <td>{{ $billing['country'] ?? 'Pakistan' }}</td>
            </tr>
            <tr>
                <th>Postal Code</th>
                <td>{{ $billing['postal_code'] ?? $billing['zip'] ?? $billing['zip_code'] ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

</div>

<!-- Full-Width Card: Ordered Items -->
<div class="order-detail-card" style="margin-bottom: 30px;">
    <div class="order-detail-header">
        <i data-lucide="package"></i>
        <span class="order-detail-title">Ordered Items</span>
    </div>

    <div class="table-responsive">
        <table class="items-table">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th>Product</th>
                    <th width="12%" style="text-align: center;">Quantity</th>
                    <th width="18%" style="text-align: right;">Unit Price</th>
                    <th width="18%" style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px;">
                                @if(!empty($item['image']))
                                    <img src="{{ asset($item['image']) }}"
                                         alt="{{ $item['name'] }}"
                                         class="item-thumb"
                                         onerror="this.src='{{ asset('bawanytraders/assets/baby_lotion.png') }}'">
                                @else
                                    <div class="item-thumb" style="display:flex;align-items:center;justify-content:center;">
                                        <i data-lucide="package" style="width:20px;height:20px;color:var(--gt-text-muted);"></i>
                                    </div>
                                @endif
                                <span style="font-weight: 700; color: var(--gt-text);">{{ $item['name'] }}</span>
                            </div>
                        </td>
                        <td style="text-align: center; font-weight: 700;">{{ $item['quantity'] }}</td>
                        <td style="text-align: right;">PKR {{ number_format($item['price'], 2) }}</td>
                        <td style="text-align: right; font-weight: 700; color: var(--gt-primary);">
                            PKR {{ number_format($item['total'] ?? ($item['price'] * $item['quantity']), 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: var(--gt-text-muted);">No items found in this order</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: 700; color: var(--gt-text-muted);">Subtotal:</td>
                    <td style="text-align: right; font-weight: 700; color: var(--gt-text);">PKR {{ number_format($subtotalVal, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: 700; color: var(--gt-text-muted);">Shipping Charges:</td>
                    <td style="text-align: right; font-weight: 700; color: var(--gt-text);">PKR {{ number_format($shippingVal, 2) }}</td>
                </tr>
                @if($discountVal > 0)
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: 700; color: var(--gt-text-muted);">Discount:</td>
                    <td style="text-align: right; font-weight: 700; color: var(--gt-danger);">- PKR {{ number_format($discountVal, 2) }}</td>
                </tr>
                @endif
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: 800; font-size: 1rem; color: var(--gt-primary);">Total Amount:</td>
                    <td style="text-align: right; font-weight: 800; font-size: 1.1rem; color: var(--gt-primary);">
                        PKR {{ number_format($finalTotalVal, 2) }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Hidden Printable Order Slip Layout (Star TSP100 72mm Thermal Printer) -->
<div id="printable-order-slip">
    <div style="width: 100%; box-sizing: border-box; font-family: Arial, 'DejaVu Sans', sans-serif; color: #000000; background: #ffffff; line-height: 1.3;">
        
        <!-- Header Section -->
        <div class="thermal-block" style="text-align: center; border-bottom: 1px dashed #000000; padding-bottom: 6px; margin-bottom: 6px;">
            <h1 style="margin: 0; font-size: 16px; font-weight: 800; color: #000000; letter-spacing: 0.5px; text-transform: uppercase;">NEW GENERATION</h1>
            <div style="font-size: 11px; font-weight: 700; margin-top: 2px; color: #000000; text-transform: uppercase;">ORDER SLIP</div>
            <div style="font-size: 9.5px; font-weight: 700; margin-top: 4px; color: #000000;">#BT-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
            <div style="font-size: 8.5px; color: #111111; margin-top: 1px;">Date: {{ optional($order->created_at)->format('d M, Y h:i A') ?? 'N/A' }}</div>
        </div>

        <!-- Customer & Shipping Section (Stacked Vertically) -->
        <div class="thermal-block" style="border-bottom: 1px dashed #000000; padding-bottom: 6px; margin-bottom: 6px;">
            <div style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; margin-bottom: 3px; color: #000000; border-bottom: 1px solid #000000; padding-bottom: 2px;">CUSTOMER & SHIPPING</div>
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

        <!-- Items Table Section (Product Images Hidden) -->
        <div class="thermal-block" style="border-bottom: 1px dashed #000000; padding-bottom: 6px; margin-bottom: 6px;">
            <div style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; margin-bottom: 4px; color: #000000;">ORDER ITEMS</div>
            <table style="width: 100%; border-collapse: collapse; font-size: 8.5px; table-layout: fixed;">
                <thead>
                    <tr style="border-bottom: 1px solid #000000; text-align: left;">
                        <th style="padding: 2px 0; font-size: 8.5px; font-weight: 700; text-align: left; width: 55%;">Product</th>
                        <th style="padding: 2px 0; font-size: 8.5px; font-weight: 700; text-align: center; width: 12%;">Qty</th>
                        <th style="padding: 2px 0; font-size: 8.5px; font-weight: 700; text-align: right; width: 33%;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $idx => $item)
                    <tr style="border-bottom: 1px dotted #aaaaaa;">
                        <td style="padding: 3px 0; vertical-align: top; word-break: break-word; overflow-wrap: break-word; padding-right: 4px;">
                            <div style="font-weight: 700; color: #000000;">{{ $item['name'] }}</div>
                            <div style="font-size: 7.5px; color: #333333;">Unit: PKR {{ number_format($item['price'], 2) }}</div>
                        </td>
                        <td style="padding: 3px 0; text-align: center; vertical-align: top; font-weight: 700;">{{ $item['quantity'] }}</td>
                        <td style="padding: 3px 0; text-align: right; vertical-align: top; font-weight: 700; color: #000000;">PKR {{ number_format($item['total'] ?? ($item['price'] * $item['quantity']), 2) }}</td>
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
</div>

<!-- Edit Shipping Address Modal -->
<div id="editAddressModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #ffffff; width: 100%; max-width: 520px; border-radius: 16px; border: 1.5px solid var(--gt-border); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); overflow: hidden;">
        <!-- Modal Header -->
        <div style="padding: 16px 20px; border-bottom: 1.5px solid var(--gt-border); display: flex; align-items: center; justify-content: space-between; background: #fffcf8;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(0, 150, 154, 0.12); display: flex; align-items: center; justify-content: center; color: var(--gt-primary);">
                    <i data-lucide="map-pin" style="width: 18px; height: 18px;"></i>
                </div>
                <h3 style="margin: 0; font-size: 1rem; font-weight: 800; color: var(--gt-primary);">Edit Shipping Address</h3>
            </div>
            <button type="button" onclick="closeEditAddressModal()" style="background: none; border: none; color: var(--gt-text-muted); cursor: pointer; padding: 4px; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="x" style="width: 20px; height: 20px;"></i>
            </button>
        </div>

        <!-- Modal Body Form -->
        <form action="{{ route('admin.order.update-address', $order->id) }}" method="POST" style="padding: 20px;">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <!-- Shipping Address -->
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--gt-text); margin-bottom: 6px;">
                        Shipping Address <span style="color: #dc2626;">*</span>
                    </label>
                    <textarea name="address" rows="3" required style="width: 100%; padding: 10px 14px; border-radius: 10px; border: 1.5px solid var(--gt-border); font-size: 0.88rem; font-weight: 600; color: var(--gt-text); font-family: inherit; box-sizing: border-box; resize: vertical; outline: none;" placeholder="House #, Street #, Area...">{{ $billing['address'] ?? $billing['shipping_address'] ?? $billing['address_line_1'] ?? '' }}</textarea>
                </div>

                <!-- Grid: City & State -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--gt-text); margin-bottom: 6px;">City</label>
                        <input type="text" name="city" value="{{ $billing['city'] ?? '' }}" style="width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1.5px solid var(--gt-border); font-size: 0.88rem; font-weight: 600; color: var(--gt-text); box-sizing: border-box; outline: none;" placeholder="e.g. Karachi">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--gt-text); margin-bottom: 6px;">State / Region</label>
                        <input type="text" name="state" value="{{ $billing['state'] ?? $billing['region'] ?? '' }}" style="width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1.5px solid var(--gt-border); font-size: 0.88rem; font-weight: 600; color: var(--gt-text); box-sizing: border-box; outline: none;" placeholder="e.g. Sindh">
                    </div>
                </div>

                <!-- Grid: Country & Postal Code -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--gt-text); margin-bottom: 6px;">Country</label>
                        <input type="text" name="country" value="{{ $billing['country'] ?? 'Pakistan' }}" style="width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1.5px solid var(--gt-border); font-size: 0.88rem; font-weight: 600; color: var(--gt-text); box-sizing: border-box; outline: none;" placeholder="e.g. Pakistan">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--gt-text); margin-bottom: 6px;">Postal Code</label>
                        <input type="text" name="postal_code" value="{{ $billing['postal_code'] ?? $billing['zip'] ?? $billing['zip_code'] ?? '' }}" style="width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1.5px solid var(--gt-border); font-size: 0.88rem; font-weight: 600; color: var(--gt-text); box-sizing: border-box; outline: none;" placeholder="e.g. 79500">
                    </div>
                </div>

                <!-- Phone Number -->
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--gt-text); margin-bottom: 6px;">Phone Number</label>
                    <input type="text" name="phone" value="{{ $custPhone !== 'N/A' ? $custPhone : '' }}" style="width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1.5px solid var(--gt-border); font-size: 0.88rem; font-weight: 600; color: var(--gt-text); box-sizing: border-box; outline: none;" placeholder="03xx-xxxxxxx">
                </div>
            </div>

            <!-- Modal Footer Buttons -->
            <div style="margin-top: 20px; padding-top: 14px; border-top: 1.5px solid var(--gt-border); display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeEditAddressModal()" class="gt-btn-outline" style="height: 38px;">Cancel</button>
                <button type="submit" class="gt-btn-primary" style="height: 38px;">
                    <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                    Save Address
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Shipping Charges Modal -->
<div id="editShippingModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #ffffff; width: 100%; max-width: 440px; border-radius: 16px; border: 1.5px solid var(--gt-border); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); overflow: hidden;">
        <!-- Modal Header -->
        <div style="padding: 16px 20px; border-bottom: 1.5px solid var(--gt-border); display: flex; align-items: center; justify-content: space-between; background: #fffcf8;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(0, 150, 154, 0.12); display: flex; align-items: center; justify-content: center; color: var(--gt-primary);">
                    <i data-lucide="truck" style="width: 18px; height: 18px;"></i>
                </div>
                <h3 style="margin: 0; font-size: 1rem; font-weight: 800; color: var(--gt-primary);">Edit Shipping Charges</h3>
            </div>
            <button type="button" onclick="closeEditShippingModal()" style="background: none; border: none; color: var(--gt-text-muted); cursor: pointer; padding: 4px; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="x" style="width: 20px; height: 20px;"></i>
            </button>
        </div>

        <!-- Modal Body Form -->
        <form action="{{ route('admin.order.update-shipping', $order->id) }}" method="POST" id="editShippingForm" style="padding: 20px;">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <!-- Current Shipping Charges (read-only) -->
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--gt-text-muted); margin-bottom: 6px;">
                        Current Shipping Charges
                    </label>
                    <input type="text" readonly value="PKR {{ number_format($shippingVal, 2) }}" style="width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1.5px solid var(--gt-border); background: #f8fafc; font-size: 0.88rem; font-weight: 700; color: var(--gt-text-muted); box-sizing: border-box; outline: none; cursor: not-allowed;">
                </div>

                <!-- New Shipping Charges (editable numeric) -->
                <div>
                    <label for="shippingChargesInput" style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--gt-text); margin-bottom: 6px;">
                        New Shipping Charges (PKR) <span style="color: #dc2626;">*</span>
                    </label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.85rem; font-weight: 700; color: var(--gt-text-muted); pointer-events: none;">PKR</span>
                        <input type="number" step="0.01" min="0" max="999999.99" name="shipping_charges" id="shippingChargesInput" required value="{{ number_format($shippingVal, 2, '.', '') }}" style="width: 100%; height: 38px; padding: 0 12px 0 48px; border-radius: 10px; border: 1.5px solid var(--gt-border); font-size: 0.88rem; font-weight: 700; color: var(--gt-text); box-sizing: border-box; outline: none;" placeholder="0.00">
                    </div>
                    <div id="shippingChargesError" style="display: none; color: #dc2626; font-size: 0.75rem; font-weight: 700; margin-top: 5px;"></div>
                </div>
            </div>

            <!-- Modal Footer Buttons -->
            <div style="margin-top: 20px; padding-top: 14px; border-top: 1.5px solid var(--gt-border); display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeEditShippingModal()" class="gt-btn-outline" style="height: 38px;">Cancel</button>
                <button type="submit" id="saveShippingBtn" class="gt-btn-primary" style="height: 38px;">
                    <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditAddressModal() {
        var modal = document.getElementById('editAddressModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            if (window.lucide) window.lucide.createIcons();
        }
    }
    function closeEditAddressModal() {
        var modal = document.getElementById('editAddressModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    function openEditShippingModal() {
        var modal = document.getElementById('editShippingModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            if (window.lucide) window.lucide.createIcons();
            var input = document.getElementById('shippingChargesInput');
            if (input) {
                input.focus();
                input.select();
            }
        }
    }
    function closeEditShippingModal() {
        var modal = document.getElementById('editShippingModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
            var err = document.getElementById('shippingChargesError');
            if (err) err.style.display = 'none';
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEditAddressModal();
            closeEditShippingModal();
        }
    });

    var shippingForm = document.getElementById('editShippingForm');
    if (shippingForm) {
        shippingForm.addEventListener('submit', function(e) {
            var input = document.getElementById('shippingChargesInput');
            var err = document.getElementById('shippingChargesError');
            var val = parseFloat(input ? input.value : '');
            if (isNaN(val) || val < 0) {
                e.preventDefault();
                if (err) {
                    err.textContent = 'Please enter a valid non-negative shipping amount.';
                    err.style.display = 'block';
                }
                return;
            }
            var btn = document.getElementById('saveShippingBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i data-lucide="loader" class="animate-spin" style="width: 16px; height: 16px;"></i> Saving...';
            }
        });
    }
</script>

@endsection

