<?php
/**
 * Default page template.
 *
 * @package Portfolio_Dark
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<main class="page-wrap">
		<div class="container">
			<header class="page-header">
				<span class="eyebrow"><?php esc_html_e( 'About', 'portfolio-dark' ); ?></span>
				<h1><?php the_title(); ?></h1>
			</header>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</main>

	<?php
endwhile;

get_footer();
