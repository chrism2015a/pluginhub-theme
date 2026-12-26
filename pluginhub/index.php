<?php
/**
 * Main fallback template / blog index.
 *
 * @package PluginHub
 */

get_header();
?>

<div class="container ph-archive">
	<?php if ( have_posts() ) : ?>
		<header class="ph-archive__header">
			<h1 class="ph-archive__title">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} else {
					esc_html_e( 'Latest News & Tutorials', 'pluginhub' );
				}
				?>
			</h1>
		</header>

		<div class="ph-card-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', 'post' );
			endwhile;
			?>
		</div>

		<?php the_posts_pagination(); ?>

	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found yet. Check back soon!', 'pluginhub' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();