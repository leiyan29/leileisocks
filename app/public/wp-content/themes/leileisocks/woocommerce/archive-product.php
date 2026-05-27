<?php defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="lls-shop-page">
<div class="products-section" style="margin-top: var(--header-h);">
<div class="container">

	<?php $is_bestsellers = is_tax( 'product_tag', 'bestsellers' ); ?>
	<div class="section-header">
		<h1 class="section-title"><?php echo $is_bestsellers ? 'Bestsellers' : 'Socks'; ?></h1>
	</div>

	<div class="products-grid">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			global $product;
			if ( ! $product ) $product = wc_get_product( get_the_ID() );
			if ( ! $product ) continue;

			$is_sold_out = ! $product->is_in_stock();
			$gallery_ids = $product->get_gallery_image_ids();
			$img2_url    = ! empty( $gallery_ids ) ? wp_get_attachment_image_url( $gallery_ids[0], 'woocommerce_thumbnail' ) : '';
			?>
			<article class="product-card">
				<div class="product-card-img">
					<a href="<?php echo esc_url( get_permalink() ); ?>">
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
						<a href="<?php echo esc_url( get_permalink() ); ?>" class="product-quick-add">View</a>
					<?php endif; ?>
				</div>
				<div class="product-card-body">
					<h3 class="product-card-name">
						<a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a><?php if ( $is_bestsellers ) : ?> <span class="trending-fire">(🔥Trending)</span><?php endif; ?>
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
		endwhile;
	endif;
	?>
	</div><!-- .products-grid -->

	<?php
	// Pagination
	$total = wc_get_loop_prop( 'total_pages' );
	if ( $total > 1 ) :
	?>
	<div class="lls-shop-pagination">
		<?php
		echo paginate_links( [
			'base'      => esc_url_raw( str_replace( 999999999, '%#%', remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) ) ) ),
			'format'    => '',
			'add_args'  => false,
			'current'   => max( 1, get_query_var( 'paged' ) ),
			'total'     => $total,
			'prev_text' => '&larr;',
			'next_text' => '&rarr;',
			'type'      => 'list',
		] );
		?>
	</div>
	<?php endif; ?>

</div><!-- .container -->
</div><!-- .products-section -->
</main>

<?php get_footer(); ?>
