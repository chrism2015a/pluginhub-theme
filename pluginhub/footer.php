<?php
/**
 * Theme footer.
 *
 * @package PluginHub
 */
?>
</main>

<footer class="site-footer">
	<div class="container site-footer__grid">
		<div class="site-footer__col">
			<h4 class="footer-widget-title"><?php bloginfo( 'name' ); ?></h4>
			<p><?php esc_html_e( 'Premium WordPress and WooCommerce plugins, built and supported by developers who use them every day.', 'pluginhub' ); ?></p>
		</div>
		<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
			<div class="site-footer__col"><?php dynamic_sidebar( 'footer-1' ); ?></div>
		<?php endif; ?>
		<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
			<div class="site-footer__col"><?php dynamic_sidebar( 'footer-2' ); ?></div>
		<?php endif; ?>
		<div class="site-footer__col">
			<h4 class="footer-widget-title"><?php esc_html_e( 'Stay in the loop', 'pluginhub' ); ?></h4>
			<p><?php esc_html_e( 'Get release notes and plugin updates in your inbox.', 'pluginhub' ); ?></p>
		</div>
	</div>

	<div class="site-footer__bottom">
		<div class="container site-footer__bottom-inner">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'pluginhub' ); ?></p>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'menu_class'     => 'site-footer__links',
				'container'      => false,
				'depth'          => 1,
			) );
			?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>