<?php defined( 'ABSPATH' ) || exit;
$user         = wp_get_current_user();
$first_name   = $user->first_name ?: $user->display_name;
$orders       = wc_get_orders( [ 'customer' => get_current_user_id(), 'limit' => 3, 'status' => [ 'completed', 'processing', 'on-hold' ] ] );
$total_orders = wc_get_customer_order_count( get_current_user_id() );
$member_since = date_i18n( 'F Y', strtotime( $user->user_registered ) );
$credits      = lls_get_credits();
$goal         = LLS_CREDITS_GOAL;
$progress_pct = min( 100, round( ( $credits / $goal ) * 100 ) );
$needed       = max( 0, $goal - $credits );
?>

<div class="lls-account-dashboard">

	<div class="lls-dash-hero">
		<div>
			<h1 class="lls-dash-welcome">Welcome back<?php echo $first_name ? ', ' . esc_html( $first_name ) : ''; ?>!</h1>
			<p class="lls-dash-sub">Member since <?php echo esc_html( $member_since ); ?></p>
		</div>
	</div>

	<!-- Credits widget -->
	<div class="lls-credits-widget">
		<div class="lls-credits-top">
			<div>
				<span class="lls-credits-label">Your Credits</span>
				<span class="lls-credits-num"><?php echo esc_html( number_format( $credits ) ); ?></span>
				<span class="lls-credits-goal-label">/ <?php echo esc_html( number_format( $goal ) ); ?> for a FREE pair of socks 🧦</span>
			</div>
			<?php if ( $needed > 0 ) : ?>
				<span class="lls-credits-needed"><?php echo esc_html( number_format( $needed ) ); ?> more credits to go!</span>
			<?php else : ?>
				<span class="lls-credits-ready">🎉 You've earned a free pair — <a href="mailto:<?php echo esc_attr( get_option('admin_email') ); ?>">contact us to redeem!</a></span>
			<?php endif; ?>
		</div>
		<div class="lls-credits-bar-track">
			<div class="lls-credits-bar-fill" style="width:<?php echo esc_attr( $progress_pct ); ?>%"></div>
		</div>
		<p class="lls-credits-hint">Earn $1 per pair purchased<br><span class="lls-credits-hint-sub">Reach 150 credits (15 pairs) and get your next pair FREE 🧦, or you can redeem $15 for the next purchase after reaching 150 credits</span></p>
	</div>

	<div class="lls-dash-stats">
		<div class="lls-dash-stat">
			<span class="lls-stat-num"><?php echo esc_html( $total_orders ); ?></span>
			<span class="lls-stat-label">Total Orders</span>
		</div>
		<div class="lls-dash-stat">
			<span class="lls-stat-num"><?php echo esc_html( count( lls_get_wishlist() ) ); ?></span>
			<span class="lls-stat-label">Saved Items</span>
		</div>
		<div class="lls-dash-stat">
			<span class="lls-stat-num">🧦</span>
			<span class="lls-stat-label">Lei Lei Member</span>
		</div>
	</div>

	<div class="lls-dash-actions">
		<a class="lls-dash-card" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">
			<span class="lls-dash-card-icon">📦</span>
			<span class="lls-dash-card-title">Purchase History</span>
			<span class="lls-dash-card-desc">View and track your orders</span>
		</a>
		<a class="lls-dash-card" href="<?php echo esc_url( wc_get_account_endpoint_url( 'saved-items' ) ); ?>">
			<span class="lls-dash-card-icon">🤍</span>
			<span class="lls-dash-card-title">Saved Items</span>
			<span class="lls-dash-card-desc">Your wishlist</span>
		</a>
		<a class="lls-dash-card" href="<?php echo esc_url( wc_get_account_endpoint_url( 'membership-benefits' ) ); ?>">
			<span class="lls-dash-card-icon">⭐</span>
			<span class="lls-dash-card-title">Membership Benefits</span>
			<span class="lls-dash-card-desc">See your perks</span>
		</a>
		<a class="lls-dash-card" href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>">
			<span class="lls-dash-card-icon">👤</span>
			<span class="lls-dash-card-title">Profile</span>
			<span class="lls-dash-card-desc">Manage your details</span>
		</a>
	</div>

	<?php if ( $orders ) : ?>
	<div class="lls-dash-recent">
		<h2 class="lls-dash-section-title">Recent Orders</h2>
		<table class="lls-orders-table">
			<thead>
				<tr>
					<th>Order</th>
					<th>Date</th>
					<th>Status</th>
					<th>Total</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
			<?php foreach ( $orders as $order ) : ?>
				<tr>
					<td>#<?php echo esc_html( $order->get_order_number() ); ?></td>
					<td><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></td>
					<td><span class="lls-order-status lls-status-<?php echo esc_attr( $order->get_status() ); ?>"><?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?></span></td>
					<td><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></td>
					<td><a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="lls-btn-small">View</a></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>" class="lls-dash-view-all">View all orders →</a>
	</div>
	<?php endif; ?>

</div>
