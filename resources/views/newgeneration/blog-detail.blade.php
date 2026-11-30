@extends('bawanytraders.layouts.app')

@section('title', $blog->title . ' | Bawany Traders Official')

@section('content')

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 15px 0; background: var(--bg-light); border-bottom: 1px solid var(--border-color);">
    <div class="container" style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-muted);">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none;">Home</a>
      <span>/</span>
      <a href="{{ route('bawany.blogs') }}" style="color: var(--primary-teal); text-decoration: none;">Blogs</a>
      <span>/</span>
      <span style="color: var(--text-dark); font-weight: 600;">{{ $blog->title }}</span>
    </div>
  </div>

  <section style="padding: 40px 0 60px;">
    <div class="container" style="max-width: 850px;">
      
      <div style="background: var(--white); padding: 35px; border-radius: 16px; border: 1px solid var(--border-color);">
        <span style="font-size: 0.85rem; color: var(--primary-teal); font-weight: 600;">Published on {{ optional($blog->created_at)->format('F j, Y') }}</span>
        <h1 style="font-size: 1.8rem; margin: 10px 0 20px; color: var(--text-dark); border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">{{ $blog->title }}</h1>

        @if($blog->image_path)
          <div style="width: 100%; height: 350px; border-radius: 12px; overflow: hidden; margin-bottom: 25px; background: #fafafa;">
            <img src="{{ asset($blog->image_path) }}" alt="{{ $blog->title }}" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
        @endif

        <div style="font-size: 1rem; line-height: 1.7; color: var(--text-dark);" class="blog-content-body">
          {!! $blog->content !!}
        </div>
      </div>

    </div>
  </section>

@endsection
