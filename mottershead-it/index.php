<?php
/**
 * Blog, archives and search results.
 *
 * @package mottershead-it
 */

get_header();
if ( is_search() ) {
	/* translators: %s: search words. */
	$mit_title = sprintf( __( 'Search results for “%s”', 'mottershead-it' ), get_search_query( false ) );
} elseif ( is_archive() ) {
	$mit_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$mit_title = is_home() && get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'News', 'mottershead-it' );
}
?>
<main id="main" class="site-main wrap narrow">
	<h1 class="page-title"><?php echo esc_html( $mit_title ); ?></h1>
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
		<article <?php post_class( 'post-row' ); ?>>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php if ( 'post' === get_post_type() ) : ?>
			<p class="post-date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
			<?php endif; ?>
			<?php the_excerpt(); ?>
		</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing here matches. Try different words.', 'mottershead-it' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
