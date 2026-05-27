<?php
defined( 'ABSPATH' ) || exit;

// ─── Theme Setup ────────────────────────────────────────────────────────────
function leileisocks_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'gallery', 'caption', 'navigation-widgets' ] );
	add_theme_support( 'custom-logo', [
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	] );

	// WooCommerce support
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Force WooCommerce to use PHP templates instead of block templates
	// so our header.php is always rendered on product pages.
	add_filter( 'woocommerce_has_block_template', '__return_false' );

	register_nav_menus( [
		'primary' => __( 'Primary Navigation', 'leileisocks' ),
		'footer'  => __( 'Footer Navigation', 'leileisocks' ),
	] );
}
add_action( 'after_setup_theme', 'leileisocks_setup' );

// ─── Enqueue Assets ─────────────────────────────────────────────────────────
function leileisocks_assets() {
	wp_enqueue_style(
		'leileisocks-fonts',
		'https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,800&display=swap',
		[],
		null
	);

	wp_enqueue_style(
		'leileisocks-main',
		get_template_directory_uri() . '/assets/css/theme.css',
		[ 'leileisocks-fonts' ],
		'3.94.0'
	);

	wp_enqueue_script(
		'leileisocks-js',
		get_template_directory_uri() . '/assets/js/theme.js',
		[],
		'3.93.0',
		true
	);

	wp_localize_script( 'leileisocks-js', 'llsData', [
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'leileisocks_nonce' ),
		'siteUrl' => get_site_url(),
	] );
}
add_action( 'wp_enqueue_scripts', 'leileisocks_assets' );

// ─── Static Demo Products (fallback when WooCommerce not installed) ─────────
function leileisocks_demo_products() {
	$img = get_template_directory_uri() . '/assets/images/products/';
	return [
		[
			'name'  => 'Bagel Socks',
			'price' => '$11.99',
			'img'   => $img . 'bagel/1.png',
			'img2'  => $img . 'bagel/2.png',
			'badge' => '',
			'link'  => '#',
		],
		[
			'name'  => 'Dragon Socks',
			'price' => '$11.99',
			'img'   => $img . 'dragon/1.png',
			'img2'  => $img . 'dragon/2.png',
			'badge' => 'New',
			'link'  => '#',
		],
		[
			'name'  => 'Hydroplane Socks',
			'price' => '$11.99',
			'img'   => $img . 'hydroplane/1.png',
			'img2'  => $img . 'hydroplane/2.png',
			'badge' => '',
			'link'  => '#',
		],
		[
			'name'  => 'Bear Socks',
			'price' => '$11.99',
			'img'   => $img . 'bear/1.png',
			'img2'  => $img . 'bear/2.png',
			'badge' => 'Bestseller',
			'link'  => '#',
		],
		[
			'name'  => 'Goose Socks',
			'price' => '$11.99',
			'img'   => $img . 'goose/1.png',
			'img2'  => $img . 'goose/2.png',
			'badge' => '',
			'link'  => '#',
		],
		[
			'name'  => 'Koi Socks',
			'price' => '$11.99',
			'img'   => $img . 'koi/1.png',
			'img2'  => $img . 'koi/2.png',
			'badge' => 'New',
			'link'  => '#',
		],
	];
}

// ─── Custom Excerpt Length ───────────────────────────────────────────────────
add_filter( 'excerpt_length', fn() => 20 );

// ─── BC Tax Setup: GST 5% + PST 7% ─────────────────────────────────────────
// Configures WooCommerce's native tax engine with BC rates on first load.
// Works with both classic shortcode cart and the block-based cart.
function leileisocks_setup_bc_taxes() {
	if ( ! function_exists( 'WC' ) ) return;
	global $wpdb;

	$table = $wpdb->prefix . 'woocommerce_tax_rates';

	// Run once: skip if our GST rate is already in the DB.
	$already = $wpdb->get_var( $wpdb->prepare(
		"SELECT COUNT(*) FROM {$table} WHERE tax_rate_name = %s AND tax_rate_country = %s AND tax_rate_state = %s",
		'GST - BC', 'CA', 'BC'
	) );
	if ( $already ) return;

	// ── WooCommerce settings ──────────────────────────────────────────────────
	update_option( 'woocommerce_calc_taxes',          'yes'       );
	update_option( 'woocommerce_prices_include_tax',  'no'        );
	update_option( 'woocommerce_tax_based_on',        'base'      ); // use shop location
	update_option( 'woocommerce_default_country',     'CA:BC'     );
	update_option( 'woocommerce_tax_display_cart',    'excl'      ); // show prices excl. tax
	update_option( 'woocommerce_tax_total_display',   'itemized'  ); // show each rate separately

	// ── GST 5% (applies to shipping) ─────────────────────────────────────────
	$wpdb->insert( $table, [
		'tax_rate_country'  => 'CA',
		'tax_rate_state'    => 'BC',
		'tax_rate'          => '5.0000',
		'tax_rate_name'     => 'GST - BC',
		'tax_rate_priority' => 1,
		'tax_rate_compound' => 0,
		'tax_rate_shipping' => 1,
		'tax_rate_order'    => 1,
		'tax_rate_class'    => '',
	] );

	// ── PST 7% (does NOT apply to shipping in BC) ─────────────────────────────
	$wpdb->insert( $table, [
		'tax_rate_country'  => 'CA',
		'tax_rate_state'    => 'BC',
		'tax_rate'          => '7.0000',
		'tax_rate_name'     => 'PST - BC',
		'tax_rate_priority' => 2,
		'tax_rate_compound' => 0,
		'tax_rate_shipping' => 0,
		'tax_rate_order'    => 2,
		'tax_rate_class'    => '',
	] );

	// Clear WooCommerce's tax-rate cache so the new rates are picked up immediately.
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_wc_tax%' OR option_name LIKE '_transient_timeout_wc_tax%'" );
}
add_action( 'init', 'leileisocks_setup_bc_taxes', 20 );

// ─── Bulk Discount: 6–9 pairs → 5% off | 10+ pairs → 8% off ─────────────────
function leileisocks_sixpack_discount( $cart ) {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;

	$qty = $cart->get_cart_contents_count();

	if ( $qty >= 10 ) {
		$rate  = 0.08;
		$label = __( 'Bulk Discount: 8% off (10+ pairs)', 'leileisocks' );
	} elseif ( $qty >= 6 ) {
		$rate  = 0.05;
		$label = __( 'Bulk Discount: 5% off (6+ pairs)', 'leileisocks' );
	} else {
		return;
	}

	$cart->add_fee( $label, $cart->get_subtotal() * -$rate, true );
}
add_action( 'woocommerce_cart_calculate_fees', 'leileisocks_sixpack_discount' );

// Rendered in wp_footer so it works for both the classic shortcode cart and the
// block-based cart (which ignores woocommerce_before_cart). JavaScript moves the
// element before the cart block and toggles it reactively via wp.data.
function leileisocks_sixpack_banner() {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) return;
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) return;

	$qty = WC()->cart->get_cart_contents_count();

	if ( $qty >= 10 ) {
		$msg = esc_html__( "You're buying 10+ pairs — a 8% discount has been applied to your order. Thank you for buying Lei Lei Socks!", 'leileisocks' );
	} elseif ( $qty >= 6 ) {
		$msg = esc_html__( "You're buying 6+ pairs — a 5% discount has been applied to your order. Thank you for buying Lei Lei Socks!", 'leileisocks' );
	} else {
		$msg = esc_html__( "If you're buying 6+ pairs, a 5% discount will be applied to your order. Thank you for staying with Lei Lei Socks!", 'leileisocks' );
	}
	?>
	<div class="lls-sixpack-banner" id="llsSixpackBanner" style="display:<?php echo $qty > 0 ? 'flex' : 'none'; ?>"
		data-msg-default="<?php esc_attr_e( "If you're buying 6+ pairs, a 5% discount will be applied to your order. Thank you for staying with Lei Lei Socks!", 'leileisocks' ); ?>"
		data-msg6="<?php esc_attr_e( "You're buying 6+ pairs — a 5% discount has been applied to your order. Thank you for buying Lei Lei Socks!", 'leileisocks' ); ?>"
		data-msg10="<?php esc_attr_e( "You're buying 10+ pairs — a 8% discount has been applied to your order. Thank you for buying Lei Lei Socks!", 'leileisocks' ); ?>">
		<span class="lls-sixpack-icon">🎉</span>
		<p id="llsSixpackMsg"><?php echo $msg; ?></p>
	</div>
	<script>
	(function () {
		var b = document.getElementById('llsSixpackBanner');
		if (!b) return;
		var msg = document.getElementById('llsSixpackMsg');

		function place() {
			var target = document.querySelector('.wp-block-woocommerce-cart')
			          || document.querySelector('.woocommerce');
			if (target && b.parentNode !== target.parentNode) {
				target.parentNode.insertBefore(b, target);
			}
		}

		function update(count) {
			if (count <= 0) { b.style.display = 'none'; return; }
			b.style.display = 'flex';
			if (!msg) return;
			if (count >= 10)     msg.textContent = b.dataset.msg10;
			else if (count >= 6) msg.textContent = b.dataset.msg6;
			else                 msg.textContent = b.dataset.msgDefault;
		}

		function getCount() {
			if (!window.wp || !window.wp.data) return -1;
			var store = wp.data.select('wc/store/cart');
			if (!store) return -1;
			var data = store.getCartData ? store.getCartData() : null;
			if (!data) return -1;
			if (typeof data.items_count === 'number') return data.items_count;
			if (typeof data.itemsCount  === 'number') return data.itemsCount;
			if (data.items) {
				var c = 0;
				for (var i = 0; i < data.items.length; i++) c += parseInt(data.items[i].quantity || 0, 10);
				return c;
			}
			return -1;
		}

		function refresh() {
			try {
				var count = getCount();
				if (count >= 0) { update(count); place(); }
			} catch(e) {}
		}

		var _bt = null;
		function debouncedRefresh() { clearTimeout(_bt); _bt = setTimeout(refresh, 300); }

		if (window.wp && window.wp.data) { wp.data.subscribe(debouncedRefresh); }

		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', function() { refresh(); setInterval(refresh, 1000); });
		} else { refresh(); setInterval(refresh, 1000); }
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'leileisocks_sixpack_banner' );

