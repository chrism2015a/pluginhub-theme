<?php
/**
 * Search results.
 *
 * @package PluginHub
 */

get_header();
?>

<div class="container ph-archive">
	<header class="ph-archive__header">
		<h1 class="ph-archive__title">
			<?php echo esc_html( sprintf( /* translators: %s: search query */ __( 'Search results for "%s"', 'pluginhub' ), get_search_query() ) ); ?>
		</h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="ph-card-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', get_post_type() === 'product' ? 'product' : 'post' );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="ph-empty"><?php esc_html_e( 'Nothing matched your search. Try a different keyword.', 'pluginhub' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();