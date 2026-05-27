<?php get_header(); ?>

<!-- ═══════════════════════════════════════════════════════════
     HERO SLIDER  (5 slides)
═══════════════════════════════════════════════════════════ -->
<section class="hero" id="hero" aria-label="Featured campaigns">

	<!-- Slide 1 — Bagel socks, two people touching feet, warm & fun -->
	<div class="hero-slide hero-slide--1 active" role="group" aria-label="Slide 1 of 5">
		<div class="hero-slide-bg" style="background-image:url('<?php echo get_template_directory_uri(); ?>/assets/images/hero/hero-1.jpg')"></div>
		<div class="hero-slide-content">
			<div class="container">
				<div class="hero-text-wrap">
					<p class="hero-eyebrow">New Collection · 2025</p>
					<h1 class="hero-title">Socks that bring<br><em>people together.</em></h1>
					<div class="hero-actions">
						<a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' ) ); ?>" class="btn btn-white">SHOP NOW</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Slide 2 — Dragon socks, two people jumping outdoors, energetic -->
	<div class="hero-slide hero-slide--2" role="group" aria-label="Slide 2 of 5">
		<div class="hero-slide-bg" style="background-image:url('<?php echo get_template_directory_uri(); ?>/assets/images/hero/hero-2.jpg')"></div>
		<div class="hero-slide-content">
			<div class="container">
				<div class="hero-text-wrap">
					<p class="hero-eyebrow">Bold Designs · Made to Move</p>
					<h1 class="hero-title">Jump into your<br><em>next adventure.</em></h1>
					<div class="hero-actions">
						<a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' ) ); ?>" class="btn btn-white">SHOP NOW</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Slide 3 — Dragon socks raised up, darkened for consistency -->
	<div class="hero-slide hero-slide--3" role="group" aria-label="Slide 3 of 5">
		<div class="hero-slide-bg" style="background-image:url('<?php echo get_template_directory_uri(); ?>/assets/images/hero/hero-3.jpg')"></div>
		<div class="hero-slide-content">
			<div class="container">
				<div class="hero-text-wrap">
					<p class="hero-eyebrow">Wear Your Personality</p>
					<h1 class="hero-title">Life's too short<br><em>for boring socks.</em></h1>
					<div class="hero-actions">
						<a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' ) ); ?>" class="btn btn-white">SHOP NOW</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Slide 4 — Bagel socks with white Adidas, outdoor garden, street style -->
	<div class="hero-slide hero-slide--4" role="group" aria-label="Slide 4 of 5">
		<div class="hero-slide-bg" style="background-image:url('<?php echo get_template_directory_uri(); ?>/assets/images/hero/hero-4.jpg')"></div>
		<div class="hero-slide-content">
			<div class="container">
				<div class="hero-text-wrap">
					<p class="hero-eyebrow">Style Starts at Your Ankles</p>
					<h1 class="hero-title">Every outfit<br><em>deserves a story.</em></h1>
					<div class="hero-actions">
						<a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' ) ); ?>" class="btn btn-white">SHOP NOW</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Slide 5 — Full collection flatlay with brand packaging -->
	<div class="hero-slide hero-slide--5" role="group" aria-label="Slide 5 of 5">
		<div class="hero-slide-bg" style="background-image:url('<?php echo get_template_directory_uri(); ?>/assets/images/hero/hero-5.jpg')"></div>
		<div class="hero-slide-content">
			<div class="container">
				<div class="hero-text-wrap">
					<p class="hero-eyebrow">The Full Collection · In Stock Now</p>
					<h1 class="hero-title">One collection.<br><em>Endless personalities.</em></h1>
					<div class="hero-actions">
						<a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' ) ); ?>" class="btn btn-white">SHOP NOW</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Prev / Next -->
	<button class="hero-nav hero-nav--prev" id="heroPrev" aria-label="Previous slide">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
			<polyline points="15 18 9 12 15 6"></polyline>
		</svg>
	</button>
	<button class="hero-nav hero-nav--next" id="heroNext" aria-label="Next slide">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
			<polyline points="9 18 15 12 9 6"></polyline>
		</svg>
	</button>

	<!-- Dots -->
	<div class="hero-dots" role="tablist" aria-label="Slide navigation">
		<button class="hero-dot active" role="tab" aria-selected="true"  data-slide="0" aria-label="Go to slide 1"></button>
		<button class="hero-dot"        role="tab" aria-selected="false" data-slide="1" aria-label="Go to slide 2"></button>
		<button class="hero-dot"        role="tab" aria-selected="false" data-slide="2" aria-label="Go to slide 3"></button>
		<button class="hero-dot"        role="tab" aria-selected="false" data-slide="3" aria-label="Go to slide 4"></button>
		<button class="hero-dot"        role="tab" aria-selected="false" data-slide="4" aria-label="Go to slide 5"></button>
	</div>