// ─── Force subtotal row in block cart when WC hides it (no fees/discount/shipping) ─
function leileisocks_cart_subtotal_force() {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) return;
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) return;

	$incl_tax   = get_option( 'woocommerce_tax_display_cart' ) === 'incl';
	$subtotal   = $incl_tax
		? WC()->cart->get_subtotal() + WC()->cart->get_subtotal_tax()
		: WC()->cart->get_subtotal();
	$formatted  = wc_price( $subtotal );
	$qty        = WC()->cart->get_cart_contents_count();
	$initial    = ( $qty > 0 && $qty < 6 ) ? '' : 'none';
	$incl_js    = $incl_tax ? 'true' : 'false';
	?>
	<div id="lls-subtotal-row" style="display:<?php echo $initial; ?>" class="wc-block-components-totals-wrapper">
		<div class="wc-block-components-totals-item wc-block-components-totals-subtotal">
			<span class="wc-block-components-totals-item__label"><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></span>
			<div class="wc-block-components-totals-item__value">
				<span class="wc-block-components-formatted-money-amount wc-block-components-totals-item__value-money-amount">
					<span id="lls-subtotal-amount"><?php echo $formatted; ?></span>
				</span>
			</div>
		</div>
	</div>
	<script>
	(function () {
		var row   = document.getElementById( 'lls-subtotal-row' );
		var amtEl = document.getElementById( 'lls-subtotal-amount' );
		if ( ! row ) return;

		function fmt( amount, t ) {
			var minor = parseInt( t.currency_minor_unit || 2, 10 );
			var val   = ( amount / Math.pow( 10, minor ) ).toFixed( minor );
			var dec   = t.currency_decimal_separator  || '.';
			var thou  = t.currency_thousand_separator || ',';
			var parts = val.split( '.' );
			parts[0]  = parts[0].replace( /\B(?=(\d{3})+(?!\d))/g, thou );
			return ( t.currency_prefix || '' ) + parts.join( dec ) + ( t.currency_suffix || '' );
		}

		function place() {
			var wrapper = document.querySelector( '.wp-block-woocommerce-cart-order-summary-subtotal-block' );
			if ( wrapper && wrapper.parentNode && row.parentNode !== wrapper.parentNode ) {
				wrapper.parentNode.insertBefore( row, wrapper );
			}
		}

		function applyCart( cart ) {
			var count = cart ? ( cart.items_count || 0 ) : 0;
			var tot   = cart ? ( cart.totals || null ) : null;

			/* Show only for 1–5 pairs */
			if ( count <= 0 || count >= 6 ) {
				row.style.display = 'none';
				return;
			}

			/* Amount before GST/PST: total_items is pre-tax subtotal in minor units */
			if ( amtEl && tot && tot.total_items ) {
				var amount = parseInt( tot.total_items, 10 );
				if ( <?php echo $incl_js; ?> ) amount += parseInt( tot.total_items_tax || '0', 10 );
				amtEl.textContent = fmt( amount, tot );
			}

			row.style.display = '';
			place();
		}

		function getCartStoreData() {
			if (!window.wp || !window.wp.data) return null;
			var store = wp.data.select('wc/store/cart');
			if (!store) return null;
			return store.getCartData ? store.getCartData() : null;
		}

		function refresh() {
			try {
				var data  = getCartStoreData();
				if (!data) return;
				var count = 0;
				if (typeof data.items_count === 'number') count = data.items_count;
				else if (typeof data.itemsCount === 'number') count = data.itemsCount;
				else if (data.items) {
					for (var i = 0; i < data.items.length; i++) count += parseInt(data.items[i].quantity || 0, 10);
				}
				applyCart({ items_count: count, totals: data.totals || null });
			} catch(e) {}
		}

		var _st = null;
		function debouncedRefresh() { clearTimeout(_st); _st = setTimeout(refresh, 300); }

		if ( window.wp && window.wp.data ) { wp.data.subscribe( debouncedRefresh ); }

		if ( document.readyState === 'loading' ) {
			document.addEventListener( 'DOMContentLoaded', function() { refresh(); setInterval(refresh, 1000); } );
		} else { refresh(); setInterval(refresh, 1000); }
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'leileisocks_cart_subtotal_force' );

// ─── Auto-create About page if missing ──────────────────────────────────────
function leileisocks_create_about_page() {
	if ( ! get_page_by_path( 'about' ) ) {
		wp_insert_post( [
			'post_title'  => 'Our Story',
			'post_name'   => 'about',
			'post_status' => 'publish',
			'post_type'   => 'page',
		] );
	}
}
add_action( 'init', 'leileisocks_create_about_page' );

// ─── Per-product static reviews ──────────────────────────────────────────────
function lls_get_product_reviews( $slug ) {
	$reviews = [
		'bagel-socks' => [
			[
				'stars'   => 5,
				'date'    => '2 days ago',
				'title'   => 'Bagel perfection on my feet',
				'body'    => 'These bagel socks are absolutely adorable. I wore them to a Saturday brunch and three people stopped to ask where I got them — by dessert, everyone at the table had looked them up. The design is so playful and detailed, right down to the sesame seeds. Comfortable all morning too.',
				'author'  => 'Sophie L.',
				'city'    => 'Toronto, ON',
				'helpful' => 4,
			],
			[
				'stars'   => 5,
				'date'    => '1 week ago',
				'title'   => 'Accurate enough to make me hungry',
				'body'    => "I'm a huge bagel fan and these socks are everything. Super soft, great fit, and the bagel print is surprisingly accurate — sesame seeds, golden crust, and all. I've been wearing them on weekends and they hold their shape perfectly after multiple washes.",
				'author'  => 'Marcus T.',
				'city'    => 'Montréal, QC',
				'helpful' => 2,
			],
			[
				'stars'   => 5,
				'date'    => '3 weeks ago',
				'title'   => 'Perfect gift for a bagel lover',
				'body'    => 'Got these as a birthday gift for my partner who is obsessed with bagels. Instant hit — they were on their feet the same day the package arrived. The colours are still bright after many washes and the fit is just right. Will definitely be back for more designs.',
				'author'  => 'Yuki A.',
				'city'    => 'Vancouver, BC',
				'helpful' => 1,
			],
		],
		'dragon-socks' => [
			[
				'stars'   => 5,
				'date'    => '4 days ago',
				'title'   => 'The most striking socks I own',
				'body'    => 'The dragon design on these is stunning — really detailed and bold. Every scale seems intentional. I get compliments every time I wear them, and the fabric is incredibly comfortable even after a long day at work. This is the kind of design that makes you look forward to getting dressed.',
				'author'  => 'Wei C.',
				'city'    => 'Richmond, BC',
				'helpful' => 6,
			],
			[
				'stars'   => 5,
				'date'    => '2 weeks ago',
				'title'   => 'Perfect for Lunar New Year',
				'body'    => 'Bought these specifically to wear for Lunar New Year celebrations and they were the perfect touch. The dragon illustration is intricate and full of character — it felt like wearing a piece of art. Wore them all day at a family gathering and stayed comfortable the whole time.',
				'author'  => 'Aiko S.',
				'city'    => 'Burnaby, BC',
				'helpful' => 3,
			],
			[
				'stars'   => 5,
				'date'    => '1 month ago',
				'title'   => 'Unlike anything else out there',
				'body'    => "These are my favourite pair in the whole LeiLeiSocks collection. The dragon motif is bold and unique — nothing like the generic designs you find in any other shop. The fabric quality is excellent and I've noticed no pilling or fading after regular washing.",
				'author'  => 'Ryan K.',
				'city'    => 'Calgary, AB',
				'helpful' => 5,
			],
		],
		'hydroplane-socks' => [
			[
				'stars'   => 5,
				'date'    => '1 day ago',
				'title'   => 'Vancouver in sock form',
				'body'    => "As someone who grew up watching the floatplanes come and go over Vancouver Harbour, these socks hit different. The illustration is spot-on — you can almost hear the engine hum. The fit is perfect and the fabric is soft without being flimsy. Genuinely one of my favourite things I own.",
				'author'  => 'Chris B.',
				'city'    => 'North Vancouver, BC',
				'helpful' => 7,
			],
			[
				'stars'   => 5,
				'date'    => '5 days ago',
				'title'   => 'Best conversation starter at the office',
				'body'    => "I work near the waterfront and people always notice these when I cross my legs at my desk. The hydroplane detail is so well done that even non-aviation folks find them charming. Incredibly comfortable for long days, and they haven't lost their shape after weeks of wear.",
				'author'  => 'Laura M.',
				'city'    => 'Victoria, BC',
				'helpful' => 2,
			],
			[
				'stars'   => 5,
				'date'    => '2 weeks ago',
				'title'   => 'Dad gift, total success',
				'body'    => "Bought these for my dad who's a pilot. He absolutely loves them — said the hydroplane detail is genuinely accurate and appreciated. He wore them on his next trip and sent me a photo. The packaging was lovely too. Definitely ordering more pairs as gifts.",
				'author'  => 'Sam F.',
				'city'    => 'Surrey, BC',
				'helpful' => 4,
			],
		],
		'bear-socks' => [
			[
				'stars'   => 5,
				'date'    => '3 days ago',
				'title'   => 'Trail-tested and trail-approved',
				'body'    => 'The bear socks are ridiculously good. I wore them on a full-day hike last weekend and got three compliments on the trail — one from a park ranger who wanted the website. They held up perfectly: no slipping, no bunching, and the bear design still looked crisp at the end of the day.',
				'author'  => 'Nadia P.',
				'city'    => 'Whistler, BC',
				'helpful' => 8,
			],
			[
				'stars'   => 5,
				'date'    => '1 week ago',
				'title'   => 'Charming without being kitschy',
				'body'    => 'Perfect gift for any nature lover. The bear design has real personality — it captures something wild and gentle at the same time. Comfortable right from the first wear, no break-in needed. The recipient said they were the best socks they have ever owned.',
				'author'  => 'Ethan R.',
				'city'    => 'Kelowna, BC',
				'helpful' => 3,
			],
			[
				'stars'   => 5,
				'date'    => '3 weeks ago',
				'title'   => 'My mountain go-to',
				'body'    => "These are my go-to socks for ski season and summer camping alike. Warm, snug, and the bear print always makes me smile when I'm lacing up my boots in the dark. The fabric stays soft even after being through the wash a dozen times. Already reordered.",
				'author'  => 'Jade T.',
				'city'    => 'Banff, AB',
				'helpful' => 5,
			],
		],
		'goose-socks' => [
			[
				'stars'   => 5,
				'date'    => '2 days ago',
				'title'   => 'For everyone who has been chased',
				'body'    => "Anyone who has been chased by a Canada goose will appreciate these on a whole different level. The expression on the goose's face is uncannily accurate — pure menace. I wear them on my morning commute and they genuinely improve my day. Excellent quality, very comfortable.",
				'author'  => 'Tom H.',
				'city'    => 'Ottawa, ON',
				'helpful' => 12,
			],
			[
				'stars'   => 5,
				'date'    => '1 week ago',
				'title'   => 'Bought three pairs on the spot',
				'body'    => 'The goose socks are absolutely iconic. The illustration captures exactly what it feels like to make eye contact with a Canada goose. Bought three pairs immediately — one to keep, two for friends who immediately demanded their own. Everyone loved them. Will be back for the full collection.',
				'author'  => 'Mia C.',
				'city'    => 'Toronto, ON',
				'helpful' => 9,
			],
			[
				'stars'   => 5,
				'date'    => '2 weeks ago',
				'title'   => 'Gave them as a gift, now she owns four pairs',
				'body'    => 'I showed these to my coworker who had a traumatic goose encounter last summer. She burst out laughing — then immediately ordered her own pair. Now she owns four. Perfectly soft, really well made, and the design holds up beautifully through regular washing.',
				'author'  => 'Jess W.',
				'city'    => 'Hamilton, ON',
				'helpful' => 6,
			],
		],
		'koi-socks' => [
			[
				'stars'   => 5,
				'date'    => '1 day ago',
				'title'   => 'Like wearing a painting',
				'body'    => 'The koi design on these is simply beautiful. The colours are rich and layered — the fish look like they are actually moving when you glance down. I wear them to yoga and someone always notices. The fabric is also incredibly soft and has stayed that way through many washes.',
				'author'  => 'Lin H.',
				'city'    => 'Vancouver, BC',
				'helpful' => 10,
			],
			[
				'stars'   => 5,
				'date'    => '4 days ago',
				'title'   => 'Best piece in my koi collection',
				'body'    => "I collect koi-themed things — prints, ceramics, textiles — and these socks are genuinely among the best pieces I own. The illustration quality is exceptional: detailed, balanced, and culturally respectful. The colours are still vivid after two months of regular wear. Exceptional product.",
				'author'  => 'David N.',
				'city'    => 'Coquitlam, BC',
				'helpful' => 7,
			],
			[
				'stars'   => 5,
				'date'    => '2 weeks ago',
				'title'   => 'Elegant and everyday at the same time',
				'body'    => 'These are a beautiful everyday luxury. Comfortable, well-crafted, and the koi motif is elegant without being overdone. I wore them to a gallery opening and to the grocery store the next morning — perfect for both. Already ordered two more pairs in different colourways.',
				'author'  => 'Sara J.',
				'city'    => 'Langley, BC',
				'helpful' => 4,
			],
		],
	];

	return isset( $reviews[ $slug ] ) ? $reviews[ $slug ] : [
		[
			'stars'   => 5,
			'date'    => '1 week ago',
			'title'   => 'So Comfortable',
			'body'    => 'LeiLeiSocks are incredibly comfortable to wear all day long. The fabric feels soft against the skin — no itching, no bunching, just a smooth fit from morning to night.',
			'author'  => 'Jamie R.',
			'city'    => 'Calgary, AB',
			'helpful' => 0,
		],
		[
			'stars'   => 5,
			'date'    => '2 weeks ago',
			'title'   => 'Outstanding Service',
			'body'    => 'The service from LeiLeiSocks is genuinely impressive. My package arrived well-packaged and right on schedule. Rare to find a brand with this level of care.',
			'author'  => 'Priya M.',
			'city'    => 'Ottawa, ON',
			'helpful' => 2,
		],
		[
			'stars'   => 5,
			'date'    => '1 month ago',
			'title'   => 'Built to Last',
			'body'    => "I've been wearing the same pair almost every week for months and they still look brand new. No pilling, no holes, no fading — the quality just holds up wash after wash.",
			'author'  => 'Daniel W.',
			'city'    => 'Edmonton, AB',
			'helpful' => 1,
		],
	];
}

// ─── Remove Pay with Link / Express Checkout from Cart & Product pages ───────
add_filter( 'wc_stripe_show_payment_request_on_cart', '__return_false' );
add_filter( 'wc_stripe_hide_payment_request_on_product_page', '__return_true' );
add_action( 'wp', function() {
	if ( is_cart() ) {
		remove_action( 'woocommerce_proceed_to_checkout', 'wc_get_pay_buttons', 10 );
	}
}, 20 );

// ─── Clear WC notices on My Account page so they don't accumulate ────────────
add_action( 'template_redirect', function () {
	if ( function_exists( 'is_account_page' ) && is_account_page() && ! is_user_logged_in() ) {
		wc_clear_notices();
	}
} );

// ─── Stay on product page after Add to Cart ──────────────────────────────────
add_filter( 'woocommerce_add_to_cart_redirect', function( $url, $product ) {
	if ( $product ) {
		return get_permalink( $product->get_id() );
	}
	return $url;
}, 10, 2 );

// ─── PayPal gateway: rename "Proceed to PayPal" → "Place Order" ───────────────
add_filter( 'woocommerce_paypal_payments_place_order_button_text', function() {
	return __( 'Place order', 'woocommerce' );
} );

// ─── PayPal gateway: description shown in accordion until button renders ──────
add_filter( 'woocommerce_paypal_payments_place_order_button_description', function() {
	return __( 'Click "Place order" to pay securely via PayPal.', 'woocommerce-paypal-payments' );
} );

// ─── Remove Pay with PayPal button from Cart page & Express Checkout section ──
add_filter( 'woocommerce_paypal_payments_selected_button_locations', function( $locations ) {
	return array_values( array_diff( $locations, [ 'cart', 'checkout-block-express' ] ) );
} );

// ─── Remove WooPayments express buttons from block checkout ───────────────────
add_filter( 'wcpay_payment_request_is_active', '__return_false' );
add_filter( 'wcpay_woopay_button_is_active',   '__return_false' );

// ─── Checkout: Enforce payment method order ───────────────────────────────────
// Desired front positions; everything else appended after.
function leileisocks_payment_order(): array {
	return [
		'stripe',
		'ppcp-gateway',
		'stripe_klarna',
		'stripe_afterpay_clearpay',
		'stripe_alipay',
		'stripe_wechat_pay',
	];
}

// Runs at priority 100 on the option filter — fires AFTER WooPayments re-groups
// its gateways at priority 2, so our order always wins.
function leileisocks_apply_gateway_order( $ordering ) {
	$ordering = (array) $ordering;
	$priority = leileisocks_payment_order();
	$new      = [];
	foreach ( $priority as $pos => $id ) {
		$new[ $id ] = $pos;
	}
	$counter = count( $priority );
	foreach ( $ordering as $id => $val ) {
		if ( ! isset( $new[ $id ] ) ) {
			$new[ $id ] = $counter++;
		}
	}
	return $new;
}
add_filter( 'option_woocommerce_gateway_order', 'leileisocks_apply_gateway_order', 100 );
add_filter( 'default_option_woocommerce_gateway_order', 'leileisocks_apply_gateway_order', 100 );

// Fallback for classic checkout / Store API path.
add_filter( 'woocommerce_available_payment_gateways', function( $gateways ) {
	$sorted = [];
	foreach ( leileisocks_payment_order() as $id ) {
		if ( isset( $gateways[ $id ] ) ) {
			$sorted[ $id ] = $gateways[ $id ];
		}
	}
	foreach ( $gateways as $id => $gateway ) {
		if ( ! isset( $sorted[ $id ] ) ) {
			$sorted[ $id ] = $gateway;
		}
	}
	return $sorted;
}, 9999 );


// ─── My Account: Custom Endpoints & Nav ──────────────────────────────────────

// Register custom endpoints
add_action( 'init', function () {
	add_rewrite_endpoint( 'membership-benefits', EP_ROOT | EP_PAGES );
	add_rewrite_endpoint( 'saved-items', EP_ROOT | EP_PAGES );
} );

// Custom nav menu items
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$new = [];
	foreach ( $items as $key => $label ) {
		if ( $key === 'orders' )        { $new['orders'] = 'Purchase History'; continue; }
		if ( $key === 'edit-account' )  { $new['edit-account'] = 'Profile'; continue; }
		if ( in_array( $key, [ 'downloads', 'payment-methods', 'edit-address' ], true ) ) continue;
		$new[ $key ] = $label;
	}
	// Inject custom tabs before logout
	unset( $new['customer-logout'] );
	$new['membership-benefits'] = 'Membership Benefits';
	$new['saved-items']         = 'Saved Items';
	return $new;
} );

