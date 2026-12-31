<?php
/**
 * Home page.
 *
 * @package mottershead-it
 */

get_header();

$mit_products = array();
if ( function_exists( 'wc_get_products' ) ) {
	$mit_products = wc_get_products(
		array(
			'status'     => 'publish',
			'visibility' => 'catalog',
			'limit'      => 8,
			'orderby'    => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);
}
?>
<main id="main">
	<section class="hero">
		<div class="wrap">
			<div class="hero-intro">
				<h1><?php echo esc_html( mit_get( 'hero_title' ) ); ?></h1>
				<p><?php echo esc_html( mit_get( 'hero_text' ) ); ?></p>
			</div>
			<?php if ( $mit_products ) : ?>
			<div class="jobs">
				<ul class="job-list">
					<?php foreach ( $mit_products as $mit_i => $mit_p ) : ?>
					<li>
						<a href="<?php echo esc_url( $mit_p->get_permalink() ); ?>" class="job<?php echo 0 === $mit_i ? ' is-on' : ''; ?>">
							<span class="job-name"><?php echo esc_html( mit_job( $mit_p ) ); ?></span>
							<span class="job-plugin"><?php echo esc_html( mit_split_title( $mit_p->get_name() )[0] ); ?></span>
							<span class="job-price"><?php echo wp_kses_post( $mit_p->get_price_html() ); ?></span>
						</a>
					</li>
					<?php endforeach; ?>
				</ul>
				<div class="job-art" aria-hidden="true">
					<?php
					foreach ( $mit_products as $mit_i => $mit_p ) {
						echo $mit_p->get_image( // phpcs:ignore -- WooCommerce image markup.
							'woocommerce_single',
							array(
								'class'   => 0 === $mit_i ? 'is-on' : '',
								'alt'     => '',
								'loading' => 0 === $mit_i ? 'eager' : 'lazy',
							)
						);
					}
					?>
				</div>
			</div>
			<?php endif; ?>
		</div>
	</section>

	<?php
	if ( 'page' === get_option( 'show_on_front' ) ) {
		while ( have_posts() ) {
			the_post();
			if ( trim( get_the_content() ) ) {
				echo '<div class="wrap home-content entry-content">';
				the_content();
				echo '</div>';
			}
		}
	}
	?>

	<?php if ( $mit_products ) : ?>
	<section class="wrap detail">
		<h2><?php echo esc_html( mit_get( 'list_title' ) ); ?></h2>
		<?php foreach ( $mit_products as $mit_p ) : ?>
			<?php list( $mit_name, $mit_more ) = mit_split_title( $mit_p->get_name() ); ?>
		<article class="detail-row">
			<h3><a href="<?php echo esc_url( $mit_p->get_permalink() ); ?>"><?php echo esc_html( $mit_name ); ?></a></h3>
			<p><?php echo esc_html( mit_summary( $mit_p ) ); ?></p>
			<div class="detail-buy">
				<span class="price"><?php echo wp_kses_post( $mit_p->get_price_html() ); ?></span>
				<a class="button" href="<?php echo esc_url( $mit_p->get_permalink() ); ?>"><?php esc_html_e( 'View plugin', 'mottershead-it' ); ?><span class="screen-reader-text">: <?php echo esc_html( $mit_name ); ?></span></a>
			</div>
		</article>
		<?php endforeach; ?>
	</section>
	<?php endif; ?>

	<section class="licence">
		<div class="wrap">
			<h2><?php echo esc_html( mit_get( 'licence_title' ) ); ?></h2>
			<?php mit_licence_terms(); ?>
			<p class="licence-links">
				<?php if ( mit_get( 'docs_url' ) ) : ?>
				<a href="<?php echo esc_url( mit_get( 'docs_url' ) ); ?>"><?php esc_html_e( 'Read the documentation', 'mottershead-it' ); ?></a>
				<?php endif; ?>
				<?php
				$mit_refund = get_page_by_path( 'refund_returns' );
				if ( $mit_refund && 'publish' === $mit_refund->post_status ) :
					?>
				<a href="<?php echo esc_url( get_permalink( $mit_refund ) ); ?>"><?php echo esc_html( get_the_title( $mit_refund ) ); ?></a>
				<?php endif; ?>
				<?php if ( mit_get( 'support_url' ) ) : ?>
				<a href="<?php echo esc_url( mit_get( 'support_url' ) ); ?>"><?php esc_html_e( 'Get support', 'mottershead-it' ); ?></a>
				<?php endif; ?>
			</p>
		</div>
	</section>
</main>
<?php
get_footer();
