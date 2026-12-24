<?php
/**
 * 404 template.
 *
 * @package Portfolio_Dark
 */

get_header();
?>

<main class="nf">
	<div class="container">
		<div class="code">404</div>
		<h1><?php esc_html_e( 'Page not found', 'portfolio-dark' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for doesn\'t exist or has been moved.', 'portfolio-dark' ); ?></p>
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">&larr; <?php esc_html_e( 'Back to Home', 'portfolio-dark' ); ?></a>
	</div>
</main>

<?php
get_footer();
