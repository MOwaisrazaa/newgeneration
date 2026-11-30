@extends('admin.newgeneration-layout')

@section('title', 'Admin Dashboard - Banner Management')

@section('content')
<div class="banners-management-container" style="padding: 10px 0;">

    <!-- Success Alert -->
    @if(session('success'))
        <div style="background: #e6f4f4; border: 1.5px solid rgba(13, 148, 136, 0.3); color: #0d9488; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                {{ session('success') }}
            </div>
            <button onclick="this.parentElement.remove()" style="background:none; border:none; color:#0d9488; cursor:pointer; font-size: 1.1rem;">&times;</button>
        </div>
    @endif

    <!-- Error Alert -->
    @if($errors->has('error'))
        <div style="background: #fef2f2; border: 1.5px solid rgba(239, 68, 68, 0.3); color: #dc2626; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                {{ $errors->first('error') }}
            </div>
            <button onclick="this.parentElement.remove()" style="background:none; border:none; color:#dc2626; cursor:pointer; font-size: 1.1rem;">&times;</button>
        </div>
    @endif

    <!-- Header Box -->
    <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 16px; padding: 24px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
        <div>
            <h1 style="font-size: 1.5rem; font-weight: 700; color: #0f172a; margin: 0 0 6px 0; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-images" style="color: #0d9488;"></i>
                Homepage Banners
            </h1>
            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">
                Manage dynamic hero carousel banners displayed on your storefront homepage.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.banners.create') }}" style="background: #0d9488; color: #ffffff; font-weight: 600; padding: 10px 20px; border-radius: 10px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(13,148,136,0.25);">
                <i class="fas fa-plus"></i> Add New Banner
            </a>
        </div>
    </div>

    <!-- Banners List / Grid -->
    @if(isset($banners) && $banners->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
            @foreach($banners as $banner)
                <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.03); display: flex; flex-direction: column; transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.03)';">
                    
                    <!-- Preview Image -->
                    <div style="position: relative; height: 170px; background: #0f172a; overflow: hidden;">
                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                        
                        <!-- Status Badge Overlay -->
                        <div style="position: absolute; top: 12px; right: 12px;">
                            @if($banner->is_active)
                                <span style="background: rgba(13, 148, 136, 0.9); color: #ffffff; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 4px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="fas fa-check-circle"></i> Active
                                </span>
                            @else
                                <span style="background: rgba(100, 116, 139, 0.9); color: #ffffff; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 4px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="fas fa-eye-slash"></i> Inactive
                                </span>
                            @endif
                        </div>

                        <!-- Order Badge Overlay & Mobile Badge -->
                        <div style="position: absolute; top: 12px; left: 12px; display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                            <span style="background: rgba(15, 23, 42, 0.85); color: #ffffff; font-size: 0.75rem; font-weight: 700; padding: 4px 10px; border-radius: 8px;">
                                Order: #{{ $banner->order }}
                            </span>
                            @if($banner->mobile_image_name)
                                <span style="background: rgba(13, 148, 136, 0.9); color: #ffffff; font-size: 0.7rem; font-weight: 600; padding: 3px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fas fa-mobile-alt"></i> Mobile Image
                                </span>
                            @else
                                <span style="background: rgba(100, 116, 139, 0.85); color: #ffffff; font-size: 0.7rem; font-weight: 600; padding: 3px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fas fa-desktop"></i> Desktop Only
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Details -->
                    <div style="padding: 18px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin: 0 0 8px 0; word-break: break-word;">
                                {{ $banner->title }}
                            </h3>
                            @if(!empty($banner->cta_url))
                                <p style="font-size: 0.82rem; color: #64748b; margin: 0 0 14px 0; word-break: break-all; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-link" style="color: #0d9488;"></i>
                                    <a href="{{ $banner->cta_url }}" target="_blank" style="color: #0d9488; text-decoration: none;">{{ Str::limit($banner->cta_url, 35) }}</a>
                                </p>
                            @else
                                <p style="font-size: 0.82rem; color: #94a3b8; margin: 0 0 14px 0; font-style: italic;">
                                    No Link / Image Banner Only
                                </p>
                            @endif
                        </div>

                        <!-- Actions Bar -->
                        <div style="border-top: 1px solid #f1f5f9; padding-top: 14px; margin-top: 10px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                            <a href="{{ route('admin.banners.edit', $banner->id) }}" style="background: #e6f4f4; color: #0d9488; font-weight: 600; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 6px; transition: background 0.2s;">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this banner?');" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #fef2f2; color: #dc2626; border: 1px solid rgba(220,38,38,0.2); font-weight: 600; padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background 0.2s;">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div style="background: #ffffff; border: 1.5px dashed #cbd5e1; border-radius: 16px; padding: 48px 24px; text-align: center;">
            <div style="width: 60px; height: 60px; background: #e6f4f4; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto; color: #0d9488; font-size: 1.5rem;">
                <i class="fas fa-images"></i>
            </div>
            <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin: 0 0 8px 0;">No Banners Added Yet</h3>
            <p style="color: #64748b; font-size: 0.9rem; max-width: 450px; margin: 0 auto 20px auto;">
                The storefront homepage is currently displaying default fallback hero slides. Add your first dynamic banner to take control!
            </p>
            <a href="{{ route('admin.banners.create') }}" style="background: #0d9488; color: #ffffff; font-weight: 600; padding: 10px 22px; border-radius: 10px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem;">
                <i class="fas fa-plus"></i> Add New Banner
            </a>
        </div>
    @endif

</div>
@endsection
