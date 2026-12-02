@extends('newgeneration.layouts.app')

@section('title', 'Checkout | New Generation')

@section('content')
<div class="ng-co-page">
  <!-- Dedicated Minimal Checkout Header -->
  <div class="ng-co-header" role="banner">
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
  </div>

  <!-- Livewire Checkout Component -->
  @livewire('checkout')

  <!-- Hidden Authoritative Cart Component Bridge (Reuses existing Shoppingcart Livewire endpoints) -->
  <div id="ngCoCartBridge" style="display: none;" aria-hidden="true">
    @livewire('shoppingcart')
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  var DRAFT_KEY = 'ng_co_draft_v1';

  function getLivewireByContainer(container) {
    if (!container || !window.Livewire || typeof window.Livewire.find !== 'function') return null;
    var root = container.matches('[wire\\:id]') ? container : container.querySelector('[wire\\:id]');
    return root ? window.Livewire.find(root.getAttribute('wire:id')) : null;
  }

  function saveCheckoutDraft() {
    var draft = {
      email: document.getElementById('emailAddress')?.value || '',
      fullName: document.getElementById('fullName')?.value || '',
      phone: document.getElementById('phoneNumber')?.value || '',
      city: document.getElementById('city')?.value || '',
      area: document.getElementById('area')?.value || '',
      address: document.getElementById('addressLine1')?.value || '',
      address2: document.getElementById('addressLine2')?.value || '',
      country: document.getElementById('country')?.value || '',
      postalCode: document.getElementById('zipCode')?.value || '',
      orderNotes: document.getElementById('orderNotes')?.value || '',
      useBilling: !!document.getElementById('useBilling')?.checked,
      couponCode: document.getElementById('couponCodeInput')?.value || '',
      paymentMethod: document.querySelector('input[name="paymentMethod"]:checked')?.value || '',
      deliveryMethod: document.querySelector('input[name="deliveryMethod"]:checked')?.value || ''
    };
    try { sessionStorage.setItem(DRAFT_KEY, JSON.stringify(draft)); } catch (e) {}
  }

  function restoreCheckoutDraft() {
    var raw = null;
    try { raw = sessionStorage.getItem(DRAFT_KEY); } catch (e) {}
    if (!raw) return;
    try { sessionStorage.removeItem(DRAFT_KEY); } catch (e) {}

    var draft = null;
    try { draft = JSON.parse(raw); } catch (e) { return; }
    if (!draft) return;

    var fieldMap = [
      ['emailAddress', 'email', draft.email],
      ['fullName', 'fullName', draft.fullName],
      ['phoneNumber', 'phone', draft.phone],
      ['city', 'city', draft.city],
      ['area', 'area', draft.area],
      ['addressLine1', 'address', draft.address],
      ['addressLine2', 'address2', draft.address2],
      ['country', 'country', draft.country],
      ['zipCode', 'postalCode', draft.postalCode],
      ['orderNotes', 'orderNotes', draft.orderNotes],
      ['couponCodeInput', 'couponCode', draft.couponCode]
    ];

    var coHost = document.querySelector('[data-checkout-page]');
    var lwCo = getLivewireByContainer(coHost);

    fieldMap.forEach(function (entry) {
      var el = document.getElementById(entry[0]);
      if (el && entry[2]) {
        el.value = entry[2];
        if (lwCo && typeof lwCo.set === 'function') {
          lwCo.set(entry[1], entry[2], false);
        }
      }
    });

    var useBillingEl = document.getElementById('useBilling');
    if (useBillingEl) {
      useBillingEl.checked = !!draft.useBilling;
      if (lwCo && typeof lwCo.set === 'function') lwCo.set('useBilling', !!draft.useBilling, false);
    }

    if (draft.paymentMethod && lwCo && typeof lwCo.set === 'function') {
      lwCo.set('paymentMethod', draft.paymentMethod, false);
    }
    if (draft.deliveryMethod && lwCo && typeof lwCo.set === 'function') {
      lwCo.set('deliveryMethod', draft.deliveryMethod, false);
    }
  }

  restoreCheckoutDraft();

  var isUpdating = false;
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-co-qty-minus], [data-co-qty-plus], [data-co-remove]');
    if (!btn || isUpdating) return;

    var bridge = document.getElementById('ngCoCartBridge');
    var lwCart = getLivewireByContainer(bridge);
    if (!lwCart || typeof lwCart.call !== 'function') return;

    var method = null;
    var courseId = null;

    if (btn.hasAttribute('data-co-qty-minus')) {
      var curQty = parseInt(btn.getAttribute('data-co-cur-qty') || '1', 10);
      if (curQty <= 1) return;
      method = 'decrementQuantity';
      courseId = parseInt(btn.getAttribute('data-co-qty-minus'), 10);
    } else if (btn.hasAttribute('data-co-qty-plus')) {
      method = 'incrementQuantity';
      courseId = parseInt(btn.getAttribute('data-co-qty-plus'), 10);
    } else if (btn.hasAttribute('data-co-remove')) {
      method = 'removeFromCart';
      courseId = parseInt(btn.getAttribute('data-co-remove'), 10);
    }

    if (!method || !courseId) return;

    e.preventDefault();
    isUpdating = true;

    document.querySelectorAll('.ng-co-qty-btn, .ng-co-remove-btn').forEach(function (el) {
      el.disabled = true;
      el.classList.add('is-busy');
    });

    saveCheckoutDraft();

    Promise.resolve(lwCart.call(method, courseId))
      .then(function () {
        window.location.reload();
      })
      .catch(function (err) {
        console.error('Checkout cart update error:', err);
        isUpdating = false;
        document.querySelectorAll('.ng-co-qty-btn, .ng-co-remove-btn').forEach(function (el) {
          el.disabled = false;
          el.classList.remove('is-busy');
        });
      });
  });
});
</script>
@endpush
@endsection
