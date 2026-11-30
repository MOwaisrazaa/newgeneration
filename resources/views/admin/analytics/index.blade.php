@extends('admin.newgeneration-layout')

@section('title', 'Admin Dashboard - Traffic Analytics')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .analytics-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
        width: 100%;
        box-sizing: border-box;
    }

    .analytics-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        min-width: 0;
        box-sizing: border-box;
    }

    .analytics-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #f0fdfa;
        color: #0d9488;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .analytics-stat-icon i {
        width: 22px;
        height: 22px;
    }

    .analytics-stat-title {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .analytics-stat-value {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }

    .analytics-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        min-width: 0;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        overflow: hidden;
    }

    .analytics-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
        gap: 10px;
        flex-wrap: wrap;
    }

    .analytics-card-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .analytics-card-title i {
        width: 18px;
        height: 18px;
        color: #0d9488;
        flex-shrink: 0;
    }

    .analytics-grid-2 {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
        width: 100%;
        box-sizing: border-box;
    }

    .analytics-grid-equal {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
        width: 100%;
        box-sizing: border-box;
    }

    .analytics-grid-2 > div,
    .analytics-grid-equal > div {
        min-width: 0;
    }

    .source-bar-wrapper {
        margin-bottom: 12px;
        width: 100%;
        box-sizing: border-box;
    }

    .source-bar-label {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 4px;
        gap: 8px;
    }

    .source-bar-bg {
        height: 8px;
        background: #f1f5f9;
        border-radius: 4px;
        overflow: hidden;
        width: 100%;
    }

    .source-bar-fill {
        height: 100%;
        background: #0d9488;
        border-radius: 4px;
        transition: width 0.3s ease;
    }

    .table-analytics-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        display: block;
        margin: 0;
    }

    .table-analytics {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .table-analytics th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 10px;
        letter-spacing: 0.5px;
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        white-space: nowrap;
    }

    .table-analytics td {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        vertical-align: middle;
    }

    .table-analytics tr:last-child td {
        border-bottom: none;
    }

    .chart-container-line {
        height: 280px;
        position: relative;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow: hidden;
    }

    .chart-container-doughnut {
        height: 200px;
        position: relative;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow: hidden;
    }

    .empty-analytics-state {
        text-align: center;
        padding: 30px 15px;
        color: #94a3b8;
    }

    .empty-analytics-state i {
        width: 32px;
        height: 32px;
        margin-bottom: 8px;
        color: #cbd5e1;
    }

    .filter-select-btn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
        color: #0f172a;
        outline: none;
        cursor: pointer;
    }

    .filter-select-btn:focus {
        border-color: #0d9488;
    }

    .custom-date-popover {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 16px;
        width: 280px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        z-index: 1000;
        box-sizing: border-box;
    }

    .custom-date-input {
        width: 100%;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 7px 10px;
        font-size: 12px;
        font-weight: 600;
        color: #0f172a;
        outline: none;
        box-sizing: border-box;
        font-family: inherit;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .custom-date-input:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 2px rgba(13, 148, 136, 0.15);
    }

    .custom-date-btn-cancel {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .custom-date-btn-cancel:hover {
        background: #f8fafc;
        color: #0f172a;
        border-color: #94a3b8;
    }

    .custom-date-btn-apply {
        background: #0d9488;
        border: 1px solid #0d9488;
        border-radius: 6px;
        padding: 6px 16px;
        font-size: 12px;
        font-weight: 700;
        color: #ffffff;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .custom-date-btn-apply:hover {
        background: #0f766e;
        border-color: #0f766e;
    }

    .custom-date-active-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f0fdfa;
        border: 1px solid #ccfbf1;
        color: #0d9488;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .custom-date-active-chip:hover {
        background: #ccfbf1;
    }

    @media (max-width: 1024px) {
        .analytics-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .analytics-grid-2, .analytics-grid-equal {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767px) {
        .analytics-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 16px;
        }

        .analytics-stat-card {
            padding: 12px 10px;
            gap: 8px;
            border-radius: 10px;
        }

        .analytics-stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
        }

        .analytics-stat-icon i {
            width: 18px;
            height: 18px;
        }

        .analytics-stat-title {
            font-size: 9.5px;
            margin-bottom: 2px;
        }

        .analytics-stat-value {
            font-size: 17px;
        }

        .analytics-card {
            padding: 14px 12px;
            margin-bottom: 16px;
            border-radius: 10px;
        }

        .analytics-card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
            margin-bottom: 12px;
            padding-bottom: 10px;
        }

        .analytics-card-title {
            font-size: 14px;
        }

        .chart-container-line {
            height: 230px;
        }

        .chart-container-doughnut {
            height: 170px;
            max-width: 190px;
            margin: 0 auto;
        }

        .device-legend-wrapper {
            flex-wrap: wrap;
            gap: 8px 12px !important;
            font-size: 11px !important;
        }

        .table-analytics th {
            padding: 8px 10px;
            font-size: 9px;
        }

        .table-analytics td {
            padding: 8px 10px;
            font-size: 11px;
        }

        .prod-name-cell {
            font-size: 11.5px !important;
            line-height: 1.35 !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            word-break: break-word;
        }

        .page-url-cell {
            max-width: 140px !important;
        }
    }

    @media (max-width: 480px) {
        .analytics-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }
    }
