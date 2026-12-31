<?php
/**
 * WooCommerce integration. Works through WooCommerce's hooks and overrides none of its
 * templates, so subscription, payment and quote plugins can still add their own parts.
 *
 * @package mottershead-it
 */

defined( 'ABSPATH' ) || exit;

/* The theme styles the shop itself. Basket and checkout blocks load their own styles as normal. */
add_filter(
	'woocommerce_enqueue_styles',
	function ( $styles ) {
		unset( $styles['woocommerce-general'], $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
		return $styles;
	}
);

/* ---------- Plugin details ---------- */

/**
 * Extra fields on the product edit screen.
 *
 * @return array
 */
function mit_product_fields() {
	return array(
		'_mit_job'     => array( __( 'What it does', 'mottershead-it' ), __( 'A few words for the big list on the home page, such as "Take bookings".', 'mottershead-it' ) ),
		'_mit_demo'    => array( __( 'Demo address', 'mottershead-it' ), __( 'Full web address of a live demo. Shows a "Try the demo" button on the plugin\'s page.', 'mottershead-it' ) ),
		'_mit_docs'    => array( __( 'Documentation address', 'mottershead-it' ), __( 'Full web address of this plugin\'s documentation.', 'mottershead-it' ) ),
		'_mit_version' => array( __( 'Current version', 'mottershead-it' ), __( 'Such as 1.4.0.', 'mottershead-it' ) ),
		'_mit_updated' => array( __( 'Last updated', 'mottershead-it' ), __( 'A date, such as 26-12-2026.', 'mottershead-it' ) ),
		'_mit_needs'   => array( __( 'Requires', 'mottershead-it' ), __( 'Such as "WordPress 6.0 and PHP 7.4 or later".', 'mottershead-it' ) ),
	);
}

add_action(
	'woocommerce_product_options_general_product_data',
	function () {
		echo '<div class="options_group">';
		foreach ( mit_product_fields() as $id => $f ) {
			woocommerce_wp_text_input(
				array(
					'id'          => $id,
					'label'       => $f[0],
					'description' => $f[1],
					'desc_tip'    => true,
				)
			);
		}
		echo '</div>';
	}
);

add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		// WooCommerce has already checked the nonce and permissions here.
		foreach ( array_keys( mit_product_fields() ) as $id ) {
			if ( isset( $_POST[ $id ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
				$value = wp_unslash( $_POST[ $id ] ); // phpcs:ignore
				$value = in_array( $id, array( '_mit_docs', '_mit_demo' ), true ) ? esc_url_raw( $value ) : sanitize_text_field( $value );
				$product->update_meta_data( $id, $value );
			}
		}
	}
);

/**
 * Get one of the fields above. When it is empty, look for the matching value saved by the
 * previous PluginHub theme so nothing has to be typed in again.
 *
 * @param WC_Product $product Product.
 * @param string     $field   docs, version, updated, needs or job.
 * @return string
 */
function mit_detail( $product, $field ) {
	$value = (string) $product->get_meta( '_mit_' . $field );
	if ( '' !== $value || ! in_array( $field, array( 'demo', 'docs', 'version', 'updated' ), true ) ) {
		return $value;
	}
	foreach ( (array) get_post_meta( $product->get_id() ) as $key => $values ) {
		if ( ! preg_match( '/^_?(ph|pluginhub|plugin)[_-].*' . $field . '/i', $key ) || ! is_string( $values[0] ) || '' === $values[0] ) {
			continue;
		}
		if ( in_array( $field, array( 'demo', 'docs' ), true ) && ! preg_match( '#^https?://\S+$#i', $values[0] ) ) {
			continue;
		}
		return $values[0];
	}
	return '';
}

/**
 * Split "Name — longer explanation" into its two parts.
 *
 * @param string $title Product name.
 * @return array Name and explanation.
 */
function mit_split_title( $title ) {
	$parts = preg_split( '/\s+(?:—|–|&#8212;|&#8211;|&mdash;|&ndash;)\s+/u', $title, 2 );
	return array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
}

/**
 * The few words used in the big list on the home page.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function mit_job( $product ) {
	$job = mit_detail( $product, 'job' );
	if ( '' !== $job ) {
		return $job;
	}
	$starts = array(
		'bookings-for-woocommerce'  => __( 'Take bookings', 'mottershead-it' ),
		'quote-invoice-manager'     => __( 'Send quotes', 'mottershead-it' ),
		'returns-refunds'           => __( 'Handle refunds', 'mottershead-it' ),
		'gift-card'                 => __( 'Sell gift cards', 'mottershead-it' ),
		'3d-print-camera-manager'   => __( 'Stream 3D prints', 'mottershead-it' ),
	);
	foreach ( $starts as $slug => $text ) {
		if ( 0 === strpos( $product->get_slug(), $slug ) ) {
			return $text;
		}
	}
	return mit_split_title( $product->get_name() )[0];
}

/**
 * Short description as plain text. The theme shows the licence terms once, in their own
 * place, so the sentence that repeats them on every product is left out.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function mit_summary( $product ) {
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $product->get_short_description() ) ) );
	return trim( preg_replace( '/\s*Includes a 365-day licence\b[^.]*\.?/iu', '', $text ) );
}

/* ---------- Page structure ---------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action(
	'woocommerce_before_main_content',
	function () {
		echo '<main id="main" class="site-main wrap">';
	},
	10
);
add_action(
	'woocommerce_after_main_content',
	function () {
		echo '</main>';
	},
	10
);

/* ---------- Plugin list ---------- */

/* Category links, only when there is a choice to make. */
add_action(
	'woocommerce_before_shop_loop',
	function () {
		if ( ! is_shop() && ! is_product_category() ) {
			return;
		}
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'parent'     => 0,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		if ( is_wp_error( $terms ) || count( $terms ) < 2 ) {
			return;
		}
		echo '<nav class="cat-nav" aria-label="' . esc_attr__( 'Categories', 'mottershead-it' ) . '"><ul>';
		printf( '<li><a href="%s"%s>%s</a></li>', esc_url( wc_get_page_permalink( 'shop' ) ), is_shop() ? ' aria-current="page"' : '', esc_html__( 'All', 'mottershead-it' ) );
		foreach ( $terms as $term ) {
			printf( '<li><a href="%s"%s>%s</a></li>', esc_url( get_term_link( $term ) ), is_product_category( $term->slug ) ? ' aria-current="page"' : '', esc_html( $term->name ) );
		}
		echo '</ul></nav>';
	},
	8
);

/* Sorting and the result count only help on a longer list. */
add_action(
	'woocommerce_before_shop_loop',
	function () {
		if ( (int) wc_get_loop_prop( 'total' ) < 9 ) {
			remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
			remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
		}
	},
	1
);

add_action(
	'woocommerce_before_shop_loop',
	function () {
		if ( is_active_sidebar( 'shop-filters' ) ) {
			echo '<div class="shop-layout"><aside class="shop-filters" aria-label="' . esc_attr__( 'Filters', 'mottershead-it' ) . '">';
			dynamic_sidebar( 'shop-filters' );
			echo '</aside><div>';
		}
	},
	9
);
add_action(
	'woocommerce_after_shop_loop',
	function () {
		if ( is_active_sidebar( 'shop-filters' ) ) {
			echo '</div></div>';
		}
	},
	50
);

/* Card: the picture and name are one link, followed by the summary, price and button. */
remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

add_action(
	'woocommerce_shop_loop_item_title',
	function () {
		list( $name, $more ) = mit_split_title( get_the_title() );
		echo '<h2 class="card-title">' . wp_kses_post( $name ) . '</h2>';
	},
	10
);
add_action(
	'woocommerce_after_shop_loop_item',
	function () {
		global $product;
		$summary = mit_summary( $product );
		if ( $summary ) {
			echo '<p class="card-text">' . esc_html( $summary ) . '</p>';
		}
		echo '<div class="card-foot"><span class="price">' . wp_kses_post( $product->get_price_html() ) . '</span>';
		printf(
			'<a class="button" href="%s">%s<span class="screen-reader-text">: %s</span></a></div>',
			esc_url( $product->get_permalink() ),
			esc_html__( 'View plugin', 'mottershead-it' ),
			esc_html( $product->get_name() )
		);
	},
	10
);

/* ---------- Plugin page ---------- */

remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );

