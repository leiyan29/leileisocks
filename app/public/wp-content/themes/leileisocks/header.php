<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Mobile Menu Overlay -->
<nav class="mobile-menu" id="mobileMenu" aria-label="Mobile navigation">
	<button class="mobile-menu-close" id="mobileMenuClose" aria-label="Close menu">
		<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
			<line x1="18" y1="6" x2="6" y2="18"></line>
			<line x1="6" y1="6" x2="18" y2="18"></line>
		</svg>
	</button>
	<ul>
		<li><a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' ) ); ?>">Socks</a></li>
		<li><a href="<?php echo esc_url( home_url( '/accessories' ) ); ?>">Accessories</a></li>
		<li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About Us</a></li>
		<li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>">Blog</a></li>
		<li><a href="<?php echo esc_url( home_url( '/custom' ) ); ?>" class="mobile-cta">Order Custom Socks</a></li>
	</ul>
</nav>
<div class="mobile-overlay" id="mobileOverlay"></div>

<!-- Site Header -->
<header class="site-header" id="siteHeader">
	<div class="container">
		<div class="header-inner">

			<!-- Logo -->
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="Lei Lei Socks — Home">
				<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/logo.svg" alt="Lei Lei Socks" class="site-logo-img">
			</a>

			<!-- Primary Navigation -->
			<nav class="main-nav" aria-label="Primary navigation">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( [
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'nav-list',
					] );
				} else {
					?>
					<ul class="nav-list">
						<li><a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' ) ); ?>">Socks</a></li>
						<li><a href="<?php echo esc_url( home_url( '/accessories' ) ); ?>">Accessories</a></li>
										<li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About Us</a></li>
						<li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>">Blog</a></li>
					</ul>
					<?php
				}
				?>
			</nav>

			<!-- Header Actions -->
			<div class="header-actions">
				<!-- Search -->
				<button class="header-icon-btn" id="searchToggle" aria-label="Search">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="11" cy="11" r="8"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
				</button>

				<!-- Wishlist -->
				<a href="<?php echo esc_url( home_url( '/wishlist' ) ); ?>" class="header-icon-btn header-fav-btn" id="header-wishlist-btn" aria-label="Wishlist">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
					</svg>
					<span class="header-fav-badge" id="header-fav-badge" style="display:none;">0</span>
				</a>

				<!-- Cart -->
				<a href="<?php echo class_exists( 'WooCommerce' ) ? esc_url( wc_get_cart_url() ) : esc_url( home_url( '/cart' ) ); ?>" class="header-icon-btn cart-btn" aria-label="Cart">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
						<line x1="3" y1="6" x2="21" y2="6"></line>
						<path d="M16 10a4 4 0 0 1-8 0"></path>
					</svg>
					<?php $lls_cart_count = class_exists( 'WooCommerce' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
					<span class="cart-count"<?php echo $lls_cart_count > 0 ? '' : ' style="display:none;"'; ?>><?php echo $lls_cart_count; ?></span>
				</a>

				<!-- Account -->
				<a href="<?php echo class_exists( 'WooCommerce' ) ? esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ) : esc_url( home_url( '/account' ) ); ?>" class="header-icon-btn" aria-label="Account">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
						<circle cx="12" cy="7" r="4"></circle>
					</svg>
				</a>

				<!-- Language -->
				<button class="lang-switcher" aria-label="Language">EN | $ CAD</button>

				<!-- Mobile Toggle -->
				<button class="mobile-toggle" id="mobileToggle" aria-label="Open menu" aria-expanded="false">
					<span></span>
					<span></span>
					<span></span>
				</button>
			</div>

		</div>
	</div>

	<!-- Search Bar -->
	<div class="search-bar" id="searchBar">
		<div class="container">
			<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="search" name="s" placeholder="Search for socks..." value="<?php echo get_search_query(); ?>" autocomplete="off">
				<button type="submit" aria-label="Submit search">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
						<circle cx="11" cy="11" r="8"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
				</button>
				<button type="button" class="search-close" id="searchClose" aria-label="Close search">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
						<line x1="18" y1="6" x2="6" y2="18"></line>
						<line x1="6" y1="6" x2="18" y2="18"></line>
					</svg>
				</button>
			</form>
		</div>
	</div>
</header>
