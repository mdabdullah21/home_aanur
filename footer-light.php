<?php
/**
 * Light Footer Template for Aanur Homepage
 *
 * @package Aanur
 */
?>
	<!-- Light Footer -->
	<footer class="aanur-light-footer">
		<div class="wrap">
			<div style="display: flex; gap: 48px; flex-wrap: wrap; justify-content: space-between;">
				
				<!-- Brand Column -->
				<div style="flex: 1 1 280px;">
					<div style="display: flex; align-items: center; gap: 10px;">
						<svg width="26" height="26" viewBox="0 0 32 32" aria-hidden="true">
							<path d="M4 28 L16 4 L28 28" fill="none" stroke="#E8461A" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
							<path d="M10 20 L22 20" stroke="#E8461A" stroke-width="4" stroke-linecap="round"></path>
						</svg>
						<span class="d" style="font-size: 22px; font-weight: 700; color: #0B0D12;"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Aanur' ); ?></span>
					</div>
					<p style="color: #4A4F5C; font-size: 15px; line-height: 1.6; margin: 16px 0 24px; max-width: 300px;">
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
					<div style="display: flex; flex-direction: column; gap: 12px;">
						<div style="color: #4A4F5C; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;"><?php esc_html_e( 'Services', 'aanur' ); ?></div>
						<a href="<?php echo esc_url( home_url( '/services/ui-ux-design/' ) ); ?>"><?php esc_html_e( 'UI/UX Design', 'aanur' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/services/wordpress-development/' ) ); ?>"><?php esc_html_e( 'Web Development', 'aanur' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/services/flutter-app-development/' ) ); ?>"><?php esc_html_e( 'Flutter Apps', 'aanur' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/services/technical-seo/' ) ); ?>"><?php esc_html_e( 'Technical SEO', 'aanur' ); ?></a>
					</div>

					<!-- Company Column -->
					<div style="display: flex; flex-direction: column; gap: 12px;">
						<div style="color: #4A4F5C; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;"><?php esc_html_e( 'Company', 'aanur' ); ?></div>
						<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'aanur' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/#work' ) ); ?>"><?php esc_html_e( 'Work', 'aanur' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/#process' ) ); ?>"><?php esc_html_e( 'Process', 'aanur' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>"><?php esc_html_e( 'Pricing', 'aanur' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/#reviews' ) ); ?>"><?php esc_html_e( 'Reviews', 'aanur' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'aanur' ); ?></a>
					</div>
				</div>

			</div>

			<!-- Bottom Legal Bar -->
			<div style="display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; border-top: 1px solid #DCDAD3; margin-top: 56px; padding-top: 24px; font-size: 13px; color: #4A4F5C;">
				<span>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ?: 'Aanur' ); ?>. <?php esc_html_e( 'All rights reserved.', 'aanur' ); ?></span>
				<span style="display: flex; gap: 20px;">
					<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'aanur' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms', 'aanur' ); ?></a>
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
?>

<?php wp_footer(); ?>
</body>
</html>