add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		list( $name, $more ) = mit_split_title( get_the_title() );
		echo '<h1 class="product_title entry-title">' . wp_kses_post( $name ) . '</h1>';
		if ( $more ) {
			echo '<p class="product-more">' . wp_kses_post( $more ) . '</p>';
		}
		woocommerce_template_single_rating();
		$summary = mit_summary( $product );
		if ( $summary ) {
			echo '<p class="product-lead">' . esc_html( $summary ) . '</p>';
		}
		echo '<div class="buy-box">';
	},
	5
);

add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		$demo = mit_detail( $product, 'demo' );
		if ( $demo ) {
			printf(
				'<a class="button demo-button" href="%s" target="_blank" rel="noopener">%s<span class="screen-reader-text"> %s</span></a>',
				esc_url( $demo ),
				esc_html__( 'Try the demo', 'mottershead-it' ),
				esc_html__( '(opens in a new tab)', 'mottershead-it' )
			);
		}
		echo '</div>';
		mit_licence_terms();

		$docs    = mit_detail( $product, 'docs' );
		$updated = mit_detail( $product, 'updated' );
		$rows    = array();
		if ( mit_detail( $product, 'version' ) ) {
			$rows[ __( 'Version', 'mottershead-it' ) ] = esc_html( mit_detail( $product, 'version' ) );
		}
		if ( $updated ) {
			$time = strtotime( $updated );
			$rows[ __( 'Last updated', 'mottershead-it' ) ] = esc_html( $time ? date_i18n( get_option( 'date_format' ), $time ) : $updated );
		}
		if ( mit_detail( $product, 'needs' ) ) {
			$rows[ __( 'Requires', 'mottershead-it' ) ] = esc_html( mit_detail( $product, 'needs' ) );
		}
		if ( $docs ) {
			$rows[ __( 'Documentation', 'mottershead-it' ) ] = '<a href="' . esc_url( $docs ) . '">' . esc_html__( 'Read the documentation', 'mottershead-it' ) . '</a>';
		}
		if ( $rows ) {
			echo '<dl class="facts">';
			foreach ( $rows as $label => $value ) {
				echo '<div><dt>' . esc_html( $label ) . '</dt><dd>' . $value . '</dd></div>'; // phpcs:ignore -- escaped above.
			}
			echo '</dl>';
		}
	},
	60
);

