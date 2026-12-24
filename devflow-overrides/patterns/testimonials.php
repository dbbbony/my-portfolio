<?php
/**
 * Title: Testimonials
 * Slug: devflow-portfolio/testimonials
 * Categories: devflow_portfolio_sections, testimonials
 * Keywords: testimonials, reviews, quotes, clients, kind words
 * Description: Heading row with an outline button and a responsive grid of credential cards.
 *
 * @package DevFlow_Portfolio
 * @since 1.0.0
 */

$devflow_portfolio_cards = array(
	array(
		'title' => __( 'Master&#8217;s Degrees', 'devflow-portfolio' ),
		'items' => array(
			__( 'MPSM - Masters in Procurement and Supply Management', 'devflow-portfolio' ),
			__( 'MBA - Human Resource Management', 'devflow-portfolio' ),
			__( 'Port & Shipping Management', 'devflow-portfolio' ),
			__( 'PSM - Post Graduate Diploma in Supply Chain Management', 'devflow-portfolio' ),
		),
	),
	array(
		'title' => __( 'Online Certifications', 'devflow-portfolio' ),
		'items' => array(
			__( 'Supply Chain Analytics (Coursera - Rutgers University)', 'devflow-portfolio' ),
			__( 'Supply Chain Management: Be Global (Coursera - Macquarie University)', 'devflow-portfolio' ),
		),
	),
	array(
		'title' => __( 'Areas of Expertise', 'devflow-portfolio' ),
		'items' => array(
			__( 'Procurement & Vendor Management', 'devflow-portfolio' ),
			__( 'Inventory Optimization', 'devflow-portfolio' ),
			__( 'Supply Chain Analytics', 'devflow-portfolio' ),
			__( 'ERP Implementation & Process Design', 'devflow-portfolio' ),
		),
	),
);

?>
<!-- wp:group {"metadata":{"name":"<?php esc_attr_e( 'Testimonials', 'devflow-portfolio' ); ?>"},"anchor":"credentials","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"base-2","layout":{"type":"constrained"}} -->
<div id="credentials" class="wp-block-group alignfull has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-devflow-portfolio-badge"} -->
			<p class="is-style-devflow-portfolio-badge"><?php esc_html_e( 'Credentials', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Education &amp; certifications.', 'devflow-portfolio' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Get in Touch', 'devflow-portfolio' ); ?></a></div>
			<!-- /wp:button --></div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
	<div class="wp-block-group alignwide">
	<?php foreach ( $devflow_portfolio_cards as $devflow_portfolio_card ) : ?>
			<!-- wp:group {"className":"is-style-devflow-portfolio-card","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-devflow-portfolio-card">
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $devflow_portfolio_card['title'] ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:list {"className":"is-style-devflow-portfolio-checklist"} -->
				<ul class="wp-block-list is-style-devflow-portfolio-checklist">
				<?php foreach ( $devflow_portfolio_card['items'] as $devflow_portfolio_item ) : ?>
					<!-- wp:list-item -->
					<li><?php echo esc_html( $devflow_portfolio_item ); ?></li>
					<!-- /wp:list-item -->
				<?php endforeach; ?>
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