</style>

<x-admin-page-header title="Traffic Analytics">
    <div style="position: relative; display: flex; align-items: center; gap: 8px;">
        @if($period === 'custom')
            <button type="button" onclick="openCustomDateSelector()" class="custom-date-active-chip" title="Change custom date range">
                <i data-lucide="calendar" style="width:12px; height:12px;"></i>
                <span>{{ $startDate->format('M d') }} — {{ $endDate->format('M d') }}</span>
                <i data-lucide="pencil" style="width:10px; height:10px; margin-left:2px; opacity:0.8;"></i>
            </button>
        @endif

        <form method="GET" action="{{ route('admin.analytics.index') }}" id="periodFilterForm" style="display:flex; align-items:center; gap:8px; margin:0;">
            <select name="period" id="periodSelect" class="filter-select-btn" onchange="handlePeriodChange(this)">
                <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Today</option>
                <option value="7_days" {{ $period === '7_days' || $period === '7' ? 'selected' : '' }}>Last 7 Days</option>
                <option value="30_days" {{ $period === '30_days' || $period === '30' ? 'selected' : '' }}>Last 30 Days</option>
                <option value="90_days" {{ $period === '90_days' || $period === '90' ? 'selected' : '' }}>Last 90 Days</option>
                <option value="this_month" {{ $period === 'this_month' || $period === 'month' ? 'selected' : '' }}>This Month</option>
                <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Custom Date Range</option>
            </select>

            <!-- Custom Date Selector Popover -->
            <div id="customDatePopover" class="custom-date-popover" style="display: none;">
                <div style="font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                    <i data-lucide="calendar" style="width: 15px; height: 15px; color: #0d9488;"></i>
                    <span>Select Date Range</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div>
                        <label for="customStartDate" style="display: block; font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;">Start Date</label>
                        <input type="date" id="customStartDate" name="start_date" class="custom-date-input" value="{{ request('start_date', $startDate->format('Y-m-d')) }}">
                    </div>
                    <div>
                        <label for="customEndDate" style="display: block; font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;">End Date</label>
                        <input type="date" id="customEndDate" name="end_date" class="custom-date-input" value="{{ request('end_date', $endDate->format('Y-m-d')) }}">
                    </div>
                </div>
                <div id="customDateError" style="display: none; color: #ef4444; font-size: 11px; font-weight: 700; margin-top: 8px; line-height: 1.3;"></div>
                <div style="display: flex; justify-content: flex-end; align-items: center; gap: 8px; margin-top: 14px; padding-top: 10px; border-top: 1px solid #f1f5f9;">
                    <button type="button" class="custom-date-btn-cancel" onclick="cancelCustomDateSelector()">Cancel</button>
                    <button type="button" class="custom-date-btn-apply" onclick="applyCustomDateRange()">Apply</button>
                </div>
            </div>
        </form>
    </div>
</x-admin-page-header>

