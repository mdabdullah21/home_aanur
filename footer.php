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
$wa_enabled    = get_theme_mod( 'aanur_whatsapp_enable', true );
$wa_number     = get_theme_mod( 'aanur_whatsapp_number', '+1 (555) 019-2834' );
$wa_agent_name = get_theme_mod( 'aanur_whatsapp_agent_name', __( 'Aanur Engineering Desk', 'aanur' ) );
$wa_digits     = preg_replace( '/[^0-9]/', '', $wa_number );
if ( empty( $wa_digits ) ) {
	$wa_digits = '15550192834';
}

if ( $wa_enabled ) :
?>
<!-- Aanur Studio WhatsApp Live Chat Widget -->
<div id="aanur-whatsapp-widget" class="aanur-wa-widget" data-phone="<?php echo esc_attr( $wa_digits ); ?>">
	
	<!-- Floating Trigger Button -->
	<button type="button" class="aanur-wa-trigger-btn" id="aanur-wa-trigger" aria-label="<?php esc_attr_e( 'Open WhatsApp live chat with Aanur Studio', 'aanur' ); ?>" aria-expanded="false" aria-controls="aanur-wa-card">
		<span class="aanur-wa-badge-pulse" aria-hidden="true"></span>
		<span class="aanur-wa-notif-dot" aria-hidden="true">1</span>
		
		<!-- WhatsApp Icon (Official SVG) -->
		<svg class="aanur-wa-icon-main" width="28" height="28" viewBox="0 0 32 32" fill="none" aria-hidden="true">
			<path fill-rule="evenodd" clip-rule="evenodd" d="M16 2C8.268 2 2 8.268 2 16C2 18.706 2.766 21.233 4.095 23.386L2.247 29.353L8.384 27.568C10.648 29.117 13.224 30 16 30C23.732 30 30 23.732 30 16C30 8.268 23.732 2 16 2ZM11.895 9.873C11.645 9.274 11.385 9.262 11.026 9.247C10.841 9.239 10.63 9.239 10.42 9.239C10.209 9.239 9.873 9.318 9.589 9.627C9.304 9.937 8.5 10.689 8.5 12.228C8.5 13.766 9.619 15.253 9.773 15.463C9.93 15.674 11.975 18.825 15.1 20.174C15.845 20.495 16.425 20.686 16.879 20.83C17.625 21.066 18.304 21.033 18.841 20.953C19.44 20.864 20.68 20.202 20.938 19.472C21.196 18.742 21.196 18.122 21.12 17.99C21.042 17.859 20.832 17.781 20.516 17.623C20.2 17.465 18.647 16.702 18.358 16.597C18.068 16.492 17.858 16.439 17.647 16.755C17.437 17.071 16.832 17.781 16.647 17.99C16.463 18.201 16.279 18.227 15.963 18.069C15.647 17.911 14.629 17.577 13.421 16.5C12.481 15.662 11.846 14.627 11.662 14.311C11.478 13.995 11.642 13.824 11.8 13.667C11.943 13.526 12.119 13.297 12.277 13.113C12.435 12.929 12.487 12.797 12.593 12.587C12.698 12.376 12.645 12.192 12.566 12.034C12.487 11.876 11.882 10.399 11.895 9.873Z" fill="currentColor"/>
		</svg>

		<!-- Close 'X' Icon when open -->
		<svg class="aanur-wa-icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
			<line x1="18" y1="6" x2="6" y2="18"></line>
			<line x1="6" y1="6" x2="18" y2="18"></line>
		</svg>
	</button>

	<!-- WhatsApp Chat Card Box -->
	<div id="aanur-wa-card" class="aanur-wa-card" role="dialog" aria-labelledby="aanur-wa-agent-title" aria-hidden="true">
		
		<!-- Card Header -->
		<div class="aanur-wa-header">
			<div class="aanur-wa-avatar-wrap">
				<div class="aanur-wa-avatar">
					<!-- Studio Monogram Icon -->
					<svg width="18" height="18" viewBox="0 0 32 32" aria-hidden="true">
						<defs>
							<linearGradient id="ag-wa-head" x1="0" y1="1" x2="1" y2="0">
								<stop offset="0" stop-color="#635BFF"></stop>
								<stop offset="1" stop-color="#22D3EE"></stop>
							</linearGradient>
						</defs>
						<path d="M4 28 L16 4 L28 28" fill="none" stroke="url(#ag-wa-head)" stroke-width="3.8" stroke-linecap="round" stroke-linejoin="round"></path>
						<path d="M10 20 L22 20" stroke="url(#ag-wa-head)" stroke-width="3.8" stroke-linecap="round"></path>
					</svg>
					<span class="aanur-wa-status-online" title="<?php esc_attr_e( 'Online now', 'aanur' ); ?>"></span>
				</div>
				<div>
					<h4 id="aanur-wa-agent-title" class="aanur-wa-title"><?php echo esc_html( $wa_agent_name ); ?></h4>
					<p class="aanur-wa-status-text">
						<span class="aanur-wa-status-pulse"></span>
						<?php esc_html_e( 'Active now &middot; Replies in ~5m', 'aanur' ); ?>
					</p>
				</div>
			</div>
			<button type="button" class="aanur-wa-close-card" id="aanur-wa-close-card" aria-label="<?php esc_attr_e( 'Close chat', 'aanur' ); ?>">
				&times;
			</button>
		</div>

		<!-- Chat Conversation Body -->
		<div class="aanur-wa-body">
			
			<div class="aanur-wa-timestamp">
				<span><?php echo esc_html( date( 'M j, g:i a' ) ); ?></span>
			</div>

			<!-- Agent Message Bubble -->
			<div class="aanur-wa-msg-bubble">
				<p class="aanur-wa-msg-text">
					<?php esc_html_e( 'Hi there! 👋 Welcome to Aanur Studio. How can we help you with your UI/UX, Flutter mobile app, or modern web build today?', 'aanur' ); ?>
				</p>
				<span class="aanur-wa-msg-time"><?php echo esc_html( date( 'g:i a' ) ); ?> &bull; Aanur Team</span>
			</div>

			<!-- Quick Prompt Chips -->
			<div class="aanur-wa-prompts">
				<span class="aanur-wa-prompts-label"><?php esc_html_e( 'One-click quick inquiry:', 'aanur' ); ?></span>
				<div class="aanur-wa-chips-row">
					<button type="button" class="aanur-wa-chip" data-msg="<?php esc_attr_e( "Hi Aanur Studio! I would like to discuss a UI/UX Design sprint for our product.", 'aanur' ); ?>">
						🎨 UI/UX Design
					</button>
					<button type="button" class="aanur-wa-chip" data-msg="<?php esc_attr_e( "Hello! We are looking to build a production Flutter Mobile App.", 'aanur' ); ?>">
						📱 Flutter App
					</button>
					<button type="button" class="aanur-wa-chip" data-msg="<?php esc_attr_e( "Hi! We need a high-performance Web / WordPress platform built.", 'aanur' ); ?>">
						⚡ Web Platform
					</button>
					<button type="button" class="aanur-wa-chip" data-msg="<?php esc_attr_e( "Hi! Can we review Technical SEO & Speed optimization?", 'aanur' ); ?>">
						🚀 Technical SEO
					</button>
				</div>
			</div>

		</div>

		<!-- Card Footer (Input & Send) -->
		<form class="aanur-wa-footer" id="aanur-wa-form" action="#" method="get">
			<input type="text" id="aanur-wa-input" class="aanur-wa-input" placeholder="<?php esc_attr_e( 'Type your message...', 'aanur' ); ?>" aria-label="<?php esc_attr_e( 'Type your WhatsApp message', 'aanur' ); ?>" autocomplete="off" required>
			<button type="submit" class="aanur-wa-send-btn" aria-label="<?php esc_attr_e( 'Start WhatsApp chat', 'aanur' ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
					<line x1="22" y1="2" x2="11" y2="13"></line>
					<polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
				</svg>
			</button>
		</form>

	</div>
</div>
<?php endif; ?>

<?php
// Output Theme JSON-LD Structured Data
aanur_render_jsonld();
?>

<?php wp_footer(); ?>
</body>
</html>