// Ensure WooCommerce knows these endpoints have content
add_filter( 'woocommerce_get_query_vars', function ( $vars ) {
	$vars['membership-benefits'] = 'membership-benefits';
	$vars['saved-items']         = 'saved-items';
	return $vars;
} );

add_action( 'woocommerce_account_saved-items_endpoint', function () {
	wc_get_template( 'myaccount/saved-items.php' );
} );

add_action( 'woocommerce_account_membership-benefits_endpoint', function () {
	wc_get_template( 'myaccount/membership-benefits.php' );
} );

// ─── Wishlist (Saved Items) ───────────────────────────────────────────────────

function lls_get_wishlist( $user_id = 0 ) {
	$user_id = $user_id ?: get_current_user_id();
	return array_filter( array_map( 'absint', (array) get_user_meta( $user_id, 'lls_wishlist', true ) ) );
}

function lls_save_wishlist( $ids, $user_id = 0 ) {
	$user_id = $user_id ?: get_current_user_id();
	update_user_meta( $user_id, 'lls_wishlist', array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) ) );
}

add_action( 'wp_ajax_lls_wishlist_toggle', 'lls_ajax_wishlist_toggle' );
function lls_ajax_wishlist_toggle() {
	check_ajax_referer( 'lls_wishlist_nonce', 'nonce' );
	if ( ! is_user_logged_in() ) wp_send_json_error( [ 'message' => 'Please log in to save items.' ] );
	$product_id = absint( $_POST['product_id'] ?? 0 );
	if ( ! $product_id ) wp_send_json_error( [ 'message' => 'Invalid product.' ] );
	$list = lls_get_wishlist();
	if ( in_array( $product_id, $list, true ) ) {
		$list = array_diff( $list, [ $product_id ] );
		$saved = false;
	} else {
		$list[] = $product_id;
		$saved  = true;
	}
	lls_save_wishlist( $list );
	wp_send_json_success( [ 'saved' => $saved, 'count' => count( $list ) ] );
}

