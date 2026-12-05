<?php
/**
 * Template for slug `tim-ptipd` — shares the editable Team Scatter Focus layout.
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/team', 'scatter' );
endwhile;

get_footer();
