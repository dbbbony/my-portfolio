<?php
/**
 * Blog listing / fallback template.
 *
 * @package Portfolio_Dark
 */

get_header();
?>

<main class="page-wrap">
	<div class="container">
		<header class="page-header">
			<span class="eyebrow"><?php esc_html_e( 'Writing', 'portfolio-dark' ); ?></span>
			<h1>
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} elseif ( is_search() ) {
					/* translators: %s: search query */
					printf( esc_html__( 'Search results for “%s”', 'portfolio-dark' ), esc_html( get_search_query() ) );
				} elseif ( is_archive() ) {
					the_archive_title();
				} else {
					esc_html_e( 'Latest Articles', 'portfolio-dark' );
				}
				?>
			</h1>
			<p><?php esc_html_e( 'Thoughts on design, development, and building for the web.', 'portfolio-dark' ); ?></p>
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
								echo '<span>&#10022;</span>';
							}
							?>
						</a>
						<div class="card-body">
							<div class="card-meta">
								<span><?php echo esc_html( get_the_date() ); ?></span>
								<span>&middot;</span>
								<span><?php echo esc_html( get_the_author() ); ?></span>
							</div>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'portfolio-dark' ); ?> &rarr;</a>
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
			<p><?php esc_html_e( 'Nothing found here yet. Check back soon.', 'portfolio-dark' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
