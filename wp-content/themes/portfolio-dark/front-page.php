<?php
/**
 * Front page — full portfolio landing page.
 *
 * @package Portfolio_Dark
 */

get_header();

$linkedin = 'https://www.linkedin.com/in/debnathdebashish/';
$youtube  = 'https://www.youtube.com/@debashishdebnath';
$yt_chan  = 'https://www.youtube.com/channel/UCzVnI1AHBHvKvPUVUYGZQQA';

$insights = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 5,
		'ignore_sticky_posts' => true,
	)
);

$experience = array(
	array(
		'title'   => 'Deputy Manager',
		'company' => 'Akij Cement Company Ltd.',
		'date'    => 'Aug 2025 - Present',
		'desc'    => 'Leading supply chain and logistics operations',
	),
	array(
		'title'   => 'Deputy Manager',
		'company' => 'AKIJ Shipping Line Ltd',
		'date'    => 'Jul 2021 - Jul 2025',
		'desc'    => 'Strategic oversight of shipping and logistics',
	),
	array(
		'title'   => 'Assistant Manager',
		'company' => 'Akij Food & Beverage Ltd',
		'date'    => 'Jul 2018 - Jun 2021',
		'desc'    => 'E-Supply chain management, inventory and vendor management',
	),
);

$skills = array(
	'Supply Chain Strategy',
	'Logistics Optimization',
	'Business Automation',
	'ERP Implementation',
	'Procurement',
	'Vendor Management',
	'Analytics',
	'Process Design',
);

$masters = array(
	'MPSM - Masters in Procurement and Supply Management',
	'MBA - Human Resource Management',
	'Port & Shipping Management',
	'PSM - Post Graduate Diploma in Supply Chain Management',
);

$certifications = array(
	'Supply Chain Analytics (Coursera - Rutgers University)',
	'Supply Chain Management: Be Global (Coursera - Macquarie University)',
);
?>

