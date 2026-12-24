<?php
/**
 * Title: Latest posts
 * Slug: devflow-portfolio/blog-latest
 * Categories: devflow_portfolio_sections, query
 * Keywords: blog, posts, latest, news, articles
 * Description: Heading row with a view-all button and a three-column grid of the latest posts as cards, each with a featured image, category, date, title, excerpt, and read-more link.
 *
 * @package DevFlow_Portfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php esc_attr_e( 'Latest Posts', 'devflow-portfolio' ); ?>"},"anchor":"blog","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div id="blog" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-devflow-portfolio-badge"} -->
			<p class="is-style-devflow-portfolio-badge"><?php esc_html_e( 'Insights &amp; Articles', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Thoughts on supply chain, automation, and operational excellence.', 'devflow-portfolio' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline devflow-portfolio-view-all-posts"} -->
			<div class="wp-block-button is-style-outline devflow-portfolio-view-all-posts"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/insights/' ) ); ?>"><?php esc_html_e( 'View All Insights', 'devflow-portfolio' ); ?></a></div>
			<!-- /wp:button --></div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":21,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->
			<!-- wp:group {"className":"devflow-portfolio-post-card","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group devflow-portfolio-post-card">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10","sizeSlug":"large"} /-->

				<!-- wp:group {"className":"devflow-portfolio-post-card-body","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
				<div class="wp-block-group devflow-portfolio-post-card-body">
					<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
					<div class="wp-block-group">
						<!-- wp:post-terms {"term":"category","separator":" ","className":"devflow-portfolio-terms-pills"} /-->
						<!-- wp:post-date /-->
					</div>
					<!-- /wp:group -->

					<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->
					<!-- wp:post-excerpt {"excerptLength":18} /-->
					<!-- wp:read-more {"content":"<?php esc_attr_e( 'Read More', 'devflow-portfolio' ); ?>"} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:image {"align":"center","width":"300px","sizeSlug":"full","linkDestination":"none"} -->
			<figure class="wp-block-image aligncenter size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/blog-empty.svg' ) ); ?>" alt="" style="width:300px"/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
			<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'No posts yet. Your latest articles will appear here.', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
