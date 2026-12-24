<?php
/**
 * Plugin Name: Portfolio Site Setup
 * Description: Auto-installs WordPress and seeds the Debashish Debnath portfolio content on first boot.
 * Version: 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		if ( ! is_blog_installed() ) {
			require_once ABSPATH . 'wp-admin/includes/upgrade.php';
			wp_install( 'Debashish Debnath', 'admin', 'admin@example.com', true, '', 'Portfolio-Admin-2026!' );
		}
	},
	1
);

add_action(
	'init',
	function () {
		if ( get_option( 'pd_site_seeded_v3' ) ) {
			return;
		}

		$theme = 'devflow-portfolio';
		update_option( 'template', $theme );
		update_option( 'stylesheet', $theme );

		update_option( 'blogname', 'Debashish Debnath' );
		update_option( 'blogdescription', 'Supply Chain & Logistics Strategist' );
		update_option( 'permalink_structure', '/%postname%/' );
		update_option( 'default_comment_status', 'closed' );

		// Remove default WordPress content.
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

		$about_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'About',
				'post_name'    => 'about',
				'post_content' => '<p>I am a Supply Chain, Logistics, and Business Automation expert with a proven track record of success across diverse industries. I excel at designing and implementing integrated supply chain solutions, optimizing logistics operations, and driving organizational efficiency through strategic planning and process innovation.</p><p>My expertise spans procurement strategy, vendor management, inventory optimization, supply chain analytics, and ERP implementation. I\'m passionate about helping organizations achieve operational excellence and sustainable growth.</p>',
			)
		);

		$contact_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Contact',
				'post_name'    => 'contact',
				'post_content' => '<p>Let\'s connect.</p><ul><li>LinkedIn: <a href="https://www.linkedin.com/in/debnathdebashish/" target="_blank" rel="noopener">linkedin.com/in/debnathdebashish</a></li><li>Personal Email: <a href="mailto:dbbony@gmail.com">dbbony@gmail.com</a></li><li>Work Email: <a href="mailto:bony@akijresource.com">bony@akijresource.com</a></li><li>WhatsApp: <a href="https://wa.me/8801714101077" target="_blank" rel="noopener">+880 1714 101077</a></li></ul>',
			)
		);

		$blog_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Insights',
				'post_name'   => 'insights',
			)
		);

		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
		update_option( 'page_for_posts', $blog_id );

		// --- Insight articles (as WordPress posts) ---
		$posts = array(
			array(
				'title'   => 'Digital Transformation in Supply Chain',
				'cat'     => 'Automation',
				'date'    => '2024-11-18 10:00:00',
				'excerpt' => 'How business automation and ERP systems revolutionize logistics operations and drive efficiency gains. Exploring real-world implementation strategies.',
				'content' => '<p>How business automation and ERP systems revolutionize logistics operations and drive efficiency gains. Exploring real-world implementation strategies.</p><h2>The modern supply chain is digital</h2><p>From demand forecasting to last-mile delivery, every link in the chain now generates data. Organizations that connect these data points through integrated ERP platforms gain real-time visibility, faster decisions, and lower operating costs.</p><h2>Where to start</h2><p>The most successful digital transformations begin with a clear process map, a prioritized set of high-impact use cases, and strong change management. Automation should simplify work — not complicate it.</p><ul><li>Map and standardize core processes first</li><li>Automate the highest-volume, rule-based tasks</li><li>Measure adoption alongside operational KPIs</li></ul>',
			),
			array(
				'title'   => 'Strategic Vendor Management',
				'cat'     => 'Procurement',
				'date'    => '2024-10-12 10:00:00',
				'excerpt' => 'Best practices for building strong vendor relationships, optimizing procurement costs, and ensuring supply chain resilience in dynamic markets.',
				'content' => '<p>Best practices for building strong vendor relationships, optimizing procurement costs, and ensuring supply chain resilience in dynamic markets.</p><h2>Partnerships beat transactions</h2><p>Vendors are an extension of your operations. Clear scorecards, predictable payment terms, and regular performance reviews turn suppliers into long-term partners.</p><h2>Resilience by design</h2><p>Dual sourcing, risk-tiered contracts, and joint contingency planning protect continuity when disruptions hit. The goal is not only the lowest price — it is the most reliable value.</p>',
			),
			array(
				'title'   => 'Supply Chain Analytics & Insights',
				'cat'     => 'Analytics',
				'date'    => '2024-09-09 10:00:00',
				'excerpt' => 'Leveraging data-driven decision-making to optimize inventory levels, reduce costs, and improve delivery performance across global networks.',
				'content' => '<p>Leveraging data-driven decision-making to optimize inventory levels, reduce costs, and improve delivery performance across global networks.</p><h2>From reports to decisions</h2><p>Dashboards are only the beginning. Analytics creates value when it changes a decision — when to reorder, where to position stock, which route to use, and which exceptions need attention first.</p><h2>Key metrics that matter</h2><ul><li>Inventory turns and days of cover</li><li>Perfect order rate and on-time delivery</li><li>Freight cost per unit and cost-to-serve</li></ul>',
			),
			array(
				'title'   => 'E-Commerce Supply Chain Excellence',
				'cat'     => 'E-Commerce',
				'date'    => '2024-08-05 10:00:00',
				'excerpt' => 'Managing rapid fulfillment demands while maintaining cost efficiency. Strategies for omnichannel logistics and customer satisfaction.',
				'content' => '<p>Managing rapid fulfillment demands while maintaining cost efficiency. Strategies for omnichannel logistics and customer satisfaction.</p><h2>Fulfilment at the speed of the customer</h2><p>E-commerce buyers expect fast, predictable delivery. Distributed inventory, smart order routing, and accurate delivery promises are the foundations of a reliable experience.</p><h2>Balancing speed and cost</h2><p>Not every order needs the fastest lane. Segment customers and products, and design delivery options around what each truly values.</p>',
			),
			array(
				'title'   => 'Process Innovation for Competitive Advantage',
				'cat'     => 'Process Design',
				'date'    => '2024-07-08 10:00:00',
				'excerpt' => 'How continuous improvement methodologies and lean thinking transform organizational performance and create sustainable business value.',
				'content' => '<p>How continuous improvement methodologies and lean thinking transform organizational performance and create sustainable business value.</p><h2>Small improvements, compounded</h2><p>Lean thinking is not a one-time project — it is a habit. Teams that regularly review process waste, errors, and bottlenecks uncover savings that compound over time.</p><h2>Make improvement visible</h2><p>Simple visual management, clear standard work, and a culture where people feel safe raising problems turn process design into an ongoing competitive advantage.</p>',
			),
		);

		foreach ( $posts as $p ) {
			$cat = term_exists( $p['cat'], 'category' );
			if ( ! $cat ) {
				$cat = wp_insert_term( $p['cat'], 'category' );
			}
			$cat_id = is_wp_error( $cat ) ? 1 : (int) $cat['term_id'];

			wp_insert_post(
				array(
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_title'    => $p['title'],
					'post_excerpt'  => $p['excerpt'],
					'post_content'  => $p['content'],
					'post_date'     => $p['date'],
					'post_category' => array( $cat_id ),
				)
			);
		}

		update_option( 'pd_site_seeded_v3', 1 );
		flush_rewrite_rules( false );
	},
	20
);
