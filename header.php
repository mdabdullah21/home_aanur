<?php
/**
 * Header template for Aanur Theme
 *
 * @package Aanur
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php // Preload critical variable fonts and hero poster for optimal LCP ?>
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/bricolage-grotesque.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/inter.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<?php if ( is_front_page() || is_home() ) : ?>
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero_poster.jpg' ); ?>" as="image" type="image/jpeg" fetchpriority="high">
	<?php endif; ?>

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="aanur-skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'aanur' ); ?></a>

<?php
// Elementor Pro Theme Builder Support
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) :
?>
<header class="aanur-header" role="banner">
	<nav aria-label="<?php esc_attr_e( 'Main', 'aanur' ); ?>" class="wrap aanur-nav">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aanur-logo-link" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">
			<?php aanur_site_logo(); ?>
		</a>

		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'      => 'aanur-nav-links navlinks',
					'fallback_cb'    => 'aanur_default_nav_links',
					'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
				)
			);
		} else {
			aanur_default_nav_links();
		}
		?>

		<?php
		$cta_text = get_theme_mod( 'aanur_header_cta_text', __( 'Start a project', 'aanur' ) );
		$cta_link = get_theme_mod( 'aanur_header_cta_link', home_url( '/contact/' ) );
		if ( ! empty( $cta_text ) ) :
		?>
		<a href="<?php echo esc_url( $cta_link ); ?>" class="btn aanur-header-cta" style="padding: 11px 18px; font-size: 14px">
			<?php echo esc_html( $cta_text ); ?>
		</a>
		<?php endif; ?>

		<button type="button" class="aanur-menu-toggle" aria-controls="mobile-menu-drawer" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'aanur' ); ?>">
			<span></span>
			<span></span>
			<span></span>
		</button>
	</nav>

	<div class="aanur-mobile-drawer" id="mobile-menu-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Mobile Menu', 'aanur' ); ?>">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'      => 'aanur-mobile-nav',
					'fallback_cb'    => 'aanur_default_mobile_nav_links',
				)
			);
		} else {
			aanur_default_mobile_nav_links();
		}
		?>
		<?php if ( ! empty( $cta_text ) ) : ?>
		<div style="margin-top: 12px;">
			<a href="<?php echo esc_url( $cta_link ); ?>" class="btn" style="width: 100%; text-align: center;">
				<?php echo esc_html( $cta_text ); ?>
			</a>
		</div>
		<?php endif; ?>
	</div>
</header>
<?php endif; ?>

<main id="primary" class="site-main" role="main">
