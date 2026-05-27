<?php
/**
 * My Account - OTP Login / Registration
 */
defined( 'ABSPATH' ) || exit;
?>

<div class="lls-otp-wrapper">

	<h2 class="lls-otp-heading"><?php esc_html_e( 'Sign in or create an account', 'leileisocks' ); ?></h2>

	<!-- Login mode tabs -->
	<div class="lls-login-tabs">
		<button type="button" class="lls-login-tab" data-tab="password">Use Password</button>
		<button type="button" class="lls-login-tab active" data-tab="otp">Send One-Time Code</button>
	</div>

	<!-- Password tab -->
	<div class="lls-login-panel" id="lls-panel-password" style="display:none;">
		<form method="post" class="lls-password-form">
			<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
			<input type="hidden" name="redirect" value="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
			<div class="lls-otp-field">
				<input type="email" name="username" placeholder="Email address" autocomplete="email" required />
			</div>
			<div class="lls-otp-field">
				<input type="password" name="password" placeholder="Password" autocomplete="current-password" required />
			</div>
			<button type="submit" name="login" value="Login" class="lls-otp-btn">Login</button>
			<p class="lls-otp-forgot"><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>">Forgot your password?</a></p>
		</form>
	</div>

	<!-- OTP tab -->
	<div class="lls-login-panel" id="lls-panel-otp">

	<!-- Step 1: Enter email or phone -->
	<div class="lls-otp-step" id="lls-step-1">

		<p class="lls-otp-sub">Enter your email or phone number. We'll send you a verification code.</p>

		<div class="lls-otp-method-tabs">
			<button type="button" class="lls-method-tab active" data-method="email">Email</button>
			<button type="button" class="lls-method-tab" data-method="sms">Phone (SMS)</button>
		</div>

		<div class="lls-otp-field" id="lls-field-email">
			<input type="email" id="lls-email" autocomplete="email" placeholder="your@email.com" />
		</div>
		<div class="lls-otp-field" id="lls-field-sms" style="display:none;">
			<input type="tel" id="lls-phone" autocomplete="tel" placeholder="+1 555 000 0000" />
		</div>

		<button type="button" class="lls-otp-btn" id="lls-send-btn">Send Code</button>
		<p class="lls-otp-error" id="lls-step1-error"></p>

	</div>

	<!-- Step 2: Enter OTP -->
	<div class="lls-otp-step" id="lls-step-2" style="display:none;">
		<h2 class="lls-otp-heading">Enter your code</h2>
		<p class="lls-otp-sub" id="lls-step2-sub"></p>

		<div class="lls-otp-field lls-otp-code-field">
			<input type="text" id="lls-code" inputmode="numeric" pattern="[0-9]*" maxlength="6" autocomplete="one-time-code" placeholder="000000" />
		</div>

		<button type="button" class="lls-otp-btn" id="lls-verify-btn">Verify</button>
		<p class="lls-otp-error" id="lls-step2-error"></p>
		<p class="lls-otp-resend">Didn't receive it? <a href="#" id="lls-resend-link">Resend code</a></p>
	</div>

	<!-- Step 3: Complete registration (new users) -->
	<div class="lls-otp-step" id="lls-step-3" style="display:none;">
		<h2 class="lls-otp-heading">Create your account</h2>
		<p class="lls-otp-sub">Just a few details to finish setting up your account.</p>

		<div class="lls-otp-row">
			<div class="lls-otp-field">
				<input type="text" id="lls-first-name" autocomplete="given-name" placeholder="First name" />
			</div>
			<div class="lls-otp-field">
				<input type="text" id="lls-last-name" autocomplete="family-name" placeholder="Last name" />
			</div>
		</div>

		<!-- Only shown for SMS users who don't have an account yet -->
		<div class="lls-otp-field" id="lls-email-for-sms" style="display:none;">
			<input type="email" id="lls-reg-email" autocomplete="email" placeholder="Email address" />
		</div>

		<button type="button" class="lls-otp-btn" id="lls-register-btn">Create Account</button>
		<p class="lls-otp-error" id="lls-step3-error"></p>
	</div>

	</div><!-- /#lls-panel-otp -->

	<div class="lls-otp-divider"><span>or</span></div>

	<div class="lls-social-btns">
		<button type="button" class="lls-social-btn lls-social-google">
			<svg width="18" height="18" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.31-8.16 2.31-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
			Login with Google
		</button>
		<button type="button" class="lls-social-btn lls-social-facebook">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="#fff"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.97h-1.513c-1.491 0-1.956.93-1.956 1.886v2.268h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>
			Login with Facebook
		</button>
	</div>

</div>

