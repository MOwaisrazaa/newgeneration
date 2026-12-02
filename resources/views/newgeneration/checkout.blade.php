@extends('newgeneration.layouts.app')

@section('title', 'Checkout | New Generation')

@section('content')
<div class="ng-co-page">
  <!-- Dedicated Minimal Checkout Header -->
  <header class="ng-co-header">
    <div class="ng-co-header-inner">
      <a href="{{ route('home') }}" class="ng-co-logo-link" aria-label="NEW GENERATION Home">
        @php
          $coLogoPath = file_exists(public_path('bawanytraders/images/logo-dark.png'))
            ? asset('bawanytraders/images/logo-dark.png')
            : asset('bawanytraders/images/logo.png');
        @endphp
        <span class="ng-co-logo-mark" style="-webkit-mask-image: url('{{ $coLogoPath }}'); mask-image: url('{{ $coLogoPath }}');" role="img" aria-label="NEW GENERATION"></span>
        <span class="ng-co-logo-text" aria-hidden="true">
          <span class="ng-co-logo-title">NEW</span>
          <span class="ng-co-logo-subtitle">GENERATION</span>
        </span>
      </a>
    </div>
  </header>

  <!-- Livewire Checkout Component -->
  @livewire('checkout')
</div>
@endsection
