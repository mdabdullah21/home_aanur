<?php
/**
 * Footer template for Aanur Theme
 *
 * @package Aanur
 */

?>
</main><?php // #primary ?>

<?php
// Elementor Pro Theme Builder Support
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) :
?>
<footer class="aanur-footer" role="contentinfo">
	<div class="wrap aanur-footer-wrap">
		
		<!-- 4 Columns Grid -->
		<div class="g12 aanur-footer-cols">
			
			<!-- Column 1: Brand & Social Pills -->
			<div class="c4 aanur-footer-brand-col">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aanur-footer-logo-link" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">
					<svg width="22" height="22" viewBox="0 0 32 32" aria-hidden="true" style="flex-shrink: 0">
						<defs>
							<linearGradient id="ag-footer-logo" x1="0" y1="1" x2="1" y2="0">
								<stop offset="0" stop-color="#635BFF"></stop>
								<stop offset="1" stop-color="#22D3EE"></stop>
							</linearGradient>
						</defs>
						<path d="M4 28 L16 4 L28 28" fill="none" stroke="url(#ag-footer-logo)" stroke-width="3.8" stroke-linecap="round" stroke-linejoin="round"></path>
						<path d="M10 20 L22 20" stroke="url(#ag-footer-logo)" stroke-width="3.8" stroke-linecap="round"></path>
					</svg>
					<span class="aanur-footer-brand-title"><?php echo esc_html( strtoupper( get_bloginfo( 'name' ) ) ); ?></span>
				</a>

				<p class="aanur-footer-brand-desc">
					<?php esc_html_e( 'Global digital product & engineering studio.', 'aanur' ); ?><br>
					<?php esc_html_e( "Technology. Built for What's Next.", 'aanur' ); ?>
				</p>

				<div class="aanur-footer-social-pills">
					<?php
					$linkedin = get_theme_mod( 'aanur_social_linkedin', 'https://linkedin.com' );
					$clutch   = get_theme_mod( 'aanur_social_clutch', 'https://clutch.co' );
					$dribbble = get_theme_mod( 'aanur_social_dribbble', 'https://dribbble.com' );
					$github   = get_theme_mod( 'aanur_social_github', 'https://github.com' );
					?>
					<?php if ( $linkedin ) : ?><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer" class="aanur-social-pill">LinkedIn</a><?php endif; ?>
					<?php if ( $clutch ) : ?><a href="<?php echo esc_url( $clutch ); ?>" target="_blank" rel="noopener noreferrer" class="aanur-social-pill">Clutch</a><?php endif; ?>
					<?php if ( $dribbble ) : ?><a href="<?php echo esc_url( $dribbble ); ?>" target="_blank" rel="noopener noreferrer" class="aanur-social-pill">Dribbble</a><?php endif; ?>
					<?php if ( $github ) : ?><a href="<?php echo esc_url( $github ); ?>" target="_blank" rel="noopener noreferrer" class="aanur-social-pill">GitHub</a><?php endif; ?>
				</div>
			</div>

			<!-- Column 2: Services -->
			<div class="c2 aanur-footer-col">
				<h4 class="aanur-footer-col-heading"><?php esc_html_e( 'Services', 'aanur' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer-services' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer-services',
							'container'      => false,
							'menu_class'     => 'aanur-footer-nav-list',
							'depth'          => 1,
						)
					);
				} else {
				?>
				<ul class="aanur-footer-nav-list">
					<li><a href="<?php echo esc_url( home_url( '/services/ui-ux-design/' ) ); ?>"><?php esc_html_e( 'UI/UX Design', 'aanur' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/web-development/' ) ); ?>"><?php esc_html_e( 'Web Development', 'aanur' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/flutter-apps/' ) ); ?>"><?php esc_html_e( 'Flutter Apps', 'aanur' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/technical-seo/' ) ); ?>"><?php esc_html_e( 'Technical SEO', 'aanur' ); ?></a></li>
				</ul>
				<?php } ?>
			</div>

			<!-- Column 3: Company -->
			<div class="c2 aanur-footer-col">
				<h4 class="aanur-footer-col-heading"><?php esc_html_e( 'Company', 'aanur' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer-studio' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer-studio',
							'container'      => false,
							'menu_class'     => 'aanur-footer-nav-list',
							'depth'          => 1,
						)
					);
				} else {
				?>
				<ul class="aanur-footer-nav-list">
					<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'aanur' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/work/' ) ); ?>"><?php esc_html_e( 'Work', 'aanur' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/process/' ) ); ?>"><?php esc_html_e( 'Process', 'aanur' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'aanur' ); ?></a></li>
				</ul>
				<?php } ?>
			</div>

			<!-- Column 4: Newsletter Box -->
			<div class="c4 aanur-footer-newsletter-col">
				<h4 class="aanur-footer-col-heading"><?php esc_html_e( 'Insights, monthly', 'aanur' ); ?></h4>
				<p class="aanur-footer-newsletter-desc">
					<?php esc_html_e( 'Product, engineering and SEO notes. No noise.', 'aanur' ); ?>
				</p>

				<form class="aanur-footer-subscribe-box" method="post" action="#">
					<input type="email" id="aanur-footer-email" name="email" required placeholder="you@company.com" class="aanur-footer-subscribe-input" aria-label="<?php esc_attr_e( 'Your work email', 'aanur' ); ?>">
					<button type="submit" class="aanur-footer-subscribe-btn">
						<?php esc_html_e( 'Subscribe', 'aanur' ); ?>
					</button>
				</form>
				<div class="aanur-footer-subscribe-msg" style="display: none;"></div>
			</div>

		</div>

		<!-- Sub-footer / Copyright Row -->
		<div class="aanur-footer-bottom-bar">
			<div class="aanur-footer-copy">
				&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'aanur' ); ?>
			</div>
			<div class="aanur-footer-legal-links">
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'aanur' ); ?></a>
				<span class="aanur-footer-dot">&middot;</span>
				<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms', 'aanur' ); ?></a>
			</div>
		</div>

	</div>

	<!-- Bottom Giant Watermark -->
	<div class="aanur-footer-watermark-container" aria-hidden="true">
		<span class="aanur-footer-giant-watermark"><?php echo esc_html( strtoupper( get_bloginfo( 'name' ) ) ); ?></span>
	</div>
</footer>
<?php endif; ?>

<?php
// Aanur Studio WhatsApp Live Chat Widget
if ( function_exists( 'aanur_whatsapp_widget' ) ) {
	aanur_whatsapp_widget();
}
?>

<?php
// Output Theme JSON-LD Structured Data
aanur_render_jsonld();
?>

<?php wp_footer(); ?>
</body>
</html>
