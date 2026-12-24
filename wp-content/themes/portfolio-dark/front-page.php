<?php
/**
 * Front page: hero, selected work, latest writing, CTA.
 *
 * @package Portfolio_Dark
 */

get_header();

$blog_page_id = (int) get_option( 'page_for_posts' );
$contact_page = get_page_by_path( 'contact' );
$projects     = new WP_Query(
	array(
		'post_type'      => 'project',
		'posts_per_page' => 3,
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	)
);
$posts = new WP_Query(
	array(
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'ignore_sticky_posts' => true,
	)
);
?>

<main>

	<section class="hero">
		<div class="container">
			<div class="hero-grid">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Portfolio &middot; Blog &middot; Ideas', 'portfolio-dark' ); ?></span>
					<h1><?php esc_html_e( 'Hi, I\'m', 'portfolio-dark' ); ?> <span class="gradient-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></h1>
					<p class="hero-lead"><?php esc_html_e( 'A designer and developer crafting clean, modern digital experiences. I share what I build, what I learn, and the ideas that keep me curious.', 'portfolio-dark' ); ?></p>
					<div class="hero-actions">
						<a class="btn btn-primary" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>"><?php esc_html_e( 'View Portfolio', 'portfolio-dark' ); ?> &rarr;</a>
						<?php if ( $blog_page_id ) : ?>
							<a class="btn btn-ghost" href="<?php echo esc_url( get_permalink( $blog_page_id ) ); ?>"><?php esc_html_e( 'Read the Blog', 'portfolio-dark' ); ?></a>
						<?php endif; ?>
					</div>
				</div>

				<div class="hero-card">
					<div class="hero-avatar"><?php echo esc_html( strtoupper( substr( get_bloginfo( 'name' ), 0, 1 ) ) ); ?></div>
					<h3><?php bloginfo( 'name' ); ?></h3>
					<div class="role"><?php bloginfo( 'description' ); ?></div>
					<p><?php esc_html_e( 'Currently available for freelance projects and collaborations. Let\'s build something great together.', 'portfolio-dark' ); ?></p>
				</div>
			</div>

			<div class="stats">
				<div class="stat">
					<strong>5+</strong>
					<span><?php esc_html_e( 'Years Experience', 'portfolio-dark' ); ?></span>
				</div>
				<div class="stat">
					<strong>24</strong>
					<span><?php esc_html_e( 'Projects Shipped', 'portfolio-dark' ); ?></span>
				</div>
				<div class="stat">
					<strong>18</strong>
					<span><?php esc_html_e( 'Articles Written', 'portfolio-dark' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="section-head">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Selected Work', 'portfolio-dark' ); ?></span>
					<h2><?php esc_html_e( 'Projects I\'m proud of', 'portfolio-dark' ); ?></h2>
				</div>
				<a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>"><?php esc_html_e( 'All projects', 'portfolio-dark' ); ?> &rarr;</a>
			</div>

			<?php if ( $projects->have_posts() ) : ?>
				<div class="grid grid-3">
					<?php
					while ( $projects->have_posts() ) :
						$projects->the_post();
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
									<span class="badge"><?php esc_html_e( 'Case Study', 'portfolio-dark' ); ?></span>
								</div>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
								<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View project', 'portfolio-dark' ); ?> &rarr;</a>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<p><?php esc_html_e( 'No projects added yet.', 'portfolio-dark' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="section-head">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Latest Writing', 'portfolio-dark' ); ?></span>
					<h2><?php esc_html_e( 'From the blog', 'portfolio-dark' ); ?></h2>
				</div>
				<?php if ( $blog_page_id ) : ?>
					<a class="link-arrow" href="<?php echo esc_url( get_permalink( $blog_page_id ) ); ?>"><?php esc_html_e( 'All articles', 'portfolio-dark' ); ?> &rarr;</a>
				<?php endif; ?>
			</div>

			<?php if ( $posts->have_posts() ) : ?>
				<div class="grid grid-3">
					<?php
					while ( $posts->have_posts() ) :
						$posts->the_post();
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
								</div>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
								<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'portfolio-dark' ); ?> &rarr;</a>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<p><?php esc_html_e( 'No posts published yet.', 'portfolio-dark' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<div class="container">
		<section class="cta">
			<h2><?php esc_html_e( 'Have a project in mind?', 'portfolio-dark' ); ?></h2>
			<p><?php esc_html_e( 'I\'m always excited to hear about new ideas, collaborations and challenges. Let\'s talk about how we can work together.', 'portfolio-dark' ); ?></p>
			<?php if ( $contact_page ) : ?>
				<a class="btn btn-primary" href="<?php echo esc_url( get_permalink( $contact_page ) ); ?>"><?php esc_html_e( 'Get in Touch', 'portfolio-dark' ); ?> &rarr;</a>
			<?php endif; ?>
		</section>
	</div>

</main>

<?php
get_footer();
