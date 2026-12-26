<?php
/**
 * WooCommerce integration helpers: catalog link, product data, notices.
 *
 * @package PluginHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of the product catalog (WooCommerce shop page).
 *
 * Falls back to a home URL when WooCommerce is inactive.
 *
 * @return string
 */
function pluginhub_shop_url() {
	if ( class_exists( 'WooCommerce' ) ) {
		$shop = wc_get_page_id( 'shop' );
		if ( $shop && 'publish' === get_post_status( $shop ) ) {
			return get_permalink( $shop );
		}
	}
	return home_url( '/' );
}

/**
 * Whether WooCommerce is active.
 *
 * @return bool
 */
function pluginhub_has_woocommerce() {
	return class_exists( 'WooCommerce' );
}

/**
 * Product meta row used on single product pages.
 *
 * @param WC_Product $product Product object.
 */
function pluginhub_product_meta_row( $product ) {
	if ( ! $product ) {
		return;
	}
	$rating   = $product->get_average_rating();
	$installs = get_post_meta( $product->get_id(), '_pluginhub_installs', true );
	$updated  = get_post_meta( $product->get_id(), '_pluginhub_updated', true );

	if ( ! $rating && ! $installs && ! $updated ) {
		return;
	}
	?>
	<div class="ph-meta">
		<?php if ( $rating ) : ?>
			<?php pluginhub_star_rating( $rating ); ?>
		<?php endif; ?>
		<?php if ( $installs ) : ?>
			<span class="ph-meta-item"><?php echo esc_html( sprintf( /* translators: %s: install count */ __( '%s installs', 'pluginhub' ), $installs ) ); ?></span>
		<?php endif; ?>
		<?php if ( $updated ) : ?>
			<span class="ph-meta-item"><?php echo esc_html( sprintf( /* translators: %s: date */ __( 'Updated %s', 'pluginhub' ), $updated ) ); ?></span>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Product card used in home page and archive grids.
 */
function pluginhub_product_card() {
	$product = wc_get_product( get_the_ID() );
	if ( ! $product ) {
		return;
	}
	?>
	<article class="ph-card">
		<a class="ph-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'pluginhub-card' ); ?>
			<?php else : ?>
				<?php pluginhub_icon_fallback( get_the_title() ); ?>
			<?php endif; ?>
		</a>
		<div class="ph-card__body">
			<h3 class="ph-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<?php if ( $product->get_average_rating() ) : ?>
				<?php pluginhub_star_rating( $product->get_average_rating() ); ?>
			<?php endif; ?>
			<p class="ph-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<div class="ph-card__footer">
				<span class="ph-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
				<a class="btn btn--small btn--primary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Details', 'pluginhub' ); ?></a>
			</div>
		</div>
	</article>
	<?php
}

/**
 * Meta box on the product edit screen for plugin-specific details
 * (docs/demo URLs, installs, last updated).
 */
function pluginhub_product_metabox() {
	add_meta_box(
		'pluginhub_product_details',
		__( 'Plugin Details', 'pluginhub' ),
		'pluginhub_product_metabox_render',
		'product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'pluginhub_product_metabox' );

/**
 * Render the product meta box.
 *
 * @param WP_Post $post Current post.
 */
function pluginhub_product_metabox_render( $post ) {
	wp_nonce_field( 'pluginhub_product_details', '_pluginhub_nonce' );

	$fields = array(
		'_pluginhub_docs_url' => array( __( 'Documentation URL', 'pluginhub' ), 'url' ),
		'_pluginhub_demo_url' => array( __( 'Live demo URL', 'pluginhub' ), 'url' ),
		'_pluginhub_installs' => array( __( 'Installs (e.g. 10,000+)', 'pluginhub' ), 'text' ),
		'_pluginhub_updated'  => array( __( 'Last updated (display string)', 'pluginhub' ), 'text' ),
	);

	echo '<table class="form-table">';
	foreach ( $fields as $key => $config ) {
		$value = get_post_meta( $post->ID, $key, true );
		printf(
			'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="%3$s" id="%1$s" name="%1$s" value="%4$s" class="regular-text" /></td></tr>',
			esc_attr( $key ),
			esc_html( $config[0] ),
			esc_attr( $config[1] ),
			esc_attr( $value )
		);
	}
	echo '</table>';
}

/**
 * Save product meta box values.
 *
 * @param int $post_id Post ID.
 */
function pluginhub_product_metabox_save( $post_id ) {
	if ( ! isset( $_POST['_pluginhub_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_pluginhub_nonce'] ), 'pluginhub_product_details' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( array( '_pluginhub_docs_url', '_pluginhub_demo_url', '_pluginhub_installs', '_pluginhub_updated' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_product', 'pluginhub_product_metabox_save' );

/**
 * Admin notice when WooCommerce is not active.
 */
function pluginhub_missing_woocommerce_notice() {
	if ( class_exists( 'WooCommerce' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-error"><p>%1$s %2$s</p></div>',
		esc_html__( 'PluginHub requires WooCommerce to display and sell plugins. Please install and activate the WooCommerce plugin.', 'pluginhub' ),
		esc_html__( 'Activate WooCommerce', 'pluginhub' )
	);
}
add_action( 'admin_notices', 'pluginhub_missing_woocommerce_notice' );