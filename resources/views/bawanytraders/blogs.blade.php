@extends('bawanytraders.layouts.app')

@section('title', 'Blogs & Articles | Bawany Traders Official')

@section('content')

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 15px 0; background: var(--bg-light); border-bottom: 1px solid var(--border-color);">
    <div class="container" style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-muted);">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none;">Home</a>
      <span>/</span>
      <span style="color: var(--text-dark); font-weight: 600;">Blog Posts</span>
    </div>
  </div>

  <section style="padding: 40px 0 60px;">
    <div class="container">
      
      <div style="background: linear-gradient(135deg, #0B1325 0%, #1A263E 100%); padding: 30px; border-radius: 16px; margin-bottom: 35px; color: var(--white); display: flex; justify-content: space-between; align-items: center;">
        <div>
          <h1 style="font-size: 1.8rem; margin-bottom: 8px;">Latest Articles & Buying Guides</h1>
          <p style="opacity: 0.85; font-size: 0.95rem;">Tips on baby care essentials, ride-on bike maintenance and product reviews.</p>
        </div>
        <div style="font-size: 2.5rem; opacity: 0.3;">
          <i class="fas fa-newspaper"></i>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
        @forelse($blogs as $blog)
          <div style="background: var(--white); border-radius: 12px; overflow: hidden; border: 1px solid var(--border-color); display: flex; flex-direction: column;">
            <div style="height: 180px; overflow: hidden; background: #f0f0f0;">
              <img src="{{ $blog->image_path ? asset($blog->image_path) : asset('bawanytraders/images/logo.png') }}" alt="{{ $blog->title }}" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div style="padding: 20px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
              <div>
                <span style="font-size: 0.8rem; color: var(--primary-teal); font-weight: 600;">{{ optional($blog->created_at)->format('M d, Y') }}</span>
                <h3 style="font-size: 1.1rem; margin: 8px 0 10px; color: var(--text-dark); line-height: 1.4;">{{ $blog->title }}</h3>
                <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.5; margin-bottom: 15px;">{{ Str::limit(strip_tags($blog->content), 100) }}</p>
              </div>
              <a href="{{ route('bawany.blog.detail', $blog->slug) }}" style="color: var(--primary-teal); font-weight: 600; text-decoration: none; font-size: 0.9rem;">
                Read Article <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
              </a>
            </div>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 50px 20px;">
            <p>No blog posts published yet.</p>
          </div>
        @endforelse
      </div>

      <div style="margin-top: 30px;">
        {{ $blogs->links() }}
      </div>

    </div>
  </section>

@endsection
