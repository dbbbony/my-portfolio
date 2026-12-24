<?php
/**
 * Title: Header
 * Slug: devflow-portfolio/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Site title, navigation links to the home page sections, and a contact button that moves into the menu on mobile.
 *
 * @package DevFlow_Portfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:site-logo {"width":40,"shouldSyncIcon":false} /-->
			<!-- wp:site-title {"level":0} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
		<div class="wp-block-group">
			<!-- wp:navigation {"overlayBackgroundColor":"base","overlayTextColor":"contrast","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","justifyContent":"right"}} -->
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Experience', 'devflow-portfolio' ); ?>","url":"<?php echo esc_url( home_url( '/#experience' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Skills', 'devflow-portfolio' ); ?>","url":"<?php echo esc_url( home_url( '/#services' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About', 'devflow-portfolio' ); ?>","url":"<?php echo esc_url( home_url( '/#about' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Insights', 'devflow-portfolio' ); ?>","url":"<?php echo esc_url( home_url( '/#blog' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Contact Me', 'devflow-portfolio' ); ?>","url":"<?php echo esc_url( home_url( '/#contact' ) ); ?>","kind":"custom","className":"devflow-portfolio-nav-cta"} /-->
			<!-- /wp:navigation -->

			<!-- wp:buttons {"className":"devflow-portfolio-header-actions"} -->
			<div class="wp-block-buttons devflow-portfolio-header-actions">
				<!-- wp:button {"className":"devflow-portfolio-header-cta","style":{"spacing":{"padding":{"top":"0.5rem","bottom":"0.5rem","left":"1.25rem","right":"1.25rem"}},"typography":{"fontSize":"0.875rem"},"shadow":"var:preset|shadow|glow"}} -->
				<div class="wp-block-button devflow-portfolio-header-cta"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" style="padding-top:0.5rem;padding-right:1.25rem;padding-bottom:0.5rem;padding-left:1.25rem;font-size:0.875rem;box-shadow:var(--wp--preset--shadow--glow)"><?php esc_html_e( 'Contact Me', 'devflow-portfolio' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
