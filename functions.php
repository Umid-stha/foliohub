<?php
/**
 * FolioHub functions and definitions.
 *
 * @package FolioHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'FOLIOHUB_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function foliohub_setup() {
	// Make the theme available for translation.
	load_theme_textdomain( 'foliohub', get_template_directory() . '/languages' );

	// Core block-theme support.
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	// Featured image sizes used across the portfolio & blog patterns.
	set_post_thumbnail_size( 800, 800, true );
	add_image_size( 'foliohub-portfolio', 600, 600, true );
	add_image_size( 'foliohub-blog-card', 500, 340, true );

	add_editor_style( 'assets/css/editor-style.css' );
}
add_action( 'after_setup_theme', 'foliohub_setup' );

/**
 * Enqueue front-end assets.
 */
function foliohub_enqueue_assets() {
	// Google Fonts: Poppins (headings) + Inter (body).
	wp_enqueue_style(
		'foliohub-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap',
		array(),
		null
	);

	// Theme styles that theme.json cannot express (progress bars, timeline, cards, hovers).
	wp_enqueue_style(
		'foliohub-style',
		get_stylesheet_uri(),
		array(),
		FOLIOHUB_VERSION
	);

	wp_enqueue_style(
		'foliohub-custom',
		get_template_directory_uri() . '/assets/css/custom.css',
		array( 'foliohub-style' ),
		FOLIOHUB_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'foliohub_enqueue_assets' );

/**
 * Load the same fonts + custom styling in the block editor.
 */
function foliohub_editor_assets() {
	wp_enqueue_style(
		'foliohub-editor-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'foliohub-editor-custom',
		get_template_directory_uri() . '/assets/css/custom.css',
		array(),
		FOLIOHUB_VERSION
	);
}
add_action( 'enqueue_block_editor_assets', 'foliohub_editor_assets' );

/**
 * Register custom block pattern categories so the patterns below
 * show up grouped nicely inside the Pattern inserter.
 */
function foliohub_pattern_categories() {
	register_block_pattern_category(
		'foliohub-sections',
		array( 'label' => __( 'FolioHub Sections', 'foliohub' ) )
	);
}
add_action( 'init', 'foliohub_pattern_categories' );

/**
 * Register navigation menu (used as a fallback / for classic-menu compatibility
 * and so the Navigation block has a menu to reference on first activation).
 */
function foliohub_menus() {
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'foliohub' ),
		)
	);
}
add_action( 'after_setup_theme', 'foliohub_menus' );

/**
 * Widen the default "excerpt more" behaviour used in the Blog / Recent Posts pattern.
 */
function foliohub_excerpt_length( $length ) {
	return 20;
}
add_filter( 'excerpt_length', 'foliohub_excerpt_length' );

function foliohub_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'foliohub_excerpt_more' );

/**
 * Register skill/progress block pattern data as reusable via block patterns
 * (patterns themselves are auto-registered by WordPress from /patterns/*.php,
 * each file's header comment declares its slug, title & categories).
 */
