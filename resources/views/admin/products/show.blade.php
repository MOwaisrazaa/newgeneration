@extends('admin.bawany-layout')

@section('title', 'Admin Dashboard - View Product')

@section('content')
<style>
    .product-show-container {
        width: 100%;
        box-sizing: border-box;
    }

    .gt-card {
        background: #ffffff;
        border: 1.5px solid var(--gt-border);
        border-radius: 20px;
        padding: 28px;
        box-shadow: var(--gt-shadow);
        box-sizing: border-box;
        margin-bottom: 24px;
    }

    .product-show-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 28px;
    }

    .product-img-card {
        background: #fffdf9;
        border: 1.5px solid var(--gt-border);
        border-radius: 16px;
        padding: 16px;
        text-align: center;
    }

    .product-main-img {
        width: 100%;
        max-height: 320px;
        object-fit: contain;
        border-radius: 12px;
        background: #ffffff;
    }

    .info-group {
        margin-bottom: 18px;
    }

    .info-label {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--gt-text-muted);
        margin-bottom: 4px;
        display: block;
    }

    .info-val {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--gt-text);
    }

    .price-badge {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--gt-primary);
    }

    .sale-price-badge {
        font-size: 1.25rem;
        font-weight: 800;
        color: #dc2626;
        margin-right: 8px;
    }

    .old-price-badge {
        font-size: 0.95rem;
        text-decoration: line-through;
        color: var(--gt-text-muted);
    }

    .meta-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .badge-active { background: #def7ec; color: #03543f; }
    .badge-draft { background: #f3f4f6; color: #374151; }
    .badge-inactive { background: #fde8e8; color: #9b1c1c; }

    .badge-stock-in { background: #e1f5fe; color: #0288d1; }
    .badge-stock-low { background: #fef3c7; color: #d97706; }
    .badge-stock-out { background: #fee2e2; color: #dc2626; }

    .color-swatch-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        border: 1.5px solid var(--gt-border);
        background: #ffffff;
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--gt-text);
    }

    .color-dot-swatch {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
    }

    /* Bawany Traders Official Admin Button Styles */
    .gt-btn-primary {
        background: var(--gt-primary, #00969a) !important;
        color: #FFFFFF !important;
        border: 1.5px solid var(--gt-primary, #00969a) !important;
        border-radius: 10px !important;
        padding: 0 18px !important;
        min-height: 40px !important;
        font-size: 0.85rem !important;
        font-weight: 700 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        cursor: pointer !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 2px 8px rgba(0, 150, 154, 0.25) !important;
    }

    .gt-btn-primary:hover {
        background: #007d80 !important;
        border-color: #007d80 !important;
        color: #FFFFFF !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(0, 125, 128, 0.35) !important;
    }

    .gt-btn-outline {
        background: #FFFFFF !important;
        color: #475569 !important;
        border: 1.5px solid var(--gt-border, #e2e8f0) !important;
        border-radius: 10px !important;
        padding: 0 16px !important;
        min-height: 40px !important;
        font-size: 0.85rem !important;
        font-weight: 700 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        cursor: pointer !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        transition: all 0.2s ease !important;
    }

    .gt-btn-outline:hover {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
        color: #0f172a !important;
        transform: translateY(-1px);
    }

    @media (max-width: 900px) {
        .product-show-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<x-admin-page-header title="View Product Details">
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('admin.products') }}" class="gt-btn-outline">
            <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back to Products
        </a>
        <a href="{{ route('admin.products.edit', $product->id) }}" class="gt-btn-primary">
            <i data-lucide="edit" style="width:16px;height:16px;"></i> Edit Product
        </a>
    </div>
</x-admin-page-header>

<!-- Breadcrumb bar -->
<div style="margin-bottom: 20px; font-size: 0.8rem; color: var(--gt-text-muted); font-weight: 600; display: flex; align-items: center; gap: 6px;">
    <a href="{{ route('admin.dashboard') }}" style="color: var(--gt-text-muted); text-decoration: none;">Dashboard</a>
    <i data-lucide="chevron-right" style="width: 14px; height: 14px;"></i>
    <a href="{{ route('admin.products') }}" style="color: var(--gt-text-muted); text-decoration: none;">Products</a>
    <i data-lucide="chevron-right" style="width: 14px; height: 14px;"></i>
    <span style="color: var(--gt-primary); font-weight: 700;">View Product</span>
</div>

<div class="product-show-container">
    <div class="gt-card">
        <div class="product-show-grid">
            <!-- Left Column: Media & Quick Badges -->
            <div>
                <div class="product-img-card">
                    <img src="{{ $product->image_path ? asset($product->image_path) : asset('bawanytraders/assets/baby_products.png') }}"
                         alt="{{ $product->name }}"
                         class="product-main-img"
                         onerror="this.src='{{ asset('bawanytraders/assets/baby_products.png') }}'">
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:16px;justify-content:center;">
                    <!-- Status Badge -->
                    @if($product->status === 'active')
                        <span class="meta-badge badge-active"><i data-lucide="check-circle" style="width:14px;height:14px;"></i> Active</span>
                    @elseif($product->status === 'draft')
                        <span class="meta-badge badge-draft"><i data-lucide="file-text" style="width:14px;height:14px;"></i> Draft</span>
                    @else
                        <span class="meta-badge badge-inactive"><i data-lucide="x-circle" style="width:14px;height:14px;"></i> Inactive</span>
                    @endif

                    <!-- Stock Badge -->
                    @if($product->stock <= 0)
                        <span class="meta-badge badge-stock-out"><i data-lucide="alert-triangle" style="width:14px;height:14px;"></i> Out of Stock</span>
                    @elseif($product->stock <= $product->low_stock_threshold)
                        <span class="meta-badge badge-stock-low"><i data-lucide="alert-circle" style="width:14px;height:14px;"></i> Low Stock ({{ $product->stock }})</span>
                    @else
                        <span class="meta-badge badge-stock-in"><i data-lucide="box" style="width:14px;height:14px;"></i> In Stock ({{ $product->stock }})</span>
                    @endif

                    <!-- Featured Badge -->
                    @if($product->is_featured)
                        <span class="meta-badge" style="background:#fff3c4;color:#854d0e;"><i data-lucide="star" style="width:14px;height:14px;"></i> Featured</span>
                    @endif
                </div>
            </div>

            <!-- Right Column: Details & Specs -->
            <div>
                <h1 style="font-size:1.6rem;font-weight:800;color:var(--gt-text);margin:0 0 8px 0;">{{ $product->name }}</h1>
                
                <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;flex-wrap:wrap;">
                    <span style="font-size:0.85rem;color:var(--gt-text-muted);font-weight:600;">
                        Category: <strong style="color:var(--gt-primary);">{{ $product->category?->name ?? 'Uncategorized' }}</strong>
                    </span>
                    <span style="color:var(--gt-border);">|</span>
                    <span style="font-size:0.85rem;color:var(--gt-text-muted);font-weight:600;">
                        SKU: <strong>{{ $product->sku ?? 'N/A' }}</strong>
                    </span>
                </div>

                <!-- Price Block -->
                <div class="info-group" style="background:#fffdf9;padding:16px;border-radius:12px;border:1.5px solid var(--gt-border);">
                    <span class="info-label">Pricing Details</span>
                    <div style="display:flex;align-items:baseline;gap:12px;">
                        @if($product->sale_price)
                            <span class="sale-price-badge">PKR {{ number_format($product->sale_price) }}</span>
                            <span class="old-price-badge">PKR {{ number_format($product->weekly_price) }}</span>
                            <span style="font-size:0.75rem;font-weight:800;color:#dc2626;background:#fee2e2;padding:2px 8px;border-radius:12px;">ON SALE</span>
                        @else
                            <span class="price-badge">PKR {{ number_format($product->weekly_price) }}</span>
                        @endif
                    </div>
                    @if($product->cost_price)
                        <div style="font-size:0.8rem;color:var(--gt-text-muted);margin-top:6px;">
                            Cost Price: PKR {{ number_format($product->cost_price) }}
                        </div>
                    @endif
                </div>

                <!-- Configured Product Colors -->
                @php
                    $colors = $product->colors ?? [];
                @endphp
                @if(!empty($colors) && is_array($colors) && count($colors) > 0)
                    <div class="info-group">
                        <span class="info-label">Configured Colors ({{ count($colors) }})</span>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:6px;">
                            @foreach($colors as $col)
                                @php
                                    $cName = is_array($col) ? ($col['name'] ?? 'Color') : (string)$col;
                                    $cCode = is_array($col) ? ($col['code'] ?? '#111111') : '#111111';
                                    $isWhite = strtolower(trim($cName)) === 'white' || strtolower(trim($cCode)) === '#ffffff' || strtolower(trim($cCode)) === '#fff';
                                @endphp
                                <span class="color-swatch-pill">
                                    <span class="color-dot-swatch" style="background-color: {{ $cCode }}; {{ $isWhite ? 'border: 1.5px solid #d1d5db;' : '' }}"></span>
                                    <span>{{ $cName }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Short Description -->
                @if($product->description)
                    <div class="info-group">
                        <span class="info-label">Short Description</span>
                        <div class="info-val" style="line-height:1.6;font-size:0.9rem;">
                            {{ $product->description }}
                        </div>
                    </div>
                @endif

                <!-- Detailed Description -->
                @if($product->long_description)
                    <div class="info-group" style="margin-top:20px;">
                        <span class="info-label">Detailed Product Description</span>
                        <div class="info-val" style="line-height:1.7;font-size:0.9rem;background:#ffffff;padding:16px;border-radius:12px;border:1.5px solid var(--gt-border);">
                            {!! $product->long_description !!}
                        </div>
                    </div>
                @endif

                <!-- Video Link -->
                @if($product->intro_video_url)
                    <div class="info-group">
                        <span class="info-label">Product Video URL</span>
                        <a href="{{ $product->intro_video_url }}" target="_blank" rel="noopener noreferrer" style="color:var(--gt-primary);font-weight:700;font-size:0.88rem;word-break:break-all;">
                            <i data-lucide="video" style="width:16px;height:16px;vertical-align:middle;margin-right:4px;"></i> {{ $product->intro_video_url }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
