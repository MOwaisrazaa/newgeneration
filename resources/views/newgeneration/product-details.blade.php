@extends('newgeneration.layouts.app')

@section('title', $product['name'] . ' | New Generation')

@section('content')

@php
  $hasDetailSale = !empty($product['has_valid_sale']) && !empty($product['sale_price']);
@endphp

<section class="product-detail-section" style="padding: 30px 0 50px; background: #fafbfc;">
  <div class="container">
    
    <!-- Main Product Box Grid -->
    <div class="product-detail-grid">
      
      <!-- Left Column: Image Gallery (50%) -->
      <div class="product-detail-gallery">
        @php
          $galleryList = !empty($product['gallery']) && is_array($product['gallery']) ? $product['gallery'] : [$product['image']];
          $videoUrl = $product['intro_video_url'] ?? null;
          $embedUrl = null;
          if (!empty($videoUrl)) {
              if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s#]{11})/i', $videoUrl, $vMatches)) {
                  $embedUrl = 'https://www.youtube.com/embed/' . $vMatches[1];
              } elseif (str_contains($videoUrl, 'vimeo.com/')) {
                  preg_match('/vimeo\.com\/(?:.*\/)?([0-9]+)/', $videoUrl, $vmMatches);
                  if (!empty($vmMatches[1])) {
                      $embedUrl = 'https://player.vimeo.com/video/' . $vmMatches[1];
                  }
              } elseif (str_starts_with($videoUrl, 'http://') || str_starts_with($videoUrl, 'https://')) {
                  $embedUrl = $videoUrl;
              }
          }
        @endphp

        <div class="main-image-container skeleton-active" data-image-skeleton style="cursor: zoom-in;" onclick="window.openProductLightbox()">
          @if($hasDetailSale)
            <span class="product-sale-tag">-{{ $product['discount_pct'] }}% SALE</span>
          @endif

          @if(count($galleryList) > 1)
            <button type="button" class="gallery-nav-arrow prev" onclick="event.stopPropagation(); window.prevGalleryImage();" aria-label="Previous image">
              <i class="fas fa-chevron-left"></i>
            </button>
            <button type="button" class="gallery-nav-arrow next" onclick="event.stopPropagation(); window.nextGalleryImage();" aria-label="Next image">
              <i class="fas fa-chevron-right"></i>
            </button>
          @endif

          <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" id="mainDetailImage" class="skeleton-img" style="cursor: zoom-in;" onclick="event.stopPropagation(); window.openProductLightbox();">

          <div class="skeleton-fallback">
            <svg class="skeleton-fallback-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
              <circle cx="8.5" cy="8.5" r="1.5"></circle>
              <polyline points="21 15 16 10 5 21"></polyline>
            </svg>
            <span class="skeleton-fallback-text">Image unavailable</span>
          </div>

          @if(!empty($embedUrl))
            <div id="mainDetailVideoWrapper" style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 15; background: #0b132a; border-radius: inherit; overflow: hidden;">
              <iframe id="mainDetailVideoIframe" src="" data-embed-url="{{ $embedUrl }}" title="Product Video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen style="width: 100%; height: 100%; border: none;"></iframe>
            </div>
          @endif
        </div>

        @if(count($galleryList) > 1 || !empty($embedUrl))
          <div class="thumbnail-list" id="thumbnailList">
            @foreach($galleryList as $index => $gUrl)
              <div class="thumb-item skeleton-active {{ $index === 0 ? 'active' : '' }}" data-image-skeleton
                   onclick="window.changeDetailMainImage('{{ $gUrl }}', {{ $index }}, this)">
                <img src="{{ $gUrl }}" alt="{{ $product['name'] }} thumbnail {{ $index + 1 }}" class="skeleton-img">
              </div>
            @endforeach

            @if(!empty($embedUrl))
              <div class="thumb-item video-thumb-item" id="videoThumbItem" onclick="window.selectDetailVideo(this)">
                <div class="video-thumb-content" style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-radius: 8px; box-sizing: border-box; gap: 3px; position: relative; overflow: hidden;">
                  <div style="width: 22px; height: 22px; border-radius: 50%; background: rgba(0, 150, 154, 0.25); border: 1.5px solid var(--primary-teal, #176B4D); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-play" style="font-size: 0.6rem; color: #ffffff; margin-left: 1px;"></i>
                  </div>
                  <span style="font-size: 0.55rem; font-weight: 800; color: #cbd5e1; letter-spacing: 0.5px; text-transform: uppercase;">VIDEO</span>
                </div>
              </div>
            @endif
          </div>
        @endif

        <script>
          var detailGalleryImages = @json($galleryList);
          var currentGalleryIndex = 0;
          var isLightboxOpen = false;
          var isVideoActive = false;
          var videoEmbedUrl = @json($embedUrl);

          window.switchToImageMode = function() {
            isVideoActive = false;
            var mainImg = document.getElementById('mainDetailImage');
            var videoWrap = document.getElementById('mainDetailVideoWrapper');
            var iframe = document.getElementById('mainDetailVideoIframe');

            if (mainImg) mainImg.style.display = 'block';
            if (videoWrap) {
              videoWrap.style.display = 'none';
              if (iframe) iframe.src = '';
            }

            var mainContainer = document.querySelector('.main-image-container');
            if (mainContainer) mainContainer.style.cursor = 'zoom-in';
          };

          window.selectDetailVideo = function(thumbElement) {
            if (!videoEmbedUrl) return;

            isVideoActive = true;
            
            var mainImg = document.getElementById('mainDetailImage');
            var videoWrap = document.getElementById('mainDetailVideoWrapper');
            var iframe = document.getElementById('mainDetailVideoIframe');

            if (mainImg) mainImg.style.display = 'none';
            if (videoWrap) videoWrap.style.display = 'block';

            if (iframe && (!iframe.src || iframe.src === 'about:blank' || iframe.src === window.location.href)) {
              var sep = videoEmbedUrl.indexOf('?') !== -1 ? '&' : '?';
              iframe.src = videoEmbedUrl + sep + 'autoplay=1';
            }

            var mainContainer = document.querySelector('.main-image-container');
            if (mainContainer) mainContainer.style.cursor = 'default';

            var thumbs = document.querySelectorAll('#thumbnailList .thumb-item');
            thumbs.forEach(function(t) {
              t.classList.remove('active');
            });

            var vidThumb = thumbElement || document.getElementById('videoThumbItem');
            if (vidThumb) vidThumb.classList.add('active');
          };

          window.updateGalleryView = function(index) {
            if (!detailGalleryImages || detailGalleryImages.length === 0) return;

            if (isVideoActive) {
              window.switchToImageMode();
            }

            if (index < 0) index = detailGalleryImages.length - 1;
            if (index >= detailGalleryImages.length) index = 0;
            currentGalleryIndex = index;
            
            var mainImg = document.getElementById('mainDetailImage');
            if (mainImg) {
              mainImg.src = detailGalleryImages[currentGalleryIndex];
              if (window.NewGenerationSkeleton && mainImg.closest('.main-image-container')) {
                var mainCont = mainImg.closest('.main-image-container');
                delete mainCont.dataset.skeletonBound;
                window.NewGenerationSkeleton.setup(mainCont, mainImg);
              }
            }
            
            var thumbs = document.querySelectorAll('#thumbnailList .thumb-item');
            thumbs.forEach(function(t, i) {
              t.classList.remove('active');
              if (i === currentGalleryIndex && !t.classList.contains('video-thumb-item')) {
                t.classList.add('active');
              }
            });

            if (isLightboxOpen) {
              window.updateLightboxImage();
            }
          };

          window.changeDetailMainImage = function(src, index, element) {
            window.updateGalleryView(index);
          };

          window.prevGalleryImage = function() {
            window.updateGalleryView(currentGalleryIndex - 1);
          };

          window.nextGalleryImage = function() {
            window.updateGalleryView(currentGalleryIndex + 1);
          };

          // LIGHTBOX CONTROLS
          window.openProductLightbox = function(index) {
            if (isVideoActive) return; // Do not open lightbox when video is active

            if (typeof index === 'number') {
              currentGalleryIndex = index;
            }
            var modal = document.getElementById('productLightboxModal');
            if (!modal) return;

            isLightboxOpen = true;
            window.updateLightboxImage();
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
          };

          window.closeProductLightbox = function() {
            var modal = document.getElementById('productLightboxModal');
            if (!modal) return;

            isLightboxOpen = false;
            modal.classList.remove('active');
            document.body.style.overflow = '';
          };

          window.updateLightboxImage = function() {
            var lbImg = document.getElementById('lightboxMainImage');
            var lbCounter = document.getElementById('lightboxCounter');
            if (lbImg && detailGalleryImages[currentGalleryIndex]) {
              lbImg.src = detailGalleryImages[currentGalleryIndex];
            }
            if (lbCounter && detailGalleryImages.length > 1) {
              lbCounter.textContent = (currentGalleryIndex + 1) + ' / ' + detailGalleryImages.length;
            }
          };

          window.prevLightboxImage = function() {
            window.updateGalleryView(currentGalleryIndex - 1);
          };

          window.nextLightboxImage = function() {
            window.updateGalleryView(currentGalleryIndex + 1);
          };

          document.addEventListener('keydown', function(e) {
            if (!isLightboxOpen) return;
            if (e.key === 'Escape' || e.key === 'Esc') {
              window.closeProductLightbox();
            } else if (e.key === 'ArrowLeft') {
              window.prevLightboxImage();
            } else if (e.key === 'ArrowRight') {
              window.nextLightboxImage();
            }
          });
        </script>
      </div>

      <!-- Right Column: Product Info (50%) -->
      <div class="product-detail-info">
        
        <!-- Breadcrumb -->
        <div class="detail-breadcrumb-bar">
          <a href="{{ route('home') }}">HOME</a> <span>/</span> <a href="{{ route('bawany.collection') }}">SHOP</a>
        </div>

        <!-- Category -->
        <div class="detail-category-label">
          <a href="{{ route('bawany.collection', ['category' => $product['category_slug']]) }}">{{ $product['category_name'] }}</a>
        </div>

        <!-- Product Title -->
        <h1 class="detail-product-title">{{ $product['name'] }}</h1>
        
        <!-- Rating & Review Count -->
        <div class="detail-rating-row">
          <div class="rating-stars">
            @for($i = 1; $i <= 5; $i++)
              @if($i <= floor($averageRating))
                <i class="fas fa-star"></i>
              @elseif($i - 0.5 <= $averageRating)
                <i class="fas fa-star-half-alt"></i>
              @else
                <i class="far fa-star"></i>
              @endif
            @endfor
          </div>
          <a href="#tabReviews" onclick="switchTab('tabReviews')" class="rating-link-count">({{ $ratingCount }} reviews)</a>
        </div>

        <!-- Price & Stock Row -->
        <div class="detail-price-stock-row">
          <div class="prices-group">
            @if($hasDetailSale)
              <span class="price-current">Rs. {{ number_format($product['sale_price']) }}</span>
              <span class="price-old">Rs. {{ number_format($product['price']) }}</span>
              <span class="discount-badge">{{ $product['discount_pct'] }}% OFF</span>
            @else
              <span class="price-current">Rs. {{ number_format($product['price']) }}</span>
            @endif
          </div>

          <div class="stock-wishlist-group">
            @if($product['stock'] > 0)
              <span class="stock-badge in-stock"><span class="dot"></span> In Stock</span>
            @else
              <span class="stock-badge out-stock"><span class="dot"></span> Out of Stock</span>
            @endif

            <button type="button" class="wishlist-btn-pill" data-wishlist-slug="{{ $product['slug'] }}" onclick="toggleWishlist('{{ $product['slug'] }}', this)" aria-label="Add to wishlist">
              <i class="far fa-heart" id="wishlistIcon-{{ $product['slug'] }}"></i>
            </button>
          </div>
        </div>

        <!-- Description Brief -->
        @if(!empty($product['description']))
          <p class="product-brief-description" style="color: #475569; font-size: 0.92rem; line-height: 1.55; margin: 0 0 10px 0;">
            {{ $product['description'] }}
          </p>
        @endif

        <!-- Quantity Picker & Add to Cart -->
        <div class="detail-purchase-row">
          <div class="quantity-picker-stepper">
            <button type="button" class="qty-btn" id="qtyMinusBtn" aria-label="Decrease quantity"><i class="fas fa-minus"></i></button>
            <input type="number" id="detailQtyInput" value="1" min="1" max="{{ max(1, $product['stock']) }}" readonly aria-label="Product quantity">
            <button type="button" class="qty-btn" id="qtyPlusBtn" aria-label="Increase quantity"><i class="fas fa-plus"></i></button>
          </div>

          <form action="{{ route('bawany.cart.add', $product['slug']) }}" method="POST" class="add-to-cart-form" id="detailAddToCartForm">
            @csrf
            <input type="hidden" name="quantity" id="cartFormQtyInput" value="1">
            <button type="submit" class="btn add-to-cart-action-btn" {{ $product['stock'] <= 0 ? 'disabled' : '' }}>
              <i class="fas fa-shopping-cart"></i> <span>{{ $product['stock'] > 0 ? 'ADD TO CART' : 'OUT OF STOCK' }}</span>
            </button>
          </form>
        </div>

        @php
          $nowDate = \Carbon\Carbon::now();
          $purchasedStr = $nowDate->format('j M Y');

          $dispatchCarbon = $nowDate->copy();
          $dispatchStr = $dispatchCarbon->format('j M Y');

          // Karachi Delivered Range (+1 to +2 days)
          $dStartKarachi = $nowDate->copy()->addDays(1);
          $dEndKarachi = $nowDate->copy()->addDays(2);
          if ($dStartKarachi->format('M Y') === $dEndKarachi->format('M Y')) {
              $deliveredKarachiStr = $dStartKarachi->format('j M') . ' - ' . $dEndKarachi->format('j M Y');
          } elseif ($dStartKarachi->format('Y') === $dEndKarachi->format('Y')) {
              $deliveredKarachiStr = $dStartKarachi->format('j M') . ' - ' . $dEndKarachi->format('j M Y');
          } else {
              $deliveredKarachiStr = $dStartKarachi->format('j M Y') . ' - ' . $dEndKarachi->format('j M Y');
          }

          // Out of City Delivered Range (+4 to +5 days)
          $dStartOut = $nowDate->copy()->addDays(2);
          $dEndOut = $nowDate->copy()->addDays(4);
          if ($dStartOut->format('M Y') === $dEndOut->format('M Y')) {
              $deliveredOutStr = $dStartOut->format('j M') . ' - ' . $dEndOut->format('j M Y');
          } elseif ($dStartOut->format('Y') === $dEndOut->format('Y')) {
              $deliveredOutStr = $dStartOut->format('j M') . ' - ' . $dEndOut->format('j M Y');
          } else {
              $deliveredOutStr = $dStartOut->format('j M Y') . ' - ' . $dEndOut->format('j M Y');
          }
        @endphp

        <!-- Estimated Delivery UI Block -->
        <div class="detail-estimated-delivery" style="margin-top: 20px; margin-bottom: 20px; background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 16px; padding: 18px; box-shadow: 0 2px 10px rgba(15,23,42,0.02);">
          <h4 style="font-size: 0.78rem; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; margin: 0 0 12px 0;">
            ESTIMATED DELIVERY
          </h4>

          <!-- Segmented Tabs -->
          <div class="delivery-tabs-segmented" style="display: flex; background: #f1f5f9; padding: 4px; border-radius: 10px; gap: 4px; margin-bottom: 20px;">
            <button type="button" class="del-tab-btn active" id="delTabKarachi" onclick="switchDeliveryTab('karachi')" style="flex: 1; padding: 8px 12px; border: none; border-radius: 8px; font-size: 0.82rem; font-weight: 700; cursor: pointer; transition: all 0.2s ease; background: #ffffff; color: #176B4D; box-shadow: 0 2px 4px rgba(0,0,0,0.05); border: 1px solid rgba(13,148,136,0.3); display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
              <i class="fas fa-location-dot" style="font-size: 0.85rem;"></i>
              <span>Within Karachi</span>
            </button>
            <button type="button" class="del-tab-btn" id="delTabOut" onclick="switchDeliveryTab('out')" style="flex: 1; padding: 8px 12px; border: none; border-radius: 8px; font-size: 0.82rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; background: transparent; color: #64748b; border: 1px solid transparent; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
              <i class="fas fa-truck" style="font-size: 0.85rem;"></i>
              <span>Out of City</span>
            </button>
          </div>

          <!-- Timeline Steps -->
          <div class="delivery-timeline-wrapper">
            <div class="delivery-timeline-grid" style="display: flex; align-items: flex-start; justify-content: space-between; position: relative;">
              
              <!-- Step 1: Purchased -->
              <div class="timeline-step" style="flex: 1; text-align: center; position: relative; z-index: 2;">
                <div class="timeline-icon-circle" style="width: 44px; height: 44px; border-radius: 50%; border: 2px solid #176B4D; background: #ffffff; color: #176B4D; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 2px 8px rgba(13,148,136,0.15);">
                  <i class="fas fa-shopping-bag" style="font-size: 1.1rem;"></i>
                </div>
                <div style="font-size: 0.84rem; font-weight: 700; color: #0f172a; margin-top: 8px; margin-bottom: 2px;">Purchased</div>
                <div style="font-size: 0.75rem; font-weight: 600; color: #64748b;">{{ $purchasedStr }}</div>
              </div>

              <!-- Connector Line 1 -->
              <div class="timeline-line" style="flex: 1; height: 2px; background: #176B4D; margin-top: 21px; margin-left: -15px; margin-right: -15px; z-index: 1;"></div>

              <!-- Step 2: Dispatch -->
              <div class="timeline-step" style="flex: 1; text-align: center; position: relative; z-index: 2;">
                <div class="timeline-icon-circle" style="width: 44px; height: 44px; border-radius: 50%; border: 2px solid #176B4D; background: #ffffff; color: #176B4D; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 2px 8px rgba(13,148,136,0.15);">
                  <i class="fas fa-truck-fast" style="font-size: 1.1rem;"></i>
                </div>
                <div style="font-size: 0.84rem; font-weight: 700; color: #0f172a; margin-top: 8px; margin-bottom: 2px;">Dispatch</div>
                <div style="font-size: 0.75rem; font-weight: 600; color: #64748b;">{{ $dispatchStr }}</div>
              </div>

              <!-- Connector Line 2 -->
              <div class="timeline-line" style="flex: 1; height: 2px; background: #176B4D; margin-top: 21px; margin-left: -15px; margin-right: -15px; z-index: 1;"></div>

              <!-- Step 3: Delivered -->
              <div class="timeline-step" style="flex: 1; text-align: center; position: relative; z-index: 2;">
                <div class="timeline-icon-circle" style="width: 44px; height: 44px; border-radius: 50%; border: 2px solid #176B4D; background: #ffffff; color: #176B4D; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 2px 8px rgba(13,148,136,0.15);">
                  <i class="fas fa-box-open" style="font-size: 1.1rem;"></i>
                </div>
                <div style="font-size: 0.84rem; font-weight: 700; color: #0f172a; margin-top: 8px; margin-bottom: 2px;">Delivered</div>
                <div id="deliveredDateVal" style="font-size: 0.75rem; font-weight: 600; color: #64748b;">{{ $deliveredKarachiStr }}</div>
              </div>

            </div>
          </div>
        </div>

        <!-- Trust Badges Card -->
        <div class="detail-trust-card">
          <div class="trust-badge-item">
            <div class="trust-icon-bg"><i class="fas fa-shield-alt"></i></div>
            <span class="trust-text">100% Authentic</span>
          </div>
          <div class="trust-badge-item">
            <div class="trust-icon-bg"><i class="fas fa-truck"></i></div>
            <span class="trust-text">Fast Shipping</span>
          </div>
          <div class="trust-badge-item">
            <div class="trust-icon-bg"><i class="fas fa-lock"></i></div>
            <span class="trust-text">Secure Checkout</span>
          </div>
        </div>

        <!-- Metadata (SKU & Category) -->
        <div class="detail-meta-row">
          <span><strong>SKU:</strong> {{ $product['sku'] }}</span>
          <span><strong>Category:</strong> {{ $product['category_name'] }}</span>
        </div>

      </div>

    </div>

    <!-- ==========================================
         TABS SECTION (DESCRIPTION)
         ========================================== -->
    <div class="product-tabs-container" style="background: #ffffff; border-radius: 20px; border: 1.5px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin-bottom: 40px;">
      
      <!-- Tab Headers -->
      <div class="tab-headers" style="display: flex; border-bottom: 1.5px solid #e2e8f0; background: #f8fafc;">
        <button class="tab-btn active" onclick="switchTab('tabDesc')" id="btnTabDesc" style="padding: 16px 24px; font-weight: 800; font-size: 0.92rem; border: none; background: transparent; cursor: pointer; color: #64748b; border-bottom: 3px solid transparent; transition: all 0.2s;">Description</button>
      </div>

      <!-- Tab Panels -->
      <div class="tab-panels" style="padding: 32px;">
        
        <!-- Panel 1: Description -->
        <div class="tab-panel active" id="tabDesc">
          <div class="rich-text-content" style="color: #334155; line-height: 1.7; font-size: 0.95rem;">
            @if(!empty($product['long_description']))
              {!! $product['long_description'] !!}
            @else
              <p>{{ $product['description'] }}</p>
            @endif
          </div>
        </div>

      </div>

    </div>

    <!-- ==========================================
         REVIEWS SECTION (SEPARATE FULL SECTION)
         ========================================== -->
    <div class="product-reviews-section" style="background: #ffffff; border-radius: 20px; border: 1.5px solid #e2e8f0; padding: 32px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin-bottom: 40px;">
      
      <!-- Section Header -->
      <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1.5px solid #e2e8f0; padding-bottom: 18px; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
        <div>
          <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 10px;">
            <span>Customer Reviews</span>
            <span style="font-size: 0.85rem; font-weight: 700; background: rgba(13, 148, 136, 0.1); color: #176B4D; padding: 3px 10px; border-radius: 20px;">{{ $ratingCount }} {{ Str::plural('review', $ratingCount) }}</span>
          </h2>
          <p style="font-size: 0.85rem; color: #64748b; margin: 4px 0 0 0;">Read authentic feedback from verified buyers</p>
        </div>
        
        <div style="display: flex; align-items: center; gap: 12px; background: #f8fafc; padding: 8px 18px; border-radius: 12px; border: 1px solid #e2e8f0;">
          <span style="font-size: 1.5rem; font-weight: 800; color: #0f172a;">★ {{ number_format($averageRating, 1) }}</span>
          <span style="font-size: 0.85rem; color: #64748b; font-weight: 600;">/ 5</span>
        </div>
      </div>

      <!-- Rating Breakdown Summary -->
      <div class="reviews-summary-grid" style="display: grid; grid-template-columns: 220px minmax(0, 1fr); gap: 32px; margin-bottom: 32px; padding-bottom: 28px; border-bottom: 1px solid #e2e8f0;">
        
        <div class="rating-breakdown-box" style="text-align: center; background: #f8fafc; padding: 24px; border-radius: 16px; border: 1px solid #e2e8f0;">
          <h3 style="font-size: 3rem; font-weight: 800; color: #0f172a; margin: 0; line-height: 1;">{{ number_format($averageRating, 1) }}</h3>
          <div style="color: #f59e0b; margin: 8px 0;">
            @for($i = 1; $i <= 5; $i++)
              @if($i <= floor($averageRating)) <i class="fas fa-star"></i>
              @elseif($i - 0.5 <= $averageRating) <i class="fas fa-star-half-alt"></i>
              @else <i class="far fa-star"></i>
              @endif
            @endfor
          </div>
          <p style="font-size: 0.8rem; color: #64748b; margin: 0;">Based on {{ $ratingCount }} review(s)</p>
        </div>

        <div class="star-bars-container" style="display: flex; flex-direction: column; justify-content: center; gap: 8px;">
          @foreach([5,4,3,2,1] as $star)
            @php
              $cnt = $ratingBreakdown[$star] ?? 0;
              $pct = $ratingCount > 0 ? round(($cnt / $ratingCount) * 100) : 0;
            @endphp
            <div style="display: flex; align-items: center; gap: 12px; font-size: 0.82rem; font-weight: 700; color: #475569;">
              <span style="width: 45px;">{{ $star }} Star</span>
              <div style="flex: 1; height: 8px; background: #f1f5f9; border-radius: 4px; overflow: hidden;">
                <div style="width: {{ $pct }}%; height: 100%; background: #f59e0b; border-radius: 4px;"></div>
              </div>
              <span style="width: 35px; text-align: right;">{{ $pct }}%</span>
            </div>
          @endforeach
        </div>

      </div>

      <!-- Write a Review Form (Full Width Premium Card) -->
      <div class="write-review-container" style="background: #ffffff; border: 1.5px solid #e2e8f0; padding: 28px; border-radius: 16px; margin-bottom: 32px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);">
        
        @if(session('success'))
          <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 12px 16px; border-radius: 10px; font-size: 0.88rem; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-check-circle" style="color: #166534; font-size: 1rem;"></i>
            <span>{{ session('success') }}</span>
          </div>
        @endif

        @if(session('error'))
          <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 10px; font-size: 0.88rem; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-exclamation-circle" style="color: #991b1b; font-size: 1rem;"></i>
            <span>{{ session('error') }}</span>
          </div>
        @endif

        <form action="{{ route('products.rate', $product['slug']) }}" method="POST" id="productReviewForm" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product['db_id'] }}">
          <input type="hidden" name="rating" id="reviewRatingInput" value="{{ old('rating', 5) }}" required>

          <!-- Header Row -->
          <div class="write-review-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; flex-wrap: wrap; margin-bottom: 22px; padding-bottom: 18px; border-bottom: 1px solid #f1f5f9;">
            <div>
              <h3 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0 0 4px 0; font-family: 'Space Grotesk', sans-serif;">
                Write a Review
              </h3>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.45;">
                Share your experience with this product. Your feedback helps other customers make better choices.
              </p>
            </div>

            <!-- Rating Selector Group -->
            <div class="rating-select-group" style="display: flex; flex-direction: column; align-items: flex-end; gap: 6px;">
              <label style="font-size: 0.78rem; font-weight: 700; color: #334155; letter-spacing: 0.5px; text-transform: uppercase;">YOUR RATING *</label>
              
              <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div id="starRatingSelector" style="display: flex; align-items: center; gap: 4px;" role="radiogroup" aria-label="Rating">
                  @for($star = 1; $star <= 5; $star++)
                    <button type="button" 
                            class="star-rating-btn" 
                            data-value="{{ $star }}" 
                            aria-label="{{ $star }} {{ Str::plural('Star', $star) }}"
                            style="background: transparent; border: none; padding: 2px; cursor: pointer; color: #f59e0b; font-size: 1.75rem; line-height: 1; transition: transform 0.15s ease, color 0.15s ease; outline: none;">
                      <i class="fas fa-star" style="pointer-events: none;"></i>
                    </button>
                  @endfor
                </div>

                <span id="starRatingLabel" style="font-size: 0.82rem; font-weight: 700; color: #0f172a; background: #f8fafc; padding: 4px 12px; border-radius: 6px; border: 1px solid #e2e8f0; white-space: nowrap;">
                  5 Stars - Excellent
                </span>
              </div>
              @error('rating')
                <div style="color: #ef4444; font-size: 0.78rem; font-weight: 600; margin-top: 4px;">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <!-- Customer Name & Email Inputs -->
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 20px;">
            <div>
              <label for="reviewNameInput" style="display: block; font-size: 0.78rem; font-weight: 700; color: #334155; margin-bottom: 8px; letter-spacing: 0.5px; text-transform: uppercase;">
                CUSTOMER NAME *
              </label>
              <input type="text" 
                     id="reviewNameInput" 
                     name="reviewer_name" 
                     value="{{ old('reviewer_name', Auth::check() ? Auth::user()->name : '') }}" 
                     required 
                     placeholder="Enter your name" 
                     style="width: 100%; height: 44px; padding: 0 16px; border: 1.5px solid #cbd5e1; border-radius: 10px; outline: none; font-family: inherit; font-size: 0.92rem; color: #0f172a; box-sizing: border-box; transition: border-color 0.2s ease, box-shadow 0.2s ease;">
              @error('reviewer_name')
                <div style="color: #ef4444; font-size: 0.78rem; font-weight: 600; margin-top: 4px;">{{ $message }}</div>
              @enderror
            </div>

            <div>
              <label for="reviewEmailInput" style="display: block; font-size: 0.78rem; font-weight: 700; color: #334155; margin-bottom: 8px; letter-spacing: 0.5px; text-transform: uppercase;">
                EMAIL ADDRESS *
              </label>
              <input type="email" 
                     id="reviewEmailInput" 
                     name="reviewer_email" 
                     value="{{ old('reviewer_email', Auth::check() ? Auth::user()->email : '') }}" 
                     required 
                     placeholder="Enter your email" 
                     style="width: 100%; height: 44px; padding: 0 16px; border: 1.5px solid #cbd5e1; border-radius: 10px; outline: none; font-family: inherit; font-size: 0.92rem; color: #0f172a; box-sizing: border-box; transition: border-color 0.2s ease, box-shadow 0.2s ease;">
              @error('reviewer_email')
                <div style="color: #ef4444; font-size: 0.78rem; font-weight: 600; margin-top: 4px;">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <!-- Review Image Attachment (Optional) -->
          <div style="margin-bottom: 20px;">
            <label for="reviewImageInput" style="display: block; font-size: 0.78rem; font-weight: 700; color: #334155; margin-bottom: 8px; letter-spacing: 0.5px; text-transform: uppercase;">
              REVIEW IMAGE (OPTIONAL)
            </label>
            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
              <input type="file" 
                     id="reviewImageInput" 
                     name="review_image" 
                     accept="image/jpeg,image/png,image/webp" 
                     style="font-size: 0.88rem; color: #475569; padding: 6px 0;">
              <span style="font-size: 0.78rem; color: #64748b;">JPG, PNG or WebP - Max 2MB</span>
            </div>
            @error('review_image')
              <div style="color: #ef4444; font-size: 0.78rem; font-weight: 600; margin-top: 4px;">{{ $message }}</div>
            @enderror
          </div>

          <!-- Review Textarea -->
          <div style="margin-bottom: 20px;">
            <label for="reviewCommentTextarea" style="display: block; font-size: 0.78rem; font-weight: 700; color: #334155; margin-bottom: 8px; letter-spacing: 0.5px; text-transform: uppercase;">
              YOUR REVIEW *
            </label>
            <textarea id="reviewCommentTextarea" 
                      name="comment" 
                      rows="4" 
                      required 
                      placeholder="Share your experience with this product..." 
                      style="width: 100%; min-height: 120px; padding: 14px 16px; border: 1.5px solid #cbd5e1; border-radius: 10px; outline: none; font-family: inherit; font-size: 0.92rem; color: #0f172a; box-sizing: border-box; resize: vertical; transition: border-color 0.2s ease, box-shadow 0.2s ease;">{{ old('comment') }}</textarea>
            @error('comment')
              <div style="color: #ef4444; font-size: 0.78rem; font-weight: 600; margin-top: 6px;">{{ $message }}</div>
            @enderror
          </div>

          <!-- Submit Button Row -->
          <div style="display: flex; justify-content: flex-end;">
            <button type="submit" 
                    class="review-submit-btn" 
                    style="background: #176B4D; color: #ffffff; border: none; padding: 0 28px; height: 46px; border-radius: 10px; font-weight: 700; font-size: 0.92rem; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.2s ease; box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);">
              <i class="fas fa-paper-plane" style="font-size: 0.85rem;"></i>
              <span>Submit Review</span>
            </button>
          </div>
        </form>
      </div>

      <!-- Customer Feedback List Section -->
      <div class="reviews-list-section">
        <h3 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin-top: 0; margin-bottom: 18px; font-family: 'Space Grotesk', sans-serif;">
          Customer Feedback
        </h3>

        <div class="reviews-list" style="display: flex; flex-direction: column; gap: 18px;">
          @forelse($approvedRatings as $rev)
            @php
              $userObj = $rev->user;
              $reviewerName = $rev->reviewer_name ?: ($userObj->name ?? 'Verified Buyer');

              // Avatar Resolution
              $profileImage = null;
              if ($userObj) {
                  if (!empty($userObj->profile_image)) {
                      $profileImage = Str::startsWith($userObj->profile_image, ['http://', 'https://'])
                          ? $userObj->profile_image
                          : asset('storage/' . $userObj->profile_image);
                  } elseif (!empty($userObj->image)) {
                      $profileImage = Str::startsWith($userObj->image, ['http://', 'https://'])
                          ? $userObj->image
                          : asset('storage/' . $userObj->image);
                  } elseif (!empty($userObj->avatar)) {
                      $profileImage = Str::startsWith($userObj->avatar, ['http://', 'https://'])
                          ? $userObj->avatar
                          : asset('storage/' . $userObj->avatar);
                  }
              }

              // Fallback Initials (e.g. New Generation Admin -> BA)
              $words = array_filter(explode(' ', trim($reviewerName)));
              $initials = '';
              if (count($words) >= 2) {
                  $firstWord = array_shift($words);
                  $lastWord = array_pop($words);
                  $initials = strtoupper(substr($firstWord, 0, 1) . substr($lastWord, 0, 1));
              } else {
                  $initials = strtoupper(substr($reviewerName, 0, min(2, strlen($reviewerName))));
              }
            @endphp

            <div class="review-card" style="background: #ffffff; padding: 20px; border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03); transition: all 0.2s ease;">
              <div style="display: flex; gap: 16px; align-items: flex-start;">
                <!-- Avatar -->
                @if($profileImage)
                  <img src="{{ $profileImage }}" 
                       alt="{{ $reviewerName }}" 
                       class="reviewer-avatar"
                       style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid #176B4D; box-shadow: 0 2px 8px rgba(13, 148, 136, 0.15); flex-shrink: 0;">
                @else
                  <div class="reviewer-avatar" 
                       style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, #176B4D 0%, #153D30 100%); color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem; letter-spacing: 0.5px; border: 2px solid #ffffff; box-shadow: 0 2px 8px rgba(13, 148, 136, 0.2); flex-shrink: 0;">
                    {{ $initials }}
                  </div>
                @endif

                <!-- Details Column -->
                <div style="flex: 1; min-width: 0;">
                  <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; margin-bottom: 4px;">
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                      <strong style="font-size: 0.95rem; font-weight: 700; color: #0f172a; font-family: 'Space Grotesk', sans-serif;">
                        {{ $reviewerName }}
                      </strong>
                      @if($rev->is_verified_purchase)
                        <span style="font-size: 0.7rem; font-weight: 700; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; padding: 2px 8px; border-radius: 12px; display: inline-flex; align-items: center; gap: 3px;">
                          <i class="fas fa-check-circle" style="font-size: 0.65rem;"></i> Verified
                        </span>
                      @endif
                    </div>

                    <span style="font-size: 0.78rem; font-weight: 500; color: #94a3b8; white-space: nowrap;">
                      <i class="far fa-clock" style="margin-right: 4px; font-size: 0.72rem;"></i>{{ $rev->created_at->format('M d, Y') }}
                    </span>
                  </div>

                  <!-- Star Rating -->
                  <div style="color: #f59e0b; font-size: 0.85rem; margin-bottom: 10px; display: flex; align-items: center; gap: 3px;">
                    @for($s = 1; $s <= 5; $s++)
                      <i class="{{ $s <= $rev->rating ? 'fas' : 'far' }} fa-star"></i>
                    @endfor
                    <span style="font-size: 0.78rem; font-weight: 700; color: #475569; margin-left: 6px;">{{ number_format($rev->rating, 1) }}</span>
                  </div>

                  <!-- Review Text -->
                  <p style="font-size: 0.9rem; color: #334155; margin: 0; line-height: 1.6; word-break: break-word;">
                    {{ $rev->review ?? $rev->comment }}
                  </p>

                  <!-- Optional Review Image Attachment -->
                  @if(!empty($rev->review_image))
                    @php
                      $rawImg = trim($rev->review_image);
                      if (Str::startsWith($rawImg, ['http://', 'https://'])) {
                          $reviewImgUrl = $rawImg;
                      } elseif (Str::startsWith($rawImg, 'storage/')) {
                          $reviewImgUrl = asset($rawImg);
                      } else {
                          $reviewImgUrl = asset('storage/' . ltrim($rawImg, '/'));
                      }
                    @endphp
                    <div style="margin-top: 12px;">
                      <a href="{{ $reviewImgUrl }}" target="_blank" style="display: inline-block; text-decoration: none;">
                        <img src="{{ $reviewImgUrl }}" 
                             alt="Review Attachment" 
                             style="width: 100px; height: 100px; border-radius: 10px; border: 1.5px solid #cbd5e1; object-fit: cover; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05); cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease;">
                      </a>
                    </div>
                  @endif
                </div>
              </div>
            </div>
          @empty
            <div style="padding: 40px 24px; text-align: center; background: #ffffff; border-radius: 16px; border: 1.5px dashed #cbd5e1; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);">
              <div style="width: 54px; height: 54px; border-radius: 50%; background: rgba(13, 148, 136, 0.08); color: #176B4D; display: inline-flex; align-items: center; justify-content: center; font-size: 1.3rem; margin-bottom: 12px;">
                <i class="far fa-comment-alt"></i>
              </div>
              <h4 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">No Reviews Yet</h4>
              <p style="color: #64748b; font-size: 0.88rem; margin: 0;">Be the first customer to share your experience with this product!</p>
            </div>
          @endforelse

          @if($approvedRatings->hasPages())
            <div style="margin-top: 16px;">
              {{ $approvedRatings->links() }}
            </div>
          @endif
        </div>
      </div>

    </div>

    <!-- Related Products -->
    @if(isset($relatedProducts) && count($relatedProducts) > 0)
      <div class="related-products-section" style="margin-top: 40px;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px; border-bottom: 1.5px solid #e2e8f0; padding-bottom: 12px;">
          <span style="display: inline-block; width: 4px; height: 24px; background-color: #176B4D; border-radius: 2px;"></span>
          <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.6rem; font-weight: 800; color: #0f172a; margin: 0;">Related Products</h2>
        </div>
        <div class="products-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px;">
          @foreach($relatedProducts as $rel)
            @include('newgeneration.components.product-card', ['product' => $rel])
          @endforeach
        </div>
      </div>
    @endif

  </div>
