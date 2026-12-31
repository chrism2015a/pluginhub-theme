<?php
/**
 * Page not found.
 *
 * @package mottershead-it
 */

get_header();
?>
<main id="main" class="site-main wrap narrow">
	<h1 class="page-title"><?php esc_html_e( 'There is no page at this address', 'mottershead-it' ); ?></h1>
	<p><?php esc_html_e( 'It may have moved, or the link may have a typo. Search the site, or go to one of these pages.', 'mottershead-it' ); ?></p>
	<?php get_search_form(); ?>
	<ul class="plain-links">
		<?php foreach ( mit_default_links() as $mit_t => $mit_u ) : ?>
		<li><a href="<?php echo esc_url( $mit_u ); ?>"><?php echo esc_html( $mit_t ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</main>
<?php
get_footer();
