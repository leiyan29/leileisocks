<?php
defined( 'ABSPATH' ) || exit;
$user       = wp_get_current_user();
$first_name = get_user_meta( $user->ID, 'first_name', true );
$last_name  = get_user_meta( $user->ID, 'last_name', true );
$full_name  = trim( "$first_name $last_name" ) ?: $user->display_name;
$email      = $user->user_email;
$phone      = get_user_meta( $user->ID, 'billing_phone', true );
$nonce      = wp_create_nonce( 'lls_profile_nonce' );
?>

<div class="lls-profile-page">

	<h1 class="lls-profile-heading">Profile</h1>

	<?php wc_print_notices(); ?>

	<!-- ── Top row: Account Details + Login Method ── -->
	<div class="lls-profile-top">

		<!-- Account Details -->
		<div class="lls-profile-card">
			<h2 class="lls-profile-card-title">Account Details</h2>

			<!-- Name -->
			<div class="lls-profile-row" id="row-name">
				<div class="lls-profile-read">
					<span class="lls-profile-label">Name</span>
					<span class="lls-profile-value" id="val-name"><?php echo esc_html( $full_name ?: '—' ); ?></span>
					<button class="lls-profile-edit-btn" data-field="name">Edit</button>
				</div>
				<form class="lls-profile-form" id="form-name" style="display:none;">
					<input type="text" name="value" value="<?php echo esc_attr( $full_name ); ?>" placeholder="First Last" autocomplete="name" />
					<div class="lls-profile-form-actions">
						<button type="submit" class="lls-account-btn lls-btn-sm">Save</button>
						<button type="button" class="lls-profile-cancel-btn" data-field="name">Cancel</button>
					</div>
					<p class="lls-profile-form-error"></p>
				</form>
			</div>
			<hr class="lls-profile-divider">

			<!-- Email -->
			<div class="lls-profile-row" id="row-email">
				<div class="lls-profile-read">
					<span class="lls-profile-label">Email</span>
					<span class="lls-profile-value" id="val-email"><?php echo esc_html( $email ); ?></span>
					<button class="lls-profile-edit-btn" data-field="email">Edit</button>
				</div>
				<form class="lls-profile-form" id="form-email" style="display:none;">
					<input type="email" name="value" value="<?php echo esc_attr( $email ); ?>" placeholder="your@email.com" autocomplete="email" />
					<div class="lls-profile-form-actions">
						<button type="submit" class="lls-account-btn lls-btn-sm">Save</button>
						<button type="button" class="lls-profile-cancel-btn" data-field="email">Cancel</button>
					</div>
					<p class="lls-profile-form-error"></p>
				</form>
			</div>
			<hr class="lls-profile-divider">

			<!-- Phone -->
			<div class="lls-profile-row" id="row-phone">
				<div class="lls-profile-read">
					<span class="lls-profile-label">Phone</span>
					<span class="lls-profile-value" id="val-phone"><?php echo esc_html( $phone ?: '—' ); ?></span>
					<button class="lls-profile-edit-btn" data-field="phone">Edit</button>
				</div>
				<form class="lls-profile-form" id="form-phone" style="display:none;">
					<input type="tel" name="value" value="<?php echo esc_attr( $phone ); ?>" placeholder="+1 555 000 0000" autocomplete="tel" />
					<div class="lls-profile-form-actions">
						<button type="submit" class="lls-account-btn lls-btn-sm">Save</button>
						<button type="button" class="lls-profile-cancel-btn" data-field="phone">Cancel</button>
					</div>
					<p class="lls-profile-form-error"></p>
				</form>
			</div>
		</div>

		<!-- Login Method -->
		<div class="lls-profile-card">
			<h2 class="lls-profile-card-title">Login Method</h2>
			<p class="lls-profile-login-desc">
				Your account uses <strong>passwordless login</strong> — we send a 6-digit code to your email or phone each time you sign in. No password needed.
			</p>
			<div class="lls-profile-login-badge">
				<span class="lls-profile-login-icon">✉️</span>
				<div>
					<span class="lls-profile-login-label">One-Time Code</span>
					<span class="lls-profile-login-sub">Sent to your email or phone</span>
				</div>
			</div>
		</div>

	</div>

	<!-- ── Checkout Preferences ── -->
	<div class="lls-checkout-prefs">
		<h2 class="lls-prefs-heading">Checkout preferences</h2>

		<div class="lls-prefs-grid">

			<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) ); ?>" class="lls-pref-card">
				<h3 class="lls-pref-title">Shipping addresses</h3>
				<p class="lls-pref-desc">Manage your saved delivery addresses.</p>
				<span class="lls-pref-link">+ Manage addresses</span>
			</a>

			<?php
			$billing_address_1 = get_user_meta( $user->ID, 'billing_address_1', true );
			?>
			<div class="lls-pref-card">
				<h3 class="lls-pref-title">Billing address</h3>
				<?php if ( $billing_address_1 ) : ?>
					<p class="lls-pref-desc"><?php echo esc_html( $billing_address_1 ); ?></p>
					<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) . 'billing/' ); ?>" class="lls-pref-link">+ Edit billing address</a>
				<?php else : ?>
					<p class="lls-pref-desc">You have not set up this type of address yet.</p>
					<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) . 'billing/' ); ?>" class="lls-account-btn lls-btn-sm" style="margin-top:.75rem;display:inline-block;">Add Billing Address</a>
				<?php endif; ?>
			</div>

			<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'payment-methods' ) ); ?>" class="lls-pref-card">
				<h3 class="lls-pref-title">Payment methods</h3>
				<p class="lls-pref-desc">View and manage your saved payment methods.</p>
				<span class="lls-pref-link">+ Manage payment methods</span>
			</a>

		</div>
	</div>

</div>

<script>
(function () {
	var nonce   = <?php echo wp_json_encode( $nonce ); ?>;
	var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;

	document.querySelectorAll('.lls-profile-edit-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var field = btn.dataset.field;
			document.getElementById('row-' + field).querySelector('.lls-profile-read').style.display = 'none';
			document.getElementById('form-' + field).style.display = '';
			document.getElementById('form-' + field).querySelector('input').focus();
		});
	});

	document.querySelectorAll('.lls-profile-cancel-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var field = btn.dataset.field;
			document.getElementById('row-' + field).querySelector('.lls-profile-read').style.display = '';
			document.getElementById('form-' + field).style.display = 'none';
		});
	});

	document.querySelectorAll('.lls-profile-form').forEach(function (form) {
		var field = form.id.replace('form-', '');
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var input  = form.querySelector('input');
			var errEl  = form.querySelector('.lls-profile-form-error');
			var submit = form.querySelector('[type=submit]');
			errEl.textContent = '';
			submit.disabled = true;
			submit.textContent = 'Saving…';

			fetch(ajaxUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: 'action=lls_update_profile&nonce=' + nonce + '&field=' + field + '&value=' + encodeURIComponent(input.value.trim()),
			})
			.then(function (r) { return r.json(); })
			.then(function (res) {
				submit.disabled = false;
				submit.textContent = 'Save';
				if (res.success) {
					document.getElementById('val-' + field).textContent = res.data.value || input.value.trim();
					document.getElementById('row-' + field).querySelector('.lls-profile-read').style.display = '';
					form.style.display = 'none';
				} else {
					errEl.textContent = res.data.message || 'Something went wrong.';
				}
			});
		});
	});
})();
</script>
