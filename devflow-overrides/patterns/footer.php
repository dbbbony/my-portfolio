<?php
/**
 * Title: Footer
 * Slug: devflow-portfolio/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Brand summary with social links, two link columns, contact details, a copyright bar with the Privacy link, and a floating back-to-top button.
 *
 * @package DevFlow_Portfolio
 * @since 1.0.0
 */

$devflow_portfolio_privacy_url = get_privacy_policy_url();
?>
<!-- wp:group {"metadata":{"name":"<?php esc_attr_e( 'Footer', 'devflow-portfolio' ); ?>"},"align":"full","backgroundColor":"base-2","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"},"padding":{"bottom":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide" style="padding-bottom:var(--wp--preset--spacing--40)">
		<!-- wp:column {"width":"36%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-column" style="flex-basis:36%">
			<!-- wp:site-title {"level":0,"fontSize":"large"} /-->

			<!-- wp:paragraph {"className":"devflow-portfolio-footer-about","textColor":"muted","fontSize":"small"} -->
			<p class="devflow-portfolio-footer-about has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Supply Chain, Logistics, and Business Automation expert driving organizational efficiency through strategic planning, process innovation, and ERP implementation.', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:social-links {"iconColor":"contrast","size":"has-normal-icon-size","className":"is-style-logos-only devflow-portfolio-footer-soc","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20","top":"var:preset|spacing|20"}}}} -->
			<ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only devflow-portfolio-footer-soc"><!-- wp:social-link {"url":"https://www.linkedin.com/in/debnathdebashish/","service":"linkedin"} /-->

				<!-- wp:social-link {"url":"https://www.youtube.com/@debashishdebnath","service":"youtube"} /-->

				<!-- wp:social-link {"url":"https://www.facebook.com/dbbony0077/","service":"facebook"} /-->

				<!-- wp:social-link {"url":"https://www.instagram.com/idebashishbony/","service":"instagram"} /--></ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":4,"fontSize":"small","textColor":"subtle","style":{"typography":{"fontWeight":"600","letterSpacing":"0.14em","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
			<h4 class="wp-block-heading has-subtle-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.14em;text-transform:uppercase;margin-bottom:var(--wp--preset--spacing--20)"><?php esc_html_e( 'Explore', 'devflow-portfolio' ); ?></h4>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"devflow-portfolio-footer-links","fontSize":"small"} -->
			<ul class="wp-block-list devflow-portfolio-footer-links has-small-font-size"><!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#experience' ) ); ?>"><?php esc_html_e( 'Experience', 'devflow-portfolio' ); ?></a></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Skills', 'devflow-portfolio' ); ?></a></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#about' ) ); ?>"><?php esc_html_e( 'About', 'devflow-portfolio' ); ?></a></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#blog' ) ); ?>"><?php esc_html_e( 'Insights', 'devflow-portfolio' ); ?></a></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'devflow-portfolio' ); ?></a></li>
				<!-- /wp:list-item --></ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":4,"fontSize":"small","textColor":"subtle","style":{"typography":{"fontWeight":"600","letterSpacing":"0.14em","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
			<h4 class="wp-block-heading has-subtle-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.14em;text-transform:uppercase;margin-bottom:var(--wp--preset--spacing--20)"><?php esc_html_e( 'Focus Areas', 'devflow-portfolio' ); ?></h4>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"devflow-portfolio-footer-links","fontSize":"small"} -->
			<ul class="wp-block-list devflow-portfolio-footer-links has-small-font-size"><!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Supply Chain Strategy', 'devflow-portfolio' ); ?></a></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Logistics Optimization', 'devflow-portfolio' ); ?></a></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Business Automation', 'devflow-portfolio' ); ?></a></li>
				<!-- /wp:list-item --></ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":4,"fontSize":"small","textColor":"subtle","style":{"typography":{"fontWeight":"600","letterSpacing":"0.14em","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
			<h4 class="wp-block-heading has-subtle-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.14em;text-transform:uppercase;margin-bottom:var(--wp--preset--spacing--20)"><?php esc_html_e( 'Get in Touch', 'devflow-portfolio' ); ?></h4>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"devflow-portfolio-footer-cbox","textColor":"muted","fontSize":"small"} -->
			<p class="devflow-portfolio-footer-cbox has-muted-color has-text-color has-small-font-size"><a href="mailto:dbbony@gmail.com">dbbony@gmail.com</a></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"devflow-portfolio-footer-cbox is-phone","textColor":"muted","fontSize":"small"} -->
			<p class="devflow-portfolio-footer-cbox is-phone has-muted-color has-text-color has-small-font-size"><a href="mailto:bony@akijresource.com">bony@akijresource.com</a></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"devflow-portfolio-footer-cbox is-pin","textColor":"muted","fontSize":"small"} -->
			<p class="devflow-portfolio-footer-cbox is-pin has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Dhaka, Bangladesh', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","className":"devflow-portfolio-footer-bot","style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide devflow-portfolio-footer-bot" style="padding-top:var(--wp--preset--spacing--30)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0.3em"}},"textColor":"subtle","fontSize":"small","layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group has-subtle-color has-text-color has-small-font-size">
			<!-- wp:paragraph -->
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:site-title {"level":0,"isLink":false,"style":{"typography":{"fontWeight":"400","letterSpacing":"0"}},"fontSize":"small"} /-->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'All rights reserved.', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<?php if ( $devflow_portfolio_privacy_url ) : ?>
		<!-- wp:group {"className":"devflow-portfolio-footer-legal","textColor":"subtle","fontSize":"small","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group devflow-portfolio-footer-legal has-subtle-color has-text-color has-small-font-size">
			<!-- wp:paragraph -->
			<p><a href="<?php echo esc_url( $devflow_portfolio_privacy_url ); ?>"><?php esc_html_e( 'Privacy', 'devflow-portfolio' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endif; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:buttons {"className":"devflow-portfolio-totop","layout":{"type":"flex","justifyContent":"right"}} -->
	<div class="wp-block-buttons devflow-portfolio-totop"><!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#top"><?php esc_html_e( 'Back to top', 'devflow-portfolio' ); ?></a></div>
		<!-- /wp:button --></div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
