<?php
/**
 * 404 template.
 *
 * @package PluginHub
 */

get_header();
?>

<div class="container ph-404">
	<h1 class="ph-404__code">404</h1>
	<p class="ph-404__text"><?php esc_html_e( 'The page you are looking for could not be found.', 'pluginhub' ); ?></p>
	<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'pluginhub' ); ?></a>
</div>

<?php
get_footer();