// Pass wishlist data to JS
add_action( 'wp_enqueue_scripts', function () {
	$wishlist = is_user_logged_in() ? lls_get_wishlist() : [];
	wp_localize_script( 'leileisocks-theme', 'llsAccount', [
		'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
		'wishlistNonce' => wp_create_nonce( 'lls_wishlist_nonce' ),
		'wishlist'      => array_values( $wishlist ),
		'isLoggedIn'    => is_user_logged_in(),
	] );
}, 20 );

// ─── Credits / Loyalty System ────────────────────────────────────────────────

define( 'LLS_CREDITS_GOAL', 150 ); // credits needed for a free pair of socks (~15 pairs at $10)

function lls_get_credits( $user_id = 0 ) {
	return (int) get_user_meta( $user_id ?: get_current_user_id(), 'lls_credits', true );
}

function lls_add_credits( $user_id, $amount ) {
	$current = lls_get_credits( $user_id );
	update_user_meta( $user_id, 'lls_credits', max( 0, $current + (int) $amount ) );
}

// Award 10 credits per pair (item quantity) when an order is completed
add_action( 'woocommerce_order_status_completed', function ( $order_id ) {
	$order   = wc_get_order( $order_id );
	if ( ! $order ) return;
	$user_id = $order->get_user_id();
	if ( ! $user_id ) return;
	// Avoid double-awarding on repeated status changes
	if ( $order->get_meta( '_lls_credits_awarded' ) ) return;
	$qty = 0;
	foreach ( $order->get_items() as $item ) {
		$qty += (int) $item->get_quantity();
	}
	$credits = $qty * 10;
	if ( $credits < 1 ) return;
	lls_add_credits( $user_id, $credits );
	$order->update_meta_data( '_lls_credits_awarded', $credits );
	$order->save();
} );

// ─── Profile Inline Edit ─────────────────────────────────────────────────────

