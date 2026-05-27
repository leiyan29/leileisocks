<?php defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	global $product;

	$main_img_id = $product->get_image_id();
	$gallery_ids = $product->get_gallery_image_ids();
	$all_img_ids = $main_img_id ? array_merge( [ $main_img_id ], $gallery_ids ) : $gallery_ids;
	$main_src    = $main_img_id
		? wp_get_attachment_image_url( $main_img_id, 'woocommerce_single' )
		: wc_placeholder_img_src( 'woocommerce_single' );
?>

<main class="lls-product-page">
<div class="lls-product-container">

	<!-- Breadcrumb -->
	<nav class="lls-breadcrumb" aria-label="breadcrumb">
		<a href="<?php echo esc_url( home_url() ); ?>">Home</a>
		<span>/</span>
		<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>">Shop</a>
		<span>/</span>
		<span><?php the_title(); ?></span>
	</nav>

	<!-- Two-column layout -->
	<div class="lls-product-layout">

		<!-- ── LEFT: Gallery ── -->
		<div class="lls-product-gallery">
			<div class="lls-gallery-main">
				<img id="lls-main-img"
					src="<?php echo esc_url( $main_src ); ?>"
					alt="<?php the_title_attribute(); ?>"
					class="lls-main-img">
				<?php if ( count( $all_img_ids ) > 1 ) : ?>
				<button type="button" class="lls-gallery-arrow lls-gallery-prev" aria-label="Previous image">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="20" height="20" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
				</button>
				<button type="button" class="lls-gallery-arrow lls-gallery-next" aria-label="Next image">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="20" height="20" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
				</button>
				<?php endif; ?>
				<button type="button" class="lls-gallery-fav" aria-label="Add to favourites" aria-pressed="false" data-product-id="<?php echo esc_attr( get_the_ID() ); ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
				</button>
			</div>

			<?php if ( count( $all_img_ids ) > 1 ) : ?>
			<div class="lls-gallery-thumbs">
				<?php foreach ( $all_img_ids as $i => $img_id ) :
					$thumb = wp_get_attachment_image_url( $img_id, 'thumbnail' );
					$full  = wp_get_attachment_image_url( $img_id, 'woocommerce_single' );
					if ( ! $thumb || ! $full ) continue;
				?>
				<button type="button"
					class="lls-thumb<?php echo $i === 0 ? ' active' : ''; ?>"
					data-full="<?php echo esc_url( $full ); ?>"
					aria-label="Product image <?php echo $i + 1; ?>">
					<img src="<?php echo esc_url( $thumb ); ?>" alt="">
				</button>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<!-- ── LEILEISOCKS' INSPIRATIONS ── -->
			<div class="lls-left-sections">
				<div class="lls-left-block lls-inspiration-block">
					<div class="lls-inspiration-heading">LeiLeiSocks' Inspirations</div>
					<p class="lls-inspiration-intro">Every pair of Lei Lei Socks tells a story. We design each pattern by drawing from the world around us — the textures of nature, the energy of street culture, the quiet beauty of everyday objects that most people walk right past.</p>
					<p class="lls-inspiration-intro">This design was born from a moment of wonder — a shape, a scene, a feeling we wanted to carry with us every step of the day. We believe your socks should spark a conversation, not just fill a drawer.</p>
					<div class="lls-inspiration-features">
						<div class="lls-inspiration-feature">
							<span class="lls-inspiration-feature-label">Original Artwork</span>
							<span class="lls-inspiration-feature-desc">Every pattern is designed in-house — you won't find it anywhere else.</span>
						</div>
						<div class="lls-inspiration-feature">
							<span class="lls-inspiration-feature-label">Eco-Friendly Dyes</span>
							<span class="lls-inspiration-feature-desc">Colours printed with low-impact dyes that stay vivid wash after wash.</span>
						</div>
						<div class="lls-inspiration-feature">
							<span class="lls-inspiration-feature-label">Crafted to Last</span>
							<span class="lls-inspiration-feature-desc">Reinforced heel &amp; toe, ribbed cuff, seamless toe closure — built for real life.</span>
						</div>
						<div class="lls-inspiration-feature">
							<span class="lls-inspiration-feature-label">Made with Purpose</span>
							<span class="lls-inspiration-feature-desc">A portion of every sale supports local artists and sustainable production.</span>
						</div>
					</div>
				</div>


			</div>
		</div>

		<!-- ── RIGHT: Product info ── -->
		<div class="lls-product-info">

			<h1 class="lls-product-title"><?php the_title(); ?></h1>

			<div class="lls-product-price">
				<?php echo $product->get_price_html(); ?>
			</div>

			<?php if ( $product->get_short_description() ) : ?>
			<div class="lls-product-short-desc">
				<?php echo wpautop( wp_kses_post( $product->get_short_description() ) ); ?>
			</div>
			<?php endif; ?>

			<!-- ── Size picker (always shown) ── -->
			<div class="lls-size-section">
				<p class="lls-size-label">Select Your Size:</p>
				<div class="lls-size-buttons">
					<button type="button" class="lls-size-btn" data-size="Medium (36-41)">
						<span class="lls-size-name">Medium</span>
						<span class="lls-size-eu">EU 36–41</span>
					</button>
					<button type="button" class="lls-size-btn" data-size="Large (40-45)">
						<span class="lls-size-name">Large</span>
						<span class="lls-size-eu">EU 40–45</span>
					</button>
				</div>
				<p class="lls-size-hint" id="lls-size-hint" style="display:none">
					Please select a size before adding to cart.
				</p>
			</div>

			<!-- ── Add to cart ── -->
			<div class="lls-product-form">
				<?php
				// Inject selected size into the cart form via hidden input
				add_action( 'woocommerce_before_add_to_cart_button', function() {
					echo '<input type="hidden" name="lls_selected_size" id="lls-selected-size" value="">';
				});
				woocommerce_template_single_add_to_cart();
				?>
			</div>

			<!-- ── Feature pills ── -->
			<ul class="lls-feature-pills">
				<li>One Size Fits Most</li>
				<li>Premium Combed Cotton</li>
				<li>Reinforced Heel &amp; Toe</li>
				<li>Made with Care</li>
			</ul>

			<!-- ── Details (always open) ── -->
			<div class="lls-product-details">

				<?php if ( get_the_content() ) : ?>
				<div class="lls-detail-block">
					<div class="lls-detail-heading">Description</div>
					<div class="lls-detail-body"><?php the_content(); ?></div>
				</div>
				<?php endif; ?>

				<div class="lls-detail-block">
					<div class="lls-detail-heading">Size Guide</div>
					<div class="lls-detail-body">
						<table class="lls-size-table">
							<thead><tr><th>Size</th><th>EU</th><th>Best for</th></tr></thead>
							<tbody>
								<tr><td><strong>Medium</strong></td><td>36–41</td><td>Women S–L · Men XS–M</td></tr>
								<tr><td><strong>Large</strong></td><td>40–45</td><td>Women XL+ · Men M–XL</td></tr>
							</tbody>
						</table>
					</div>
				</div>

				<div class="lls-detail-block">
					<div class="lls-detail-heading">Material &amp; Care</div>
					<div class="lls-detail-body">
						<ul class="lls-care-list">
							<li>80% combed cotton · 17% polyamide · 3% elastane</li>
							<li>Machine wash cold 30 °C</li>
							<li>Do not bleach · Tumble dry low</li>
							<li>Do not iron directly on print</li>
						</ul>
					</div>
				</div>

				<div class="lls-detail-block">
					<div class="lls-detail-heading">Shipping &amp; Returns</div>
					<div class="lls-detail-body">
						<ul class="lls-care-list">
							<li>Free standard shipping on orders over $50 CAD</li>
							<li>Standard delivery: 5–8 business days</li>
							<li>Express delivery: 2–3 business days</li>
							<li>Ships across Canada &amp; to the United States</li>
							<li>Hassle-free returns within 30 days of delivery</li>
							<li>Items must be unworn and in original packaging</li>
						</ul>
					</div>
				</div>

			</div>

		</div><!-- .lls-product-info -->
	</div><!-- .lls-product-layout -->

	<!-- Reviews (full-width, below both columns) -->
	<?php if ( get_option( 'woocommerce_enable_reviews' ) !== 'no' ) : ?>
	<?php
	$product_slug   = get_post_field( 'post_name', get_the_ID() );
	$static_reviews = lls_get_product_reviews( $product_slug );
	$rating_count   = $product->get_rating_count();
	$average        = $product->get_average_rating();
	$display_score  = $rating_count > 0 ? number_format( (float) $average, 1 ) : '5.0';
	$display_count  = $rating_count + count( $static_reviews );
	?>
	<div class="lls-reviews">

		<!-- ── Title row ── -->
		<div class="lls-reviews-top">
			<h2 class="lls-reviews-section-title">Reviews</h2>
			<div class="lls-reviews-headline-score">
				<div class="lls-reviews-headline-stars" aria-label="5 out of 5 stars">
					<?php for ( $i = 0; $i < 5; $i++ ) : ?>
					<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="lls-reviews-headline-star">
						<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
					</svg>
					<?php endfor; ?>
				</div>
				<span class="lls-reviews-headline-avg"><?php echo esc_html( $display_score ); ?></span>
				<span class="lls-reviews-headline-count">(<?php echo esc_html( $display_count ); ?>)</span>
			</div>
		</div>

		<!-- ── Two-column body ── -->
		<div class="lls-reviews-body">

			<!-- Left sidebar -->
			<aside class="lls-reviews-sidebar">

				<!-- Fit slider -->
				<div class="lls-fit-block">
					<p class="lls-fit-title">Fits true to size</p>
					<div class="lls-fit-track" aria-hidden="true">
						<span class="lls-fit-tick"></span>
						<span class="lls-fit-tick"></span>
						<span class="lls-fit-tick lls-fit-tick--active"></span>
						<span class="lls-fit-tick"></span>
						<span class="lls-fit-tick"></span>
					</div>
					<div class="lls-fit-labels">
						<span>Small</span><span>True to size</span><span>Large</span>
					</div>
				</div>

				<!-- Search -->
				<div class="lls-reviews-search-wrap">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lls-reviews-search-icon" aria-hidden="true">
						<circle cx="11" cy="11" r="8"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
					<input type="text" placeholder="Search Reviews" class="lls-reviews-search-input" id="lls-review-search" aria-label="Search reviews">
				</div>

				<!-- Filter accordions -->
				<div class="lls-review-filters">
					<details class="lls-filter-group">
						<summary class="lls-filter-summary">
							<span>Star rating</span>
							<svg class="lls-filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
						</summary>
						<div class="lls-filter-body">
							<label class="lls-filter-opt"><input type="checkbox" value="5"> ★★★★★ (5)</label>
							<label class="lls-filter-opt"><input type="checkbox" value="4"> ★★★★☆ (4)</label>
							<label class="lls-filter-opt"><input type="checkbox" value="3"> ★★★☆☆ (3)</label>
						</div>
					</details>
					<details class="lls-filter-group">
						<summary class="lls-filter-summary">
							<span>Size</span>
							<svg class="lls-filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
						</summary>
						<div class="lls-filter-body">
							<label class="lls-filter-opt"><input type="checkbox" value="S"> S</label>
							<label class="lls-filter-opt"><input type="checkbox" value="M"> M</label>
							<label class="lls-filter-opt"><input type="checkbox" value="L"> L</label>
						</div>
					</details>
				</div>

			</aside>

			<!-- Right: reviews list -->
			<div class="lls-reviews-main">

				<!-- List header -->
				<div class="lls-reviews-list-header">
					<span class="lls-reviews-showing">Showing <?php echo esc_html( $display_count ); ?> of <?php echo esc_html( $display_count ); ?> reviews</span>
					<div class="lls-reviews-sort-wrap">
						Sort by: <strong>Highest to Lowest Rating</strong>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" width="14" height="14" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
					</div>
				</div>

				<!-- Product-specific static reviews -->
				<div class="lls-review-list">

					<?php foreach ( $static_reviews as $r ) :
						$stars_label = esc_attr( $r['stars'] ) . ' out of 5 stars';
						$stars_html  = str_repeat( '★', $r['stars'] ) . str_repeat( '☆', 5 - $r['stars'] );
					?>
					<article class="lls-review-item">
						<div class="lls-review-item-top">
							<span class="lls-review-stars-row" aria-label="<?php echo $stars_label; ?>"><?php echo $stars_html; ?></span>
							<time class="lls-review-date"><?php echo esc_html( $r['date'] ); ?></time>
						</div>
						<h4 class="lls-review-headline"><?php echo esc_html( $r['title'] ); ?></h4>
						<p class="lls-review-body"><?php echo esc_html( $r['body'] ); ?></p>
						<p class="lls-review-author-line"><?php echo esc_html( $r['author'] ); ?> &middot; <?php echo esc_html( $r['city'] ); ?></p>
						<div class="lls-review-actions">
							<button class="lls-review-helpful" aria-label="Mark as helpful">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="16" height="16"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3H14z"/><path d="M7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg>
								<?php echo esc_html( $r['helpful'] ); ?>
							</button>
							<button class="lls-review-comment">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="16" height="16"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
								Leave a comment
							</button>
						</div>
					</article>
					<?php endforeach; ?>

				</div><!-- .lls-review-list -->

				<?php comments_template(); ?>

			</div><!-- .lls-reviews-main -->

		</div><!-- .lls-reviews-body -->

	</div><!-- .lls-reviews -->
	<?php endif; ?>

	<!-- Related products -->
	<?php
	$related_ids = wc_get_related_products( $product->get_id(), 4 );
	if ( $related_ids ) :
		$related_products = array_filter( array_map( 'wc_get_product', $related_ids ) );
	?>
	<section class="lls-related">
		<h2 class="lls-related-title">You might also like</h2>
		<div class="lls-related-grid">
			<?php foreach ( $related_products as $rp ) : ?>
			<a href="<?php echo esc_url( get_permalink( $rp->get_id() ) ); ?>" class="lls-related-card">
				<div class="lls-related-img-wrap">
					<?php echo $rp->get_image( 'woocommerce_thumbnail', [ 'class' => 'lls-related-img' ] ); ?>
				</div>
				<div class="lls-related-name"><?php echo esc_html( $rp->get_name() ); ?></div>
				<div class="lls-related-price"><?php echo $rp->get_price_html(); ?></div>
			</a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