</section>

<style>
  .write-review-container textarea:focus {
    border-color: #176B4D !important;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.12) !important;
  }
  .review-submit-btn:hover {
    background-color: #153D30 !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(13, 148, 136, 0.3) !important;
  }
  .star-rating-btn:hover {
    transform: scale(1.1);
  }
  @media (max-width: 767.98px) {
    .write-review-container {
      padding: 20px 16px !important;
      margin-bottom: 24px !important;
    }
    .write-review-header {
      flex-direction: column !important;
      align-items: flex-start !important;
      gap: 14px !important;
      margin-bottom: 16px !important;
      padding-bottom: 14px !important;
    }
    .rating-select-group {
      align-items: flex-start !important;
      width: 100% !important;
    }
    .review-submit-btn {
      width: 100% !important;
    }
    .reviews-summary-grid {
      grid-template-columns: 1fr !important;
      gap: 20px !important;
    }
    .product-reviews-section {
      padding: 18px 16px !important;
    }
  }
  @media (max-width: 576px) {
    .reviewer-avatar {
      width: 40px !important;
      height: 40px !important;
      font-size: 0.88rem !important;
    }
    .detail-estimated-delivery {
      padding: 14px 10px !important;
    }
    .del-tab-btn {
      padding: 6px 8px !important;
      font-size: 0.76rem !important;
    }
    .timeline-icon-circle {
      width: 36px !important;
      height: 36px !important;
      font-size: 0.9rem !important;
    }
    .timeline-line {
      margin-top: 17px !important;
    }
    .timeline-step div:nth-child(2) {
      font-size: 0.78rem !important;
    }
    .timeline-step div:nth-child(3) {
      font-size: 0.7rem !important;
    }
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Estimated Delivery Segmented Tab Switcher
    window.switchDeliveryTab = function(type) {
      const btnKarachi = document.getElementById('delTabKarachi');
      const btnOut = document.getElementById('delTabOut');
      const delVal = document.getElementById('deliveredDateVal');

      const karachiDate = @json($deliveredKarachiStr);
      const outDate = @json($deliveredOutStr);

      if (type === 'karachi') {
        if (delVal) delVal.textContent = karachiDate;
        if (btnKarachi) {
          btnKarachi.style.background = '#ffffff';
          btnKarachi.style.color = '#176B4D';
          btnKarachi.style.borderColor = 'rgba(13,148,136,0.3)';
          btnKarachi.style.boxShadow = '0 2px 4px rgba(0,0,0,0.05)';
          btnKarachi.style.fontWeight = '700';
        }
        if (btnOut) {
          btnOut.style.background = 'transparent';
          btnOut.style.color = '#64748b';
          btnOut.style.borderColor = 'transparent';
          btnOut.style.boxShadow = 'none';
          btnOut.style.fontWeight = '600';
        }
      } else {
        if (delVal) delVal.textContent = outDate;
        if (btnOut) {
          btnOut.style.background = '#ffffff';
          btnOut.style.color = '#176B4D';
          btnOut.style.borderColor = 'rgba(13,148,136,0.3)';
          btnOut.style.boxShadow = '0 2px 4px rgba(0,0,0,0.05)';
          btnOut.style.fontWeight = '700';
        }
        if (btnKarachi) {
          btnKarachi.style.background = 'transparent';
          btnKarachi.style.color = '#64748b';
          btnKarachi.style.borderColor = 'transparent';
          btnKarachi.style.boxShadow = 'none';
          btnKarachi.style.fontWeight = '600';
        }
      }
    };
    // Quantity controls
    const minusBtn = document.getElementById('qtyMinusBtn');
    const plusBtn = document.getElementById('qtyPlusBtn');
    const qtyInput = document.getElementById('detailQtyInput');
    const formQtyInput = document.getElementById('cartFormQtyInput');

    if (minusBtn && plusBtn && qtyInput) {
      minusBtn.addEventListener('click', () => {
        let val = parseInt(qtyInput.value) || 1;
        if (val > 1) {
          val--;
          qtyInput.value = val;
          if (formQtyInput) formQtyInput.value = val;
        }
      });

      plusBtn.addEventListener('click', () => {
        let val = parseInt(qtyInput.value) || 1;
        const max = parseInt(qtyInput.getAttribute('max')) || 50;
        if (val < max) {
          val++;
          qtyInput.value = val;
          if (formQtyInput) formQtyInput.value = val;
        }
      });
    }

    // Dynamic Tab Switching
    window.switchTab = function(tabId) {
      const tabs = ['tabDesc', 'tabVideo'];
      tabs.forEach(t => {
        const btn = document.getElementById('btn' + t.charAt(0).toUpperCase() + t.slice(1));
        const panel = document.getElementById(t);
        if (btn && panel) {
          if (t === tabId) {
            btn.style.color = '#176B4D';
            btn.style.borderBottomColor = '#176B4D';
            panel.style.display = 'block';
          } else {
            btn.style.color = '#64748b';
            btn.style.borderBottomColor = 'transparent';
            panel.style.display = 'none';
          }
        }
      });
    };

    // Initialize first tab style
    switchTab('tabDesc');

    // Interactive Star Rating Selector
    const starContainer = document.getElementById('starRatingSelector');
    const ratingInput = document.getElementById('reviewRatingInput');
    const ratingLabel = document.getElementById('starRatingLabel');

    if (starContainer && ratingInput && ratingLabel) {
      const starBtns = starContainer.querySelectorAll('.star-rating-btn');
      const labelsMap = {
        1: '1 Star - Terrible',
        2: '2 Stars - Poor',
        3: '3 Stars - Average',
        4: '4 Stars - Very Good',
        5: '5 Stars - Excellent'
      };

      let selectedRating = parseInt(ratingInput.value) || 5;

      const renderStars = (val) => {
        starBtns.forEach(btn => {
          const starVal = parseInt(btn.getAttribute('data-value'));
          const icon = btn.querySelector('i');
          if (starVal <= val) {
            icon.className = 'fas fa-star';
            btn.style.color = '#f59e0b';
          } else {
            icon.className = 'far fa-star';
            btn.style.color = '#cbd5e1';
          }
        });
        if (ratingLabel && labelsMap[val]) {
          ratingLabel.textContent = labelsMap[val];
        }
      };

      starBtns.forEach(btn => {
        const val = parseInt(btn.getAttribute('data-value'));

        btn.addEventListener('mouseenter', () => {
          renderStars(val);
        });

        btn.addEventListener('click', () => {
          selectedRating = val;
          ratingInput.value = val;
          renderStars(val);
        });

        btn.addEventListener('keydown', (e) => {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            selectedRating = val;
            ratingInput.value = val;
            renderStars(val);
          }
        });
      });

      starContainer.addEventListener('mouseleave', () => {
        renderStars(selectedRating);
      });
    }
  });
