<?php
/**
 * Plugin Name: Portfolio Site Setup
 * Description: One-time installation and demo content seeder for the Portfolio Dark site.
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Install WordPress automatically on first boot so no manual setup is needed. */
if ( ! is_blog_installed() ) {
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	wp_install( 'My Portfolio', 'admin', 'admin@example.com', true, '', 'Portfolio-Admin-2026!' );
}

add_action(
	'init',
	function () {
		if ( get_option( 'pd_site_seeded' ) ) {
			return;
		}

		$theme = 'portfolio-dark';
		update_option( 'template', $theme );
		update_option( 'stylesheet', $theme );

		update_option( 'blogname', 'My Portfolio' );
		update_option( 'blogdescription', 'Designer & Developer' );
		update_option( 'permalink_structure', '/%postname%/' );
		update_option( 'default_comment_status', 'closed' );

		// Remove the default Hello World post and Sample Page.
		$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
		if ( $hello ) {
			wp_delete_post( $hello->ID, true );
		}
		$sample = get_page_by_path( 'sample-page' );
		if ( $sample ) {
			wp_delete_post( $sample->ID, true );
		}

		// --- Pages ---
		$home_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Home',
				'post_name'   => 'home',
			)
		);

		$about_content = '<p>I am a multidisciplinary designer and developer who loves turning ideas into thoughtful, polished experiences. Over the last few years I have worked with startups, agencies and independent clients on everything from brand systems to full-stack web applications.</p>'
			. '<h2>What I do</h2>'
			. '<p>My work sits at the intersection of visual craft and engineering. I care deeply about clarity, performance and the small details that make products feel effortless.</p>'
			. '<ul><li>Product &amp; interface design</li><li>Front-end development</li><li>Design systems and component libraries</li><li>Brand identity and visual storytelling</li></ul>'
			. '<blockquote><p>Good design is obvious. Great design is transparent.</p></blockquote>'
			. '<h2>Beyond work</h2>'
			. '<p>When I am not designing or coding, you can find me writing about the craft on this blog, experimenting with side projects, or exploring new places with a camera in hand.</p>';

		$about_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'About',
				'post_name'    => 'about',
				'post_content' => $about_content,
			)
		);

		$contact_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Contact',
				'post_name'   => 'contact',
			)
		);
		update_post_meta( $contact_id, '_wp_page_template', 'page-contact.php' );

		$blog_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Blog',
				'post_name'   => 'blog',
			)
		);

		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
		update_option( 'page_for_posts', $blog_id );

		// --- Sample blog posts ---
		$posts = array(
			array(
				'title'   => 'Designing in the Dark: Why Dark UI Works',
				'excerpt' => 'Dark interfaces are more than a trend — they change how users perceive hierarchy, focus and content.',
				'content' => '<p>Dark mode has moved from a novelty toggle to an expectation. But a great dark interface is not just an inverted light theme — it is a different visual language with its own rules for contrast, depth and hierarchy.</p><h2>Contrast without glare</h2><p>Pure black and pure white create harsh edges. Softer off-black backgrounds paired with muted text and a single vibrant accent produce a calmer reading experience while keeping important actions unmistakable.</p><h2>Depth through light, not shadow</h2><p>In dark themes, elevation is best expressed with slightly lighter surfaces and subtle borders rather than heavy drop shadows. A faint gradient glow can guide attention without adding visual noise.</p><blockquote><p>Dark interfaces should feel like a dimly lit studio: focused, calm and intentional.</p></blockquote><p>When done well, dark UI reduces eye strain in low-light environments and makes colorful content — imagery, charts, accents — stand out dramatically.</p>',
			),
			array(
				'title'   => 'Building a Portfolio That Feels Like You',
				'excerpt' => 'Your portfolio is not a gallery of deliverables — it is a story about how you think.',
				'content' => '<p>Most portfolios look the same: a grid of thumbnails followed by a contact form. The ones that get remembered are the ones that reveal personality, process and point of view.</p><h2>Lead with a point of view</h2><p>Before showing a single project, tell visitors who you are and what you believe. A short, confident statement is far more powerful than a list of tools and technologies.</p><h2>Show the thinking, not just the result</h2><p>For each project, explain the problem, the constraints, the decisions you made and what you learned. Clients hire people who can reason, not just execute.</p><ul><li>Keep case studies short and focused</li><li>Use real outcomes and numbers where possible</li><li>Make it effortless to get in touch</li></ul>',
			),
			array(
				'title'   => 'Lessons From My First Year of Freelancing',
				'excerpt' => 'What I wish I had known about clients, pricing, scope and saying no.',
				'content' => '<p>Freelancing is equal parts craft and communication. The technical work is often the easy part — the real challenge is building trust, managing expectations and protecting your focus.</p><h2>Scope is a conversation</h2><p>Every project starts with ambiguity. Writing down assumptions early and revisiting them often prevents the slow creep that turns good projects into exhausting ones.</p><h2>Price for outcomes</h2><p>Hourly billing punishes efficiency. Learning to price based on the value delivered changed both my income and the way clients treated the work.</p><p>The biggest lesson of all: saying no to the wrong project is one of the best ways to make room for the right one.</p>',
			),
		);

		$offset = 2;
		foreach ( $posts as $i => $p ) {
			wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_title'   => $p['title'],
					'post_excerpt' => $p['excerpt'],
					'post_content' => $p['content'],
					'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( "-" . ( $offset + $i * 6 ) . " days" ) ),
				)
			);
		}

		// --- Sample projects ---
		$projects = array(
			array(
				'title'   => 'Aurora Dashboard',
				'excerpt' => 'A modular analytics dashboard for tracking product metrics in real time.',
				'content' => '<p>Aurora is a concept analytics platform designed for product teams who need clarity without clutter. The challenge was presenting dense, live data in a way that feels calm and scannable.</p><h2>Highlights</h2><ul><li>Composable widget grid with drag-and-drop layout</li><li>Dark-first color system built for long sessions</li><li>Accessible chart palette with clear data hierarchy</li></ul><p>The result is a dashboard that turns noise into signals — fast to read, easy to trust.</p>',
			),
			array(
				'title'   => 'Nimbus Notes',
				'excerpt' => 'A minimal note-taking app focused on speed, focus and offline-first writing.',
				'content' => '<p>Nimbus is a distraction-free writing tool built around one principle: capture thoughts before they disappear. Every interaction was reduced to the essentials.</p><h2>What makes it different</h2><ul><li>Instant capture with a single keyboard shortcut</li><li>Clean typography and a focused writing canvas</li><li>Offline-first sync that never interrupts flow</li></ul><p>The interface stays out of the way so ideas can take center stage.</p>',
			),
			array(
				'title'   => 'Pulse Commerce',
				'excerpt' => 'A storefront redesign that cut checkout friction and boosted conversion.',
				'content' => '<p>Pulse is an end-to-end redesign of an e-commerce experience, from product discovery to a streamlined single-page checkout.</p><h2>Approach</h2><ul><li>Mapped every step of the purchase journey</li><li>Reduced checkout fields and eliminated dead ends</li><li>Introduced clear product storytelling and trust signals</li></ul><p>The redesigned flow feels faster, clearer and more confident — on every device.</p>',
			),
			array(
				'title'   => 'Orbit Landing',
				'excerpt' => 'A bold marketing site for a SaaS startup, built for clarity and speed.',
				'content' => '<p>Orbit needed a launch site that could explain a complex product in seconds. The design pairs an expressive dark aesthetic with concise copy and a clear conversion path.</p><h2>Delivered</h2><ul><li>Narrative landing page with feature highlights</li><li>Responsive layouts with strong visual rhythm</li><li>Lightweight build tuned for fast loading</li></ul>',
			),
		);

		$order = 0;
		foreach ( $projects as $p ) {
			wp_insert_post(
				array(
					'post_type'    => 'project',
					'post_status'  => 'publish',
					'post_title'   => $p['title'],
					'post_excerpt' => $p['excerpt'],
					'post_content' => $p['content'],
					'menu_order'   => $order++,
				)
			);
		}

		// --- Primary menu ---
		$menu_name = 'Primary Menu';
		$menu      = wp_get_nav_menu_object( $menu_name );
		if ( ! $menu ) {
			$menu_id = wp_create_nav_menu( $menu_name );
			$items   = array(
				array( 'Home', home_url( '/' ) ),
				array( 'About', get_permalink( $about_id ) ),
				array( 'Portfolio', get_post_type_archive_link( 'project' ) ),
				array( 'Blog', get_permalink( $blog_id ) ),
				array( 'Contact', get_permalink( $contact_id ) ),
			);
			foreach ( $items as $item ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'  => $item[0],
						'menu-item-url'    => $item[1],
						'menu-item-status' => 'publish',
					)
				);
			}
			$locations            = get_theme_mod( 'nav_menu_locations', array() );
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}

		update_option( 'pd_site_seeded', 1 );
		flush_rewrite_rules( false );
	},
	20
);
