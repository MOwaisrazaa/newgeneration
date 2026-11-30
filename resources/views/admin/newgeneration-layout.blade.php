<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Bawany Admin | Bawany Traders Official</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('bawanytraders/assets/favicon-32x32.png') }}?v=7" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('bawanytraders/assets/favicon-16x16.png') }}?v=7" />
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('bawanytraders/assets/favicon-48x48.png') }}?v=7" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('bawanytraders/assets/apple-touch-icon.png') }}?v=7" />
    <link rel="shortcut icon" href="{{ asset('bawanytraders/assets/favicon.ico') }}?v=7" />

    <!-- Plus Jakarta Sans & Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons (Lucide & FontAwesome) -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --admin-sidebar-width: 240px;
            --admin-topbar-height: 64px;
            --gt-content-padding: 24px;
            --gt-bg: #f8fafc;
            --gt-sidebar-bg: #0b1325;
            --gt-card-bg: #ffffff;
            --gt-text: #0f172a;
            --gt-text-muted: #64748b;
            --gt-primary: #00969a;
            --gt-primary-light: rgba(0, 150, 154, 0.1);
            --gt-border: #e2e8f0;
            --gt-shadow: 0 4px 20px rgba(11, 19, 37, 0.05);
            --gt-success: #10b981;
            --gt-warning: #f59e0b;
            --gt-info: #3b82f6;
            --gt-danger: #ef4444;
            --gt-gray: #6b7280;
        }

        /* 14-inch Laptop & Compact Desktop Breakpoints (1200px - 1439px) */
        @media (max-width: 1439.98px) {
            :root {
                --admin-sidebar-width: 210px;
                --admin-topbar-height: 58px;
                --gt-content-padding: 16px 20px;
            }
        }

        @media (max-width: 1199.98px) {
            :root {
                --admin-sidebar-width: 195px;
                --gt-content-padding: 14px 16px;
            }
        }

        /* Bawany Admin Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0b1325;
            border-radius: 8px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #00969a 0%, #0b1325 100%);
            border-radius: 8px;
            border: 2px solid #0b1325;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #00b4b8 0%, #152238 100%);
        }

        /* Firefox Scrollbar Support */
        * {
            scrollbar-width: thin;
            scrollbar-color: #00969a #0b1325;
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--gt-bg);
            color: var(--gt-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Shell Layout & Box Sizing */
        .admin-shell {
            width: 100%;
            min-height: 100vh;
            position: relative;
            box-sizing: border-box;
            display: flex;
            overflow-x: hidden;
        }

        /* Left Sidebar styling (fixed desktop, off-canvas drawer mobile) */
        .admin-sidebar {
            background-color: var(--gt-sidebar-bg);
            border-right: 1.5px solid var(--gt-border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: var(--admin-sidebar-width);
            z-index: 100;
            transition: transform 0.3s ease, width 0.3s ease;
            overflow-y: auto;
            box-sizing: border-box;
        }

        .sidebar-header {
            height: var(--admin-topbar-height);
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-bottom: 1.5px solid rgba(0, 150, 154, 0.25);
            background: #0b1325;
            box-sizing: border-box;
            flex-shrink: 0;
        }

        .sidebar-logo-svg {
            width: 155px;
            height: 38px;
        }

        @media (max-width: 1439.98px) {
            .sidebar-logo-svg {
                width: 135px;
                height: 34px;
            }
            .sidebar-header {
                padding: 0 10px;
            }
        }

        .sidebar-header-title {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .sidebar-header-title strong {
            font-size: 0.95rem;
            font-weight: 800;
            color: #ffffff;
        }

        .sidebar-header-title span {
            font-size: 0.72rem;
            color: #00969a;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        .sidebar-menu-wrapper {
            flex: 1;
            overflow-y: auto;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .sidebar-nav-link-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-nav-link i {
            width: 18px;
            height: 18px;
            color: #64748b;
        }

        .sidebar-nav-link:hover {
            background-color: rgba(0, 150, 154, 0.12);
            color: #00969a;
        }

        .sidebar-nav-link:hover i {
            color: #00969a;
        }

        .sidebar-nav-link.active {
            background: linear-gradient(135deg, #00969a 0%, #0b1325 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 150, 154, 0.25);
        }

        .sidebar-nav-link.active i {
            color: #ffffff;
        }

        .sidebar-nav-badge {
            background-color: rgba(0, 150, 154, 0.15);
            color: #00969a;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 99px;
            border: 1px solid rgba(0, 150, 154, 0.3);
        }

        .chevron-arrow {
            font-size: 0.75rem;
            color: #64748b;
            transition: transform 0.2s;
        }

        .sidebar-submenu {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding-left: 28px;
            margin-top: 4px;
            margin-bottom: 8px;
        }

        .sidebar-submenu-link {
            font-size: 0.78rem;
            font-weight: 600;
            color: #94a3b8;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .sidebar-submenu-link:hover {
            color: #00969a;
            background-color: rgba(0, 150, 154, 0.1);
        }

        .sidebar-submenu-link.active {
            color: #00969a;
            font-weight: 700;
            background-color: rgba(0, 150, 154, 0.15);
        }

        /* Business Promotion Card */
        .business-grow-card {
            background: rgba(0, 150, 154, 0.08);
            border: 1.5px dashed rgba(0, 150, 154, 0.3);
            border-radius: 14px;
            padding: 16px;
            margin: 14px 8px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .business-grow-card i {
            color: #00969a;
            width: 24px;
            height: 24px;
        }

        .business-grow-title {
            font-size: 0.82rem;
            font-weight: 800;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .business-grow-desc {
            font-size: 0.75rem;
            color: var(--gt-text-muted);
            line-height: 1.4;
        }

        .business-grow-btn {
            background: var(--gt-primary);
            color: #fff;
            border: none;
            padding: 8px 16px;
            font-size: 0.78rem;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            width: 100%;
            transition: background 0.2s;
        }

        .business-grow-btn:hover {
            background: var(--gt-text);
        }

        /* Admin profile footer */
        .sidebar-profile-footer {
            padding: 16px;
            border-top: 1.5px solid var(--gt-border);
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            position: relative;
        }

        .sidebar-profile-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid var(--gt-border);
            background-color: #fff8ee;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--gt-primary);
        }

        .admin-profile-meta {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .admin-profile-meta strong {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--gt-primary);
        }

        .admin-profile-meta span {
            font-size: 0.7rem;
            color: var(--gt-text-muted);
        }

        /* Standardized Admin Header & Breadcrumb Reset */
        .admin-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
            width: 100%;
            min-width: 0;
        }

        .admin-page-title {
            font-size: 1.8rem !important;
            font-weight: 800 !important;
            color: var(--gt-text, #0f172a) !important;
            margin: 0 0 4px 0 !important;
            line-height: 1.2 !important;
            letter-spacing: -0.02em !important;
        }

        .admin-breadcrumb {
            font-size: 0.85rem !important;
            color: var(--gt-text-muted, #64748b) !important;
            margin-top: 4px !important;
            font-weight: 600 !important;
            display: flex !important;
            align-items: center !important;
            gap: 6px !important;
            flex-wrap: wrap !important;
        }

        .admin-breadcrumb a,
        .admin-breadcrumb a:visited,
        .admin-breadcrumb a:active {
            color: var(--gt-text-muted, #64748b) !important;
            text-decoration: none !important;
            font-weight: 600 !important;
            transition: color 0.15s ease !important;
        }

        .admin-breadcrumb a:hover {
            color: var(--gt-primary, #00969a) !important;
            text-decoration: underline !important;
        }

        .admin-breadcrumb-separator {
            color: #94a3b8 !important;
            font-size: 0.85rem !important;
            user-select: none !important;
        }

        .admin-breadcrumb-current {
            color: var(--gt-primary, #00969a) !important;
            font-weight: 700 !important;
        }

        .admin-header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Profile Popover Menu */
        .profile-popover-menu {
            position: absolute;
            bottom: 70px;
            left: 16px;
            right: 16px;
            background: #ffffff;
            border: 1.5px solid var(--gt-border);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            display: none;
            flex-direction: column;
            padding: 6px;
            z-index: 110;
        }

        .profile-popover-menu.show {
            display: flex;
        }

        .profile-popover-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: var(--gt-text);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s;
            background: none;
            border: none;
            cursor: pointer;
            text-align: left;
            width: 100%;
        }

        .profile-popover-item:hover {
            background-color: var(--gt-primary-light);
            color: var(--gt-primary);
        }

        /* Right main panel section */
        .admin-main-wrapper {
            margin-left: var(--admin-sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            width: calc(100% - var(--admin-sidebar-width));
            transition: margin-left 0.3s ease, width 0.3s ease;
            box-sizing: border-box;
            background-color: var(--gt-bg);
            min-width: 0;
        }

        /* Unified Responsive Statistics/KPI Cards Grid */
        .kpi-cards-grid,
        .stats-grid,
        .customers-stats-row,
        .products-stats-row,
        .orders-stats-row,
        .dashboard-stats-row,
        .stats-row {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 20px;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .stats-grid-6 {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 20px;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        @media (max-width: 1199.98px) {
            .kpi-cards-grid,
            .stats-grid,
            .customers-stats-row,
            .products-stats-row,
            .orders-stats-row,
            .dashboard-stats-row,
            .stats-row,
            .stats-grid-6 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 10px;
            }
        }

        @media (max-width: 1199.98px) {
            .kpi-cards-grid,
            .stats-grid,
            .customers-stats-row,
            .products-stats-row,
            .orders-stats-row,
            .dashboard-stats-row,
            .stats-row,
            .stats-grid-6 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .kpi-cards-grid,
            .stats-grid,
            .customers-stats-row,
            .products-stats-row,
            .orders-stats-row,
            .dashboard-stats-row,
            .stats-row,
            .stats-grid-6 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }
        }

        /* Unified KPI Card Styling */
        .gt-kpi-card,
        .stat-card,
        .customers-stat-card,
        .products-stat-card,
        .orders-stat-card,
        .stat-box {
            background: #ffffff;
            border: 1.5px solid var(--gt-border);
            border-radius: 14px;
            padding: 16px 18px;
            box-shadow: var(--gt-shadow);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
            box-sizing: border-box;
            height: 100%;
            transition: all 0.2s ease;
        }

        .gt-kpi-card:hover,
        .stat-card:hover,
        .customers-stat-card:hover,
        .products-stat-card:hover,
        .orders-stat-card:hover,
        .stat-box:hover {
            border-color: rgba(215, 166, 74, 0.45);
            box-shadow: 0 6px 20px rgba(53, 27, 13, 0.06);
        }

        .gt-kpi-title,
        .stat-card-title,
        .customers-stat-title,
        .products-stat-title,
        .orders-stat-title,
        .stat-box-label {
            font-size: clamp(0.72rem, 0.85vw, 0.85rem);
            font-weight: 700;
            color: var(--gt-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 4px;
            overflow-wrap: break-word;
            word-break: normal;
            white-space: normal;
            line-height: 1.25;
            min-width: 0;
        }

        .gt-kpi-value,
        .stat-card-value,
        .customers-stat-count,
        .products-stat-count,
        .orders-stat-count,
        .stat-box-value {
            font-size: clamp(1.25rem, 1.6vw, 1.75rem);
            font-weight: 800;
            color: var(--gt-text);
            line-height: 1.15;
            margin-bottom: 6px;
            word-break: break-word;
            min-width: 0;
        }

        .gt-kpi-growth,
        .stat-card-growth,
        .customers-stat-growth,
        .products-stat-growth,
        .orders-stat-growth,
        .stat-box-growth {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: clamp(0.68rem, 0.8vw, 0.78rem);
            font-weight: 700;
            flex-wrap: wrap;
            white-space: normal;
            overflow-wrap: break-word;
            width: 100%;
            min-width: 0;
        }

        /* Unified Table Wrapper & Filter Controls */
        .gt-table-wrapper,
        .table-responsive {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 12px;
            box-sizing: border-box;
        }

        /* Unified Admin Search & Filter Bar Styling */
        .gt-filter-bar,
        .filter-bar,
        .filters-bar,
        .st-filters-bar,
        .ur-filters-bar {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            flex-wrap: wrap !important;
            width: 100% !important;
            margin-bottom: 20px !important;
            box-sizing: border-box !important;
        }

        .search-input-wrapper,
        .st-search-wrapper,
        .st-search-wrap,
        .ur-search-wrapper,
        .ur-search-wrap {
            position: relative !important;
            display: inline-flex !important;
            align-items: center !important;
            min-width: 280px !important;
            max-width: 360px !important;
            width: 100% !important;
            flex: 1 1 300px !important;
            box-sizing: border-box !important;
        }

        .search-input-wrapper i,
        .search-input-wrapper svg,
        .search-input-wrapper [data-lucide],
        .st-search-wrapper i,
        .st-search-wrapper svg,
        .st-search-wrap i,
        .st-search-wrap svg,
        .st-search-icon,
        .ur-search-wrapper i,
        .ur-search-wrapper svg,
        .ur-search-wrap i,
        .ur-search-wrap svg,
        .ur-search-icon {
            position: absolute !important;
            left: 12px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            color: var(--gt-text-muted, #64748b) !important;
            width: 16px !important;
            height: 16px !important;
            pointer-events: none !important;
            z-index: 3 !important;
            display: block !important;
            margin: 0 !important;
            right: auto !important;
        }

        .filter-field,
        .search-input-field,
        .st-search-input,
        .st-select,
        .ur-search-input,
        .ur-select,
        .filters-bar select,
        .filters-bar input,
        .st-filters-bar select,
        .st-filters-bar input,
        .ur-filters-bar select,
        .ur-filters-bar input {
            height: 42px !important;
            background: #ffffff !important;
            border: 1.5px solid var(--gt-border, #e2e8f0) !important;
            border-radius: 10px !important;
            padding: 0 14px 0 36px !important;
            font-family: inherit !important;
            font-size: 0.85rem !important;
            font-weight: 500 !important;
            color: var(--gt-text, #0f172a) !important;
            outline: none !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
            box-sizing: border-box !important;
            vertical-align: middle !important;
            line-height: normal !important;
        }

        .filters-bar select,
        .st-filters-bar select,
        .ur-filters-bar select {
            padding-left: 14px !important;
        }

        .filter-field::placeholder,
        .search-input-field::placeholder,
        .st-search-input::placeholder,
        .ur-search-input::placeholder {
            color: var(--gt-text-muted, #94a3b8) !important;
            font-weight: 400 !important;
        }

        .filter-field:focus,
        .search-input-field:focus,
        .st-search-input:focus,
        .ur-search-input:focus,
        .filters-bar select:focus,
        .filters-bar input:focus {
            border-color: var(--gt-primary, #00969a) !important;
            box-shadow: 0 0 0 3px rgba(0, 150, 154, 0.12) !important;
        }

        .filters-actions-row {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
        }

        .filters-actions-row button,
        .filters-actions-row a {
            height: 42px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-sizing: border-box !important;
        }

        @media (max-width: 768px) {
            .gt-filter-bar,
            .filter-bar,
            .filters-bar,
            .st-filters-bar,
            .ur-filters-bar {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 10px !important;
            }

            .search-input-wrapper,
            .st-search-wrapper,
            .st-search-wrap,
            .ur-search-wrapper,
            .ur-search-wrap {
                min-width: 100% !important;
                max-width: 100% !important;
                width: 100% !important;
                flex: 1 1 100% !important;
            }

            .filter-field,
            .search-input-field,
            .st-search-input,
            .st-select,
            .ur-search-input,
            .ur-select,
            .filters-bar select,
            .filters-bar input {
                width: 100% !important;
            }

            .filters-actions-row {
                width: 100% !important;
            }

            .filters-actions-row button,
            .filters-actions-row a {
                flex: 1 !important;
            }
        }

        @media (max-width: 1023.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            }
            .admin-sidebar.sidebar-open {
                transform: translateX(0);
            }
            .admin-main-wrapper {
                margin-left: 0;
                width: 100%;
            }
            .admin-topbar {
                padding: 0 16px;
            }
            .admin-content {
                padding: 16px 16px 30px 16px;
            }
            .shortcut-hint {
                display: none;
            }
            .view-store-btn span {
                display: none;
            }
            .view-store-btn {
                padding: 8px;
                min-height: 36px;
            }
        }

        /* Sticky Top Header */
        .admin-topbar {
            position: sticky;
            top: 0;
            background: #0b1325;
            border-bottom: 1.5px solid rgba(0, 150, 154, 0.25);
            height: var(--admin-topbar-height);
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 90;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
            max-width: 500px;
        }

        .hamburger-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #ffffff;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .hamburger-btn:hover {
            background-color: rgba(255, 255, 255, 0.12);
        }

        .hamburger-btn i {
            width: 20px;
            height: 20px;
        }

        .search-pill-wrapper {
            position: relative;
            width: 100%;
        }

        .search-pill-input {
            width: 100%;
            background: rgba(255, 255, 255, 0.08);
            border: 1.5px solid rgba(0, 150, 154, 0.3);
            border-radius: 99px;
            padding: 8px 45px 8px 16px;
            font-size: 0.85rem;
            color: #ffffff;
            outline: none;
            transition: all 0.2s;
        }

        .search-pill-input::placeholder {
            color: rgba(255, 255, 255, 0.65);
        }

        .search-pill-input:focus {
            border-color: #00969a;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(0, 150, 154, 0.2);
        }

        .shortcut-hint {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.72rem;
            color: #00969a;
            background: rgba(0, 150, 154, 0.15);
            padding: 2px 6px;
            border-radius: 4px;
            border: 1px solid rgba(0, 150, 154, 0.3);
            pointer-events: none;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .view-store-btn {
            border: 1.5px solid rgba(0, 150, 154, 0.4);
            background: rgba(0, 150, 154, 0.15);
            color: #ffffff;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 99px;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            min-height: 38px;
        }

        .view-store-btn:hover {
            background-color: #00969a;
            border-color: #00969a;
            color: #ffffff;
        }

        .topbar-icon-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #94a3b8;
            position: relative;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .topbar-icon-btn:hover {
            background-color: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .topbar-icon-btn i {
            width: 20px;
            height: 20px;
        }

        .unread-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            background: var(--gt-primary, #00969a);
            color: #FFFFFF;
            font-size: 0.65rem;
            font-weight: 800;
            min-width: 16px;
            height: 16px;
            padding: 0 4px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #0b1325;
            line-height: 1;
            z-index: 2;
        }

        /* Notification Dropdown Styling */
        .admin-notification-wrapper {
            position: relative;
        }

        .admin-notif-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: -10px;
            width: 360px;
            max-width: 90vw;
            background: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(11, 19, 37, 0.2), 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1.5px solid rgba(0, 150, 154, 0.3);
            z-index: 1050;
            display: none;
            flex-direction: column;
            overflow: hidden;
            animation: notifFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .admin-notif-dropdown.show {
            display: flex;
        }

        @keyframes notifFadeIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .notif-dropdown-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            background: #0b1325;
            color: #FFFFFF;
            border-bottom: 1px solid rgba(0, 150, 154, 0.25);
        }

        .notif-header-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 0.92rem;
            color: #ffffff;
        }

        .notif-mark-all-btn {
            background: transparent;
            border: none;
            color: var(--gt-primary, #00969a);
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            border-radius: 6px;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .notif-mark-all-btn:hover {
            background: rgba(0, 150, 154, 0.18);
            color: #FFFFFF;
        }

        .notif-dropdown-body {
            max-height: 380px;
            overflow-y: auto;
            background-color: #FFFFFF;
        }

        .notif-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            color: inherit;
            background-color: #FFFFFF;
            transition: background-color 0.15s ease;
            position: relative;
        }

        .notif-item:hover {
            background-color: #f0fdfa;
        }

        .notif-item.unread {
            background-color: #f0fdfa;
        }

        .notif-item.unread::before {
            content: '';
            position: absolute;
            left: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: var(--gt-primary, #00969a);
        }

        .notif-icon-box {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background-color: #e6f4f4;
            color: #00969a;
        }

        .notif-icon-box.type-order { background-color: #e6f4f4; color: #00969a; }
        .notif-icon-box.type-customer { background-color: #eff6ff; color: #2563eb; }
        .notif-icon-box.type-review { background-color: #fefce8; color: #ca8a04; }
        .notif-icon-box.type-ticket { background-color: #faf5ff; color: #9333ea; }
        .notif-icon-box.type-low_stock { background-color: #fff7ed; color: #ea580c; }
        .notif-icon-box.type-out_of_stock { background-color: #fef2f2; color: #dc2626; }

        .notif-content-area {
            flex: 1;
            min-width: 0;
        }

        .notif-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2px;
            gap: 8px;
        }

        .notif-title {
            font-size: 0.84rem;
            font-weight: 700;
            color: #0b1325;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .notif-time {
            font-size: 0.72rem;
            color: #94a3b8;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .notif-message {
            font-size: 0.78rem;
            color: #475569;
            line-height: 1.35;
            margin: 0;
            word-break: break-word;
        }

        .notif-empty-state {
            padding: 30px 20px;
            text-align: center;
            color: #64748B;
        }

        .notif-empty-state i {
            width: 36px;
            height: 36px;
            color: #CBD5E1;
            margin-bottom: 8px;
        }

        .notif-empty-state p {
            font-size: 0.88rem;
            font-weight: 600;
            margin: 0;
        }

        .notif-dropdown-footer {
            padding: 12px 16px;
            background: #0b1325;
            text-align: center;
            border-top: 1px solid rgba(0, 150, 154, 0.25);
        }

        .notif-view-all-link {
            color: var(--gt-primary, #00969a);
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease;
        }

        .notif-view-all-link:hover {
            color: #38bdf8;
        }

        @media (max-width: 768px) {
            .admin-notif-dropdown {
                position: fixed !important;
                top: 56px !important;
                right: 12px !important;
                left: auto !important;
                width: calc(100vw - 24px) !important;
                max-width: 360px !important;
                z-index: 9999 !important;
                border-radius: 12px !important;
            }
            .notif-item {
                padding: 10px 14px !important;
            }
        }

        @media (max-width: 430px) {
            .notif-title-row {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 2px !important;
            }
            .notif-time {
                margin-left: 0 !important;
                font-size: 0.7rem !important;
            }
        }

        .topbar-divider {
            width: 1.5px;
            height: 24px;
            background-color: rgba(0, 150, 154, 0.25);
        }

        .admin-user-header {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .avatar-initials {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: #00969a;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.85rem;
        }

        .header-dropdown-arrow {
            font-size: 0.75rem;
            color: #fce4be;
        }

        /* Content wrapper */
        .admin-content {
            display: flex !important;
            flex-direction: column !important;
            flex: 1;
            padding: var(--gt-content-padding);
            background-color: var(--gt-bg);
            min-width: 0;
            box-sizing: border-box;
        }

        /* Footer styling */
        .admin-footer {
            background-color: #ffffff;
            border-top: 1.5px solid var(--gt-border);
            padding: 20px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--gt-text-muted);
        }

        .admin-footer-left {
            font-weight: 500;
        }

        .admin-footer-right {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
        }

        .admin-footer-right i {
            color: var(--gt-success);
            width: 14px;
            height: 14px;
        }

        /* Collapsed Sidebar overrides (Desktop >= 1024px) */
        @media (min-width: 1024px) {
            .admin-shell.sidebar-collapsed .admin-sidebar {
                transform: translateX(-100%);
                visibility: hidden;
                pointer-events: none;
                transition: transform 0.3s ease, visibility 0.3s ease;
            }

            .admin-shell.sidebar-collapsed .admin-main-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
            }

            .admin-shell.sidebar-collapsed .global-search-results-overlay {
                left: 0;
            }
        }

        /* Global Search results overlay */
        .global-search-results-overlay {
            position: fixed;
            top: 70px;
            left: 285px;
            right: 0;
            bottom: 0;
            background: rgba(53, 27, 13, 0.4);
            backdrop-filter: blur(4px);
            z-index: 105;
            display: none;
        }

        .admin-shell.sidebar-collapsed .global-search-results-overlay {
            left: 0;
        }

        .global-search-results-overlay.show {
            display: block;
        }

        .search-results-card {
            background: #ffffff;
            border: 1.5px solid var(--gt-border);
            border-top: none;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 15px 35px rgba(53, 27, 13, 0.15);
            max-width: 600px;
            margin-left: 76px;
            max-height: 80vh;
            overflow-y: auto;
            padding: 20px;
        }

        .search-result-group-title {
            font-size: 0.78rem;
            font-weight: 800;
            color: var(--gt-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
            margin-top: 14px;
        }

        .search-result-group-title:first-child {
            margin-top: 0;
        }

        .search-result-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            list-style: none;
        }

        .search-result-item a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 12px;
            border-radius: 8px;
            background: #fffcf8;
            color: var(--gt-text);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s;
            border: 1px solid transparent;
        }

        .search-result-item a:hover {
            background-color: var(--gt-primary-light);
            border-color: var(--gt-border);
        }

        .search-result-meta {
            font-size: 0.72rem;
            color: var(--gt-text-muted);
            font-weight: 500;
        }

        /* Mobile drawer overlay (Active ONLY on screens < 1024px) */
        @media (min-width: 1024px) {
            .sidebar-drawer-overlay,
            .sidebar-drawer-overlay.show {
                display: none !important;
                visibility: hidden !important;
                pointer-events: none !important;
                opacity: 0 !important;
            }
        }

        @media (max-width: 1023.98px) {
            .sidebar-drawer-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background: rgba(11, 19, 37, 0.65);
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
                z-index: 999;
                display: none;
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .sidebar-drawer-overlay.show {
                display: block !important;
                opacity: 1 !important;
            }
        }

        /* Topbar Profile Dropdown Styling */
        .topbar-profile-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 220px;
            background: #ffffff;
            border: 1.5px solid var(--gt-border);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(11, 19, 37, 0.22);
            display: none;
            flex-direction: column;
            padding: 6px;
            z-index: 1050;
        }

        .topbar-profile-dropdown.show {
            display: flex !important;
        }

        .profile-dropdown-user-meta {
            padding: 8px 12px;
            border-bottom: 1px solid var(--gt-border);
            margin-bottom: 4px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        /* Responsive Viewports */
        @media (max-width: 1023.98px) {
            .admin-sidebar {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                width: 270px !important;
                max-width: 85vw !important;
                height: 100vh !important;
                z-index: 1000 !important;
                transform: translateX(-100%);
                transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3) !important;
            }

            .admin-sidebar.sidebar-open {
                transform: translateX(0) !important;
            }

            .admin-main-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
            }

            .global-search-results-overlay {
                left: 0;
            }

            .search-results-card {
                margin-left: 16px;
                margin-right: 16px;
            }
        }

        @media (max-width: 768px) {
            .admin-topbar {
                padding: 0 10px !important;
                gap: 6px !important;
            }

            .topbar-left {
                display: flex !important;
                align-items: center !important;
                gap: 8px !important;
                flex: 1 !important;
                min-width: 0 !important;
            }

            .search-pill-wrapper {
                display: block !important;
                flex: 1 !important;
                min-width: 0 !important;
                width: 100% !important;
            }

            .search-pill-input {
                padding: 6px 12px !important;
                font-size: 0.78rem !important;
                height: 34px !important;
                border-radius: 99px !important;
                background: rgba(255, 255, 255, 0.12) !important;
            }

            .search-pill-input::placeholder {
                color: rgba(255, 255, 255, 0.7) !important;
            }

            .shortcut-hint {
                display: none !important;
            }

            .topbar-right {
                display: flex !important;
                align-items: center !important;
                gap: 6px !important;
                flex-shrink: 0 !important;
            }

            .view-store-btn {
                display: inline-flex !important;
                padding: 6px 10px !important;
                font-size: 0.72rem !important;
                min-height: 34px !important;
                height: 34px !important;
                border-radius: 99px !important;
                white-space: nowrap !important;
                gap: 4px !important;
                align-items: center !important;
                background: rgba(0, 150, 154, 0.25) !important;
                border: 1px solid rgba(0, 150, 154, 0.4) !important;
                color: #ffffff !important;
            }

            .view-store-btn span {
                display: inline !important;
            }

            .topbar-icon-btn {
                width: 34px !important;
                height: 34px !important;
            }

            .avatar-initials {
                width: 32px !important;
                height: 32px !important;
                font-size: 0.78rem !important;
            }

            .topbar-divider {
                display: none !important;
            }

            .topbar-user-info,
            .header-dropdown-arrow {
                display: none !important;
            }

            .admin-content {
                padding: 14px 12px 24px 12px !important;
            }

            .admin-footer {
                flex-direction: column;
                gap: 8px;
                text-align: center;
                padding: 16px;
            }
        }

        @media (max-width: 400px) {
            .admin-topbar {
                padding: 0 8px !important;
                gap: 4px !important;
            }

            .topbar-left {
                gap: 6px !important;
            }

            .topbar-right {
                gap: 4px !important;
            }

            .view-store-btn {
                padding: 5px 8px !important;
                font-size: 0.7rem !important;
            }
        }

        /* Toast notification styling */
        .toast-notification {
            position: fixed;
            top: 24px;
            right: 24px;
            background: #ffffff;
            border: 1.5px solid var(--gt-success);
            border-left: 5px solid var(--gt-success);
            border-radius: 10px;
            padding: 16px 20px;
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.12);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--gt-text);
            animation: slideInRight 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .toast-notification.toast-error {
            border-color: var(--gt-danger);
            border-left-color: var(--gt-danger);
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.12);
        }

        @keyframes slideInRight {
            from {
                transform: translateX(120%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
    @stack('head')
</head>
<body>
    <div class="admin-shell" id="adminShell">
        <script>
            (function() {
                try {
                    if (window.innerWidth >= 1024 && localStorage.getItem('bawany_sidebar_collapsed') === 'true') {
                        document.getElementById('adminShell').classList.add('sidebar-collapsed');
                    }
                } catch (e) {}
            })();
        </script>
        
        <!-- Sidebar off-canvas overlay -->
        <div class="sidebar-drawer-overlay" id="sidebarDrawerOverlay"></div>

        <!-- 1. Left Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            
            <!-- Sidebar Header -->
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
                    <img src="{{ asset('bawanytraders/images/logo.png') }}" alt="Bawany Traders Official Logo" style="max-height: 42px; object-fit: contain;">
                    <div style="display: flex; flex-direction: column; text-align: left; line-height: 1.1;">
                        <span style="font-size: 1.05rem; font-weight: 800; color: #ffffff; letter-spacing: 0.5px;">BAWANY</span>
                        <span style="font-size: 0.65rem; font-weight: 700; color: #00969a; letter-spacing: 1.5px;">ADMIN PANEL</span>
                    </div>
                </a>
            </div>

            <!-- Navigation Items -->
            <div class="sidebar-menu-wrapper">
                
                <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="layout-dashboard"></i>
                        <span>Dashboard</span>
                    </div>
                </a>

                @php
                    $pendingOrdersCount = \App\Models\Order::where('status', 'pending')->count();
                @endphp
                <a href="{{ route('admin.orders') }}" class="sidebar-nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="shopping-cart"></i>
                        <span>Orders</span>
                    </div>
                    @if($pendingOrdersCount > 0)
                        <span class="sidebar-nav-badge">{{ $pendingOrdersCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.products') }}" class="sidebar-nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="package"></i>
                        <span>Products</span>
                    </div>
                    <i data-lucide="chevron-down" class="chevron-arrow"></i>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="layers"></i>
                        <span>Categories</span>
                    </div>
                </a>

                <a href="{{ route('admin.banners.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.banners*') || request()->routeIs('admin.carousel*') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="image"></i>
                        <span>Banner Management</span>
                    </div>
                </a>

                <a href="{{ route('admin.customers.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.customers*') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="users"></i>
                        <span>Customers</span>
                    </div>
                </a>

                <a href="{{ route('admin.reviews.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="star"></i>
                        <span>Reviews</span>
                    </div>
                </a>

                <a href="{{ route('admin.coupons.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.coupons*') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="ticket"></i>
                        <span>Coupons</span>
                    </div>
                </a>



                <a href="{{ route('admin.reports.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="bar-chart-3"></i>
                        <span>Reports</span>
                    </div>
                </a>

                <a href="{{ route('admin.analytics.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.analytics*') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="trending-up"></i>
                        <span>Traffic Analytics</span>
                    </div>
                </a>

                <div class="sidebar-menu-item-group" style="display:flex; flex-direction:column; width:100%;">
                    <a href="{{ route('admin.settings.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                        <div class="sidebar-nav-link-left">
                            <i data-lucide="settings"></i>
                            <span>Settings</span>
                        </div>
                        <i data-lucide="chevron-down" class="chevron-arrow" style="transform: {{ request()->routeIs('admin.settings*') ? 'rotate(180deg)' : 'none' }}; transition: transform 0.2s;"></i>
                    </a>
                    <div class="sidebar-submenu" style="display: {{ request()->routeIs('admin.settings*') ? 'flex' : 'none' }};">
                        <a href="{{ route('admin.settings.index', ['tab' => 'general']) }}" class="sidebar-submenu-link {{ (request()->routeIs('admin.settings*') && (request()->input('tab', 'general') === 'general')) ? 'active' : '' }}">General</a>
                        <a href="{{ route('admin.settings.index', ['tab' => 'store_info']) }}" class="sidebar-submenu-link {{ request()->input('tab') === 'store_info' ? 'active' : '' }}">Store Information</a>
                        <a href="{{ route('admin.settings.index', ['tab' => 'payment_methods']) }}" class="sidebar-submenu-link {{ request()->input('tab') === 'payment_methods' ? 'active' : '' }}">Payment Methods</a>
                        <a href="{{ route('admin.settings.index', ['tab' => 'shipping']) }}" class="sidebar-submenu-link {{ request()->input('tab') === 'shipping' ? 'active' : '' }}">Shipping Settings</a>
                        <a href="{{ route('admin.settings.index', ['tab' => 'tax']) }}" class="sidebar-submenu-link {{ request()->input('tab') === 'tax' ? 'active' : '' }}">Tax Settings</a>
                        <a href="{{ route('admin.settings.index', ['tab' => 'notifications']) }}" class="sidebar-submenu-link {{ request()->input('tab') === 'notifications' ? 'active' : '' }}">Notifications</a>
                    </div>
                </div>

                <a href="{{ route('admin.users-roles') }}" class="sidebar-nav-link {{ request()->routeIs('admin.users*') || request()->routeIs('admin.roles*') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="shield-check"></i>
                        <span>Users & Roles</span>
                    </div>
                </a>

                <a href="{{ route('admin.support-tickets') }}" class="sidebar-nav-link {{ request()->routeIs('admin.support-tickets*') ? 'active' : '' }}">
                    <div class="sidebar-nav-link-left">
                        <i data-lucide="help-circle"></i>
                        <span>Support & Tickets</span>
                    </div>
                </a>

                <!-- Business Growth Card -->
                <div class="business-grow-card">
                    <i data-lucide="crown"></i>
                    <span class="business-grow-title">Grow Your Business</span>
                    <p class="business-grow-desc">Manage your store efficiently and increase your sales.</p>
                    <a href="#" class="business-grow-btn">View Reports</a>
                </div>

            </div>

            <!-- Admin Profile block -->
            <div class="sidebar-profile-footer" id="profileFooterBtn">
                <div class="sidebar-profile-info">
                    <div class="admin-avatar">
                        {{ Auth::user()->initials ?? 'BT' }}
                    </div>
                    <div class="admin-profile-meta">
                        <strong>{{ Auth::user()->name ?? 'Bawany Traders Admin' }}</strong>
                        <span>{{ Auth::user() && Auth::user()->isSuperAdmin() ? 'Super Administrator' : 'Administrator' }}</span>
                    </div>
                </div>
                <i data-lucide="chevron-right" class="chevron-arrow"></i>

                <!-- Profile Dropdown Popover Menu -->
                <div class="profile-popover-menu" id="profilePopoverMenu">
                    <a href="#" class="profile-popover-item"><i data-lucide="user" style="width:14px; height:14px;"></i> Profile</a>
                    <a href="#" class="profile-popover-item"><i data-lucide="settings" style="width:14px; height:14px;"></i> Account Settings</a>
                    <form method="POST" action="{{ route('logout') }}" style="width:100%;">
                        @csrf
                        <button type="submit" class="profile-popover-item" style="color:var(--gt-danger);"><i data-lucide="log-out" style="width:14px; height:14px;"></i> Logout</button>
                    </form>
                </div>
            </div>

        </aside>

        <!-- Right Main Panel -->
        <div class="admin-main-wrapper">
            
            <!-- 2. Top Header -->
            <header class="admin-topbar">
                <div class="topbar-left">
                    <button type="button" class="hamburger-btn" id="sidebarToggleBtn" aria-label="Toggle Sidebar">
                        <i data-lucide="menu"></i>
                    </button>
                    <div class="search-pill-wrapper">
                        <form action="{{ route('admin.dashboard') }}" method="GET" id="adminGlobalSearchForm">
                            <input type="text" name="search" id="adminGlobalSearch" class="search-pill-input" placeholder="Search for orders, products, customers..." value="{{ $searchQuery ?? '' }}">
                            <span class="shortcut-hint">Ctrl + /</span>
                        </form>
                    </div>
                </div>
                <div class="topbar-right">
                    <a href="{{ route('home') }}" class="view-store-btn" target="_blank" rel="noopener">
                        <i data-lucide="eye"></i>
                        <span>View Store</span>
                    </a>
                    
                    <!-- Notification Bell Wrapper -->
                    <div class="admin-notification-wrapper">
                        <button type="button" class="topbar-icon-btn" id="adminBellBtn" aria-label="Notifications" title="Notifications">
                            <i data-lucide="bell"></i>
                            <span class="unread-badge" id="adminBellBadge" style="display: none;"></span>
                        </button>

                        <!-- Notification Dropdown Menu -->
                        <div class="admin-notif-dropdown" id="adminNotifDropdown">
                            <div class="notif-dropdown-header">
                                <div class="notif-header-title">
                                    <i data-lucide="bell" style="width:16px; height:16px; color:var(--gt-primary, #00969a);"></i>
                                    <span>Notifications</span>
                                </div>
                                <button type="button" class="notif-mark-all-btn" id="adminMarkAllReadBtn">
                                    <i data-lucide="check-check" style="width:13px; height:13px;"></i>
                                    <span>Mark all as read</span>
                                </button>
                            </div>

                            <div class="notif-dropdown-body" id="adminNotifList">
                                <div class="notif-empty-state">
                                    <i data-lucide="bell-off"></i>
                                    <p>Loading notifications...</p>
                                </div>
                            </div>

                            <div class="notif-dropdown-footer">
                                <a href="{{ route('admin.notifications.index') }}" class="notif-view-all-link">
                                    <span>View All Notifications</span>
                                    <i data-lucide="arrow-right" style="width:14px; height:14px;"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="topbar-divider"></div>
                    <div class="admin-user-header" id="headerProfileBtn" style="position: relative;">
                        <div class="avatar-initials">
                            {{ Auth::user()->initials ?? 'BT' }}
                        </div>
                        <div class="topbar-user-info" style="display: flex; flex-direction: column; text-align: left; margin-left: 2px;">
                            <strong style="font-size: 0.84rem; font-weight: 700; color: #fffaf3; line-height: 1.1;">{{ Auth::user()->name ?? 'Bawany Traders Admin' }}</strong>
                            <span style="font-size: 0.7rem; color: #fce4be; opacity: 0.9;">{{ Auth::user() && Auth::user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }}</span>
                        </div>
                        <i data-lucide="chevron-down" class="header-dropdown-arrow"></i>

                        <!-- Topbar Profile Dropdown Popover -->
                        <div class="topbar-profile-dropdown" id="topbarProfileDropdown">
                            <div class="profile-dropdown-user-meta">
                                <strong style="font-size: 0.85rem; color: var(--gt-text);">{{ Auth::user()->name ?? 'Bawany Traders Admin' }}</strong>
                                <span style="font-size: 0.72rem; color: var(--gt-text-muted);">{{ Auth::user() && Auth::user()->isSuperAdmin() ? 'Super Administrator' : 'Administrator' }}</span>
                            </div>
                            <a href="{{ route('admin.settings.index') }}" class="profile-popover-item"><i data-lucide="settings" style="width:14px; height:14px;"></i> Settings</a>
                            <form method="POST" action="{{ route('logout') }}" style="width:100%; margin:0;">
                                @csrf
                                <button type="submit" class="profile-popover-item" style="color:var(--gt-danger); cursor:pointer; width:100%;"><i data-lucide="log-out" style="width:14px; height:14px;"></i> Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Global Search Overlay results -->
            <div class="global-search-results-overlay @if(!empty($searchResults)) show @endif" id="searchOverlay">
                @if(!empty($searchResults))
                    <div class="search-results-card">
                        
                        <!-- Products Results -->
                        @if($searchResults['products']->isNotEmpty())
                            <h4 class="search-result-group-title">Products</h4>
                            <ul class="search-result-list">
                                @foreach($searchResults['products'] as $p)
                                    <li class="search-result-item">
                                        <a href="{{ route('admin.products') }}">
                                            <span>{{ $p->name }}</span>
                                            <span class="search-result-meta">PKR {{ number_format($p->weekly_price) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <!-- Orders Results -->
                        @if($searchResults['orders']->isNotEmpty())
                            <h4 class="search-result-group-title">Orders</h4>
                            <ul class="search-result-list">
                                @foreach($searchResults['orders'] as $o)
                                    <li class="search-result-item">
                                        <a href="{{ route('admin.orders') }}">
                                            <span>Order #BT-{{ $o->id }}</span>
                                            <span class="search-result-meta">Total: PKR {{ number_format($o->final_total) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <!-- Customers Results -->
                        @if($searchResults['customers']->isNotEmpty())
                            <h4 class="search-result-group-title">Customers</h4>
                            <ul class="search-result-list">
                                @foreach($searchResults['customers'] as $c)
                                    <li class="search-result-item">
                                        <a href="{{ route('admin.users') }}">
                                            <span>{{ $c->name }}</span>
                                            <span class="search-result-meta">{{ $c->email }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if($searchResults['products']->isEmpty() && $searchResults['orders']->isEmpty() && $searchResults['customers']->isEmpty())
                            <div style="text-align: center; color: var(--gt-text-muted); font-size: 0.88rem; padding: 20px 0;">
                                <i data-lucide="search-code" style="width:24px; height:24px; margin-bottom:8px; color: var(--gt-text-muted);"></i>
                                <p>No match was found for "{{ $searchQuery }}".</p>
                            </div>
                        @endif

                    </div>
                @endif
            </div>

            <!-- Content Area -->
            <main class="admin-content">
                @if(session('success'))
                    <div class="toast-notification" id="successToast">
                        <i data-lucide="check-circle" style="color:var(--gt-success); width:18px; height:18px;"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="toast-notification toast-error" id="errorToast">
                        <i data-lucide="alert-circle" style="color:var(--gt-danger); width:18px; height:18px;"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- 9. Footer -->
            <footer class="admin-footer">
                <div class="admin-footer-left">
                    &copy; {{ date('Y') }} Bawany Traders Official. All rights reserved.
                </div>
                <div class="admin-footer-right">
                    <i data-lucide="shield"></i>
                    <span>You are using the latest version</span>
                </div>
            </footer>

        </div>
    </div>

    <!-- Scripting for Toggles and Keyboards -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();

            // Toggle Sidebar: Desktop collapse vs Mobile off-canvas drawer
            const adminShell = document.getElementById('adminShell');
            const sidebarToggleBtn = document.getElementById('sidebarToggleBtn') || document.getElementById('hamburgerBtn');
            const adminSidebar = document.getElementById('adminSidebar');
            const sidebarDrawerOverlay = document.getElementById('sidebarDrawerOverlay');

            const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

            if (sidebarToggleBtn) {
                sidebarToggleBtn.addEventListener('click', (e) => {
                    e.stopPropagation();

                    if (isDesktop()) {
                        // Desktop: Smoothly collapse or expand sidebar without overlay
                        if (adminShell) {
                            adminShell.classList.toggle('sidebar-collapsed');
                            const isCollapsed = adminShell.classList.contains('sidebar-collapsed');
                            try {
                                localStorage.setItem('bawany_sidebar_collapsed', isCollapsed ? 'true' : 'false');
                            } catch (err) {}
                        }
                        if (adminSidebar) {
                            adminSidebar.classList.remove('sidebar-open');
                        }
                        if (sidebarDrawerOverlay) {
                            sidebarDrawerOverlay.classList.remove('show');
                        }
                        document.body.style.overflow = '';

                        // Dispatch resize event after transition completes so charts & tables adjust
                        setTimeout(() => {
                            window.dispatchEvent(new Event('resize'));
                        }, 310);
                    } else {
                        // Mobile / Tablet: Drawer toggle with backdrop overlay
                        if (adminSidebar) {
                            adminSidebar.classList.toggle('sidebar-open');
                            if (sidebarDrawerOverlay) {
                                if (adminSidebar.classList.contains('sidebar-open')) {
                                    sidebarDrawerOverlay.classList.add('show');
                                } else {
                                    sidebarDrawerOverlay.classList.remove('show');
                                }
                            }
                        }
                    }
                });
            }

            if (sidebarDrawerOverlay) {
                sidebarDrawerOverlay.addEventListener('click', () => {
                    if (adminSidebar) adminSidebar.classList.remove('sidebar-open');
                    sidebarDrawerOverlay.classList.remove('show');
                });
            }

            // Sync states on responsive viewport change
            const desktopMediaQuery = window.matchMedia('(min-width: 1024px)');
            const syncSidebarState = (e) => {
                if (e.matches) {
                    if (adminSidebar) adminSidebar.classList.remove('sidebar-open');
                    if (sidebarDrawerOverlay) sidebarDrawerOverlay.classList.remove('show');
                    document.body.style.overflow = '';
                    try {
                        if (localStorage.getItem('bawany_sidebar_collapsed') === 'true' && adminShell) {
                            adminShell.classList.add('sidebar-collapsed');
                        }
                    } catch (err) {}
                } else {
                    if (adminShell) adminShell.classList.remove('sidebar-collapsed');
                }
                setTimeout(() => {
                    window.dispatchEvent(new Event('resize'));
                }, 100);
            };

            if (desktopMediaQuery.addEventListener) {
                desktopMediaQuery.addEventListener('change', syncSidebarState);
            } else if (desktopMediaQuery.addListener) {
                desktopMediaQuery.addListener(syncSidebarState);
            }

            // Keyboard shortcut Ctrl + / to focus search
            document.addEventListener('keydown', (e) => {
                if (e.ctrlKey && e.key === '/') {
                    e.preventDefault();
                    const searchInput = document.getElementById('adminGlobalSearch');
                    if (searchInput) {
                        searchInput.focus();
                    }
                }
            });

            // Toggle Profile Dropdown menu (topbar profile & footer profile)
            const headerProfileBtn = document.getElementById('headerProfileBtn');
            const topbarProfileDropdown = document.getElementById('topbarProfileDropdown');
            const profileFooterBtn = document.getElementById('profileFooterBtn');
            const profilePopoverMenu = document.getElementById('profilePopoverMenu');

            if (headerProfileBtn && topbarProfileDropdown) {
                headerProfileBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    topbarProfileDropdown.classList.toggle('show');
                });
            }

            if (profileFooterBtn && profilePopoverMenu) {
                profileFooterBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    profilePopoverMenu.classList.toggle('show');
                });
            }

            // Dismiss profile popovers on outside clicks
            document.addEventListener('click', (e) => {
                if (topbarProfileDropdown && headerProfileBtn && !headerProfileBtn.contains(e.target)) {
                    topbarProfileDropdown.classList.remove('show');
                }
                if (profilePopoverMenu && profileFooterBtn && !profileFooterBtn.contains(e.target)) {
                    profilePopoverMenu.classList.remove('show');
                }
            });

            // Search overlay dismiss
            const searchOverlay = document.getElementById('searchOverlay');
            if (searchOverlay) {
                searchOverlay.addEventListener('click', (e) => {
                    if (e.target === searchOverlay) {
                        searchOverlay.classList.remove('show');
                    }
                });
            }

            // Dismiss success/error toasts automatically after 4 seconds
            const successToast = document.getElementById('successToast');
            if (successToast) {
                setTimeout(() => {
                    successToast.style.opacity = '0';
                    successToast.style.transform = 'translateY(-10px)';
                    setTimeout(() => { successToast.remove(); }, 500);
                }, 4000);
            }

            const errorToast = document.getElementById('errorToast');
            if (errorToast) {
                setTimeout(() => {
                    errorToast.style.opacity = '0';
                    errorToast.style.transform = 'translateY(-10px)';
                    setTimeout(() => { errorToast.remove(); }, 500);
                }, 4000);
            }

            // --- Admin Notifications Engine ---
            const bellBtn = document.getElementById('adminBellBtn');
            const bellBadge = document.getElementById('adminBellBadge');
            const dropdown = document.getElementById('adminNotifDropdown');
            const notifList = document.getElementById('adminNotifList');
            const markAllBtn = document.getElementById('adminMarkAllReadBtn');

            if (bellBtn && dropdown) {
                // Toggle Dropdown
                bellBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdown.classList.toggle('show');
                    if (dropdown.classList.contains('show')) {
                        fetchNotifications();
                    }
                });

                // Close dropdown on outside click
                document.addEventListener('click', function(e) {
                    if (!dropdown.contains(e.target) && !bellBtn.contains(e.target)) {
                        dropdown.classList.remove('show');
                    }
                });

                function getIconName(type) {
                    switch (type) {
                        case 'order': return 'shopping-bag';
                        case 'customer': return 'user-plus';
                        case 'review': return 'star';
                        case 'ticket': return 'life-buoy';
                        case 'low_stock': return 'alert-triangle';
                        case 'out_of_stock': return 'alert-circle';
                        default: return 'bell';
                    }
                }

                function escapeHtml(str) {
                    if (!str) return '';
                    return String(str)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;');
                }

                function updateBadge(count) {
                    if (!bellBadge) return;
                    if (count > 0) {
                        bellBadge.textContent = count > 99 ? '99+' : count;
                        bellBadge.style.display = 'flex';
                    } else {
                        bellBadge.style.display = 'none';
                        bellBadge.textContent = '';
                    }
                }

                function renderNotificationList(items) {
                    if (!notifList) return;

                    if (!items || items.length === 0) {
                        notifList.innerHTML = `
                            <div class="notif-empty-state">
                                <i data-lucide="bell-off"></i>
                                <p>No activity notifications yet</p>
                            </div>
                        `;
                        if (window.lucide) window.lucide.createIcons();
                        return;
                    }

                    let html = '';
                    items.forEach(item => {
                        const icon = getIconName(item.type);
                        const unreadClass = item.is_read ? '' : 'unread';
                        
                        html += `
                            <a href="${item.url}" class="notif-item ${unreadClass}" data-id="${item.id}">
                                <div class="notif-icon-box type-${item.type}">
                                    <i data-lucide="${icon}"></i>
                                </div>
                                <div class="notif-content-area">
                                    <div class="notif-title-row">
                                        <span class="notif-title">${escapeHtml(item.title)}</span>
                                        <span class="notif-time">${escapeHtml(item.time_ago)}</span>
                                    </div>
                                    <p class="notif-message">${escapeHtml(item.message)}</p>
                                </div>
                            </a>
                        `;
                    });

                    notifList.innerHTML = html;

                    if (window.lucide) window.lucide.createIcons();

                    notifList.querySelectorAll('.notif-item').forEach(el => {
                        el.addEventListener('click', function(e) {
                            const id = this.getAttribute('data-id');
                            if (id) {
                                markAsRead(id);
                            }
                        });
                    });
                }

                function fetchNotifications() {
                    fetch("{{ route('admin.notifications.fetch') }}", {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            updateBadge(data.unread_count);
                            renderNotificationList(data.notifications);
                        }
                    })
                    .catch(err => console.error('Notification fetch error:', err));
                }

                function markAsRead(id) {
                    fetch("{{ route('admin.notifications.mark-read') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ id: id })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            updateBadge(data.unread_count);
                        }
                    })
                    .catch(err => console.error('Mark read error:', err));
                }

                if (markAllBtn) {
                    markAllBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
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
                                updateBadge(0);
                                if (notifList) {
                                    notifList.querySelectorAll('.notif-item').forEach(el => el.classList.remove('unread'));
                                }
                            }
                        })
                        .catch(err => console.error('Mark all read error:', err));
                    });
                }

                // Initial fetch
                fetchNotifications();

                // Poll every 30 seconds
                setInterval(fetchNotifications, 30000);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
