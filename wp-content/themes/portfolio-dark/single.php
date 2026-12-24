<?php
/**
 * Single post template.
 *
 * @package Portfolio_Dark
 */

get_header();

while ( have_posts() ) :
	the_post();
	$cats = get_the_category();
	$cat  = ! empty( $cats ) ? $cats[0]->name : 'Insight';
	?>

	<main>
		<header class="page-hero">
			<div class="container">
				<div class="article-top" style="justify-content: flex-start; gap: 1rem; margin-bottom: 1.25rem;">
					<span class="article-badge"><?php echo esc_html( $cat ); ?></span>
					<span class="article-year"><?php echo esc_html( get_the_date( 'Y' ) ); ?></span>
				</div>
				<h1><?php the_title(); ?></h1>
				<p><?php echo esc_html( get_the_date() ); ?> &middot; <?php echo esc_html( get_the_author() ); ?></p>
			</div>
		</header>

		<div class="page-body">
			<div class="container">
				<article class="post-single">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'full', array( 'style' => 'border-radius:1rem;margin-bottom:2rem;' ) ); ?>
					<?php endif; ?>

					<div class="entry-content">
						<?php the_content(); ?>
					</div>

					<nav class="post-nav" aria-label="Post navigation">
						<div><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
						<div><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
					</nav>
				</article>
			</div>
		</div>
	</main>

	<?php
endwhile;

get_footer();
