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

<!-- FLOATING WHATSAPP BUTTON -->
<a href="{{ $waUrl }}" 
   target="_blank" 
   rel="noopener noreferrer" 
   class="wa-float-btn" 
   aria-label="Chat with us on WhatsApp"
   title="Chat with us on WhatsApp">
  <i class="fab fa-whatsapp"></i>
</a>

<style>
  .wa-float-btn {
    position: fixed;
    bottom: 22px;
    right: 22px;
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
    color: #ffffff !important;
    border-radius: 50%;
    text-align: center;
    font-size: 32px;
    box-shadow: 0 4px 18px rgba(37, 211, 102, 0.45);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
    cursor: pointer;
  }

  .wa-float-btn:hover {
    transform: scale(1.12);
    color: #ffffff !important;
    box-shadow: 0 6px 24px rgba(37, 211, 102, 0.65);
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
    border: 2px solid #25D366;
    opacity: 0;
    animation: waPulseRing 3s infinite cubic-bezier(0.215, 0.61, 0.355, 1);
    pointer-events: none;
  }

  @keyframes waPulseRing {
    0% {
      transform: scale(0.95);
      opacity: 0.8;
    }
    50% {
      transform: scale(1.35);
      opacity: 0;
    }
    100% {
      transform: scale(1.35);
      opacity: 0;
    }
  }

  @media (max-width: 576px) {
    .wa-float-btn {
      bottom: 18px;
      right: 16px;
      width: 52px;
      height: 52px;
      font-size: 28px;
    }
  }
</style>
