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
		<h1>Page not found</h1>
		<p>The page you are looking for doesn't exist or has been moved.</p>
		<a class="btn btn-blue" href="<?php echo esc_url( home_url( '/' ) ); ?>">&larr; Back to Home</a>
	</div>
</main>

<?php
get_footer();
