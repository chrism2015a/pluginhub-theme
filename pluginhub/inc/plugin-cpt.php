<?php
/**
 * Registers the "plugin" custom post type and "plugin_category" taxonomy,
 * plus meta boxes used to describe each plugin (price, rating, installs...).
 *
 * @package PluginHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register plugin CPT + taxonomy.
 */
function pluginhub_register_plugin_cpt() {
	register_post_type( 'plugin', array(
		'labels' => array(
			'name'          => __( 'Plugins', 'pluginhub' ),
			'singular_name' => __( 'Plugin', 'pluginhub' ),
			'add_new_item'  => __( 'Add New Plugin', 'pluginhub' ),
			'edit_item'     => __( 'Edit Plugin', 'pluginhub' ),
		),
		'public'       => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'plugins' ),
		'menu_icon'    => 'dashicons-plugin',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'show_in_rest' => true,
	) );

	register_taxonomy( 'plugin_category', 'plugin', array(
		'labels' => array(
			'name'          => __( 'Plugin Categories', 'pluginhub' ),
			'singular_name' => __( 'Plugin Category', 'pluginhub' ),
		),
		'public'       => true,
		'hierarchical' => true,
		'rewrite'      => array( 'slug' => 'plugin-category' ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'pluginhub_register_plugin_cpt' );

/**
 * Meta box for plugin details.
 */
function pluginhub_plugin_metabox() {
	add_meta_box(
		'pluginhub_details',
		__( 'Plugin Details', 'pluginhub' ),
		'pluginhub_plugin_metabox_render',
		'plugin',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'pluginhub_plugin_metabox' );

/**
 * Render the meta box.
 *
 * @param WP_Post $post Current post.
 */
function pluginhub_plugin_metabox_render( $post ) {
	wp_nonce_field( 'pluginhub_plugin_details', '_pluginhub_nonce' );

	$fields = array(
		'_pluginhub_price'    => array( __( 'Price (number, blank = free)', 'pluginhub' ), 'text' ),
		'_pluginhub_type'     => array( __( 'Type (free, freemium, paid, subscription)', 'pluginhub' ), 'select' ),
		'_pluginhub_rating'   => array( __( 'Rating (0-5)', 'pluginhub' ), 'text' ),
		'_pluginhub_installs' => array( __( 'Installs (e.g. 10,000+)', 'pluginhub' ), 'text' ),
		'_pluginhub_updated'  => array( __( 'Last updated (display string)', 'pluginhub' ), 'text' ),
		'_pluginhub_featured' => array( __( 'Featured (show on home page)', 'pluginhub' ), 'checkbox' ),
		'_pluginhub_docs_url' => array( __( 'Documentation URL', 'pluginhub' ), 'url' ),
		'_pluginhub_demo_url' => array( __( 'Live demo URL', 'pluginhub' ), 'url' ),
	);

	echo '<table class="form-table">';
	foreach ( $fields as $key => $config ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $config[0] ) . '</label></th><td>';

		if ( 'checkbox' === $config[1] ) {
			printf(
				'<input type="checkbox" id="%1$s" name="%1$s" value="1" %2$s />',
				esc_attr( $key ),
				checked( $value, '1', false )
			);
		} elseif ( 'select' === $config[1] ) {
			echo '<select id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">';
			foreach ( array( 'free', 'freemium', 'paid', 'subscription' ) as $option ) {
				printf(
					'<option value="%1$s"%2$s>%1$s</option>',
					esc_attr( $option ),
					selected( $value, $option, false )
				);
			}
			echo '</select>';
		} else {
			printf(
				'<input type="%1$s" id="%2$s" name="%2$s" value="%3$s" class="regular-text" />',
				esc_attr( $config[1] ),
				esc_attr( $key ),
				esc_attr( $value )
			);
		}

		echo '</td></tr>';
	}
	echo '</table>';
}

/**
 * Save meta box values.
 *
 * @param int $post_id Post ID.
 */
function pluginhub_plugin_metabox_save( $post_id ) {
	if ( ! isset( $_POST['_pluginhub_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_pluginhub_nonce'] ), 'pluginhub_plugin_details' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( array( '_pluginhub_price', '_pluginhub_type', '_pluginhub_rating', '_pluginhub_installs', '_pluginhub_updated', '_pluginhub_docs_url', '_pluginhub_demo_url' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}

	// Checkbox: save '1' when checked, delete when not.
	if ( isset( $_POST['_pluginhub_featured'] ) ) {
		update_post_meta( $post_id, '_pluginhub_featured', '1' );
	} else {
		delete_post_meta( $post_id, '_pluginhub_featured' );
	}
}
add_action( 'save_post_plugin', 'pluginhub_plugin_metabox_save' );