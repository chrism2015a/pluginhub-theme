<?php
/**
 * Comments.
 *
 * @package mottershead-it
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
	<h2><?php esc_html_e( 'Comments', 'mottershead-it' ); ?></h2>
	<ol class="comment-list"><?php wp_list_comments( array( 'avatar_size' => 40 ) ); ?></ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
