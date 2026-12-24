<?php
/**
 * Site footer.
 *
 * @package Portfolio_Dark
 */

$blog_page_id = (int) get_option( 'page_for_posts' );
$contact_page = get_page_by_path( 'contact' );
?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="logo-mark"><?php echo esc_html( strtoupper( substr( get_bloginfo( 'name' ), 0, 1 ) ) ); ?></span>
					<span><?php bloginfo( 'name' ); ?></span>
				</a>
				<p><?php bloginfo( 'description' ); ?> — crafting clean digital experiences, sharing thoughts, and building things for the web.</p>
			</div>

			<div>
				<div class="footer-title"><?php esc_html_e( 'Explore', 'portfolio-dark' ); ?></div>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'portfolio-dark' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>"><?php esc_html_e( 'Portfolio', 'portfolio-dark' ); ?></a></li>
					<?php if ( $blog_page_id ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $blog_page_id ) ); ?>"><?php esc_html_e( 'Blog', 'portfolio-dark' ); ?></a></li>
					<?php endif; ?>
					<?php if ( $contact_page ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $contact_page ) ); ?>"><?php esc_html_e( 'Contact', 'portfolio-dark' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>

			<div>
				<div class="footer-title"><?php esc_html_e( 'Connect', 'portfolio-dark' ); ?></div>
				<ul class="footer-links">
					<li><a href="#">GitHub</a></li>
					<li><a href="#">LinkedIn</a></li>
					<li><a href="#">Dribbble</a></li>
					<li><a href="#">X / Twitter</a></li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'portfolio-dark' ); ?></span>
			<span><?php esc_html_e( 'Built with WordPress', 'portfolio-dark' ); ?></span>
		</div>
	</div>
</footer>

<script>
(function () {
	var toggle = document.getElementById('nav-toggle');
	var nav = document.getElementById('site-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
