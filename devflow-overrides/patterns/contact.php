<?php
/**
 * Title: Contact
 * Slug: devflow-portfolio/contact
 * Categories: devflow_portfolio_sections, contact
 * Keywords: contact, message, email, hire, call to action
 * Description: Centered call to action over a faint dot grid: large heading, short intro, a "Say hello" email button, and an email link beside it.
 *
 * @package DevFlow_Portfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php esc_attr_e( 'Contact', 'devflow-portfolio' ); ?>"},"anchor":"contact","align":"full","className":"devflow-portfolio-contact","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"38rem"}} -->
<div id="contact" class="wp-block-group alignfull devflow-portfolio-contact" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"clamp(2.5rem, 1.5rem + 3vw, 3.75rem)","lineHeight":"1.1","letterSpacing":"-0.03em"}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="font-size:clamp(2.5rem, 1.5rem + 3vw, 3.75rem);letter-spacing:-0.03em;line-height:1.1"><?php esc_html_e( 'Let&#8217;s connect', 'devflow-portfolio' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.7"}},"textColor":"muted"} -->
	<p class="has-text-align-center has-muted-color has-text-color" style="line-height:1.7"><?php esc_html_e( 'Have a project in mind, an idea to explore, or just want to connect? I&#8217;m always open to new collaborations and conversations &#8212; reach out on LinkedIn or send an email.', 'devflow-portfolio' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center","verticalAlignment":"center"}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"style":{"spacing":{"padding":{"top":"0.875rem","bottom":"0.875rem","left":"1.75rem","right":"1.75rem"}},"border":{"radius":"var:custom|radius|medium"},"shadow":"var:preset|shadow|glow"}} -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:dbbony@gmail.com" style="border-radius:var(--wp--custom--radius--medium);padding-top:0.875rem;padding-right:1.75rem;padding-bottom:0.875rem;padding-left:1.75rem;box-shadow:var(--wp--preset--shadow--glow)"><?php esc_html_e( 'Say hello', 'devflow-portfolio' ); ?> &rarr;</a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"is-style-outline","style":{"spacing":{"padding":{"top":"0.875rem","bottom":"0.875rem","left":"1.75rem","right":"1.75rem"}}}} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://www.linkedin.com/in/debnathdebashish/" target="_blank" rel="noopener noreferrer" style="padding-top:0.875rem;padding-right:1.75rem;padding-bottom:0.875rem;padding-left:1.75rem"><?php esc_html_e( 'View LinkedIn', 'devflow-portfolio' ); ?> &rarr;</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		<!-- wp:paragraph {"className":"devflow-portfolio-contact-email","style":{"typography":{"fontWeight":"500"}},"fontSize":"small"} -->
		<p class="devflow-portfolio-contact-email has-small-font-size" style="font-weight:500"><a href="mailto:dbbony@gmail.com">dbbony@gmail.com</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
