<?php
/**
 * Template Name: Contact
 *
 * @package Portfolio_Dark
 */

get_header();
?>

<main class="page-wrap">
	<div class="container">
		<header class="page-header">
			<span class="eyebrow"><?php esc_html_e( 'Contact', 'portfolio-dark' ); ?></span>
			<h1><?php esc_html_e( 'Let\'s work together', 'portfolio-dark' ); ?></h1>
			<p><?php esc_html_e( 'Have a project, a question, or just want to say hi? Drop a message and I\'ll get back to you as soon as I can.', 'portfolio-dark' ); ?></p>
		</header>

		<div class="contact-grid">
			<div class="contact-card">
				<div class="contact-item">
					<div class="contact-icon">&#9993;</div>
					<div>
						<strong><?php esc_html_e( 'Email', 'portfolio-dark' ); ?></strong>
						<span>hello@example.com</span>
					</div>
				</div>
				<div class="contact-item">
					<div class="contact-icon">&#127968;</div>
					<div>
						<strong><?php esc_html_e( 'Location', 'portfolio-dark' ); ?></strong>
						<span><?php esc_html_e( 'Dhaka, Bangladesh', 'portfolio-dark' ); ?></span>
					</div>
				</div>
				<div class="contact-item">
					<div class="contact-icon">&#128172;</div>
					<div>
						<strong><?php esc_html_e( 'Social', 'portfolio-dark' ); ?></strong>
						<span>GitHub &middot; LinkedIn &middot; Dribbble</span>
					</div>
				</div>
			</div>

			<div class="contact-card">
				<form action="mailto:hello@example.com" method="post" enctype="text/plain">
					<div class="form-row">
						<div class="form-field">
							<label for="cf-name"><?php esc_html_e( 'Name', 'portfolio-dark' ); ?></label>
							<input type="text" id="cf-name" name="name" placeholder="Your name" required>
						</div>
						<div class="form-field">
							<label for="cf-email"><?php esc_html_e( 'Email', 'portfolio-dark' ); ?></label>
							<input type="email" id="cf-email" name="email" placeholder="you@example.com" required>
						</div>
					</div>
					<div class="form-field">
						<label for="cf-subject"><?php esc_html_e( 'Subject', 'portfolio-dark' ); ?></label>
						<input type="text" id="cf-subject" name="subject" placeholder="Project inquiry">
					</div>
					<div class="form-field">
						<label for="cf-message"><?php esc_html_e( 'Message', 'portfolio-dark' ); ?></label>
						<textarea id="cf-message" name="message" rows="6" placeholder="Tell me about your project..." required></textarea>
					</div>
					<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Send Message', 'portfolio-dark' ); ?> &rarr;</button>
					<p class="form-note"><?php esc_html_e( 'This form opens your email client. Replace the placeholder email with your own.', 'portfolio-dark' ); ?></p>
				</form>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