</section>

<!-- ═══════════════════════════════════════════════════════════
     BRAND / ABOUT STRIP
═══════════════════════════════════════════════════════════ -->
<section class="brand-section">
	<div class="brand-inner">
		<div class="brand-visual">
			<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/product_example_shop.jpg" alt="Lei Lei Socks" class="brand-img">
		</div>
		<div class="brand-content">
			<h2 class="brand-title">
				<span class="brand-we">We are</span>
				<span class="brand-name">Lei Lei</span>
				<span class="brand-socks">Socks</span>
			</h2>
			<p>We design socks inspired by the vibrant energy of Vancouver — created by an international team that brings global creativity to every pair. Our socks combine bold design with exceptional comfort and lasting durability, made to support every step of an active lifestyle.</p>
			<p>From the streets of Vancouver to your doorstep, each design tells a story. Whether you're into bagels, dragons, or seaplanes — there's a pair made for you.</p>
			<a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn btn-primary" style="margin-top: 32px;">Our Story</a>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     FEATURES BAR
═══════════════════════════════════════════════════════════ -->

<!-- ═══════════════════════════════════════════════════════════
     PRODUCTS SECTION
═══════════════════════════════════════════════════════════ -->
<section class="products-section">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">Available Now</h2>
			<a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' ) ); ?>" class="section-viewall">
				View All
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="16" height="16">
					<line x1="5" y1="12" x2="19" y2="12"></line>
					<polyline points="12 5 19 12 12 19"></polyline>
				</svg>
			</a>
		</div>

		<div class="products-grid">
			<?php
			if ( class_exists( 'WooCommerce' ) ) :
				$products = wc_get_products( [ 'limit' => 6, 'status' => 'publish' ] );
				foreach ( $products as $product ) :
					$is_sold_out = ! $product->is_in_stock();
					?>
					<?php
						$gallery_ids = $product->get_gallery_image_ids();
						$img2_url    = ! empty( $gallery_ids ) ? wp_get_attachment_image_url( $gallery_ids[0], 'woocommerce_thumbnail' ) : '';
						?>
					<article class="product-card">
						<div class="product-card-img">
							<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
								<?php echo $product->get_image( 'woocommerce_thumbnail', [ 'class' => 'product-img-1' ] ); ?>
								<?php if ( $img2_url ) : ?>
									<img src="<?php echo esc_url( $img2_url ); ?>" alt="" class="product-img-2" loading="lazy" aria-hidden="true">
								<?php endif; ?>
							</a>
							<?php if ( $is_sold_out ) : ?>
								<span class="product-badge badge-soldout">Sold Out</span>
							<?php elseif ( $product->is_featured() ) : ?>
								<span class="product-badge badge-new">New</span>
							<?php endif; ?>
							<?php if ( ! $is_sold_out ) : ?>
								<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="product-quick-add">View</a>
							<?php endif; ?>
						</div>
						<div class="product-card-body">
							<h3 class="product-card-name">
								<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
							</h3>
							<div class="product-card-price">
								<?php if ( $is_sold_out ) : ?>
									<span class="sold-out-text">Sold Out</span>
								<?php else : ?>
									<?php echo $product->get_price_html(); ?>
								<?php endif; ?>
							</div>
						</div>
					</article>
					<?php
				endforeach;
			else :
				foreach ( leileisocks_demo_products() as $product ) :
					$is_sold_out = $product['badge'] === 'Sold Out';
					?>
					<article class="product-card">
						<div class="product-card-img">
							<a href="<?php echo esc_url( $product['link'] ); ?>">
								<img src="<?php echo esc_url( $product['img'] ); ?>" alt="<?php echo esc_attr( $product['name'] ); ?>" class="product-img-1" loading="lazy">
								<img src="<?php echo esc_url( $product['img2'] ); ?>" alt="" class="product-img-2" loading="lazy" aria-hidden="true">
							</a>
							<?php if ( $product['badge'] ) : ?>
								<span class="product-badge <?php echo $is_sold_out ? 'badge-soldout' : ( $product['badge'] === 'New' ? 'badge-new' : 'badge-hot' ); ?>">
									<?php echo esc_html( $product['badge'] ); ?>
								</span>
							<?php endif; ?>
							<button class="product-wishlist" aria-label="Add to wishlist">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="16" height="16">
									<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
								</svg>
							</button>
							<?php if ( ! $is_sold_out ) : ?>
								<button class="product-quick-add">Add to Cart</button>
							<?php endif; ?>
						</div>
						<div class="product-card-body">
							<h3 class="product-card-name">
								<a href="<?php echo esc_url( $product['link'] ); ?>"><?php echo esc_html( $product['name'] ); ?></a>
							</h3>
							<div class="product-card-price">
								<?php if ( $is_sold_out ) : ?>
									<span class="sold-out-text">Sold Out</span>
								<?php else : ?>
									<span class="price"><?php echo esc_html( $product['price'] ); ?></span>
								<?php endif; ?>
							</div>
						</div>
					</article>
					<?php
				endforeach;
			endif;
			?>
		</div>

		<div class="products-cta">
			<a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/socks' ) ); ?>" class="btn btn-primary">See All Socks</a>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     PROMO BANNER — 10% OFF FIRST PAIR
