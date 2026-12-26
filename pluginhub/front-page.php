<?php
/**
 * Front page: hero, featured plugins, categories, CTA.
 *
 * @package PluginHub
 */

get_header();

$hero_heading    = get_theme_mod( 'pluginhub_hero_heading', __( 'Premium WordPress & WooCommerce Plugins', 'pluginhub' ) );
$hero_subheading = get_theme_mod( 'pluginhub_hero_subheading', __( 'Fast, secure and fully supported extensions to grow your store.', 'pluginhub' ) );
$hero_btn_text   = get_theme_mod( 'pluginhub_hero_button_text', __( 'Browse Plugins', 'pluginhub' ) );
$hero_btn_url    = get_theme_mod( 'pluginhub_hero_button_url', pluginhub_shop_url() );
?>

<section class="ph-hero">
	<div class="container ph-hero__inner">
		<h1 class="ph-hero__heading"><?php echo esc_html( $hero_heading ); ?></h1>
		<p class="ph-hero__subheading"><?php echo esc_html( $hero_subheading ); ?></p>
		<div class="ph-hero__actions">
			<a class="btn btn--primary" href="<?php echo esc_url( $hero_btn_url ); ?>"><?php echo esc_html( $hero_btn_text ); ?></a>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="btn btn--ghost" href="<?php echo esc_url( pluginhub_shop_url() ); ?>"><?php esc_html_e( 'View Store', 'pluginhub' ); ?></a>
			<?php endif; ?>
		</div>
		<ul class="ph-hero__stats">
			<li><strong>50+</strong> <?php esc_html_e( 'plugins shipped', 'pluginhub' ); ?></li>
			<li><strong>120k+</strong> <?php esc_html_e( 'active installs', 'pluginhub' ); ?></li>
			<li><strong>24h</strong> <?php esc_html_e( 'support response', 'pluginhub' ); ?></li>
		</ul>
	</div>
</section>

<section class="ph-section">
	<div class="container">
		<div class="ph-section__head">
			<h2 class="ph-section__title"><?php esc_html_e( 'Featured Plugins', 'pluginhub' ); ?></h2>
			<a class="ph-section__link" href="<?php echo esc_url( pluginhub_shop_url() ); ?>"><?php esc_html_e( 'View all &rarr;', 'pluginhub' ); ?></a>
		</div>

		<?php
		$featured = new WP_Query( array(
			'post_type'      => 'product',
			'posts_per_page' => 6,
			'tax_query'      => array(
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'slug',
					'terms'    => array( 'featured' ),
				),
			),
		) );

		if ( $featured->have_posts() ) :
			?>
			<div class="ph-card-grid">
				<?php
				while ( $featured->have_posts() ) :
					$featured->the_post();
					get_template_part( 'template-parts/card', 'product' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php
		else :
			// Fall back to latest plugins if none are flagged featured.
			$fallback = new WP_Query( array(
			'post_type'      => 'product',
				'posts_per_page' => 6,
			) );
			if ( $fallback->have_posts() ) :
				?>
				<div class="ph-card-grid">
					<?php
					while ( $fallback->have_posts() ) :
						$fallback->the_post();
						get_template_part( 'template-parts/card', 'product' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
				<?php
			else :
				?>
				<p class="ph-empty"><?php esc_html_e( 'No products published yet. Add some under Products in the WordPress admin.', 'pluginhub' ); ?></p>
				<?php
			endif;
		endif;
		?>
	</div>
</section>

<?php
$terms = pluginhub_has_woocommerce()
	? get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'number' => 8, 'exclude' => array( 1 ) ) )
	: array();

if ( ! is_wp_error( $terms ) && $terms ) :
	?>
	<section class="ph-section ph-section--tinted">
		<div class="container">
			<div class="ph-section__head">
				<h2 class="ph-section__title"><?php esc_html_e( 'Shop by Category', 'pluginhub' ); ?></h2>
			</div>
			<div class="ph-category-grid">
				<?php foreach ( $terms as $term ) : ?>
					<a class="ph-category" href="<?php echo esc_url( get_term_link( $term ) ); ?>">
						<span class="ph-category__name"><?php echo esc_html( $term->name ); ?></span>
						<span class="ph-category__count"><?php echo esc_html( sprintf( /* translators: %d: count */ _n( '%d plugin', '%d plugins', $term->count, 'pluginhub' ), $term->count ) ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
endif;
?>

<section class="ph-section">
	<div class="container ph-cta">
		<h2 class="ph-cta__title"><?php esc_html_e( 'Build your stack with PluginHub', 'pluginhub' ); ?></h2>
		<p class="ph-cta__text"><?php esc_html_e( 'Every plugin comes with lifetime license options, regular updates and real human support.', 'pluginhub' ); ?></p>
		<?php if ( class_exists( 'WooCommerce' ) ) : ?>
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( pluginhub_shop_url() ); ?>"><?php esc_html_e( 'Get Started', 'pluginhub' ); ?></a>
		<?php else : ?>
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( wp_login_url() ); ?>"><?php esc_html_e( 'Get Started', 'pluginhub' ); ?></a>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();