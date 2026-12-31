<?php
/**
 * Mottershead IT theme setup.
 *
 * @package mottershead-it
 */

defined( 'ABSPATH' ) || exit;

define( 'MIT_VERSION', '2.0.0' );

require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'mottershead-it', get_template_directory() . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 320,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 600,
				'single_image_width'    => 800,
				'product_grid'          => array(
					'default_columns' => 3,
					'default_rows'    => 4,
				),
			)
		);
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_editor_style( 'assets/css/editor.css' );

		register_nav_menus(
			array(
				'primary' => __( 'Header menu', 'mottershead-it' ),
				'footer'  => __( 'Footer menu', 'mottershead-it' ),
			)
		);
	}
);

add_action(
	'after_setup_theme',
	function () {
		$GLOBALS['content_width'] = 720;
	},
	0
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri();
		wp_enqueue_style( 'mottershead-it', $uri . '/assets/css/main.css', array(), MIT_VERSION );
		wp_enqueue_script( 'mottershead-it', $uri . '/assets/js/main.js', array(), MIT_VERSION, true );
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	},
	20
);

add_action(
	'wp_head',
	function () {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/assets/fonts/archivo.woff2' )
		);
	},
	2
);

add_action(
	'widgets_init',
	function () {
		$shared = array(
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		);
		register_sidebar(
			$shared + array(
				'name'        => __( 'Shop filters', 'mottershead-it' ),
				'id'          => 'shop-filters',
				'description' => __( 'Shown beside the plugin list. Leave empty to give the list the full width.', 'mottershead-it' ),
			)
		);
		register_sidebar(
			$shared + array(
				'name'        => __( 'Footer', 'mottershead-it' ),
				'id'          => 'footer',
				'description' => __( 'An extra footer column, for example a newsletter sign-up form.', 'mottershead-it' ),
			)
		);
	}
);

/* The header has its own basket link with a count, so a Basket item in the header menu would show twice. */
add_filter(
	'wp_nav_menu_objects',
	function ( $items, $args ) {
		if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location || ! function_exists( 'wc_get_page_id' ) ) {
			return $items;
		}
		$cart = wc_get_page_id( 'cart' );
		return array_filter(
			$items,
			function ( $item ) use ( $cart ) {
				return ! ( 'page' === $item->object && (int) $item->object_id === $cart );
			}
		);
	},
	10,
	2
);

add_filter(
	'walker_nav_menu_start_el',
	function ( $output, $item, $depth, $args ) {
		if ( ! empty( $args->theme_location ) && 'primary' === $args->theme_location && 0 === $depth && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
			/* translators: %s: menu item name. */
			$label   = sprintf( __( 'Show %s menu', 'mottershead-it' ), wp_strip_all_tags( $item->title ) );
			$output .= '<button type="button" class="submenu-toggle" aria-expanded="false" aria-label="' . esc_attr( $label ) . '"><svg viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path d="M1 1.5l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2"/></svg></button>';
		}
		return $output;
	},
	10,
	4
);

add_filter(
	'excerpt_more',
	function () {
		return '&hellip;';
	}
);