═══════════════════════════════════════════════════════════ -->
<section class="promo-banner">
	<div class="promo-banner-bg" aria-hidden="true"></div>
	<div class="container">
		<div class="promo-inner">
			<div class="promo-content">
				<p class="promo-eyebrow">Limited Time Offer</p>
				<h2 class="promo-title">
					<span class="promo-percent">10% OFF</span><br>
					your first pair!
				</h2>
				<p class="promo-sub">New customers only.</p>
				<a href="<?php echo esc_url( home_url( '/welcome10' ) ); ?>" class="btn btn-white">Get Now</a>
			</div>
			<div class="promo-visual" aria-hidden="true">
				<video class="promo-video" autoplay loop muted playsinline>
					<source src="<?php echo get_template_directory_uri(); ?>/assets/images/animation/hanging_socks_vector_v1.mp4" type="video/mp4">
				</video>
			</div>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     BESTSELLERS
═══════════════════════════════════════════════════════════ -->
<section class="bestsellers-section">
	<div class="container">

		<div class="section-header">
			<h2 class="section-title">Bestsellers</h2>
			<a href="<?php echo esc_url( get_term_link( get_term_by( 'slug', 'bestsellers', 'product_tag' ) ) ); ?>" class="section-viewall">
				View All
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="16" height="16">
					<line x1="5" y1="12" x2="19" y2="12"></line>
					<polyline points="12 5 19 12 12 19"></polyline>
				</svg>
			</a>
		</div>

		<div class="products-grid">
			<?php
			if ( class_exists( 'WooCommerce' ) ) :
				$bestsellers = array_filter( array_map( 'wc_get_product', [ 22, 13, 25, 16 ] ) );
				foreach ( $bestsellers as $product ) :
					$is_sold_out = ! $product->is_in_stock();
					$gallery_ids = $product->get_gallery_image_ids();
					$img2_url    = ! empty( $gallery_ids ) ? wp_get_attachment_image_url( $gallery_ids[0], 'woocommerce_thumbnail' ) : '';
					?>
					<article class="product-card">
						<div class="product-card-img">
							<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
								<?php echo $product->get_image( 'woocommerce_thumbnail', [ 'class' => 'product-img-1' ] ); ?>
								<?php if ( $img2_url ) : ?>
									<img src="<?php echo esc_url( $img2_url ); ?>" alt="" class="product-img-2" loading="lazy" aria-hidden="true">
								<?php endif; ?>
							</a>
							<?php if ( $is_sold_out ) : ?>
								<span class="product-badge badge-soldout">Sold Out</span>
							<?php elseif ( $product->is_featured() ) : ?>
								<span class="product-badge badge-new">New</span>
							<?php endif; ?>
							<?php if ( ! $is_sold_out ) : ?>
								<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="product-quick-add">View</a>
							<?php endif; ?>
						</div>
						<div class="product-card-body">
							<h3 class="product-card-name">
								<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a> <span class="trending-fire">(🔥Trending)</span>
							</h3>
							<div class="product-card-price">
								<?php if ( $is_sold_out ) : ?>
									<span class="sold-out-text">Sold Out</span>
								<?php else : ?>
									<?php echo $product->get_price_html(); ?>
								<?php endif; ?>
							</div>
						</div>
					</article>
					<?php
				endforeach;
			endif;
			?>
		</div>

	</div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     ARTIST COLLABORATION
