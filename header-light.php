<?php
/**
 * Light Header Template for Aanur Theme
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

	<!-- Top Header Navigation -->
	<header class="wrap aanur-light-header" role="banner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aanur-light-logo-link" style="display: inline-flex; align-items: center; gap: 10px; min-height: 44px;" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'Aanur' ); ?> home">
			<?php aanur_site_logo(); ?>
		</a>

		<nav class="aanur-light-nav" aria-label="<?php esc_attr_e( 'Main', 'aanur' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'aanur-light-nav-menu',
						'depth'          => 1,
					)
				);
			} else {
				?>
				<a href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>"><?php esc_html_e( 'Work', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'services', '#services' ) ); ?>"><?php esc_html_e( 'Services', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'process', '#process' ) ); ?>"><?php esc_html_e( 'Process', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'pricing', '#pricing' ) ); ?>"><?php esc_html_e( 'Pricing', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'about', '#studio' ) ); ?>"><?php esc_html_e( 'Studio', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/#reviews' ) ); ?>"><?php esc_html_e( 'Reviews', 'aanur' ); ?></a>
				<?php
			}
			?>
		</nav>

		<div style="display: flex; align-items: center; gap: 10px;">
			<?php
			$portal_url = get_theme_mod( 'aanur_portal_url', 'https://portal.aanur.com' );
			if ( ! empty( $portal_url ) ) :
			?>
			<a href="<?php echo esc_url( $portal_url ); ?>" target="_blank" rel="noopener noreferrer" class="hide-m" style="border: 1px solid #D3D1CA; color: #0B0D12; font-weight: 600; font-size: 14px; padding: 10px 18px; min-height: 44px; border-radius: 999px; display: inline-flex; align-items: center; text-decoration: none;">
				<?php esc_html_e( 'Client Portal', 'aanur' ); ?>
			</a>
			<?php endif; ?>
			<?php
			$cta_text = get_theme_mod( 'aanur_header_cta_text', __( 'Start a project', 'aanur' ) );
			$cta_link = get_theme_mod( 'aanur_header_cta_link', home_url( '/contact/' ) );
			if ( '#contact' === $cta_link ) {
				$cta_link = home_url( '/contact/' );
			}
			if ( ! empty( $cta_text ) ) :
			?>
			<a href="<?php echo esc_url( $cta_link ); ?>" class="aanur-light-cta-btn">
				<?php echo esc_html( $cta_text ); ?>
			</a>
			<?php endif; ?>

			<button type="button" class="aanur-light-menu-toggle" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle mobile menu', 'aanur' ); ?>">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>

		<!-- Mobile Navigation Drawer -->
		<div class="aanur-light-mobile-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'aanur' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'aanur-light-mobile-menu',
						'depth'          => 1,
					)
				);
			} else {
				?>
				<a href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>"><?php esc_html_e( 'Work', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'services', '#services' ) ); ?>"><?php esc_html_e( 'Services', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'process', '#process' ) ); ?>"><?php esc_html_e( 'Process', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'pricing', '#pricing' ) ); ?>"><?php esc_html_e( 'Pricing', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'about', '#studio' ) ); ?>"><?php esc_html_e( 'Studio', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/#reviews' ) ); ?>"><?php esc_html_e( 'Reviews', 'aanur' ); ?></a>
				<?php
			}
			?>
			<?php if ( ! empty( $portal_url ) ) : ?>
			<a href="<?php echo esc_url( $portal_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Client Portal & Orders ↗', 'aanur' ); ?></a>
			<?php endif; ?>
			<a href="<?php echo esc_url( $cta_link ); ?>" style="color: #B8340A; font-weight: 700;"><?php echo esc_html( $cta_text ); ?> &rarr;</a>
		</div>
	</header>
