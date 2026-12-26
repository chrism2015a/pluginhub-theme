<?php
/**
 * Single plugin landing page (product-style layout).
 *
 * @package PluginHub
 */

get_header();
?>

<div class="container ph-plugin">
	<?php
	while ( have_posts() ) :
		the_post();

		$plugin_id    = get_the_ID();
		$price        = get_post_meta( $plugin_id, '_pluginhub_price', true );
		$type         = get_post_meta( $plugin_id, '_pluginhub_type', true );
		$docs_url     = get_post_meta( $plugin_id, '_pluginhub_docs_url', true );
		$demo_url     = get_post_meta( $plugin_id, '_pluginhub_demo_url', true );
		$rating       = get_post_meta( $plugin_id, '_pluginhub_rating', true );
		$is_woocommerce = class_exists( 'WooCommerce' );
		?>
		<article id="plugin-<?php the_ID(); ?>" <?php post_class(); ?>>

			<div class="ph-plugin__layout">
				<div class="ph-plugin__media">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'pluginhub-card' ); ?>
					<?php else : ?>
						<?php pluginhub_icon_fallback( get_the_title() ); ?>
					<?php endif; ?>
				</div>

				<div class="ph-plugin__summary">
					<?php the_title( '<h1 class="ph-plugin__title">', '</h1>' ); ?>

					<?php pluginhub_meta_row( get_post() ); ?>

					<div class="ph-plugin__price">
						<?php pluginhub_price_label( array( 'price' => $price, 'type' => $type ) ); ?>
					</div>

					<div class="ph-plugin__actions">
						<?php if ( $is_woocommerce ) : ?>
							<?php
							$product = wc_get_product( get_post()->ID );
							if ( $product && $product->is_purchasable() && $product->is_in_stock() ) :
								?>
								<?php woocommerce_template_single_add_to_cart(); ?>
							<?php else : ?>
								<a class="btn btn--primary btn--lg" href="#"><?php esc_html_e( 'Get it free', 'pluginhub' ); ?></a>
							<?php endif; ?>
						<?php else : ?>
							<a class="btn btn--primary btn--lg" href="#"><?php esc_html_e( 'Download', 'pluginhub' ); ?></a>
						<?php endif; ?>

						<?php if ( $demo_url ) : ?>
							<a class="btn btn--ghost" href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Live Demo', 'pluginhub' ); ?></a>
						<?php endif; ?>
						<?php if ( $docs_url ) : ?>
							<a class="btn btn--ghost" href="<?php echo esc_url( $docs_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Documentation', 'pluginhub' ); ?></a>
						<?php endif; ?>
					</div>

					<?php if ( $rating ) : ?>
						<div class="ph-plugin__rating"><?php pluginhub_star_rating( $rating ); ?></div>
					<?php endif; ?>
				</div>
			</div>

			<div class="ph-plugin__content entry-content">
				<?php the_content(); ?>
			</div>
		</article>

		<?php
	endwhile;
	?>
</div>

<?php
get_footer();