</script>

<!-- Lightbox Modal Markup -->
<div id="productLightboxModal" class="product-lightbox-modal" onclick="if(event.target === this || event.target.classList.contains('lightbox-backdrop') || event.target.classList.contains('lightbox-content-wrapper')) window.closeProductLightbox();">
  <div class="lightbox-backdrop"></div>
  
  <div class="lightbox-content-wrapper">
    <!-- Close Button -->
    <button type="button" class="lightbox-close-btn" onclick="window.closeProductLightbox()" aria-label="Close Lightbox">
      <i class="fas fa-times"></i>
    </button>

    <!-- Nav Prev Button -->
    @if(count($galleryList) > 1)
      <button type="button" class="lightbox-nav-btn prev" onclick="event.stopPropagation(); window.prevLightboxImage();" aria-label="Previous Image">
        <i class="fas fa-chevron-left"></i>
      </button>
    @endif

    <!-- Main Image Box -->
    <div class="lightbox-image-box" onclick="event.stopPropagation();">
      <img id="lightboxMainImage" src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
    </div>

    <!-- Nav Next Button -->
    @if(count($galleryList) > 1)
      <button type="button" class="lightbox-nav-btn next" onclick="event.stopPropagation(); window.nextLightboxImage();" aria-label="Next Image">
        <i class="fas fa-chevron-right"></i>
      </button>
    @endif

    <!-- Image Counter -->
    @if(count($galleryList) > 1)
      <div class="lightbox-counter" id="lightboxCounter">
        1 / {{ count($galleryList) }}
      </div>
    @endif
  </div>
