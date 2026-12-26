<?php
/**
 * PluginHub theme bootstrap.
 *
 * @package PluginHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme version. Keep in sync with style.css header and README.md.
 *
 * Bump rules:
 *  - 1.x.x : breaking changes (template/function removals)
 *  - x.1.x : new features (new templates, options, integrations)
 *  - x.x.1 : minor changes and bug fixes
 */
define( 'PLUGINHUB_VERSION', '1.0.0' );

define( 'PLUGINHUB_DIR', get_template_directory() );
define( 'PLUGINHUB_URI', get_template_directory_uri() );

require PLUGINHUB_DIR . '/inc/template-tags.php';
require PLUGINHUB_DIR . '/inc/customizer.php';
require PLUGINHUB_DIR . '/inc/plugin-cpt.php';

/**
 * Theme setup.
 */
function pluginhub_setup() {
	load_theme_textdomain( 'pluginhub', PLUGINHUB_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'pluginhub' ),
		'footer'  => __( 'Footer Menu', 'pluginhub' ),
	) );

	add_image_size( 'pluginhub-card', 640, 400, true );
	add_image_size( 'pluginhub-icon', 128, 128, true );
}
add_action( 'after_setup_theme', 'pluginhub_setup' );

/**
 * Enqueue styles and scripts.
 */
function pluginhub_assets() {
	wp_enqueue_style(
		'pluginhub-main',
		PLUGINHUB_URI . '/assets/css/main.css',
		array(),
		PLUGINHUB_VERSION
	);

	wp_enqueue_script(
		'pluginhub-main',
		PLUGINHUB_URI . '/assets/js/main.js',
		array(),
		PLUGINHUB_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'pluginhub_assets' );

/**
 * Widget areas.
 */
function pluginhub_widgets() {
	register_sidebar( array(
		'name'          => __( 'Footer Column 1', 'pluginhub' ),
		'id'            => 'footer-1',
		'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="footer-widget-title">',
		'after_title'   => '</h4>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer Column 2', 'pluginhub' ),
		'id'            => 'footer-2',
		'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="footer-widget-title">',
		'after_title'   => '</h4>',
	) );
	register_sidebar( array(
		'name'          => __( 'Sidebar', 'pluginhub' ),
		'id'            => 'sidebar-1',
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'pluginhub_widgets' );

/**
 * Declare WooCommerce support.
 */
function pluginhub_woocommerce_support() {
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 400,
		'single_image_width'    => 800,
		'product_grid'          => array(
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 6,
		),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'pluginhub_woocommerce_support' );

/**
 * Body class helper.
 */
function pluginhub_body_classes( $classes ) {
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}
	if ( is_singular( 'plugin' ) ) {
		$classes[] = 'single-plugin-page';
	}
	return $classes;
}
add_filter( 'body_class', 'pluginhub_body_classes' );