</div><!-- .lls-product-container -->
</main>

<script>
(function () {

	/* ── Gallery (thumbs + arrows) ── */
	(function () {
		var mainImg = document.getElementById('lls-main-img');
		var thumbs  = Array.from(document.querySelectorAll('.lls-thumb'));
		var images  = thumbs.map(function (b) { return b.dataset.full; });
		var current = 0;

		function goTo(idx) {
			if (!images.length) return;
			current = (idx + images.length) % images.length;
			if (mainImg) mainImg.src = images[current];
			thumbs.forEach(function (b, i) {
				b.classList.toggle('active', i === current);
			});
		}

		thumbs.forEach(function (btn, i) {
			btn.addEventListener('click', function () { goTo(i); });
		});

		var prev = document.querySelector('.lls-gallery-prev');
		var next = document.querySelector('.lls-gallery-next');
		if (prev) prev.addEventListener('click', function () { goTo(current - 1); });
		if (next) next.addEventListener('click', function () { goTo(current + 1); });
	}());

	/* ── Size picker ── */
	var sizeInput = document.getElementById('lls-selected-size');
	var hint      = document.getElementById('lls-size-hint');

	document.querySelectorAll('.lls-size-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			document.querySelectorAll('.lls-size-btn').forEach(function (b) { b.classList.remove('active'); });
			btn.classList.add('active');
			if (sizeInput) sizeInput.value = btn.dataset.size || btn.textContent.trim();
			if (hint) hint.style.display = 'none';
		});
	});

	/* ── Favourite button ── */
	(function () {
		var btn = document.querySelector('.lls-gallery-fav');
		if (!btn) return;
		var pid = btn.dataset.productId || '';
		var key = 'lls_fav_' + pid;
		var active = localStorage.getItem(key) === '1';
		if (active) { btn.classList.add('lls-fav-active'); btn.setAttribute('aria-pressed', 'true'); }
		btn.addEventListener('click', function () {
			active = !active;
			btn.classList.toggle('lls-fav-active', active);
			btn.setAttribute('aria-pressed', active ? 'true' : 'false');
			localStorage.setItem(key, active ? '1' : '0');
			window.dispatchEvent(new Event('llsFavUpdated'));
			if (typeof window.llsUpdateHeaderFav === 'function') window.llsUpdateHeaderFav();
		});
	}());

	/* ── Guard: require size before add-to-cart ── */
	var form = document.querySelector('.lls-product-form form');
	if (form) {
		form.addEventListener('submit', function (e) {
			if (sizeInput && !sizeInput.value) {
				e.preventDefault();
				if (hint) hint.style.display = 'block';
				document.querySelector('.lls-size-section').scrollIntoView({ behavior: 'smooth', block: 'center' });
			}
		});
	}

})();
</script>

<?php endwhile; ?>
<?php get_footer(); ?>
