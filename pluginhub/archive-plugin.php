<?php
/**
 * Plugin archive: filterable directory of plugins.
 *
 * @package PluginHub
 */

get_header();
?>

<div class="container ph-archive">
	<header class="ph-archive__header">
		<h1 class="ph-archive__title"><?php esc_html_e( 'Plugin Directory', 'pluginhub' ); ?></h1>
		<p class="ph-archive__subtitle"><?php esc_html_e( 'Every plugin built, tested and supported by our team.', 'pluginhub' ); ?></p>
	</header>

	<?php
	$terms = get_terms( array( 'taxonomy' => 'plugin_category', 'hide_empty' => true ) );
	if ( ! is_wp_error( $terms ) && $terms ) :
		$current = get_queried_object();
		?>
		<nav class="ph-filter" aria-label="<?php esc_attr_e( 'Plugin categories', 'pluginhub' ); ?>">
			<a class="ph-filter__chip <?php echo ! is_tax() ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'plugin' ) ); ?>"><?php esc_html_e( 'All', 'pluginhub' ); ?></a>
			<?php foreach ( $terms as $term ) : ?>
				<a class="ph-filter__chip <?php echo ( is_tax( 'plugin_category' ) && $current->term_id === $term->term_id ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>">
					<?php echo esc_html( $term->name ); ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<?php
	endif;
	?>

	<?php if ( have_posts() ) : ?>
		<div class="ph-card-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', 'plugin' );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="ph-empty"><?php esc_html_e( 'No plugins found in this category yet.', 'pluginhub' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();