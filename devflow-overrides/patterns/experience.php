<?php
/**
 * Title: Experience
 * Slug: devflow-portfolio/experience
 * Categories: devflow_portfolio_sections, about
 * Keywords: experience, resume, cv, timeline, career, work history
 * Description: Two-column section with a heading on the left and a vertical timeline of roles on the right, each with dates, job title, company, and a short description.
 *
 * @package DevFlow_Portfolio
 * @since 1.1.0
 */

$devflow_portfolio_roles = array(
	array(
		'dates'   => __( 'Aug 2025 &#8211; Present', 'devflow-portfolio' ),
		'title'   => __( 'Deputy Manager', 'devflow-portfolio' ),
		'company' => __( 'Akij Cement Company Ltd. &#8212; Dhaka, Bangladesh', 'devflow-portfolio' ),
		'summary' => __( 'Leading supply chain and logistics operations.', 'devflow-portfolio' ),
	),
	array(
		'dates'   => __( 'Jul 2021 &#8211; Jul 2025', 'devflow-portfolio' ),
		'title'   => __( 'Deputy Manager', 'devflow-portfolio' ),
		'company' => __( 'AKIJ Shipping Line Ltd &#8212; Dhaka, Bangladesh', 'devflow-portfolio' ),
		'summary' => __( 'Strategic oversight of shipping and logistics.', 'devflow-portfolio' ),
	),
	array(
		'dates'   => __( 'Jul 2018 &#8211; Jun 2021', 'devflow-portfolio' ),
		'title'   => __( 'Assistant Manager', 'devflow-portfolio' ),
		'company' => __( 'Akij Food & Beverage Ltd &#8212; Dhaka, Bangladesh', 'devflow-portfolio' ),
		'summary' => __( 'E-Supply chain management, inventory and vendor management.', 'devflow-portfolio' ),
	),
);

$devflow_portfolio_last_role = count( $devflow_portfolio_roles ) - 1;

?>
<!-- wp:group {"metadata":{"name":"<?php esc_attr_e( 'Experience', 'devflow-portfolio' ); ?>"},"anchor":"experience","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div id="experience" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|70"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"40%"} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<!-- wp:paragraph {"className":"is-style-devflow-portfolio-badge"} -->
			<p class="is-style-devflow-portfolio-badge"><?php esc_html_e( 'Experience', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Experience', 'devflow-portfolio' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php esc_html_e( 'A track record of leading supply chain, logistics and business automation across Akij Group organizations.', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"60%"} -->
		<div class="wp-block-column" style="flex-basis:60%">
			<!-- wp:group {"className":"devflow-portfolio-timeline","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group devflow-portfolio-timeline">
			<?php foreach ( $devflow_portfolio_roles as $devflow_portfolio_index => $devflow_portfolio_role ) : ?>
				<?php if ( $devflow_portfolio_index < $devflow_portfolio_last_role ) : ?>
				<!-- wp:group {"className":"devflow-portfolio-timeline-item","style":{"border":{"left":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"bottom":"var:preset|spacing|50","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group devflow-portfolio-timeline-item" style="border-left-color:var(--wp--preset--color--border);border-left-width:1px;padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
				<?php else : ?>
				<!-- wp:group {"className":"devflow-portfolio-timeline-item","style":{"border":{"left":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group devflow-portfolio-timeline-item" style="border-left-color:var(--wp--preset--color--border);border-left-width:1px;padding-left:var(--wp--preset--spacing--40)">
				<?php endif; ?>
					<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","letterSpacing":"0.08em","textTransform":"uppercase"}},"textColor":"accent","fontSize":"x-small"} -->
					<p class="has-accent-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html( $devflow_portfolio_role['dates'] ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:heading {"level":3,"fontSize":"large"} -->
					<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $devflow_portfolio_role['title'] ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500"}},"textColor":"contrast-2","fontSize":"small"} -->
					<p class="has-contrast-2-color has-text-color has-small-font-size" style="font-weight:500"><?php echo esc_html( $devflow_portfolio_role['company'] ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
					<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $devflow_portfolio_role['summary'] ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			<?php endforeach; ?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