<!-- SECTION 1 — SUMMARY CARDS -->
<div class="analytics-stats-grid">
    <div class="analytics-stat-card">
        <div class="analytics-stat-icon">
            <i data-lucide="eye"></i>
        </div>
        <div>
            <div class="analytics-stat-title">Total Visits</div>
            <div class="analytics-stat-value">{{ number_format($totalVisits) }}</div>
        </div>
    </div>

    <div class="analytics-stat-card">
        <div class="analytics-stat-icon" style="background:#f0f9ff; color:#0284c7;">
            <i data-lucide="users"></i>
        </div>
        <div>
            <div class="analytics-stat-title">Unique Visitors</div>
            <div class="analytics-stat-value">{{ number_format($uniqueVisitors) }}</div>
        </div>
    </div>

    <div class="analytics-stat-card">
        <div class="analytics-stat-icon" style="background:#faf5ff; color:#9333ea;">
            <i data-lucide="file-text"></i>
        </div>
        <div>
            <div class="analytics-stat-title">Page Views</div>
            <div class="analytics-stat-value">{{ number_format($totalPageViews) }}</div>
        </div>
    </div>

    <div class="analytics-stat-card">
        <div class="analytics-stat-icon" style="background:#fff7ed; color:#ea580c;">
            <i data-lucide="shopping-bag"></i>
        </div>
        <div>
            <div class="analytics-stat-title">Product Views</div>
            <div class="analytics-stat-value">{{ number_format($productViews) }}</div>
        </div>
    </div>
</div>

<!-- SECTION 2 — DAILY TRAFFIC OVERVIEW & DEVICE BREAKDOWN -->
<div class="analytics-grid-2">
    <div class="analytics-card">
        <div class="analytics-card-header">
            <div class="analytics-card-title">
                <i data-lucide="trending-up"></i>
                Daily Traffic Overview
            </div>
            <div style="font-size:11px; color:#64748b; font-weight:600;">
                {{ $startDate->format('M d, Y') }} — {{ $endDate->format('M d, Y') }}
            </div>
        </div>
        <div class="chart-container-line">
            <canvas id="trafficOverviewChart"></canvas>
        </div>
    </div>

    <div class="analytics-card">
        <div class="analytics-card-header">
            <div class="analytics-card-title">
                <i data-lucide="smartphone"></i>
                Device Breakdown
            </div>
        </div>
        <div class="chart-container-doughnut">
            <canvas id="deviceChart"></canvas>
        </div>
        <div style="margin-top: 16px; display: flex; justify-content: center; gap: 16px; font-size: 12px; font-weight: 600;" class="device-legend-wrapper">
            @forelse($deviceStats as $dev)
                <span style="display:flex; align-items:center; gap:6px;">
                    <span style="width:10px; height:10px; border-radius:50%; background:{{ match(strtolower($dev->device_type)) { 'mobile' => '#0d9488', 'tablet' => '#3b82f6', default => '#6366f1' } }};"></span>
                    {{ ucfirst($dev->device_type) }} ({{ number_format($dev->total) }})
                </span>
            @empty
                <span style="color:#94a3b8;">No device data yet</span>
            @endforelse
        </div>
    </div>
</div>