/* Description, reviews and any tabs that other plugins add, shown one after another. */
add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );
add_action(
	'woocommerce_after_single_product_summary',
	function () {
		$tabs = apply_filters( 'woocommerce_product_tabs', array() );
		if ( ! $tabs ) {
			return;
		}
		$html  = '';
		$links = array();
		foreach ( $tabs as $key => $tab ) {
			if ( empty( $tab['callback'] ) ) {
				continue;
			}
			ob_start();
			call_user_func( $tab['callback'], $key, $tab );
			$panel = ob_get_clean();
			if ( '' === trim( $panel ) ) {
				continue;
			}
			if ( 'description' === $key ) {
				$n     = 0;
				$panel = preg_replace_callback(
					'/<h2\b([^>]*)>(.*?)<\/h2>/is',
					function ( $m ) use ( &$n, &$links ) {
						$text = trim( wp_strip_all_tags( $m[2] ) );
						if ( '' === $text ) {
							return $m[0];
						}
						++$n;
						if ( preg_match( '/\bid=["\']([^"\']+)["\']/', $m[1], $id ) ) {
							$links[ $id[1] ] = $text;
							return $m[0];
						}
						$new           = 'section-' . $n;
						$links[ $new ] = $text;
						return '<h2 id="' . $new . '"' . $m[1] . '>' . $m[2] . '</h2>';
					},
					$panel
				);
			} else {
				$links[ 'tab-' . $key ] = wp_strip_all_tags( isset( $tab['title'] ) ? $tab['title'] : $key );
			}
			$html .= '<section class="product-section entry-content" id="tab-' . esc_attr( $key ) . '">' . $panel . '</section>';
		}
		if ( ! $html ) {
			return;
		}
		$toc = count( $links ) > 2;
		echo '<div class="product-body' . ( $toc ? ' has-toc' : '' ) . '">';
		if ( $toc ) {
			echo '<nav class="toc" aria-labelledby="toc-title"><p id="toc-title">' . esc_html__( 'On this page', 'mottershead-it' ) . '</p><ul>';
			foreach ( $links as $id => $text ) {
				echo '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) ) . '</a></li>';
			}
			echo '</ul></nav>';
		}
		echo '<div class="product-sections">' . $html . '</div></div>'; // phpcs:ignore -- output of WooCommerce tab callbacks.
	},
	10
);

add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 3;
		$args['columns']        = 3;
		return $args;
	}
);
add_filter(
	'woocommerce_product_related_products_heading',
	function () {
		return __( 'Other plugins', 'mottershead-it' );
	}
);

/* ---------- Basket link ---------- */

/** Print the header basket link. */
function mit_basket_link() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	printf(
		'<a class="basket-link" href="%s">%s <span class="basket-count">%d<span class="screen-reader-text"> %s</span></span></a>',
		esc_url( wc_get_cart_url() ),
		esc_html__( 'Basket', 'mottershead-it' ),
		(int) $count,
		esc_html( _n( 'item', 'items', $count, 'mottershead-it' ) )
	);
}
add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		ob_start();
		mit_basket_link();
		$fragments['a.basket-link'] = ob_get_clean();
		return $fragments;
	}
);
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script( 'wc-cart-fragments' );
	},
	30
);
