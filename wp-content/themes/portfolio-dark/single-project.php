<?php
/**
 * Single project template.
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
				<span class="eyebrow"><?php esc_html_e( 'Project', 'portfolio-dark' ); ?></span>
				<h1><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'full', array( 'style' => 'border-radius:16px;margin-bottom:32px;' ) ); ?>
			<?php endif; ?>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>

			<p style="margin-top:48px;">
				<a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>">&larr; <?php esc_html_e( 'Back to all projects', 'portfolio-dark' ); ?></a>
			</p>
		</div>
	</main>

	<?php
endwhile;

get_footer();
