@extends('admin.newgeneration-layout')

@section('title', 'Admin Dashboard - Products')

@section('content')
<style>
    /* Stats row for cards */
    /* Stats row for cards */
    .products-stats-row {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
        width: 100%;
        box-sizing: border-box;
    }

    .products-stat-card {
        background: #ffffff;
        border: 1.5px solid var(--gt-border);
        border-radius: 14px;
        padding: 12px 14px;
        box-shadow: var(--gt-shadow);
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 84px;
        min-width: 0;
        box-sizing: border-box;
    }

    .products-stat-icon-wrapper {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .products-stat-icon-wrapper i {
        width: 18px;
        height: 18px;
    }

    .products-stat-meta {
        display: flex;
        flex-direction: column;
        justify-content: center;
        flex: 1;
        min-width: 0;
    }

    .products-stat-title {
        font-size: 0.74rem;
        font-weight: 700;
        color: var(--gt-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        min-width: 0;
    }

    .products-stat-count {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--gt-text);
        line-height: 1.1;
        margin-bottom: 2px;
        word-break: break-word;
        min-width: 0;
    }

    .products-stat-growth {
        font-size: 0.7rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 100%;
        min-width: 0;
    }

    /* Colors and Accents for Stats */
    .stat-accent-total { background: #f3f4f6; color: #4b5563; }
    .stat-accent-active { background: #ecfdf5; color: #047857; }
    .stat-accent-outofstock { background: #fef2f2; color: #b91c1c; }
    .stat-accent-lowstock { background: #fffbe6; color: #d97706; }
    .stat-accent-draft { background: #f3e8ff; color: #7e22ce; }

    /* Main Layout: Full Width Products Section with Insights Row Below */
    .products-main-layout {
        display: flex;
        flex-direction: column;
        gap: 20px;
        width: 100%;
        box-sizing: border-box;
    }

    /* 1. Full-Width Main Products Section Card */
    .products-table-card {
        background: #ffffff;
        border: 1.5px solid var(--gt-border);
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: var(--gt-shadow);
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
    }

    /* 2. Bottom Insights & Top Selling Row (Side-by-side on desktop, stacked on mobile) */
    .products-insights-sidebar {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        width: 100%;
        box-sizing: border-box;
        align-items: stretch;
    }

    @media (max-width: 991.98px) {
        .products-insights-sidebar {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }

    .insight-card {
        background: #ffffff;
        border: 1.5px solid var(--gt-border);
        border-radius: 16px;
        padding: 16px;
        box-shadow: var(--gt-shadow);
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-width: 0;
    }

    /* Filters elements styling */
    .filters-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .search-input-wrapper {
        position: relative;
        flex: 1;
        min-width: 200px;
    }

    .search-input-wrapper input {
        width: 100%;
        padding-right: 40px;
    }

    .search-input-wrapper i {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gt-text-muted);
        width: 16px;
        height: 16px;
        pointer-events: none;
    }

    .gt-input {
        background: #fffdf9;
        border: 1.5px solid var(--gt-border);
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 0.85rem;
        color: var(--gt-text);
        outline: none;
        transition: all 0.2s;
        box-sizing: border-box;
        min-height: 38px;
    }

    .gt-input:focus {
        border-color: var(--gt-primary, #00969a);
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(0, 150, 154, 0.15);
    }

    .gt-btn-filter {
        background: #fffdf9;
        border: 1.5px solid var(--gt-border);
        border-radius: 10px;
        padding: 8px 16px;
        font-size: 0.85rem;
        color: var(--gt-text);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        transition: all 0.2s;
        min-height: 38px;
    }

    .gt-btn-filter:hover {
        background-color: var(--gt-primary-light);
        border-color: var(--gt-primary, #00969a);
    }

    /* Product Status Tabs */
    .status-tabs-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1.5px solid var(--gt-border);
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .status-tabs {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .status-tab-btn {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--gt-text-muted);
        padding: 10px 4px;
        border-bottom: 2.5px solid transparent;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-tab-btn span {
        background-color: #f3f4f6;
        color: #4b5563;
        font-size: 0.7rem;
        padding: 1px 6px;
        border-radius: 6px;
        font-weight: 700;
    }

    .status-tab-btn.active {
        color: var(--gt-primary);
        border-bottom-color: var(--gt-primary);
    }

    .status-tab-btn.active span {
        background-color: var(--gt-primary-light);
        color: var(--gt-primary);
    }

    /* Table styles */
    .gt-table-wrap {
        border: 1.5px solid var(--gt-border);
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 20px;
        background: #ffffff;
        box-sizing: border-box;
    }

    .gt-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 0.82rem;
    }

    .gt-table th {
        background-color: #fffaf3;
        color: var(--gt-text);
        font-weight: 800;
        padding: 12px 14px;
        border-bottom: 1.5px solid var(--gt-border);
        white-space: nowrap;
    }

    .gt-table td {
        padding: 12px 14px;
        border-bottom: 1px solid rgba(215, 166, 74, 0.1);
        color: var(--gt-text);
        vertical-align: middle;
    }

    .gt-table tr:last-child td {
        border-bottom: none;
    }

    /* Category Badge */
    .badge-category {
        background-color: #fff8ee;
        color: var(--gt-primary);
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        border: 1.5px solid rgba(215, 166, 74, 0.2);
        white-space: nowrap;
    }

    /* Status Badge */
    .badge-status {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-block;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .status-active { background-color: #ecfdf5; color: #047857; }
    .status-draft { background-color: #f3f4f6; color: #4b5563; }
    .status-lowstock { background-color: #fffbeb; color: #b45309; }
    .status-outofstock { background-color: #fef2f2; color: #b91c1c; }
    .status-inactive { background-color: #f3f4f6; color: #6b7280; }

    /* Quantity Colors */
    .qty-sufficient { color: #047857; font-weight: 700; }
    .qty-low { color: #b45309; font-weight: 700; }
    .qty-none { color: #b91c1c; font-weight: 700; }

    /* Action Buttons Row */
    .row-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-action-icon {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--gt-text-muted);
        width: 28px;
        height: 28px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .btn-action-icon:hover {
        background-color: var(--gt-primary-light);
        color: var(--gt-primary);
    }

    /* Doughnut Chart representation using conic-gradient */
    .doughnut-container {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 20px 0;
    }

    .doughnut-chart {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .doughnut-chart-inner {
        width: 96px;
        height: 96px;
        background: #ffffff;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(53, 27, 13, 0.05);
    }

    /* Insights legend */
    .legend-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 15px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.8rem;
    }

    .legend-label-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    /* Top selling list */
    .top-sellers-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 15px;
    }

    .top-seller-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .top-seller-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        min-width: 0;
    }

    .top-seller-image {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        object-fit: cover;
        border: 1px solid var(--gt-border);
    }

    .top-seller-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .top-seller-name {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--gt-primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .top-seller-sales {
        font-size: 0.68rem;
        color: var(--gt-text-muted);
    }

    .top-seller-revenue {
        font-size: 0.8rem;
        font-weight: 800;
        color: var(--gt-text);
        white-space: nowrap;
    }

    /* Modal Layout & Sticky Header/Footer Scrollability */
    .gt-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(53, 27, 13, 0.45);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 999;
        padding: 20px 12px;
        box-sizing: border-box;
    }

    .gt-modal.show {
        display: flex;
    }

    .gt-modal-dialog {
        background: #ffffff;
        border: 1.5px solid var(--gt-border);
        border-radius: 20px;
        width: 100%;
        max-width: 800px;
        box-shadow: 0 20px 50px rgba(53, 27, 13, 0.2);
        display: flex;
        flex-direction: column;
        max-height: calc(100vh - 40px);
        animation: modalFadeIn 0.3s ease;
        box-sizing: border-box;
        overflow: hidden;
    }

    .gt-modal-dialog form {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
        margin: 0;
    }

    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .gt-modal-header {
        padding: 18px 24px;
        border-bottom: 1.5px solid var(--gt-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        flex-shrink: 0;
    }

    .gt-modal-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--gt-primary);
    }

    .gt-modal-close {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--gt-text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        transition: background 0.2s;
    }

    .gt-modal-close:hover {
        background-color: var(--gt-primary-light);
    }

    .gt-modal-body {
        padding: 24px;
        padding-bottom: 36px;
        overflow-y: auto;
        flex: 1 1 auto;
        box-sizing: border-box;
        -webkit-overflow-scrolling: touch;
    }

    .gt-modal-footer {
        padding: 16px 24px;
        border-top: 1.5px solid var(--gt-border);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        background: #ffffff;
        flex-shrink: 0;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }

    .form-group-full {
        margin-bottom: 16px;
    }

    .gt-label {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--gt-text);
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .preview-thumbnail {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 6px;
        border: 1.5px solid var(--gt-border);
        margin-top: 6px;
    }

    /* Buttons inside modal */
    .gt-btn-primary {
        background: var(--gt-primary, #00969a);
        color: #ffffff;
        border: none;
        padding: 10px 20px;
        font-size: 0.85rem;
        font-weight: 700;
        border-radius: 10px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
        min-height: 38px;
    }

    .gt-btn-primary:hover { opacity: 0.95; }

    .gt-btn-outline {
        background: transparent;
        color: var(--gt-primary);
        border: 1.5px solid var(--gt-border);
        padding: 10px 20px;
        font-size: 0.85rem;
        font-weight: 700;
        border-radius: 10px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
        min-height: 38px;
    }

    .gt-btn-outline:hover {
        background-color: var(--gt-primary-light);
        border-color: #d7a64a;
    }

    /* Action Dropdown Menu */
    .action-dropdown-container {
        position: relative;
    }

    .action-dropdown-menu {
        position: absolute;
        right: 0;
        top: 32px;
        background: #ffffff;
        border: 1.5px solid var(--gt-border);
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(53, 27, 13, 0.08);
        min-width: 170px;
        z-index: 80;
        display: none;
        flex-direction: column;
        padding: 4px;
    }

    .action-dropdown-menu.show {
        display: flex;
    }

    .action-dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        color: var(--gt-text);
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 6px;
        transition: background 0.2s;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
    }

    .action-dropdown-item:hover {
        background-color: var(--gt-primary-light);
        color: var(--gt-primary);
    }

    .action-dropdown-item.text-danger:hover {
        background-color: #fef2f2;
        color: var(--gt-danger);
    }

    /* Pagination */
    .pagination-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .pagination-info {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--gt-text-muted);
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pagination-btn {
        background: #ffffff;
        border: 1.5px solid var(--gt-border);
        border-radius: 8px;
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gt-text);
        text-decoration: none;
        font-weight: 700;
        font-size: 0.85rem;
        transition: all 0.2s;
    }

    .pagination-btn:hover {
        background-color: var(--gt-primary-light);
        border-color: #d7a64a;
    }

    .pagination-btn.active {
        background: var(--gt-primary);
        color: #ffffff;
        border-color: var(--gt-primary);
    }

    .pagination-btn.disabled {
        opacity: 0.5;
        pointer-events: none;
    }

    /* Responsive Overrides for Mobile Admin Products */
    .mobile-product-cards-wrap {
        display: none;
    }

    @media (max-width: 1200px) {
        .products-stats-row {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .admin-header-actions {
            width: 100% !important;
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            margin-top: 10px !important;
        }
        .admin-header-actions > a:nth-child(1),
        .admin-header-actions > button:nth-child(2) {
            flex: 1 1 calc(50% - 4px) !important;
            justify-content: center !important;
            padding: 8px 12px !important;
            font-size: 0.82rem !important;
        }
        .admin-header-actions > a:last-child {
            width: 100% !important;
            justify-content: center !important;
            padding: 10px 14px !important;
            font-size: 0.85rem !important;
        }

        .products-stats-row {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            margin-bottom: 16px !important;
        }
        .products-stat-card {
            padding: 10px 12px !important;
            min-height: 72px !important;
            border-radius: 12px !important;
            gap: 10px !important;
            align-items: center !important;
        }
        .products-stat-card:nth-child(5) {
            grid-column: span 1 !important;
        }
        .products-stat-icon-wrapper {
            width: 40px !important;
            height: 40px !important;
            border-radius: 10px !important;
            flex-shrink: 0 !important;
        }
        .products-stat-icon-wrapper i,
        .products-stat-icon-wrapper svg {
            width: 20px !important;
            height: 20px !important;
        }
        .products-stat-title {
            font-size: 0.68rem !important;
        }
        .products-stat-count {
            font-size: 1.15rem !important;
        }
        .products-stat-growth {
            font-size: 0.65rem !important;
        }

        .filters-bar {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            margin-bottom: 16px !important;
        }
        .filters-bar select[name="category_id"],
        .filters-bar select[name="stock_status"] {
            flex: 1 1 calc(50% - 4px) !important;
            min-width: calc(50% - 4px) !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            height: 42px !important;
            min-height: 42px !important;
            border-radius: 10px !important;
            font-size: 0.85rem !important;
            padding: 0 12px !important;
        }
        .filters-bar select[name="price_type"] {
            width: 100% !important;
            flex: 1 1 100% !important;
            box-sizing: border-box !important;
            height: 42px !important;
            min-height: 42px !important;
            border-radius: 10px !important;
            font-size: 0.85rem !important;
            padding: 0 12px !important;
        }
        .search-input-wrapper {
            width: 100% !important;
            flex: 1 1 100% !important;
            min-width: 100% !important;
            position: relative !important;
        }
        .search-input-wrapper input {
            width: 100% !important;
            height: 42px !important;
            min-height: 42px !important;
            padding-right: 38px !important;
            border-radius: 10px !important;
            font-size: 0.85rem !important;
            box-sizing: border-box !important;
        }
        .search-input-wrapper i,
        .search-input-wrapper svg {
            position: absolute !important;
            right: 12px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            color: var(--gt-text-muted) !important;
            width: 18px !important;
            height: 18px !important;
            pointer-events: none !important;
        }
        .gt-btn-filter {
            width: 100% !important;
            min-height: 44px !important;
            justify-content: center !important;
            background: var(--gt-primary, #00969a) !important;
            color: #ffffff !important;
            border-radius: 10px !important;
            border: none !important;
            font-weight: 700 !important;
            font-size: 0.88rem !important;
        }
        .gt-btn-filter:hover,
        .gt-btn-filter:focus {
            background: var(--gt-primary-dark, #007c80) !important;
            color: #ffffff !important;
            border: none !important;
        }

        .status-tabs-row {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 10px !important;
            margin-bottom: 14px !important;
            padding-bottom: 10px !important;
        }
        .status-tabs {
            overflow-x: auto !important;
            white-space: nowrap !important;
            flex-wrap: nowrap !important;
            padding-bottom: 4px !important;
            width: 100% !important;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .status-tabs::-webkit-scrollbar {
            display: none;
        }
        .status-tab-btn {
            flex-shrink: 0 !important;
            padding: 6px 10px !important;
            font-size: 0.82rem !important;
        }
        .status-tabs-row > div:last-child {
            width: 100% !important;
            justify-content: space-between !important;
        }
        .status-tabs-row > div:last-child select {
            flex: 1 !important;
        }

        .gt-table-wrap {
            display: none !important;
        }
        .mobile-product-cards-wrap {
            display: flex !important;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 20px;
        }
        .products-table-card {
            padding: 14px 12px !important;
            border-radius: 14px !important;
        }

        .pagination-row {
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            gap: 10px !important;
            width: 100% !important;
            box-sizing: border-box !important;
            padding: 10px 0 !important;
        }

        .pagination-info {
            text-align: center !important;
            width: 100% !important;
            font-size: 0.78rem !important;
        }

        .pagination-controls {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        .pagination-controls > div {
            margin-right: 0 !important;
            margin-bottom: 4px !important;
            width: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .pagination-btn {
            min-width: 32px !important;
            width: 32px !important;
            height: 32px !important;
            font-size: 0.8rem !important;
            padding: 0 !important;
            box-sizing: border-box !important;
            flex-shrink: 0 !important;
        }

        .form-grid-3 {
            grid-template-columns: 1fr;
        }
        .form-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    .preview-remove-btn {
        position: absolute;
        top: -6px;
        right: -6px;
        width: 19px;
        height: 19px;
        border-radius: 50%;
        background: #ef4444;
        color: #ffffff;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 0;
        transition: background-color 0.15s ease, transform 0.15s ease;
        z-index: 5;
    }

    .preview-remove-btn:hover {
        background: #dc2626;
        transform: scale(1.12);
    }
</style>

<x-admin-page-header title="Products">
    <a href="{{ route('admin.products.export', request()->all()) }}" class="gt-btn-outline" style="min-height:38px;padding:0 16px;">
        <i data-lucide="download" style="width:16px;height:16px;"></i> Export
    </a>
    <button class="gt-btn-outline" onclick="openModal('importProductsModal')" style="min-height:38px;padding:0 16px;">
        <i data-lucide="upload" style="width:16px;height:16px;"></i> Import
    </button>
    <a href="{{ route('admin.products.create') }}" class="gt-btn-primary">
        <i data-lucide="plus"></i> Add New Product
    </a>
</x-admin-page-header>

<!-- Product Statistics Row -->
<div class="products-stats-row">
    <!-- Stat Card 1 -->
    <div class="products-stat-card">
        <div class="products-stat-icon-wrapper stat-accent-total">
            <i data-lucide="shopping-bag"></i>
        </div>
        <div class="products-stat-meta">
            <div>
                <div class="products-stat-title">Total Products</div>
                <div class="products-stat-count">{{ $totalProductsCount }}</div>
            </div>
            <div class="products-stat-growth" style="color: #047857;">
                <i data-lucide="trending-up" style="width:12px;height:12px;"></i> + 18.6% <span style="color:var(--gt-text-muted);">vs last week</span>
            </div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="products-stat-card">
        <div class="products-stat-icon-wrapper stat-accent-active">
            <i data-lucide="check-circle"></i>
        </div>
        <div class="products-stat-meta">
            <div>
                <div class="products-stat-title">Active Products</div>
                <div class="products-stat-count">{{ $activeProductsCount }}</div>
            </div>
            <div class="products-stat-growth" style="color: #047857;">
                <i data-lucide="trending-up" style="width:12px;height:12px;"></i> + 15.3% <span style="color:var(--gt-text-muted);">vs last week</span>
            </div>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="products-stat-card">
        <div class="products-stat-icon-wrapper stat-accent-outofstock">
            <i data-lucide="alert-octagon"></i>
        </div>
        <div class="products-stat-meta">
            <div>
                <div class="products-stat-title">Out of Stock</div>
                <div class="products-stat-count">{{ $outOfStockCount }}</div>
            </div>
            <div class="products-stat-growth" style="color: #b91c1c;">
                <i data-lucide="trending-down" style="width:12px;height:12px;"></i> - 8.7% <span style="color:var(--gt-text-muted);">vs last week</span>
            </div>
        </div>
    </div>

    <!-- Stat Card 4 -->
    <div class="products-stat-card">
        <div class="products-stat-icon-wrapper stat-accent-lowstock">
            <i data-lucide="alert-triangle"></i>
        </div>
        <div class="products-stat-meta">
            <div>
                <div class="products-stat-title">Low Stock</div>
                <div class="products-stat-count">{{ $lowStockCount }}</div>
            </div>
            <div class="products-stat-growth" style="color: #b45309;">
                <i data-lucide="trending-up" style="width:12px;height:12px;"></i> + 3.2% <span style="color:var(--gt-text-muted);">vs last week</span>
            </div>
        </div>
    </div>

    <!-- Stat Card 5 -->
    <div class="products-stat-card">
        <div class="products-stat-icon-wrapper stat-accent-draft">
            <i data-lucide="file-text"></i>
        </div>
        <div class="products-stat-meta">
            <div>
                <div class="products-stat-title">Draft Products</div>
                <div class="products-stat-count">{{ $draftProductsCount }}</div>
            </div>
            <div class="products-stat-growth" style="color: #047857;">
                <i data-lucide="trending-up" style="width:12px;height:12px;"></i> + 5.1% <span style="color:var(--gt-text-muted);">vs last week</span>
            </div>
        </div>
    </div>
</div>

<!-- Main Products & Insights Layout -->
<div class="products-main-layout">
    <!-- 1. Main Products Section (100% Width) -->
    <div class="products-table-card">
        <form action="{{ route('admin.products') }}" method="GET" id="filterForm">
            <!-- Filter inputs bar -->
            <div class="filters-bar">
                <select name="category_id" class="gt-input" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>

                <select name="stock_status" class="gt-input" onchange="this.form.submit()">
                    <option value="">All Stock Status</option>
                    <option value="in_stock" {{ request('stock_status') === 'in_stock' ? 'selected' : '' }}>In Stock</option>
                    <option value="low_stock" {{ request('stock_status') === 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                    <option value="out_of_stock" {{ request('stock_status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                </select>

                <select name="price_type" class="gt-input" onchange="this.form.submit()">
                    <option value="">All Price Types</option>
                    <option value="regular" {{ request('price_type') === 'regular' ? 'selected' : '' }}>Regular Price</option>
                    <option value="on_sale" {{ request('price_type') === 'on_sale' ? 'selected' : '' }}>On Sale</option>
                    <option value="free" {{ request('price_type') === 'free' ? 'selected' : '' }}>Free Products</option>
                </select>

                <div class="search-input-wrapper">
                    <input type="text" name="search" value="{{ request('search') }}" class="gt-input" placeholder="Search by product name, SKU..." onkeypress="if(event.key === 'Enter') this.form.submit();">
                    <i data-lucide="search"></i>
                </div>

                <button type="submit" class="gt-btn-filter">
                    <i data-lucide="filter"></i> Filters
                </button>
            </div>

            <!-- Tab elements row -->
            <div class="status-tabs-row">
                <div class="status-tabs">
                    <a href="{{ route('admin.products', array_merge(request()->except('status_tab'), ['status_tab' => 'all'])) }}" class="status-tab-btn {{ request('status_tab', 'all') === 'all' ? 'active' : '' }}">
                        All Products <span>{{ $allTabCount }}</span>
                    </a>
                    <a href="{{ route('admin.products', array_merge(request()->except('status_tab'), ['status_tab' => 'active'])) }}" class="status-tab-btn {{ request('status_tab') === 'active' ? 'active' : '' }}">
                        Active <span>{{ $activeTabCount }}</span>
                    </a>
                    <a href="{{ route('admin.products', array_merge(request()->except('status_tab'), ['status_tab' => 'draft'])) }}" class="status-tab-btn {{ request('status_tab') === 'draft' ? 'active' : '' }}">
                        Draft <span>{{ $draftTabCount }}</span>
                    </a>
                    <a href="{{ route('admin.products', array_merge(request()->except('status_tab'), ['status_tab' => 'out_of_stock'])) }}" class="status-tab-btn {{ request('status_tab') === 'out_of_stock' ? 'active' : '' }}">
                        Out of Stock <span>{{ $outOfStockTabCount }}</span>
                    </a>
                    <a href="{{ route('admin.products', array_merge(request()->except('status_tab'), ['status_tab' => 'low_stock'])) }}" class="status-tab-btn {{ request('status_tab') === 'low_stock' ? 'active' : '' }}">
                        Low Stock <span>{{ $lowStockTabCount }}</span>
                    </a>
                    <a href="{{ route('admin.products', array_merge(request()->except('status_tab'), ['status_tab' => 'featured'])) }}" class="status-tab-btn {{ request('status_tab') === 'featured' ? 'active' : '' }}">
                        Featured <span>{{ $featuredTabCount }}</span>
                    </a>
                </div>

                <div style="display:flex;align-items:center;gap:8px;">
                    <span style="font-size:0.78rem;font-weight:700;color:var(--gt-text-muted);">Sort by:</span>
                    <select name="sort" class="gt-input" style="padding:4px 8px;min-height:30px;font-size:0.8rem;" onchange="this.form.submit()">
                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Name A-Z</option>
                        <option value="name_desc" {{ request('sort') === 'name_desc' ? 'selected' : '' }}>Name Z-A</option>
                        <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price Low to High</option>
                        <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price High to Low</option>
                        <option value="stock_low" {{ request('sort') === 'stock_low' ? 'selected' : '' }}>Stock Low to High</option>
                        <option value="best_selling" {{ request('sort') === 'best_selling' ? 'selected' : '' }}>Best Selling</option>
                    </select>
                </div>
            </div>

            <!-- Invisible values for pagination inputs -->
            <input type="hidden" name="per_page" id="formPerPageInput" value="{{ request('per_page', 25) }}">
            <input type="hidden" name="status_tab" value="{{ request('status_tab', 'all') }}">
        </form>

        <!-- Table Grid -->
        <div class="gt-table-wrap">
            <div style="overflow-x:auto;">
                <table class="gt-table">
                    <thead>
                        <tr>
                            <th style="width:40px;">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $p)
                            <tr>
                                <td>
                                    <input type="checkbox" class="item-row-checkbox">
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <img src="{{ $p->image_url }}" class="top-seller-image" style="width:36px;height:36px;object-fit:cover;border-radius:6px;">
                                        <div style="display:flex;flex-direction:column;line-height:1.2;">
                                            <strong style="font-size:0.85rem;font-weight:700;color:var(--gt-primary);">{{ $p->name }}</strong>
                                            <span style="font-size:0.7rem;color:var(--gt-text-muted);">{{ Str::limit($p->description, 40) }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <code style="font-size:0.75rem;font-weight:700;color:var(--gt-text-muted);">{{ $p->sku }}</code>
                                </td>
                                <td>
                                    <span class="badge-category">{{ $p->category->name ?? 'None' }}</span>
                                </td>
                                <td style="font-weight:700;">
                                    @if($p->has_valid_sale)
                                        <div style="display:flex;flex-direction:column;line-height:1.2;">
                                            <span style="color:#047857;">PKR {{ number_format($p->sale_price) }}</span>
                                            <span style="text-decoration:line-through;font-size:0.68rem;color:var(--gt-text-muted);">PKR {{ number_format($p->weekly_price) }}</span>
                                        </div>
                                    @else
                                        <span>PKR {{ number_format($p->weekly_price) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->stock <= 0)
                                        <span class="qty-none">0</span>
                                    @elseif($p->stock <= $p->low_stock_threshold)
                                        <span class="qty-low">{{ $p->stock }}</span>
                                    @else
                                        <span class="qty-sufficient">{{ $p->stock }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-status {{ $p->status === 'active' ? 'status-active' : ($p->status === 'draft' ? 'status-draft' : 'status-inactive') }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex;flex-direction:column;line-height:1.2;white-space:nowrap;">
                                        <strong style="font-size:0.8rem;font-weight:700;">{{ $p->created_at->format('M d, Y') }}</strong>
                                        <span style="font-size:0.7rem;color:var(--gt-text-muted);">{{ $p->created_at->format('h:i A') }}</span>
                                    </div>
                                </td>
                                <td style="text-align:right;">
                                    <div class="row-actions" style="justify-content:flex-end;">
                                        <a href="{{ route('admin.products.show', $p->id) }}" class="btn-action-icon" title="View Detail">
                                            <i data-lucide="eye" style="width:14px;height:14px;"></i>
                                        </a>
                                        <button type="button" class="btn-action-icon" data-product="{{ json_encode($p) }}" onclick="openEditModal(JSON.parse(this.dataset.product))" title="Edit Product">
                                            <i data-lucide="edit-3" style="width:14px;height:14px;"></i>
                                        </button>
                                        
                                        <div class="action-dropdown-container">
                                            <button type="button" class="btn-action-icon" onclick="toggleRowMenu(event, 'dropmenu-{{ $p->id }}')">
                                                <i data-lucide="more-vertical" style="width:14px;height:14px;"></i>
                                            </button>
                                            <div class="action-dropdown-menu" id="dropmenu-{{ $p->id }}">
                                                <a href="{{ route('admin.products.show', $p->id) }}" class="action-dropdown-item">
                                                    <i data-lucide="eye" style="width:12px;height:12px;"></i> View Product
                                                </a>
                                                <button class="action-dropdown-item" data-product="{{ json_encode($p) }}" onclick="openEditModal(JSON.parse(this.dataset.product))">
                                                    <i data-lucide="edit-2" style="width:12px;height:12px;"></i> Edit Product
                                                </button>
                                                <button class="action-dropdown-item" onclick="openStockModal({{ $p->id }}, {{ $p->stock }})">
                                                    <i data-lucide="package" style="width:12px;height:12px;"></i> Manage Stock
                                                </button>
                                                
                                                <form action="{{ route('admin.products.toggle-featured', $p->id) }}" method="POST" style="display:none;" id="featuredForm-{{ $p->id }}">
                                                    @csrf
                                                </form>
                                                <button class="action-dropdown-item" onclick="document.getElementById('featuredForm-{{ $p->id }}').submit()">
                                                    <i data-lucide="star" style="width:12px;height:12px;"></i> {{ $p->is_featured ? 'Unfeature' : 'Feature Product' }}
                                                </button>

                                                <form action="{{ route('admin.products.toggle-status', $p->id) }}" method="POST" style="display:none;" id="statusForm-{{ $p->id }}">
                                                    @csrf
                                                    <input type="hidden" name="status" id="statusVal-{{ $p->id }}" value="">
                                                </form>
                                                
                                                @if($p->status === 'active')
                                                    <button class="action-dropdown-item" onclick="submitStatusVal({{ $p->id }}, 'draft')">
                                                        <i data-lucide="file-text" style="width:12px;height:12px;"></i> Move to Draft
                                                    </button>
                                                    <button class="action-dropdown-item" onclick="submitStatusVal({{ $p->id }}, 'inactive')">
                                                        <i data-lucide="slash" style="width:12px;height:12px;"></i> Deactivate
                                                    </button>
                                                @else
                                                    <button class="action-dropdown-item" onclick="submitStatusVal({{ $p->id }}, 'active')">
                                                        <i data-lucide="check" style="width:12px;height:12px;"></i> Activate
                                                    </button>
                                                @endif

                                                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" style="display:none;" id="deleteForm-{{ $p->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                                <button class="action-dropdown-item text-danger" onclick="confirmProductDelete({{ $p->id }}, '{{ addslashes($p->name) }}')">
                                                    <i data-lucide="trash-2" style="width:12px;height:12px;color:var(--gt-danger);"></i> Delete Product
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="text-align:center;padding:30px;color:var(--gt-text-muted);font-weight:600;">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Product Cards List (Shown on Mobile screens <= 768px) -->
        <div class="mobile-product-cards-wrap">
            @forelse($products as $p)
                <div style="background: #ffffff; border: 1.5px solid var(--gt-border); border-radius: 12px; padding: 12px; display: flex; flex-direction: column; gap: 8px; box-shadow: var(--gt-shadow);">
                    <!-- Top Row: Checkbox, 48px Image, Name, SKU, Status -->
                    <div style="display: flex; align-items: flex-start; gap: 10px;">
                        <input type="checkbox" class="item-row-checkbox" style="margin-top: 4px;">
                        <img src="{{ $p->image_url }}" alt="{{ $p->name }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px; border: 1.5px solid var(--gt-border); flex-shrink: 0;">
                        <div style="flex: 1; min-width: 0;">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 6px; margin-bottom: 2px;">
                                <strong style="font-size: 0.88rem; font-weight: 700; color: var(--gt-primary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $p->name }}</strong>
                                <span class="badge-status {{ $p->status === 'active' ? 'status-active' : ($p->status === 'draft' ? 'status-draft' : 'status-inactive') }}">
                                    {{ $p->status }}
                                </span>
                            </div>
                            <code style="font-size: 0.72rem; font-weight: 700; color: var(--gt-text-muted);">{{ $p->sku }}</code>
                        </div>
                    </div>

                    <!-- Middle Row: Category, Stock, Price -->
                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; background: #fffdf9; padding: 8px 10px; border-radius: 8px; border: 1px solid rgba(215, 166, 74, 0.15); font-size: 0.78rem;">
                        <div>
                            <span style="color: var(--gt-text-muted); font-size: 0.72rem;">Category:</span>
                            <span class="badge-category">{{ $p->category->name ?? 'None' }}</span>
                        </div>
                        <div>
                            <span style="color: var(--gt-text-muted); font-size: 0.72rem;">Stock:</span>
                            @if($p->stock <= 0)
                                <span class="qty-none">0</span>
                            @elseif($p->stock <= $p->low_stock_threshold)
                                <span class="qty-low">{{ $p->stock }}</span>
                            @else
                                <span class="qty-sufficient">{{ $p->stock }}</span>
                            @endif
                        </div>
                        <div>
                            <span style="color: var(--gt-text-muted); font-size: 0.72rem;">Price:</span>
                            @if($p->has_valid_sale)
                                <strong style="color: #047857;">PKR {{ number_format($p->sale_price) }}</strong>
                                <span style="text-decoration: line-through; font-size: 0.68rem; color: var(--gt-text-muted);">PKR {{ number_format($p->weekly_price) }}</span>
                            @else
                                <strong style="color: var(--gt-text);">PKR {{ number_format($p->weekly_price) }}</strong>
                            @endif
                        </div>
                    </div>

                    <!-- Bottom Row: Created Date + Actions -->
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 0.72rem; color: var(--gt-text-muted); padding-top: 2px;">
                        <span>Created: {{ $p->created_at->format('M d, Y') }}</span>
                        <div class="row-actions" style="justify-content: flex-end;">
                            <a href="{{ route('admin.products.show', $p->id) }}" class="btn-action-icon" title="View Detail">
                                <i data-lucide="eye" style="width:14px;height:14px;"></i>
                            </a>
                            <button type="button" class="btn-action-icon" data-product="{{ json_encode($p) }}" onclick="openEditModal(JSON.parse(this.dataset.product))" title="Edit Product">
                                <i data-lucide="edit-3" style="width:14px;height:14px;"></i>
                            </button>
                            
                            <div class="action-dropdown-container">
                                <button type="button" class="btn-action-icon" onclick="toggleRowMenu(event, 'dropmenu-mob-{{ $p->id }}')">
                                    <i data-lucide="more-vertical" style="width:14px;height:14px;"></i>
                                </button>
                                <div class="action-dropdown-menu" id="dropmenu-mob-{{ $p->id }}">
                                    <a href="{{ route('admin.products.show', $p->id) }}" class="action-dropdown-item">
                                        <i data-lucide="eye" style="width:12px;height:12px;"></i> View Product
                                    </a>
                                    <button class="action-dropdown-item" data-product="{{ json_encode($p) }}" onclick="openEditModal(JSON.parse(this.dataset.product))">
                                        <i data-lucide="edit-2" style="width:12px;height:12px;"></i> Edit Product
                                    </button>
                                    <button class="action-dropdown-item" onclick="openStockModal({{ $p->id }}, {{ $p->stock }})">
                                        <i data-lucide="package" style="width:12px;height:12px;"></i> Manage Stock
                                    </button>
                                    <button class="action-dropdown-item" onclick="document.getElementById('featuredForm-{{ $p->id }}').submit()">
                                        <i data-lucide="star" style="width:12px;height:12px;"></i> {{ $p->is_featured ? 'Unfeature' : 'Feature Product' }}
                                    </button>
                                    @if($p->status === 'active')
                                        <button class="action-dropdown-item" onclick="submitStatusVal({{ $p->id }}, 'draft')">
                                            <i data-lucide="file-text" style="width:12px;height:12px;"></i> Move to Draft
                                        </button>
                                        <button class="action-dropdown-item" onclick="submitStatusVal({{ $p->id }}, 'inactive')">
                                            <i data-lucide="slash" style="width:12px;height:12px;"></i> Deactivate
                                        </button>
                                    @else
                                        <button class="action-dropdown-item" onclick="submitStatusVal({{ $p->id }}, 'active')">
                                            <i data-lucide="check" style="width:12px;height:12px;"></i> Activate
                                        </button>
                                    @endif
                                    <button class="action-dropdown-item text-danger" onclick="confirmProductDelete({{ $p->id }}, '{{ addslashes($p->name) }}')">
                                        <i data-lucide="trash-2" style="width:12px;height:12px;color:var(--gt-danger);"></i> Delete Product
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div style="font-size: 0.85rem; color: var(--gt-text-muted); text-align: center; padding: 20px; background: #ffffff; border: 1.5px solid var(--gt-border); border-radius: 12px;">
                    No products found.
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="pagination-row">
            <div class="pagination-info">
                Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products
            </div>

            <div class="pagination-controls">
                <div style="display:flex;align-items:center;gap:8px;margin-right:16px;">
                    <select class="gt-input" style="padding:4px 8px;min-height:30px;font-size:0.8rem;" onchange="setPerPage(this.value)">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page', 25) == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                    <span style="font-size:0.8rem;color:var(--gt-text-muted);font-weight:600;">per page</span>
                </div>

                @if ($products->hasPages())
                    <a href="{{ $products->previousPageUrl() }}" class="pagination-btn {{ $products->onFirstPage() ? 'disabled' : '' }}">
                        <i data-lucide="chevron-left" style="width:16px;height:16px;"></i>
                    </a>
                    
                    @foreach ($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" class="pagination-btn {{ $page == $products->currentPage() ? 'active' : '' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $products->nextPageUrl() }}" class="pagination-btn {{ !$products->hasMorePages() ? 'disabled' : '' }}">
                        <i data-lucide="chevron-right" style="width:16px;height:16px;"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- 2. Bottom Widgets Row: Product Insights & Top Selling (Side-by-side on desktop, stacked on mobile) -->
    <div class="products-insights-sidebar">
        <!-- 1. Product Insights doughnut chart card -->
        <div class="insight-card">
            <h3 style="font-size:0.85rem;font-weight:800;color:var(--gt-primary);margin-bottom:12px;display:flex;align-items:center;gap:8px;">
                <i data-lucide="pie-chart" style="width:16px;height:16px;"></i> Product Insights
            </h3>
            
            @php
                $total = $totalProductsCount ?: 1;
                $activePct = ($activeProductsCount / $total) * 100;
                $lowPct = $activePct + (($lowStockCount / $total) * 100);
                $outPct = $lowPct + (($outOfStockCount / $total) * 100);
            @endphp
            
            <div class="doughnut-container">
                <div class="doughnut-chart" style="background: conic-gradient(#10b981 0% {{ $activePct }}%, #f59e0b {{ $activePct }}% {{ $lowPct }}%, #ef4444 {{ $lowPct }}% {{ $outPct }}%, #8a7355 {{ $outPct }}% 100%);">
                    <div class="doughnut-chart-inner">
                        <strong style="font-size:1.35rem;font-weight:800;color:var(--gt-text);">{{ $totalProductsCount }}</strong>
                        <span style="font-size:0.6rem;color:var(--gt-text-muted);font-weight:700;text-transform:uppercase;letter-spacing:0.02em;">Total Products</span>
                    </div>
                </div>
            </div>

            <div class="legend-list">
                <div class="legend-item">
                    <div class="legend-label-wrapper">
                        <span class="legend-dot" style="background:#10b981;"></span>
                        <span style="font-weight:600;color:var(--gt-text);">Active Products</span>
                    </div>
                    <strong style="color:var(--gt-text);">{{ $activeProductsCount }}</strong>
                </div>
                <div class="legend-item">
                    <div class="legend-label-wrapper">
                        <span class="legend-dot" style="background:#f59e0b;"></span>
                        <span style="font-weight:600;color:var(--gt-text);">Low Stock</span>
                    </div>
                    <strong style="color:var(--gt-text);">{{ $lowStockCount }}</strong>
                </div>
                <div class="legend-item">
                    <div class="legend-label-wrapper">
                        <span class="legend-dot" style="background:#ef4444;"></span>
                        <span style="font-weight:600;color:var(--gt-text);">Out of Stock</span>
                    </div>
                    <strong style="color:var(--gt-text);">{{ $outOfStockCount }}</strong>
                </div>
                <div class="legend-item">
                    <div class="legend-label-wrapper">
                        <span class="legend-dot" style="background:#8a7355;"></span>
                        <span style="font-weight:600;color:var(--gt-text);">Draft Products</span>
                    </div>
                    <strong style="color:var(--gt-text);">{{ $draftProductsCount }}</strong>
                </div>
            </div>

            <button type="button" class="gt-btn-outline" style="width:100%;margin-top:16px;padding:8px 12px;font-size:0.8rem;min-height:34px;">
                View All Insights
            </button>
        </div>

        <!-- 2. Top Selling Products Card -->
        <div class="insight-card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <h3 style="font-size:0.85rem;font-weight:800;color:var(--gt-primary);display:flex;align-items:center;gap:8px;margin:0;">
                    <i data-lucide="flame" style="width:16px;height:16px;color:#ef4444;"></i> Top Selling
                </h3>
                <form action="{{ route('admin.products') }}" method="GET" id="periodForm">
                    <select name="period" class="gt-input" style="padding:2px 6px;min-height:26px;font-size:0.75rem;border-radius:6px;" onchange="this.form.submit()">
                        <option value="this_week" {{ request('period') === 'this_week' ? 'selected' : '' }}>This Week</option>
                        <option value="this_month" {{ request('period', 'this_month') === 'this_month' ? 'selected' : '' }}>This Month</option>
                        <option value="last_3_months" {{ request('period') === 'last_3_months' ? 'selected' : '' }}>Last 3 Months</option>
                        <option value="this_year" {{ request('period') === 'this_year' ? 'selected' : '' }}>This Year</option>
                    </select>
                    <!-- Carry filters forward -->
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    @if(request('category_id')) <input type="hidden" name="category_id" value="{{ request('category_id') }}"> @endif
                </form>
            </div>

            <div class="top-sellers-list">
                @forelse($topSellingProducts as $item)
                    <div class="top-seller-item">
                        <div class="top-seller-meta">
                            @if($item['product']->image_path)
                                <img src="{{ asset($item['product']->image_path) }}" class="top-seller-image">
                            @else
                                <div class="top-seller-image" style="background:#f3f4f6;display:flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:800;">
                                    {{ strtoupper(substr($item['product']->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="top-seller-info">
                                <span class="top-seller-name" title="{{ $item['product']->name }}">{{ $item['product']->name }}</span>
                                <span class="top-seller-sales">Sold: {{ $item['qty'] }}</span>
                            </div>
                        </div>
                        <div class="top-seller-revenue">
                            PKR {{ number_format($item['revenue']) }}
                        </div>
                    </div>
                @empty
                    <div style="font-size:0.75rem;color:var(--gt-text-muted);text-align:center;padding:12px;font-weight:600;">No sales records found.</div>
                @endforelse
            </div>

            <button type="button" class="gt-btn-outline" style="width:100%;margin-top:16px;padding:8px 12px;font-size:0.8rem;min-height:34px;">
                View All Products
            </button>
        </div>
    </div>
</div>

<!-- ================= MODALS SECTION ================= -->

<!-- 1. Add Product Modal -->
<div class="gt-modal" id="addProductModal" onclick="closeModalOnOutsideClick(event, 'addProductModal')">
    <div class="gt-modal-dialog">
        <div class="gt-modal-header">
            <h2 class="gt-modal-title">Add New Product</h2>
            <button type="button" class="gt-modal-close" onclick="closeModal('addProductModal')">
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="gt-modal-body">
                <div class="form-grid-3">
                    <div>
                        <label class="gt-label">Product Name *</label>
                        <input type="text" name="name" required class="gt-input" style="width:100%;" placeholder="e.g. Baby Wipes">
                    </div>
                    <div>
                        <label class="gt-label">SKU</label>
                        <input type="text" name="sku" class="gt-input" style="width:100%;" placeholder="e.g. BT-P-0021">
                    </div>
                    <div>
                        <label class="gt-label">Category *</label>
                        <select name="category_id" required class="gt-input" style="width:100%;">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-grid-3">
                    <div>
                        <label class="gt-label">Regular Price *</label>
                        <input type="number" name="weekly_price" required class="gt-input" style="width:100%;" placeholder="Price in PKR">
                    </div>
                    <div>
                        <label class="gt-label">Sale Price</label>
                        <input type="number" name="sale_price" class="gt-input" style="width:100%;" placeholder="Sale Price in PKR">
                    </div>
                    <div>
                        <label class="gt-label">Cost Price</label>
                        <input type="number" name="cost_price" class="gt-input" style="width:100%;" placeholder="Cost Price in PKR">
                    </div>
                </div>

                <div class="form-grid-3">
                    <div>
                        <label class="gt-label">Stock Quantity *</label>
                        <input type="number" name="stock" value="10" required class="gt-input" style="width:100%;">
                    </div>
                    <div>
                        <label class="gt-label">Low Stock Threshold *</label>
                        <input type="number" name="low_stock_threshold" value="5" required class="gt-input" style="width:100%;">
                    </div>
                    <div>
                        <label class="gt-label">Status *</label>
                        <select name="status" class="gt-input" style="width:100%;">
                            <option value="active">Active</option>
                            <option value="draft">Draft</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div>
                        <label class="gt-label">Featured Status</label>
                        <div style="display:flex;align-items:center;gap:10px;margin-top:10px;">
                            <input type="checkbox" name="is_featured" value="1" id="addFeaturedInput">
                            <label for="addFeaturedInput" style="font-size:0.8rem;font-weight:700;color:var(--gt-text);">Display in Featured Section</label>
                        </div>
                    </div>
                    <div>
                        <label class="gt-label">Product Primary Image</label>
                        <input type="file" name="image_path" class="gt-input" style="width:100%;padding:4px 12px;">
                        <label class="gt-label" style="margin-top:10px;">Product Gallery (Optional)</label>
                        <input type="file" name="gallery_images[]" multiple class="gt-input" style="width:100%;padding:4px 12px;">
                        <span class="gt-hint">Select multiple images for the gallery.</span>
                    </div>
                </div>

                <div class="form-group-full">
                    <label class="gt-label">Short Description</label>
                    <textarea name="description" rows="2" class="gt-input" style="width:100%;font-family:inherit;" placeholder="Short preview text for cards..."></textarea>
                </div>

                <div class="form-group-full">
                    <label class="gt-label">Full Description</label>
                    <textarea name="long_description" rows="4" class="gt-input" style="width:100%;font-family:inherit;" placeholder="Detailed product specifications or descriptions..."></textarea>
                </div>

                <!-- Product Color Options -->
                <div style="margin-top:20px;border-top:1.5px dashed var(--gt-border);padding-top:16px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                        <h3 style="font-size:0.85rem;font-weight:800;color:var(--gt-primary);margin:0;text-transform:uppercase;">Product Color Options</h3>
                        <button type="button" id="addModalAddColorBtn" class="gt-btn-outline" style="min-height:32px;padding:0 12px;font-size:0.78rem;gap:6px;">
                            <i data-lucide="plus" style="width:14px;height:14px;"></i> Add Color
                        </button>
                    </div>
                    <span class="gt-hint" style="margin-bottom:10px;display:block;">Add color variations for this product. Leave empty if no color variations exist.</span>
                    <div id="addModalColorsContainer" style="display:flex;flex-direction:column;gap:10px;"></div>
                </div>

                <!-- SEO Section -->
                <div style="margin-top:20px;border-top:1.5px dashed var(--gt-border);padding-top:16px;">
                    <h3 style="font-size:0.85rem;font-weight:800;color:var(--gt-primary);margin-bottom:12px;text-transform:uppercase;">SEO Optimization</h3>
                    <div class="form-group-full">
                        <label class="gt-label">SEO Title</label>
                        <input type="text" name="meta_title" class="gt-input" style="width:100%;" placeholder="Meta title for Google listings...">
                    </div>
                    <div class="form-group-full" style="margin-bottom:0;">
                        <label class="gt-label">Meta Description</label>
                        <textarea name="meta_description" rows="2" class="gt-input" style="width:100%;font-family:inherit;" placeholder="Short snippet for Google search results..."></textarea>
                    </div>
                </div>
            </div>
            <div class="gt-modal-footer">
                <button type="button" class="gt-btn-outline" onclick="closeModal('addProductModal')">Cancel</button>
                <button type="submit" class="gt-btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Edit Product Modal -->
<div class="gt-modal" id="editProductModal" onclick="closeModalOnOutsideClick(event, 'editProductModal')">
    <div class="gt-modal-dialog">
        <div class="gt-modal-header">
            <h2 class="gt-modal-title">Edit Product</h2>
            <button type="button" class="gt-modal-close" onclick="closeModal('editProductModal')">
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="" method="POST" id="editProductForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="gt-modal-body">
                <div class="form-grid-3">
                    <div>
                        <label class="gt-label">Product Name *</label>
                        <input type="text" name="name" id="editProductName" required class="gt-input" style="width:100%;">
                    </div>
                    <div>
                        <label class="gt-label">SKU</label>
                        <input type="text" name="sku" id="editProductSku" class="gt-input" style="width:100%;">
                    </div>
                    <div>
                        <label class="gt-label">Category *</label>
                        <select name="category_id" id="editProductCategoryId" required class="gt-input" style="width:100%;">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-grid-3">
                    <div>
                        <label class="gt-label">Regular Price *</label>
                        <input type="number" name="weekly_price" id="editProductPrice" required class="gt-input" style="width:100%;">
                    </div>
                    <div>
                        <label class="gt-label">Sale Price</label>
                        <input type="number" name="sale_price" id="editProductSalePrice" class="gt-input" style="width:100%;">
                    </div>
                    <div>
                        <label class="gt-label">Cost Price</label>
                        <input type="number" name="cost_price" id="editProductCostPrice" class="gt-input" style="width:100%;">
                    </div>
                </div>

                <div class="form-grid-3">
                    <div>
                        <label class="gt-label">Stock Quantity *</label>
                        <input type="number" name="stock" id="editProductStock" required class="gt-input" style="width:100%;">
                    </div>
                    <div>
                        <label class="gt-label">Low Stock Threshold *</label>
                        <input type="number" name="low_stock_threshold" id="editProductThreshold" required class="gt-input" style="width:100%;">
                    </div>
                    <div>
                        <label class="gt-label">Status *</label>
                        <select name="status" id="editProductStatus" class="gt-input" style="width:100%;">
                            <option value="active">Active</option>
                            <option value="draft">Draft</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div>
                        <label class="gt-label" for="editProductVideoUrl">Product Video URL (Optional)</label>
                        <input type="url" name="intro_video_url" id="editProductVideoUrl" class="gt-input" style="width:100%;" placeholder="e.g. https://www.youtube.com/watch?v=dQw4w9WgXcQ or https://youtu.be/...">
                        <span class="gt-hint">Optional YouTube or Vimeo product video link.</span>

                        <div style="margin-top:16px;">
                            <label class="gt-label">Featured Status</label>
                            <div style="display:flex;align-items:center;gap:10px;margin-top:6px;">
                                <input type="checkbox" name="is_featured" value="1" id="editProductIsFeatured">
                                <label for="editProductIsFeatured" style="font-size:0.8rem;font-weight:700;color:var(--gt-text);">Display in Featured Section</label>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="gt-label">Product Primary Image</label>
                        <input type="file" id="editProductImageInput" name="image_path" class="gt-input" accept="image/*" style="width:100%;padding:4px 12px;">
                        <div id="editImagePreview" style="display:flex;align-items:center;gap:10px;margin-top:6px;"></div>

                        <label class="gt-label" style="margin-top:10px;">Product Gallery (Optional)</label>
                        <input type="file" id="editProductGalleryInput" name="gallery_images[]" multiple class="gt-input" accept="image/*" style="width:100%;padding:4px 12px;">
                        <span class="gt-hint">Upload new gallery images to add to product gallery.</span>
                        <div id="editGalleryPreview" style="display:flex;flex-wrap:wrap;gap:12px;margin-top:8px;"></div>
                        <div id="editNewGalleryPreview" style="display:none;flex-wrap:wrap;gap:12px;margin-top:8px;"></div>
                    </div>
                </div>

                <div class="form-group-full">
                    <label class="gt-label">Short Description</label>
                    <textarea name="description" id="editProductDescription" rows="2" class="gt-input" style="width:100%;font-family:inherit;"></textarea>
                </div>

                <div class="form-group-full">
                    <label class="gt-label">Full Description</label>
                    <textarea name="long_description" id="editProductLongDescription" rows="4" class="gt-input" style="width:100%;font-family:inherit;"></textarea>
                </div>

                <!-- Product Color Options -->
                <div style="margin-top:20px;border-top:1.5px dashed var(--gt-border);padding-top:16px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                        <h3 style="font-size:0.85rem;font-weight:800;color:var(--gt-primary);margin:0;text-transform:uppercase;">Product Color Options</h3>
                        <button type="button" id="editModalAddColorBtn" class="gt-btn-outline" style="min-height:32px;padding:0 12px;font-size:0.78rem;gap:6px;">
                            <i data-lucide="plus" style="width:14px;height:14px;"></i> Add Color
                        </button>
                    </div>
                    <span class="gt-hint" style="margin-bottom:10px;display:block;">Add color variations for this product. Leave empty if no color variations exist.</span>
                    <div id="editModalColorsContainer" style="display:flex;flex-direction:column;gap:10px;"></div>
                </div>

                <!-- SEO Section -->
                <div style="margin-top:20px;border-top:1.5px dashed var(--gt-border);padding-top:16px;">
                    <h3 style="font-size:0.85rem;font-weight:800;color:var(--gt-primary);margin-bottom:12px;text-transform:uppercase;">SEO Optimization</h3>
                    <div class="form-group-full">
                        <label class="gt-label">SEO Title</label>
                        <input type="text" name="meta_title" id="editProductMetaTitle" class="gt-input" style="width:100%;">
                    </div>
                    <div class="form-group-full" style="margin-bottom:0;">
                        <label class="gt-label">Meta Description</label>
                        <textarea name="meta_description" id="editProductMetaDescription" rows="2" class="gt-input" style="width:100%;font-family:inherit;"></textarea>
                    </div>
                </div>
            </div>
            <div class="gt-modal-footer">
                <button type="button" class="gt-btn-outline" onclick="closeModal('editProductModal')">Cancel</button>
                <button type="submit" class="gt-btn-primary">Update Product</button>
            </div>
        </form>
    </div>
</div>

<!-- 3. Manage Stock Modal -->
<div class="gt-modal" id="manageStockModal" onclick="closeModalOnOutsideClick(event, 'manageStockModal')">
    <div class="gt-modal-dialog" style="max-width:400px;">
        <div class="gt-modal-header">
            <h2 class="gt-modal-title">Manage Stock Inventory</h2>
            <button type="button" class="gt-modal-close" onclick="closeModal('manageStockModal')">
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="" method="POST" id="manageStockForm">
            @csrf
            <div class="gt-modal-body">
                <div class="form-group-full">
                    <label class="gt-label">Current Stock Count</label>
                    <input type="number" name="stock" id="manageStockCountInput" required class="gt-input" style="width:100%;">
                </div>
            </div>
            <div class="gt-modal-footer">
                <button type="button" class="gt-btn-outline" onclick="closeModal('manageStockModal')">Cancel</button>
                <button type="submit" class="gt-btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- 4. Import Products Modal -->
<div class="gt-modal" id="importProductsModal" onclick="closeModalOnOutsideClick(event, 'importProductsModal')">
    <div class="gt-modal-dialog" style="max-width:450px;">
        <div class="gt-modal-header">
            <h2 class="gt-modal-title">Import Products from CSV</h2>
            <button type="button" class="gt-modal-close" onclick="closeModal('importProductsModal')">
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="gt-modal-body">
                <div class="form-group-full">
                    <label class="gt-label">Select CSV File</label>
                    <input type="file" name="csv_file" required class="gt-input" style="width:100%;padding:4px 12px;">
                </div>
                <div style="background:#fffaf3;border:1px solid rgba(215, 166, 74, 0.25);border-radius:10px;padding:12px;font-size:0.75rem;color:var(--gt-text-muted);">
                    <strong>Required Columns:</strong><br>
                    Product Name, Price, Category, Status (active/draft/inactive)<br><br>
                    <strong>Optional Columns:</strong><br>
                    SKU, Sale Price, Cost Price, Stock, Low Stock Threshold, Description, Long Description
                </div>
            </div>
            <div class="gt-modal-footer">
                <button type="button" class="gt-btn-outline" onclick="closeModal('importProductsModal')">Cancel</button>
                <button type="submit" class="gt-btn-primary">Upload CSV</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Toggle row actions popover
        window.toggleRowMenu = function(event, menuId) {
            event.stopPropagation();
            document.querySelectorAll('.action-dropdown-menu').forEach(menu => {
                if (menu.id !== menuId) {
                    menu.classList.remove('show');
                }
            });
            document.getElementById(menuId).classList.toggle('show');
        };

        // Dismiss action dropdowns clicking outside
        document.addEventListener('click', () => {
            document.querySelectorAll('.action-dropdown-menu').forEach(menu => {
                menu.classList.remove('show');
            });
        });

        // Select All rows checkbox toggle
        const selectAll = document.getElementById('selectAllCheckbox');
        if (selectAll) {
            selectAll.addEventListener('change', () => {
                document.querySelectorAll('.item-row-checkbox').forEach(cb => {
                    cb.checked = selectAll.checked;
                });
            });
        }

        // Custom pagination items limit submit
        window.setPerPage = function(perPage) {
            document.getElementById('formPerPageInput').value = perPage;
            document.getElementById('filterForm').submit();
        };

        // Modal triggers
        window.openModal = function(modalId) {
            const m = document.getElementById(modalId);
            if (m) {
                m.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        };

        window.closeModal = function(modalId) {
            const m = document.getElementById(modalId);
            if (m) {
                m.classList.remove('show');
                document.body.style.overflow = '';
            }
            if (modalId === 'editProductModal' && typeof window.resetEditModalNewImages === 'function') {
                window.resetEditModalNewImages();
            }
        };

        window.closeModalOnOutsideClick = function(event, modalId) {
            if (event.target === document.getElementById(modalId)) {
                closeModal(modalId);
            }
        };

        // Fast status form submitter helper
        window.submitStatusVal = function(productId, status) {
            const form = document.getElementById(`statusForm-${productId}`);
            const input = document.getElementById(`statusVal-${productId}`);
            input.value = status;
            form.submit();
        };

        // Helper function for building dynamic color row in modals
        function buildModalColorRowHtml(prefix, idx, cName = '', cCode = '#dc2626') {
            return `
                <div class="color-row" style="display:flex;align-items:center;gap:10px;background:#fffdf9;padding:8px 12px;border-radius:10px;border:1.5px solid var(--gt-border);">
                    <div style="flex:1;">
                        <label class="gt-label" style="font-size:0.65rem;margin-bottom:2px;">Color Name</label>
                        <input type="text" name="colors[${idx}][name]" value="${cName}" class="gt-input" placeholder="e.g. Red, Black, White" required style="width:100%;">
                    </div>
                    <div style="width:150px;">
                        <label class="gt-label" style="font-size:0.65rem;margin-bottom:2px;">Color Hex Code</label>
                        <div style="display:flex;align-items:center;gap:6px;">
                            <input type="color" class="color-picker-input" value="${cCode}" style="width:32px;height:32px;padding:0;border:none;border-radius:6px;cursor:pointer;background:none;">
                            <input type="text" name="colors[${idx}][code]" value="${cCode}" class="gt-input color-code-input" placeholder="#HEX" style="width:90px;">
                        </div>
                    </div>
                    <div style="padding-top:16px;">
                        <button type="button" class="remove-color-btn" title="Remove color" style="background:#fee2e2;color:#dc2626;border:none;width:32px;height:32px;border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                            <i data-lucide="trash-2" style="width:14px;height:14px;"></i>
                        </button>
                    </div>
                </div>
            `;
        }

        // Color Listeners for Modal Color Containers
        ['addModal', 'editModal'].forEach(modalKey => {
            const container = document.getElementById(`${modalKey}ColorsContainer`);
            const btn = document.getElementById(`${modalKey}AddColorBtn`);

            if (btn && container) {
                btn.addEventListener('click', function() {
                    const idx = container.children.length;
                    const temp = document.createElement('div');
                    temp.innerHTML = buildModalColorRowHtml(modalKey, idx);
                    const row = temp.firstElementChild;
                    container.appendChild(row);
                    if (window.lucide) lucide.createIcons();
                });

                container.addEventListener('click', function(e) {
                    const removeBtn = e.target.closest('.remove-color-btn');
                    if (removeBtn) {
                        const row = removeBtn.closest('.color-row');
                        if (row) row.remove();
                    }
                });

                container.addEventListener('input', function(e) {
                    if (e.target.classList.contains('color-picker-input')) {
                        const row = e.target.closest('.color-row');
                        if (row) {
                            const codeInput = row.querySelector('.color-code-input');
                            if (codeInput) codeInput.value = e.target.value;
                        }
                    } else if (e.target.classList.contains('color-code-input')) {
                        const row = e.target.closest('.color-row');
                        if (row) {
                            const pickerInput = row.querySelector('.color-picker-input');
                            if (pickerInput && /^#[0-9A-F]{6}$/i.test(e.target.value)) {
                                pickerInput.value = e.target.value;
                            }
                        }
                    }
                });
            }
        });

        // Edit Product Modal - Image Management (Primary & Gallery Previews with Individual Removal)
        const editPrimaryInput = document.getElementById('editProductImageInput');
        const editGalleryInput = document.getElementById('editProductGalleryInput');
        const editImagePreview = document.getElementById('editImagePreview');
        const editGalleryContainer = document.getElementById('editGalleryPreview');
        const editNewGalleryPreview = document.getElementById('editNewGalleryPreview');

        let editPrimaryObjectUrl = null;
        let editNewGalleryObjectUrls = [];
        let editCurrentNewGalleryFiles = [];
        let existingPrimaryDismissed = false;

        function isImageFile(file) {
            return file && (file.type.startsWith('image/') || /\.(jpe?g|png|webp|gif|bmp|jfif|svg)$/i.test(file.name));
        }

        function resetEditModalNewImages() {
            if (editPrimaryObjectUrl) {
                URL.revokeObjectURL(editPrimaryObjectUrl);
                editPrimaryObjectUrl = null;
            }
            if (editPrimaryInput) {
                editPrimaryInput.value = '';
            }
            const newPrimaryImg = document.getElementById('editNewPrimaryImg');
            if (newPrimaryImg) newPrimaryImg.src = '';
            const newPrimaryWrapper = document.getElementById('editNewPrimaryWrapper');
            if (newPrimaryWrapper) newPrimaryWrapper.style.display = 'none';

            editNewGalleryObjectUrls.forEach(url => URL.revokeObjectURL(url));
            editNewGalleryObjectUrls = [];
            editCurrentNewGalleryFiles = [];
            if (editGalleryInput) {
                editGalleryInput.value = '';
            }
            if (editNewGalleryPreview) {
                editNewGalleryPreview.innerHTML = '';
                editNewGalleryPreview.style.display = 'none';
            }
        }
        window.resetEditModalNewImages = resetEditModalNewImages;

        function syncEditGalleryInput() {
            if (!editGalleryInput) return;
            try {
                const dt = new DataTransfer();
                editCurrentNewGalleryFiles.forEach(file => dt.items.add(file));
                editGalleryInput.files = dt.files;
            } catch (err) {
                console.warn('DataTransfer not supported:', err);
            }
            if (editCurrentNewGalleryFiles.length === 0) {
                editGalleryInput.value = '';
            }
        }

        function renderEditNewGalleryPreviews() {
            if (!editNewGalleryPreview) return;

            editNewGalleryObjectUrls.forEach(url => URL.revokeObjectURL(url));
            editNewGalleryObjectUrls = [];
            editNewGalleryPreview.innerHTML = '';

            if (editCurrentNewGalleryFiles.length === 0) {
                editNewGalleryPreview.style.display = 'none';
                return;
            }

            editNewGalleryPreview.style.display = 'flex';

            editCurrentNewGalleryFiles.forEach((file, index) => {
                const objectUrl = URL.createObjectURL(file);
                editNewGalleryObjectUrls.push(objectUrl);

                const itemDiv = document.createElement('div');
                itemDiv.style.cssText = 'position:relative;display:inline-block;margin-top:4px;';

                const img = document.createElement('img');
                img.src = objectUrl;
                img.alt = file.name || 'New gallery preview';
                img.title = file.name || '';
                img.style.cssText = 'width:55px;height:55px;object-fit:cover;border-radius:6px;border:1.5px solid var(--gt-border);display:block;';

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'preview-remove-btn';
                removeBtn.title = 'Remove image';
                removeBtn.setAttribute('aria-label', 'Remove image');
                removeBtn.innerHTML = '<svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';

                removeBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    editCurrentNewGalleryFiles.splice(index, 1);
                    syncEditGalleryInput();
                    renderEditNewGalleryPreviews();
                });

                itemDiv.appendChild(img);
                itemDiv.appendChild(removeBtn);
                editNewGalleryPreview.appendChild(itemDiv);
            });
        }

        if (editGalleryInput) {
            editGalleryInput.addEventListener('change', function() {
                const files = this.files;
                if (files && files.length > 0) {
                    editCurrentNewGalleryFiles = Array.from(files).filter(isImageFile);
                } else {
                    editCurrentNewGalleryFiles = [];
                }
                syncEditGalleryInput();
                renderEditNewGalleryPreviews();
            });
        }

        if (editPrimaryInput) {
            editPrimaryInput.addEventListener('change', function() {
                if (editPrimaryObjectUrl) {
                    URL.revokeObjectURL(editPrimaryObjectUrl);
                    editPrimaryObjectUrl = null;
                }

                const file = this.files && this.files[0];
                const newPrimaryWrapper = document.getElementById('editNewPrimaryWrapper');
                const newPrimaryImg = document.getElementById('editNewPrimaryImg');
                const existingPrimaryWrapper = document.getElementById('editExistingPrimaryWrapper');
                const noPrimaryText = document.getElementById('editNoPrimaryText');

                if (file && isImageFile(file)) {
                    editPrimaryObjectUrl = URL.createObjectURL(file);
                    if (newPrimaryImg) newPrimaryImg.src = editPrimaryObjectUrl;
                    if (newPrimaryWrapper) newPrimaryWrapper.style.display = 'inline-block';
                    if (existingPrimaryWrapper) existingPrimaryWrapper.style.display = 'none';
                    if (noPrimaryText) noPrimaryText.style.display = 'none';
                } else {
                    if (newPrimaryImg) newPrimaryImg.src = '';
                    if (newPrimaryWrapper) newPrimaryWrapper.style.display = 'none';
                    if (editPrimaryInput) editPrimaryInput.value = '';
                    if (!existingPrimaryDismissed && existingPrimaryWrapper) {
                        existingPrimaryWrapper.style.display = 'inline-block';
                    } else if (noPrimaryText) {
                        noPrimaryText.style.display = 'inline-block';
                    }
                }
            });
        }

        const editProductFormElem = document.getElementById('editProductForm');
        if (editProductFormElem) {
            editProductFormElem.addEventListener('reset', function() {
                resetEditModalNewImages();
            });
        }

        // Edit Modal dynamic values injector
        window.openEditModal = function(p) {
            existingPrimaryDismissed = false;
            resetEditModalNewImages();

            const form = document.getElementById('editProductForm');
            form.action = `/admin/products/${p.id}`;

            document.getElementById('editProductName').value = p.name;
            document.getElementById('editProductSku').value = p.sku || '';
            document.getElementById('editProductCategoryId').value = p.category_id || '';
            document.getElementById('editProductPrice').value = p.weekly_price;
            document.getElementById('editProductSalePrice').value = (p.sale_price && parseFloat(p.sale_price) < parseFloat(p.weekly_price)) ? p.sale_price : '';
            document.getElementById('editProductCostPrice').value = p.cost_price || '';
            document.getElementById('editProductStock').value = p.stock || 0;
            document.getElementById('editProductThreshold').value = p.low_stock_threshold || 5;
            document.getElementById('editProductStatus').value = p.status || 'active';
            
            // Featured status
            document.getElementById('editProductIsFeatured').checked = (parseInt(p.is_featured) === 1);
            
            // Video URL
            document.getElementById('editProductVideoUrl').value = p.intro_video_url || '';

            document.getElementById('editProductDescription').value = p.description || '';
            document.getElementById('editProductLongDescription').value = p.long_description || '';
            document.getElementById('editProductMetaTitle').value = p.meta_title || '';
            document.getElementById('editProductMetaDescription').value = p.meta_description || '';

            // Populate colors in edit modal
            const editColorsContainer = document.getElementById('editModalColorsContainer');
            if (editColorsContainer) {
                editColorsContainer.innerHTML = '';
                let colorsList = p.colors || [];
                if ((!colorsList || colorsList.length === 0) && p.instructor) {
                    try {
                        const parsed = typeof p.instructor === 'string' ? JSON.parse(p.instructor) : p.instructor;
                        if (parsed && parsed.colors) colorsList = parsed.colors;
                    } catch(e) {}
                }

                if (Array.isArray(colorsList) && colorsList.length > 0) {
                    colorsList.forEach((col, idx) => {
                        const cName = typeof col === 'object' ? (col.name || '') : String(col);
                        const cCode = typeof col === 'object' ? (col.code || '#111111') : '#111111';
                        const temp = document.createElement('div');
                        temp.innerHTML = buildModalColorRowHtml('editModal', idx, cName, cCode);
                        editColorsContainer.appendChild(temp.firstElementChild);
                    });
                    if (window.lucide) lucide.createIcons();
                }
            }

            // Populate gallery preview in edit modal
            if (editGalleryContainer) {
                editGalleryContainer.innerHTML = '';
                let galleryList = p.gallery || [];
                if ((!galleryList || galleryList.length === 0) && p.instructor) {
                    try {
                        const parsed = typeof p.instructor === 'string' ? JSON.parse(p.instructor) : p.instructor;
                        if (parsed && parsed.gallery) galleryList = parsed.gallery;
                    } catch(e) {}
                }
                if (Array.isArray(galleryList) && galleryList.length > 0) {
                    galleryList.forEach(gImg => {
                        const src = gImg.startsWith('http') ? gImg : ('/' + gImg.replace(/^\//, ''));
                        const temp = document.createElement('div');
                        temp.className = 'edit-gallery-item';
                        temp.style.cssText = 'position:relative;display:inline-block;margin-top:4px;';
                        temp.innerHTML = `
                            <img src="${src}" style="width:55px;height:55px;object-fit:cover;border-radius:6px;border:1.5px solid var(--gt-border);display:block;">
                            <button type="button" class="preview-remove-btn" title="Remove image" aria-label="Remove image">
                                <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                            </button>
                            <input type="checkbox" name="remove_gallery_images[]" value="${gImg}" style="display:none;">
                        `;
                        const removeBtn = temp.querySelector('.preview-remove-btn');
                        const checkbox = temp.querySelector('input[type="checkbox"]');
                        removeBtn.addEventListener('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            checkbox.checked = true;
                            temp.style.display = 'none';
                        });
                        editGalleryContainer.appendChild(temp);
                    });
                }
            }

            // Image Preview in edit modal
            if (editImagePreview) {
                editImagePreview.innerHTML = '';

                if (p.image_url) {
                    const existingWrapper = document.createElement('div');
                    existingWrapper.id = 'editExistingPrimaryWrapper';
                    existingWrapper.style.cssText = 'position:relative;display:inline-block;margin-top:4px;';
                    existingWrapper.innerHTML = `
                        <img src="${p.image_url}" class="preview-thumbnail" style="display:block;margin-top:0;">
                        <button type="button" class="preview-remove-btn" id="editExistingPrimaryRemoveBtn" title="Remove image" aria-label="Remove image">
                            <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    `;
                    const removeBtn = existingWrapper.querySelector('#editExistingPrimaryRemoveBtn');
                    removeBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        existingPrimaryDismissed = true;
                        existingWrapper.style.display = 'none';
                        const noPrimaryText = document.getElementById('editNoPrimaryText');
                        const newPrimaryWrapper = document.getElementById('editNewPrimaryWrapper');
                        if (noPrimaryText && (!newPrimaryWrapper || newPrimaryWrapper.style.display === 'none')) {
                            noPrimaryText.style.display = 'inline-block';
                        }
                    });
                    editImagePreview.appendChild(existingWrapper);
                }

                // Placeholder text if no image
                const noText = document.createElement('span');
                noText.id = 'editNoPrimaryText';
                noText.style.cssText = `font-size:0.72rem;color:var(--gt-text-muted);display:${p.image_url ? 'none' : 'inline-block'};`;
                noText.textContent = 'No image uploaded';
                editImagePreview.appendChild(noText);

                // Container for newly selected replacement primary image
                const newWrapper = document.createElement('div');
                newWrapper.id = 'editNewPrimaryWrapper';
                newWrapper.style.cssText = 'position:relative;display:none;margin-top:4px;';
                newWrapper.innerHTML = `
                    <img id="editNewPrimaryImg" src="" class="preview-thumbnail" style="display:block;margin-top:0;">
                    <button type="button" class="preview-remove-btn" id="editNewPrimaryRemoveBtn" title="Remove image" aria-label="Remove image">
                        <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                `;
                const newRemoveBtn = newWrapper.querySelector('#editNewPrimaryRemoveBtn');
                newRemoveBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (editPrimaryObjectUrl) {
                        URL.revokeObjectURL(editPrimaryObjectUrl);
                        editPrimaryObjectUrl = null;
                    }
                    if (editPrimaryInput) editPrimaryInput.value = '';
                    const newPrimaryImg = document.getElementById('editNewPrimaryImg');
                    if (newPrimaryImg) newPrimaryImg.src = '';
                    newWrapper.style.display = 'none';

                    const existingWrapper = document.getElementById('editExistingPrimaryWrapper');
                    const noPrimaryText = document.getElementById('editNoPrimaryText');
                    if (!existingPrimaryDismissed && existingWrapper) {
                        existingWrapper.style.display = 'inline-block';
                    } else if (noPrimaryText) {
                        noPrimaryText.style.display = 'inline-block';
                    }
                });
                editImagePreview.appendChild(newWrapper);
            }

            openModal('editProductModal');
        };

        // Manage Stock Modal dynamic values injector
        window.openStockModal = function(id, stock) {
            const form = document.getElementById('manageStockForm');
            form.action = `/admin/products/${id}/update-stock`;
            document.getElementById('manageStockCountInput').value = stock;
            openModal('manageStockModal');
        };

        // Delete warnings validation checks
        window.confirmProductDelete = function(id, name) {
            if (confirm(`Are you sure you want to permanently delete product "${name}"?`)) {
                document.getElementById(`deleteForm-${id}`).submit();
            }
        };
    });
</script>
@endsection
