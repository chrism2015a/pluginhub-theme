<?php
/**
 * Plugin card used in grids.
 *
 * @package PluginHub
 */

$plugin_id = get_the_ID();
$price     = get_post_meta( $plugin_id, '_pluginhub_price', true );
$type      = get_post_meta( $plugin_id, '_pluginhub_type', true );
$rating    = get_post_meta( $plugin_id, '_pluginhub_rating', true );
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
		<?php if ( $rating ) : ?>
			<?php pluginhub_star_rating( $rating ); ?>
		<?php endif; ?>
		<p class="ph-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<div class="ph-card__footer">
			<?php pluginhub_price_label( array( 'price' => $price, 'type' => $type ) ); ?>
			<a class="btn btn--small btn--primary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Details', 'pluginhub' ); ?></a>
		</div>
	</div>
</article>