<script>
(function () {
	var nonce      = <?php echo wp_json_encode( wp_create_nonce( 'lls_otp_nonce' ) ); ?>;
	var ajaxUrl    = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
	var method     = 'email';
	var identifier = '';

	// Method tabs
	document.querySelectorAll('.lls-method-tab').forEach(function (tab) {
		tab.addEventListener('click', function () {
			document.querySelectorAll('.lls-method-tab').forEach(function (t) { t.classList.remove('active'); });
			tab.classList.add('active');
			method = tab.dataset.method;
			document.getElementById('lls-field-email').style.display = method === 'email' ? '' : 'none';
			document.getElementById('lls-field-sms').style.display   = method === 'sms'   ? '' : 'none';
		});
	});

	function setError(id, msg) {
		var el = document.getElementById(id);
		if (el) el.textContent = msg;
	}

	function setLoading(btn, loading) {
		btn.disabled = loading;
		btn.textContent = loading ? 'Please wait…' : btn.dataset.label;
	}

	// Store original labels
	['lls-send-btn','lls-verify-btn','lls-register-btn'].forEach(function (id) {
		var el = document.getElementById(id);
		if (el) el.dataset.label = el.textContent;
	});

	function showStep(n) {
		document.querySelectorAll('.lls-otp-step').forEach(function (s) { s.style.display = 'none'; });
		var step = document.getElementById('lls-step-' + n);
		if (step) step.style.display = '';
	}

	function post(action, data, cb) {
		data.action = action;
		data.nonce  = nonce;
		var body = Object.keys(data).map(function (k) {
			return encodeURIComponent(k) + '=' + encodeURIComponent(data[k]);
		}).join('&');
		fetch(ajaxUrl, {
			method: 'POST',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: body,
		})
		.then(function (r) { return r.json(); })
		.then(cb)
		.catch(function () { cb({ success: false, data: { message: 'Network error. Please try again.' } }); });
	}

	// Send OTP
	document.getElementById('lls-send-btn').addEventListener('click', function () {
		setError('lls-step1-error', '');
		identifier = method === 'email'
			? document.getElementById('lls-email').value.trim()
			: document.getElementById('lls-phone').value.trim();
		if (!identifier) { setError('lls-step1-error', 'Please enter your ' + (method === 'email' ? 'email address' : 'phone number') + '.'); return; }
		var btn = this;
		setLoading(btn, true);
		post('lls_send_otp', { identifier: identifier, method: method }, function (res) {
			setLoading(btn, false);
			if (res.success) {
				document.getElementById('lls-step2-sub').textContent =
					'We sent a 6-digit code to ' + identifier + '. It expires in 10 minutes.';
				showStep(2);
			} else {
				setError('lls-step1-error', res.data.message);
			}
		});
	});

	// Resend
	document.getElementById('lls-resend-link').addEventListener('click', function (e) {
		e.preventDefault();
		setError('lls-step2-error', '');
		post('lls_send_otp', { identifier: identifier, method: method }, function (res) {
			setError('lls-step2-error', res.success ? 'Code resent!' : res.data.message);
		});
	});

	// Verify OTP
	document.getElementById('lls-verify-btn').addEventListener('click', function () {
		setError('lls-step2-error', '');
		var code = document.getElementById('lls-code').value.trim();
		if (code.length !== 6) { setError('lls-step2-error', 'Please enter the 6-digit code.'); return; }
		var btn = this;
		setLoading(btn, true);
		post('lls_verify_otp', { identifier: identifier, method: method, code: code }, function (res) {
			setLoading(btn, false);
			if (!res.success) { setError('lls-step2-error', res.data.message); return; }
			if (res.data.step === 'register') {
				document.getElementById('lls-email-for-sms').style.display = method === 'sms' ? '' : 'none';
				showStep(3);
			} else if (res.data.step === 'done') {
				window.location.href = res.data.redirect;
			}
		});
	});

	// Complete registration
	document.getElementById('lls-register-btn').addEventListener('click', function () {
		setError('lls-step3-error', '');
		var firstName = document.getElementById('lls-first-name').value.trim();
		var lastName  = document.getElementById('lls-last-name').value.trim();
		var regEmail  = document.getElementById('lls-reg-email').value.trim();
		if (!firstName) { setError('lls-step3-error', 'Please enter your first name.'); return; }
		var btn = this;
		setLoading(btn, true);
		post('lls_verify_otp', {
			identifier: identifier, method: method, code: 'REGISTERED',
			first_name: firstName, last_name: lastName, email: regEmail, finalize: '1',
		}, function (res) {
			setLoading(btn, false);
			if (!res.success) { setError('lls-step3-error', res.data.message); return; }
			if (res.data.step === 'done') window.location.href = res.data.redirect;
		});
	});

	// Allow Enter key
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Enter') return;
		var active = document.querySelector('.lls-otp-step:not([style*="display: none"]):not([style*="display:none"])');
		if (!active) return;
		var btn = active.querySelector('.lls-otp-btn');
		if (btn) btn.click();
	});
})();

// Login tabs
document.querySelectorAll('.lls-login-tab').forEach(function(tab) {
	tab.addEventListener('click', function() {
		document.querySelectorAll('.lls-login-tab').forEach(function(t) { t.classList.remove('active'); });
		document.querySelectorAll('.lls-login-panel').forEach(function(p) { p.style.display = 'none'; });
		tab.classList.add('active');
		document.getElementById('lls-panel-' + tab.dataset.tab).style.display = '';
	});
});
</script>
