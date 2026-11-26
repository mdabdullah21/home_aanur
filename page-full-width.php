<?php
/**
 * Template Name: Aanur Full Width (Elementor)
 * Template Post Type: page
 *
 * Designed specifically for Elementor full-width pages while maintaining
 * the theme's header and footer landmarks.
 *
 * @package Aanur
 */

get_header();

while ( have_posts() ) :
	the_post();
	the_content();
endwhile;

get_footer();
