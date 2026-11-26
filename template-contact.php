<?php
/**
 * Template Name: Aanur Contact & Project Brief
 * Template Post Type: page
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
?>

<div class="aanur-page-shell">
	<!-- Hero Header -->
	<header class="aanur-page-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>
			<div class="g12" style="align-items: end; margin-top: 16px;">
				<div class="c8">
					<p class="label" style="margin-bottom: 14px;"><?php esc_html_e( 'Project Inquiry', 'aanur' ); ?></p>
					<h1 class="aanur-page-hero-title">
						<?php esc_html_e( 'Let’s build what’s next.', 'aanur' ); ?>
					</h1>
				</div>
				<div class="c4">
					<p class="aanur-page-hero-desc">
						<?php esc_html_e( 'Tell us about your product goals, timeline, and tech stack. We reply within one business day with clear next steps and scheduled call slots.', 'aanur' ); ?>
					</p>
				</div>
			</div>
		</div>
	</header>

	<!-- Contact Layout Grid -->
	<section class="wrap aanur-contact-page-section" style="margin-top: 60px;">
		<div class="g12">

			<!-- Left Column: Studio Information & Assurances -->
			<div class="c5 aanur-contact-info-col">
				<div class="aanur-contact-direct-card">
					<div class="aanur-availability-badge">
						<span class="aanur-pulse-dot"></span>
						<span><?php esc_html_e( 'Currently accepting new projects for Q1/Q2', 'aanur' ); ?></span>
					</div>

					<h2 style="font-size: 26px; font-weight: 600; color: var(--aanur-cream); margin: 24px 0 16px; letter-spacing: -0.02em;">
						<?php esc_html_e( 'Direct studio channels', 'aanur' ); ?>
					</h2>
					<p style="color: var(--aanur-muted); font-size: 15px; line-height: 1.6; margin-bottom: 28px;">
						<?php esc_html_e( 'Prefer direct email or have an NDA to sign before sharing proprietary specifications? Drop us a line directly:', 'aanur' ); ?>
					</p>

					<div class="aanur-contact-meta-list">
						<div class="aanur-contact-meta-item">
							<span class="label"><?php esc_html_e( 'General & Project Inquiries', 'aanur' ); ?></span>
							<a href="mailto:hello@aanur.com" class="aanur-contact-link">hello@aanur.com</a>
						</div>
						<div class="aanur-contact-meta-item">
							<span class="label"><?php esc_html_e( 'Studio Location', 'aanur' ); ?></span>
							<span class="aanur-contact-text">Dhaka, Bangladesh &middot; Serving clients globally</span>
						</div>
						<div class="aanur-contact-meta-item">
							<span class="label"><?php esc_html_e( 'Scheduled Overlap Hours', 'aanur' ); ?></span>
							<span class="aanur-contact-text">US (EST/PST) &middot; UK (GMT) &middot; EU (CET) &middot; Australia (AEST)</span>
						</div>
					</div>

					<!-- Social Profiles -->
					<div style="margin-top: 36px; padding-top: 24px; border-top: 1px solid var(--aanur-hairline);">
						<p class="label" style="margin-bottom: 12px;"><?php esc_html_e( 'Follow Aanur Studio', 'aanur' ); ?></p>
						<div class="aanur-social-links" style="display: flex; gap: 16px; flex-wrap: wrap;">
							<a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="link">LinkedIn &rarr;</a>
							<a href="https://clutch.co" target="_blank" rel="noopener noreferrer" class="link">Clutch &rarr;</a>
							<a href="https://dribbble.com" target="_blank" rel="noopener noreferrer" class="link">Dribbble &rarr;</a>
							<a href="https://github.com" target="_blank" rel="noopener noreferrer" class="link">GitHub &rarr;</a>
						</div>
					</div>
				</div>

				<!-- What Happens Next Box -->
				<div class="aanur-process-steps-card" style="margin-top: 32px;">
					<h3 style="font-size: 18px; font-weight: 600; color: var(--aanur-cream); margin: 0 0 16px;">
						<?php esc_html_e( 'What happens after you reach out?', 'aanur' ); ?>
					</h3>
					<div class="aanur-mini-steps">
						<div class="aanur-mini-step">
							<span class="aanur-step-num-pill">1</span>
							<div>
								<strong><?php esc_html_e( 'Review within 24 Hours', 'aanur' ); ?></strong>
								<p><?php esc_html_e( 'Our product lead evaluates your project brief and tech stack compatibility.', 'aanur' ); ?></p>
							</div>
						</div>
						<div class="aanur-mini-step">
							<span class="aanur-step-num-pill">2</span>
							<div>
								<strong><?php esc_html_e( 'Discovery Conversation', 'aanur' ); ?></strong>
								<p><?php esc_html_e( 'A 30-minute technical session to align on roadmap, scope, and target outcomes.', 'aanur' ); ?></p>
							</div>
						</div>
						<div class="aanur-mini-step">
							<span class="aanur-step-num-pill">3</span>
							<div>
								<strong><?php esc_html_e( 'Fixed Proposal & Kickoff', 'aanur' ); ?></strong>
								<p><?php esc_html_e( 'You receive a detailed milestone proposal with transparent sprint dates and pricing.', 'aanur' ); ?></p>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Right Column: Interactive Brief Form -->
			<div class="c7 aanur-contact-form-col">
				<div class="aanur-form-card">
					<h2 style="font-size: 24px; font-weight: 600; color: var(--aanur-cream); margin: 0 0 8px; letter-spacing: -0.02em;">
						<?php esc_html_e( 'Project Brief & Scoping Form', 'aanur' ); ?>
					</h2>
					<p style="color: var(--aanur-muted); font-size: 14px; margin: 0 0 32px;">
						<?php esc_html_e( 'Fill out the form below. The more context you provide, the faster we can deliver an accurate estimate.', 'aanur' ); ?>
					</p>

					<form class="aanur-ajax-contact-form" method="post" action="#">
						
						<!-- Service Selector Checkboxes -->
						<div class="aanur-form-group">
							<label class="label" style="display: block; margin-bottom: 12px; color: var(--aanur-cream);">
								<?php esc_html_e( 'Services Needed (Select all that apply)', 'aanur' ); ?>
							</label>
							<div class="aanur-service-checkbox-grid">
								<label class="aanur-check-chip">
									<input type="checkbox" name="services[]" value="Product & UI/UX Design">
									<span>Product &amp; UI/UX</span>
								</label>
								<label class="aanur-check-chip">
									<input type="checkbox" name="services[]" value="WordPress Website">
									<span>WordPress Website</span>
								</label>
								<label class="aanur-check-chip">
									<input type="checkbox" name="services[]" value="Flutter Mobile App">
									<span>Flutter Mobile App</span>
								</label>
								<label class="aanur-check-chip">
									<input type="checkbox" name="services[]" value="Custom WordPress Plugin">
									<span>WordPress Plugin</span>
								</label>
								<label class="aanur-check-chip">
									<input type="checkbox" name="services[]" value="Technical SEO & CWV">
									<span>Technical SEO</span>
								</label>
								<label class="aanur-check-chip">
									<input type="checkbox" name="services[]" value="Dedicated Monthly Retainer">
									<span>Monthly Retainer</span>
								</label>
							</div>
						</div>

						<!-- Budget Selector Radio Pills -->
						<div class="aanur-form-group" style="margin-top: 28px;">
							<label class="label" style="display: block; margin-bottom: 12px; color: var(--aanur-cream);">
								<?php esc_html_e( 'Estimated Project Budget (USD)', 'aanur' ); ?>
							</label>
							<div class="aanur-budget-pill-grid">
								<label class="aanur-radio-chip">
									<input type="radio" name="budget" value="$4,500 – $7,500 (Sprint)">
									<span>$4.5k &ndash; $7.5k</span>
								</label>
								<label class="aanur-radio-chip">
									<input type="radio" name="budget" value="$7,500 – $15,000" checked>
									<span>$7.5k &ndash; $15k</span>
								</label>
								<label class="aanur-radio-chip">
									<input type="radio" name="budget" value="$15,000 – $30,000">
									<span>$15k &ndash; $30k</span>
								</label>
								<label class="aanur-radio-chip">
									<input type="radio" name="budget" value="$30,000+">
									<span>$30k+</span>
								</label>
							</div>
						</div>

						<!-- Contact Details Fields -->
						<div class="g12" style="margin-top: 28px;">
							<div class="c6 aanur-field-wrap">
								<label for="contact-name" class="label"><?php esc_html_e( 'Your Name *', 'aanur' ); ?></label>
								<input type="text" id="contact-name" name="name" required placeholder="e.g. Sarah Connor" class="aanur-input">
							</div>
							<div class="c6 aanur-field-wrap">
								<label for="contact-email" class="label"><?php esc_html_e( 'Work Email *', 'aanur' ); ?></label>
								<input type="email" id="contact-email" name="email" required placeholder="sarah@company.com" class="aanur-input">
							</div>
						</div>

						<div class="g12" style="margin-top: 20px;">
							<div class="c6 aanur-field-wrap">
								<label for="contact-company" class="label"><?php esc_html_e( 'Company / Startup Name', 'aanur' ); ?></label>
								<input type="text" id="contact-company" name="company" placeholder="e.g. Acme Labs Inc." class="aanur-input">
							</div>
							<div class="c6 aanur-field-wrap">
								<label for="contact-website" class="label"><?php esc_html_e( 'Current Website / Pitch Deck URL', 'aanur' ); ?></label>
								<input type="url" id="contact-website" name="website" placeholder="https://" class="aanur-input">
							</div>
						</div>

						<!-- Project Description -->
						<div class="aanur-field-wrap" style="margin-top: 20px;">
							<label for="contact-description" class="label"><?php esc_html_e( 'Project Overview & Key Goals *', 'aanur' ); ?></label>
							<textarea id="contact-description" name="description" rows="5" required 
							          placeholder="<?php esc_attr_e( 'Tell us what you are building, existing challenges, target timeline, and who your users are...', 'aanur' ); ?>" 
							          class="aanur-textarea"></textarea>
						</div>

						<!-- Response Message Container -->
						<div class="aanur-form-response" style="display: none;"></div>

						<!-- Submit Button -->
						<div style="margin-top: 28px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
							<button type="submit" class="btn" style="padding: 16px 36px; font-size: 16px;">
								<?php esc_html_e( 'Send Project Inquiry', 'aanur' ); ?> &rarr;
							</button>
							<span style="font-size: 13px; color: var(--aanur-muted);">
								<?php esc_html_e( 'We reply within 1 business day &middot; NDA on request', 'aanur' ); ?>
							</span>
						</div>

					</form>
				</div>
			</div>

		</div>
	</section>
</div>

<?php
}

get_footer();
