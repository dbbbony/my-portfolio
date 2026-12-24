<?php
/**
 * Portfolio archive.
 *
 * @package Portfolio_Dark
 */

get_header();
?>

<main class="page-wrap">
	<div class="container">
		<header class="page-header">
			<span class="eyebrow"><?php esc_html_e( 'Portfolio', 'portfolio-dark' ); ?></span>
			<h1><?php esc_html_e( 'Selected Projects', 'portfolio-dark' ); ?></h1>
			<p><?php esc_html_e( 'A collection of case studies, experiments and shipped work.', 'portfolio-dark' ); ?></p>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid-3">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article class="card">
						<a class="card-thumb" href="<?php the_permalink(); ?>">
							<?php
							if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'portfolio-card' );
							} else {
								echo '<span>&#9670;</span>';
							}
							?>
						</a>
						<div class="card-body">
							<div class="card-meta">
								<span class="badge"><?php esc_html_e( 'Project', 'portfolio-dark' ); ?></span>
							</div>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View project', 'portfolio-dark' ); ?> &rarr;</a>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>

			<div class="pagination">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'prev_text' => '&larr;',
							'next_text' => '&rarr;',
						)
					)
				);
				?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'No projects yet — check back soon.', 'portfolio-dark' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
