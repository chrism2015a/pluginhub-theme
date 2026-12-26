<?php
/**
 * Comments template.
 *
 * @package PluginHub
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="ph-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="ph-comments__title">
			<?php echo esc_html( sprintf( /* translators: %s: comment count */ _n( '%s Comment', '%s Comments', get_comments_number(), 'pluginhub' ), number_format_i18n( get_comments_number() ) ) ); ?>
		</h2>

		<ol class="ph-comments__list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 48,
			) );
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="ph-comments__closed"><?php esc_html_e( 'Comments are closed.', 'pluginhub' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</div>