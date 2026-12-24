<?php
/**
 * Site header.
 *
 * @package Portfolio_Dark
 */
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

<header class="site-header">
	<div class="container header-inner">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="logo-mark"><?php echo esc_html( strtoupper( substr( get_bloginfo( 'name' ), 0, 1 ) ) ); ?></span>
			<span><?php bloginfo( 'name' ); ?></span>
		</a>

		<nav class="main-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'portfolio-dark' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<button class="nav-toggle" id="nav-toggle" aria-label="<?php esc_attr_e( 'Toggle menu', 'portfolio-dark' ); ?>" aria-expanded="false">
			<span aria-hidden="true">&#9776;</span>
		</button>
	</div>
</header>
