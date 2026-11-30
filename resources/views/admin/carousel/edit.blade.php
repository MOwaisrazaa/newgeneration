@extends('admin.newgeneration-layout')

@section('title', 'Admin Dashboard - Edit Banner')

@section('content')
<div class="banner-edit-container" style="padding: 10px 0; max-width: 720px; margin: 0 auto;">

    <!-- Top Action / Back Link -->
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.banners.index') }}" style="color: #64748b; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 0.9rem;">
            <i class="fas fa-arrow-left"></i> Back to Banner Management
        </a>
    </div>

    <!-- Form Card -->
    <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 16px; padding: 28px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
        <h2 style="font-size: 1.35rem; font-weight: 700; color: #0f172a; margin: 0 0 6px 0; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-edit" style="color: #0d9488;"></i>
            Edit Homepage Banner
        </h2>
        <p style="color: #64748b; font-size: 0.88rem; margin: 0 0 24px 0;">
            Update details or change artwork image for "{{ $slide->title }}".
        </p>

        @if ($errors->any())
            <div style="background: #fef2f2; border: 1px solid rgba(239,68,68,0.3); color: #dc2626; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 0.88rem;">
                <strong style="display: block; margin-bottom: 4px;">Please fix the following issues:</strong>
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.banners.update', $slide->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Banner Name / Title -->
            <div style="margin-bottom: 24px;">
                <label for="title" style="display: block; font-weight: 700; font-size: 0.85rem; color: #0f172a; margin-bottom: 8px;">
                    Banner Name / Title <span style="color: #dc2626;">*</span>
                </label>
                <input type="text" name="title" id="title" value="{{ old('title', $slide->title) }}" placeholder="e.g. Summer Super Sale" required style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.92rem; outline: none; box-sizing: border-box; transition: border-color 0.2s;" onfocus="this.style.borderColor='#0d9488';" onblur="this.style.borderColor='#cbd5e1';">
                <small style="color: #64748b; font-size: 0.78rem; display: block; margin-top: 4px;">Used for identification in Admin panel.</small>
            </div>

            <!-- Desktop Banner Image Section -->
            <div style="margin-bottom: 24px; padding: 18px; border: 1.5px solid #e2e8f0; border-radius: 12px; background: #f8fafc;">
                <label style="display: block; font-weight: 700; font-size: 0.9rem; color: #0f172a; margin-bottom: 8px;">
                    <i class="fas fa-desktop" style="color: #0d9488; margin-right: 6px;"></i>
                    Desktop Banner Image
                    <span style="font-weight: 500; color: #0d9488; margin-left: 6px;">(Recommended: 1920 &times; 600 px)</span>
                </label>
                <div style="background: #0f172a; border-radius: 10px; padding: 8px; text-align: center; border: 1px solid #cbd5e1; margin-bottom: 12px;">
                    <img src="{{ $slide->image_url }}" alt="Desktop {{ $slide->title }}" style="max-width: 100%; max-height: 180px; border-radius: 6px; object-fit: contain;">
                </div>
                <label for="image" style="display: block; font-weight: 600; font-size: 0.82rem; color: #475569; margin-bottom: 6px;">
                    Replace Desktop Image <span style="font-weight: 400; color: #64748b;">(Leave empty to keep current)</span>
                </label>
                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" style="width: 100%; padding: 9px 12px; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; background: #ffffff; cursor: pointer;">
            </div>

            <!-- Mobile Banner Image Section -->
            <div style="margin-bottom: 24px; padding: 18px; border: 1.5px solid #e2e8f0; border-radius: 12px; background: #f8fafc;">
                <label style="display: block; font-weight: 700; font-size: 0.9rem; color: #0f172a; margin-bottom: 8px;">
                    <i class="fas fa-mobile-alt" style="color: #0d9488; margin-right: 6px;"></i>
                    Mobile Banner Image
                    <span style="font-weight: 500; color: #0d9488; margin-left: 6px;">(Recommended: 800 &times; 600 px)</span>
                </label>
                @if($slide->mobile_image_name)
                    <div style="background: #0f172a; border-radius: 10px; padding: 8px; text-align: center; border: 1px solid #cbd5e1; margin-bottom: 12px;">
                        <img src="{{ $slide->mobile_image_url }}" alt="Mobile {{ $slide->title }}" style="max-width: 100%; max-height: 180px; border-radius: 6px; object-fit: contain;">
                    </div>
                @else
                    <div style="background: #e2e8f0; border-radius: 10px; padding: 14px; text-align: center; color: #64748b; font-size: 0.82rem; margin-bottom: 12px; font-weight: 500;">
                        <i class="fas fa-info-circle" style="margin-right: 4px;"></i> No separate mobile image uploaded yet (Currently falling back to Desktop image).
                    </div>
                @endif
                <label for="mobile_image" style="display: block; font-weight: 600; font-size: 0.82rem; color: #475569; margin-bottom: 6px;">
                    {{ $slide->mobile_image_name ? 'Replace Mobile Image' : 'Upload Mobile Image' }} <span style="font-weight: 400; color: #64748b;">(Leave empty to keep current)</span>
                </label>
                <input type="file" name="mobile_image" id="mobile_image" accept="image/jpeg,image/png,image/webp" style="width: 100%; padding: 9px 12px; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; background: #ffffff; cursor: pointer;">
            </div>

            <!-- Display Order & Status Grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                <div>
                    <label for="order" style="display: block; font-weight: 700; font-size: 0.85rem; color: #0f172a; margin-bottom: 8px;">
                        Display Order
                    </label>
                    <input type="number" name="order" id="order" value="{{ old('order', $slide->order) }}" min="1" style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.92rem; outline: none; box-sizing: border-box; transition: border-color 0.2s;" onfocus="this.style.borderColor='#0d9488';" onblur="this.style.borderColor='#cbd5e1';">
                </div>

                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #0f172a; margin-bottom: 8px;">
                        Status
                    </label>
                    <label style="display: flex; align-items: center; gap: 10px; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; background: #ffffff; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slide->is_active ? '1' : '0') == '1' ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: #0d9488; cursor: pointer;">
                        <span style="font-weight: 600; font-size: 0.9rem; color: #0f172a;">Active (Show on Homepage)</span>
                    </label>
                </div>
            </div>

            <!-- Optional Link / URL -->
            <div style="margin-bottom: 28px;">
                <label for="cta_url" style="display: block; font-weight: 700; font-size: 0.85rem; color: #0f172a; margin-bottom: 8px;">
                    Banner Link / Target URL <span style="font-weight: 400; color: #64748b;">(Optional)</span>
                </label>
                <input type="url" name="cta_url" id="cta_url" value="{{ old('cta_url', $slide->cta_url) }}" placeholder="https://bawanytraders.pk/shop/..." style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.92rem; outline: none; box-sizing: border-box; transition: border-color 0.2s;" onfocus="this.style.borderColor='#0d9488';" onblur="this.style.borderColor='#cbd5e1';">
            </div>

            <!-- Submit Buttons -->
            <div style="display: flex; align-items: center; gap: 12px; justify-content: flex-end;">
                <a href="{{ route('admin.banners.index') }}" style="background: #f1f5f9; color: #475569; font-weight: 600; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-size: 0.9rem;">
                    Cancel
                </a>
                <button type="submit" style="background: #0d9488; color: #ffffff; font-weight: 600; padding: 10px 24px; border: none; border-radius: 10px; font-size: 0.9rem; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-save"></i> Update Banner
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
