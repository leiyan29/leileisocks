/* Lei Lei Socks — Theme JS */
(function () {
  'use strict';

  // ── Sticky Header ─────────────────────────────────────────────────────────
  const header = document.getElementById('siteHeader');
  if (header) {
    let lastY = 0;
    window.addEventListener('scroll', () => {
      const y = window.scrollY;
      header.classList.toggle('scrolled', y > 20);
      lastY = y;
    }, { passive: true });
  }

  // ── Hero Slider ───────────────────────────────────────────────────────────
  const hero = document.getElementById('hero');
  if (hero) {
    const slides  = hero.querySelectorAll('.hero-slide');
    const dots    = hero.querySelectorAll('.hero-dot');
    const prevBtn = document.getElementById('heroPrev');
    const nextBtn = document.getElementById('heroNext');
    let current   = 0;
    let timer     = null;

    function goTo(index) {
      slides[current].classList.remove('active');
      dots[current].classList.remove('active');
      dots[current].setAttribute('aria-selected', 'false');

      current = (index + slides.length) % slides.length;

      slides[current].classList.add('active');
      dots[current].classList.add('active');
      dots[current].setAttribute('aria-selected', 'true');
    }

    function startAuto() {
      stopAuto();
      timer = setInterval(() => goTo(current + 1), 5000);
    }

    function stopAuto() {
      if (timer) { clearInterval(timer); timer = null; }
    }

    if (prevBtn) prevBtn.addEventListener('click', () => { goTo(current - 1); startAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { goTo(current + 1); startAuto(); });

    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => { goTo(i); startAuto(); });
    });

    // Touch / swipe support
    let touchStartX = 0;
    hero.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    hero.addEventListener('touchend', e => {
      const diff = touchStartX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 50) { goTo(diff > 0 ? current + 1 : current - 1); startAuto(); }
    }, { passive: true });

    // Pause on hover
    hero.addEventListener('mouseenter', stopAuto);
    hero.addEventListener('mouseleave', startAuto);

    startAuto();
  }

  // ── Mobile Menu ────────────────────────────────────────────────────────────
  const mobileToggle  = document.getElementById('mobileToggle');
  const mobileMenu    = document.getElementById('mobileMenu');
  const mobileClose   = document.getElementById('mobileMenuClose');
  const mobileOverlay = document.getElementById('mobileOverlay');

  function openMenu() {
    mobileMenu?.classList.add('open');
    mobileOverlay?.classList.add('open');
    mobileToggle?.classList.add('open');
    mobileToggle?.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  function closeMenu() {
    mobileMenu?.classList.remove('open');
    mobileOverlay?.classList.remove('open');
    mobileToggle?.classList.remove('open');
    mobileToggle?.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  mobileToggle?.addEventListener('click', openMenu);
  mobileClose?.addEventListener('click', closeMenu);
  mobileOverlay?.addEventListener('click', closeMenu);

  // Close menu on Escape
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeMenu(); closeSearch(); }
  });

  // ── Search Toggle ──────────────────────────────────────────────────────────
  const searchToggle = document.getElementById('searchToggle');
  const searchBar    = document.getElementById('searchBar');
  const searchClose  = document.getElementById('searchClose');

  function openSearch() {
    searchBar?.classList.add('open');
    searchBar?.querySelector('input')?.focus();
  }

  function closeSearch() {
    searchBar?.classList.remove('open');
  }

  searchToggle?.addEventListener('click', () => {
    if (searchBar?.classList.contains('open')) { closeSearch(); } else { openSearch(); }
  });
  searchClose?.addEventListener('click', closeSearch);

  document.addEventListener('click', (e) => {
    if (searchBar?.classList.contains('open') && !searchBar.contains(e.target) && !searchToggle.contains(e.target)) {
      closeSearch();
    }
  });

  // ── Newsletter Form ────────────────────────────────────────────────────────
  const newsletterForm = document.querySelector('.newsletter-form');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', e => {
      e.preventDefault();
      const input = newsletterForm.querySelector('input[type="email"]');
      if (!input?.value || !input.value.includes('@')) {
        input?.classList.add('error');
        return;
      }
      input.classList.remove('error');
      const btn = newsletterForm.querySelector('button[type="submit"]');
      if (btn) {
        const original = btn.textContent;
        btn.textContent = 'Subscribed!';
        btn.disabled = true;
        setTimeout(() => { btn.textContent = original; btn.disabled = false; input.value = ''; }, 3000);
      }
    });
  }

  // ── Product Wishlist ───────────────────────────────────────────────────────
  const wishlistIds = (window.llsAccount?.wishlist || []).map(Number);

  document.querySelectorAll('.product-wishlist').forEach(btn => {
    const productId = Number(btn.dataset.productId);

    // Reflect saved state on load
    if (productId && wishlistIds.includes(productId)) {
      btn.classList.add('is-active');
      const svg = btn.querySelector('svg');
      if (svg) svg.style.fill = 'currentColor';
    }

    btn.addEventListener('click', function () {
      if (!window.llsAccount?.isLoggedIn) {
        window.location.href = '/my-account/';
        return;
      }
      if (!productId) return;
      fetch(llsAccount.ajaxUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=lls_wishlist_toggle&nonce=' + llsAccount.wishlistNonce + '&product_id=' + productId,
      })
      .then(r => r.json())
      .then(res => {
        if (!res.success) return;
        const active = res.data.saved;
        btn.classList.toggle('is-active', active);
        const svg = btn.querySelector('svg');
        if (svg) svg.style.fill = active ? 'currentColor' : 'none';
      });
    });
  });

  // ── Smooth scroll for anchor links ────────────────────────────────────────
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ── Sort payment methods in block checkout ────────────────────────────────────
  if (document.body.classList.contains('woocommerce-checkout')) {
    const PAYMENT_ORDER = [
      'stripe',
      'ppcp-gateway',
      'stripe_klarna',
      'stripe_afterpay_clearpay',
      'stripe_alipay',
      'stripe_wechat_pay',
    ];

    let _sortTimer = null;

    function sortPaymentMethods() {
      const allOptions = Array.from(
        document.querySelectorAll('.wc-block-components-radio-control-accordion-option')
      );
      const paymentOptions = allOptions.filter(opt => {
        const radio = opt.querySelector('input[type="radio"]');
        return radio && PAYMENT_ORDER.includes(radio.value);
      });
      if (paymentOptions.length < 2) return;

      const container = paymentOptions[0].parentNode;

      const sorted = paymentOptions.slice().sort((a, b) => {
        const aIdx = PAYMENT_ORDER.indexOf(a.querySelector('input[type="radio"]').value);
        const bIdx = PAYMENT_ORDER.indexOf(b.querySelector('input[type="radio"]').value);
        return (aIdx === -1 ? 999 : aIdx) - (bIdx === -1 ? 999 : bIdx);
      });

      if (sorted.every((el, i) => el === paymentOptions[i])) return;
      sorted.forEach(el => container.appendChild(el));
    }

    function debouncedSort() {
      clearTimeout(_sortTimer);
      _sortTimer = setTimeout(sortPaymentMethods, 150);
    }

    // Hook into wp.data so we fire when the payment store loads methods
    function attachWpDataSubscribe() {
      if (window.wp && window.wp.data) {
        wp.data.subscribe(debouncedSort);
      }
    }

    const _sortObserver = new MutationObserver(debouncedSort);

    function initSort() {
      sortPaymentMethods();
      _sortObserver.observe(document.body, { childList: true, subtree: true });
      attachWpDataSubscribe();
      // Fallback polling for the first 5 s in case wp.data fires before DOM is ready
      let _polls = 0;
      const _poll = setInterval(() => {
        sortPaymentMethods();
        if (++_polls >= 25) clearInterval(_poll);
      }, 200);
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initSort);
    } else {
      initSort();
    }
  }

  // ── Checkout DOM relocations ──────────────────────────────────────────────────
  if (document.body.classList.contains('woocommerce-checkout')) {
    let _moveLock     = false;
    let _rtcLock      = false;
    let _paylaterLock = false;
    let _ppLogoLock   = false;

    // Move only the Place Order button to the sidebar (after order summary).
    function relocateOrderButton() {
      if (_moveLock) return;
      const placeOrderBtn = document.querySelector('.wc-block-components-checkout-place-order-button');
      const summary       = document.querySelector('.wp-block-woocommerce-checkout-order-summary-block');
      if (!placeOrderBtn || !summary) return;
      if (placeOrderBtn.previousElementSibling === summary && placeOrderBtn.parentNode === summary.parentNode) return;
      _moveLock = true;
      summary.after(placeOrderBtn);
      _moveLock = false;
    }

    // Move Return to Cart to the last position inside .wc-block-checkout__actions
    // so it appears below the "By proceeding…" privacy text in the left column.
    function relocateReturnToCart() {
      if (_rtcLock) return;
      const rtcBtn     = document.querySelector('.wc-block-components-checkout-return-to-cart-button');
      const actionsDiv = document.querySelector('.wc-block-checkout__actions');
      if (!rtcBtn || !actionsDiv) return;
      if (actionsDiv.lastElementChild === rtcBtn) return;
      _rtcLock = true;
      actionsDiv.appendChild(rtcBtn);
      _rtcLock = false;
    }

    // Move only #ppcp-checkout-paylater-messages right after the "Pay via PayPal."
    // label inside the PayPal radio option — always visible within that option row.
    function relocatePayLaterMessage() {
      if (_paylaterLock) return;
      const msg = document.getElementById('ppcp-checkout-paylater-messages');
      if (!msg) return;
      const paypalOption = document.querySelector(
        '.wc-block-components-radio-control-accordion-option:has(input[value="ppcp-gateway"])'
      );
      if (!paypalOption) return;
      if (paypalOption.contains(msg)) return;
      const anchor = paypalOption.querySelector('.wc-block-components-radio-control-accordion-content')
                  || paypalOption.querySelector('label');
      if (!anchor) return;
      _paylaterLock = true;
      anchor.after(msg);
      _paylaterLock = false;
    }

    // Strip "Pay via PayPal." text node from accordion content, keep the rest.
    function removePaypalAccordionLabel() {
      const content = document.querySelector(
        '.wc-block-components-radio-control-accordion-option:has(input[value="ppcp-gateway"]) .wc-block-components-radio-control-accordion-content'
      );
      if (!content) return;
      const walker = document.createTreeWalker(content, NodeFilter.SHOW_TEXT);
      let node;
      while ((node = walker.nextNode())) {
        if (node.textContent.includes('Pay via PayPal.')) {
          node.textContent = node.textContent.replace(/Pay via PayPal\.\s*/g, '').trimStart();
        }
      }
    }

    // Inject a visible "PayPal" span into the label-group (original label is CSS-hidden).
    function injectPaypalTitle() {
      const paypalOption = document.querySelector(
        '.wc-block-components-radio-control-accordion-option:has(input[value="ppcp-gateway"])'
      );
      if (!paypalOption) return;
      if (paypalOption.querySelector('.lls-paypal-title')) return;
      const labelGroup = paypalOption.querySelector('.wc-block-components-radio-control__label-group');
      if (!labelGroup) return;
      const span = document.createElement('span');
      span.className = 'lls-paypal-title';
      span.textContent = 'PayPal';
      labelGroup.prepend(span);
    }

    // Inject PayPal logo to the right of the "PayPal" label.
    function injectPaypalLogo() {
      if (_ppLogoLock) return;
      const paypalOption = document.querySelector(
        '.wc-block-components-radio-control-accordion-option:has(input[value="ppcp-gateway"])'
      );
      if (!paypalOption) return;
      if (paypalOption.querySelector('.lls-paypal-logo')) return;
      const label = paypalOption.querySelector('label');
      if (!label) return;
      _ppLogoLock = true;
      label.style.display = 'flex';
      label.style.alignItems = 'center';
      const logo = document.createElement('img');
      logo.className = 'lls-paypal-logo';
      logo.src = '/wp-content/plugins/woocommerce-paypal-payments/modules/ppcp-wc-gateway/assets/images/paypal.svg';
      logo.alt = 'PayPal';
      logo.style.cssText = 'width:28px;height:28px;margin-left:auto;flex-shrink:0;';
      label.appendChild(logo);
      _ppLogoLock = false;
    }

    // Inject fee badge next to each payment method label.
    const PAYMENT_FEES = {
      'stripe':                   '2.9% + $0.30',
      'ppcp-gateway':             '3.49% + $0.49',
      'stripe_klarna':            '5.99% + $0.30',
      'stripe_afterpay_clearpay': '6% + $0.30',
      'stripe_alipay':            '2.9% + $0.30',
      'stripe_wechat_pay':        '2.9% + $0.30',
    };

    function injectPaymentFees() {
      document.querySelectorAll('.wc-block-components-radio-control-accordion-option').forEach(option => {
        const radio = option.querySelector('input[type="radio"]');
        if (!radio) return;
        const fee = PAYMENT_FEES[radio.value];
        if (!fee) return;
        if (option.querySelector('.lls-payment-fee')) return;
        const content = option.querySelector('.wc-block-components-radio-control-accordion-content');
        if (!content) return;
        const badge = document.createElement('p');
        badge.className = 'lls-payment-fee';
        badge.textContent = 'Additional fee: ' + fee;
        content.prepend(badge);
      });
    }

    function relocateAll() {
      relocateOrderButton();
      relocateReturnToCart();
      relocatePayLaterMessage();
      removePaypalAccordionLabel();
      injectPaypalTitle();
      injectPaypalLogo();
      injectPaymentFees();
    }

    const _btnObserver = new MutationObserver(relocateAll);
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', () => {
        relocateAll();
        _btnObserver.observe(document.body, { childList: true, subtree: true });
      });
    } else {
      relocateAll();
      _btnObserver.observe(document.body, { childList: true, subtree: true });
    }
  }

  // ── PayPal button: show only when PayPal radio is selected on checkout ────────
  if (document.body.classList.contains('woocommerce-checkout')) {
    function getPaypalWrapper() {
      return document.querySelector('#ppc-button-ppcp-gateway')?.closest('.ppc-button-wrapper') || null;
    }

    function getActivePaymentMethod() {
      // Block checkout: read from wp.data store
      if (window.wp && window.wp.data) {
        try {
          const method = wp.data.select('wc/store/payment')?.getActivePaymentMethod?.();
          if (method) return method;
        } catch (e) {}
      }
      // Classic checkout fallback
      return document.querySelector('input[name="payment_method"]:checked')?.value || null;
    }

    function syncPaypalButton() {
      const wrapper = getPaypalWrapper();
      if (!wrapper) return;
      wrapper.classList.toggle('ppcp-checkout-paypal-button-hidden', getActivePaymentMethod() !== 'ppcp-gateway');
    }

    // Classic checkout: radio change
    document.addEventListener('change', e => {
      if (e.target.name === 'payment_method') syncPaypalButton();
    });

    // Block checkout: store change
    if (window.wp && window.wp.data) {
      wp.data.subscribe(syncPaypalButton);
    } else {
      document.addEventListener('DOMContentLoaded', () => {
        if (window.wp && window.wp.data) wp.data.subscribe(syncPaypalButton);
      });
    }

    // Classic checkout: after AJAX refresh
    if (typeof jQuery !== 'undefined') {
      jQuery(document.body).on('updated_checkout', () => setTimeout(syncPaypalButton, 150));
    }

    // Initial state — wait for PayPal SDK to render the button
    setTimeout(syncPaypalButton, 800);
  }

})();
