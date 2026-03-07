<?php
/**
 * NeonPulse Child Theme Functions
 *
 * @package NeonPulse_Child
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ─── Theme Setup ────────────────────────────────────────────────────────────

add_action( 'after_setup_theme', 'neonpulse_setup' );

function neonpulse_setup() {
	// Make theme translatable
	load_child_theme_textdomain( 'neonpulse-child', get_stylesheet_directory() . '/languages' );

	// Title tag support
	add_theme_support( 'title-tag' );

	// Post thumbnails
	add_theme_support( 'post-thumbnails' );

	// HTML5 markup
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'script',
		'style',
	) );

	// Custom logo
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// Register nav menus
	register_nav_menus( array(
		'primary'  => esc_html__( 'Primary Navigation', 'neonpulse-child' ),
		'footer'   => esc_html__( 'Footer Navigation', 'neonpulse-child' ),
		'social'   => esc_html__( 'Social Links Menu', 'neonpulse-child' ),
	) );

	// Wide / full image alignment support
	add_theme_support( 'align-wide' );

	// Responsive embeds
	add_theme_support( 'responsive-embeds' );

	// Editor styles
	add_editor_style( 'assets/css/editor-style.css' );
}

// ─── Enqueue Styles & Scripts ────────────────────────────────────────────────

add_action( 'wp_enqueue_scripts', 'neonpulse_enqueue_assets' );

function neonpulse_enqueue_assets() {
	$parent_style = 'twentytwentyfour-style';

	// Parent theme stylesheet
	wp_enqueue_style(
		$parent_style,
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( 'twentytwentyfour' )->get( 'Version' )
	);

	// Child theme stylesheet
	wp_enqueue_style(
		'neonpulse-child-style',
		get_stylesheet_uri(),
		array( $parent_style ),
		wp_get_theme()->get( 'Version' )
	);

	// Main JS
	wp_enqueue_script(
		'neonpulse-main',
		get_stylesheet_directory_uri() . '/assets/js/main.js',
		array(),
		'1.0.0',
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	// Comment reply script (only on singular posts with comments open)
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

// ─── Widgets / Sidebars ──────────────────────────────────────────────────────

add_action( 'widgets_init', 'neonpulse_widgets_init' );

function neonpulse_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Blog Sidebar', 'neonpulse-child' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'neonpulse-child' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Widget Area', 'neonpulse-child' ),
		'id'            => 'footer-1',
		'description'   => esc_html__( 'Footer widgets.', 'neonpulse-child' ),
		'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="footer-widget-title">',
		'after_title'   => '</h4>',
	) );
}

// ─── Custom Excerpt Length ───────────────────────────────────────────────────

add_filter( 'excerpt_length', 'neonpulse_excerpt_length' );

function neonpulse_excerpt_length( $length ) {
	return 30;
}

add_filter( 'excerpt_more', 'neonpulse_excerpt_more' );

function neonpulse_excerpt_more( $more ) {
	return '&hellip;';
}

// ─── Custom Post Categories (for AI/Tech blog) ───────────────────────────────

add_action( 'init', 'neonpulse_register_taxonomies' );

function neonpulse_register_taxonomies() {
	// Ensure default categories work; add a custom "Topic" taxonomy for extra flexibility
	register_taxonomy(
		'topic',
		'post',
		array(
			'label'             => esc_html__( 'Topics', 'neonpulse-child' ),
			'rewrite'           => array( 'slug' => 'topic' ),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
		)
	);
}

// ─── Body Classes ────────────────────────────────────────────────────────────

add_filter( 'body_class', 'neonpulse_body_classes' );

function neonpulse_body_classes( $classes ) {
	if ( is_singular() ) {
		$classes[] = 'singular';
	}
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}
	return $classes;
}

// ─── Accessibility: Skip Link ────────────────────────────────────────────────

add_action( 'wp_body_open', 'neonpulse_skip_link' );

function neonpulse_skip_link() {
	echo '<a class="skip-link" href="#main-content">' . esc_html__( 'Skip to main content', 'neonpulse-child' ) . '</a>';
}

// ─── Accessibility: Lang Attribute ──────────────────────────────────────────

add_filter( 'language_attributes', 'neonpulse_language_attributes' );

function neonpulse_language_attributes( $output ) {
	// Ensure dir attribute is set
	if ( ! str_contains( $output, 'dir=' ) ) {
		$output .= ' dir="ltr"';
	}
	return $output;
}

// ─── Remove Emoji Scripts (performance) ─────────────────────────────────────

add_action( 'init', 'neonpulse_disable_emojis' );

function neonpulse_disable_emojis() {
	remove_action( 'wp_head',             'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script'    );
	remove_action( 'wp_print_styles',     'print_emoji_styles'              );
	remove_action( 'admin_print_styles',  'print_emoji_styles'              );
	remove_filter( 'the_content_feed',    'wp_staticize_emoji'              );
	remove_filter( 'comment_text_rss',    'wp_staticize_emoji'              );
	remove_filter( 'wp_mail',             'wp_staticize_emoji_for_email'    );
}

// ─── Image Sizes ─────────────────────────────────────────────────────────────

add_action( 'after_setup_theme', 'neonpulse_image_sizes' );

function neonpulse_image_sizes() {
	add_image_size( 'neonpulse-card',   800, 450, true );
	add_image_size( 'neonpulse-hero',  1600, 600, true );
	add_image_size( 'neonpulse-thumb',  400, 400, true );
}

// ─── Security: Remove WP Version ─────────────────────────────────────────────

remove_action( 'wp_head', 'wp_generator' );
