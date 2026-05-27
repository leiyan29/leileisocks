<?php get_header(); ?>

<main class="page-wrap">
	<div class="container">
		<h1 class="page-title"><?php
			if ( is_archive() ) { the_archive_title(); }
			elseif ( is_search() ) { printf( 'Search results for: %s', get_search_query() ); }
			else { the_title(); }
		?></h1>

		<?php if ( have_posts() ) : ?>
			<div class="posts-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="post-thumb">
								<?php the_post_thumbnail( get_post_type() === 'product' ? 'woocommerce_thumbnail' : 'medium_large' ); ?>
							</a>
						<?php endif; ?>
						<div class="post-card-body">
<h2 class="post-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="post-excerpt"><?php the_excerpt(); ?></div>
							<a href="<?php the_permalink(); ?>" class="btn btn-primary" style="margin-top:20px; padding:6px 14px; font-size:0.78rem;">Read More</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="pagination" style="margin-top:56px;">
				<?php the_posts_pagination( [ 'prev_text' => '← Previous', 'next_text' => 'Next →' ] ); ?>
			</div>
		<?php else : ?>
			<p>No posts found.</p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
