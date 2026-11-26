<?php
/**
 * The template for displaying the front page
 *
 * Respects standard WordPress page_on_front setting dynamically
 * with zero hardcoded IDs.
 *
 * @package Aanur
 */

get_header();

// Elementor Pro Theme Builder Support
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) :

	while ( have_posts() ) :
		the_post();
		?>
		<div class="aanur-front-page-content">
			<?php the_content(); ?>
		</div>
		<?php
	endwhile;

endif;

get_footer();
