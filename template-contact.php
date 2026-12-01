<?php
/**
 * Template Name: Aanur Contact & Project Brief
 * Template Post Type: page
 *
 * Senior Editorial Light contact page with interactive Budget/Service chips,
 * direct WhatsApp & Email channels, and 24-hour discovery onboarding steps.
 *
 * @package Aanur
 */

get_header();

if ( class_exists( '\Elementor\Plugin' ) && ( \Elementor\Plugin::$instance->preview->is_preview_mode() || \Elementor\Plugin::$instance->db->is_built_with_elementor( get_the_ID() ) ) ) {
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
} else {
	$wa_number = get_theme_mod( 'aanur_whatsapp_number', '+1 (555) 019-2834' );
	$wa_digits = preg_replace( '/[^0-9]/', '', $wa_number ) ?: '15550192834';
?>

<main id="primary" class="aanur-light-main">

	<!-- 1. Editorial Contact Hero -->
	<header class="aanur-sub-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>

			<div class="aanur-sub-hero-top">
				<div style="flex: 2 1 480px;">
					<span class="aanur-sub-eyebrow">
						<span class="aanur-sub-eyebrow-dot"></span>
						<?php esc_html_e( 'Currently booking new sprints', 'aanur' ); ?>
					</span>
					<h1 class="aanur-sub-hero-title">
						<?php esc_html_e( 'Let’s build what’s next', 'aanur' ); ?><span style="color: #B8340A;">.</span>
					</h1>
				</div>

				<div class="aanur-sub-hero-rail">
					<p class="aanur-sub-lead">
						<?php esc_html_e( 'Share your goals, timeline, and current stack. Our product lead reviews every inquiry personally and replies within one business day.', 'aanur' ); ?>
					</p>
				</div>
			</div>
		</div>
	</header>

	<!-- 2. Split Editorial Contact Layout -->
	<section class="wrap" style="margin-top: 64px; margin-bottom: 64px;" aria-label="<?php esc_attr_e( 'Project Inquiry Form', 'aanur' ); ?>">
		<div style="display: flex; gap: 48px; flex-wrap: wrap; align-items: start;">

			<!-- Left Column: Direct Studio Info & What Happens Next -->
			<div style="flex: 1 1 340px; display: grid; gap: 24px;">
				<div class="aanur-light-card">
					<span style="font-size: 14px; font-weight: 600; color: #B8340A; display: block; margin-bottom: 10px;"><?php esc_html_e( 'Direct Studio Channels', 'aanur' ); ?></span>
					<h2 class="d" style="margin: 0 0 12px; font-size: 24px; font-weight: 700; color: #0B0D12;">
						<?php esc_html_e( 'Reach our leads directly', 'aanur' ); ?>
					</h2>
					<p style="margin: 0 0 24px; font-size: 15px; color: #4A4F5C; line-height: 1.6;">
						<?php esc_html_e( 'Prefer email or need an NDA signed before sharing product specs? Connect directly below.', 'aanur' ); ?>
					</p>

					<div style="display: grid; gap: 18px;">
						<div style="padding-bottom: 14px; border-bottom: 1px solid #E4E3DE;">
							<span style="font-size: 14px; color: #4A4F5C; display: block;"><?php esc_html_e( 'Email', 'aanur' ); ?></span>
							<a href="mailto:hello@aanur.com" class="aanur-light-inline-link" style="font-size: 19px; font-weight: 700; color: #0B0D12; display: inline-flex; min-height: 44px; align-items: center;">
								hello@aanur.com
							</a>
						</div>
						<div style="padding-bottom: 14px; border-bottom: 1px solid #E4E3DE;">
							<span style="font-size: 14px; color: #4A4F5C; display: block;"><?php esc_html_e( 'WhatsApp Live Desk', 'aanur' ); ?></span>
							<a href="<?php echo esc_url( 'https://wa.me/' . $wa_digits ); ?>" target="_blank" rel="noopener noreferrer" style="font-size: 17px; font-weight: 600; color: #B8340A; display: inline-flex; min-height: 44px; align-items: center; text-decoration: none;">
								<?php echo esc_html( $wa_number ); ?> &#8599;
							</a>
						</div>
						<div>
							<span style="font-size: 14px; color: #4A4F5C; display: block;"><?php esc_html_e( 'Client Portal &amp; Order Desk', 'aanur' ); ?></span>
							<a href="<?php echo esc_url( get_theme_mod( 'aanur_portal_url', 'https://portal.aanur.com' ) ); ?>" target="_blank" rel="noopener noreferrer" style="font-size: 16px; font-weight: 600; color: #0B0D12; display: inline-flex; min-height: 44px; align-items: center; text-decoration: none;">
								portal.aanur.com &#8599;
							</a>
						</div>
						<div>
							<span style="font-size: 14px; color: #4A4F5C; display: block;"><?php esc_html_e( 'Overlap Hours', 'aanur' ); ?></span>
							<strong style="font-size: 15px; color: #0B0D12;"><?php esc_html_e( 'US (EST/PST) · UK (GMT) · EU (CET) · AEST', 'aanur' ); ?></strong>
						</div>
					</div>
				</div>

				<div class="aanur-dark-band" style="padding: 28px;">
					<span style="font-size: 14px; font-weight: 600; color: #D94312; display: block; margin-bottom: 12px;"><?php esc_html_e( 'What happens next', 'aanur' ); ?></span>
					<div style="display: grid; gap: 16px;">
						<div>
							<strong style="color: #F4F3EF; display: block; font-size: 15px;">01. <?php esc_html_e( 'Brief review (< 24h)', 'aanur' ); ?></strong>
							<span style="color: #AEB7C8; font-size: 14px;"><?php esc_html_e( 'Our product lead reviews goals, stack, and target timeline.', 'aanur' ); ?></span>
						</div>
						<div>
							<strong style="color: #F4F3EF; display: block; font-size: 15px;">02. <?php esc_html_e( '30-minute discovery call', 'aanur' ); ?></strong>
							<span style="color: #AEB7C8; font-size: 14px;"><?php esc_html_e( 'Focused technical conversation with concrete trade-offs.', 'aanur' ); ?></span>
						</div>
						<div>
							<strong style="color: #F4F3EF; display: block; font-size: 15px;">03. <?php esc_html_e( 'Fixed proposal &amp; kickoff', 'aanur' ); ?></strong>
							<span style="color: #AEB7C8; font-size: 14px;"><?php esc_html_e( 'Clear sprint milestones, team roster, and kickoff date.', 'aanur' ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<!-- Right Column: Light Home Interactive Inquiry Form -->
			<div class="aanur-light-card" style="flex: 1.4 1 440px;">
				<h2 class="d" style="margin: 0 0 8px; font-size: 26px; font-weight: 700; color: #0B0D12;">
					<?php esc_html_e( 'Project brief &amp; scoping', 'aanur' ); ?>
				</h2>
				<p style="margin: 0 0 28px; font-size: 15px; color: #4A4F5C;">
					<?php esc_html_e( 'Select your disciplines and budget range below — no long sales qualification steps.', 'aanur' ); ?>
				</p>

				<form id="aanur-light-contact-form" style="display: flex; flex-direction: column; gap: 20px;">
					<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
						<label class="lbl" for="inquiry-name">
							<?php esc_html_e( 'Name *', 'aanur' ); ?>
							<input class="in" type="text" id="inquiry-name" name="name" required placeholder="<?php esc_attr_e( 'Your name', 'aanur' ); ?>">
						</label>
						<label class="lbl" for="inquiry-email">
							<?php esc_html_e( 'Work email *', 'aanur' ); ?>
							<input class="in" type="email" id="inquiry-email" name="email" required placeholder="<?php esc_attr_e( 'you@company.com', 'aanur' ); ?>">
						</label>
					</div>

					<label class="lbl" for="inquiry-company">
						<?php esc_html_e( 'Company / URL', 'aanur' ); ?>
						<input class="in" type="text" id="inquiry-company" name="company" placeholder="<?php esc_attr_e( 'Company name or live URL', 'aanur' ); ?>">
					</label>

					<div class="lbl" role="group" aria-label="<?php esc_attr_e( 'Budget (USD)', 'aanur' ); ?>">
						<?php esc_html_e( 'Budget (USD)', 'aanur' ); ?>
						<input type="hidden" id="selected-budget" name="budget" value="$5k – $15k">
						<div style="display: flex; gap: 8px; flex-wrap: wrap;">
							<button type="button" class="chip aanur-budget-chip" data-value="Under $5k">Under $5k</button>
							<button type="button" class="chip aanur-budget-chip is-active" data-value="$5k – $15k">$5k – $15k</button>
							<button type="button" class="chip aanur-budget-chip" data-value="$15k – $40k">$15k – $40k</button>
							<button type="button" class="chip aanur-budget-chip" data-value="$40k+">$40k+</button>
						</div>
					</div>

					<div class="lbl" role="group" aria-label="<?php esc_attr_e( 'What do you need?', 'aanur' ); ?>">
						<?php esc_html_e( 'What do you need?', 'aanur' ); ?>
						<div style="display: flex; gap: 8px; flex-wrap: wrap;">
							<button type="button" class="chip aanur-service-chip" data-value="UI/UX design">UI/UX design</button>
							<button type="button" class="chip aanur-service-chip" data-value="WordPress website">WordPress website</button>
							<button type="button" class="chip aanur-service-chip" data-value="Flutter app">Flutter app</button>
							<button type="button" class="chip aanur-service-chip" data-value="Technical SEO">Technical SEO</button>
							<button type="button" class="chip aanur-service-chip" data-value="Monthly retainer">Monthly retainer</button>
						</div>
					</div>

					<label class="lbl" for="inquiry-message">
						<?php esc_html_e( 'About the project', 'aanur' ); ?>
						<textarea class="in" id="inquiry-message" name="message" rows="4" placeholder="<?php esc_attr_e( 'Share your goals, launch timeline, and what is blocking progress today...', 'aanur' ); ?>"></textarea>
					</label>

					<button type="submit" class="aanur-btn-primary-light" style="align-self: flex-start; min-height: 48px; padding: 14px 28px;">
						<?php esc_html_e( 'Send enquiry →', 'aanur' ); ?>
					</button>

					<div id="aanur-contact-response" role="status" aria-live="polite" style="margin-top: 6px; font-size: 14px; font-weight: 500; display: none;"></div>
				</form>
			</div>

		</div>
	</section>

	<?php aanur_render_related_disciplines(); ?>

</main>

<?php
}

get_footer();
