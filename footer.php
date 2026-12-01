<?php
/**
 * Footer template for Aanur Theme (Unified Light Design)
 *
 * @package Aanur
 */

?>
</main><?php // #primary ?>

<?php
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) {
	get_template_part( 'footer', 'light' );
} else {
	echo '</div>'; // .aanur-light-wrapper
	if ( function_exists( 'aanur_whatsapp_widget' ) ) {
		aanur_whatsapp_widget();
	}
	if ( function_exists( 'aanur_render_jsonld' ) ) {
		aanur_render_jsonld();
	}
	wp_footer();
	echo '</body></html>';
}
