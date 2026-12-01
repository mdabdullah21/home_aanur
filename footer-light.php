<?php
/**
 * Light Footer Template for Aanur Theme
 *
 * @package Aanur
 */
?>
	<!-- Trexalab-Inspired Editorial Light Footer -->
	<footer class="aanur-light-footer aanur-tf-footer" role="contentinfo">
		<div class="wrap">
			<?php
			$brand_name    = get_bloginfo( 'name' ) ?: 'Aanur';
			$brand_desc    = get_bloginfo( 'description' ) ?: __( 'Aanur crafts high-converting websites, web apps, and technical SEO systems for ambitious global brands.', 'aanur' );
			$contact_email = sanitize_email( get_theme_mod( 'aanur_contact_email', 'hello@aanur.com' ) );
			if ( empty( $contact_email ) ) {
				$contact_email = 'hello@aanur.com';
			}
			$portal_url = get_theme_mod( 'aanur_portal_url', 'https://portal.aanur.com' );
			$linkedin   = get_theme_mod( 'aanur_social_linkedin', 'https://linkedin.com/company/aanur' );
			$clutch     = get_theme_mod( 'aanur_social_clutch', 'https://clutch.co/profile/aanur' );
			$dribbble   = get_theme_mod( 'aanur_social_dribbble', 'https://dribbble.com/aanur' );
			$github     = get_theme_mod( 'aanur_social_github', 'https://github.com/aanur' );
			?>

			<div class="aanur-tf-grid">
				<!-- Left Column: Brand, Email/WhatsApp Action Pills & Copyright -->
				<div class="aanur-tf-brand-col">
					<div class="aanur-tf-brand-top">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aanur-tf-logo-link" aria-label="<?php echo esc_attr( $brand_name ); ?> home">
							<svg width="28" height="28" viewBox="0 0 32 32" aria-hidden="true">
								<path d="M4 28 L16 4 L28 28" fill="none" stroke="#E8461A" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
								<path d="M10 20 L22 20" stroke="#E8461A" stroke-width="4" stroke-linecap="round"></path>
							</svg>
							<span class="d aanur-tf-logo-text"><?php echo esc_html( $brand_name ); ?></span>
						</a>

						<p class="aanur-tf-bio">
							<?php echo esc_html( $brand_desc ); ?>
						</p>

						<div class="aanur-tf-connect">
							<div class="aanur-tf-connect-label"><?php esc_html_e( 'Email us:', 'aanur' ); ?></div>
							<div class="aanur-tf-actions">
								<a class="aanur-tf-email-btn" href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>">
									<?php echo esc_html( $contact_email ); ?>
								</a>
								<?php
								if ( function_exists( 'aanur_whatsapp_quick_pill' ) ) {
									aanur_whatsapp_quick_pill( __( 'Quick Chat - WhatsApp', 'aanur' ), '', 'light' );
								}
								?>
							</div>
						</div>
					</div>

					<div class="aanur-tf-legal-row">
						<span class="aanur-tf-copy">&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( $brand_name ); ?>. <?php esc_html_e( 'All rights reserved.', 'aanur' ); ?></span>
						<span class="aanur-tf-legal-links">
							<a class="aanur-light-footer-link aanur-tf-legal-link" href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'aanur' ); ?></a>
							<a class="aanur-light-footer-link aanur-tf-legal-link" href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms', 'aanur' ); ?></a>
						</span>
					</div>
				</div>

				<!-- Right Columns: Services, Quick Links & Socials -->
				<div class="aanur-tf-nav-cols">
					<!-- Services Column -->
					<div class="aanur-light-footer-col aanur-tf-nav-col">
						<div class="aanur-tf-col-title"><?php esc_html_e( 'Services:', 'aanur' ); ?></div>
						<?php
						if ( has_nav_menu( 'footer-services' ) ) {
							wp_nav_menu(
								array(
									'theme_location' => 'footer-services',
									'container'      => false,
									'menu_class'     => 'aanur-light-footer-menu',
									'depth'          => 1,
								)
							);
						} else {
							?>
							<ul class="aanur-light-footer-menu">
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/services/ui-ux-design/' ) ); ?>"><?php esc_html_e( 'UI/UX Design', 'aanur' ); ?></a></li>
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/services/wordpress-development/' ) ); ?>"><?php esc_html_e( 'WordPress Development', 'aanur' ); ?></a></li>
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/services/flutter-app-development/' ) ); ?>"><?php esc_html_e( 'Flutter Apps', 'aanur' ); ?></a></li>
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/services/technical-seo/' ) ); ?>"><?php esc_html_e( 'Technical SEO', 'aanur' ); ?></a></li>
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( aanur_section_url( 'services', '#services' ) ); ?>"><?php esc_html_e( 'All Services', 'aanur' ); ?></a></li>
							</ul>
							<?php
						}
						?>
					</div>

					<!-- Quick Links Column -->
					<div class="aanur-light-footer-col aanur-tf-nav-col">
						<div class="aanur-tf-col-title"><?php esc_html_e( 'Quick Links:', 'aanur' ); ?></div>
						<?php
						if ( has_nav_menu( 'footer-studio' ) ) {
							wp_nav_menu(
								array(
									'theme_location' => 'footer-studio',
									'container'      => false,
									'menu_class'     => 'aanur-light-footer-menu',
									'depth'          => 1,
								)
							);
						} else {
							?>
							<ul class="aanur-light-footer-menu">
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( aanur_section_url( 'about', '#studio' ) ); ?>"><?php esc_html_e( 'About Us', 'aanur' ); ?></a></li>
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>"><?php esc_html_e( 'Work & Case Studies', 'aanur' ); ?></a></li>
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( aanur_section_url( 'process', '#process' ) ); ?>"><?php esc_html_e( 'Process', 'aanur' ); ?></a></li>
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( aanur_section_url( 'pricing', '#pricing' ) ); ?>"><?php esc_html_e( 'Pricing', 'aanur' ); ?></a></li>
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/#reviews' ) ); ?>"><?php esc_html_e( 'Reviews', 'aanur' ); ?></a></li>
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( aanur_section_url( 'contact', '#contact' ) ); ?>"><?php esc_html_e( 'Contact Us', 'aanur' ); ?></a></li>
								<?php if ( ! empty( $portal_url ) ) : ?>
								<li><a class="aanur-light-footer-link" href="<?php echo esc_url( $portal_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Client Portal ↗', 'aanur' ); ?></a></li>
								<?php endif; ?>
							</ul>
							<?php
						}
						?>
					</div>

					<!-- Socials Column -->
					<div class="aanur-light-footer-col aanur-tf-nav-col aanur-tf-socials-col">
						<div class="aanur-tf-col-title"><?php esc_html_e( 'Socials:', 'aanur' ); ?></div>
						<ul class="aanur-light-footer-menu">
							<?php if ( $dribbble ) : ?>
							<li><a class="aanur-light-footer-link" href="<?php echo esc_url( $dribbble ); ?>" target="_blank" rel="noopener noreferrer">Dribbble</a></li>
							<?php endif; ?>
							<?php if ( $linkedin ) : ?>
							<li><a class="aanur-light-footer-link" href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>
							<?php endif; ?>
							<?php if ( $clutch ) : ?>
							<li><a class="aanur-light-footer-link" href="<?php echo esc_url( $clutch ); ?>" target="_blank" rel="noopener noreferrer">Clutch</a></li>
							<?php endif; ?>
							<?php if ( $github ) : ?>
							<li><a class="aanur-light-footer-link" href="<?php echo esc_url( $github ); ?>" target="_blank" rel="noopener noreferrer">GitHub</a></li>
							<?php endif; ?>
						</ul>
					</div>
				</div>
			</div>

			<!-- Giant Full-Width Brand Wordmark (Trexalab Signature Style) -->
			<div class="aanur-tf-wordmark" aria-hidden="true">
				<span class="d aanur-tf-wordmark-text"><?php echo esc_html( strtolower( $brand_name ) ); ?><span class="aanur-tf-wordmark-dot">.</span></span>
			</div>
		</div>
	</footer>

</div> <!-- .aanur-light-wrapper -->

<?php
// Aanur WhatsApp Live Chat Widget on Homepage
if ( function_exists( 'aanur_whatsapp_widget' ) ) {
	aanur_whatsapp_widget();
}

// Output Theme JSON-LD Structured Data (skipped automatically if Rank Math / Yoast active)
if ( function_exists( 'aanur_render_jsonld' ) ) {
	aanur_render_jsonld();
}
?>

<?php wp_footer(); ?>
</body>
</html>
