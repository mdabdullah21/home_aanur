<?php
/**
 * Template Name: Aanur Pricing & Engagement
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
					<p class="label" style="margin-bottom: 14px;"><?php esc_html_e( 'Engagement Models', 'aanur' ); ?></p>
					<h1 class="aanur-page-hero-title">
						<?php esc_html_e( 'Transparent investment. Zero hidden fees.', 'aanur' ); ?>
					</h1>
				</div>
				<div class="c4">
					<p class="aanur-page-hero-desc">
						<?php esc_html_e( 'Fixed-scope pricing for defined project builds, and predictable monthly retainers for scaling teams. Rates in USD.', 'aanur' ); ?>
					</p>
				</div>
			</div>
		</div>
	</header>

	<!-- Tiered Pricing Cards -->
	<section class="wrap aanur-pricing-section" style="margin-top: 60px;">
		<div class="g12 aanur-pricing-grid">

			<!-- Plan 1: Sprint -->
			<div class="c4 aanur-price-card">
				<div class="aanur-price-header">
					<span class="aanur-price-badge"><?php esc_html_e( 'Fast Impact', 'aanur' ); ?></span>
					<h2 class="aanur-price-title"><?php esc_html_e( 'Sprint', 'aanur' ); ?></h2>
					<p class="aanur-price-subtitle"><?php esc_html_e( 'A focused 2–4 week engagement for audits, prototypes, or CWV fixes.', 'aanur' ); ?></p>
				</div>

				<div class="aanur-price-amount-box">
					<span class="aanur-price-val">$4,500 &ndash; $7,500</span>
					<span class="aanur-price-period"><?php esc_html_e( 'per sprint / fixed scope', 'aanur' ); ?></span>
				</div>

				<div class="aanur-price-features">
					<p class="label" style="color: var(--aanur-cream); margin-bottom: 12px;"><?php esc_html_e( 'What is included:', 'aanur' ); ?></p>
					<ul class="aanur-price-list">
						<li>Deep UI/UX or Technical SEO audit</li>
						<li>Interactive Figma prototype or CWV overhaul</li>
						<li>Prioritized backlog &amp; technical specification</li>
						<li>One complete round of revisions</li>
						<li>Direct Slack communication with product lead</li>
					</ul>
				</div>

				<div class="aanur-price-action">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline" style="width: 100%; text-align: center;">
						<?php esc_html_e( 'Book a sprint', 'aanur' ); ?> &rarr;
					</a>
				</div>
			</div>

			<!-- Plan 2: Product Build (Featured) -->
			<div class="c4 aanur-price-card is-featured">
				<div class="aanur-featured-ribbon"><?php esc_html_e( 'Most Popular', 'aanur' ); ?></div>
				<div class="aanur-price-header">
					<span class="aanur-price-badge" style="background: rgba(232, 70, 26, 0.12); color: #C2410C; border-color: rgba(232, 70, 26, 0.35);"><?php esc_html_e( 'End-to-End', 'aanur' ); ?></span>
					<h2 class="aanur-price-title"><?php esc_html_e( 'Product Build', 'aanur' ); ?></h2>
					<p class="aanur-price-subtitle"><?php esc_html_e( 'Complete research, design system, engineering & SEO launch.', 'aanur' ); ?></p>
				</div>

				<div class="aanur-price-amount-box">
					<span class="aanur-price-val">$12,000 &ndash; $28,000</span>
					<span class="aanur-price-period"><?php esc_html_e( 'per project / milestone based', 'aanur' ); ?></span>
				</div>

				<div class="aanur-price-features">
					<p class="label" style="color: var(--aanur-cream); margin-bottom: 12px;"><?php esc_html_e( 'What is included:', 'aanur' ); ?></p>
					<ul class="aanur-price-list">
						<li>Research-led UI/UX &amp; Figma design system</li>
						<li>Custom WordPress or Flutter iOS/Android app</li>
						<li>Sub-1.8s LCP &amp; WCAG 2.2 AA accessibility</li>
						<li>JSON-LD structured schema &amp; SEO launch setup</li>
						<li>Weekly recorded Loom demos &amp; live staging URL</li>
						<li>30-day post-launch warranty &amp; bug fixes</li>
						<li>100% intellectual property &amp; source code transfer</li>
					</ul>
				</div>

				<div class="aanur-price-action">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn" style="width: 100%; text-align: center;">
						<?php esc_html_e( 'Start a project build', 'aanur' ); ?> &rarr;
					</a>
				</div>
			</div>

			<!-- Plan 3: Retainer -->
			<div class="c4 aanur-price-card">
				<div class="aanur-price-header">
					<span class="aanur-price-badge"><?php esc_html_e( 'Dedicated Team', 'aanur' ); ?></span>
					<h2 class="aanur-price-title"><?php esc_html_e( 'Retainer', 'aanur' ); ?></h2>
					<p class="aanur-price-subtitle"><?php esc_html_e( 'An embedded senior team for continuous iteration and growth.', 'aanur' ); ?></p>
				</div>

				<div class="aanur-price-amount-box">
					<span class="aanur-price-val">$6,000 &ndash; $12,000</span>
					<span class="aanur-price-period"><?php esc_html_e( 'per month / quarterly cadence', 'aanur' ); ?></span>
				</div>

				<div class="aanur-price-features">
					<p class="label" style="color: var(--aanur-cream); margin-bottom: 12px;"><?php esc_html_e( 'What is included:', 'aanur' ); ?></p>
					<ul class="aanur-price-list">
						<li>Monthly sprint planning &amp; roadmap execution</li>
						<li>Continuous feature development &amp; design iteration</li>
						<li>Ongoing Technical SEO &amp; Core Web Vitals telemetry</li>
						<li>Guaranteed priority SLA &amp; dedicated Slack channel</li>
						<li>Monthly revenue and performance attribution reports</li>
						<li>Flexible unused sprint hour roll-over</li>
					</ul>
				</div>

				<div class="aanur-price-action">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline" style="width: 100%; text-align: center;">
						<?php esc_html_e( 'Inquire about retainers', 'aanur' ); ?> &rarr;
					</a>
				</div>
			</div>

		</div>
	</section>

	<!-- Full Feature Comparison Table -->
	<section class="wrap aanur-comparison-section" style="margin-top: 100px;">
		<div class="aanur-tech-box">
			<div class="g12" style="align-items: center; margin-bottom: 36px;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Feature Breakdown', 'aanur' ); ?></p>
					<h2 class="aanur-section-heading"><?php esc_html_e( 'Compare engagement capabilities.', 'aanur' ); ?></h2>
				</div>
				<div class="c4">
					<p style="color: var(--aanur-muted); font-size: 14px; margin: 0;">
						<?php esc_html_e( 'All engagements include senior leadership attention and complete source asset ownership.', 'aanur' ); ?>
					</p>
				</div>
			</div>

			<div class="aanur-table-wrapper" style="overflow-x: auto;">
				<table class="aanur-compare-table">
					<thead>
						<tr>
							<th style="width: 40%; text-align: left;"><?php esc_html_e( 'Capability / Deliverable', 'aanur' ); ?></th>
							<th style="width: 20%; text-align: center;"><?php esc_html_e( 'Sprint', 'aanur' ); ?></th>
							<th style="width: 20%; text-align: center; color: var(--aanur-gradient-end);"><?php esc_html_e( 'Product Build', 'aanur' ); ?></th>
							<th style="width: 20%; text-align: center;"><?php esc_html_e( 'Retainer', 'aanur' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Discovery Workshop &amp; Technical PRD</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
						</tr>
						<tr>
							<td>Figma Design System with Tokens</td>
							<td class="text-center">&mdash;</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
						</tr>
						<tr>
							<td>Clickable High-Fidelity Prototype</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
						</tr>
						<tr>
							<td>Production Code (WordPress or Flutter)</td>
							<td class="text-center">Partial / Fixes</td>
							<td class="text-center">&#10003; Full Build</td>
							<td class="text-center">&#10003; Continuous</td>
						</tr>
						<tr>
							<td>Core Web Vitals &lt; 1.8s Guarantee</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
						</tr>
						<tr>
							<td>WCAG 2.2 AA Accessibility Compliance</td>
							<td class="text-center">Audit Only</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
						</tr>
						<tr>
							<td>Schema.org JSON-LD Architecture</td>
							<td class="text-center">Optional</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
						</tr>
						<tr>
							<td>Weekly Recorded Loom Demos</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
						</tr>
						<tr>
							<td>Direct Slack Channel Access</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003; Priority</td>
						</tr>
						<tr>
							<td>Post-Launch Warranty</td>
							<td class="text-center">14 Days</td>
							<td class="text-center">30 Days</td>
							<td class="text-center">Ongoing</td>
						</tr>
						<tr>
							<td>100% IP &amp; Git Code Ownership</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
							<td class="text-center">&#10003;</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>

	<!-- Pricing FAQ -->
	<section class="wrap aanur-services-faq-section" style="margin-top: 100px;">
		<div class="g12">
			<div class="c5">
				<p class="label"><?php esc_html_e( 'Pricing FAQ', 'aanur' ); ?></p>
				<h2 class="aanur-section-heading"><?php esc_html_e( 'Billing &amp; contract details.', 'aanur' ); ?></h2>
				<p style="color: var(--aanur-muted); font-size: 15px; margin-top: 16px;">
					<?php esc_html_e( 'Simple, clear agreements with no lock-in. Have questions regarding international invoicing?', 'aanur' ); ?>
				</p>
			</div>

			<div class="c7 aanur-faq-accordion">
				<details open>
					<summary><?php esc_html_e( 'What currency and payment methods do you accept?', 'aanur' ); ?></summary>
					<p><?php esc_html_e( 'All our contracts and invoices are denominated in United States Dollars (USD). We support standard international wire transfers (ACH, SWIFT), Wise, and credit card payments via Stripe.', 'aanur' ); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e( 'How are payment milestones structured?', 'aanur' ); ?></summary>
					<p><?php esc_html_e( 'For fixed-scope builds, engagements typically follow a 50% deposit upon kickoff and 50% upon final delivery and acceptance. For larger builds, we break payments into 3 milestone disbursements tied directly to tangible demo deliveries.', 'aanur' ); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e( 'Are there long-term contracts for the Retainer tier?', 'aanur' ); ?></summary>
					<p><?php esc_html_e( 'No. Our monthly retainers are structured on a flexible 30-day rolling agreement after an initial 3-month trial cadence. You can pause or cancel at any time with 30 days notice.', 'aanur' ); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e( 'Do you charge extra for source files or Figma assets?', 'aanur' ); ?></summary>
					<p><?php esc_html_e( 'Never. You own 100% of all intellectual property, design tokens, Figma libraries, and source code upon invoice settlement. There are no proprietary lock-ins.', 'aanur' ); ?></p>
				</details>
			</div>
		</div>
	</section>

	<!-- Bottom Discovery CTA -->
	<section class="wrap aanur-bottom-cta" style="margin-top: 120px;">
		<div class="aanur-bottom-cta-box">
			<div class="g12" style="align-items: center;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Custom Scope', 'aanur' ); ?></p>
					<h2 class="aanur-bottom-cta-title">
						<?php esc_html_e( 'Need a custom scoping proposal?', 'aanur' ); ?>
					</h2>
					<p class="aanur-bottom-cta-text">
						<?php esc_html_e( 'Tell us about your project specifics. We will provide a tailored milestone roadmap and exact estimate within 24 hours.', 'aanur' ); ?>
					</p>
				</div>
				<div class="c4 aanur-bottom-cta-action">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn">
						<?php esc_html_e( 'Request a proposal', 'aanur' ); ?> &rarr;
					</a>
				</div>
			</div>
		</div>
	</section>
</div>

<?php
}

get_footer();
