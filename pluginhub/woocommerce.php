<?php
/**
 * WooCommerce catalog wrapper (shop, product archives).
 *
 * @package PluginHub
 */

get_header();
?>

<div class="container ph-shop">
	<?php woocommerce_content(); ?>
</div>

<?php
get_footer();