</div>

<style>
  .main-image-container {
    cursor: zoom-in;
  }

  /* Product Lightbox Modal */
  .product-lightbox-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.25s ease, visibility 0.25s ease;
  }

  .product-lightbox-modal.active {
    opacity: 1;
    visibility: visible;
  }

  .lightbox-backdrop {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(11, 19, 37, 0.92);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
  }

  .lightbox-content-wrapper {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    padding: 20px;
    box-sizing: border-box;
  }

  .lightbox-image-box {
    max-width: 90vw;
    max-height: 88vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    padding: 12px;
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    overflow: hidden;
  }

  .lightbox-image-box img {
    max-width: 85vw;
    max-height: 82vh;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 8px;
    display: block;
    user-select: none;
    -webkit-user-drag: none;
  }

  .lightbox-close-btn {
    position: absolute;
    top: 24px;
    right: 28px;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: #ffffff;
    font-size: 1.25rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    z-index: 10;
  }

  .lightbox-close-btn:hover {
    background: #176B4D;
    border-color: #176B4D;
    transform: scale(1.08);
  }

  .lightbox-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: #ffffff;
    font-size: 1.2rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    z-index: 10;
  }

  .lightbox-nav-btn.prev {
    left: 28px;
  }

  .lightbox-nav-btn.next {
    right: 28px;
  }

  .lightbox-nav-btn:hover {
    background: #176B4D;
    border-color: #176B4D;
    transform: translateY(-50%) scale(1.1);
  }

  .lightbox-counter {
    position: absolute;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(15, 23, 42, 0.85);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    z-index: 10;
  }

  @media (max-width: 768px) {
    .lightbox-close-btn {
      top: 16px;
      right: 16px;
      width: 38px;
      height: 38px;
      font-size: 1.1rem;
    }
    .lightbox-nav-btn {
      width: 40px;
      height: 40px;
      font-size: 1rem;
    }
    .lightbox-nav-btn.prev {
      left: 10px;
    }
    .lightbox-nav-btn.next {
      right: 10px;
    }
    .lightbox-image-box {
      max-width: 95vw;
      max-height: 80vh;
      padding: 6px;
      border-radius: 12px;
    }
    .lightbox-image-box img {
      max-width: 92vw;
      max-height: 75vh;
    }
  }
</style>

<script>
  // Mobile Touch Swipe support for Lightbox
  document.addEventListener('DOMContentLoaded', function() {
    var touchStartX = 0;
    var touchEndX = 0;
    var lbBox = document.querySelector('.lightbox-image-box');

    if (lbBox) {
      lbBox.addEventListener('touchstart', function(e) {
        if (e.changedTouches && e.changedTouches[0]) {
          touchStartX = e.changedTouches[0].screenX;
        }
      }, {passive: true});

      lbBox.addEventListener('touchend', function(e) {
        if (e.changedTouches && e.changedTouches[0]) {
          touchEndX = e.changedTouches[0].screenX;
          if (typeof isLightboxOpen !== 'undefined' && isLightboxOpen) {
            if (touchEndX < touchStartX - 40) {
              nextLightboxImage();
            } else if (touchEndX > touchStartX + 40) {
              prevLightboxImage();
            }
          }
        }
      }, {passive: true});
    }
  });
</script>

@endsection
