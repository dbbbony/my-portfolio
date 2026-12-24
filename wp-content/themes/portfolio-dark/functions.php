<?php
/**
 * Portfolio Dark theme functions.
 *
 * @package Portfolio_Dark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function portfolio_dark_setup() {
	load_theme_textdomain( 'portfolio-dark', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'portfolio-dark' ),
			'footer'  => __( 'Footer Menu', 'portfolio-dark' ),
		)
	);

	add_image_size( 'portfolio-card', 720, 405, true );
}
add_action( 'after_setup_theme', 'portfolio_dark_setup' );

function portfolio_dark_assets() {
	wp_enqueue_style(
		'portfolio-dark-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'portfolio-dark-style',
		get_stylesheet_uri(),
		array( 'portfolio-dark-fonts' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'portfolio_dark_assets' );

function portfolio_dark_register_project_cpt() {
	register_post_type(
		'project',
		array(
			'labels'       => array(
				'name'          => __( 'Projects', 'portfolio-dark' ),
				'singular_name' => __( 'Project', 'portfolio-dark' ),
				'add_new_item'  => __( 'Add New Project', 'portfolio-dark' ),
				'edit_item'     => __( 'Edit Project', 'portfolio-dark' ),
				'search_items'  => __( 'Search Projects', 'portfolio-dark' ),
			),
			'public'       => true,
			'has_archive'  => 'portfolio',
			'rewrite'      => array( 'slug' => 'portfolio' ),
			'menu_icon'    => 'dashicons-portfolio',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'portfolio_dark_register_project_cpt' );

function portfolio_dark_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'portfolio_dark_excerpt_length' );

function portfolio_dark_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'portfolio_dark_excerpt_more' );
