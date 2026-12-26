<?php
/**
 * Custom template tags and helpers.
 *
 * @package PluginHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin star rating (1-5) markup.
 */
function pluginhub_star_rating( $rating ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	?>
	<span class="ph-rating" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: rating value */ __( '%s out of 5 stars', 'pluginhub' ), $rating ) ); ?>">
		<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
			<span class="ph-star <?php echo $i <= floor( $rating ) ? 'is-full' : ( $i - 0.5 <= $rating ? 'is-half' : '' ); ?>">&#9733;</span>
		<?php endfor; ?>
		<span class="ph-rating-value"><?php echo esc_html( number_format_i18n( $rating, 1 ) ); ?></span>
	</span>
	<?php
}

/**
 * Render a plugin price label (handles free / freemium / paid).
 *
 * @param array $args {
 *     @type string $price  Display price, e.g. "49".
 *     @type string $type   free | freemium | paid | subscription.
 * }
 */
function pluginhub_price_label( $args ) {
	$type  = isset( $args['type'] ) ? $args['type'] : 'paid';
	$price = isset( $args['price'] ) ? $args['price'] : '';

	if ( 'free' === $type ) {
		echo '<span class="ph-price ph-price--free">' . esc_html__( 'Free', 'pluginhub' ) . '</span>';
		return;
	}
	if ( 'freemium' === $type ) {
		echo '<span class="ph-price ph-price--freemium">' . esc_html__( 'Freemium', 'pluginhub' ) . '</span>';
		return;
	}
	if ( '' === $price ) {
		return;
	}
	?>
	<span class="ph-price">
		$<?php echo esc_html( $price ); ?>
		<?php if ( 'subscription' === $type ) : ?>
			<span class="ph-price-period">/<?php esc_html_e( 'yr', 'pluginhub' ); ?></span>
		<?php endif; ?>
	</span>
	<?php
}

/**
 * Plugin meta row: rating, installs, last update.
 *
 * @param WP_Post $post Plugin post object.
 */
function pluginhub_meta_row( $post ) {
	$installs = get_post_meta( $post->ID, '_pluginhub_installs', true );
	$rating   = get_post_meta( $post->ID, '_pluginhub_rating', true );
	$updated  = get_post_meta( $post->ID, '_pluginhub_updated', true );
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
 * Fallback plugin icon when no featured image is set.
 */
function pluginhub_icon_fallback( $title ) {
	$initial = function_exists( 'mb_substr' ) ? mb_substr( $title, 0, 1 ) : substr( $title, 0, 1 );
	echo '<span class="ph-icon-fallback" aria-hidden="true">' . esc_html( strtoupper( $initial ) ) . '</span>';
}