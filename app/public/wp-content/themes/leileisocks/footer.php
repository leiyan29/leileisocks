<!-- Newsletter Section -->
<section class="newsletter-section">
	<div class="container">
		<div class="newsletter-inner">
			<div class="newsletter-content">
				<p class="newsletter-eyebrow">Stay in the loop</p>
				<h2>Get 10% off your<br>first pair</h2>
				<p class="newsletter-sub">Join our community of sock lovers. New designs, exclusive drops, and early access - straight to your inbox.</p>
			</div>
			<div class="newsletter-form-wrap">
				<form class="newsletter-form" novalidate>
					<input type="email" placeholder="Your email address" required aria-label="Email address">
					<button type="submit" class="btn btn-primary">Subscribe</button>
				</form>
				<p class="newsletter-note">No spam. Unsubscribe anytime.</p>
			</div>
		</div>
	</div>
</section>

<!-- Site Footer -->
<footer class="site-footer">
	<div class="container">
		<div class="footer-top">

			<!-- Brand Column -->
			<div class="footer-brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo" aria-label="Lei Lei Socks">
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/logo.svg" alt="Lei Lei Socks" class="footer-logo-img" width="138" height="64">
				</a>
				<p>Designed in Vancouver. Made for every step. Bold socks that bring people together - one pair at a time.</p>
				<div class="social-links">
					<a href="#" class="social-link" aria-label="Instagram">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18">
							<rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
							<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
							<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
						</svg>
					</a>
					<a href="#" class="social-link" aria-label="TikTok">
						<svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18">
							<path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.28 8.28 0 0 0 4.84 1.54V6.78a4.85 4.85 0 0 1-1.07-.09z"/>
						</svg>
					</a>
					<a href="#" class="social-link" aria-label="Facebook">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18">
							<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
						</svg>
					</a>
					<a href="#" class="social-link" aria-label="Pinterest">
						<svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18">
							<path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 0 1 .083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/>
						</svg>
					</a>
				</div>
			</div>

			<!-- Shop Column -->
			<div class="footer-col">
				<h4>Shop</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/shop' ) ); ?>">Socks</a></li>
					<li><a href="<?php $t = get_term_by( 'slug', 'bestsellers', 'product_tag' ); echo $t ? esc_url( get_term_link( $t ) ) : esc_url( home_url( '/shop' ) ); ?>">Bestsellers</a></li>
					<li><a href="<?php echo esc_url( home_url( '/accessories' ) ); ?>">Accessories</a></li>
					<li><a href="<?php echo esc_url( home_url( '/custom' ) ); ?>">Design Your Socks</a></li>
					<li><a href="#">Gift Cards</a></li>
				</ul>
			</div>

			<!-- Help Column -->
			<div class="footer-col">
				<h4>Help</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/faq' ) ); ?>">F.A.Q.</a></li>
					<li><a href="<?php echo esc_url( home_url( '/size-guide' ) ); ?>">Size Guide</a></li>
					<li><a href="<?php echo esc_url( home_url( '/shipping' ) ); ?>">Shipping Info</a></li>
					<li><a href="<?php echo esc_url( home_url( '/returns' ) ); ?>">Returns &amp; Exchanges</a></li>
					<li><a href="<?php echo esc_url( home_url( '/care' ) ); ?>">Care Instructions</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact Us</a></li>
				</ul>
			</div>

			<!-- About Column -->
			<div class="footer-col">
				<h4>About</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">Our Story</a></li>
					<li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>">Blog</a></li>
					<li><a href="<?php echo esc_url( home_url('/sustainability') ); ?>">Sustainability</a></li>
					<li><a href="#">Sale!</a></li>
				</ul>
			</div>

		</div>

		<!-- Footer Bottom -->
		<div class="footer-bottom">
			<p>&copy; <?php echo date( 'Y' ); ?> Lei Lei Socks. All rights reserved.</p>
			<div class="footer-legal">
				<a href="#">Privacy Policy</a>
				<a href="#">Terms of Service</a>
				<a href="#">Cookie Settings</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
