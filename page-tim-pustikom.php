<?php
/**
 * Template Name: Tim PUSTIKOM (Team Scatter Focus)
 *
 * Automatically used for the WordPress page with slug `tim-pustikom`.
 * Reads editable team members from CPT `tim_pustikom` in WP Admin.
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
