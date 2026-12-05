<?php
/**
 * Template Name: Full Width / Canvas (Elementor & Block Editor)
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="tw-fullwidth-canvas" style="padding-top:var(--tw-nav-h);">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;

get_footer();
