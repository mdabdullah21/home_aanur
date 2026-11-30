<?php
/**
 * Light Header Template for Aanur Homepage
 *
 * @package Aanur
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<!-- Preload variable fonts -->
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/bricolage-grotesque.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/inter.woff2' ); ?>" as="font" type="font/woff2" crossorigin>

	<?php wp_head(); ?>
</head>

<body <?php body_class( 'aanur-light-theme' ); ?>>
<?php wp_body_open(); ?>

<div class="aanur-light-wrapper">

	<!-- Top Header Navigation -->
	<header class="wrap aanur-light-header">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; align-items: center; gap: 10px;" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">
			<svg width="28" height="28" viewBox="0 0 32 32" aria-hidden="true">
				<path d="M4 28 L16 4 L28 28" fill="none" stroke="#E8461A" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
				<path d="M10 20 L22 20" stroke="#E8461A" stroke-width="4" stroke-linecap="round"></path>
			</svg>
			<span class="d" style="font-size: 22px; font-weight: 700; color: #0B0D12;"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Aanur' ); ?></span>
		</a>

		<nav class="aanur-light-nav" aria-label="<?php esc_attr_e( 'Main', 'aanur' ); ?>">
			<a href="<?php echo esc_url( home_url( '/work/' ) ); ?>"><?php esc_html_e( 'Work', 'aanur' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'aanur' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/process/' ) ); ?>"><?php esc_html_e( 'Process', 'aanur' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"><?php esc_html_e( 'Pricing', 'aanur' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Studio', 'aanur' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#reviews' ) ); ?>"><?php esc_html_e( 'Reviews', 'aanur' ); ?></a>
		</nav>

		<div style="display: flex; align-items: center; gap: 12px;">
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="aanur-light-cta-btn">
				<?php echo esc_html( get_theme_mod( 'aanur_header_cta_text', __( 'Start a project', 'aanur' ) ) ); ?>
			</a>

			<button type="button" class="aanur-light-menu-toggle" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle mobile menu', 'aanur' ); ?>">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>

		<!-- Mobile Navigation Drawer -->
		<div class="aanur-light-mobile-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'aanur' ); ?>">
			<a href="<?php echo esc_url( home_url( '/work/' ) ); ?>"><?php esc_html_e( 'Work', 'aanur' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'aanur' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/process/' ) ); ?>"><?php esc_html_e( 'Process', 'aanur' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"><?php esc_html_e( 'Pricing', 'aanur' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Studio', 'aanur' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#reviews' ) ); ?>"><?php esc_html_e( 'Reviews', 'aanur' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" style="color: #E8461A; font-weight: 700;"><?php esc_html_e( 'Start a project →', 'aanur' ); ?></a>
		</div>
	</header>
