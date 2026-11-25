@extends('admin.bawany-layout')

@php
    $isEdit = $product->exists ?? false;
@endphp

@section('title', $isEdit ? 'Admin Dashboard - Edit Product' : 'Admin Dashboard - Add Product')

@section('content')
<style>
    .product-form-container {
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

    .form-section-sep {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 28px 0 20px 0;
    }

    .form-section-sep span {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--gt-primary);
        white-space: nowrap;
    }

    .form-section-sep hr {
        flex: 1;
        border: none;
        border-top: 1.5px dashed var(--gt-border);
        margin: 0;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }

    .gt-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--gt-text);
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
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
        width: 100%;
    }

    .gt-input:focus {
        border-color: var(--gt-primary);
        box-shadow: 0 0 0 3px var(--gt-primary-light);
    }

    .gt-hint {
        font-size: 0.72rem;
        color: var(--gt-text-muted);
        margin-top: 4px;
        display: block;
    }

    .gt-input.is-invalid,
    .is-invalid {
        border-color: #ef4444 !important;
        background-color: #fffafa !important;
    }

    .gt-input.is-invalid:focus,
    .is-invalid:focus {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }

    .gt-error {
        color: #ef4444;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .is-invalid-quill .ql-toolbar.ql-snow,
    .is-invalid-quill .ql-container.ql-snow {
        border-color: #ef4444 !important;
    }

    /* Quill light theme styling */
    .ql-toolbar.ql-snow {
        background: #fffdf9 !important;
        border: 1.5px solid var(--gt-border) !important;
        border-bottom: none !important;
        border-radius: 10px 10px 0 0 !important;
    }
    .ql-container.ql-snow {
        background: #ffffff !important;
        border: 1.5px solid var(--gt-border) !important;
        border-radius: 0 0 10px 10px !important;
        min-height: 220px;
        font-size: 0.9rem;
        color: var(--gt-text) !important;
    }
    .ql-editor { min-height: 200px; color: var(--gt-text) !important; line-height: 1.6; }

    /* Bawany Traders Official Admin Button Styles */
    .gt-btn-primary {
        background: var(--gt-primary, #00969a) !important;
        color: #FFFFFF !important;
        border: 1.5px solid var(--gt-primary, #00969a) !important;
        border-radius: 10px !important;
        padding: 0 20px !important;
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

    .gt-btn-primary:focus {
        box-shadow: 0 0 0 3px rgba(0, 150, 154, 0.3) !important;
    }

    .gt-btn-primary:disabled {
        background: #94a3b8 !important;
        border-color: #94a3b8 !important;
        cursor: not-allowed !important;
        transform: none !important;
        box-shadow: none !important;
    }

    .gt-btn-teal-outline {
        background: #FFFFFF !important;
        color: var(--gt-primary, #00969a) !important;
        border: 1.5px solid var(--gt-primary, #00969a) !important;
        border-radius: 10px !important;
        padding: 0 14px !important;
        min-height: 34px !important;
        font-size: 0.8rem !important;
        font-weight: 700 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        cursor: pointer !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        transition: all 0.2s ease !important;
    }

    .gt-btn-teal-outline:hover {
        background: rgba(0, 150, 154, 0.08) !important;
        border-color: #007d80 !important;
        color: #007d80 !important;
        transform: translateY(-1px);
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

    @media (max-width: 768px) {
        .form-grid-2, .form-grid-3 {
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

{{-- Quill CSS --}}
<link href="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.snow.min.css" rel="stylesheet">

<x-admin-page-header
    :title="$isEdit ? 'Edit Product' : 'Add New Product'"
    :breadcrumbs="[['label' => 'Products', 'url' => route('admin.products')]]"
>
    <a href="{{ route('admin.products') }}" class="gt-btn-outline" style="min-height:38px;padding:0 16px;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back to Products
    </a>
</x-admin-page-header>

<div class="product-form-container">
    <div class="gt-card">
        <form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="product-form" novalidate>
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <!-- Section 1: Basic Information -->
            <div class="form-section-sep" style="margin-top: 0;">
                <span>Basic Information</span><hr>
            </div>

            <div class="form-grid-3">
                <div>
                    <label class="gt-label" for="name">Product Name *</label>
                    <input type="text" id="name" name="name" class="gt-input @error('name') is-invalid @enderror"
                        value="{{ old('name', $product->name) }}" required placeholder="e.g. manual water pump etc.">
                    @error('name')
                        <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="gt-label" for="sku">SKU Code</label>
                    <input type="text" id="sku" name="sku" class="gt-input @error('sku') is-invalid @enderror"
                        value="{{ old('sku', $product->sku) }}" placeholder="e.g. BT-P-10020">
                    @error('sku')
                        <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="gt-label" for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required class="gt-input @error('category_id') is-invalid @enderror">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Section 2: Pricing & Inventory -->
            <div class="form-section-sep">
                <span>Pricing & Inventory</span><hr>
            </div>

            <div class="form-grid-3">
                <div>
                    <label class="gt-label" for="weekly_price">Regular Price (PKR) *</label>
                    <input type="number" step="0.01" id="weekly_price" name="weekly_price"
                        class="gt-input @error('weekly_price') is-invalid @enderror"
                        value="{{ old('weekly_price', $errors->any() ? '' : ($product->weekly_price ?? 1000)) }}" required placeholder="e.g. 1500">
                    @error('weekly_price')
                        <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="gt-label" for="sale_price">Sale Price (PKR)</label>
                    <input type="number" step="0.01" id="sale_price" name="sale_price"
                        class="gt-input @error('sale_price') is-invalid @enderror"
                        value="{{ old('sale_price', $product->sale_price) }}" placeholder="e.g. 1290">
                    @error('sale_price')
                        <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="gt-label" for="cost_price">Cost Price (PKR)</label>
                    <input type="number" step="0.01" id="cost_price" name="cost_price"
                        class="gt-input @error('cost_price') is-invalid @enderror"
                        value="{{ old('cost_price', $product->cost_price) }}" placeholder="e.g. 900">
                    @error('cost_price')
                        <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid-3">
                <div>
                    <label class="gt-label" for="stock">Stock Quantity *</label>
                    <input type="number" id="stock" name="stock"
                        class="gt-input @error('stock') is-invalid @enderror"
                        value="{{ old('stock', $errors->any() ? '' : ($product->stock ?? 10)) }}" required>
                    @error('stock')
                        <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="gt-label" for="low_stock_threshold">Low Stock Threshold *</label>
                    <input type="number" id="low_stock_threshold" name="low_stock_threshold"
                        class="gt-input @error('low_stock_threshold') is-invalid @enderror"
                        value="{{ old('low_stock_threshold', $errors->any() ? '' : ($product->low_stock_threshold ?? 5)) }}" required>
                    @error('low_stock_threshold')
                        <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="gt-label" for="status">Status *</label>
                    <select id="status" name="status" required class="gt-input @error('status') is-invalid @enderror">
                        <option value="active" @selected(old('status', $product->status) == 'active')>Active</option>
                        <option value="draft" @selected(old('status', $product->status) == 'draft')>Draft</option>
                        <option value="inactive" @selected(old('status', $product->status) == 'inactive')>Inactive</option>
                    </select>
                    @error('status')
                        <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Section 3: Media & Visibility -->
            <div class="form-section-sep">
                <span>Media & Visibility</span><hr>
            </div>

            <div class="form-grid-2">
                <div>
                    <label class="gt-label" for="image_path">Product Image</label>
                    <input type="file" id="image_path" name="image_path" class="gt-input @error('image_path') is-invalid @enderror" accept="image/jpeg,image/png,image/webp" style="padding:4px 12px;">
                    <span class="gt-hint">Accepted formats: JPG, PNG, WEBP. Maximum 4MB.</span>
                    @error('image_path')
                        <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                    @enderror
                    @if($errors->any() && !$isEdit)
                        <span class="gt-hint" style="color:#64748b;font-size:0.7rem;margin-top:4px;">Note: Due to browser security restrictions, please re-select your product image if you previously chose one.</span>
                    @endif

                    <!-- Instant Primary Image Preview -->
                    <div id="primary-image-preview-wrapper" style="display:none;margin-top:8px;">
                        <div style="position:relative;display:inline-block;">
                            <img id="primary-image-preview" src="" alt="Primary image preview"
                                style="width:65px;height:65px;object-fit:cover;border-radius:8px;border:1.5px solid var(--gt-border);display:block;">
                            <button type="button" id="primary-image-remove-btn" class="preview-remove-btn" title="Remove image" aria-label="Remove image">
                                <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    @if($isEdit && $product->image_url)
                        <div style="margin-top:12px;">
                            <span class="gt-label">Current Primary Image</span>
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                style="max-width:140px;max-height:140px;object-fit:cover;border-radius:10px;border:1.5px solid var(--gt-border);">
                        </div>
                    @endif

                    <div style="margin-top:20px;">
                        <label class="gt-label" for="gallery_images">Product Gallery (Optional)</label>
                        <input type="file" id="gallery_images" name="gallery_images[]" multiple class="gt-input @if($errors->has('gallery_images') || $errors->has('gallery_images.*')) is-invalid @endif" accept="image/jpeg,image/png,image/webp" style="padding:4px 12px;">
                        <span class="gt-hint">Select multiple images for the product gallery.</span>
                        @error('gallery_images')
                            <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                        @enderror
                        @if($errors->has('gallery_images.*'))
                            <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $errors->first('gallery_images.*') }}</span>
                        @endif

                        <!-- Instant Gallery Images Preview -->
                        <div id="gallery-images-preview-wrapper" style="display:none;flex-wrap:wrap;gap:12px;margin-top:10px;"></div>

                        @if($isEdit && !empty($product->gallery))
                            <div style="margin-top:12px;">
                                <span class="gt-label" style="margin-bottom:8px;display:block;">Current Gallery Images (Check box to remove)</span>
                                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                                     @foreach($product->gallery as $gImg)
                                         @php
                                             $resolvedGImg = asset(str_starts_with($gImg, 'bawanytraders/') ? $gImg : $gImg);
                                         @endphp
                                         <div style="position:relative;display:inline-block;text-align:center;">
                                             <img src="{{ $resolvedGImg }}" alt="Gallery image"
                                                 style="width:80px;height:80px;object-fit:cover;border-radius:10px;border:1.5px solid var(--gt-border);display:block;margin-bottom:4px;">
                                             <label style="font-size:0.72rem;color:var(--gt-danger,#ef4444);font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:3px;">
                                                 <input type="checkbox" name="remove_gallery_images[]" value="{{ $gImg }}"> Remove
                                             </label>
                                         </div>
                                     @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <label class="gt-label" for="intro_video_url">Product Video URL (Optional)</label>
                    <input type="url" id="intro_video_url" name="intro_video_url" class="gt-input @error('intro_video_url') is-invalid @enderror"
                        value="{{ old('intro_video_url', $product->intro_video_url) }}" placeholder="e.g. https://www.youtube.com/watch?v=dQw4w9WgXcQ or https://youtu.be/...">
                    <span class="gt-hint">Optional YouTube or Vimeo product video link.</span>
                    @error('intro_video_url')
                        <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                    @enderror

                    <div style="margin-top:20px;">
                        <label class="gt-label">Featured Status</label>
                        <div style="display:flex;align-items:center;gap:10px;margin-top:6px;">
                            <input type="checkbox" name="is_featured" value="1" id="is_featured" @checked(old('is_featured', $product->is_featured))>
                            <label for="is_featured" style="font-size:0.82rem;font-weight:700;color:var(--gt-text);cursor:pointer;">Display in Featured Products section</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 4: Descriptions -->
            <div class="form-section-sep">
                <span>Product Descriptions</span><hr>
            </div>

            <div style="margin-bottom: 20px;">
                <label class="gt-label" for="description">Short Description</label>
                <textarea id="description" name="description" rows="3" class="gt-input @error('description') is-invalid @enderror"
                    style="height:auto;padding:10px 14px;" placeholder="Brief summary shown on product cards and checkout...">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label class="gt-label">Detailed Product Description</label>
                
                <textarea id="long_description_textarea" name="long_description" rows="10" class="gt-input @error('long_description') is-invalid @enderror"
                    style="height:auto;padding:10px 14px;" placeholder="Detailed product specifications, ingredients, and instructions...">{{ old('long_description', $product->long_description) }}</textarea>

                <div id="quill-editor-wrapper" style="display: none;" class="@error('long_description') is-invalid-quill @enderror">
                    <div id="quill-editor"></div>
                    <input type="hidden" id="long_description_input" name="long_description" value="{{ old('long_description', $product->long_description) }}">
                </div>

                @error('long_description')
                    <span class="gt-error"><i data-lucide="alert-circle" style="width:14px;height:14px;flex-shrink:0;"></i> {{ $message }}</span>
                @enderror
            </div>

            <!-- Section 4: Product Color Options -->
            <div class="form-section-sep">
                <span>Product Color Options (Optional)</span><hr>
            </div>

            <div style="margin-bottom: 24px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                    <span class="gt-hint" style="margin:0;">Add specific color variants for this product. Leave empty if this product has no color variations.</span>
                    <button type="button" id="add-color-btn" class="gt-btn-teal-outline" style="min-height:34px;padding:0 14px;font-size:0.8rem;gap:6px;">
                        <i data-lucide="plus" style="width:14px;height:14px;"></i> Add Color
                    </button>
                </div>

                <div id="colors-container" style="display:flex;flex-direction:column;gap:10px;margin-top:12px;">
                    @php
                        $existingColors = old('colors', $product->colors ?? []);
                    @endphp
                    @if(!empty($existingColors) && is_array($existingColors))
                        @foreach($existingColors as $idx => $col)
                            @php
                                $cName = is_array($col) ? ($col['name'] ?? '') : (string)$col;
                                $cCode = is_array($col) ? ($col['code'] ?? '#111111') : '#111111';
                            @endphp
                            <div class="color-row" style="display:flex;align-items:center;gap:12px;background:#fffdf9;padding:10px 14px;border-radius:10px;border:1.5px solid var(--gt-border);">
                                <div style="flex:1;">
                                    <label class="gt-label" style="font-size:0.68rem;margin-bottom:4px;">Color Name</label>
                                    <input type="text" name="colors[{{ $idx }}][name]" value="{{ $cName }}" class="gt-input" placeholder="e.g. Red, Black, White, Royal Blue" required>
                                </div>
                                <div style="width:160px;">
                                    <label class="gt-label" style="font-size:0.68rem;margin-bottom:4px;">Color Hex Code</label>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <input type="color" class="color-picker-input" value="{{ $cCode }}" style="width:36px;height:36px;padding:0;border:none;border-radius:6px;cursor:pointer;background:none;">
                                        <input type="text" name="colors[{{ $idx }}][code]" value="{{ $cCode }}" class="gt-input color-code-input" placeholder="#HEX" style="width:100px;">
                                    </div>
                                </div>
                                <div style="padding-top:18px;">
                                    <button type="button" class="remove-color-btn" title="Remove color" style="background:#fee2e2;color:#dc2626;border:none;width:36px;height:36px;border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                                        <i data-lucide="trash-2" style="width:16px;height:16px;"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Form Actions -->
            <div style="display:flex;align-items:center;justify-content:flex-end;gap:12px;margin-top:32px;padding-top:20px;border-top:1.5px solid var(--gt-border);">
                <a href="{{ route('admin.products') }}" class="gt-btn-outline">Cancel</a>
                <button type="submit" class="gt-btn-primary">
                    <i data-lucide="check"></i> {{ $isEdit ? 'Save Changes' : 'Save Product' }}
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Quill JS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Quill !== 'undefined') {
            const textarea = document.getElementById('long_description_textarea');
            const quillWrapper = document.getElementById('quill-editor-wrapper');
            const quillEditor = document.getElementById('quill-editor');
            const hiddenInput = document.getElementById('long_description_input');

            textarea.style.display = 'none';
            textarea.removeAttribute('name');
            quillWrapper.style.display = 'block';

            if (hiddenInput && hiddenInput.value) {
                quill.root.innerHTML = hiddenInput.value;
            } else if (textarea.value) {
                quill.root.innerHTML = textarea.value;
            }

            const quill = new Quill('#quill-editor', {
                theme: 'snow',
                placeholder: 'Write detailed product specifications, ingredients, and instructions...',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        ['blockquote'],
                        ['link'],
                        ['clean']
                    ]
                }
            });

            if (hiddenInput && hiddenInput.value) {
                quill.root.innerHTML = hiddenInput.value;
            } else if (textarea.value) {
                quill.root.innerHTML = textarea.value;
            }

            quill.on('text-change', function() {
                if (quillWrapper.classList.contains('is-invalid-quill')) {
                    quillWrapper.classList.remove('is-invalid-quill');
                    const err = quillWrapper.parentElement.querySelector('.gt-error');
                    if (err) err.style.display = 'none';
                }
            });

            document.getElementById('product-form').addEventListener('submit', function () {
                const html = quill.root.innerHTML;
                hiddenInput.value = (html === '<p><br></p>' || html === '') ? '' : html;
            });
        }

        // Dynamic removal of inline errors when input is modified
        const form = document.getElementById('product-form');
        if (form) {
            form.querySelectorAll('.is-invalid').forEach(function(input) {
                const clearError = function() {
                    input.classList.remove('is-invalid');
                    const parent = input.closest('div');
                    if (parent) {
                        const errorSpans = parent.querySelectorAll('.gt-error');
                        errorSpans.forEach(function(span) {
                            span.style.display = 'none';
                        });
                    }
                };
                input.addEventListener('input', clearError);
                input.addEventListener('change', clearError);
            });
        }

        // Product Color Rows Handler
        const colorsContainer = document.getElementById('colors-container');
        const addColorBtn = document.getElementById('add-color-btn');

        if (addColorBtn && colorsContainer) {
            let colorIdx = colorsContainer.children.length;

            addColorBtn.addEventListener('click', function() {
                const row = document.createElement('div');
                row.className = 'color-row';
                row.style.cssText = 'display:flex;align-items:center;gap:12px;background:#fffdf9;padding:10px 14px;border-radius:10px;border:1.5px solid var(--gt-border);';
                row.innerHTML = `
                    <div style="flex:1;">
                        <label class="gt-label" style="font-size:0.68rem;margin-bottom:4px;">Color Name</label>
                        <input type="text" name="colors[${colorIdx}][name]" class="gt-input" placeholder="e.g. Red, Black, White, Royal Blue" required>
                    </div>
                    <div style="width:160px;">
                        <label class="gt-label" style="font-size:0.68rem;margin-bottom:4px;">Color Hex Code</label>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <input type="color" class="color-picker-input" value="#dc2626" style="width:36px;height:36px;padding:0;border:none;border-radius:6px;cursor:pointer;background:none;">
                            <input type="text" name="colors[${colorIdx}][code]" value="#dc2626" class="gt-input color-code-input" placeholder="#HEX" style="width:100px;">
                        </div>
                    </div>
                    <div style="padding-top:18px;">
                        <button type="button" class="remove-color-btn" title="Remove color" style="background:#fee2e2;color:#dc2626;border:none;width:36px;height:36px;border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                            <i data-lucide="trash-2" style="width:16px;height:16px;"></i>
                        </button>
                    </div>
                `;
                colorsContainer.appendChild(row);
                colorIdx++;
                if (window.lucide) lucide.createIcons();
            });

            colorsContainer.addEventListener('click', function(e) {
                const removeBtn = e.target.closest('.remove-color-btn');
                if (removeBtn) {
                    const row = removeBtn.closest('.color-row');
                    if (row) row.remove();
                }
            });

            colorsContainer.addEventListener('input', function(e) {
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

        // Instant Image Previews for Primary Image & Product Gallery with Individual Removal
        const primaryInput = document.getElementById('image_path');
        const primaryPreviewWrapper = document.getElementById('primary-image-preview-wrapper');
        const primaryPreviewImg = document.getElementById('primary-image-preview');
        const primaryRemoveBtn = document.getElementById('primary-image-remove-btn');
        let primaryObjectUrl = null;

        function isImageFile(file) {
            return file && (file.type.startsWith('image/') || /\.(jpe?g|png|webp|gif|bmp|jfif|svg)$/i.test(file.name));
        }

        function removePrimaryImage() {
            if (primaryObjectUrl) {
                URL.revokeObjectURL(primaryObjectUrl);
                primaryObjectUrl = null;
            }
            if (primaryPreviewImg) {
                primaryPreviewImg.src = '';
            }
            if (primaryPreviewWrapper) {
                primaryPreviewWrapper.style.display = 'none';
            }
            if (primaryInput) {
                primaryInput.value = '';
            }
        }

        if (primaryInput && primaryPreviewWrapper && primaryPreviewImg) {
            primaryInput.addEventListener('change', function() {
                if (primaryObjectUrl) {
                    URL.revokeObjectURL(primaryObjectUrl);
                    primaryObjectUrl = null;
                }

                const file = this.files && this.files[0];
                if (file && isImageFile(file)) {
                    primaryObjectUrl = URL.createObjectURL(file);
                    primaryPreviewImg.src = primaryObjectUrl;
                    primaryPreviewWrapper.style.display = 'block';
                } else {
                    removePrimaryImage();
                }
            });
        }

        if (primaryRemoveBtn) {
            primaryRemoveBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                removePrimaryImage();
            });
        }

        const galleryInput = document.getElementById('gallery_images');
        const galleryPreviewWrapper = document.getElementById('gallery-images-preview-wrapper');
        let galleryObjectUrls = [];
        let currentGalleryFiles = [];

        function syncGalleryInput() {
            if (!galleryInput) return;
            try {
                const dt = new DataTransfer();
                currentGalleryFiles.forEach(file => dt.items.add(file));
                galleryInput.files = dt.files;
            } catch (err) {
                console.warn('DataTransfer not supported:', err);
            }
            if (currentGalleryFiles.length === 0) {
                galleryInput.value = '';
            }
        }

        function removeGalleryImage(indexToRemove) {
            if (indexToRemove >= 0 && indexToRemove < currentGalleryFiles.length) {
                currentGalleryFiles.splice(indexToRemove, 1);
                syncGalleryInput();
                renderGalleryPreviews();
            }
        }

        function renderGalleryPreviews() {
            if (!galleryPreviewWrapper) return;

            // Revoke old object URLs
            galleryObjectUrls.forEach(url => URL.revokeObjectURL(url));
            galleryObjectUrls = [];
            galleryPreviewWrapper.innerHTML = '';

            if (currentGalleryFiles.length === 0) {
                galleryPreviewWrapper.style.display = 'none';
                return;
            }

            galleryPreviewWrapper.style.display = 'flex';

            currentGalleryFiles.forEach((file, index) => {
                const objectUrl = URL.createObjectURL(file);
                galleryObjectUrls.push(objectUrl);

                // Container
                const itemDiv = document.createElement('div');
                itemDiv.style.cssText = 'position:relative;display:inline-block;';

                // Thumbnail
                const img = document.createElement('img');
                img.src = objectUrl;
                img.alt = file.name || 'Gallery preview';
                img.title = file.name || '';
                img.style.cssText = 'width:65px;height:65px;object-fit:cover;border-radius:8px;border:1.5px solid var(--gt-border);display:block;';

                // Remove button
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'preview-remove-btn';
                removeBtn.title = 'Remove image';
                removeBtn.setAttribute('aria-label', 'Remove image');
                removeBtn.innerHTML = '<svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';

                removeBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    removeGalleryImage(index);
                });

                itemDiv.appendChild(img);
                itemDiv.appendChild(removeBtn);
                galleryPreviewWrapper.appendChild(itemDiv);
            });
        }

        if (galleryInput && galleryPreviewWrapper) {
            galleryInput.addEventListener('change', function() {
                const files = this.files;
                if (files && files.length > 0) {
                    currentGalleryFiles = Array.from(files).filter(isImageFile);
                } else {
                    currentGalleryFiles = [];
                }
                syncGalleryInput();
                renderGalleryPreviews();
            });
        }

        // Cleanup on form reset
        const productForm = document.getElementById('product-form');
        if (productForm) {
            productForm.addEventListener('reset', function() {
                removePrimaryImage();

                currentGalleryFiles = [];
                galleryObjectUrls.forEach(url => URL.revokeObjectURL(url));
                galleryObjectUrls = [];
                if (galleryPreviewWrapper) {
                    galleryPreviewWrapper.innerHTML = '';
                    galleryPreviewWrapper.style.display = 'none';
                }
            });
        }
    });
</script>
@endsection
