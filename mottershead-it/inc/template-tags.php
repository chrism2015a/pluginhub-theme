<?php
/**
 * Small helpers used by the templates.
 *
 * @package mottershead-it
 */

defined( 'ABSPATH' ) || exit;

/** Print the logo, or the diamond mark and site name. */
function mit_branding() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="brand" href="%s" rel="home"><svg class="brand-mark" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M12 0l12 12-12 12L0 12z"/></svg><span>%s</span></a>',
		esc_url( home_url( '/' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);
}

/**
 * Useful pages that exist on this site, as title => address. Used until menus are chosen.
 *
 * @param bool $footer Include account and policy pages.
 * @return array
 */
function mit_default_links( $footer = false ) {
	$links = array();
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$links[ __( 'Plugins', 'mottershead-it' ) ] = wc_get_page_permalink( 'shop' );
	}
	if ( mit_get( 'docs_url' ) ) {
		$links[ __( 'Documentation', 'mottershead-it' ) ] = mit_get( 'docs_url' );
	}
	if ( mit_get( 'support_url' ) ) {
		$links[ __( 'Support', 'mottershead-it' ) ] = mit_get( 'support_url' );
	}
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$links[ __( 'My account', 'mottershead-it' ) ] = wc_get_page_permalink( 'myaccount' );
	}
	if ( $footer ) {
		foreach ( array( 'my-quotes', 'refund_returns' ) as $path ) {
			$page = get_page_by_path( $path );
			if ( $page && 'publish' === $page->post_status ) {
				$links[ get_the_title( $page ) ] = get_permalink( $page );
			}
		}
		if ( get_privacy_policy_url() ) {
			$links[ __( 'Privacy policy', 'mottershead-it' ) ] = get_privacy_policy_url();
		}
	}
	return $links;
}

/**
 * Print a menu, or the default links when none is assigned.
 *
 * @param string $location Menu location.
 */
function mit_menu( $location ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'menu',
				'depth'          => 'primary' === $location ? 2 : 1,
			)
		);
		return;
	}
	echo '<ul class="menu">';
	foreach ( mit_default_links( 'footer' === $location ) as $title => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $title ) );
	}
	echo '</ul>';
}

/** Print the licence terms as a definition list. */
function mit_licence_terms() {
	echo '<dl class="terms">';
	for ( $i = 1; $i <= 3; $i++ ) {
		if ( '' === mit_get( "term_{$i}_title" ) ) {
			continue;
		}
		printf( '<div><dt>%s</dt><dd>%s</dd></div>', esc_html( mit_get( "term_{$i}_title" ) ), esc_html( mit_get( "term_{$i}_text" ) ) );
	}
	echo '</dl>';
}
