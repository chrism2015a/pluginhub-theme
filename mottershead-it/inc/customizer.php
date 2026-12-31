<?php
/**
 * Editable text: Appearance > Customise > Mottershead IT.
 *
 * @package mottershead-it
 */

defined( 'ABSPATH' ) || exit;

/**
 * Every editable setting: label, default, field type and section.
 *
 * @return array
 */
function mit_settings() {
	return array(
		'hero_title'    => array( __( 'Headline', 'mottershead-it' ), __( 'What does your shop need to do next?', 'mottershead-it' ), 'text', 'home' ),
		'hero_text'     => array( __( 'Introduction', 'mottershead-it' ), __( 'WordPress and WooCommerce plugins, built and supported by developers who use them every day. Pick a job to see the plugin that does it.', 'mottershead-it' ), 'textarea', 'home' ),
		'list_title'    => array( __( 'Plugin list heading', 'mottershead-it' ), __( 'The plugins in detail', 'mottershead-it' ), 'text', 'home' ),
		'licence_title' => array( __( 'Heading', 'mottershead-it' ), __( 'Every plugin comes with the same licence', 'mottershead-it' ), 'text', 'licence' ),
		'term_1_title'  => array( __( 'Term 1 title', 'mottershead-it' ), __( 'One site for one year', 'mottershead-it' ), 'text', 'licence' ),
		'term_1_text'   => array( __( 'Term 1 text', 'mottershead-it' ), __( 'A licence covers one WordPress site for 365 days.', 'mottershead-it' ), 'textarea', 'licence' ),
		'term_2_title'  => array( __( 'Term 2 title', 'mottershead-it' ), __( 'Updates and support included', 'mottershead-it' ), 'text', 'licence' ),
		'term_2_text'   => array( __( 'Term 2 text', 'mottershead-it' ), __( 'You get all updates and email support for the full 365 days.', 'mottershead-it' ), 'textarea', 'licence' ),
		'term_3_title'  => array( __( 'Term 3 title', 'mottershead-it' ), __( 'It keeps working afterwards', 'mottershead-it' ), 'text', 'licence' ),
		'term_3_text'   => array( __( 'Term 3 text', 'mottershead-it' ), __( 'The plugin carries on running when the licence expires. Renew to keep getting updates and support.', 'mottershead-it' ), 'textarea', 'licence' ),
		'docs_url'      => array( __( 'Documentation address', 'mottershead-it' ), 'https://docs.mottershead.it/', 'url', 'links' ),
		'support_url'   => array( __( 'Support page address (hidden when empty)', 'mottershead-it' ), '', 'url', 'links' ),
		'footer_text'   => array( __( 'Footer text', 'mottershead-it' ), __( 'WordPress and WooCommerce plugins, built and supported by developers who use them every day.', 'mottershead-it' ), 'textarea', 'links' ),
	);
}

/**
 * Get a setting, or its default.
 *
 * @param string $key Setting name.
 * @return string
 */
function mit_get( $key ) {
	$settings = mit_settings();
	return (string) get_theme_mod( 'mit_' . $key, $settings[ $key ][1] );
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_panel(
			'mit',
			array(
				'title'    => __( 'Mottershead IT', 'mottershead-it' ),
				'priority' => 25,
			)
		);
		$sections = array(
			'home'    => __( 'Home page', 'mottershead-it' ),
			'licence' => __( 'Licence terms', 'mottershead-it' ),
			'links'   => __( 'Documentation, support and footer', 'mottershead-it' ),
		);
		foreach ( $sections as $id => $title ) {
			$wp_customize->add_section(
				'mit_' . $id,
				array(
					'title' => $title,
					'panel' => 'mit',
				)
			);
		}
		$clean = array(
			'text'     => 'sanitize_text_field',
			'textarea' => 'sanitize_textarea_field',
			'url'      => 'esc_url_raw',
		);
		foreach ( mit_settings() as $key => $s ) {
			$wp_customize->add_setting(
				'mit_' . $key,
				array(
					'default'           => $s[1],
					'sanitize_callback' => $clean[ $s[2] ],
				)
			);
			$wp_customize->add_control(
				'mit_' . $key,
				array(
					'label'   => $s[0],
					'type'    => $s[2],
					'section' => 'mit_' . $s[3],
				)
			);
		}
	}
);
