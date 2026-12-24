<?php
/**
 * Title: About
 * Slug: devflow-portfolio/about
 * Categories: devflow_portfolio_sections, about
 * Keywords: about, bio, skills, profile, minimal
 * Description: Minimal two-column about section: portrait and heading on the left; bio, stats, and a checklist of skills on the right, separated by thin dividers.
 *
 * @package DevFlow_Portfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php esc_attr_e( 'About', 'devflow-portfolio' ); ?>"},"anchor":"about","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"base-2","layout":{"type":"constrained"}} -->
<div id="about" class="wp-block-group alignfull has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|70"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"40%"} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"devflow-portfolio-about-photo","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
			<figure class="wp-block-image size-full devflow-portfolio-about-photo" style="margin-bottom:var(--wp--preset--spacing--50)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/debashish.png' ) ); ?>" alt="<?php esc_attr_e( 'Debashish Debnath - Supply Chain & Logistics Strategist', 'devflow-portfolio' ); ?>" style="aspect-ratio:4/5;object-fit:contain"/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","letterSpacing":"0.12em","textTransform":"uppercase"}},"textColor":"accent","fontSize":"x-small"} -->
			<p class="has-accent-color has-text-color has-x-small-font-size" style="font-weight:700;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'About Me', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"className":"is-style-devflow-portfolio-gradient","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}},"fontSize":"xxx-large"} -->
			<h2 class="wp-block-heading is-style-devflow-portfolio-gradient has-xxx-large-font-size" style="margin-top:var(--wp--preset--spacing--20)"><?php esc_html_e( 'Supply chain meets', 'devflow-portfolio' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-primary-color"><?php esc_html_e( 'automation.', 'devflow-portfolio' ); ?></mark></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"60%"} -->
		<div class="wp-block-column" style="flex-basis:60%">
			<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"contrast-2","fontSize":"x-large"} -->
			<p class="has-contrast-2-color has-text-color has-x-large-font-size" style="line-height:1.6"><?php esc_html_e( 'I am a Supply Chain, Logistics, and Business Automation expert with a proven track record of success across diverse industries.', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php esc_html_e( 'My expertise spans procurement strategy, vendor management, inventory optimization, supply chain analytics, and ERP implementation. I&#8217;m passionate about helping organizations achieve operational excellence and sustainable growth.', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"top":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"grid","columnCount":3}} -->
			<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:var(--wp--preset--spacing--40)">
				<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.1"}},"textColor":"contrast","fontSize":"xx-large"} -->
					<p class="has-contrast-color has-text-color has-xx-large-font-size" style="font-weight:700;line-height:1.1"><?php esc_html_e( '7+', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"textColor":"subtle","fontSize":"small"} -->
					<p class="has-subtle-color has-text-color has-small-font-size"><?php esc_html_e( 'Years of experience', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.1"}},"textColor":"contrast","fontSize":"xx-large"} -->
					<p class="has-contrast-color has-text-color has-xx-large-font-size" style="font-weight:700;line-height:1.1"><?php esc_html_e( '4', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"textColor":"subtle","fontSize":"small"} -->
					<p class="has-subtle-color has-text-color has-small-font-size"><?php esc_html_e( 'Postgraduate qualifications', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.1"}},"textColor":"contrast","fontSize":"xx-large"} -->
					<p class="has-contrast-color has-text-color has-xx-large-font-size" style="font-weight:700;line-height:1.1"><?php esc_html_e( '8', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"textColor":"subtle","fontSize":"small"} -->
					<p class="has-subtle-color has-text-color has-small-font-size"><?php esc_html_e( 'Core expertise areas', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:list {"className":"is-style-devflow-portfolio-checklist","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"padding":{"top":"var:preset|spacing|40"}},"border":{"top":{"color":"var:preset|color|border","width":"1px"}}}} -->
			<ul style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;margin-top:var(--wp--preset--spacing--40);padding-top:var(--wp--preset--spacing--40)" class="wp-block-list is-style-devflow-portfolio-checklist">
				<!-- wp:list-item -->
				<li><?php esc_html_e( 'Supply Chain Strategy & Optimization', 'devflow-portfolio' ); ?></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><?php esc_html_e( 'Business Automation & Process Design', 'devflow-portfolio' ); ?></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><?php esc_html_e( 'ERP Implementation & System Integration', 'devflow-portfolio' ); ?></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><?php esc_html_e( 'Strategic Leadership & Team Development', 'devflow-portfolio' ); ?></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->

			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500"},"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"fontSize":"small"} -->
			<p class="has-small-font-size" style="margin-top:var(--wp--preset--spacing--50);font-weight:500"><a href="#contact"><?php esc_html_e( 'Let&#8217;s connect', 'devflow-portfolio' ); ?> &rarr;</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
