<?php defined( 'ABSPATH' ) || exit;
$user         = wp_get_current_user();
$first_name   = $user->first_name ?: 'Member';
$credits      = lls_get_credits();
$goal         = LLS_CREDITS_GOAL;
$progress_pct = min( 100, round( ( $credits / $goal ) * 100 ) );
$needed       = max( 0, $goal - $credits );
$perks = [
	[ '🚚', 'Free Shipping on Orders Over $50',  'No minimums drama. Hit $50 and shipping is on us, every time.' ],
	[ '🎨', 'Early Access to New Designs',        'Be the first to shop our limited-edition drops before they sell out.' ],
	[ '💜', 'Exclusive Member Discounts',         'Special offers and promos reserved just for our Lei Lei community.' ],
	[ '🔄', 'Easy Exchanges & Returns',           'Changed your mind? Simple, hassle-free exchanges and returns.' ],
	[ '🎁', 'Birthday Surprise',                  "We'll send something special your way on your birthday." ],
	[ '🧦', 'Members-Only Collections',           "Unique colourways and collabs you won't find anywhere else." ],
];
?>

<div class="lls-benefits-page">

	<div class="lls-benefits-hero">
		<div class="lls-benefits-hero-badge">Lei Lei Member</div>
		<h1 class="lls-benefits-heading">Welcome back, <?php echo esc_html( $first_name ); ?>!</h1>
		<p class="lls-benefits-sub">You've got plenty of perks. Here's everything that comes with being part of the Lei Lei Socks community.</p>
	</div>

	<!-- Credits tracker -->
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

	<div class="lls-benefits-grid">
		<?php foreach ( $perks as $perk ) : ?>
		<div class="lls-benefit-card">
			<div class="lls-benefit-icon"><?php echo esc_html( $perk[0] ); ?></div>
			<h3 class="lls-benefit-title"><?php echo esc_html( $perk[1] ); ?></h3>
			<p class="lls-benefit-desc"><?php echo esc_html( $perk[2] ); ?></p>
		</div>
		<?php endforeach; ?>
	</div>

	<div class="lls-benefits-cta">
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="lls-account-btn">Shop Now</a>
	</div>

</div>
