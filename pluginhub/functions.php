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
define( 'PLUGINHUB_VERSION', '1.4.0' );

define( 'PLUGINHUB_DIR', get_template_directory() );
define( 'PLUGINHUB_URI', get_template_directory_uri() );

require PLUGINHUB_DIR . '/inc/template-tags.php';
require PLUGINHUB_DIR . '/inc/customizer.php';
require PLUGINHUB_DIR . '/inc/woocommerce.php';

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
 * Force PluginHub templates for WooCommerce product archives and singles
 * (overrides WooCommerce's own archive/single templates for the catalog).
 *
 * @param string $template Resolved template path.
 * @return string
 */
function pluginhub_product_templates( $template ) {
	if ( ! pluginhub_has_woocommerce() ) {
		return $template;
	}
	if ( is_post_type_archive( 'product' ) && ! is_tax() && ! is_cart() && ! is_checkout() && ! is_account_page() ) {
		$candidate = PLUGINHUB_DIR . '/archive-product.php';
		if ( file_exists( $candidate ) ) {
			return $candidate;
		}
	}
	if ( is_tax( 'product_cat' ) ) {
		$candidate = PLUGINHUB_DIR . '/taxonomy-product_cat.php';
		if ( file_exists( $candidate ) ) {
			return $candidate;
		}
	}
	if ( is_singular( 'product' ) ) {
		$candidate = PLUGINHUB_DIR . '/single-product.php';
		if ( file_exists( $candidate ) ) {
			return $candidate;
		}
	}
	return $template;
}
add_filter( 'template_include', 'pluginhub_product_templates', 99 );

/**
 * Nav menu fallback when no menu is assigned (lists shop + pages).
 */
function pluginhub_nav_fallback() {
	echo '<ul class="site-nav__list">';
	if ( class_exists( 'WooCommerce' ) ) {
		printf(
			'<li class="menu-item"><a href="%1$s">%2$s</a></li>',
			esc_url( pluginhub_shop_url() ),
			esc_html__( 'Shop', 'pluginhub' )
		);
	}
	wp_list_pages( array(
		'title_li' => '',
		'depth'    => 1,
	) );
	echo '</ul>';
}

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
	if ( class_exists( 'WooCommerce' ) && is_singular( 'product' ) ) {
		$classes[] = 'single-product-page';
	}
	return $classes;
}
add_filter( 'body_class', 'pluginhub_body_classes' );