add_action( 'wp_ajax_lls_update_profile', 'lls_ajax_update_profile' );
function lls_ajax_update_profile() {
	check_ajax_referer( 'lls_profile_nonce', 'nonce' );
	if ( ! is_user_logged_in() ) wp_send_json_error( [ 'message' => 'Not logged in.' ] );

	$field   = sanitize_key( wp_unslash( $_POST['field'] ?? '' ) );
	$value   = sanitize_text_field( wp_unslash( $_POST['value'] ?? '' ) );
	$user_id = get_current_user_id();

	switch ( $field ) {
		case 'name':
			if ( ! $value ) wp_send_json_error( [ 'message' => 'Name cannot be empty.' ] );
			$parts = explode( ' ', $value, 2 );
			wp_update_user( [
				'ID'           => $user_id,
				'first_name'   => $parts[0],
				'last_name'    => $parts[1] ?? '',
				'display_name' => $value,
			] );
			break;

		case 'email':
			if ( ! is_email( $value ) ) wp_send_json_error( [ 'message' => 'Please enter a valid email address.' ] );
			$existing = email_exists( $value );
			if ( $existing && (int) $existing !== $user_id ) wp_send_json_error( [ 'message' => 'That email is already in use.' ] );
			wp_update_user( [ 'ID' => $user_id, 'user_email' => $value ] );
			break;

		case 'phone':
			update_user_meta( $user_id, 'billing_phone', $value );
			break;

		default:
			wp_send_json_error( [ 'message' => 'Invalid field.' ] );
	}

	wp_send_json_success( [ 'value' => $value ] );
}

// ─── OTP Login / Registration ─────────────────────────────────────────────────
// Fill in your Twilio credentials below to enable SMS.
define( 'LLS_TWILIO_SID',   '' ); // Twilio Account SID
define( 'LLS_TWILIO_TOKEN', '' ); // Twilio Auth Token
define( 'LLS_TWILIO_FROM',  '' ); // Twilio phone number e.g. +15551234567

function lls_generate_otp() {
	return str_pad( (string) random_int( 0, 999999 ), 6, '0', STR_PAD_LEFT );
}

function lls_otp_key( $identifier ) {
	return 'lls_otp_' . md5( strtolower( trim( $identifier ) ) );
}

function lls_rate_key( $identifier ) {
	return 'lls_rate_' . md5( strtolower( trim( $identifier ) ) );
}

function lls_send_welcome_email( $user_id ) {
	$user       = get_user_by( 'ID', $user_id );
	$email      = $user->user_email;
	$first_name = get_user_meta( $user_id, 'first_name', true ) ?: 'there';
	$site       = get_bloginfo( 'name' );
	$site_url   = home_url();
	$shop_url   = wc_get_page_permalink( 'shop' );
	$account_url = wc_get_account_endpoint_url( 'dashboard' );
	$logo_url   = get_template_directory_uri() . '/assets/images/logo.svg';

	$subject = "Welcome to {$site}!";

	$html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:0;background:#f6f6f6;font-family:Georgia,serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f6f6f6;padding:40px 0;">
  <tr><td align="center">
    <table width="560" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;max-width:560px;width:100%;">

      <!-- Header -->
      <tr>
        <td align="center" style="background:#a8287a;padding:36px 40px 28px;">
          <img src="{$logo_url}" alt="{$site}" width="120" style="display:block;margin:0 auto 16px;" />
          <h1 style="margin:0;font-family:Georgia,serif;font-size:28px;font-weight:bold;color:#ffffff;letter-spacing:.02em;">
            Welcome to {$site}
          </h1>
        </td>
      </tr>

      <!-- Greeting -->
      <tr>
        <td style="padding:36px 40px 8px;">
          <p style="margin:0 0 12px;font-size:18px;color:#1a1a1a;">Hi {$first_name},</p>
          <p style="margin:0;font-size:15px;line-height:1.7;color:#444;">
            We're so happy you're here. Your account is all set — here's a taste of what being part of the {$site} community means for you:
          </p>
        </td>
      </tr>

      <!-- Benefits -->
      <tr>
        <td style="padding:24px 40px;">
          <table width="100%" cellpadding="0" cellspacing="0">
HTML;

	$perks = [
		[ '🚚', 'Free Shipping on Orders Over $50',       'No minimums drama. Hit $50 and shipping is on us.'                ],
		[ '🎨', 'Early Access to New Designs',             'Be the first to shop limited-edition drops before they sell out.'  ],
		[ '💜', 'Exclusive Member Discounts',              'Special offers and promos reserved just for our community.'        ],
		[ '🔄', 'Easy Exchanges & Returns',                'Changed your mind? We make it simple — no hassle, no stress.'      ],
		[ '🎁', 'Birthday Surprise',                       "We'll have something special waiting for you on your birthday."    ],
		[ '🧦', 'Members-Only Collections',                "Unique colourways and collabs you won't find anywhere else."       ],
	];

	foreach ( $perks as $perk ) {
		$icon  = esc_html( $perk[0] );
		$title = esc_html( $perk[1] );
		$desc  = esc_html( $perk[2] );
		$html .= <<<ROW
            <tr>
              <td width="44" valign="top" style="padding:0 0 20px;font-size:24px;line-height:1;">{$icon}</td>
              <td style="padding:0 0 20px 8px;">
                <p style="margin:0 0 2px;font-size:15px;font-weight:bold;color:#1a1a1a;">{$title}</p>
                <p style="margin:0;font-size:13px;color:#666;line-height:1.5;">{$desc}</p>
              </td>
            </tr>
ROW;
	}

	$html .= <<<HTML
          </table>
        </td>
      </tr>

      <!-- Divider -->
      <tr><td style="padding:0 40px;"><hr style="border:none;border-top:1px solid #eee;margin:0;"></td></tr>

      <!-- CTA -->
      <tr>
        <td align="center" style="padding:32px 40px 36px;">
          <p style="margin:0 0 6px;font-size:13px;color:#999;">Signed in as: {$email}</p>
          <a href="{$shop_url}" style="display:inline-block;margin-top:16px;padding:14px 36px;background:#a8287a;color:#ffffff;text-decoration:none;border-radius:6px;font-family:Georgia,serif;font-size:15px;font-weight:bold;letter-spacing:.06em;text-transform:uppercase;">
            Shop Now
          </a>
          <p style="margin:20px 0 0;font-size:13px;color:#aaa;">
            Or <a href="{$account_url}" style="color:#a8287a;text-decoration:underline;">view your account</a>
          </p>
        </td>
      </tr>

      <!-- Footer -->
      <tr>
        <td align="center" style="background:#f9f9f9;padding:20px 40px;border-top:1px solid #eee;">
          <p style="margin:0;font-size:12px;color:#bbb;line-height:1.6;">
            © {$site} · <a href="{$site_url}" style="color:#bbb;text-decoration:none;">{$site_url}</a>
          </p>
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>
HTML;

	wp_mail( $email, $subject, $html, [ 'Content-Type: text/html; charset=UTF-8' ] );
}

function lls_send_otp_email( $email, $code ) {
	$site    = get_bloginfo( 'name' );
	$subject = "{$site} — your login code";
	$message = "<p>Your verification code is:</p><h2 style='letter-spacing:.2em'>{$code}</h2><p>Expires in 10 minutes. If you didn't request this, ignore this email.</p>";
	return wp_mail( $email, $subject, $message, [ 'Content-Type: text/html; charset=UTF-8' ] );
}

function lls_send_otp_sms( $phone, $code ) {
	if ( ! LLS_TWILIO_SID || ! LLS_TWILIO_TOKEN || ! LLS_TWILIO_FROM ) return false;
	$url  = 'https://api.twilio.com/2010-04-01/Accounts/' . LLS_TWILIO_SID . '/Messages.json';
	$body = get_bloginfo( 'name' ) . ' code: ' . $code . '. Expires in 10 min.';
	$res  = wp_remote_post( $url, [
		'headers' => [
			'Authorization' => 'Basic ' . base64_encode( LLS_TWILIO_SID . ':' . LLS_TWILIO_TOKEN ),
			'Content-Type'  => 'application/x-www-form-urlencoded',
		],
		'body' => http_build_query( [ 'From' => LLS_TWILIO_FROM, 'To' => $phone, 'Body' => $body ] ),
	] );
	return ! is_wp_error( $res ) && 201 === (int) wp_remote_retrieve_response_code( $res );
}

