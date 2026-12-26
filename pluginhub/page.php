<?php
/**
 * Default page template.
 *
 * @package PluginHub
 */

get_header();
?>

<div class="container ph-single">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'ph-article' ); ?>>
			<header class="ph-article__header">
				<?php the_title( '<h1 class="ph-article__title">', '</h1>' ); ?>
			</header>
			<div class="ph-article__content entry-content">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</div>

<?php
get_footer();