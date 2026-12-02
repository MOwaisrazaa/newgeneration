/* ==========================================
   New Generation - Premium JavaScript Logic
   ========================================== */

document.addEventListener('DOMContentLoaded', () => {
  // --- Preloader Controller ---
  const preloader = document.getElementById('preloader');
  const percentEl = document.getElementById('preloaderPercent');
  const statusEl = document.querySelector('.preloader-loading-text');
  
  if (preloader && percentEl) {
    let progress = 0;
    const duration = 2000; // 2 seconds
    const intervalTime = 25; // Update every 25ms
    const step = 100 / (duration / intervalTime);
    
    // Cursor spotlight coordinate tracking
    preloader.addEventListener('mousemove', (e) => {
      preloader.style.setProperty('--mx', `${e.clientX}px`);
      preloader.style.setProperty('--my', `${e.clientY}px`);
    });

    const statuses = [
      { limit: 30, text: 'Connecting to Server...' },
      { limit: 65, text: 'Loading Premium Catalog...' },
      { limit: 90, text: 'Polishing Interface...' },
      { limit: 100, text: 'Welcome to New Generation' }
    ];

    const timer = setInterval(() => {
      progress += step;
      if (progress >= 100) {
        progress = 100;
        clearInterval(timer);
      }
      
      const currentPercent = Math.floor(progress);
      percentEl.textContent = `${currentPercent}%`;
      
      // Update status text dynamically based on percentage
      const currentStatus = statuses.find(s => currentPercent <= s.limit);
      if (currentStatus && statusEl) {
        statusEl.textContent = currentStatus.text;
      }
    }, intervalTime);

    setTimeout(() => {
      preloader.classList.add('fade-out');
      document.body.classList.remove('preloader-active');
    }, duration);
  }
  // --- DOM Elements ---
  const header = document.querySelector('header');
  const categoryBtn = document.getElementById('categoryBtn');
  const categoryMenu = document.getElementById('categoryMenu');
  const mobileToggle = document.getElementById('mobileToggle');
  const mobileDrawer = document.getElementById('mobileDrawer');
  const drawerClose = document.getElementById('drawerClose');
  const drawerOverlay = document.getElementById('drawerOverlay');
  const cartBadge = document.getElementById('cartBadge');
  const newsletterForm = document.getElementById('newsletterForm');
  const newsletterInput = document.getElementById('newsletterInput');

  // Slider Elements
  const slides = document.querySelectorAll('.slide');
  const dots = document.querySelectorAll('.dot');
  let currentSlide = 0;
  let slideInterval;
  const slideDuration = 6000; // 6 seconds

  // State Variables
  let cartCount = 0;

  // ==========================================
  // 1. Sticky Header & Desktop Search Toggle
  // ==========================================
  window.addEventListener('scroll', () => {
    if (!header) return;
    if (window.scrollY > 44) {
      header.classList.add('header-fixed');
    } else {
      header.classList.remove('header-fixed');
    }
    header.classList.remove('nav-hidden');
  });

  const desktopSearchToggleBtn = document.getElementById('desktopSearchToggleBtn');
  const desktopExpandableSearch = document.getElementById('desktopExpandableSearch');
  const desktopSearchCloseBtn = document.getElementById('desktopSearchCloseBtn');
  const desktopSearchInput = document.getElementById('searchInput');

  if (desktopSearchToggleBtn && desktopExpandableSearch) {
    desktopSearchToggleBtn.addEventListener('click', () => {
      const isOpen = desktopExpandableSearch.classList.toggle('active');
      desktopSearchToggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      if (isOpen && desktopSearchInput) {
        setTimeout(() => desktopSearchInput.focus(), 80);
      }
    });
  }
  if (desktopSearchCloseBtn && desktopExpandableSearch) {
    desktopSearchCloseBtn.addEventListener('click', () => {
      desktopExpandableSearch.classList.remove('active');
      if (desktopSearchToggleBtn) desktopSearchToggleBtn.setAttribute('aria-expanded', 'false');
    });
  }

  // Featured Collection Tabs
  const tabPills = document.querySelectorAll('.ng-tab-pill');
  const tabPanels = document.querySelectorAll('.ng-tab-panel');
  if (tabPills.length > 0 && tabPanels.length > 0) {
    tabPills.forEach(btn => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-tab');
        tabPills.forEach(p => {
          p.classList.remove('active');
          p.setAttribute('aria-selected', 'false');
        });
        tabPanels.forEach(panel => {
          panel.classList.toggle('active', panel.id === target);
        });
        btn.classList.add('active');
        btn.setAttribute('aria-selected', 'true');
      });
    });
  }

  // ==========================================
  // 2 & 3. Shared Off-Canvas Sidebar (Desktop + Mobile)
  // ==========================================
  let lastDrawerTrigger = null;

  const openDrawer = (triggerEl = null, defaultTab = null) => {
    if (!mobileDrawer || !drawerOverlay) return;
    lastDrawerTrigger = triggerEl || document.activeElement;
    if (defaultTab && typeof window.switchSidebarTab === 'function') {
      window.switchSidebarTab(defaultTab);
    }
    mobileDrawer.classList.add('open');
    drawerOverlay.classList.add('active');
    document.documentElement.style.overflow = 'hidden';
    document.body.style.overflow = 'hidden';
    if (categoryBtn) categoryBtn.setAttribute('aria-expanded', 'true');
    if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'true');
    if (categoryMenu) categoryMenu.classList.remove('active');
    if (drawerClose) setTimeout(() => drawerClose.focus(), 60);
  };

  const closeDrawer = () => {
    if (!mobileDrawer || !drawerOverlay) return;
    mobileDrawer.classList.remove('open');
    drawerOverlay.classList.remove('active');
    document.documentElement.style.overflow = '';
    document.body.style.overflow = '';
    if (categoryBtn) categoryBtn.setAttribute('aria-expanded', 'false');
    if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
    if (lastDrawerTrigger && typeof lastDrawerTrigger.focus === 'function') {
      lastDrawerTrigger.focus();
      lastDrawerTrigger = null;
    }
  };

  if (categoryBtn) {
    categoryBtn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      if (mobileDrawer && mobileDrawer.classList.contains('open')) {
        closeDrawer();
      } else {
        openDrawer(categoryBtn, 'categories');
      }
    });
  }

  if (mobileToggle) {
    mobileToggle.addEventListener('click', (e) => {
      e.preventDefault();
      openDrawer(mobileToggle);
    });
  }
  if (drawerClose) drawerClose.addEventListener('click', closeDrawer);
  if (drawerOverlay) drawerOverlay.addEventListener('click', closeDrawer);

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mobileDrawer && mobileDrawer.classList.contains('open')) {
      closeDrawer();
    }
  });

  if (mobileDrawer) {
    mobileDrawer.querySelectorAll('a[href]').forEach((link) => {
      link.addEventListener('click', () => {
        closeDrawer();
      });
    });
  }

  // ==========================================
  // 4. Hero Slider / Carousel Logic
  // ==========================================
  const showSlide = (index) => {
    // Remove active class from all slides and dots
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));

    // Set current active slide and dot
    slides[index].classList.add('active');
    dots[index].classList.add('active');
    currentSlide = index;
  };

  const nextSlide = () => {
    let next = (currentSlide + 1) % slides.length;
    showSlide(next);
  };

  const prevSlide = () => {
    let prev = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(prev);
  };

  const startSlideShow = () => {
    stopSlideShow();
    slideInterval = setInterval(nextSlide, slideDuration);
  };

  const stopSlideShow = () => {
    if (slideInterval) clearInterval(slideInterval);
  };

  // Dot Navigation Click Handler
  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      showSlide(index);
      startSlideShow(); // Reset autoplay timer
    });
  });

  // Arrows Click Handlers
  const prevBtn = document.getElementById('prevSlide');
  const nextBtn = document.getElementById('nextSlide');

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      prevSlide();
      startSlideShow(); // Reset autoplay timer
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      nextSlide();
      startSlideShow(); // Reset autoplay timer
    });
  }

  // Start initial slideshow
  if (slides.length > 0) {
    startSlideShow();
  }

  // ==========================================
  // 5. Toast Notification System
  // ==========================================
  const toastContainer = document.createElement('div');
  toastContainer.className = 'toast-container';
  document.body.appendChild(toastContainer);

  const showToast = (message, iconClass = 'fa-check-circle') => {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `
      <i class="fas ${iconClass}"></i>
      <span>${message}</span>
    `;

    toastContainer.appendChild(toast);

    // Fade out and remove toast after 3 seconds
    setTimeout(() => {
      toast.classList.add('fade-out');
      toast.addEventListener('animationend', () => {
        toast.remove();
      });
    }, 2700);
  };

  window.showToast = showToast;

  // Particle burst function for Add to Cart
  const createParticleBurst = (e) => {
    const x = e.clientX;
    const y = e.clientY;
    const colors = ['#153D30', '#176B4D', '#397B59', '#80C99B', '#009C85'];

    for (let i = 0; i < 15; i++) {
      const particle = document.createElement('span');
      particle.className = 'cart-particle';
      document.body.appendChild(particle);

      // Random size
      const size = Math.random() * 8 + 4; // 4px to 12px
      particle.style.width = `${size}px`;
      particle.style.height = `${size}px`;
      
      // Random colors
      particle.style.background = colors[Math.floor(Math.random() * colors.length)];
      
      // Set start position
      particle.style.left = `${x}px`;
      particle.style.top = `${y}px`;

      // Random target position (circle around click point)
      const angle = Math.random() * Math.PI * 2;
      const distance = Math.random() * 80 + 30;
      const tx = Math.cos(angle) * distance;
      const ty = Math.sin(angle) * distance;

      particle.style.setProperty('--tx', `${tx}px`);
      particle.style.setProperty('--ty', `${ty}px`);

      // Start animation
      particle.style.animation = 'particleExplode 0.6s cubic-bezier(0.1, 0.8, 0.3, 1) forwards';

      // Remove particle after animation ends
      particle.addEventListener('animationend', () => {
        particle.remove();
      });
    }
  };

  
  // ==========================================
  // Premium Cart Success Popup Toast Handler
  // ==========================================
  let cartPopupTimer = null;

  window.closeCartSuccessPopup = function () {
    const popup = document.getElementById('ng-cart-popup');
    if (popup) {
      if (cartPopupTimer) clearTimeout(cartPopupTimer);
      popup.classList.remove('active');
    }
  };

  window.showCartSuccessPopup = function (product) {
    let popup = document.getElementById('ng-cart-popup');

    if (!popup) {
      popup = document.createElement('div');
      popup.id = 'ng-cart-popup';
      popup.className = 'ng-cart-popup-toast';
      popup.setAttribute('role', 'status');
      popup.setAttribute('aria-live', 'polite');
      document.body.appendChild(popup);
    }

    const viewCartUrl = product.view_cart_url || '/shopping-cart';
    const imageSrc = product.image || '/bawanytraders/images/logo.png';
    const nameText = product.name || 'Product';
    const priceText = product.price || '';
    const qtyText = product.quantity ? `Qty: ${product.quantity}` : '';

    popup.innerHTML = `
      <div class="bcp-header">
        <div class="bcp-title"><i class="fas fa-check-circle"></i> Added to Cart</div>
        <button type="button" class="bcp-close-btn" aria-label="Close notification" onclick="closeCartSuccessPopup()">&times;</button>
      </div>
      <div class="bcp-body">
        <div class="bcp-img-wrapper">
          <img src="${imageSrc}" alt="${nameText}">
        </div>
        <div class="bcp-info">
          <div class="bcp-name">${nameText}</div>
          ${priceText ? `<div class="bcp-price">${priceText}</div>` : ''}
          ${qtyText ? `<div class="bcp-qty">${qtyText}</div>` : ''}
        </div>
      </div>
      <div class="bcp-footer">
        <a href="${viewCartUrl}" class="bcp-view-cart-btn">VIEW CART <i class="fas fa-arrow-right"></i></a>
      </div>
    `;

    if (cartPopupTimer) {
      clearTimeout(cartPopupTimer);
    }

    popup.classList.remove('active');
    void popup.offsetWidth;
    popup.classList.add('active');

    const startDismissTimer = () => {
      cartPopupTimer = setTimeout(() => {
        closeCartSuccessPopup();
      }, 4800);
    };

    popup.onmouseenter = () => {
      if (cartPopupTimer) clearTimeout(cartPopupTimer);
    };
    popup.onmouseleave = () => {
      startDismissTimer();
    };

    startDismissTimer();
  };

  // Intercept all Add to Cart form submissions asynchronously to avoid full-page reloads and loader
  document.addEventListener('submit', function (e) {
    const form = e.target;
    if (!form || !form.action) return;

    if (form.action.includes('/cart/add/') || form.classList.contains('add-to-cart-form')) {
      e.preventDefault();
      e.stopPropagation();

      const formData = new FormData(form);
      const actionUrl = form.action;
      const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');

      if (submitBtn) {
        submitBtn.disabled = true;
      }

      fetch(actionUrl, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        },
        body: formData
      })
      .then(response => {
        if (!response.ok) {
          throw new Error('Network response was not ok');
        }
        return response.json();
      })
      .then(data => {
        if (data.success) {
          // Update cart count badges across the page (specifically targeting cart badges)
          const badges = document.querySelectorAll('#cartBadge, #cartCount, .cart-count-badge');
          badges.forEach(badge => {
            if (badge.closest('#cartAction, .nav-action-item, header, nav')) {
              const nextCount = parseInt(data.cartCount, 10) || 0;
              badge.textContent = nextCount;
              badge.classList.toggle('ng-badge-hidden', nextCount <= 0);
              badge.style.display = nextCount > 0 ? 'inline-flex' : 'none';
            }
          });

          // Determine product title dynamically
          let productName = '';
          if (data.product && data.product.name) {
            productName = data.product.name;
          } else if (data.product_name) {
            productName = data.product_name;
          } else {
            const card = form.closest('.product-card, .recently-viewed-card, .wishlist-card, .product-detail-section, .product-info');
            if (card) {
              const nameEl = card.querySelector('.product-name, .product-title, h1, h2, h5');
              if (nameEl) productName = nameEl.textContent.trim();
            }
          }

          const toastMessage = productName ? `Added "${productName}" to cart` : 'Added item to cart';
          showToast(toastMessage, 'fa-check-circle');

          if (typeof window.ngOpenCartDrawer === 'function') {
            window.ngOpenCartDrawer({ refresh: true });
          }

          // Temporary visual success state on ONLY the clicked button (~1000ms)
          if (submitBtn) {
            const originalHTML = submitBtn.innerHTML;
            const originalStyleWidth = submitBtn.style.width;

            // Lock current rendered width to prevent layout shifts
            const currentWidth = submitBtn.offsetWidth;
            if (currentWidth && !submitBtn.style.width) {
              submitBtn.style.width = currentWidth + 'px';
            }

            submitBtn.classList.add('btn-add-success');
            submitBtn.innerHTML = '<i class="fas fa-check" style="margin-right: 6px;"></i><span class="add-to-cart-text">Added</span>';
            submitBtn.disabled = true;

            setTimeout(() => {
              submitBtn.innerHTML = originalHTML;
              submitBtn.classList.remove('btn-add-success');
              submitBtn.style.width = originalStyleWidth;
              submitBtn.disabled = false;
            }, 1000);
          }
        } else {
          if (submitBtn) submitBtn.disabled = false;
          if (typeof showToast === 'function') {
            showToast(data.message || 'Could not add to cart.', 'fa-exclamation-triangle');
          }
        }
      })
      .catch(error => {
        if (submitBtn) submitBtn.disabled = false;
        console.error('Add to Cart error:', error);
        if (typeof showToast === 'function') {
          showToast('Failed to add item to cart. Please try again.', 'fa-exclamation-triangle');
        }
      });
    }
  }, true);


  // ==========================================
  // 6. "Add to Cart" Interaction
  // ==========================================
  const cartButtons = document.querySelectorAll('.add-to-cart-btn, .slide-cta, .btn-rv-add-to-cart');
  
  cartButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      const parentForm = btn.closest('form');
      if (parentForm && parentForm.action && !parentForm.action.endsWith('#') && parentForm.action !== window.location.href + '#') {
        return; // Allow real form submission
      }
      if (btn.hasAttribute('wire:click') || btn.closest('[wire\\:click]')) {
        return; // Allow Livewire action
      }
      e.preventDefault();
      
      // Trigger particles burst
      createParticleBurst(e);
      
      // Determine product title
      let productTitle = "Premium Item";
      const card = btn.closest('.product-card, .recently-viewed-card, .wishlist-card');
      
      if (card) {
        const titleEl = card.querySelector('.product-title, h5');
        if (titleEl) productTitle = titleEl.textContent.trim();
      } else if (btn.classList.contains('slide-cta')) {
        // Hero button product title
        productTitle = "Trending Smartwatch";
      }

      // Update cart count
      cartCount++;
      if (cartBadge) {
        cartBadge.textContent = cartCount;
        cartBadge.style.display = 'flex';
        
        // Visual micro-animation feedback (bounce & pulse)
        cartBadge.classList.add('cart-badge-bump');
        cartBadge.parentElement.classList.add('animate-bounce');
        setTimeout(() => {
          cartBadge.classList.remove('cart-badge-bump');
          cartBadge.parentElement.classList.remove('animate-bounce');
        }, 500);
      }

      // Show professional toast notification
      showToast(`Added "${productTitle}" to cart`, 'fa-check-circle');
    });
  });


  // ==========================================
  // 8. Newsletter Form Submission & Validation
  // ==========================================
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = newsletterInput.value.trim();

      if (!email) {
        showToast("Please enter your email address.", "fa-exclamation-circle");
        return;
      }

      // Simple regex for email validation
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        showToast("Please enter a valid email address.", "fa-exclamation-triangle");
        return;
      }

      showToast("Thank you for subscribing to our newsletter!", "fa-paper-plane");
      newsletterInput.value = "";
    });
  }

  // ==========================================
  // 9. Extra UI Micro-animations Style Inject
  // ==========================================
  // Inject animation keyframes for cart badge bounce
  const style = document.createElement('style');
  style.textContent = `
    @keyframes bounce {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.25); }
    }
    .animate-bounce i {
      animation: bounce 0.4s ease;
    }
  `;
  // ==========================================
  // 10. Shop By Categories — Discrete 1-by-1 Right-to-Left Step Autoplay (1.5s pause, 400ms slide)
  // ==========================================
  const catSlider = document.getElementById('categorySlider');
  const catPrevBtn = document.getElementById('catPrevBtn');
  const catNextBtn = document.getElementById('catNextBtn');
  const catTrack = document.querySelector('.category-track');
  const catGroup = document.getElementById('categoryGroup') || document.querySelector('.category-group');

  if (catSlider && catTrack && catGroup) {
    const AUTOPLAY_DELAY = 1500;
    const ANIM_DURATION = 400;
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let isPaused = false;
    let isAnimating = false;
    let stepTimer = null;
    let resumeTimer = null;

    const getStepWidth = () => {
      const cards = catGroup.querySelectorAll('.category-card');
      if (cards.length >= 2) {
        return Math.round(cards[1].getBoundingClientRect().left - cards[0].getBoundingClientRect().left);
      }
      return cards[0] ? Math.round(cards[0].getBoundingClientRect().width) : 216;
    };

    const canAdvance = () => catGroup.querySelectorAll('.category-card').length > 1;

    const advanceOneNext = () => {
      if (isAnimating || !canAdvance()) return;
      const step = getStepWidth();
      if (step <= 0) return;

      isAnimating = true;
      catGroup.style.transition = `transform ${ANIM_DURATION}ms ease-in-out`;
      catGroup.style.transform = `translateX(-${step}px)`;

      setTimeout(() => {
        const firstCard = catGroup.querySelector('.category-card');
        catGroup.style.transition = 'none';
        if (firstCard) {
          catGroup.appendChild(firstCard);
        }
        catGroup.style.transform = 'translateX(0)';
        void catGroup.offsetWidth;
        isAnimating = false;
      }, ANIM_DURATION + 20);
    };

    const advanceOnePrev = () => {
      if (isAnimating || !canAdvance()) return;
      const step = getStepWidth();
      if (step <= 0) return;

      const cards = catGroup.querySelectorAll('.category-card');
      const lastCard = cards[cards.length - 1];
      if (!lastCard) return;

      isAnimating = true;
      catGroup.style.transition = 'none';
      catGroup.insertBefore(lastCard, cards[0]);
      catGroup.style.transform = `translateX(-${step}px)`;
      void catGroup.offsetWidth;

      catGroup.style.transition = `transform ${ANIM_DURATION}ms ease-in-out`;
      catGroup.style.transform = 'translateX(0)';

      setTimeout(() => {
        catGroup.style.transition = 'none';
        isAnimating = false;
      }, ANIM_DURATION + 20);
    };

    const scheduleNextStep = () => {
      if (stepTimer) clearTimeout(stepTimer);
      if (prefersReducedMotion || isPaused || !canAdvance()) return;
      stepTimer = setTimeout(() => {
        if (!isPaused) {
          advanceOneNext();
        }
        scheduleNextStep();
      }, AUTOPLAY_DELAY + ANIM_DURATION);
    };

    const pauseTemporarily = () => {
      isPaused = true;
      if (stepTimer) clearTimeout(stepTimer);
      if (resumeTimer) clearTimeout(resumeTimer);
      resumeTimer = setTimeout(() => {
        isPaused = false;
        scheduleNextStep();
      }, 3000);
    };

    catSlider.addEventListener('mouseenter', () => {
      isPaused = true;
      if (stepTimer) clearTimeout(stepTimer);
    });
    catSlider.addEventListener('mouseleave', () => {
      isPaused = false;
      scheduleNextStep();
    });
    catSlider.addEventListener('focusin', () => {
      isPaused = true;
      if (stepTimer) clearTimeout(stepTimer);
    });
    catSlider.addEventListener('focusout', (e) => {
      if (!catSlider.contains(e.relatedTarget)) {
        isPaused = false;
        scheduleNextStep();
      }
    });
    catSlider.addEventListener('touchstart', () => {
      isPaused = true;
      if (stepTimer) clearTimeout(stepTimer);
    }, { passive: true });
    catSlider.addEventListener('touchend', () => {
      pauseTemporarily();
    }, { passive: true });

    if (catPrevBtn) {
      catPrevBtn.addEventListener('click', () => {
        pauseTemporarily();
        advanceOnePrev();
      });
    }
    if (catNextBtn) {
      catNextBtn.addEventListener('click', () => {
        pauseTemporarily();
        advanceOneNext();
      });
    }

    scheduleNextStep();
  }

  // ==========================================
  // 11. Deals Page Countdown & Notify Logic
  // ==========================================
  const daysEl = document.getElementById('days');
  const hoursEl = document.getElementById('hours');
  const minutesEl = document.getElementById('minutes');
  const secondsEl = document.getElementById('seconds');
  const dealsNotifyForm = document.getElementById('dealsNotifyForm');

  if (daysEl && hoursEl && minutesEl && secondsEl) {
    // Set target date to 2 days, 12 hours, 45 minutes, 30 seconds from now
    const targetDate = new Date();
    targetDate.setDate(targetDate.getDate() + 2);
    targetDate.setHours(targetDate.getHours() + 12);
    targetDate.setMinutes(targetDate.getMinutes() + 45);
    targetDate.setSeconds(targetDate.getSeconds() + 30);

    const updateCountdown = () => {
      const now = new Date().getTime();
      const difference = targetDate - now;

      if (difference <= 0) {
        daysEl.textContent = '00';
        hoursEl.textContent = '00';
        minutesEl.textContent = '00';
        secondsEl.textContent = '00';
        return;
      }

      const days = Math.floor(difference / (1000 * 60 * 60 * 24));
      const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((difference % (1000 * 60)) / 1000);

      daysEl.textContent = String(days).padStart(2, '0');
      hoursEl.textContent = String(hours).padStart(2, '0');
      minutesEl.textContent = String(minutes).padStart(2, '0');
      secondsEl.textContent = String(seconds).padStart(2, '0');
    };

    updateCountdown();
    setInterval(updateCountdown, 1000);
  }

  if (dealsNotifyForm) {
    dealsNotifyForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const emailInput = dealsNotifyForm.querySelector('.notify-input');
      const email = emailInput.value.trim();
      if (email) {
        showToast(`Thank you! We will notify you at ${email}.`, 'fa-bell');
        emailInput.value = '';
      }
    });
  }

  // ==========================================
  // 12. Cart Page Interaction & Calculations
  // ==========================================
  const cartItemsList = document.getElementById('cartItemsList');
  if (cartItemsList) {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const selectAllCount = document.getElementById('selectAllCount');
    const cartHeaderCount = document.getElementById('cartHeaderCount');
    const summaryItemsCount = document.getElementById('summaryItemsCount');
    const summarySubtotal = document.getElementById('summarySubtotal');
    const summaryDiscount = document.getElementById('summaryDiscount');
    const summaryTotal = document.getElementById('summaryTotal');
    const summarySaveAmount = document.getElementById('summarySaveAmount');
    const removeSelectedBtn = document.getElementById('removeSelectedBtn');
    const clearCartBtn = document.getElementById('clearCartBtn');

    // Format price helper
    const formatPrice = (num) => {
      return "Rs. " + num.toLocaleString();
    };

    // Calculate Summary Values
    const updateCartTotals = () => {
      let totalOriginal = 0;
      let totalDiscounted = 0;
      let checkedItemsCount = 0;
      let totalItemsCount = 0;

      const activeItems = cartItemsList.querySelectorAll('.cart-item');
      totalItemsCount = activeItems.length;

      activeItems.forEach(item => {
        const checkbox = item.querySelector('.cart-item-checkbox');
        const qtyInput = item.querySelector('.cart-qty-val');
        const qtyVal = parseInt(qtyInput ? qtyInput.value : 1) || 1;
        const priceAttr = item.getAttribute('data-price');
        const price = (priceAttr !== null && priceAttr !== '') ? (parseInt(priceAttr) || 0) : null;
        const originalPrice = parseInt(item.getAttribute('data-original-price')) || (price || 0);

        // Calculate Subtotal for this item if price is available
        if (price !== null && price > 0) {
          const itemSubtotal = price * qtyVal;
          const subtotalEl = item.querySelector('.cart-item-subtotal');
          if (subtotalEl) {
            subtotalEl.textContent = formatPrice(itemSubtotal);
          }
        }

        if (checkbox && checkbox.checked) {
          totalOriginal += originalPrice * qtyVal;
          totalDiscounted += price * qtyVal;
          checkedItemsCount++;
        }
      });

      // Update counters
      if (cartHeaderCount) cartHeaderCount.textContent = totalItemsCount;
      if (selectAllCount) selectAllCount.textContent = totalItemsCount;
      if (summaryItemsCount) summaryItemsCount.textContent = checkedItemsCount;

      // Update summary box
      const discountAmount = totalOriginal - totalDiscounted;
      if (summarySubtotal) summarySubtotal.textContent = formatPrice(totalOriginal);
      if (summaryDiscount) summaryDiscount.textContent = discountAmount > 0 ? "- " + formatPrice(discountAmount) : "Rs. 0";
      if (summaryTotal) summaryTotal.textContent = formatPrice(totalDiscounted);
      if (summarySaveAmount) summarySaveAmount.textContent = formatPrice(discountAmount);

      // Check / uncheck select all checkbox
      if (selectAllCheckbox) {
        const checkedCheckboxes = cartItemsList.querySelectorAll('.cart-item-checkbox:checked');
        selectAllCheckbox.checked = (checkedCheckboxes.length === totalItemsCount) && (totalItemsCount > 0);
      }

      // Update header nav badge
      const headerCartBadge = document.getElementById('cartBadge');
      if (headerCartBadge) {
        headerCartBadge.textContent = totalItemsCount;
        headerCartBadge.style.display = totalItemsCount > 0 ? 'flex' : 'none';
      }
    };

    // Listen to changes inside items
    cartItemsList.addEventListener('change', (e) => {
      if (e.target.classList.contains('cart-item-checkbox')) {
        updateCartTotals();
      }
    });

    // Handle Quantity selectors
    cartItemsList.addEventListener('click', (e) => {
      const btn = e.target.closest('.cart-qty-btn');
      if (btn) {
        const item = btn.closest('.cart-item');
        const qtyInput = item.querySelector('.cart-qty-val');
        let qty = parseInt(qtyInput.value) || 1;

        if (btn.classList.contains('plus')) {
          qty++;
        } else if (btn.classList.contains('minus') && qty > 1) {
          qty--;
        }

        qtyInput.value = qty;
        updateCartTotals();
      }

      // Handle Delete button click
      const deleteBtn = e.target.closest('.cart-item-delete');
      if (deleteBtn) {
        const item = deleteBtn.closest('.cart-item');
        if (item) {
          const title = item.querySelector('.cart-item-title').textContent.trim();
          item.remove();
          showToast(`Removed "${title}" from cart.`, 'fa-trash-alt');
          updateCartTotals();
        }
      }
    });

    // Handle Select All click
    if (selectAllCheckbox) {
      selectAllCheckbox.addEventListener('change', () => {
        const checkboxes = cartItemsList.querySelectorAll('.cart-item-checkbox');
        checkboxes.forEach(cb => {
          cb.checked = selectAllCheckbox.checked;
        });
        updateCartTotals();
      });
    }

    // Handle Remove Selected click
    if (removeSelectedBtn) {
      removeSelectedBtn.addEventListener('click', () => {
        const checkedItems = cartItemsList.querySelectorAll('.cart-item:has(.cart-item-checkbox:checked)');
        if (checkedItems.length === 0) {
          showToast("No items selected to remove.", "fa-info-circle");
          return;
        }
        checkedItems.forEach(item => item.remove());
        showToast("Removed selected items from cart.", "fa-trash-alt");
        updateCartTotals();
      });
    }

    // Handle Clear Cart click
    if (clearCartBtn) {
      clearCartBtn.addEventListener('click', () => {
        const allItems = cartItemsList.querySelectorAll('.cart-item');
        if (allItems.length === 0) {
          showToast("Your cart is already empty.", "fa-info-circle");
          return;
        }
        allItems.forEach(item => item.remove());
        showToast("Cleared all items from cart.", "fa-trash");
        updateCartTotals();
      });
    }

    // Initial load totals
    updateCartTotals();
  }

  // ==========================================
  // 13. Track Order Page Form Submission & Copy Logic
  // ==========================================
  const orderTrackForm = document.getElementById('orderTrackForm');
  const trackingResultContainer = document.getElementById('trackingResultContainer');

  if (orderTrackForm && trackingResultContainer) {
    orderTrackForm.addEventListener('submit', (e) => {
      if (orderTrackForm.action && !orderTrackForm.action.endsWith('#') && orderTrackForm.action !== window.location.href + '#') {
        return; // Allow real form submission
      }
      e.preventDefault();
      
      // Smooth scroll to container
      trackingResultContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
      
      showToast("Order status loaded successfully!", "fa-check-circle");
    });
  }

  const copyBtn = document.querySelector('.copy-order-btn');
  if (copyBtn) {
    copyBtn.addEventListener('click', () => {
      const textToCopy = "BT-73489216";
      navigator.clipboard.writeText(textToCopy).then(() => {
        const icon = copyBtn.querySelector('i');
        icon.className = "fas fa-check";
        copyBtn.style.color = "#137333";
        showToast("Order ID copied to clipboard!", "fa-copy");
        
        setTimeout(() => {
          icon.className = "far fa-copy";
          copyBtn.style.color = "";
        }, 2000);
      }).catch(err => {
        console.error('Failed to copy text: ', err);
      });
    });
  }

  // ==========================================
  // 14. Dynamic Wishlist Card Action Logic
  // ==========================================
  const wishlistBadge = document.getElementById('wishlistBadge');
  let wishlistCount = parseInt(wishlistBadge ? wishlistBadge.textContent : '4') || 4;

  const initialWishlistedItems = [
    "airpods",
    "galaxywatch",
    "galaxy watch",
    "anker",
    "sony wf"
  ];

  const injectWishlistButtons = () => {
    const cards = document.querySelectorAll('.product-card');
    cards.forEach(card => {
      if (card.querySelector('.wishlist-btn-corner')) return;

      const titleEl = card.querySelector('.product-title');
      const titleText = titleEl ? titleEl.textContent.toLowerCase() : "";
      
      const isWishlisted = initialWishlistedItems.some(item => titleText.includes(item)) || card.id === "prodAirpods" || card.id === "prodGalaxyWatch" || card.id === "prodSony" || card.id === "prodAnker";

      const btn = document.createElement('button');
      btn.className = `wishlist-btn-corner ${isWishlisted ? 'active' : ''}`;
      btn.setAttribute('aria-label', isWishlisted ? 'Remove from wishlist' : 'Add to wishlist');
      btn.innerHTML = `<i class="${isWishlisted ? 'fas' : 'far'} fa-heart"></i>`;

      card.insertBefore(btn, card.firstChild);

      btn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();

        const isActive = btn.classList.toggle('active');
        const icon = btn.querySelector('i');
        
        let pTitle = "Item";
        if (titleEl) {
          pTitle = titleEl.textContent.replace(/<[^>]*>/g, '').trim();
        }

        if (isActive) {
          icon.className = "fas fa-heart";
          btn.setAttribute('aria-label', 'Remove from wishlist');
          wishlistCount++;
          showToast(`Added "${pTitle}" to wishlist!`, 'fa-heart');
        } else {
          icon.className = "far fa-heart";
          btn.setAttribute('aria-label', 'Add to wishlist');
          wishlistCount = Math.max(0, wishlistCount - 1);
          showToast(`Removed "${pTitle}" from wishlist.`, 'fa-heart');
        }

        if (wishlistBadge) {
          wishlistBadge.textContent = wishlistCount;
          wishlistBadge.style.display = wishlistCount > 0 ? 'flex' : 'none';
        }
      });
    });
  };

  injectWishlistButtons();

  // --- Scroll Reveal Animation ---
  const revealOnScrollElements = document.querySelectorAll('.reveal-on-scroll');
  if ('IntersectionObserver' in window && revealOnScrollElements.length > 0) {
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('reveal-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.1,
      rootMargin: '0px 0px -40px 0px'
    });

    revealOnScrollElements.forEach(el => revealObserver.observe(el));

    // Stagger delay for elements with data-stagger
    const staggerContainers = document.querySelectorAll('[data-stagger]');
    staggerContainers.forEach(container => {
      const children = container.querySelectorAll('.reveal-on-scroll');
      children.forEach((child, index) => {
        child.style.transitionDelay = `${index * 80}ms`;
      });
    });
  } else {
    // Fallback if IntersectionObserver is not supported
    revealOnScrollElements.forEach(el => el.classList.add('reveal-visible'));
  }

  document.head.appendChild(style);

  // ==========================================
  // 15. Dynamic Product Detail Page Logic
  // ==========================================
  
  const productsDatabase = {
    "galaxywatch": {
      id: "galaxywatch",
      name: "Samsung Galaxy Watch 6 Classic 47mm",
      category: "Smart Watches",
      brand: "Samsung",
      price: 50999,
      oldPrice: 60000,
      image: "images/prod-galaxywatch.png",
      thumbnails: ["images/prod-galaxywatch.png", "images/cat-watches.png", "images/logo.png"],
      badge: "-15%",
      sku: "BT-SG6C47",
      tags: "Smartwatch, Samsung, Wearable",
      colors: ["#0B1325", "#E2E8F0"],
      brief: "Experience the timeless styling of a rotating bezel paired with Samsung's most advanced health monitoring features, long battery life, and vibrant AMOLED display.",
      description: "<p>The Samsung Galaxy Watch 6 Classic features a sleek, iconic rotating bezel that makes navigation intuitive and fast. Its premium stainless steel body housing is designed to withstand daily wear while looking professional.</p><p>With advanced sleep tracking, personalized heart rate zones, and body composition analysis, it is more than just a watch—it's a comprehensive wellness companion. Enjoy seamless connectivity with your Galaxy smartphone, custom watch faces, and days of power on a single charge.</p>",
      specs: {
        "Display": "1.5-inch Super AMOLED (480x480)",
        "Battery Life": "Up to 40 hours (WOD)",
        "Water Resistance": "5ATM + IP68 / MIL-STD-810H",
        "Operating System": "Wear OS powered by Samsung",
        "Sensors": "BioActive Sensor, Temperature, Accelerometer, Barometer, Gyro, Light",
        "Connectivity": "Bluetooth 5.3, Wi-Fi 2.4+5GHz, GPS"
      },
      rating: 4.8,
      reviews: [
        { author: "Zain Ahmed", date: "June 14, 2026", rating: 5, body: "Absolutely love the rotating bezel! Battery lasts me a full day and a half with heavy usage. Health tracking is incredibly accurate.", verified: true },
        { author: "Ayesha Khan", date: "May 28, 2026", rating: 4, body: "Watch looks beautiful and premium on the wrist. The only downside is it takes a bit of time to charge, but otherwise perfect.", verified: true }
      ]
    },
    "airpods": {
      id: "airpods",
      name: "Apple AirPods Pro 2nd Generation (USB-C)",
      category: "Audio / Earbuds",
      brand: "Apple",
      price: 39999,
      oldPrice: 49999,
      image: "images/prod-airpods.png",
      thumbnails: ["images/prod-airpods.png", "images/cat-audio.png", "images/logo.png"],
      badge: "-20%",
      sku: "BT-AP2USBC",
      tags: "AirPods, Apple, Earbuds, ANC",
      colors: ["#FFFFFF"],
      brief: "Re-engineered for richer audio, next-level Active Noise Cancellation, and Adaptive Audio. Equipped with the H2 chip and a USB-C charging MagSafe case.",
      description: "<p>Apple AirPods Pro 2nd Gen features double the noise cancellation of their predecessor, allowing you to focus on your music or podcasts in noisy environments. The H2 chip delivers advanced audio performance, custom-engineered drivers, and low-distortion sound.</p><p>Equipped with touch control, you can adjust volume with a swipe, play/pause music, or switch between noise cancellation modes. Includes four sizes of silicone tips for a perfect acoustic seal and customizable comfort.</p>",
      specs: {
        "Audio Technology": "Apple H2 Chip, Custom High-Excursion Driver, ANC",
        "Noise Control": "Active Noise Cancellation, Transparency, Adaptive Audio",
        "Battery Life": "Up to 6 hours listening (30 hours with case)",
        "Charging Case": "MagSafe with Speaker and Lanyard Loop (USB-C)",
        "Connectivity": "Bluetooth 5.3, Apple U1 Chip in case",
        "Sensors": "Dual beamforming microphones, Skin-detect, Motion-detecting accelerometer"
      },
      rating: 4.9,
      reviews: [
        { author: "Bilal Malik", date: "July 02, 2026", rating: 5, body: "The ANC is unmatched. I use them on my daily commute and it completely blocks out the traffic noise. Worth every rupee.", verified: true },
        { author: "Sana Fatima", date: "June 20, 2026", rating: 5, body: "Excellent sound stage, deep bass, and crystal clear vocals. The MagSafe case with the speaker makes it easy to locate.", verified: true }
      ]
    },
    "sony": {
      id: "sony",
      name: "Sony WF-1000XM5 Wireless Earbuds",
      category: "Audio / Earbuds",
      brand: "Sony",
      price: 36999,
      oldPrice: 44999,
      image: "images/prod-sony.png",
      thumbnails: ["images/prod-sony.png", "images/cat-audio.png", "images/logo.png"],
      badge: "-18%",
      sku: "BT-WF1000XM5",
      tags: "Sony, Earbuds, Wireless, Audio",
      colors: ["#0F0F0F", "#F5F5DC"],
      brief: "Sony's best-ever noise cancelling earbuds, featuring three microphones on each earbud, dynamic sound quality, and ultra-clear call clarity.",
      description: "<p>The WF-1000XM5 earbuds reduce external noise over a wide bandwidth, from low to high frequencies. They contain two proprietary processors, the Integrated Processor V2 and High-Definition Noise Cancelling Processor QN2e, for exceptional performance.</p><p>With support for High-Resolution Audio Wireless and LDAC, you can listen to premium sound quality. The ergonomic design ensures a secure, comfortable fit for hours of continuous listening.</p>",
      specs: {
        "Driver Unit": "8.4 mm Dynamic Driver X",
        "Noise Cancelling": "Dual Processor ANC (V2 + QN2e)",
        "Audio Formats": "SBC, AAC, LDAC, LC3",
        "Bluetooth Version": "5.3 (LE Audio ready)",
        "Battery Life": "Up to 8 hours (24 hours total with case)",
        "Waterproof": "IPX4 equivalent protection"
      },
      rating: 4.7,
      reviews: [
        { author: "Usman Raza", date: "July 05, 2026", rating: 5, body: "Sound quality is superb, especially if you enable LDAC. The earbuds are smaller and much more comfortable than the XM4s.", verified: true },
        { author: "Hina Jamil", date: "June 11, 2026", rating: 4, body: "Excellent sound and noise cancellation. The foam tips take a bit of getting used to, but they create a great seal.", verified: true }
      ]
    },
    "anker": {
      id: "anker",
      name: "Anker 737 Power Bank (PowerCore 24K)",
      category: "Charging & Cables",
      brand: "Anker",
      price: 23499,
      oldPrice: 29999,
      image: "images/prod-anker.png",
      thumbnails: ["images/prod-anker.png", "images/cat-charging.png", "images/logo.png"],
      badge: "-22%",
      sku: "BT-A73724K",
      tags: "Anker, Powerbank, Charger, PowerCore",
      colors: ["#1C2833"],
      brief: "Ultra-high capacity 24,000mAh portable charger with 140W fast-charging capabilities, dynamic smart display, and active protection.",
      description: "<p>Equipped with Power Delivery 3.1 and bi-directional technology, the Anker 737 lets you charge your devices or recharge the power bank at a blazing fast 140W speed. It features a digital screen that displays input/output power, estimated recharge time, and battery health.</p><p>The massive 24,000mAh capacity provides multiple charges for smartphones, tablets, and even laptops, making it the perfect travel accessory.</p>",
      specs: {
        "Capacity": "24,000 mAh",
        "Max Output": "140W Power Delivery 3.1",
        "Ports": "2x USB-C (In/Out), 1x USB-A (Out)",
        "Digital Display": "Yes (Real-time wattage, temperature & battery health)",
        "Recharge Time": "Saves hours (Charges to 52% in 52 mins)",
        "Weight": "630g"
      },
      rating: 4.8,
      reviews: [
        { author: "Tariq Mahmood", date: "June 30, 2026", rating: 5, body: "This power bank is a beast! Charges my MacBook Pro at full speed. The smart display is incredibly helpful.", verified: true },
        { author: "Mariam Ali", date: "June 15, 2026", rating: 4, body: "A bit heavy to carry around in a pocket, but the charging speed and capacity are unmatched. Highly recommend for trips.", verified: true }
      ]
    },
    "baseuscable": {
      id: "baseuscable",
      name: "Baseus 100W USB-C to Lightning Cable (1m)",
      category: "Charging & Cables",
      brand: "Baseus",
      price: 1999,
      oldPrice: 2499,
      image: "images/cat-charging.png",
      thumbnails: ["images/cat-charging.png", "images/logo.png"],
      badge: "-17%",
      sku: "BT-B100W1M",
      tags: "Cable, Baseus, Fast Charge, Type-C",
      colors: ["#000000", "#FFFFFF", "#1B4F72"],
      brief: "Ultra-durable, premium nylon braided 100W high-speed charging and sync cable with a smart power display chip.",
      description: "<p>The Baseus 100W cable provides safe high-speed power delivery for your laptops, tablets, and flagship smartphones. Its durable nylon braid construction prevents tangles and offers tested resistance to over 10,000 bends.</p><p>Built-in smart chips dynamically monitor charging power and adjust current to protect your device battery health.</p>",
      specs: {
        "Connector Type": "USB Type-C to Lightning / Type-C",
        "Power Capacity": "100W max (20V/5A)",
        "Data Transfer Speed": "480 Mbps",
        "Material": "Aluminum Alloy + High-density Braided Nylon",
        "Cable Length": "1 meter / 3.3 feet"
      },
      rating: 4.6,
      reviews: [
        { author: "Sarmad Malik", date: "May 10, 2026", rating: 5, body: "Excellent cable, thick and sturdy. The digital display is cool to check if my phone is actually fast charging.", verified: true }
      ]
    },
    "jblspeaker": {
      id: "jblspeaker",
      name: "JBL Flip 6 Portable Bluetooth Speaker",
      category: "Audio / Earbuds",
      brand: "JBL",
      price: 20999,
      oldPrice: 24999,
      image: "images/cat-audio.png",
      thumbnails: ["images/cat-audio.png", "images/logo.png"],
      badge: "-16%",
      sku: "BT-JBLF6",
      tags: "Speaker, JBL, Bluetooth, Portable",
      colors: ["#1B2631", "#922B21", "#1E8449"],
      brief: "Powerful, loud sound with deep bass. IP67 waterproof and dustproof design, with up to 12 hours of playtime.",
      description: "<p>The JBL Flip 6 is engineered to deliver loud, crystal clear, powerful sound. Its 2-way speaker system features an optimized racetrack-shaped driver, a separate tweeter, and dual pumping bass radiators.</p><p>Easily link multiple speakers using PartyBoost, and stream wirelessly from your phone or tablet. Its rugged design ensures it is ready for pool parties, beach trips, and outdoor adventures.</p>",
      specs: {
        "Output Power": "20W RMS for woofer, 10W RMS for tweeter",
        "Frequency Response": "63 Hz - 20 kHz",
        "Bluetooth Version": "5.1",
        "Water & Dust Resistance": "IP67 waterproof and dustproof",
        "Battery Playtime": "Up to 12 hours (depending on volume)"
      },
      rating: 4.8,
      reviews: [
        { author: "Faisal Qureshi", date: "April 22, 2026", rating: 5, body: "Amazing sound for such a small speaker. Bass is punchy and deep. Battery easily lasts a full beach afternoon.", verified: true }
      ]
    },
    "xiaomicamera": {
      id: "xiaomicamera",
      name: "Xiaomi Smart Camera C300 1080p",
      category: "Smart Home",
      brand: "Xiaomi",
      price: 5699,
      oldPrice: 6999,
      image: "images/cat-smarthome.png",
      thumbnails: ["images/cat-smarthome.png", "images/logo.png"],
      badge: "-19%",
      sku: "BT-XSC300",
      tags: "Camera, Xiaomi, Security, Smart Home",
      colors: ["#FFFFFF"],
      brief: "360-degree pan-tilt-zoom home security camera with 1296p 2K resolution, AI human detection, and enhanced night vision.",
      description: "<p>The Xiaomi Smart Camera C300 uses ultra-clear HD technology to capture detailed images. Enjoy an upgraded visual experience with fully upgraded 2K ultra-clear HD technology.</p><p>It features a dual-motor pan-tilt-zoom design, with a 360° horizontal viewing angle and 108.5° vertical viewing angle, leaving zero blind spots. Support two-way voice calls in real time so you can chat with family whenever you want.</p>",
      specs: {
        "Resolution": "2304 x 1296 (2K HD)",
        "Lens Aperture": "F1.4 large aperture",
        "Video Encoding": "H.265",
        "Storage": "MicroSD card (up to 256 GB) & Cloud Storage",
        "Wireless Connectivity": "Wi-Fi IEEE 802.11 b/g/n 2.4GHz",
        "Compatible OS": "Android 8.0 or iOS 12.0 and above"
      },
      rating: 4.5,
      reviews: [
        { author: "Noman Shah", date: "July 01, 2026", rating: 4, body: "Great picture quality even in pitch dark. App setup was quick. Motion tracking works flawlessly.", verified: true }
      ]
    },
    "sonyheadphones": {
      id: "sonyheadphones",
      name: "Sony WH-CH720N Wireless Headphones",
      category: "Audio / Earbuds",
      brand: "Sony",
      price: 19799,
      oldPrice: 24999,
      image: "images/cat-audio.png",
      thumbnails: ["images/cat-audio.png", "images/logo.png"],
      badge: "-21%",
      sku: "BT-WHCH720N",
      tags: "Headphones, Sony, Noise Cancelling",
      colors: ["#0F0F0F", "#1F3A60"],
      brief: "Lightweight wireless over-ear noise cancelling headphones, featuring dual noise sensor technology and up to 35 hours battery life.",
      description: "<p>Enjoy comfort all day without the noise. With Dual Noise Sensor technology and the Integrated Processor V1, the WH-CH720N delivers Sony's lightweight ANC experience.</p><p>Its ergonomic design weighs only 192g, making it comfortable to wear for long listening sessions. Features precise voice pickup technology and wind noise reduction for crystal clear calls.</p>",
      specs: {
        "Headphone Type": "Closed, Dynamic Over-Ear",
        "Processor": "Integrated Processor V1",
        "Battery Life (ANC ON)": "Up to 35 hours",
        "Battery Charge Time": "Approx. 3.5 hours (Quick charge: 10m for 4.5h)",
        "Bluetooth Version": "5.2"
      },
      rating: 4.7,
      reviews: [
        { author: "Zeeshan Butt", date: "June 25, 2026", rating: 5, body: "Extremely comfortable and light. ANC is fantastic for office work, and the sound profile is very balanced.", verified: true }
      ]
    },
    "ugreenstand": {
      id: "ugreenstand",
      name: "UGREEN Adjustable Phone Stand",
      category: "Smart Home",
      brand: "UGREEN",
      price: 1549,
      oldPrice: 1759,
      image: "images/cat-smarthome.png",
      thumbnails: ["images/cat-smarthome.png", "images/logo.png"],
      badge: "-14%",
      sku: "BT-UGAPS",
      tags: "Stand, UGREEN, Holder, Metal",
      colors: ["#2C3E50", "#7F8C8D"],
      brief: "Multi-angle adjustable aluminum desktop stand for smartphones and mini tablets, featuring a fully foldable design.",
      description: "<p>This premium aluminum alloy phone stand provides stable support for your mobile devices while you watch videos, make video calls, or study. Non-slip silicone pads on the cradle and bottom protect your phone and table from scratches.</p><p>Foldable and compact, it fits easily into a pocket or bag, making it a perfect desk accessory on the go.</p>",
      specs: {
        "Material": "Premium Aluminum Alloy + Silicone Pads",
        "Adjustable Angle": "0 to 100 degrees",
        "Compatibility": "4 to 7.9 inch smartphones and e-readers",
        "Folded Size": "120mm x 100mm x 20mm",
        "Weight": "160g"
      },
      rating: 4.6,
      reviews: [
        { author: "Kamil Khan", date: "June 08, 2026", rating: 5, body: "Heavy metal stand, doesn't tip over. Ideal for placing my phone next to my monitor.", verified: true }
      ]
    },
    "ankercarcharger": {
      id: "ankercarcharger",
      name: "Anker PowerDrive III Car Charger 36W",
      category: "Car Accessories",
      brand: "Anker",
      price: 1999,
      oldPrice: 2499,
      image: "images/cat-car.png",
      thumbnails: ["images/cat-car.png", "images/logo.png"],
      badge: "-13%",
      sku: "BT-APD336",
      tags: "Car Charger, Anker, PowerDrive, Dual Port",
      colors: ["#1B2631"],
      brief: "Dual-port USB-C fast car charger featuring PowerIQ 3.0 technology for rapid charging on road trips.",
      description: "<p>PowerDrive III features dual 18W USB-C ports to charge two devices at high speed simultaneously. Our exclusive PowerIQ 3.0 technology delivers optimized high-speed charging to almost any mobile device.</p><p>Built with our MultiProtect safety system, it ensures complete protection for you and your car's electrical systems.</p>",
      specs: {
        "Total Wattage": "36W Output (18W per port)",
        "Input": "12V / 24V DC",
        "Output Ports": "2x USB-C PowerIQ 3.0 ports",
        "Safety Systems": "Overvoltage, temperature control, current regulation",
        "Body Material": "Scratch-resistant alloy casing"
      },
      rating: 4.8,
      reviews: [
        { author: "Kamran Ali", date: "May 15, 2026", rating: 5, body: "Charges my phone extremely fast while driving. Looks sleek and fits snugly in the cigarette lighter socket.", verified: true }
      ]
    },
    "logitechmouse": {
      id: "logitechmouse",
      name: "Logitech M331 Silent Wireless Mouse",
      category: "Smart Home",
      brand: "Logitech",
      price: 2199,
      oldPrice: 2699,
      image: "images/cat-smarthome.png",
      thumbnails: ["images/cat-smarthome.png", "images/logo.png"],
      badge: "-12%",
      sku: "BT-LM331",
      tags: "Mouse, Logitech, Silent, Wireless",
      colors: ["#0F0F0F", "#922B21", "#1B4F72"],
      brief: "Enjoy the sound of silence. Comfortable contoured wireless mouse featuring over 90% noise reduction on clicks.",
      description: "<p>The Logitech M331 Silent Plus provides advanced clicking comfort with quiet clicks. It offers over 90% noise reduction on the click sound while maintaining the same click feel.</p><p>Features a 24-month battery life with auto-sleep power management, a reliable 10-meter wireless connection, and advanced optical tracking for precise movements on almost any surface.</p>",
      specs: {
        "Connection Type": "2.4 GHz wireless USB Nano Receiver",
        "Wireless Range": "10 meters",
        "Silent Clicks": "Yes (Over 90% noise reduction)",
        "Battery Life": "Up to 24 months (1x AA battery included)",
        "DPI (Min/Max)": "1000 DPI tracking"
      },
      rating: 4.6,
      reviews: [
        { author: "Mustafa Sheikh", date: "May 02, 2026", rating: 5, body: "Unbelievably quiet! No clicking sound at all. Fits my hand perfectly. Battery has been running for a year already.", verified: true }
      ]
    }
  };

  const detailTitle = document.getElementById('productDetailTitle');
  if (detailTitle) {
    // 1. Get Product key from URL parameters
    const params = new URLSearchParams(window.location.search);
    const productKey = params.get('product') || 'galaxywatch';
    const product = productsDatabase[productKey] || productsDatabase['galaxywatch'];

    // 2. Populate DOM elements
    document.title = `${product.name} | New Generation`;
    document.getElementById('breadcrumbCategory').textContent = product.category;
    document.getElementById('breadcrumbTitle').textContent = product.name;
    detailTitle.textContent = product.name;
    document.getElementById('productBrand').textContent = product.brand;
    document.getElementById('productBriefDesc').textContent = product.brief;
    document.getElementById('detailSKU').textContent = product.sku;
    document.getElementById('detailCategory').textContent = product.category;
    document.getElementById('detailTags').textContent = product.tags;
    document.getElementById('detailLongDesc').innerHTML = product.description;

    // Pricing
    const currentPriceEl = document.getElementById('detailPriceCurrent');
    const oldPriceEl = document.getElementById('detailPriceOld');
    const saveBadgeEl = document.getElementById('detailSaveBadge');
    
    currentPriceEl.textContent = `Rs. ${product.price.toLocaleString()}`;
    if (product.oldPrice && product.oldPrice > product.price) {
      oldPriceEl.textContent = `Rs. ${product.oldPrice.toLocaleString()}`;
      oldPriceEl.style.display = 'inline';
      
      const saveAmount = product.oldPrice - product.price;
      saveBadgeEl.textContent = `Save Rs. ${saveAmount.toLocaleString()}`;
      saveBadgeEl.style.display = 'inline';
    } else {
      oldPriceEl.style.display = 'none';
      saveBadgeEl.style.display = 'none';
    }

    // Main image badge (NEW or discount percent)
    const detailBadgeEl = document.getElementById('productDetailBadge');
    if (product.badge) {
      detailBadgeEl.textContent = product.badge;
      detailBadgeEl.style.display = 'inline-block';
    } else {
      detailBadgeEl.style.display = 'none';
    }

    // Gallery images
    const mainImgEl = document.getElementById('mainDetailImage');
    mainImgEl.src = product.image;
    mainImgEl.alt = product.name;

    const thumbnailListEl = document.getElementById('thumbnailList');
    thumbnailListEl.innerHTML = '';
    product.thumbnails.forEach((thumbSrc, index) => {
      const thumbItem = document.createElement('div');
      thumbItem.className = `thumbnail-item ${index === 0 ? 'active' : ''}`;
      thumbItem.innerHTML = `<img src="${thumbSrc}" alt="Thumbnail ${index + 1}">`;
      thumbnailListEl.appendChild(thumbItem);

      thumbItem.addEventListener('click', () => {
        // Swap main image
        mainImgEl.src = thumbSrc;
        // Swap active class
        thumbnailListEl.querySelectorAll('.thumbnail-item').forEach(item => item.classList.remove('active'));
        thumbItem.classList.add('active');
      });
    });

    // Colors Rendering
    const colorsListEl = document.getElementById('colorOptionsList');
    const colorsGroupEl = document.getElementById('colorOptionsGroup');
    colorsListEl.innerHTML = '';
    if (product.colors && product.colors.length > 0) {
      colorsGroupEl.style.display = 'block';
      product.colors.forEach((colorCode, index) => {
        const swatch = document.createElement('span');
        swatch.className = `color-swatch ${index === 0 ? 'active' : ''}`;
        swatch.style.backgroundColor = colorCode;
        swatch.setAttribute('title', colorCode);
        colorsListEl.appendChild(swatch);

        swatch.addEventListener('click', () => {
          colorsListEl.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
          swatch.classList.add('active');
        });
      });
    } else {
      colorsGroupEl.style.display = 'none';
    }

    // Specs rendering
    const specsBodyEl = document.getElementById('specsTableBody');
    specsBodyEl.innerHTML = '';
    for (const [key, value] of Object.entries(product.specs)) {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${key}</td>
        <td>${value}</td>
      `;
      specsBodyEl.appendChild(row);
    }

    // Helper functions for review rendering
    const renderReviews = (reviews) => {
      const listEl = document.getElementById('reviewsList');
      listEl.innerHTML = '';
      if (reviews.length === 0) {
        listEl.innerHTML = '<p class="text-muted">No reviews yet. Be the first to review this product!</p>';
        return;
      }

      reviews.forEach(review => {
        const card = document.createElement('div');
        card.className = 'review-card';
        
        let starsHTML = '';
        for (let i = 1; i <= 5; i++) {
          if (i <= review.rating) {
            starsHTML += '<i class="fas fa-star"></i>';
          } else {
            starsHTML += '<i class="far fa-star"></i>';
          }
        }

        card.innerHTML = `
          <div class="review-card-header">
            <span class="review-card-author">
              ${review.author}
              ${review.verified ? '<i class="fas fa-check-circle verified-badge" title="Verified Buyer"></i>' : ''}
            </span>
            <span class="review-card-date">${review.date}</span>
          </div>
          <div class="review-card-rating">
            ${starsHTML}
          </div>
          <p class="review-card-body">${review.body}</p>
        `;
        listEl.appendChild(card);
      });
    };

    const updateReviewSummaries = (prod) => {
      const count = prod.reviews.length;
      document.getElementById('reviewsCountBadge').textContent = count;
      document.getElementById('ratingBreakdownCount').textContent = count;
      document.getElementById('detailRatingLink').textContent = `(${count} Customer Review${count !== 1 ? 's' : ''})`;

      // Calculate average
      let avg = 0;
      if (count > 0) {
        const total = prod.reviews.reduce((sum, r) => sum + r.rating, 0);
        avg = Math.round((total / count) * 10) / 10;
      } else {
        avg = prod.rating || 0.0;
      }
      
      document.getElementById('averageRatingNum').textContent = avg.toFixed(1);

      // Render average stars
      const avgStarsContainer1 = document.getElementById('detailRatingStars');
      const avgStarsContainer2 = document.getElementById('averageRatingStars');
      
      const generateStarsHTML = (rating) => {
        let starsHTML = '';
        const fullStars = Math.floor(rating);
        const halfStar = rating % 1 >= 0.4 && rating % 1 <= 0.8;
        
        for (let i = 1; i <= 5; i++) {
          if (i <= fullStars) {
            starsHTML += '<i class="fas fa-star"></i>';
          } else if (i === fullStars + 1 && halfStar) {
            starsHTML += '<i class="fas fa-star-half-alt"></i>';
          } else {
            starsHTML += '<i class="far fa-star"></i>';
          }
        }
        return starsHTML;
      };

      avgStarsContainer1.innerHTML = generateStarsHTML(avg);
      avgStarsContainer2.innerHTML = generateStarsHTML(avg);
    };

    // Initial reviews load
    renderReviews(product.reviews);
    updateReviewSummaries(product);

    // Dynamic Related Products Injection
    const renderRelatedProducts = () => {
      const gridEl = document.getElementById('relatedProductsGrid');
      gridEl.innerHTML = '';
      
      // Filter database for products in same category (exclude current)
      let related = Object.values(productsDatabase).filter(p => p.category === product.category && p.id !== product.id);
      
      // Fallback: If not enough related in category, add other categories
      if (related.length < 4) {
        const others = Object.values(productsDatabase).filter(p => p.id !== product.id && !related.includes(p));
        related = related.concat(others).slice(0, 4);
      } else {
        related = related.slice(0, 4);
      }

      related.forEach(item => {
        const card = document.createElement('div');
        card.className = 'product-card reveal-on-scroll reveal-visible';
        card.setAttribute('id', `prodDetailRelated-${item.id}`);

        let starsHTML = '';
        const fullStars = Math.floor(item.rating);
        for (let i = 1; i <= 5; i++) {
          starsHTML += i <= fullStars ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
        }

        const badgeHTML = item.badge ? `<span class="product-badge" style="background-color: #E74C3C;">${item.badge}</span>` : '';
        const priceOldHTML = item.oldPrice ? `<span class="price-old">Rs. ${item.oldPrice.toLocaleString()}</span>` : '';

        card.innerHTML = `
          ${badgeHTML}
          <div class="product-img-wrapper">
            <img src="${item.image}" alt="${item.name}">
          </div>
          <div class="product-info">
            <h3 class="product-title"><a href="product-detail.html?product=${item.id}">${item.name}</a></h3>
            <div class="product-rating" style="color: #F1C40F; font-size: 0.8rem; margin-bottom: 8px;">
              ${starsHTML}
              <span style="color: var(--text-muted); font-size: 0.75rem; margin-left: 5px;">(${item.reviews.length})</span>
            </div>
            <div class="product-price">
              ${priceOldHTML}
              <span class="price-current" style="font-weight: 700; color: var(--primary-teal); font-size: 1rem;">Rs. ${item.price.toLocaleString()}</span>
            </div>
            <button class="btn add-to-cart-btn" style="width: 100%; border: none; padding: 11px 0; border-radius: 8px; font-weight: 700; font-size: 0.9rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 15px; background-color: #0B1325; color: var(--white); transition: all 0.3s;" onmouseover="this.style.backgroundColor='var(--primary-teal)'" onmouseout="this.style.backgroundColor='#0B1325'">
              <i class="fas fa-shopping-cart"></i> Add to Cart
            </button>
          </div>
        `;
        gridEl.appendChild(card);

        // Bind click listener for Add to Cart
        const addBtn = card.querySelector('.add-to-cart-btn');
        if (addBtn) {
          bindAddToCartToButton(addBtn);
        }
      });

      // Inject corner hearts
      injectWishlistButtons();
    };

    renderRelatedProducts();

    // 3. Detail Page Tab controls
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');

    tabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        const targetTab = btn.getAttribute('data-tab');

        tabBtns.forEach(b => b.classList.remove('active'));
        tabPanels.forEach(p => p.classList.remove('active'));

        btn.classList.add('active');
        document.getElementById(targetTab).classList.add('active');
      });
    });

    // 4. Quantity increment/decrement box
    const qtyInput = document.getElementById('detailQtyInput');
    const qtyMinus = document.getElementById('qtyMinusBtn');
    const qtyPlus = document.getElementById('qtyPlusBtn');

    if (qtyInput && qtyMinus && qtyPlus) {
      qtyMinus.addEventListener('click', () => {
        let currentQty = parseInt(qtyInput.value) || 1;
        if (currentQty > 1) {
          qtyInput.value = currentQty - 1;
        }
      });

      qtyPlus.addEventListener('click', () => {
        let currentQty = parseInt(qtyInput.value) || 1;
        if (currentQty < 10) {
          qtyInput.value = currentQty + 1;
        }
      });
    }

    // 5. Add to Cart integration
    const detailAddToCartBtn = document.getElementById('addToCartActionBtn');
    if (detailAddToCartBtn) {
      detailAddToCartBtn.addEventListener('click', (e) => {
        e.preventDefault();
        
        // Trigger particles
        createParticleBurst(e);

        const qty = parseInt(qtyInput.value) || 1;
        cartCount += qty;

        if (cartBadge) {
          cartBadge.textContent = cartCount;
          cartBadge.style.display = 'flex';
          
          cartBadge.classList.add('cart-badge-bump');
          cartBadge.parentElement.classList.add('animate-bounce');
          setTimeout(() => {
            cartBadge.classList.remove('cart-badge-bump');
            cartBadge.parentElement.classList.remove('animate-bounce');
          }, 500);
        }

        showToast(`Added "${product.name}" to cart`, 'fa-check-circle');
      });
    }

    // 6. Corner Heart Button on Main Image
    const wishlistHeartBtn = document.getElementById('wishlistHeartBtn');
    if (wishlistHeartBtn) {
      // Set initial status based on wishlist count or product title
      const isWishlisted = initialWishlistedItems.some(item => product.name.toLowerCase().includes(item));
      if (isWishlisted) {
        wishlistHeartBtn.classList.add('active');
        wishlistHeartBtn.querySelector('i').className = 'fas fa-heart';
      }

      wishlistHeartBtn.addEventListener('click', (e) => {
        e.preventDefault();
        const isActive = wishlistHeartBtn.classList.toggle('active');
        const icon = wishlistHeartBtn.querySelector('i');

        if (isActive) {
          icon.className = 'fas fa-heart';
          wishlistCount++;
          showToast(`Added "${product.name}" to wishlist!`, 'fa-heart');
        } else {
          icon.className = 'far fa-heart';
          wishlistCount = Math.max(0, wishlistCount - 1);
          showToast(`Removed "${product.name}" from wishlist.`, 'fa-heart');
        }

        if (wishlistBadge) {
          wishlistBadge.textContent = wishlistCount;
          wishlistBadge.style.display = wishlistCount > 0 ? 'flex' : 'none';
        }
      });
    }

    // 7. Review submission form logic
    const reviewForm = document.getElementById('newReviewForm');
    if (reviewForm) {
      const starSelectors = document.querySelectorAll('#starRatingSelector i');
      let selectedRating = 5;
      
      starSelectors.forEach(star => {
        // Highlight initial 5 stars
        star.classList.add('active');
        star.classList.replace('far', 'fas');

        star.addEventListener('click', () => {
          selectedRating = parseInt(star.getAttribute('data-rating'));
          starSelectors.forEach((s, idx) => {
            if (idx < selectedRating) {
              s.classList.add('active');
              s.classList.replace('far', 'fas');
            } else {
              s.classList.remove('active');
              s.classList.replace('fas', 'far');
            }
          });
        });
      });

      reviewForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('reviewName').value.trim();
        const email = document.getElementById('reviewEmail').value.trim();
        const text = document.getElementById('reviewText').value.trim();

        if (!name || !email || !text) {
          showToast("Please fill in all required fields.", "fa-exclamation-circle");
          return;
        }

        // Add to reviews list
        const newReview = {
          author: name,
          date: "Today",
          rating: selectedRating,
          body: text,
          verified: true
        };
        
        product.reviews.push(newReview);
        
        // Re-render reviews
        renderReviews(product.reviews);
        
        // Update counts
        updateReviewSummaries(product);
        
        // Reset form
        reviewForm.reset();
        selectedRating = 5;
        starSelectors.forEach(s => {
          s.classList.add('active');
          s.classList.replace('far', 'fas');
        });

        showToast("Thank you! Your review has been submitted successfully.", "fa-check-circle");
      });
    }
  }

  // Helper function to bind click handlers for dynamically rendered related product Add to Carts
  function bindAddToCartToButton(btn) {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      createParticleBurst(e);
      let productTitle = "Premium Item";
      const card = btn.closest('.product-card');
      
      if (card) {
        const titleEl = card.querySelector('.product-title, h5');
        if (titleEl) productTitle = titleEl.textContent.trim();
      }

      cartCount++;
      if (cartBadge) {
        cartBadge.textContent = cartCount;
        cartBadge.style.display = 'flex';
        cartBadge.classList.add('cart-badge-bump');
        cartBadge.parentElement.classList.add('animate-bounce');
        setTimeout(() => {
          cartBadge.classList.remove('cart-badge-bump');
          cartBadge.parentElement.classList.remove('animate-bounce');
        }, 500);
      }

      showToast(`Added "${productTitle}" to cart!`, 'fa-shopping-cart');
    });
  }

  // ==========================================
  // 16. Typewriter Search Placeholder Animation
  // ==========================================
  const searchInputs = [
    document.getElementById('searchInput'),
    document.getElementById('sidebarSearchInput')
  ].filter(Boolean);

  if (searchInputs.length > 0) {
    const defaultPlaceholder = "Search for products, brands and more...";
    const phrases = [defaultPlaceholder];

    if (window.headerCategoryNames && Array.isArray(window.headerCategoryNames) && window.headerCategoryNames.length > 0) {
      window.headerCategoryNames.forEach(function (catName) {
        if (catName && typeof catName === 'string' && catName.trim() !== '') {
          phrases.push("Search for " + catName.trim());
        }
      });
    }

    let phraseIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    let typingSpeed = 80;

    function typePlaceholder() {
      const targetInputs = searchInputs.filter(input => document.activeElement !== input && input.value.length === 0);

      if (targetInputs.length === 0) {
        setTimeout(typePlaceholder, 1000);
        return;
      }

      const currentPhrase = phrases[phraseIndex];
      const textToSet = isDeleting ? currentPhrase.substring(0, charIndex - 1) : currentPhrase.substring(0, charIndex + 1);

      if (isDeleting) {
        charIndex--;
        typingSpeed = 30;
      } else {
        charIndex++;
        typingSpeed = 80;
      }

      targetInputs.forEach(input => {
        input.setAttribute('placeholder', textToSet);
      });

      if (!isDeleting && charIndex === currentPhrase.length) {
        isDeleting = true;
        typingSpeed = 2000;
      } else if (isDeleting && charIndex === 0) {
        isDeleting = false;
        phraseIndex = (phraseIndex + 1) % phrases.length;
        typingSpeed = 500;
      }

      setTimeout(typePlaceholder, typingSpeed);
    }

    searchInputs.forEach(input => {
      input.addEventListener('focus', () => {
        input.setAttribute('placeholder', defaultPlaceholder);
      });
    });

    setTimeout(typePlaceholder, 1000);
  }

  // ==========================================
  // CHECKOUT PAGE WIZARD & SIMULATION LOGIC
  // ==========================================
  const shippingForm = document.getElementById('shippingForm');
  if (shippingForm) {
    const continueBtn = document.getElementById('continueCheckoutBtn');
    const orderModal = document.getElementById('orderSuccessModal');
    
    // Form Inputs
    const inputFields = {
      fullName: document.getElementById('fullName'),
      phone: document.getElementById('phoneNumber'),
      email: document.getElementById('emailAddress'),
      addr1: document.getElementById('addressLine1'),
      addr2: document.getElementById('addressLine2'),
      city: document.getElementById('city'),
      state: document.getElementById('state'),
      zip: document.getElementById('zipCode'),
      notes: document.getElementById('deliveryInstructions')
    };

    // Pre-saved addresses
    const preSavedAddresses = {
      addrRadio1: {
        fullName: 'Kashif Ali',
        phone: '0300 1234567',
        email: 'kashifali@example.com',
        addr1: 'House #123, Street 5, Block A',
        addr2: 'Near ABC Mall',
        city: 'Lahore',
        state: 'Punjab',
        zip: '54000',
        notes: ''
      },
      addrRadio2: {
        fullName: 'Office Address',
        phone: '021 3456789',
        email: 'office@bawanytraders.pk',
        addr1: 'Office #5, 2nd Floor, Tech Tower',
        addr2: 'Shahrah-e-Faisal',
        city: 'Karachi',
        state: 'Sindh',
        zip: '75400',
        notes: ''
      }
    };

    // Autofill with default active saved address
    function autofillAddress(addressKey) {
      const addrObj = preSavedAddresses[addressKey];
      if (addrObj) {
        inputFields.fullName.value = addrObj.fullName;
        inputFields.phone.value = addrObj.phone;
        inputFields.email.value = addrObj.email;
        inputFields.addr1.value = addrObj.addr1;
        inputFields.addr2.value = addrObj.addr2;
        inputFields.city.value = addrObj.city;
        inputFields.state.value = addrObj.state;
        inputFields.zip.value = addrObj.zip;
        
        // Remove validation error classes on fill
        Object.values(inputFields).forEach(field => {
          if (field) field.classList.remove('invalid');
        });
      }
    }
    
    // Initialize default active saved address autofill
    autofillAddress('addrRadio1');

    // Handle Saved Address card click switching
    const savedCard1 = document.getElementById('savedCard1');
    const savedCard2 = document.getElementById('savedCard2');
    
    if (savedCard1 && savedCard2) {
      savedCard1.addEventListener('click', () => {
        document.getElementById('addrRadio1').checked = true;
        savedCard1.classList.add('active');
        savedCard2.classList.remove('active');
        autofillAddress('addrRadio1');
      });

      savedCard2.addEventListener('click', () => {
        document.getElementById('addrRadio2').checked = true;
        savedCard2.classList.add('active');
        savedCard1.classList.remove('active');
        autofillAddress('addrRadio2');
      });
    }

    // Handle Payment Option Cards Selection
    const paymentCards = document.querySelectorAll('.payment-option-card');
    paymentCards.forEach(card => {
      card.addEventListener('click', () => {
        const radio = card.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;
        paymentCards.forEach(c => c.classList.remove('active'));
        card.classList.add('active');
      });
    });

    // Form inputs clear errors on user typing
    Object.values(inputFields).forEach(field => {
      if (field) {
        field.addEventListener('input', () => {
          field.classList.remove('invalid');
        });
      }
    });

    // Validation helper
    function validateStep1() {
      let isValid = true;
      const emailRegex = /^[^s@]+@[^s@]+.[^s@]+$/;

      // Check required fields
      const requiredFields = ['fullName', 'phone', 'email', 'addr1', 'city', 'state', 'zip'];
      requiredFields.forEach(key => {
        const field = inputFields[key];
        if (field) {
          const val = field.value.trim();
          if (val === '') {
            field.classList.add('invalid');
            isValid = false;
          } else if (key === 'email' && !emailRegex.test(val)) {
            field.classList.add('invalid');
            isValid = false;
          } else if (key === 'phone' && val.length < 10) {
            field.classList.add('invalid');
            isValid = false;
          } else {
            field.classList.remove('invalid');
          }
        }
      });

      return isValid;
    }

    // Progress wizard tracking
    let checkoutStep = 1;

    if (continueBtn) {
      continueBtn.addEventListener('click', () => {
        if (checkoutStep === 1) {
          // Shipping Step -> Payment Step
          if (validateStep1()) {
            // Mark Step 1 complete, Step 2 active
            document.getElementById('stepIndicator1').classList.remove('active');
            document.getElementById('stepIndicator1').classList.add('completed');
            document.getElementById('stepDivider1').classList.add('completed');
            
            document.getElementById('stepIndicator2').classList.add('active');
            document.getElementById('stepDivider2').classList.add('active');
            
            // Scroll to payment section smoothly
            document.getElementById('checkoutSectionPayment').scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            continueBtn.innerHTML = 'Continue to Review Order <i class="fas fa-arrow-right"></i>';
            checkoutStep = 2;
          } else {
            // Shake form on validation error
            shippingForm.style.animation = 'none';
            setTimeout(() => {
              shippingForm.style.animation = 'shake 0.4s ease';
            }, 10);
          }
        } else if (checkoutStep === 2) {
          // Payment Step -> Review Step
          document.getElementById('stepIndicator2').classList.remove('active');
          document.getElementById('stepIndicator2').classList.add('completed');
          document.getElementById('stepDivider2').classList.add('completed');
          
          document.getElementById('stepIndicator3').classList.add('active');
          document.getElementById('stepDivider3').classList.add('active');
          
          // Populate Review Info
          const fullName = inputFields.fullName.value;
          const phone = inputFields.phone.value;
          const email = inputFields.email.value;
          const addr1 = inputFields.addr1.value;
          const addr2 = inputFields.addr2.value;
          const city = inputFields.city.value;
          const state = inputFields.state.value;
          const zip = inputFields.zip.value;
          
          const activePaymentCard = document.querySelector('.payment-option-card.active');
          const paymentMethodName = activePaymentCard ? activePaymentCard.querySelector('.method-title').innerText : 'Cash on Delivery';
          
          document.getElementById('reviewShippingDetails').innerHTML = `
            <p><strong>${fullName}</strong></p>
            <p>${addr1}${addr2 ? ', ' + addr2 : ''}</p>
            <p>${city}, ${state} - ${zip}</p>
            <p>Phone: ${phone} | Email: ${email}</p>
          `;
          
          document.getElementById('reviewPaymentDetails').innerHTML = `
            <p><strong>${paymentMethodName}</strong></p>
            <p class="method-desc" style="font-size: 0.78rem; color: #718096; margin-top: 5px;">${activePaymentCard ? activePaymentCard.querySelector('.method-desc').innerText : ''}</p>
          `;
          
          // Expand Review Panel, Collapse Shipping & Payment
          document.getElementById('checkoutSectionReview').classList.remove('collapsed');
          document.getElementById('checkoutSectionReview').querySelector('.review-section-content').style.display = 'block';
          
          // Scroll to review section
          document.getElementById('checkoutSectionReview').scrollIntoView({ behavior: 'smooth', block: 'center' });
          
          continueBtn.innerHTML = 'Place Order <i class="fas fa-lock"></i>';
          checkoutStep = 3;
        } else if (checkoutStep === 3) {
          // Review Step -> Complete (Show Modal)
          document.getElementById('stepIndicator3').classList.remove('active');
          document.getElementById('stepIndicator3').classList.add('completed');
          document.getElementById('stepDivider3').classList.add('completed');
          
          document.getElementById('stepIndicator4').classList.add('active');
          document.getElementById('stepIndicator4').classList.add('completed');
          
          // Generate simulated Order ID
          const orderNum = Math.floor(100000 + Math.random() * 900000);
          document.getElementById('successOrderId').innerText = `#BT-${orderNum}`;
          
          // Set Payment Method name in success modal
          const activePaymentCard = document.querySelector('.payment-option-card.active');
          const paymentMethodName = activePaymentCard ? activePaymentCard.querySelector('.method-title').innerText : 'Cash on Delivery';
          document.getElementById('successOrderPayment').innerText = paymentMethodName;
          
          // Clear cart indicators
          const cartBadge = document.getElementById('cartBadge');
          const mobCartBadge = document.querySelector('.mobile-nav-drawer #cartBadge');
          if (cartBadge) {
            cartBadge.innerText = '0';
            cartBadge.classList.add('ng-badge-hidden');
            cartBadge.style.display = 'none';
          }
          if (mobCartBadge) {
            mobCartBadge.innerText = '0';
            mobCartBadge.classList.add('ng-badge-hidden');
            mobCartBadge.style.display = 'none';
          }
          
          // Show Modal Overlay
          if (orderModal) {
            orderModal.style.display = 'flex';
          }
        }
      });
    }

    // Add Form Shake CSS
    const shakeStyle = document.createElement('style');
    shakeStyle.innerHTML = `
      @keyframes shake {
        0%, 100% { transform: translateX(0); }
        20%, 60% { transform: translateX(-6px); }
        40%, 80% { transform: translateX(6px); }
      }
    `;
    document.head.appendChild(shakeStyle);
  }
});