<!-- SECTION 3 & 4 — TOP PAGES & MOST VIEWED PRODUCTS -->
<div class="analytics-grid-equal">
    <!-- Top Visited Pages -->
    <div class="analytics-card">
        <div class="analytics-card-header">
            <div class="analytics-card-title">
                <i data-lucide="compass"></i>
                Most Visited Pages
            </div>
        </div>
        <div class="table-analytics-wrapper">
            <table class="table-analytics">
                <thead>
                    <tr>
                        <th>Page URL</th>
                        <th style="text-align:right;">Views</th>
                        <th style="text-align:right;">Unique Visitors</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topPages as $page)
                        <tr>
                            <td class="page-url-cell" style="max-width:280px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="{{ $page->url }}">
                                {{ parse_url($page->url, PHP_URL_PATH) ?: '/' }}
                            </td>
                            <td style="text-align:right; font-weight:700;">{{ number_format($page->views) }}</td>
                            <td style="text-align:right; font-weight:600; color:#64748b;">{{ number_format($page->unique_views) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-analytics-state">
                                    <i data-lucide="inbox"></i>
                                    <div>No visits recorded for this period.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Most Viewed Products -->
    <div class="analytics-card">
        <div class="analytics-card-header">
            <div class="analytics-card-title">
                <i data-lucide="package"></i>
                Most Viewed Products
            </div>
        </div>
        <div class="table-analytics-wrapper">
            <table class="table-analytics">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th style="text-align:right;">Price</th>
                        <th style="text-align:right;">Views</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mostViewedProducts as $item)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:8px;">
                                    @if(!empty($item['product']->image_path))
                                        <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}" style="width:28px; height:28px; border-radius:4px; object-fit:cover; border:1px solid #e2e8f0; flex-shrink:0;" onerror="this.onerror=null; this.src='{{ asset('bawanytraders/assets/baby_products.png') }}';">
                                    @else
                                        <div style="width:28px; height:28px; border-radius:4px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; font-size:10px; font-weight:700; color:#64748b; flex-shrink:0;">PROD</div>
                                    @endif
                                    <strong class="prod-name-cell" style="color:#0f172a;">{{ $item['product']->name }}</strong>
                                </div>
                            </td>
                            <td style="text-align:right; font-weight:600; color:#64748b; white-space:nowrap;">PKR {{ number_format($item['product']->sale_price ?: $item['product']->weekly_price) }}</td>
                            <td style="text-align:right; font-weight:800; color:#0d9488;">{{ number_format($item['views']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-analytics-state">
                                    <i data-lucide="shopping-bag"></i>
                                    <div>No product views recorded yet.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SECTION 5 & 6 — TRAFFIC SOURCES & INTERNAL SEARCH TERMS -->
<div class="analytics-grid-equal">
    <!-- Traffic Sources -->
    <div class="analytics-card">
        <div class="analytics-card-header">
            <div class="analytics-card-title">
                <i data-lucide="globe"></i>
                Traffic Sources
            </div>
        </div>
        @php
            $grandTotalSources = array_sum($sourcesSummary) ?: 1;
        @endphp
        @foreach($sourcesSummary as $sourceName => $count)
            @php
                $pct = round(($count / $grandTotalSources) * 100, 1);
            @endphp
            <div class="source-bar-wrapper">
                <div class="source-bar-label">
                    <span>{{ $sourceName }}</span>
                    <span>{{ number_format($count) }} ({{ $pct }}%)</span>
                </div>
                <div class="source-bar-bg">
                    <div class="source-bar-fill" style="width: {{ $pct }}%;"></div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Internal Search Keywords -->
    <div class="analytics-card">
        <div class="analytics-card-header">
            <div class="analytics-card-title">
                <i data-lucide="search"></i>
                Internal Search Keywords
            </div>
        </div>
        <div class="table-analytics-wrapper">
            <table class="table-analytics">
                <thead>
                    <tr>
                        <th>Search Keyword</th>
                        <th style="text-align:center;">Count</th>
                        <th style="text-align:right;">Avg Results</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topSearches as $search)
                        <tr>
                            <td><strong style="color:#0f172a;">{{ $search->keyword }}</strong></td>
                            <td style="text-align:center; font-weight:700; color:#0d9488;">{{ number_format($search->search_count) }}</td>
                            <td style="text-align:right; font-weight:600; color:#64748b;">{{ (isset($search->avg_results) && is_numeric($search->avg_results)) ? number_format((float)$search->avg_results, 1) : 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-analytics-state">
                                    <i data-lucide="search"></i>
                                    <div>No internal search logs recorded yet.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SECTION 7 & 8 — BROWSERS & LOCATION DISTRIBUTION -->
<div class="analytics-grid-equal">
    <!-- Browser Breakdown -->
    <div class="analytics-card">
        <div class="analytics-card-header">
            <div class="analytics-card-title">
                <i data-lucide="layout"></i>
                Browser Breakdown
            </div>
        </div>
        <div class="table-analytics-wrapper">
            <table class="table-analytics">
                <thead>
                    <tr>
                        <th>Browser</th>
                        <th style="text-align:right;">Visits</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($browserStats as $br)
                        <tr>
                            <td><strong style="color:#0f172a;">{{ $br->browser ?: 'Unknown Browser' }}</strong></td>
                            <td style="text-align:right; font-weight:700;">{{ number_format($br->total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">
                                <div class="empty-analytics-state">
                                    <i data-lucide="monitor"></i>
                                    <div>No browser data recorded.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Country / Location Distribution -->
    <div class="analytics-card">
        <div class="analytics-card-header">
            <div class="analytics-card-title">
                <i data-lucide="map-pin"></i>
                Location Distribution
            </div>
        </div>
        <div class="table-analytics-wrapper">
            <table class="table-analytics">
                <thead>
                    <tr>
                        <th>Country / Region</th>
                        <th style="text-align:right;">Visits</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visitsByCountry as $loc)
                        <tr>
                            <td><strong style="color:#0f172a;">{{ $loc->country ?: 'Pakistan' }}</strong></td>
                            <td style="text-align:right; font-weight:700;">{{ number_format($loc->total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">
                                <div class="empty-analytics-state">
                                    <i data-lucide="map-pin"></i>
                                    <div>Location data not available yet.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Daily Traffic Line Chart
        var ctxOverview = document.getElementById("trafficOverviewChart");
        if (ctxOverview) {
            new Chart(ctxOverview, {
                type: 'line',
                data: {
                    labels: {!! json_encode($dailyVisitsRaw->pluck('date')) !!},
                    datasets: [
                        {
                            label: "Total Visits",
                            data: {!! json_encode($dailyVisitsRaw->pluck('total_visits')) !!},
                            borderColor: "#0d9488",
                            backgroundColor: "rgba(13, 148, 136, 0.08)",
                            fill: true,
                            tension: 0.3,
                            pointRadius: 4,
                            pointBackgroundColor: "#0d9488"
                        },
                        {
                            label: "Unique Visitors",
                            data: {!! json_encode($dailyVisitsRaw->pluck('unique_visitors')) !!},
                            borderColor: "#0284c7",
                            backgroundColor: "transparent",
                            borderDash: [4, 4],
                            fill: false,
                            tension: 0.3,
                            pointRadius: 3,
                            pointBackgroundColor: "#0284c7"
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, ticks: { precision: 0 } }
                    },
                    plugins: {
                        legend: { position: 'top' }
                    }
                }
            });
        }

        // Device Doughnut Chart
        var ctxDevice = document.getElementById("deviceChart");
        if (ctxDevice) {
            new Chart(ctxDevice, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($deviceStats->pluck('device_type')->map(fn($t) => ucfirst($t))) !!},
                    datasets: [{
                        data: {!! json_encode($deviceStats->pluck('total')) !!},
                        backgroundColor: ['#0d9488', '#3b82f6', '#6366f1', '#f59e0b'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    cutout: '75%'
                }
            });
        }
    });

    const activePeriod = "{{ $period }}";

    function handlePeriodChange(selectEl) {
        const val = selectEl.value;
        const popover = document.getElementById('customDatePopover');
        const errBox = document.getElementById('customDateError');

        if (val === 'custom') {
            if (errBox) errBox.style.display = 'none';
            if (popover) {
                popover.style.display = 'block';
                if (window.lucide) window.lucide.createIcons();
                const startInput = document.getElementById('customStartDate');
                if (startInput) startInput.focus();
            }
        } else {
            if (popover) popover.style.display = 'none';
            document.getElementById('periodFilterForm').submit();
        }
    }

    function openCustomDateSelector() {
        const popover = document.getElementById('customDatePopover');
        const errBox = document.getElementById('customDateError');
        if (errBox) errBox.style.display = 'none';
        if (popover) {
            popover.style.display = 'block';
            if (window.lucide) window.lucide.createIcons();
            const startInput = document.getElementById('customStartDate');
            if (startInput) startInput.focus();
        }
    }

    function cancelCustomDateSelector() {
        const popover = document.getElementById('customDatePopover');
        const selectEl = document.getElementById('periodSelect');
        const errBox = document.getElementById('customDateError');

        if (errBox) errBox.style.display = 'none';
        if (popover) popover.style.display = 'none';

        if (selectEl) {
            selectEl.value = activePeriod;
        }
    }

    function applyCustomDateRange() {
        const startInput = document.getElementById('customStartDate');
        const endInput = document.getElementById('customEndDate');
        const errBox = document.getElementById('customDateError');
        const startDate = startInput ? startInput.value : '';
        const endDate = endInput ? endInput.value : '';

        if (!startDate) {
            if (errBox) {
                errBox.textContent = 'Please select a Start Date.';
                errBox.style.display = 'block';
            }
            if (startInput) startInput.focus();
            return;
        }

        if (!endDate) {
            if (errBox) {
                errBox.textContent = 'Please select an End Date.';
                errBox.style.display = 'block';
            }
            if (endInput) endInput.focus();
            return;
        }

        if (startDate > endDate) {
            if (errBox) {
                errBox.textContent = 'Start Date cannot be later than End Date.';
                errBox.style.display = 'block';
            }
            return;
        }

        if (errBox) errBox.style.display = 'none';
        document.getElementById('periodSelect').value = 'custom';
        document.getElementById('periodFilterForm').submit();
    }

    document.addEventListener('click', function(e) {
        const popover = document.getElementById('customDatePopover');
        const container = e.target.closest('#periodFilterForm') || e.target.closest('.custom-date-active-chip');
        if (popover && popover.style.display === 'block' && !container && !popover.contains(e.target)) {
            cancelCustomDateSelector();
        }
    });
</script>
@endpush
@endsection

