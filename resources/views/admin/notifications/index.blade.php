@extends('admin.newgeneration-layout')

@section('title', 'Notifications - New Generation Admin')

@section('content')
<style>
    /* Notifications Page New Generation Theme Overrides */
    .notifications-page-container {
        width: 100%;
        box-sizing: border-box;
    }

    /* Page Header */
    .page-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .page-header-row .page-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--gt-text, #0b1325);
        margin: 0 0 4px 0;
    }

    .page-header-row .breadcrumb-nav {
        font-size: 0.84rem;
        color: var(--gt-text-muted, #64748b);
    }

    .page-header-row .breadcrumb-nav a {
        color: var(--gt-text-muted, #64748b);
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .page-header-row .breadcrumb-nav a:hover {
        color: var(--gt-primary, #00969a);
    }

    .btn-mark-all-page {
        background: var(--gt-primary, #00969a);
        color: #ffffff;
        border: none;
        padding: 9px 18px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.85rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(0, 150, 154, 0.2);
    }

    .btn-mark-all-page:hover {
        background: var(--gt-primary-dark, #007c80);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0, 150, 154, 0.3);
    }

    /* Toolbar & Filter Card */
    .notifications-toolbar-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 16px 20px;
        border: 1.5px solid var(--gt-border, #e2e8f0);
        box-shadow: 0 4px 12px rgba(11, 19, 37, 0.04);
        margin-bottom: 24px;
    }

    .notif-tab-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .notif-tab-pill {
        padding: 7px 14px;
        border-radius: 20px;
        background: #f8fafc;
        border: 1.5px solid var(--gt-border, #e2e8f0);
        color: var(--gt-text, #0b1325);
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }

    .notif-tab-pill:hover {
        background: #e6f4f4;
        color: var(--gt-primary, #00969a);
        border-color: rgba(0, 150, 154, 0.4);
    }

    .notif-tab-pill.active {
        background: var(--gt-primary, #00969a);
        color: #ffffff;
        border-color: var(--gt-primary, #00969a);
        box-shadow: 0 2px 6px rgba(0, 150, 154, 0.25);
    }

    .notif-tab-pill.active .tab-count {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }

    .tab-count {
        background: #e2e8f0;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 10px;
        transition: all 0.15s ease;
    }

    .unread-count-badge {
        background: #ef4444 !important;
        color: #ffffff !important;
    }

    /* Controls inputs */
    .notif-search-input,
    .notif-sort-select {
        height: 40px;
        border-radius: 8px;
        border: 1.5px solid var(--gt-border, #e2e8f0);
        background: #ffffff;
        font-size: 0.85rem;
        color: var(--gt-text, #0b1325);
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .notif-search-input:focus,
    .notif-sort-select:focus {
        border-color: var(--gt-primary, #00969a);
        box-shadow: 0 0 0 3px rgba(0, 150, 154, 0.15);
    }

    /* Notifications List Cards */
    .notifications-list-container {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .page-notif-card {
        background: #ffffff;
        border: 1.5px solid var(--gt-border, #e2e8f0);
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        transition: all 0.2s ease;
        position: relative;
        box-shadow: 0 2px 8px rgba(11, 19, 37, 0.03);
    }

    .page-notif-card.unread-card {
        background: #f0fdfa;
        border-color: rgba(0, 150, 154, 0.35);
        border-left: 4px solid var(--gt-primary, #00969a);
    }

    .page-notif-card:hover {
        box-shadow: 0 6px 18px rgba(11, 19, 37, 0.07);
        border-color: rgba(0, 150, 154, 0.4);
    }

    .page-notif-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background-color: #e6f4f4;
        color: #00969a;
    }

    .page-notif-icon-box.type-order { background-color: #e6f4f4; color: #00969a; }
    .page-notif-icon-box.type-customer { background-color: #eff6ff; color: #2563eb; }
    .page-notif-icon-box.type-review { background-color: #fefce8; color: #ca8a04; }
    .page-notif-icon-box.type-ticket { background-color: #faf5ff; color: #9333ea; }
    .page-notif-icon-box.type-low_stock { background-color: #fff7ed; color: #ea580c; }
    .page-notif-icon-box.type-out_of_stock { background-color: #fef2f2; color: #dc2626; }

    .btn-view-record {
        background: #f0fdfa;
        border: 1.5px solid rgba(0, 150, 154, 0.3);
        color: var(--gt-primary, #00969a);
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.82rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .btn-view-record:hover {
        background: var(--gt-primary, #00969a);
        color: #ffffff;
        border-color: var(--gt-primary, #00969a);
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0, 150, 154, 0.25);
    }

    /* Empty state */
    .notifications-empty-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 50px 20px;
        text-align: center;
        border: 1.5px solid var(--gt-border, #e2e8f0);
    }

    /* Mobile Responsive Overrides */
    @media (max-width: 768px) {
        .page-header-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .btn-mark-all-page {
            width: 100%;
            justify-content: center;
        }

        .notifications-toolbar-card {
            padding: 14px;
        }

        .notif-toolbar-inner {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 14px !important;
        }

        .notif-controls-row {
            flex-direction: column !important;
            width: 100% !important;
            gap: 10px !important;
        }

        .notif-search-wrapper,
        .notif-sort-select {
            width: 100% !important;
            min-width: 100% !important;
        }

        .page-notif-card {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding: 14px;
        }

        .btn-view-record {
            width: 100%;
            justify-content: center;
            margin-top: 4px;
        }
    }
</style>

<div class="notifications-page-container">
    
    <!-- Header Title & Breadcrumb -->
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Notifications</h1>
            <nav class="breadcrumb-nav">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <span style="margin: 0 6px;">&rsaquo;</span>
                <span style="color: var(--gt-text, #0b1325); font-weight: 600;">Notifications</span>
            </nav>
        </div>

        <button type="button" class="btn-mark-all-page" id="btnPageMarkAllRead">
            <i data-lucide="check-check" style="width: 16px; height: 16px;"></i>
            <span>Mark All as Read</span>
        </button>
    </div>

    <!-- Filter Toolbar -->
    <div class="notifications-toolbar-card">
        <form method="GET" action="{{ route('admin.notifications.index') }}" id="notifFilterForm">
            <input type="hidden" name="tab" id="activeTabInput" value="{{ $tab }}">

            <div class="notif-toolbar-inner" style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                
                <!-- Category Tabs -->
                <div class="notif-tab-pills">
                    <a href="?tab=all&search={{ urlencode($search) }}&sort={{ $sort }}" class="notif-tab-pill {{ $tab === 'all' ? 'active' : '' }}">
                        All <span class="tab-count">{{ $counts['all'] }}</span>
                    </a>
                    <a href="?tab=unread&search={{ urlencode($search) }}&sort={{ $sort }}" class="notif-tab-pill {{ $tab === 'unread' ? 'active' : '' }}">
                        Unread <span class="tab-count {{ $counts['unread'] > 0 ? 'unread-count-badge' : '' }}">{{ $counts['unread'] }}</span>
                    </a>
                    <a href="?tab=orders&search={{ urlencode($search) }}&sort={{ $sort }}" class="notif-tab-pill {{ $tab === 'orders' ? 'active' : '' }}">
                        Orders <span class="tab-count">{{ $counts['orders'] }}</span>
                    </a>
                    <a href="?tab=reviews&search={{ urlencode($search) }}&sort={{ $sort }}" class="notif-tab-pill {{ $tab === 'reviews' ? 'active' : '' }}">
                        Reviews <span class="tab-count">{{ $counts['reviews'] }}</span>
                    </a>
                    <a href="?tab=customers&search={{ urlencode($search) }}&sort={{ $sort }}" class="notif-tab-pill {{ $tab === 'customers' ? 'active' : '' }}">
                        Customers <span class="tab-count">{{ $counts['customers'] }}</span>
                    </a>
                    @if($counts['support'] > 0)
                        <a href="?tab=support&search={{ urlencode($search) }}&sort={{ $sort }}" class="notif-tab-pill {{ $tab === 'support' ? 'active' : '' }}">
                            Support <span class="tab-count">{{ $counts['support'] }}</span>
                        </a>
                    @endif
                    <a href="?tab=stock&search={{ urlencode($search) }}&sort={{ $sort }}" class="notif-tab-pill {{ $tab === 'stock' ? 'active' : '' }}">
                        Stock Alerts <span class="tab-count">{{ $counts['stock'] }}</span>
                    </a>
                </div>

                <!-- Search & Sort Controls -->
                <div class="notif-controls-row" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <div class="notif-search-wrapper" style="position: relative; min-width: 220px;">
                        <input type="text" name="search" class="notif-search-input" placeholder="Search notifications..." value="{{ $search }}" style="width: 100%; padding: 0 12px 0 34px;">
                        <i data-lucide="search" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #94a3b8; pointer-events: none;"></i>
                    </div>

                    <select name="sort" class="notif-sort-select" onchange="this.form.submit()" style="padding: 0 12px; font-weight: 600; cursor: pointer;">
                        <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- Notifications Card List -->
    <div class="notifications-list-container">
        @forelse($notifications as $item)
            @php
                $isUnread = empty($item['is_read']);
                $icon = match($item['type']) {
                    'order' => 'shopping-bag',
                    'customer' => 'user-plus',
                    'review' => 'star',
                    'ticket' => 'life-buoy',
                    'low_stock' => 'alert-triangle',
                    'out_of_stock' => 'alert-circle',
                    default => 'bell'
                };
            @endphp
            <div class="page-notif-card {{ $isUnread ? 'unread-card' : '' }}" data-id="{{ $item['id'] }}">
                
                <div style="display: flex; align-items: flex-start; gap: 14px; flex: 1; min-width: 0;">
                    <!-- Type Icon -->
                    <div class="page-notif-icon-box type-{{ $item['type'] }}" style="margin-top: 2px;">
                        <i data-lucide="{{ $icon }}" style="width: 20px; height: 20px;"></i>
                    </div>

                    <!-- Details -->
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px; flex-wrap: wrap;">
                            <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--gt-text, #0b1325); margin: 0;">{{ $item['title'] }}</h4>
                            @if($isUnread)
                                <span class="badge-unread-tag" style="background: var(--gt-primary, #00969a); color: #ffffff; font-size: 0.68rem; font-weight: 800; padding: 2px 6px; border-radius: 4px; text-transform: uppercase;">UNREAD</span>
                            @endif
                        </div>
                        <p style="font-size: 0.88rem; color: #475569; margin: 0 0 6px 0; line-height: 1.4; word-break: break-word;">{{ $item['message'] }}</p>
                        <div style="font-size: 0.76rem; color: #94a3b8; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                            <span><i data-lucide="clock" style="width: 12px; height: 12px; display: inline-block; vertical-align: middle;"></i> {{ $item['time_ago'] }}</span>
                            <span>&bull;</span>
                            <span>{{ \Carbon\Carbon::parse($item['created_at'])->format('M d, Y h:i A') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Link Button -->
                <a href="{{ $item['url'] }}" class="btn-view-record" onclick="markPageNotifRead('{{ $item['id'] }}')">
                    <span>View Record</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>

            </div>
        @empty
            <div class="notifications-empty-card">
                <div style="width: 54px; height: 54px; border-radius: 50%; background: #f0fdfa; color: var(--gt-primary, #00969a); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                    <i data-lucide="bell-off" style="width: 28px; height: 28px;"></i>
                </div>
                <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--gt-text, #0b1325); margin: 0 0 6px 0;">No notifications found</h3>
                <p style="font-size: 0.88rem; color: #64748b; margin: 0;">There are no activity alerts matching your selected filter.</p>
            </div>
        @endforelse
    </div>

</div>

<script>
    function markPageNotifRead(id) {
        if (!id) return;
        fetch("{{ route('admin.notifications.mark-read') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ id: id })
        }).catch(e => console.error(e));
    }

    document.addEventListener('DOMContentLoaded', function() {
        const btnPageMarkAll = document.getElementById('btnPageMarkAllRead');
        if (btnPageMarkAll) {
            btnPageMarkAll.addEventListener('click', function() {
                fetch("{{ route('admin.notifications.mark-all-read') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Remove unread indicators on page
                        document.querySelectorAll('.unread-card').forEach(card => {
                            card.style.background = '#FFFFFF';
                            card.style.borderColor = 'var(--gt-border, #e2e8f0)';
                            card.style.borderLeftColor = 'var(--gt-border, #e2e8f0)';
                            card.classList.remove('unread-card');
                        });
                        document.querySelectorAll('.badge-unread-tag').forEach(tag => tag.remove());
                        
                        // Update bell badge in header
                        const bellBadge = document.getElementById('adminBellBadge');
                        if (bellBadge) {
                            bellBadge.style.display = 'none';
                            bellBadge.textContent = '';
                        }
                    }
                })
                .catch(err => console.error('Mark all read error:', err));
            });
        }
    });
</script>
@endsection