═══════════════════════════════════════════════════════════ -->
<section class="artist-collab-section">
	<div class="artist-collab-inner">
		<div class="artist-collab-image">
			<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/pexels-collaborate_two_persons.jpg" alt="Two persons collaborating on sock designs" loading="lazy">
		</div>
		<div class="artist-collab-text">
			<p class="section-eyebrow">Collaboration</p>
			<h2 class="section-title">Lei Lei Socks with Local Artists</h2>
			<p>We partner with talented local artists to bring limited-edition designs to life - wearable art that supports the creative community. Each collection tells a story, from concept to your doorstep.</p>
			<a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="btn btn-primary">Artist Collections</a>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     CUSTOM SOCKS CTA — DESIGN STUDIO
═══════════════════════════════════════════════════════════ -->
<section class="custom-section">
	<div class="custom-section-inner">
		<div class="custom-content">
			<p class="custom-eyebrow">Design Studio</p>
			<h2>Create your own<br>sock design with us!</h2>
			<p>Perfect for gifts, teams, events, brands, and businesses - turn your ideas into wearable art with custom-designed socks made just for you. Start with one design or create a full collection today.</p>
			<div class="custom-actions">
				<a href="<?php echo esc_url( home_url( '/custom' ) ); ?>" class="btn btn-primary">Design Your Socks</a>
			</div>
			<div class="custom-trust">
				<div class="trust-item">✓ Min. 30 pairs</div>
				<div class="trust-item">✓ 18–21 day turnaround</div>
				<div class="trust-item">✓ Full color printing</div>
			</div>
		</div>
		<div class="custom-visual" aria-hidden="true">
			<video class="custom-video" autoplay muted loop playsinline>
				<source src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/animation/sock_design_customize_banner_V1.mp4" type="video/mp4">
			</video>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     TESTIMONIALS / SOCIAL PROOF
═══════════════════════════════════════════════════════════ -->
<section class="testimonials-section">
	<div class="container">
		<h2 class="section-title" style="text-align:center; margin-bottom: 32px;">What our community says</h2>
		<div class="testimonials-grid">
			<div class="testimonial-card">
				<div class="testimonial-stars">★★★★★</div>
				<p>"These are the most comfortable and fun socks I've ever owned. The bagel design is hilarious and everyone at the office loves them!"</p>
				<div class="testimonial-author">
					<strong>Sarah K.</strong>
					<span>Vancouver, BC</span>
				</div>
			</div>
			<div class="testimonial-card">
				<div class="testimonial-stars">★★★★★</div>
				<p>"Ordered custom socks for our whole team and they arrived looking incredible. Quality is top-notch and shipping was super fast."</p>
				<div class="testimonial-author">
					<strong>Marcus T.</strong>
					<span>Toronto, ON</span>
				</div>
			</div>
			<div class="testimonial-card">
				<div class="testimonial-stars">★★★★★</div>
				<p>"Best gift idea ever. Bought three pairs as birthday gifts and every person asked me where I got them. Will definitely order again!"</p>
				<div class="testimonial-author">
					<strong>Emi L.</strong>
					<span>Montreal, QC</span>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     BLOG PREVIEW
