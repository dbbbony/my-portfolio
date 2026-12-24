<?php
/**
 * Site header.
 *
 * @package Portfolio_Dark
 */

$base = is_front_page() ? '' : home_url( '/' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="nav">
	<div class="nav-inner">
		<a class="nav-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>

		<div class="nav-links">
			<a href="<?php echo esc_url( $base . '#about' ); ?>">About</a>
			<a href="<?php echo esc_url( $base . '#experience' ); ?>">Experience</a>
			<a href="<?php echo esc_url( $base . '#skills' ); ?>">Skills</a>
			<a href="<?php echo esc_url( $base . '#articles' ); ?>">Insights</a>
			<a href="<?php echo esc_url( $base . '#videos' ); ?>">Videos</a>
			<a href="<?php echo esc_url( $base . '#contact' ); ?>">Contact</a>
		</div>

		<button class="nav-toggle" id="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
			<?php echo debnath_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
	</div>

	<div class="nav-mobile" id="nav-mobile">
		<a href="<?php echo esc_url( $base . '#about' ); ?>">About</a>
		<a href="<?php echo esc_url( $base . '#experience' ); ?>">Experience</a>
		<a href="<?php echo esc_url( $base . '#skills' ); ?>">Skills</a>
		<a href="<?php echo esc_url( $base . '#articles' ); ?>">Insights</a>
		<a href="<?php echo esc_url( $base . '#videos' ); ?>">Videos</a>
		<a href="<?php echo esc_url( $base . '#contact' ); ?>">Contact</a>
	</div>
</nav>
