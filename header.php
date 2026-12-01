<?php
/**
 * Header template for Aanur Theme (Unified Light Design)
 *
 * @package Aanur
 */

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) {
	get_template_part( 'header', 'light' );
} else {
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/bricolage-grotesque.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/inter.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<?php if ( ! function_exists( 'has_site_icon' ) || ! has_site_icon() ) : ?>
	<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/favicon.svg' ); ?>">
	<link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/favicon.svg' ); ?>">
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'aanur-light-theme' ); ?>>
<?php wp_body_open(); ?>
<a class="aanur-skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'aanur' ); ?></a>
<div class="aanur-light-wrapper">
<?php
}
?>
<main id="primary" class="site-main" role="main">
