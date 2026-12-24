<?php
/**
 * Blog listing / insights archive.
 *
 * @package Portfolio_Dark
 */

get_header();
?>

<main>
	<header class="page-hero">
		<div class="container">
			<h1>Insights &amp; Articles</h1>
			<p>Sharing thoughts and insights on supply chain management, business automation, and operational excellence.</p>
		</div>
	</header>

	<div class="page-body">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="articles-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						$cats = get_the_category();
						$cat  = ! empty( $cats ) ? $cats[0]->name : 'Insight';
						?>
						<article class="article-card">
							<div class="article-inner">
								<div class="article-top">
									<span class="article-badge"><?php echo esc_html( $cat ); ?></span>
									<span class="article-year"><?php echo esc_html( get_the_date( 'Y' ) ); ?></span>
								</div>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
								<a class="article-link" href="<?php the_permalink(); ?>">Read Article <?php echo debnath_icon( 'arrow' ); // phpcs:ignore ?></a>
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
				<p>No articles published yet.</p>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
