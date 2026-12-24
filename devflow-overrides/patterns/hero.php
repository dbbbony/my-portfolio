<?php
/**
 * Title: Hero
 * Slug: devflow-portfolio/hero
 * Categories: devflow_portfolio_sections, banner
 * Keywords: hero, intro, banner, headline, portrait
 * Description: Two-column banner with a badge, a large headline with a gradient highlight, intro text, two buttons, quick stats, and a portrait with a floating name card.
 *
 * @package DevFlow_Portfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php esc_attr_e( 'Hero', 'devflow-portfolio' ); ?>"},"align":"full","className":"devflow-portfolio-hero devflow-portfolio-hero-home","style":{"dimensions":{"minHeight":"85vh"},"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull devflow-portfolio-hero devflow-portfolio-hero-home" style="min-height:85vh;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%">
			<!-- wp:paragraph {"className":"is-style-devflow-portfolio-badge"} -->
			<p class="is-style-devflow-portfolio-badge"><?php esc_html_e( 'Supply Chain Expert', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"className":"is-style-devflow-portfolio-gradient","style":{"typography":{"fontSize":"clamp(2.5rem, 1.25rem + 3.6vw, 4rem)","lineHeight":"1.08","letterSpacing":"-0.035em"},"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|40"}}}} -->
			<h1 class="wp-block-heading is-style-devflow-portfolio-gradient" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--40);font-size:clamp(2.5rem, 1.25rem + 3.6vw, 4rem);letter-spacing:-0.035em;line-height:1.08"><?php esc_html_e( 'I\'m Debashish Debnath.', 'devflow-portfolio' ); ?><br><mark style="background-color:rgba(0, 0, 0, 0);font-size:0.55em" class="has-inline-color has-primary-color"><?php esc_html_e( 'Supply Chain & Logistics Strategist.', 'devflow-portfolio' ); ?></mark></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.65"}},"textColor":"muted","fontSize":"large"} -->
			<p class="has-muted-color has-text-color has-large-font-size" style="line-height:1.65"><?php esc_html_e( 'Expert in designing and implementing supply chain solutions, business automation, and strategic logistics optimization. Passionate about driving organizational growth and continuous improvement.', 'devflow-portfolio' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"1.25rem","top":"1rem"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
				<!-- wp:button {"className":"is-style-devflow-portfolio-light","style":{"spacing":{"padding":{"top":"0.875rem","bottom":"0.875rem","left":"1.75rem","right":"1.75rem"}}}} -->
				<div class="wp-block-button is-style-devflow-portfolio-light"><a class="wp-block-button__link wp-element-button" href="https://www.linkedin.com/in/debnathdebashish/" target="_blank" rel="noopener noreferrer" style="padding-top:0.875rem;padding-right:1.75rem;padding-bottom:0.875rem;padding-left:1.75rem"><?php esc_html_e( 'View LinkedIn', 'devflow-portfolio' ); ?></a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline","style":{"spacing":{"padding":{"top":"0.875rem","bottom":"0.875rem","left":"1.75rem","right":"1.75rem"}}}} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#contact" style="padding-top:0.875rem;padding-right:1.75rem;padding-bottom:0.875rem;padding-left:1.75rem"><?php esc_html_e( 'Get in Touch', 'devflow-portfolio' ); ?> &rarr;</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:group {"metadata":{"name":"<?php esc_attr_e( 'Stats', 'devflow-portfolio' ); ?>"},"className":"devflow-portfolio-hero-stats","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"top":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"grid","columnCount":3}} -->
			<div class="wp-block-group devflow-portfolio-hero-stats" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--40)">
				<!-- wp:group {"style":{"spacing":{"blockGap":"0.125rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"contrast","fontSize":"x-large"} -->
					<p class="has-contrast-color has-text-color has-x-large-font-size" style="font-weight:700;line-height:1.2"><?php esc_html_e( '7+', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"textColor":"subtle","fontSize":"small"} -->
					<p class="has-subtle-color has-text-color has-small-font-size"><?php esc_html_e( 'Years of experience', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"style":{"spacing":{"blockGap":"0.125rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"contrast","fontSize":"x-large"} -->
					<p class="has-contrast-color has-text-color has-x-large-font-size" style="font-weight:700;line-height:1.2"><?php esc_html_e( '4', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"textColor":"subtle","fontSize":"small"} -->
					<p class="has-subtle-color has-text-color has-small-font-size"><?php esc_html_e( 'Postgraduate qualifications', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"style":{"spacing":{"blockGap":"0.125rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"contrast","fontSize":"x-large"} -->
					<p class="has-contrast-color has-text-color has-x-large-font-size" style="font-weight:700;line-height:1.2"><?php esc_html_e( '8', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"textColor":"subtle","fontSize":"small"} -->
					<p class="has-subtle-color has-text-color has-small-font-size"><?php esc_html_e( 'Core expertise areas', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"52%","className":"devflow-portfolio-hero-media"} -->
		<div class="wp-block-column is-vertically-aligned-center devflow-portfolio-hero-media" style="flex-basis:52%">
			<!-- wp:group {"metadata":{"name":"<?php esc_attr_e( 'Portrait', 'devflow-portfolio' ); ?>"},"className":"devflow-portfolio-hero-portrait","layout":{"type":"default"}} -->
			<div class="wp-block-group devflow-portfolio-hero-portrait">
				<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"devflow-portfolio-hero-photo"} -->
				<figure class="wp-block-image size-full devflow-portfolio-hero-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/debashish.png' ) ); ?>" alt="<?php esc_attr_e( 'Debashish Debnath - Supply Chain & Logistics Strategist', 'devflow-portfolio' ); ?>" style="aspect-ratio:4/5;object-fit:contain"/></figure>
				<!-- /wp:image -->

				<!-- wp:group {"className":"devflow-portfolio-hero-card devflow-portfolio-hero-card-name","style":{"spacing":{"blockGap":"0.125rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group devflow-portfolio-hero-card devflow-portfolio-hero-card-name">
					<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.3"}},"textColor":"contrast"} -->
					<p class="has-contrast-color has-text-color" style="font-weight:700;line-height:1.3"><?php esc_html_e( 'Debashish Debnath', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
					<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Supply Chain & Logistics Strategist', 'devflow-portfolio' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
