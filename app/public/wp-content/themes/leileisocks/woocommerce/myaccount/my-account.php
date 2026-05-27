<?php defined( 'ABSPATH' ) || exit; ?>

<?php do_action( 'woocommerce_account_navigation' ); ?>
<?php do_action( 'woocommerce_account_content' ); ?>

<div class="lls-account-logout">
	<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'customer-logout' ) ); ?>" class="lls-logout-btn">
		Log Out
	</a>
</div>
