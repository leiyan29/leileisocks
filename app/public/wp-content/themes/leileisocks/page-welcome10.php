<?php
/*
 * Template Name: Welcome10 Offer
 */
defined( 'ABSPATH' ) || exit;
get_header();
$shop_url = class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' );
?>

<main class="w10-page">

  <div class="w10-hero">
    <p class="w10-eyebrow">Limited Time Offer</p>
    <div class="w10-badge">10% OFF</div>
    <h1 class="w10-title">Your First Pair</h1>
    <p class="w10-sub">Welcome to Lei Lei Socks — here's a little gift to get you started.</p>
  </div>

  <div class="w10-card-wrap">

    <!-- Step 1: registration form -->
    <div class="w10-register-card" id="w10-register">
      <p class="w10-code-label">Get your discount code</p>
      <p class="w10-register-hint">Enter your email or phone number and we'll generate a code just for you.</p>
      <div class="w10-form-row">
        <input class="w10-input" id="w10-contact" type="text" placeholder="Email or phone number" autocomplete="email" />
        <button class="w10-submit-btn" id="w10-submit">
          <span id="w10-submit-label">Get Code</span>
          <svg id="w10-spinner" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18" style="display:none;animation:w10spin 0.7s linear infinite"><circle cx="12" cy="12" r="9" stroke-opacity=".25"/><path d="M12 3a9 9 0 0 1 9 9" stroke-opacity="1"/></svg>
        </button>
      </div>
      <p class="w10-form-error" id="w10-error" style="display:none;"></p>
    </div>

    <!-- Step 2: personalised code (hidden until generated) -->
    <div class="w10-code-card" id="w10-result" style="display:none;">
      <p class="w10-code-label">Your discount code</p>
      <div class="w10-code-row">
        <span class="w10-code" id="w10-code"></span>
        <button class="w10-copy-btn" id="w10-copy" aria-label="Copy code">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          <span id="w10-copy-label">Copy</span>
        </button>
      </div>
      <p class="w10-code-hint">Tap <strong>Copy</strong>, then paste it at checkout.</p>
    </div>

    <div class="w10-steps">
      <h2 class="w10-steps-title">How to use it</h2>
      <ol class="w10-step-list">
        <li>
          <span class="w10-step-num">1</span>
          <div>
            <strong>Browse the collection</strong>
            <p>Pick any pair of socks you love.</p>
          </div>
        </li>
        <li>
          <span class="w10-step-num">2</span>
          <div>
            <strong>Add to cart</strong>
            <p>Select your size and add your favourites.</p>
          </div>
        </li>
        <li>
          <span class="w10-step-num">3</span>
          <div>
            <strong>Enter your code at checkout</strong>
            <p>Paste it in the discount field — 10% comes right off.</p>
          </div>
        </li>
      </ol>
    </div>

    <div class="w10-terms">
      <h3 class="w10-terms-title">Terms &amp; conditions</h3>
      <ul class="w10-terms-list">
        <li>New customers only — one use per account.</li>
        <li>10% off the order subtotal.</li>
        <li>Can be combined with other promotions.</li>
        <li>Valid on all products in the shop.</li>
        <li>Starting from one pair purchased.</li>
        <li>Code expires 30 days after generation.</li>
      </ul>
    </div>

    <div class="w10-cta">
      <a href="<?php echo esc_url( $shop_url ); ?>" class="btn btn-primary w10-shop-btn">Browse Socks</a>
      <p class="w10-cta-note">Free standard shipping from $50 CAD</p>
    </div>

  </div>

</main>

<style>
.w10-page { max-width: 680px; margin: 0 auto; padding: 60px 24px 100px; }

