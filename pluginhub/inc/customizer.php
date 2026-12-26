<?php
/**
 * Customizer options for the hero and store settings.
 *
 * @package PluginHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function pluginhub_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'pluginhub_hero', array(
		'title'    => __( 'Homepage Hero', 'pluginhub' ),
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'pluginhub_hero_heading', array(
		'default'           => __( 'Premium WordPress & WooCommerce Plugins', 'pluginhub' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'pluginhub_hero_heading', array(
		'label'   => __( 'Heading', 'pluginhub' ),
		'section' => 'pluginhub_hero',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'pluginhub_hero_subheading', array(
		'default'           => __( 'Fast, secure and fully supported extensions to grow your store.', 'pluginhub' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'pluginhub_hero_subheading', array(
		'label'   => __( 'Subheading', 'pluginhub' ),
		'section' => 'pluginhub_hero',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'pluginhub_hero_button_text', array(
		'default'           => __( 'Browse Plugins', 'pluginhub' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'pluginhub_hero_button_text', array(
		'label'   => __( 'Button Text', 'pluginhub' ),
		'section' => 'pluginhub_hero',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'pluginhub_hero_button_url', array(
		'default'           => '/plugins/',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'pluginhub_hero_button_url', array(
		'label'   => __( 'Button URL', 'pluginhub' ),
		'section' => 'pluginhub_hero',
		'type'    => 'url',
	) );
}
add_action( 'customize_register', 'pluginhub_customize_register' );