═══════════════════════════════════════════════════════════ -->
<section class="blog-section">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">From the Blog</h2>
			<a href="<?php echo esc_url( home_url( '/blog' ) ); ?>" class="section-viewall">
				All Posts
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="16" height="16">
					<line x1="5" y1="12" x2="19" y2="12"></line>
					<polyline points="12 5 19 12 12 19"></polyline>
				</svg>
			</a>
		</div>
		<div class="blog-grid">
			<?php
			$blog_posts = [
				[
					'img'      => get_template_directory_uri() . '/assets/images/blog/blog-2.jpg',
					'cat'      => 'Style Guide',
					'title'    => '5 Ways to Style Bold Socks Without Looking Like a Clown',
					'excerpt'  => 'Bold socks are having a moment — but pulling them off takes confidence and the right outfit combo. We break it all down.',
					'date'     => 'May 8, 2025',
				],
				[
					'img'      => get_template_directory_uri() . '/assets/images/blog/blog-3.jpg',
					'cat'      => 'Behind the Scenes',
					'title'    => 'How We Design Each Collection - From Sketch to Sock',
					'excerpt'  => 'Every design starts with a story. Take a look inside our creative process and meet the team behind your favourite pairs.',
					'date'     => 'April 22, 2025',
				],
				[
					'img'      => get_template_directory_uri() . '/assets/images/blog/blog-4.jpg',
					'cat'      => 'Gift Ideas',
					'title'    => 'The Perfect Gift Guide: Socks for Every Personality',
					'excerpt'  => 'From the foodie to the adventurer — find a pair that matches every person on your gift list this season.',
					'date'     => 'April 10, 2025',
				],
			];
			foreach ( $blog_posts as $post ) : ?>
			<article class="blog-card">
				<a href="<?php echo esc_url( home_url( '/blog' ) ); ?>" class="blog-card-img-wrap">
					<img src="<?php echo esc_url( $post['img'] ); ?>" alt="<?php echo esc_attr( $post['title'] ); ?>" loading="lazy" class="blog-card-img">
				</a>
				<div class="blog-card-body">
					<span class="blog-cat"><?php echo esc_html( $post['cat'] ); ?></span>
					<h3 class="blog-card-title">
						<a href="<?php echo esc_url( home_url( '/blog' ) ); ?>"><?php echo esc_html( $post['title'] ); ?></a>
					</h3>
					<p class="blog-card-excerpt"><?php echo esc_html( $post['excerpt'] ); ?></p>
					<span class="blog-date"><?php echo esc_html( $post['date'] ); ?></span>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     INSTAGRAM / UGC STRIP
     Images: product_example_1 through product_example_6
═══════════════════════════════════════════════════════════ -->
<section class="insta-section">
	<div class="container">
		<div class="insta-header">
			<h2>#LeiLeiSocks</h2>
			<a href="https://instagram.com" class="insta-link" target="_blank" rel="noopener">Follow us on Instagram →</a>
		</div>
	</div>
	<div class="insta-grid" aria-label="Instagram gallery">
		<?php
		$ugc_base = get_template_directory_uri() . '/assets/images/ugc/';
		$ugc_imgs = [ 'ugc-1.jpg', 'ugc-6.jpg', 'ugc-3.jpg', 'ugc-4.jpg', 'product_example_10.jpg', 'product_example_15.jpg' ];
		foreach ( $ugc_imgs as $filename ) :
			?>
			<a href="https://instagram.com" class="insta-item" target="_blank" rel="noopener">
				<img src="<?php echo $ugc_base . $filename; ?>" alt="Customer wearing Lei Lei Socks" loading="lazy" class="insta-photo">
				<div class="insta-overlay">
					<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" width="24" height="24">
						<rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
						<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
					</svg>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<?php get_footer(); ?>
