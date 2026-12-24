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

	<main>
		<header class="page-hero">
			<div class="container">
				<h1><?php the_title(); ?></h1>
			</div>
		</header>

		<div class="page-body">
			<div class="container">
				<div class="post-single entry-content">
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	</main>

	<?php
endwhile;

get_footer();
