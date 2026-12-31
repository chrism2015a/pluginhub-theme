<?php
/**
 * Footer.
 *
 * @package mottershead-it
 */

?>
<footer class="site-footer">
	<div class="wrap footer-row">
		<div class="footer-about">
			<?php mit_branding(); ?>
			<p><?php echo esc_html( mit_get( 'footer_text' ) ); ?></p>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Footer', 'mottershead-it' ); ?>">
			<?php mit_menu( 'footer' ); ?>
		</nav>
		<?php if ( is_active_sidebar( 'footer' ) ) : ?>
			<div class="footer-widgets"><?php dynamic_sidebar( 'footer' ); ?></div>
		<?php endif; ?>
	</div>
	<p class="wrap copyright">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
