@extends('admin.newgeneration-layout')

@section('title', 'Admin Dashboard - Categories')

@section('content')
<style>
    /* Stats row */
    .categories-stats-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 24px;
        width: 100%;
        box-sizing: border-box;
    }

    .categories-stat-card {
        background: #ffffff;
        border: 1.5px solid var(--gt-border);
        border-radius: 16px;
        padding: 18px;
        box-shadow: var(--gt-shadow);
        display: flex;
        align-items: flex-start;
        gap: 14px;
        min-height: 110px;
        min-width: 0;
        box-sizing: border-box;
    }

    .categories-stat-icon-wrapper {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #e6f4f4;
        border: 1.5px solid rgba(0, 150, 154, 0.2);
    }

    .categories-stat-icon-wrapper i {
        width: 22px;
        height: 22px;
        color: var(--gt-primary, #00969a);
    }

    .categories-stat-meta {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex: 1;
        min-width: 0;
    }

    .categories-stat-title {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--gt-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }

    .categories-stat-count {
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--gt-text);
        line-height: 1.1;
        margin-bottom: 6px;
    }

    .categories-stat-desc {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--gt-text-muted);
        white-space: nowrap;
    }

    /* Master Card */
    .categories-container-card {
        background: #ffffff;
        border: 1.5px solid var(--gt-border);
        border-radius: 20px;
        padding: 24px;
        box-shadow: var(--gt-shadow);
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
    }

    /* Filter Row */
    .filters-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .filters-left {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
        min-width: 280px;
        max-width: 650px;
    }

    .filters-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .gt-input {
        background: #fffdf9;
        border: 1.5px solid var(--gt-border);
        border-radius: 10px;
        padding: 8px 14px;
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

    .search-input-wrapper {
        position: relative;
        flex: 1;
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
        font-size: 0.85rem;
    }

    .gt-table th {
        background-color: #fffaf3;
        color: var(--gt-text);
        font-weight: 800;
        padding: 14px 16px;
        border-bottom: 1.5px solid var(--gt-border);
        white-space: nowrap;
    }

    .gt-table td {
        padding: 14px 16px;
        border-bottom: 1px solid rgba(215, 166, 74, 0.1);
        color: var(--gt-text);
        vertical-align: middle;
    }

    .gt-table tr:last-child td {
        border-bottom: none;
    }

    /* Category thumbnail badge */
    .category-thumbnail-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .category-image {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 1.5px solid var(--gt-border);
        background-color: #fffcf8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: var(--gt-primary);
        font-size: 0.85rem;
    }

    .category-meta-info {
        display: flex;
        flex-direction: column;
        line-height: 1.3;
    }

    .category-meta-info strong {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--gt-primary);
    }

    .category-meta-info span {
        font-size: 0.72rem;
        color: var(--gt-text-muted);
    }

    /* Actions dropdown trigger */
    .row-actions-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .row-btn-action {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--gt-text-muted);
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .row-btn-action:hover {
        background-color: var(--gt-primary-light);
        color: var(--gt-primary);
    }

    .action-dropdown-container {
        position: relative;
    }

    .action-dropdown-menu {
        position: absolute;
        right: 0;
        top: 36px;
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

    /* Modal dialog */
    .gt-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(53, 27, 13, 0.4);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 500;
        padding: 20px;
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
        max-width: 520px;
        box-shadow: 0 20px 50px rgba(53, 27, 13, 0.15);
        display: flex;
        flex-direction: column;
        max-height: 90vh;
        animation: modalFadeIn 0.3s ease;
        box-sizing: border-box;
    }

    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .gt-modal-header {
        padding: 16px 24px;
        border-bottom: 1.5px solid var(--gt-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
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
        color: var(--gt-primary);
    }

    .gt-modal-body {
        padding: 24px;
        overflow-y: auto;
        flex: 1;
        box-sizing: border-box;
    }

    .gt-modal-footer {
        padding: 16px 24px;
        border-top: 1.5px solid var(--gt-border);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    .form-group-full {
        margin-bottom: 16px;
    }

    .gt-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--gt-text);
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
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

    .gt-btn-primary:hover {
        background-color: var(--gt-primary-dark, #007c80);
    }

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
        border-color: var(--gt-primary, #00969a);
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
        border-color: var(--gt-primary, #00969a);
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

    .mobile-category-cards-wrap {
        display: none;
    }

    @media (max-width: 768px) {
        .admin-header-actions {
            width: 100% !important;
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            margin-top: 10px !important;
        }
        .admin-header-actions > button,
        .admin-header-actions > a {
            width: 100% !important;
            justify-content: center !important;
            padding: 10px 14px !important;
            font-size: 0.85rem !important;
        }

        .categories-stats-row {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 10px !important;
            margin-bottom: 16px !important;
        }

        .categories-stat-card {
            padding: 12px 12px !important;
            min-height: 92px !important;
            border-radius: 12px !important;
            gap: 8px !important;
            align-items: flex-start !important;
            box-sizing: border-box !important;
            min-width: 0 !important;
        }

        .categories-stat-card:nth-child(3) {
            grid-column: span 1 !important;
        }

        .categories-stat-icon-wrapper {
            width: 36px !important;
            height: 36px !important;
            border-radius: 10px !important;
            background: #e6f4f4 !important;
            border: none !important;
            flex-shrink: 0 !important;
            margin-top: 2px !important;
        }

        .categories-stat-icon-wrapper i,
        .categories-stat-icon-wrapper svg {
            width: 18px !important;
            height: 18px !important;
            color: var(--gt-primary, #00969a) !important;
        }

        .categories-stat-meta {
            min-width: 0 !important;
            flex: 1 !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: flex-start !important;
            overflow: hidden !important;
        }

        .categories-stat-title {
            font-size: 0.68rem !important;
            line-height: 1.25 !important;
            margin-bottom: 2px !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
        }

        .categories-stat-count {
            font-size: 1.25rem !important;
            line-height: 1.1 !important;
            margin-bottom: 2px !important;
        }

        .categories-stat-desc {
            font-size: 0.68rem !important;
            line-height: 1.35 !important;
            white-space: normal !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        .categories-container-card {
            padding: 14px 12px !important;
            border-radius: 14px !important;
        }

        .filters-bar {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 10px !important;
            margin-bottom: 16px !important;
        }

        .filters-left {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
            gap: 8px !important;
        }

        .filters-right {
            display: flex !important;
            width: 100% !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 6px !important;
        }

        .filters-right span {
            font-size: 0.8rem !important;
        }

        .filters-right select {
            width: 100% !important;
            height: 42px !important;
            min-height: 42px !important;
            border-radius: 10px !important;
            font-size: 0.85rem !important;
        }

        .search-input-wrapper {
            width: 100% !important;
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

        .gt-table-wrap {
            display: none !important;
        }

        .mobile-category-cards-wrap {
            display: flex !important;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 16px;
        }

        .mobile-category-card {
            background: #ffffff;
            border: 1.5px solid var(--gt-border);
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: 0 2px 6px rgba(11, 19, 37, 0.03);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .mobile-cat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .mobile-cat-info {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            flex: 1;
        }

        .mobile-cat-img {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid var(--gt-border);
            flex-shrink: 0;
        }

        .mobile-cat-names {
            display: flex;
            flex-direction: column;
            min-width: 0;
            flex: 1;
        }

        .mobile-cat-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--gt-primary, #00969a);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mobile-cat-slug {
            font-size: 0.72rem;
            color: var(--gt-text-muted);
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
            width: fit-content;
            margin-top: 2px;
        }

        .mobile-cat-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .mobile-cat-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 8px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            font-size: 0.78rem;
            color: var(--gt-text-muted);
        }

        .pagination-row {
            flex-direction: column !important;
            align-items: center !important;
            gap: 12px !important;
        }
    }
</style>

<x-admin-page-header title="Categories">
    <button class="gt-btn-primary" onclick="openModal('addCategoryModal')">
        <i data-lucide="plus"></i> Add New Category
    </button>
</x-admin-page-header>

<!-- Category Statistics Row -->
<div class="categories-stats-row">
    <!-- Stat Card 1 -->
    <div class="categories-stat-card">
        <div class="categories-stat-icon-wrapper">
            <i data-lucide="folder"></i>
        </div>
        <div class="categories-stat-meta">
            <div>
                <div class="categories-stat-title">Total Categories</div>
                <div class="categories-stat-count">{{ $totalCategoriesCount }}</div>
            </div>
            <div class="categories-stat-desc">Active store categories</div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="categories-stat-card">
        <div class="categories-stat-icon-wrapper">
            <i data-lucide="package"></i>
        </div>
        <div class="categories-stat-meta">
            <div>
                <div class="categories-stat-title">Assigned Products</div>
                <div class="categories-stat-count">{{ \App\Models\Product::whereNotNull('category_id')->count() }}</div>
            </div>
            <div class="categories-stat-desc">Products mapped to categories</div>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="categories-stat-card">
        <div class="categories-stat-icon-wrapper">
            <i data-lucide="layers"></i>
        </div>
        <div class="categories-stat-meta">
            <div>
                <div class="categories-stat-title">Storefront Sections</div>
                <div class="categories-stat-count">{{ $totalCategoriesCount }}</div>
            </div>
            <div class="categories-stat-desc">Available for navigation</div>
        </div>
    </div>
</div>

<!-- Categories Card -->
<div class="categories-container-card">
    <!-- Filters Bar -->
    <form action="{{ route('admin.categories.index') }}" method="GET" id="filterForm">
        <div class="filters-bar">
            <div class="filters-left">
                <div class="search-input-wrapper">
                    <input type="text" name="search" value="{{ request('search') }}" class="gt-input" placeholder="Search category name or slug..." onkeypress="if(event.key === 'Enter') this.form.submit();">
                    <i data-lucide="search"></i>
                </div>

                <button type="submit" class="gt-btn-filter">
                    <i data-lucide="filter"></i> Search
                </button>
            </div>

            <div class="filters-right">
                <span style="font-size:0.82rem;font-weight:700;color:var(--gt-text-muted);">Sort By:</span>
                <select name="sort" class="gt-input" onchange="this.form.submit()">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name A-Z</option>
                    <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name Z-A</option>
                    <option value="most_products" {{ request('sort') == 'most_products' ? 'selected' : '' }}>Most Products</option>
                    <option value="least_products" {{ request('sort') == 'least_products' ? 'selected' : '' }}>Least Products</option>
                </select>
                
                <input type="hidden" name="per_page" id="formPerPageInput" value="{{ request('per_page', 10) }}">
            </div>
        </div>
    </form>

    <!-- Table content -->
    <div class="gt-table-wrap">
        <div style="overflow-x:auto;">
            <table class="gt-table">
                <thead>
                    <tr>
                        <th style="width:40px;">
                            <input type="checkbox" id="selectAllCheckbox">
                        </th>
                        <th>Category Name</th>
                        <th>Slug</th>
                        <th>Assigned Products</th>
                        <th>Created At</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody id="categoriesTableBody">
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <input type="checkbox" class="item-row-checkbox">
                            </td>
                            <td>
                                <div class="category-thumbnail-wrapper">
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="category-image" style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:1.5px solid var(--gt-border);">
                                    <div class="category-meta-info">
                                        <strong>{{ $category->name }}</strong>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <code style="background:#f4f4f4;padding:2px 8px;border-radius:4px;font-size:0.8rem;color:#555;">{{ $category->slug }}</code>
                            </td>
                            <td style="font-weight:700;">
                                {{ $category->courses_count }} products
                            </td>
                            <td>
                                <div style="display:flex;flex-direction:column;line-height:1.2;">
                                    <strong style="font-size:0.82rem;font-weight:700;">{{ $category->created_at ? $category->created_at->format('M d, Y') : 'N/A' }}</strong>
                                    <span style="font-size:0.72rem;color:var(--gt-text-muted);">{{ $category->created_at ? $category->created_at->format('h:i A') : '' }}</span>
                                </div>
                            </td>
                            <td style="text-align:right;">
                                <div class="row-actions-wrapper" style="justify-content:flex-end;">
                                    <button class="row-btn-action" data-category="{{ json_encode($category) }}" onclick="openEditModal(JSON.parse(this.dataset.category))" title="Edit Category">
                                        <i data-lucide="edit-3" style="width:16px;height:16px;"></i>
                                    </button>
                                    
                                    <div class="action-dropdown-container">
                                        <button class="row-btn-action" onclick="toggleRowMenu(event, 'dropmenu-{{ $category->id }}')">
                                            <i data-lucide="more-vertical" style="width:16px;height:16px;"></i>
                                        </button>
                                        <div class="action-dropdown-menu" id="dropmenu-{{ $category->id }}">
                                            <button class="action-dropdown-item" data-category="{{ json_encode($category) }}" onclick="openEditModal(JSON.parse(this.dataset.category))">
                                                <i data-lucide="edit-2" style="width:14px;height:14px;"></i> Edit Category
                                            </button>
                                            <a href="{{ route('admin.courses') }}?category_id={{ $category->id }}" class="action-dropdown-item">
                                                <i data-lucide="eye" style="width:14px;height:14px;"></i> View Products
                                            </a>
                                            
                                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" id="deleteForm-{{ $category->id }}" style="display:none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            
                                            <button class="action-dropdown-item text-danger" onclick="confirmDelete({{ $category->id }}, '{{ addslashes($category->name) }}', {{ $category->courses_count }})">
                                                <i data-lucide="trash-2" style="width:14px;height:14px;color:var(--gt-danger);"></i> Delete Category
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:30px;color:var(--gt-text-muted);font-weight:600;">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Category Cards View -->
    <div class="mobile-category-cards-wrap">
        @forelse($categories as $category)
            <div class="mobile-category-card">
                <div class="mobile-cat-header">
                    <div class="mobile-cat-info">
                        <input type="checkbox" class="item-row-checkbox">
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="mobile-cat-img">
                        <div class="mobile-cat-names">
                            <strong class="mobile-cat-title">{{ $category->name }}</strong>
                            <code class="mobile-cat-slug">{{ $category->slug }}</code>
                        </div>
                    </div>
                    <div class="mobile-cat-actions">
                        <button class="row-btn-action" data-category="{{ json_encode($category) }}" onclick="openEditModal(JSON.parse(this.dataset.category))" title="Edit Category">
                            <i data-lucide="edit-3" style="width:16px;height:16px;"></i>
                        </button>
                        <div class="action-dropdown-container">
                            <button class="row-btn-action" onclick="toggleRowMenu(event, 'dropmenu-mob-{{ $category->id }}')">
                                <i data-lucide="more-vertical" style="width:16px;height:16px;"></i>
                            </button>
                            <div class="action-dropdown-menu" id="dropmenu-mob-{{ $category->id }}">
                                <button class="action-dropdown-item" data-category="{{ json_encode($category) }}" onclick="openEditModal(JSON.parse(this.dataset.category))">
                                    <i data-lucide="edit-2" style="width:14px;height:14px;"></i> Edit Category
                                </button>
                                <a href="{{ route('admin.courses') }}?category_id={{ $category->id }}" class="action-dropdown-item">
                                    <i data-lucide="eye" style="width:14px;height:14px;"></i> View Products
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" id="deleteForm-mob-{{ $category->id }}" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button class="action-dropdown-item text-danger" onclick="confirmDelete({{ $category->id }}, '{{ addslashes($category->name) }}', {{ $category->courses_count }})">
                                    <i data-lucide="trash-2" style="width:14px;height:14px;color:var(--gt-danger);"></i> Delete Category
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mobile-cat-footer">
                    <span><strong>Products:</strong> {{ $category->courses_count }}</span>
                    <span><strong>Created:</strong> {{ $category->created_at ? $category->created_at->format('M d, Y') : 'N/A' }}</span>
                </div>
            </div>
        @empty
            <div style="text-align:center;padding:24px;color:var(--gt-text-muted);font-weight:600;background:#ffffff;border:1.5px solid var(--gt-border);border-radius:12px;">
                No categories found.
            </div>
        @endforelse
    </div>

    <!-- Pagination row -->
    <div class="pagination-row">
        <div class="pagination-info">
            Showing {{ $categories->firstItem() ?? 0 }} to {{ $categories->lastItem() ?? 0 }} of {{ $categories->total() }} categories
        </div>
        
        <div class="pagination-controls">
            <!-- Per page selector -->
            <div style="display:flex;align-items:center;gap:8px;margin-right:16px;">
                <select class="gt-input" style="padding:4px 8px;min-height:30px;font-size:0.8rem;" onchange="setPerPage(this.value)">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                </select>
                <span style="font-size:0.8rem;color:var(--gt-text-muted);font-weight:600;">per page</span>
            </div>

            <!-- Page Buttons -->
            @if ($categories->hasPages())
                <a href="{{ $categories->previousPageUrl() }}" class="pagination-btn {{ $categories->onFirstPage() ? 'disabled' : '' }}">
                    <i data-lucide="chevron-left" style="width:16px;height:16px;"></i>
                </a>
                
                @foreach ($categories->getUrlRange(max(1, $categories->currentPage() - 2), min($categories->lastPage(), $categories->currentPage() + 2)) as $page => $url)
                    <a href="{{ $url }}" class="pagination-btn {{ $page == $categories->currentPage() ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @endforeach

                <a href="{{ $categories->nextPageUrl() }}" class="pagination-btn {{ !$categories->hasMorePages() ? 'disabled' : '' }}">
                    <i data-lucide="chevron-right" style="width:16px;height:16px;"></i>
                </a>
            @endif
        </div>
    </div>
</div>

<!-- ================= MODALS SECTION ================= -->

<!-- 1. Add Category Modal -->
<div class="gt-modal" id="addCategoryModal" onclick="closeModalOnOutsideClick(event, 'addCategoryModal')">
    <div class="gt-modal-dialog">
        <div class="gt-modal-header">
            <h2 class="gt-modal-title">Add New Category</h2>
            <button class="gt-modal-close" onclick="closeModal('addCategoryModal')">
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="gt-modal-body">
                <div class="form-group-full">
                    <label class="gt-label">Category Name *</label>
                    <input type="text" name="name" id="addCategoryNameInput" required class="gt-input" style="width:100%;" placeholder="e.g. home accessories" oninput="suggestSlug(this.value, 'addCategorySlugInput')">
                </div>
                <div class="form-group-full">
                    <label class="gt-label">Slug</label>
                    <input type="text" name="slug" id="addCategorySlugInput" class="gt-input" style="width:100%;" placeholder="e.g. home-accessories">
                </div>
                <div class="form-group-full">
                    <label class="gt-label">Category Image</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" class="gt-input" style="width:100%;padding:6px 12px;" onchange="previewAddCategoryImg(this)">
                    <small style="display:block;font-size:0.75rem;color:var(--gt-text-muted);margin-top:4px;">Upload a square category image for storefront cards. Recommended: 600 x 600 px.</small>
                    <div id="addImgPreviewWrap" style="display:none;margin-top:10px;align-items:center;gap:10px;">
                        <img id="addImgPreview" src="" style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:2px solid var(--gt-border);">
                        <span style="font-size:0.75rem;color:var(--gt-text-muted);">Selected Image Preview</span>
                    </div>
                </div>
            </div>
            <div class="gt-modal-footer">
                <button type="button" class="gt-btn-outline" onclick="closeModal('addCategoryModal')">Cancel</button>
                <button type="submit" class="gt-btn-primary">Save Category</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Edit Category Modal -->
<div class="gt-modal" id="editCategoryModal" onclick="closeModalOnOutsideClick(event, 'editCategoryModal')">
    <div class="gt-modal-dialog">
        <div class="gt-modal-header">
            <h2 class="gt-modal-title">Edit Category</h2>
            <button class="gt-modal-close" onclick="closeModal('editCategoryModal')">
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="" method="POST" id="editCategoryForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="gt-modal-body">
                <div class="form-group-full">
                    <label class="gt-label">Category Name *</label>
                    <input type="text" name="name" id="editCategoryName" required class="gt-input" style="width:100%;" placeholder="e.g. Baby Care" oninput="suggestSlug(this.value, 'editCategorySlug')">
                </div>
                <div class="form-group-full">
                    <label class="gt-label">Slug</label>
                    <input type="text" name="slug" id="editCategorySlug" class="gt-input" style="width:100%;" placeholder="e.g. baby-care">
                </div>
                <div class="form-group-full">
                    <label class="gt-label">Category Image</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" class="gt-input" style="width:100%;padding:6px 12px;" onchange="previewEditCategoryImg(this)">
                    <small style="display:block;font-size:0.75rem;color:var(--gt-text-muted);margin-top:4px;">Upload a new image to replace current category image.</small>
                    
                    <div id="editImgPreviewWrap" style="margin-top:10px;display:flex;align-items:center;gap:12px;">
                        <img id="editImgPreview" src="" style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:2px solid var(--gt-border);">
                        <div style="display:flex;flex-direction:column;gap:4px;">
                            <span id="editImgPreviewLabel" style="font-size:0.75rem;color:var(--gt-text-muted);font-weight:600;">Current Image</span>
                            <label id="removeImgCheckLabel" style="display:none;font-size:0.78rem;color:#b91c1c;cursor:pointer;align-items:center;gap:6px;">
                                <input type="checkbox" name="remove_image" value="1"> Remove Uploaded Image
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="gt-modal-footer">
                <button type="button" class="gt-btn-outline" onclick="closeModal('editCategoryModal')">Cancel</button>
                <button type="submit" class="gt-btn-primary">Update Category</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Toggles Dropdowns on action menus
        window.toggleRowMenu = function(event, menuId) {
            event.stopPropagation();
            document.querySelectorAll('.action-dropdown-menu').forEach(menu => {
                if (menu.id !== menuId) {
                    menu.classList.remove('show');
                }
            });
            document.getElementById(menuId).classList.toggle('show');
        };

        // Dismiss dropdowns on clicking outside
        document.addEventListener('click', () => {
            document.querySelectorAll('.action-dropdown-menu').forEach(menu => {
                menu.classList.remove('show');
            });
        });

        // Select All checkboxes
        const selectAll = document.getElementById('selectAllCheckbox');
        if (selectAll) {
            selectAll.addEventListener('change', () => {
                document.querySelectorAll('.item-row-checkbox').forEach(cb => {
                    cb.checked = selectAll.checked;
                });
            });
        }

        // Custom AJAX pagination size setting
        window.setPerPage = function(perPage) {
            document.getElementById('formPerPageInput').value = perPage;
            document.getElementById('filterForm').submit();
        };

        // Modal triggers
        window.openModal = function(modalId) {
            document.getElementById(modalId).classList.add('show');
        };

        window.closeModal = function(modalId) {
            document.getElementById(modalId).classList.remove('show');
        };

        window.closeModalOnOutsideClick = function(event, modalId) {
            if (event.target === document.getElementById(modalId)) {
                closeModal(modalId);
            }
        };

        // Slug helper
        window.suggestSlug = function(value, outputId) {
            const slug = value.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            document.getElementById(outputId).value = slug;
        };

        // Edit category loader
        window.openEditModal = function(category) {
            const form = document.getElementById('editCategoryForm');
            form.action = `/admin/categories/${category.id}`;
            
            document.getElementById('editCategoryName').value = category.name;
            document.getElementById('editCategorySlug').value = category.slug;

            const imgPreview = document.getElementById('editImgPreview');
            const removeLabel = document.getElementById('removeImgCheckLabel');
            const imgLabel = document.getElementById('editImgPreviewLabel');

            if (category.image_url) {
                imgPreview.src = category.image_url;
                imgLabel.textContent = category.image_path ? 'Uploaded Category Image' : 'Default / Static Image';
            }

            if (category.image_path) {
                removeLabel.style.display = 'inline-flex';
            } else {
                removeLabel.style.display = 'none';
            }

            openModal('editCategoryModal');
        };

        window.previewAddCategoryImg = function(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('addImgPreview').src = e.target.result;
                    document.getElementById('addImgPreviewWrap').style.display = 'flex';
                };
                reader.readAsDataURL(input.files[0]);
            }
        };

        window.previewEditCategoryImg = function(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('editImgPreview').src = e.target.result;
                    document.getElementById('editImgPreviewLabel').textContent = 'New Image Selected';
                };
                reader.readAsDataURL(input.files[0]);
            }
        };

        // Deletion constraints warnings
        window.confirmDelete = function(id, name, productsCount) {
            if (productsCount > 0) {
                alert(`Cannot delete category "${name}" because it has ${productsCount} active products assigned to it. Please reassign the products first.`);
                return;
            }

            if (confirm(`Are you sure you want to delete category "${name}"?`)) {
                let form = document.getElementById(`deleteForm-${id}`) || document.getElementById(`deleteForm-mob-${id}`);
                if (!form) {
                    form = document.createElement('form');
                    form.action = `/admin/categories/${id}`;
                    form.method = 'POST';
                    form.style.display = 'none';
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                    form.innerHTML = `<input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="_method" value="DELETE">`;
                    document.body.appendChild(form);
                }
                form.submit();
            }
        };
    });
</script>
@endsection