add_action( 'wp_ajax_nopriv_lls_send_otp', 'lls_ajax_send_otp' );
function lls_ajax_send_otp() {
	check_ajax_referer( 'lls_otp_nonce', 'nonce' );
	$identifier = sanitize_text_field( wp_unslash( $_POST['identifier'] ?? '' ) );
	$method     = sanitize_text_field( wp_unslash( $_POST['method'] ?? 'email' ) );
	if ( ! $identifier ) wp_send_json_error( [ 'message' => 'Please enter your email or phone number.' ] );

	// Rate limit: max 30 sends per day per email/phone
	$rate_key = lls_rate_key( $identifier );
	$sends    = (int) get_transient( $rate_key );
	if ( $sends >= 50 ) wp_send_json_error( [ 'message' => 'Please try it again tomorrow.' ] );
	set_transient( $rate_key, $sends + 1, DAY_IN_SECONDS );

	$code = lls_generate_otp();
	set_transient( lls_otp_key( $identifier ), [
		'code'     => $code,
		'method'   => $method,
		'attempts' => 0,
	], 10 * MINUTE_IN_SECONDS );

	$sent = false;
	if ( 'email' === $method && is_email( $identifier ) ) {
		$sent = lls_send_otp_email( $identifier, $code );
	} elseif ( 'sms' === $method ) {
		$sent = lls_send_otp_sms( $identifier, $code );
	}

	if ( $sent ) {
		wp_send_json_success( [ 'message' => 'Code sent.' ] );
	} else {
		wp_send_json_error( [ 'message' => 'Could not send code. Please try again.' ] );
	}
}

add_action( 'wp_ajax_nopriv_lls_verify_otp', 'lls_ajax_verify_otp' );
function lls_ajax_verify_otp() {
	check_ajax_referer( 'lls_otp_nonce', 'nonce' );
	$identifier = sanitize_text_field( wp_unslash( $_POST['identifier'] ?? '' ) );
	$method     = sanitize_text_field( wp_unslash( $_POST['method'] ?? 'email' ) );
	$code       = sanitize_text_field( wp_unslash( $_POST['code'] ?? '' ) );
	$finalize   = ! empty( $_POST['finalize'] );
	$first_name = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
	$last_name  = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
	$email      = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

	$trans_key = lls_otp_key( $identifier );

	// Finalize step: create account after registration form is filled
	if ( $finalize ) {
		$pending = get_transient( $trans_key . '_pending' );
		if ( ! $pending ) wp_send_json_error( [ 'message' => 'Session expired. Please start again.' ] );
		if ( ! $first_name ) wp_send_json_error( [ 'message' => 'First name is required.' ] );
		if ( 'sms' === $method && ! is_email( $email ) ) wp_send_json_error( [ 'message' => 'A valid email address is required to create your account.' ] );

		$user_email = 'sms' === $method ? $email : $identifier;
		if ( email_exists( $user_email ) ) wp_send_json_error( [ 'message' => 'An account with this email already exists. Please log in.' ] );

		$username = sanitize_user( strtolower( $first_name . $last_name ), true );
		$username = $username ?: 'user_' . wp_generate_password( 6, false );
		$base = $username; $i = 1;
		while ( username_exists( $username ) ) { $username = $base . $i++; }

		$user_id = wp_create_user( $username, wp_generate_password( 24 ), $user_email );
		if ( is_wp_error( $user_id ) ) wp_send_json_error( [ 'message' => $user_id->get_error_message() ] );

		wp_update_user( [
			'ID'           => $user_id,
			'first_name'   => $first_name,
			'last_name'    => $last_name,
			'display_name' => trim( "{$first_name} {$last_name}" ),
		] );
		if ( 'sms' === $method ) update_user_meta( $user_id, 'billing_phone', $identifier );

		lls_send_welcome_email( $user_id );
		delete_transient( $trans_key . '_pending' );
		lls_login_user( $user_id );
		wp_send_json_success( [ 'step' => 'done', 'redirect' => wc_get_account_endpoint_url( 'dashboard' ) ] );
	}

	// Normal verify flow
	$data = get_transient( $trans_key );
	if ( ! $data ) wp_send_json_error( [ 'message' => 'Code expired. Please request a new one.' ] );

	$data['attempts']++;
	if ( $data['attempts'] > 5 ) {
		delete_transient( $trans_key );
		wp_send_json_error( [ 'message' => 'Too many incorrect attempts. Please request a new code.' ] );
	}
	set_transient( $trans_key, $data, 10 * MINUTE_IN_SECONDS );

	if ( $data['code'] !== $code ) {
		$left = 5 - $data['attempts'];
		wp_send_json_error( [ 'message' => "Incorrect code. {$left} attempt(s) remaining." ] );
	}

	delete_transient( $trans_key );

	// Find existing user
	$user = false;
	if ( 'email' === $method ) {
		$user = get_user_by( 'email', $identifier );
	} else {
		$users = get_users( [ 'meta_key' => 'billing_phone', 'meta_value' => $identifier, 'number' => 1 ] );
		$user  = $users[0] ?? false;
	}

	if ( $user ) {
		lls_login_user( $user->ID );
		wp_send_json_success( [ 'step' => 'done', 'redirect' => wc_get_account_endpoint_url( 'dashboard' ) ] );
	}

	// New user — store pending state and ask for name
	set_transient( $trans_key . '_pending', [ 'identifier' => $identifier, 'method' => $method ], 15 * MINUTE_IN_SECONDS );
	wp_send_json_success( [ 'step' => 'register' ] );
}

function lls_login_user( $user_id ) {
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id );
	$user = get_user_by( 'ID', $user_id );
	do_action( 'wp_login', $user->user_login, $user );
}

// ─── Contact Form Handler ─────────────────────────────────────────────────────
add_action( 'admin_post_lls_contact_form', 'lls_handle_contact_form' );
add_action( 'admin_post_nopriv_lls_contact_form', 'lls_handle_contact_form' );
function lls_handle_contact_form() {
	if ( ! isset( $_POST['lls_nonce'] ) || ! wp_verify_nonce( $_POST['lls_nonce'], 'lls_contact_nonce' ) ) {
		wp_die( 'Invalid request.' );
	}
	$first   = sanitize_text_field( $_POST['first_name'] ?? '' );
	$last    = sanitize_text_field( $_POST['last_name'] ?? '' );
	$email   = sanitize_email( $_POST['email'] ?? '' );
	$subject = sanitize_text_field( $_POST['subject'] ?? '' );
	$order   = sanitize_text_field( $_POST['order_number'] ?? '' );
	$message = sanitize_textarea_field( $_POST['message'] ?? '' );

	$to      = 'hello@leileisocks.com';
	$headers = [ 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $first . ' ' . $last . ' <' . $email . '>' ];
	$body    = "From: {$first} {$last} ({$email})\nSubject: {$subject}\nOrder: {$order}\n\n{$message}";
	wp_mail( $to, '[LeiLeiSocks] ' . $subject, $body, $headers );

	wp_redirect( add_query_arg( 'sent', '1', wp_get_referer() ?: home_url( '/contact' ) ) );
	exit;
}

// ─── Body Classes ────────────────────────────────────────────────────────────
function leileisocks_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'is-front-page';
	}
	return $classes;
}
add_filter( 'body_class', 'leileisocks_body_classes' );

