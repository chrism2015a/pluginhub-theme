<?php
/**
 * Header.
 *
 * @package mottershead-it
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'mottershead-it' ); ?></a>
<header class="site-header">
	<div class="wrap header-row">
		<?php mit_branding(); ?>
		<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Main', 'mottershead-it' ); ?>">
			<?php mit_menu( 'primary' ); ?>
		</nav>
		<?php
		if ( function_exists( 'mit_basket_link' ) ) {
			mit_basket_link();
		}
		?>
		<button type="button" class="nav-toggle" aria-controls="site-nav" aria-expanded="false"><?php esc_html_e( 'Menu', 'mottershead-it' ); ?></button>
	</div>
</header>
