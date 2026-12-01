<?php
/**
 * Light Footer Template for Aanur Theme
 *
 * @package Aanur
 */
?>
	<!-- Light Footer -->
	<footer class="aanur-light-footer" role="contentinfo">
		<div class="wrap">
			<div style="display: flex; gap: 48px; flex-wrap: wrap; justify-content: space-between;">
				
				<!-- Brand Column -->
				<div style="flex: 1 1 280px;">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: inline-flex; align-items: center; gap: 10px; min-height: 44px;" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'Aanur' ); ?> home">
						<svg width="26" height="26" viewBox="0 0 32 32" aria-hidden="true">
							<path d="M4 28 L16 4 L28 28" fill="none" stroke="#E8461A" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
							<path d="M10 20 L22 20" stroke="#E8461A" stroke-width="4" stroke-linecap="round"></path>
						</svg>
						<span class="d" style="font-size: 22px; font-weight: 700; color: #0B0D12;"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Aanur' ); ?></span>
					</a>
					<p style="color: #4A4F5C; font-size: 15px; line-height: 1.6; margin: 12px 0 20px; max-width: 300px;">
						<?php echo esc_html( get_bloginfo( 'description' ) ?: 'We design, build and grow digital products.' ); ?>
					</p>
					<div style="display: flex; gap: 8px; flex-wrap: wrap;">
						<?php
						$linkedin = get_theme_mod( 'aanur_social_linkedin', 'https://linkedin.com/company/aanur' );
						$clutch   = get_theme_mod( 'aanur_social_clutch', 'https://clutch.co/profile/aanur' );
						$dribbble = get_theme_mod( 'aanur_social_dribbble', 'https://dribbble.com/aanur' );
						$github   = get_theme_mod( 'aanur_social_github', 'https://github.com/aanur' );
						?>
						<?php if ( $linkedin ) : ?><a class="tag" href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a><?php endif; ?>
						<?php if ( $clutch ) : ?><a class="tag" href="<?php echo esc_url( $clutch ); ?>" target="_blank" rel="noopener noreferrer">Clutch</a><?php endif; ?>
						<?php if ( $dribbble ) : ?><a class="tag" href="<?php echo esc_url( $dribbble ); ?>" target="_blank" rel="noopener noreferrer">Dribbble</a><?php endif; ?>
						<?php if ( $github ) : ?><a class="tag" href="<?php echo esc_url( $github ); ?>" target="_blank" rel="noopener noreferrer">GitHub</a><?php endif; ?>
					</div>
				</div>

				<!-- Navigation Columns -->
				<div style="display: flex; gap: 64px; flex-wrap: wrap; font-size: 15px;">
					<!-- Services Column -->
					<div class="aanur-light-footer-col" style="display: flex; flex-direction: column; gap: 2px;">
						<div style="color: #4A4F5C; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;"><?php esc_html_e( 'Services', 'aanur' ); ?></div>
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
							<a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/services/ui-ux-design/' ) ); ?>"><?php esc_html_e( 'UI/UX Design', 'aanur' ); ?></a>
							<a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/services/wordpress-development/' ) ); ?>"><?php esc_html_e( 'Web Development', 'aanur' ); ?></a>
							<a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/services/flutter-app-development/' ) ); ?>"><?php esc_html_e( 'Flutter Apps', 'aanur' ); ?></a>
							<a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/services/technical-seo/' ) ); ?>"><?php esc_html_e( 'Technical SEO', 'aanur' ); ?></a>
							<?php
						}
						?>
					</div>

					<!-- Company Column -->
					<div class="aanur-light-footer-col" style="display: flex; flex-direction: column; gap: 2px;">
						<div style="color: #4A4F5C; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;"><?php esc_html_e( 'Company', 'aanur' ); ?></div>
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
							<a class="aanur-light-footer-link" href="<?php echo esc_url( aanur_section_url( 'about', '#studio' ) ); ?>"><?php esc_html_e( 'About', 'aanur' ); ?></a>
							<a class="aanur-light-footer-link" href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>"><?php esc_html_e( 'Work', 'aanur' ); ?></a>
							<a class="aanur-light-footer-link" href="<?php echo esc_url( aanur_section_url( 'process', '#process' ) ); ?>"><?php esc_html_e( 'Process', 'aanur' ); ?></a>
							<a class="aanur-light-footer-link" href="<?php echo esc_url( aanur_section_url( 'pricing', '#pricing' ) ); ?>"><?php esc_html_e( 'Pricing', 'aanur' ); ?></a>
							<a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/#reviews' ) ); ?>"><?php esc_html_e( 'Reviews', 'aanur' ); ?></a>
							<a class="aanur-light-footer-link" href="<?php echo esc_url( aanur_section_url( 'contact', '#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'aanur' ); ?></a>
							<?php
							$portal_url = get_theme_mod( 'aanur_portal_url', 'https://portal.aanur.com' );
							if ( ! empty( $portal_url ) ) :
							?>
							<a class="aanur-light-footer-link" href="<?php echo esc_url( $portal_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Client Portal &amp; Orders ↗', 'aanur' ); ?></a>
							<?php endif; ?>
							<?php
						}
						?>
					</div>
				</div>

			</div>

			<!-- Bottom Legal Bar -->
			<div style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; border-top: 1px solid #DCDAD3; margin-top: 48px; padding-top: 20px; font-size: 14px; color: #4A4F5C;">
				<span>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ?: 'Aanur' ); ?>. <?php esc_html_e( 'All rights reserved.', 'aanur' ); ?></span>
				<span style="display: flex; gap: 20px; align-items: center;">
					<a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'aanur' ); ?></a>
					<a class="aanur-light-footer-link" href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms', 'aanur' ); ?></a>
				</span>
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