// ─── Cart Page: inject selected size from localStorage ────────────────────────
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) return;
	?>
	<script>
	(function () {
		function injectSizes() {
			document.querySelectorAll('.lls-cart-size-wrap').forEach(function (wrap) {
				var pid  = wrap.dataset.productId;
				var size = pid ? localStorage.getItem('lls_size_' + pid) : null;
				wrap.innerHTML = size ? '<div class="lls-cart-size">Size: ' + size + '</div>' : '';
			});
		}
		document.addEventListener('DOMContentLoaded', injectSizes);
		document.body.addEventListener('updated_wc_div', injectSizes);

		function updateCartBadgeFromCount(count) {
			var badge = document.querySelector('span.cart-count');
			if (!badge) return;
			badge.textContent = count;
			badge.style.display = count > 0 ? '' : 'none';
		}

		// Block cart: subscribe to wc/store/cart data store
		var llsLastCount = null;
		function syncBadgeFromStore() {
			try {
				if (typeof wp === 'undefined' || !wp.data) return;
				var store = wp.data.select('wc/store/cart');
				if (!store) return;
				var data = store.getCartData ? store.getCartData() : null;
				if (!data) return;
				var count = 0;
				if (data.items && data.items.length) {
					data.items.forEach(function(item) { count += (item.quantity || 0); });
				} else if (data.item_count !== undefined) {
					count = parseInt(data.item_count) || 0;
				}
				if (count === llsLastCount) return;
				llsLastCount = count;
				updateCartBadgeFromCount(count);
			} catch(e) {}
		}

		function suppressCartNotices() {
			try {
				if (typeof wp === 'undefined' || !wp.data) return;
				var dispatch = wp.data.dispatch('wc/store/notices');
				var select   = wp.data.select('wc/store/notices');
				if (!dispatch || !select) return;
				var notices = select.getNotices ? select.getNotices() : [];
				notices.forEach(function(n) {
					if (dispatch.removeNotice) dispatch.removeNotice(n.id, n.context);
				});
			} catch(e) {}
		}

		if (typeof wp !== 'undefined' && wp.data) {
			wp.data.subscribe(syncBadgeFromStore);
			wp.data.subscribe(suppressCartNotices);
		} else {
			// wp.data not ready yet — wait for it
			window.addEventListener('load', function() {
				if (typeof wp !== 'undefined' && wp.data) {
					wp.data.subscribe(syncBadgeFromStore);
					wp.data.subscribe(suppressCartNotices);
				}
			});
		}
	}());
	// Empty cart custom message
	(function () {
		var shopUrl = <?php echo wp_json_encode( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' ) ); ?>;
		function injectEmptyCart() {
			var block = document.querySelector('.wp-block-woocommerce-empty-cart-block');
			if (!block) return;
			if (block.querySelector('.lls-empty-cart')) return;
			var heartsUrl = <?php echo wp_json_encode( get_template_directory_uri() . '/assets/images/Hearts.png' ); ?>;
			block.innerHTML = '<div class="lls-empty-cart">'
				+ '<p class="lls-empty-cart-msg">Your cart is empty.</p>'
				+ '<p class="lls-empty-cart-sub">Give it some love!</p>'
				+ '<img src="' + heartsUrl + '" class="lls-empty-cart-hearts" alt="">'
				+ '<a href="' + shopUrl + '" class="lls-empty-cart-btn">Shop Now</a>'
				+ '</div>';
		}
		document.addEventListener('DOMContentLoaded', injectEmptyCart);
		var observer = new MutationObserver(injectEmptyCart);
		observer.observe(document.body, { childList: true, subtree: true });
	}());
	</script>
	<style>
	.lls-cart-size-wrap { display: contents; }
	.lls-cart-size { font-size: 13px; color: #555; font-weight: 600; padding: 0 10px; border-left: 1px solid #ddd; }
	.lls-cart-item-controls { display: flex; align-items: center; gap: 12px; margin-top: 8px; }
	.lls-cart-item-controls .quantity { margin: 0; }
	.lls-cart-remove { display: flex; align-items: center; color: #aaa; transition: color .18s; }
	.lls-cart-remove:hover { color: #e53935; }
	.lls-empty-cart { display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 20px 20px 80px; gap: 0; }
	.lls-empty-cart-msg { font-family: var(--font-head); font-size: 1.6rem; font-weight: 800; color: var(--c-dark); margin: 0 0 4px !important; line-height: 1.2; }
	.lls-empty-cart-sub { font-family: var(--font-head); font-size: 1.6rem; font-weight: 400; color: var(--c-dark); margin: 0 !important; line-height: 1.2; }
	@keyframes lls-heart-wiggle { 0%,100%{transform:rotate(-10deg)} 50%{transform:rotate(10deg)} }
	.lls-empty-cart-hearts { width: 120px; margin: 16px 0 8px; animation: lls-heart-wiggle 4.5s ease-in-out infinite; }
	.lls-empty-cart-btn { display: inline-block; margin-top: 20px; padding: 14px 36px; background: var(--c-primary); color: #fff; font-family: var(--font-head); font-size: 0.9rem; font-weight: 900; letter-spacing: .08em; text-transform: uppercase; text-decoration: none; border: none; cursor: pointer; }
	.lls-empty-cart-btn:hover { background: var(--c-primary-dark); color: #fff; }
	</style>
	<?php
} );

// ─── Cart Count Fragment ──────────────────────────────────────────────────────
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$count = WC()->cart->get_cart_contents_count();
	$fragments['span.cart-count'] = $count > 0
		? '<span class="cart-count">' . $count . '</span>'
		: '<span class="cart-count" style="display:none;">' . $count . '</span>';
	return $fragments;
} );

// ─── Header Fav Badge Sync ────────────────────────────────────────────────────
add_action( 'wp_footer', function () {
	?>
	<script>
	window.llsUpdateHeaderFav = function () {
		var badge = document.getElementById('header-fav-badge');
		var btn   = document.getElementById('header-wishlist-btn');
		if (!badge || !btn) return;
		var count = 0;
		for (var i = 0; i < localStorage.length; i++) {
			var k = localStorage.key(i);
			if (k && k.indexOf('lls_fav_') === 0 && localStorage.getItem(k) === '1') count++;
		}
		if (count > 0) {
			badge.textContent = count;
			badge.style.display = 'flex';
			btn.classList.add('header-fav-active');
		} else {
			badge.style.display = 'none';
			btn.classList.remove('header-fav-active');
		}
	};
	window.llsUpdateHeaderFav();
	window.addEventListener('llsFavUpdated', window.llsUpdateHeaderFav);
	window.addEventListener('storage', function(e) {
		if (e.key && e.key.indexOf('lls_fav_') === 0) window.llsUpdateHeaderFav();
	});
	</script>
	<?php
} );

// ─── Quantity +/- buttons on product pages ───────────────────────────────────
add_action( 'wp_footer', function () {
	if ( ! is_product() ) return;
	?>
	<script>
	(function () {
		function initQtyBtns(root) {
			root = root || document;
			root.querySelectorAll('.lls-quantity').forEach(function (wrap) {
				if (wrap.dataset.llsQtyInit) return;
				wrap.dataset.llsQtyInit = '1';
				var input = wrap.querySelector('input.qty');
				var minus = wrap.querySelector('.lls-qty-minus');
				var plus  = wrap.querySelector('.lls-qty-plus');
				if (!input || !minus || !plus) return;

				function update(delta) {
					var val  = parseFloat(input.value) || 1;
					var step = parseFloat(input.step)  || 1;
					var min  = parseFloat(input.min)   || 1;
					var max  = parseFloat(input.max);
					var next = val + delta * step;
					if (next < min) next = min;
					if (!isNaN(max) && max > 0 && next > max) next = max;
					input.value = next;
					input.dispatchEvent(new Event('change', { bubbles: true }));
					minus.disabled = next <= min;
					plus.disabled  = !isNaN(max) && max > 0 && next >= max;
				}

				minus.addEventListener('click', function () { update(-1); });
				plus.addEventListener('click',  function () { update(1); });
				minus.disabled = (parseFloat(input.value) || 1) <= (parseFloat(input.min) || 1);
			});
		}

		document.addEventListener('DOMContentLoaded', function () { initQtyBtns(); });

		// Re-init if WC replaces the quantity markup (e.g. after variation switch)
		var observer = new MutationObserver(function (mutations) {
			mutations.forEach(function (m) {
				m.addedNodes.forEach(function (node) {
					if (node.nodeType !== 1) return;
					if (node.classList && node.classList.contains('lls-quantity')) initQtyBtns(node.parentNode);
					else if (node.querySelector && node.querySelector('.lls-quantity')) initQtyBtns(node);
				});
			});
		});
		observer.observe(document.body, { childList: true, subtree: true });
	}());
	</script>
	<?php
} );

/* ═══════════════════════════════════════════════════════════
   COUPON DISPLAY — rename label in cart totals & checkout
═══════════════════════════════════════════════════════════ */

// Suppress "Coupon code X has been applied to your cart." notice
add_action( 'woocommerce_applied_coupon', function() {
	if ( ! WC()->session ) return;
	$notices = WC()->session->get( 'wc_notices', [] );
	if ( ! empty( $notices['success'] ) ) {
		$notices['success'] = array_values( array_filter( $notices['success'], function( $n ) {
			$text = is_array( $n ) ? ( $n['notice'] ?? '' ) : $n;
			return strpos( $text, 'has been applied' ) === false;
		} ) );
	}
	WC()->session->set( 'wc_notices', $notices );
}, 99 );

// Suppress "Coupon code X has been removed from your cart." notice
add_action( 'woocommerce_removed_coupon', function() {
	if ( ! WC()->session ) return;
	$notices = WC()->session->get( 'wc_notices', [] );
	if ( ! empty( $notices['success'] ) ) {
		$notices['success'] = array_values( array_filter( $notices['success'], function( $n ) {
			$text = is_array( $n ) ? ( $n['notice'] ?? '' ) : $n;
			return strpos( $text, 'has been removed' ) === false;
		} ) );
	}
	WC()->session->set( 'wc_notices', $notices );
}, 99 );
add_filter( 'woocommerce_cart_totals_coupon_label', function( $label, $coupon ) {
	$amount = $coupon->get_discount_type() === 'percent' ? (int) $coupon->get_amount() . '%' : '';
	return $amount ? 'Discount - ' . $amount . ' off (first purchase)' : 'Discount (first purchase)';
}, 10, 2 );

// Blocks cart/checkout — hide coupon code chip & rename label
add_action( 'wp_footer', function() {
	if ( ! is_cart() && ! is_checkout() ) return;
	?>
	<style>
	/* Smaller coupon input + Apply button */
	.wc-block-components-totals-coupon .wc-block-components-text-input input { font-size: 0.85rem !important; padding: 8px 12px !important; height: auto !important; border-radius: 0 !important; }
	.wc-block-components-totals-coupon .wc-block-components-text-input label { font-size: 0.85rem !important; }
	.wc-block-components-totals-coupon button,
	.wc-block-components-totals-coupon__button { font-size: 0.85rem !important; padding: 8px 16px !important; min-height: unset !important; height: auto !important; }
	/* Hide the coupon code tag/chip (blocks) */
	.wc-block-components-totals-discount__coupon-list { display: none !important; }
	/* Subtitle under Discount label */
	.lls-discount-sub { display: block; font-size: 0.78rem; color: #888; font-weight: 400; margin-top: 2px; }
	</style>
	<script>
	(function () {
		function patchBlocks() {
			/* Force Apply button background + text via inline style */
			document.querySelectorAll(
				'.wc-block-components-totals-coupon button, .wc-block-components-totals-coupon__button'
			).forEach(function (btn) {
				btn.style.setProperty('background-color', '#cb3592', 'important');
				btn.style.setProperty('border-color', '#cb3592', 'important');
				btn.style.setProperty('color', '#ffffff', 'important');
				btn.querySelectorAll('*').forEach(function (child) {
					child.style.setProperty('color', '#ffffff', 'important');
				});
			});

			/* Add "10% off (first purchase)" subtitle only for WELCOME10 coupons */
			document.querySelectorAll('.wc-block-components-totals-discount').forEach(function (block) {
				var chips = block.querySelectorAll('.wc-block-components-totals-discount__coupon-list .wc-block-components-chip__text');
				var isWelcome = false;
				chips.forEach(function (chip) {
					if (chip.textContent.toUpperCase().indexOf('WELCOME10') === 0) isWelcome = true;
				});
				var label = block.querySelector('.wc-block-components-totals-item__label');
				if (!label) return;
				var existing = label.querySelector('.lls-discount-sub');
				if (isWelcome && !existing) {
					var sub = document.createElement('span');
					sub.className = 'lls-discount-sub';
					sub.textContent = '10% off (first purchase)';
					label.appendChild(sub);
				} else if (!isWelcome && existing) {
					existing.remove();
				}
			});
		}
		/* Hide coupon label only while typing */
		function patchCouponInput() {
			document.querySelectorAll('.wc-block-components-totals-coupon input[type="text"]').forEach(function (input) {
				if (input.dataset.llsPatched) return;
				input.dataset.llsPatched = '1';
				var label = input.parentElement.querySelector('label');
				if (!label) return;
				input.addEventListener('input', function () {
					label.style.opacity = input.value.length > 0 ? '0' : '';
				});
			});
		}

		patchBlocks();
		patchCouponInput();
		new MutationObserver(function() { patchBlocks(); patchCouponInput(); }).observe(document.body, { childList: true, subtree: true });
	}());
	</script>
	<?php
} );

/* ═══════════════════════════════════════════════════════════
   WELCOME10 — generate personalised coupon via AJAX
═══════════════════════════════════════════════════════════ */
add_action( 'wp_ajax_nopriv_lls_create_welcome_coupon', 'lls_create_welcome_coupon' );
add_action( 'wp_ajax_lls_create_welcome_coupon',        'lls_create_welcome_coupon' );
function lls_create_welcome_coupon() {
	check_ajax_referer( 'lls_welcome_nonce', 'nonce' );

	$contact = isset( $_POST['contact'] ) ? sanitize_text_field( wp_unslash( $_POST['contact'] ) ) : '';
	if ( empty( $contact ) ) {
		wp_send_json_error( 'Please enter your email or phone number.' );
	}

	// Strip everything non-alphanumeric for the coupon suffix
	$slug = strtoupper( preg_replace( '/[^a-zA-Z0-9]/', '', $contact ) );
	if ( strlen( $slug ) < 3 ) {
		wp_send_json_error( 'Please enter a valid email or phone number.' );
	}

	$code = 'WELCOME10_' . $slug;

	// Return existing coupon if already created for this contact
	$existing = new WC_Coupon( $code );
	if ( $existing->get_id() ) {
		wp_send_json_success( [ 'code' => $code ] );
	}

	// Create a new 10%-off, single-use coupon
	$coupon = new WC_Coupon();
	$coupon->set_code( $code );
	$coupon->set_discount_type( 'percent' );
	$coupon->set_amount( 10 );
	$coupon->set_individual_use( false );
	$coupon->set_usage_limit( 1 );
	$coupon->set_date_expires( strtotime( '+30 days' ) );
	if ( is_email( $contact ) ) {
		$coupon->set_email_restrictions( [ strtolower( $contact ) ] );
	}
	$coupon->save();

	// Send welcome email if a valid email address was provided
	if ( is_email( $contact ) ) {
		$shop_name = get_bloginfo( 'name' );
		$shop_url  = class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' );
		$subject   = 'Your 10% discount code — ' . $shop_name;
		$message   = '
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#f7f7f7;font-family:Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f7f7f7;padding:40px 0;">
    <tr><td align="center">
      <table width="560" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;max-width:560px;width:100%;">

        <tr><td style="background:#cb3592;padding:36px 40px;text-align:center;">
          <p style="margin:0 0 6px;font-size:12px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.7);">Limited Time Offer</p>
          <p style="margin:0;font-size:42px;font-weight:900;color:#ffffff;line-height:1;">10% OFF</p>
          <p style="margin:6px 0 0;font-size:18px;color:rgba(255,255,255,.85);">Your First Pair</p>
        </td></tr>

        <tr><td style="padding:36px 40px;">
          <p style="margin:0 0 16px;font-size:16px;color:#333;">Welcome to ' . esc_html( $shop_name ) . ' — here\'s a little gift to get you started.</p>
          <p style="margin:0 0 24px;font-size:15px;color:#666;">Your personalised discount code is ready. Use it at checkout to get 10% off your first pair.</p>

          <table width="100%" cellpadding="0" cellspacing="0" style="background:#f7f7f7;border-radius:8px;margin-bottom:28px;">
            <tr><td style="padding:20px;text-align:center;">
              <p style="margin:0 0 8px;font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#999;">Your discount code</p>
              <p style="margin:0;font-size:26px;font-weight:900;letter-spacing:.06em;color:#cb3592;">' . esc_html( $code ) . '</p>
            </td></tr>
          </table>

          <p style="margin:0 0 8px;font-size:14px;color:#666;">How to use it:</p>
          <ol style="margin:0 0 28px;padding-left:20px;color:#666;font-size:14px;line-height:1.8;">
            <li>Browse the collection and pick your favourite pair</li>
            <li>Add to cart and proceed to checkout</li>
            <li>Paste <strong style="color:#333;">' . esc_html( $code ) . '</strong> in the discount field</li>
          </ol>

          <table width="100%" cellpadding="0" cellspacing="0">
            <tr><td align="center">
              <a href="' . esc_url( $shop_url ) . '" style="display:inline-block;padding:14px 36px;background:#cb3592;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;border-radius:6px;">Browse Socks</a>
            </td></tr>
          </table>
        </td></tr>

        <tr><td style="padding:20px 40px 28px;border-top:1px solid #f0f0f0;">
          <p style="margin:0 0 6px;font-size:12px;color:#bbb;">Terms: new customers only · one use per account · valid 30 days · can be combined with other promotions.</p>
          <p style="margin:0;font-size:12px;color:#bbb;">© ' . date( 'Y' ) . ' ' . esc_html( $shop_name ) . '</p>
        </td></tr>

      </table>
    </td></tr>
  </table>
</body>
</html>';

		add_filter( 'wp_mail_content_type', function() { return 'text/html'; } );
		wp_mail( $contact, $subject, $message, [ 'From: ' . $shop_name . ' <' . get_option( 'admin_email' ) . '>' ] );
	}

	wp_send_json_success( [ 'code' => $code ] );
}

// ─── Suppress "added to cart" notices ───────────────────────────────────────
add_filter( 'wc_add_to_cart_message_html', '__return_empty_string' );