// Global Wishlist Handler
window.toggleWishlist = function(slug, btn) {
  if (!slug) return;
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  fetch('/wishlist/toggle', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrfToken,
      'Accept': 'application/json'
    },
    body: JSON.stringify({ slug: slug })
  })
  .then(function(res) {
    return res.json();
  })
  .then(function(data) {
    if (data && data.success) {
      // 1. Update header badge
      const badge = document.getElementById('wishlistBadge');
      if (badge) {
        badge.textContent = data.count;
        badge.style.display = data.count > 0 ? 'inline-flex' : 'none';
      }

      // 2. Update matching buttons on page
      const matchingBtns = document.querySelectorAll('[data-wishlist-slug="' + slug + '"]');
      matchingBtns.forEach(function(b) {
        const icon = b.querySelector('i');
        if (data.action === 'added') {
          b.classList.add('active');
          if (icon) icon.className = 'fas fa-heart';
        } else {
          b.classList.remove('active');
          if (icon) icon.className = 'far fa-heart';
        }
      });

      // 3. Update main detail page icon if present
      const detailIcon = document.getElementById('wishlistIcon-' + slug);
      if (detailIcon) {
        detailIcon.className = data.action === 'added' ? 'fas fa-heart' : 'far fa-heart';
        detailIcon.style.color = data.action === 'added' ? '#e74c3c' : '';
      }

      // 4. Show toast notification if showToast function exists
      if (typeof showToast === 'function') {
        const msg = data.action === 'added' ? 'Added to wishlist!' : 'Removed from wishlist.';
        showToast(msg, 'fa-heart');
      }
    }
  })
  .catch(function(err) {
    console.error('Wishlist toggle error:', err);
  });
};