/* Hero */
.w10-hero { text-align: center; margin-bottom: 48px; }
.w10-eyebrow { font-size: 0.72rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--c-primary); margin: 0 0 16px; }
.w10-badge { display: inline-block; font-family: var(--font-head); font-size: 3.6rem; font-weight: 900; color: var(--c-primary); line-height: 1; margin-bottom: 8px; }
.w10-title { font-family: var(--font-head); font-size: 2rem; font-weight: 900; color: var(--c-dark); margin: 0 0 14px; }
.w10-sub { color: #666; font-size: 1rem; margin: 0; }

/* Register card */
.w10-register-card { background: var(--c-primary); color: #fff; border-radius: 16px; padding: 32px 28px; text-align: center; margin-bottom: 32px; }
.w10-register-hint { font-size: 1rem; color: rgba(255,255,255,.75); margin: 0 0 24px; }
.w10-form-row { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
.w10-input { flex: 1 1 240px; max-width: 340px; padding: 12px 16px; border-radius: 0; border: none; font-size: 1rem; color: var(--c-dark); outline: none; }
.w10-input:focus { box-shadow: 0 0 0 3px rgba(255,255,255,.4); }
.w10-submit-btn { display: flex; align-items: center; gap: 8px; padding: 12px 24px; background: #fff; color: var(--c-primary); border: none; border-radius: 0; font-size: 1rem; font-weight: 700; cursor: pointer; transition: opacity .15s; }
.w10-submit-btn:hover { opacity: .85; }
.w10-submit-btn:disabled { opacity: .6; cursor: not-allowed; }
.w10-form-error { color: rgba(255,255,255,.9); font-size: 0.9rem; margin: 12px 0 0; background: rgba(0,0,0,.2); border-radius: 8px; padding: 8px 14px; }
@keyframes w10spin { to { transform: rotate(360deg); } }

/* Code card */
.w10-code-card { background: var(--c-primary); color: #fff; border-radius: 16px; padding: 32px 28px; text-align: center; margin-bottom: 32px; }
.w10-code-label { font-size: 1rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: rgba(255,255,255,.55); margin: 0 0 14px; }
.w10-code-row { display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 12px; flex-wrap: wrap; }
.w10-code { font-family: var(--font-head); font-size: 1.9rem; font-weight: 900; letter-spacing: .06em; color: #fff; word-break: break-all; }
.w10-copy-btn { display: flex; align-items: center; gap: 6px; padding: 8px 16px; background: rgba(255,255,255,.1); border: 1.5px solid rgba(255,255,255,.25); border-radius: 8px; color: #fff; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: background .15s, border-color .15s; white-space: nowrap; }
.w10-copy-btn:hover { background: rgba(255,255,255,.18); border-color: rgba(255,255,255,.45); }
.w10-copy-btn.copied { background: rgba(255,255,255,.25); border-color: #fff; }
.w10-code-hint { font-size: 1rem; color: rgba(255,255,255,.55); margin: 0; }

/* Steps */
.w10-steps { margin-bottom: 36px; }
.w10-steps-title { font-family: var(--font-head); font-size: 1.1rem; font-weight: 900; color: var(--c-dark); margin: 0 0 20px; }
.w10-step-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 18px; }
.w10-step-list li { display: flex; align-items: flex-start; gap: 16px; }
.w10-step-num { flex-shrink: 0; width: 32px; height: 32px; border-radius: 50%; background: var(--c-primary); color: #fff; font-weight: 900; font-size: 0.85rem; display: flex; align-items: center; justify-content: center; margin-top: 1px; }
.w10-step-list li div { padding-top: 4px; }
.w10-step-list li strong { display: block; font-size: 0.95rem; color: var(--c-dark); margin-bottom: 2px; }
.w10-step-list li p { font-size: 0.85rem; color: #666; margin: 0; }

/* Terms */
.w10-terms { background: #f7f7f7; border-radius: 12px; padding: 24px 28px; margin-bottom: 40px; }
.w10-terms-title { font-size: 0.78rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #999; margin: 0 0 12px; }
.w10-terms-list { margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px; list-style: none; }
.w10-terms-list li { font-size: 0.85rem; color: #666; display: flex; align-items: baseline; gap: 8px; }
.w10-terms-list li::before { content: '♥'; color: var(--c-primary); font-size: 0.6rem; flex-shrink: 0; position: relative; top: -1px; }

/* CTA */
.w10-cta { text-align: center; }
.w10-shop-btn { font-size: 1rem; padding: 14px 36px; font-weight: 900; }
.w10-cta-note { font-size: 0.8rem; color: #999; margin: 14px 0 0; }
</style>

<script>
(function () {
  var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
  var nonce   = <?php echo wp_json_encode( wp_create_nonce( 'lls_welcome_nonce' ) ); ?>;

  var registerCard = document.getElementById('w10-register');
  var resultCard   = document.getElementById('w10-result');
  var contactInput = document.getElementById('w10-contact');
  var submitBtn    = document.getElementById('w10-submit');
  var submitLabel  = document.getElementById('w10-submit-label');
  var spinner      = document.getElementById('w10-spinner');
  var errorBox     = document.getElementById('w10-error');
  var codeEl       = document.getElementById('w10-code');
  var copyBtn      = document.getElementById('w10-copy');
  var copyLabel    = document.getElementById('w10-copy-label');

  function setLoading(on) {
    submitBtn.disabled   = on;
    spinner.style.display = on ? 'inline-block' : 'none';
    submitLabel.textContent = on ? '' : 'Get Code';
  }

  function showError(msg) {
    errorBox.textContent    = msg;
    errorBox.style.display  = 'block';
  }

  function showCode(code) {
    codeEl.textContent       = code;
    registerCard.style.display = 'none';
    resultCard.style.display   = 'block';
  }

  submitBtn.addEventListener('click', function () {
    var contact = contactInput.value.trim();
    if (!contact) { showError('Please enter your email or phone number.'); return; }
    errorBox.style.display = 'none';
    setLoading(true);

    var body = new URLSearchParams();
    body.append('action',  'lls_create_welcome_coupon');
    body.append('nonce',   nonce);
    body.append('contact', contact);

    fetch(ajaxUrl, { method: 'POST', body: body })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        setLoading(false);
        if (data.success) { showCode(data.data.code); }
        else { showError(data.data || 'Something went wrong. Please try again.'); }
      })
      .catch(function () {
        setLoading(false);
        showError('Connection error. Please try again.');
      });
  });

  contactInput.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') submitBtn.click();
  });

  copyBtn.addEventListener('click', function () {
    var code = codeEl.textContent;
    function onCopied() {
      copyBtn.classList.add('copied');
      copyLabel.textContent = 'Copied!';
      setTimeout(function () {
        copyBtn.classList.remove('copied');
        copyLabel.textContent = 'Copy';
      }, 2500);
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(code).then(onCopied).catch(fallback);
    } else {
      fallback();
    }
    function fallback() {
      var ta = document.createElement('textarea');
      ta.value = code;
      ta.style.cssText = 'position:fixed;top:0;left:0;opacity:0;';
      document.body.appendChild(ta);
      ta.focus();
      ta.select();
      try { document.execCommand('copy'); onCopied(); } catch(e) {}
      document.body.removeChild(ta);
    }
  });
}());
</script>

<?php get_footer(); ?>
