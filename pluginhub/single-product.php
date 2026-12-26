<?php
/**
 * Single product landing page (PluginHub product-style layout).
 *
 * @package PluginHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="container ph-plugin">
	<?php
	while ( have_posts() ) :
		the_post();

		$product = class_exists( 'WooCommerce' ) ? wc_get_product( get_the_ID() ) : false;
		?>
		<article id="product-<?php the_ID(); ?>" <?php post_class(); ?>>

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

					<?php
					if ( $product ) {
						pluginhub_product_meta_row( $product );
					}
					?>

					<div class="ph-plugin__price">
						<?php if ( $product ) : ?>
							<span class="ph-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
						<?php endif; ?>
					</div>

					<div class="ph-plugin__actions">
						<?php
						$docs_url = $product ? get_post_meta( $product->get_id(), '_pluginhub_docs_url', true ) : '';
						$demo_url = $product ? get_post_meta( $product->get_id(), '_pluginhub_demo_url', true ) : '';
						if ( $product && $product->is_purchasable() && $product->is_in_stock() ) {
							woocommerce_template_single_add_to_cart();
						} else {
							printf(
								'<a class="btn btn--primary btn--lg" href="%1$s">%2$s</a>',
								esc_url( get_permalink() ),
								esc_html__( 'Get it now', 'pluginhub' )
							);
						}
						if ( $demo_url ) {
							printf(
								'<a class="btn btn--ghost" href="%1$s" target="_blank" rel="noopener">%2$s</a>',
								esc_url( $demo_url ),
								esc_html__( 'Live Demo', 'pluginhub' )
							);
						}
						if ( $docs_url ) {
							printf(
								'<a class="btn btn--ghost" href="%1$s" target="_blank" rel="noopener">%2$s</a>',
								esc_url( $docs_url ),
								esc_html__( 'Documentation', 'pluginhub' )
							);
						}
						?>
					</div>
				</div>
			</div>

			<div class="ph-plugin__content entry-content">
				<?php the_content(); ?>
			</div>

			<?php
			if ( class_exists( 'WooCommerce' ) ) {
				woocommerce_output_product_data_tabs();
				comments_template();
			}
			?>
		</article>
	<?php
	endwhile;
	?>
</div>

<?php
get_footer();