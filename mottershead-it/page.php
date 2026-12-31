<?php
/**
 * Pages, including basket, checkout and account.
 *
 * @package mottershead-it
 */

get_header();
$mit_wide = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || ( is_account_page() && is_user_logged_in() ) );
?>
<main id="main" class="site-main wrap<?php echo $mit_wide ? '' : ' narrow'; ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
	<article <?php post_class(); ?>>
		<h1 class="page-title"><?php the_title(); ?></h1>
		<div class="entry-content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
	</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</main>
<?php
get_footer();