<main>

	<!-- Hero -->
	<section class="hero">
		<div class="hero-grid">
			<div>
				<div class="hero-badge">Supply Chain Expert</div>
				<h1 class="grad-text">Debashish Debnath</h1>
				<p class="hero-role">Supply Chain &amp; Logistics Strategist</p>
				<p class="hero-desc">Expert in designing and implementing supply chain solutions, business automation, and strategic logistics optimization. Passionate about driving organizational growth and continuous improvement.</p>
				<div class="hero-actions">
					<a class="btn btn-blue" href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer"><?php echo debnath_icon( 'linkedin' ); // phpcs:ignore ?> View LinkedIn</a>
					<a class="btn btn-soft" href="#contact"><?php echo debnath_icon( 'mail' ); // phpcs:ignore ?> Get in Touch</a>
				</div>
			</div>
			<div class="hero-photo">
				<div class="hero-photo-wrap">
					<div class="hero-photo-glow"></div>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/debashish.png' ); ?>" alt="Debashish Debnath - Professional headshot" width="400" height="480">
				</div>
			</div>
		</div>
	</section>

	<!-- About -->
	<section id="about" class="section bg-soft">
		<div class="container">
			<h2>About</h2>
			<div class="about-grid">
				<div class="about-text">
					<p>I am a Supply Chain, Logistics, and Business Automation expert with a proven track record of success across diverse industries. I excel at designing and implementing integrated supply chain solutions, optimizing logistics operations, and driving organizational efficiency through strategic planning and process innovation.</p>
					<p>My expertise spans procurement strategy, vendor management, inventory optimization, supply chain analytics, and ERP implementation. I'm passionate about helping organizations achieve operational excellence and sustainable growth.</p>
				</div>
				<div class="strengths">
					<h3>Key Strengths</h3>
					<ul>
						<li><span class="strength-icon"><?php echo debnath_icon( 'star' ); // phpcs:ignore ?></span><span>Supply Chain Strategy &amp; Optimization</span></li>
						<li><span class="strength-icon"><?php echo debnath_icon( 'star' ); // phpcs:ignore ?></span><span>Business Automation &amp; Process Design</span></li>
						<li><span class="strength-icon"><?php echo debnath_icon( 'star' ); // phpcs:ignore ?></span><span>ERP Implementation &amp; System Integration</span></li>
						<li><span class="strength-icon"><?php echo debnath_icon( 'star' ); // phpcs:ignore ?></span><span>Strategic Leadership &amp; Team Development</span></li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- Experience -->
	<section id="experience" class="section experience-section">
		<div class="container">
			<div style="margin-bottom: 3rem;">
				<h2 style="margin-bottom: 1rem;">Experience</h2>
				<div class="section-title-underline"></div>
			</div>
			<div class="experience-list">
				<?php foreach ( $experience as $job ) : ?>
					<div class="exp-card">
						<div class="exp-head">
							<div class="exp-left">
								<div class="exp-icon"><?php echo debnath_icon( 'briefcase' ); // phpcs:ignore ?></div>
								<div>
									<h3><?php echo esc_html( $job['title'] ); ?></h3>
									<p class="exp-company"><?php echo esc_html( $job['company'] ); ?></p>
								</div>
							</div>
							<div class="exp-date"><?php echo esc_html( $job['date'] ); ?></div>
						</div>
						<div class="exp-location">
							<span class="pin"><?php echo debnath_icon( 'pin' ); // phpcs:ignore ?></span>
							<span>Dhaka, Bangladesh</span>
						</div>
						<p class="exp-desc"><?php echo esc_html( $job['desc'] ); ?></p>
						<div class="exp-line"></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- Skills & Expertise -->
	<section id="skills" class="section bg-soft">
		<div class="container">
			<h2>Skills &amp; Expertise</h2>
			<div class="skills-grid">
				<div class="skills-col">
					<h3><span class="round-icon"><?php echo debnath_icon( 'star' ); // phpcs:ignore ?></span> Professional Skills</h3>
					<div class="pills">
						<?php foreach ( $skills as $skill ) : ?>
							<span class="pill"><?php echo esc_html( $skill ); ?></span>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="skills-col">
					<h3><span class="round-icon"><?php echo debnath_icon( 'award' ); // phpcs:ignore ?></span> Certifications &amp; Education</h3>
					<div class="cert-box">
						<h4>Master's Degrees</h4>
						<ul>
							<?php foreach ( $masters as $item ) : ?>
								<li><span class="diamond">&#9670;</span><span><?php echo esc_html( $item ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
					<div class="cert-box">
						<h4>Online Certifications</h4>
						<ul>
							<?php foreach ( $certifications as $item ) : ?>
								<li><span class="diamond">&#9670;</span><span><?php echo esc_html( $item ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Insights & Articles -->
	<section id="articles" class="section">
		<div class="container">
			<h2 class="articles-title">Insights &amp; Articles</h2>
			<p class="articles-lead">Sharing thoughts and insights on supply chain management, business automation, and operational excellence.</p>

			<div class="articles-grid">
				<?php if ( $insights->have_posts() ) : ?>
					<?php
					while ( $insights->have_posts() ) :
						$insights->the_post();
						$cats = get_the_category();
						$cat  = ! empty( $cats ) ? $cats[0]->name : 'Insight';
						?>
						<article class="article-card">
							<div class="article-inner">
								<div class="article-top">
									<span class="article-badge"><?php echo esc_html( $cat ); ?></span>
									<span class="article-year"><?php echo esc_html( get_the_date( 'Y' ) ); ?></span>
								</div>
								<h3><?php the_title(); ?></h3>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
								<a class="article-link" href="<?php the_permalink(); ?>">Read Article <?php echo debnath_icon( 'arrow' ); // phpcs:ignore ?></a>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				<?php else : ?>
					<?php
					$fallback = array(
						array( 'Automation', 'Digital Transformation in Supply Chain', 'How business automation and ERP systems revolutionize logistics operations and drive efficiency gains. Exploring real-world implementation strategies.' ),
						array( 'Procurement', 'Strategic Vendor Management', 'Best practices for building strong vendor relationships, optimizing procurement costs, and ensuring supply chain resilience in dynamic markets.' ),
						array( 'Analytics', 'Supply Chain Analytics & Insights', 'Leveraging data-driven decision-making to optimize inventory levels, reduce costs, and improve delivery performance across global networks.' ),
						array( 'E-Commerce', 'E-Commerce Supply Chain Excellence', 'Managing rapid fulfillment demands while maintaining cost efficiency. Strategies for omnichannel logistics and customer satisfaction.' ),
						array( 'Process Design', 'Process Innovation for Competitive Advantage', 'How continuous improvement methodologies and lean thinking transform organizational performance and create sustainable business value.' ),
					);
					foreach ( $fallback as $item ) :
						?>
						<article class="article-card">
							<div class="article-inner">
								<div class="article-top">
									<span class="article-badge"><?php echo esc_html( $item[0] ); ?></span>
									<span class="article-year">2024</span>
								</div>
								<h3><?php echo esc_html( $item[1] ); ?></h3>
								<p><?php echo esc_html( $item[2] ); ?></p>
								<a class="article-link" href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">Read on LinkedIn <?php echo debnath_icon( 'external' ); // phpcs:ignore ?></a>
							</div>
						</article>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Video Content -->
	<section id="videos" class="section videos-section">
		<div class="container">
			<div class="videos-head">
				<h2>Video Content</h2>
				<div class="section-title-underline"></div>
				<p class="section-lead">Featured video series covering cutting-edge supply chain strategies and digital transformation insights.</p>
			</div>

			<div class="videos-grid">
				<div>
					<div class="video-frame">
						<div class="ratio">
							<iframe src="https://www.youtube.com/embed/pdcJJpsOPGw?si=QnysqY97htqL32Dd" title="Digital Supply Chain in the Tech ERA" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
					</div>

					<div>
						<h3 class="video-title">Digital Supply Chain in the Tech ERA</h3>
						<div class="video-meta">
							<span class="video-badge">Featured</span>
							<span class="video-duration"><?php echo debnath_icon( 'play' ); // phpcs:ignore ?> Duration: 15:42</span>
							<span class="video-year">2024</span>
						</div>
						<p class="video-desc">Exploring how digital transformation and emerging technologies are revolutionizing supply chain management, from AI-driven forecasting to blockchain integration.</p>
						<div class="video-actions">
							<a class="btn btn-youtube" href="<?php echo esc_url( $yt_chan ); ?>" target="_blank" rel="noopener noreferrer"><?php echo debnath_icon( 'youtube' ); // phpcs:ignore ?> Watch on YouTube</a>
							<a class="btn btn-soft-grad" href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer"><?php echo debnath_icon( 'linkedin' ); // phpcs:ignore ?> Share on LinkedIn</a>
						</div>
					</div>
				</div>

				<div class="video-side">
					<div class="side-card side-blue">
						<h4><span class="round-icon"><?php echo debnath_icon( 'play' ); // phpcs:ignore ?></span> Video Series</h4>
						<p>Deep dives into supply chain transformation, digital innovation, and strategic logistics management.</p>
						<div class="small">Updated quarterly with new content</div>
					</div>

					<div class="side-card side-cyan">
						<h4>Topics Covered</h4>
						<ul>
							<li><span class="check">&#10003;</span><span>Digital transformation strategies</span></li>
							<li><span class="check">&#10003;</span><span>AI &amp; automation in supply chain</span></li>
							<li><span class="check">&#10003;</span><span>Blockchain &amp; traceability</span></li>
							<li><span class="check">&#10003;</span><span>Real-world case studies</span></li>
						</ul>
					</div>

					<a class="btn-subscribe" href="<?php echo esc_url( $youtube ); ?>" target="_blank" rel="noopener noreferrer">
						<div class="top"><?php echo debnath_icon( 'youtube' ); // phpcs:ignore ?> Subscribe to Channel</div>
						<div class="small">Get notified of new uploads</div>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- Follow Me -->
	<section id="social" class="section social-section">
		<div class="container">
			<div class="social-head">
				<h2>Follow Me</h2>
				<div class="section-title-underline"></div>
			</div>

			<div class="social-grid">
				<a class="social-card social-fb" href="https://www.facebook.com/dbbony0077/" target="_blank" rel="noopener noreferrer">
					<div class="social-inner">
						<div class="social-icon"><?php echo debnath_icon( 'facebook' ); // phpcs:ignore ?></div>
						<h3>Facebook</h3>
						<p>Follow for updates</p>
						<span class="social-link">Visit <?php echo debnath_icon( 'external' ); // phpcs:ignore ?></span>
					</div>
				</a>

				<a class="social-card social-ig" href="https://www.instagram.com/idebashishbony/" target="_blank" rel="noopener noreferrer">
					<div class="social-inner">
						<div class="social-icon"><?php echo debnath_icon( 'instagram' ); // phpcs:ignore ?></div>
						<h3>Instagram</h3>
						<p>Daily insights &amp; photos</p>
						<span class="social-link">Visit <?php echo debnath_icon( 'external' ); // phpcs:ignore ?></span>
					</div>
				</a>

				<a class="social-card social-yt" href="<?php echo esc_url( $youtube ); ?>" target="_blank" rel="noopener noreferrer">
					<div class="social-inner">
						<div class="social-icon"><?php echo debnath_icon( 'youtube' ); // phpcs:ignore ?></div>
						<h3>YouTube</h3>
						<p>Video content &amp; tutorials</p>
						<span class="social-link">Visit <?php echo debnath_icon( 'external' ); // phpcs:ignore ?></span>
					</div>
				</a>

				<a class="social-card social-wa" href="https://wa.me/8801714101077" target="_blank" rel="noopener noreferrer">
					<div class="social-inner">
						<div class="social-icon"><?php echo debnath_icon( 'whatsapp' ); // phpcs:ignore ?></div>
						<h3>WhatsApp</h3>
						<p>Direct messaging</p>
						<span class="social-link">Chat <?php echo debnath_icon( 'external' ); // phpcs:ignore ?></span>
					</div>
				</a>
			</div>
		</div>
	</section>

	<!-- Let's Connect -->
	<section id="contact" class="section bg-soft">
		<div class="container">
			<h2>Let's Connect</h2>
			<div class="contact-grid">
				<a class="contact-card contact-linkedin" href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">
					<div class="contact-head"><?php echo debnath_icon( 'linkedin' ); // phpcs:ignore ?><h3>LinkedIn</h3></div>
					<p class="desc">Connect and follow my latest insights and updates.</p>
					<span class="contact-link">View Profile <?php echo debnath_icon( 'external' ); // phpcs:ignore ?></span>
				</a>

				<a class="contact-card contact-personal" href="mailto:dbbony@gmail.com">
					<div class="contact-head"><?php echo debnath_icon( 'mail' ); // phpcs:ignore ?><h3>Personal Email</h3></div>
					<p class="email">dbbony@gmail.com</p>
					<p class="contact-desc-small small">Primary contact for inquiries</p>
				</a>

				<a class="contact-card contact-work" href="mailto:bony@akijresource.com">
					<div class="contact-head"><?php echo debnath_icon( 'mail' ); // phpcs:ignore ?><h3>Work Email</h3></div>
					<p class="email">bony@akijresource.com</p>
					<p class="contact-desc-small small">AKIJ Group enterprise contact</p>
				</a>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
