@props([
    'pageKey' => 'home',
    'eyebrow' => 'BAWANY TRADERS OFFICIAL',
    'title' => '',
    'subtitle' => '',
    'ctaText' => null,
    'ctaUrl' => null,
    'secondaryCtaText' => null,
    'secondaryCtaUrl' => null,
    'fallbackImage' => 'bawanytraders/assets/baby-care-banner.jpg',
    'imagePosition' => 'center center',
    'alignment' => 'center',
    'textColor' => 'light',
])

@php
    $slide = \App\Models\CarouselSlide::getPrimarySlide($pageKey);
    $bannerEyebrow = $slide?->eyebrow ?: $eyebrow;
    $bannerTitle = $slide?->title ?: $title;
    $bannerSubtitle = $slide?->subtitle ?: $subtitle;
    $bannerCtaText = $slide?->cta_text ?: $ctaText;
    $bannerCtaUrl = $slide?->cta_url ?: $ctaUrl;
    $bannerSecondaryCtaText = $slide?->secondary_cta_text ?: $secondaryCtaText;
    $bannerSecondaryCtaUrl = $slide?->secondary_cta_url ?: $secondaryCtaUrl;

    $bannerImage = null;
    if ($slide) {
        $bannerImage = $slide->getImagePath('1200w');
    } elseif ($fallbackImage) {
        $bannerImage = preg_match('/^https?:\/\//', $fallbackImage)
            ? $fallbackImage
            : asset($fallbackImage);
    }
@endphp

<section class="bawany-banner bawany-banner--{{ $alignment }} bawany-banner--{{ $textColor }} skeleton-active" data-image-skeleton>
    @if($bannerImage)
        <img
            class="bawany-banner__img skeleton-img"
            src="{{ $bannerImage }}"
            alt=""
            aria-hidden="true"
            style="object-position: {{ $imagePosition }};"
            loading="eager"
            fetchpriority="high"
            decoding="async"
        />
        <div class="skeleton-fallback">
            <svg class="skeleton-fallback-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                <polyline points="21 15 16 10 5 21"></polyline>
            </svg>
            <span class="skeleton-fallback-text">Image unavailable</span>
        </div>
    @endif
    <div class="bawany-banner__overlay" aria-hidden="true"></div>
    <div class="container bawany-banner__inner">
        <div class="bawany-banner__content">
            <div class="bawany-banner__eyebrow">{{ $bannerEyebrow }}</div>
            <h1 class="bawany-banner__title">{!! nl2br(e(html_entity_decode($bannerTitle ?: $title, ENT_QUOTES, 'UTF-8'))) !!}</h1>
            @if($bannerSubtitle)
                <p class="bawany-banner__text">{{ $bannerSubtitle }}</p>
            @endif
            @if($bannerCtaText && $bannerCtaUrl)
                <div class="bawany-banner__actions">
                    <a class="btn btn--gold" href="{{ $bannerCtaUrl }}">{{ $bannerCtaText }}</a>
                    @if($bannerSecondaryCtaText && $bannerSecondaryCtaUrl)
                        <a class="btn btn--outline-gold" href="{{ $bannerSecondaryCtaUrl }}">{{ $bannerSecondaryCtaText }}</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
