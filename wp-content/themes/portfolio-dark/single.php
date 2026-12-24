<?php
/**
 * Single post template.
 *
 * @package Portfolio_Dark
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<main class="post-article">
		<div class="container">
			<header class="article-hero">
				<span class="eyebrow"><?php echo esc_html( get_the_date() ); ?></span>
				<h1><?php the_title(); ?></h1>
				<div class="article-meta">
					<span><?php echo esc_html__( 'By ', 'portfolio-dark' ) . esc_html( get_the_author() ); ?></span>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="container">
					<?php the_post_thumbnail( 'full', array( 'style' => 'border-radius:16px;margin-bottom:32px;' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>

			<nav class="post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'portfolio-dark' ); ?>">
				<div><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
				<div><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
			</nav>
		</div>
	</main>

	<?php
endwhile;

get_footer();
