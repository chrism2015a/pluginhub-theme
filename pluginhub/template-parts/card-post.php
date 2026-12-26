<?php
/**
 * Blog post card used in grids.
 *
 * @package PluginHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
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
		<p class="ph-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<div class="ph-card__footer">
			<time class="ph-meta-item" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<a class="btn btn--small btn--primary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'pluginhub' ); ?></a>
		</div>
	</div>
</article>