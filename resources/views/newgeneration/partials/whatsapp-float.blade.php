@php
  $rawWaNumber = store_setting('whatsapp_number') 
              ?: store_setting('primary_phone') 
              ?: store_setting('store_phone') 
              ?: store_setting('footer_phone', '0314-0270274');

  $digitsOnly = preg_replace('/[^0-9]/', '', $rawWaNumber);

  if (strlen($digitsOnly) === 11 && strpos($digitsOnly, '0') === 0) {
      $waFormattedNumber = '92' . substr($digitsOnly, 1);
  } elseif (strpos($digitsOnly, '92') === 0) {
      $waFormattedNumber = $digitsOnly;
  } else {
      $waFormattedNumber = !empty($digitsOnly) ? $digitsOnly : '923140270274';
  }

  $waMessage = urlencode("Hello, I would like to know more about your products.");
  $waUrl = "https://wa.me/{$waFormattedNumber}?text={$waMessage}";
@endphp

<!-- FLOATING WHATSAPP / SUPPORT BUTTON -->
<a href="{{ $waUrl }}" 
   target="_blank" 
   rel="noopener noreferrer" 
   class="wa-float-btn" 
   aria-label="Chat with us on WhatsApp"
   title="Chat with us on WhatsApp">
  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
  </svg>
</a>

<style>
  .wa-float-btn {
    position: fixed;
    bottom: 20px;
    left: 18px;
    right: auto;
    width: 55px;
    height: 55px;
    background: linear-gradient(135deg, #009C85 0%, #176B4D 100%);
    color: #ffffff !important;
    border-radius: 50%;
    text-align: center;
    box-shadow: 0 6px 20px rgba(0, 156, 133, 0.35);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
    cursor: pointer;
  }

  .wa-float-btn:hover {
    transform: scale(1.08);
    color: #ffffff !important;
    box-shadow: 0 8px 24px rgba(0, 156, 133, 0.5);
  }

  /* Gentle Pulse Ring Animation */
  .wa-float-btn::before {
    content: '';
    position: absolute;
    top: -4px;
    left: -4px;
    right: -4px;
    bottom: -4px;
    border-radius: 50%;
    border: 2px solid rgba(0, 156, 133, 0.55);
    opacity: 0;
    animation: waPulseRing 3s infinite cubic-bezier(0.215, 0.61, 0.355, 1);
    pointer-events: none;
  }

  @keyframes waPulseRing {
    0% {
      transform: scale(0.95);
      opacity: 0.7;
    }
    50% {
      transform: scale(1.3);
      opacity: 0;
    }
    100% {
      transform: scale(1.3);
      opacity: 0;
    }
  }

  @media (max-width: 576px) {
    .wa-float-btn {
      bottom: 16px;
      left: 14px;
      right: auto;
      width: 48px;
      height: 48px;
    }
  }
</style>