// ==========================================
// PHASE 23: SLIDE-IN SHOPPING CART DRAWER
// ==========================================
(function () {
  function initCartDrawer() {
    const drawer = document.getElementById('ngCartDrawer');
    const overlay = document.getElementById('ngCartDrawerOverlay');
    const closeBtn = document.getElementById('ngCartDrawerClose');
    const continueBtn = document.getElementById('ngCartContinueBtn');
    const checkoutBtn = document.getElementById('ngCartCheckoutBtn');
    const emptyBox = document.getElementById('ngCartEmptyBox');
    const invoiceTotalEl = document.getElementById('ngCartInvoiceTotal');
    const deliveryValEl = document.getElementById('ngCartDeliveryVal');
    const bodyHost = document.getElementById('ngCartDrawerBody');
    const navCartLink = document.getElementById('cartAction');

    if (!drawer || !overlay || !bodyHost) return;

    let lastFocusedEl = null;
    let isRefreshing = false;

    function getLivewireComponent() {
      const lwRoot = bodyHost.querySelector('[wire\\:id]');
      if (lwRoot && window.Livewire && typeof window.Livewire.find === 'function') {
        return window.Livewire.find(lwRoot.getAttribute('wire:id'));
      }
      return null;
    }

    function syncDrawerMeta() {
      const qtyInputs = bodyHost.querySelectorAll('.cart-qty-val');
      let totalQty = 0;
      qtyInputs.forEach((inp) => {
        totalQty += Math.max(0, parseInt(inp.value, 10) || 0);
      });

      const isEmpty = !!bodyHost.querySelector('#cartEmptyState') || qtyInputs.length === 0;

      if (emptyBox) {
        emptyBox.style.display = isEmpty ? 'flex' : 'none';
      }
      bodyHost.style.display = isEmpty ? 'none' : 'block';

      if (invoiceTotalEl && deliveryValEl) {
        if (isEmpty) {
          invoiceTotalEl.textContent = 'Rs. 0';
          deliveryValEl.textContent = 'Calculated at Checkout';
        } else {
          const summaryVals = bodyHost.querySelectorAll('.summary-card-redesigned .summary-row:not(.total-row) .summary-val');
          invoiceTotalEl.textContent = summaryVals[0] ? summaryVals[0].textContent.trim() : 'Rs. 0';
          deliveryValEl.textContent = summaryVals[1] ? summaryVals[1].textContent.trim() : 'Calculated at Checkout';
        }
      }

      if (checkoutBtn) {
        checkoutBtn.classList.toggle('is-disabled', isEmpty);
        checkoutBtn.setAttribute('aria-disabled', isEmpty ? 'true' : 'false');
        if (isEmpty) {
          checkoutBtn.setAttribute('tabindex', '-1');
        } else {
          checkoutBtn.removeAttribute('tabindex');
        }
      }

      if (!isRefreshing) {
        const badges = document.querySelectorAll('#cartBadge, #cartCount, .cart-count-badge');
        badges.forEach((badge) => {
          if (badge.closest('#cartAction, .nav-action-item, header, nav')) {
            badge.textContent = totalQty;
            badge.classList.toggle('ng-badge-hidden', totalQty <= 0);
            badge.style.display = totalQty > 0 ? 'inline-flex' : 'none';
          }
        });
      }
    }

    function openDrawer(opts = {}) {
      lastFocusedEl = document.activeElement;

      if (opts.refresh) {
        const lw = getLivewireComponent();
        if (lw) {
          isRefreshing = true;
          const req = typeof lw.call === 'function'
            ? lw.call('loadCartItems')
            : (typeof lw.$refresh === 'function' ? lw.$refresh() : Promise.resolve());
          Promise.resolve(req)
            .finally(() => {
              isRefreshing = false;
              syncDrawerMeta();
            });
        }
      } else {
        syncDrawerMeta();
      }

      overlay.classList.add('is-open');
      overlay.setAttribute('aria-hidden', 'false');
      drawer.classList.add('is-open');
      drawer.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';

      if (closeBtn) {
        setTimeout(() => closeBtn.focus({ preventScroll: true }), 50);
      }
    }

    function closeDrawer() {
      overlay.classList.remove('is-open');
      overlay.setAttribute('aria-hidden', 'true');
      drawer.classList.remove('is-open');
      drawer.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';

      if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
        lastFocusedEl.focus({ preventScroll: true });
      }
    }

    window.ngOpenCartDrawer = openDrawer;
    window.ngCloseCartDrawer = closeDrawer;

    if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
    if (continueBtn) continueBtn.addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
        closeDrawer();
      }
    });

    // Empty state CTA inside drawer closes drawer if user is already browsing
    bodyHost.addEventListener('click', (e) => {
      const emptyBtn = e.target.closest('#cartEmptyState a.btn');
      if (emptyBtn && drawer.classList.contains('is-open')) {
        e.preventDefault();
        closeDrawer();
      }
    });

    if (navCartLink) {
      navCartLink.addEventListener('click', (e) => {
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        e.preventDefault();
        openDrawer({ refresh: true });
      });
    }

    // Observe Livewire DOM morphs inside drawer to sync count & checkout button
    const observer = new MutationObserver(() => {
      syncDrawerMeta();
    });
    observer.observe(bodyHost, { childList: true, subtree: true });

    window.addEventListener('cartUpdated', () => {
      setTimeout(syncDrawerMeta, 60);
    });

    syncDrawerMeta();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCartDrawer);
  } else {
    initCartDrawer();
  }
})();
