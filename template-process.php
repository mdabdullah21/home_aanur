<?php
/**
 * Template Name: Aanur Process & Methodology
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
					<p class="label" style="margin-bottom: 14px;"><?php esc_html_e( 'How We Work', 'aanur' ); ?></p>
					<h1 class="aanur-page-hero-title">
						<?php esc_html_e( 'Predictable delivery. No telephone games.', 'aanur' ); ?>
					</h1>
				</div>
				<div class="c4">
					<p class="aanur-page-hero-desc">
						<?php esc_html_e( 'Weekly video demos, a shared Notion roadmap, and direct Slack communication with the engineers building your software.', 'aanur' ); ?>
					</p>
				</div>
			</div>
		</div>
	</header>

	<!-- Process Highlights Bar -->
	<section class="wrap" style="margin-top: 50px;">
		<div class="aanur-process-metric-grid g12">
			<div class="c3 aanur-process-metric-card">
				<span class="aanur-cs-stat-num">Weekly</span>
				<span class="aanur-cs-stat-label"><?php esc_html_e( 'Recorded Demos', 'aanur' ); ?></span>
				<p class="aanur-cs-stat-desc"><?php esc_html_e( 'You see working software every week, not slides or promises.', 'aanur' ); ?></p>
			</div>
			<div class="c3 aanur-process-metric-card">
				<span class="aanur-cs-stat-num">Direct</span>
				<span class="aanur-cs-stat-label"><?php esc_html_e( 'Maker Access', 'aanur' ); ?></span>
				<p class="aanur-cs-stat-desc"><?php esc_html_e( 'Talk directly to product leads and developers on Slack.', 'aanur' ); ?></p>
			</div>
			<div class="c3 aanur-process-metric-card">
				<span class="aanur-cs-stat-num">100%</span>
				<span class="aanur-cs-stat-label"><?php esc_html_e( 'IP Ownership', 'aanur' ); ?></span>
				<p class="aanur-cs-stat-desc"><?php esc_html_e( 'Clean git repository and Figma assets transferred to you.', 'aanur' ); ?></p>
			</div>
			<div class="c3 aanur-process-metric-card">
				<span class="aanur-cs-stat-num">30 Days</span>
				<span class="aanur-cs-stat-label"><?php esc_html_e( 'Launch Warranty', 'aanur' ); ?></span>
				<p class="aanur-cs-stat-desc"><?php esc_html_e( 'Dedicated bug fixing and adjustments included post-launch.', 'aanur' ); ?></p>
			</div>
		</div>
	</section>

	<!-- Detailed 4-Step Process Section -->
	<section class="wrap aanur-process-detail-section" style="margin-top: 80px;">
		<div class="aanur-process-timeline">

			<!-- Step 01 -->
			<div class="aanur-process-timeline-item">
				<div class="g12">
					<div class="c4 aanur-timeline-meta">
						<span class="aanur-timeline-step-badge">Step 01</span>
						<span class="aanur-timeline-duration">1 &ndash; 2 Weeks</span>
						<h2 class="aanur-timeline-title"><?php esc_html_e( 'Discover &amp; Audit', 'aanur' ); ?></h2>
					</div>
					<div class="c8 aanur-timeline-body">
						<p class="aanur-timeline-lead">
							<?php esc_html_e( 'Before writing a line of code or designing a single component, we unpack your product goals, technical constraints, and user motivations.', 'aanur' ); ?>
						</p>
						<p>
							<?php esc_html_e( 'We audit your existing code or SEO profile, analyze competitor UX patterns, and synthesize technical requirements into a scoped, de-risked roadmap with fixed milestone estimates.', 'aanur' ); ?>
						</p>

						<div class="aanur-timeline-outcomes">
							<span class="label" style="color: var(--aanur-gradient-end);"><?php esc_html_e( 'What You Receive:', 'aanur' ); ?></span>
							<ul class="aanur-check-list" style="margin-top: 10px;">
								<li>Technical architecture &amp; feasibility assessment</li>
								<li>Information architecture diagram &amp; user journey flows</li>
								<li>Fixed scope milestone breakdown with transparent pricing</li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<!-- Step 02 -->
			<div class="aanur-process-timeline-item">
				<div class="g12">
					<div class="c4 aanur-timeline-meta">
						<span class="aanur-timeline-step-badge">Step 02</span>
						<span class="aanur-timeline-duration">2 &ndash; 4 Weeks</span>
						<h2 class="aanur-timeline-title"><?php esc_html_e( 'Design &amp; Prototype', 'aanur' ); ?></h2>
					</div>
					<div class="c8 aanur-timeline-body">
						<p class="aanur-timeline-lead">
							<?php esc_html_e( 'We translate user journeys into tangible, clickable Figma prototypes that feel like real software before engineering begins.', 'aanur' ); ?>
						</p>
						<p>
							<?php esc_html_e( 'We build an atomic design system with modular tokens for typography, semantic palettes, and spacing. Every interactive state (hover, active, disabled, loading) is thoroughly accounted for, and tested against WCAG 2.2 AA accessibility guidelines.', 'aanur' ); ?>
						</p>

						<div class="aanur-timeline-outcomes">
							<span class="label" style="color: var(--aanur-gradient-end);"><?php esc_html_e( 'What You Receive:', 'aanur' ); ?></span>
							<ul class="aanur-check-list" style="margin-top: 10px;">
								<li>Complete, clickable Figma prototypes for desktop and mobile</li>
								<li>Tokenized component library ready for developers</li>
								<li>Color contrast &amp; accessibility compliance documentation</li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<!-- Step 03 -->
			<div class="aanur-process-timeline-item">
				<div class="g12">
					<div class="c4 aanur-timeline-meta">
						<span class="aanur-timeline-step-badge">Step 03</span>
						<span class="aanur-timeline-duration">Agile Sprints</span>
						<h2 class="aanur-timeline-title"><?php esc_html_e( 'Build &amp; QA', 'aanur' ); ?></h2>
					</div>
					<div class="c8 aanur-timeline-body">
						<p class="aanur-timeline-lead">
							<?php esc_html_e( 'We engineer in iterative two-week sprints using modern WordPress, Webflow, or Flutter architectures with zero bloat.', 'aanur' ); ?>
						</p>
						<p>
							<?php esc_html_e( 'Every Friday, you receive a concise recorded video walkthrough demonstrating the working features committed that week, paired with a live staging link. You have full visibility into our git commits and staging servers.', 'aanur' ); ?>
						</p>

						<div class="aanur-timeline-outcomes">
							<span class="label" style="color: var(--aanur-gradient-end);"><?php esc_html_e( 'What You Receive:', 'aanur' ); ?></span>
							<ul class="aanur-check-list" style="margin-top: 10px;">
								<li>Live password-protected staging URL updated each sprint</li>
								<li>Weekly Loom video demo highlighting completed tickets</li>
								<li>Cross-browser QA and automated Core Web Vitals checks</li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<!-- Step 04 -->
			<div class="aanur-process-timeline-item">
				<div class="g12">
					<div class="c4 aanur-timeline-meta">
						<span class="aanur-timeline-step-badge">Step 04</span>
						<span class="aanur-timeline-duration">Launch &amp; Scale</span>
						<h2 class="aanur-timeline-title"><?php esc_html_e( 'Launch &amp; Grow', 'aanur' ); ?></h2>
					</div>
					<div class="c8 aanur-timeline-body">
						<p class="aanur-timeline-lead">
							<?php esc_html_e( 'Launching is a celebration, not a panic. We execute a rigorous 40-point pre-launch verification checklist.', 'aanur' ); ?>
						</p>
						<p>
							<?php esc_html_e( 'We configure production SSL certificates, 301 redirect mappings, Google Search Console sitemaps, and structured JSON-LD schema. Post-launch, our 30-day warranty ensures smooth operation while our retainer models power long-term growth.', 'aanur' ); ?>
						</p>

						<div class="aanur-timeline-outcomes">
							<span class="label" style="color: var(--aanur-gradient-end);"><?php esc_html_e( 'What You Receive:', 'aanur' ); ?></span>
							<ul class="aanur-check-list" style="margin-top: 10px;">
								<li>Zero-downtime production deployment &amp; DNS cutover</li>
								<li>Google Search Console verification &amp; schema audit</li>
								<li>30-day bug warranty &amp; full source code transfer</li>
							</ul>
						</div>
					</div>
				</div>
			</div>

		</div>
	</section>

	<!-- Collaboration Tools Section -->
	<section class="wrap aanur-tools-section" style="margin-top: 100px;">
		<div class="aanur-tech-box">
			<div class="g12" style="align-items: center; margin-bottom: 40px;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Our Collaboration Stack', 'aanur' ); ?></p>
					<h2 class="aanur-section-heading"><?php esc_html_e( 'Asynchronous by default, collaborative by design.', 'aanur' ); ?></h2>
				</div>
				<div class="c4">
					<p style="color: var(--aanur-muted); font-family: var(--aanur-font-body); font-size: 15px; margin: 0;">
						<?php esc_html_e( 'We eliminate unnecessary meetings with transparent async channels so you can focus on running your business.', 'aanur' ); ?>
					</p>
				</div>
			</div>

			<div class="g12 aanur-tech-grid">
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat">Slack / Discord</h3>
					<p style="font-size: 13px; color: var(--aanur-muted); margin: 6px 0 0;">
						<?php esc_html_e( 'Direct, real-time access to the designers and developers building your product.', 'aanur' ); ?>
					</p>
				</div>
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat">Notion Roadmap</h3>
					<p style="font-size: 13px; color: var(--aanur-muted); margin: 6px 0 0;">
						<?php esc_html_e( 'Live Kanban boards with clear ticket statuses, specs, and scheduled launch dates.', 'aanur' ); ?>
					</p>
				</div>
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat">Loom Demos</h3>
					<p style="font-size: 13px; color: var(--aanur-muted); margin: 6px 0 0;">
						<?php esc_html_e( '5-minute recorded video demos you and your stakeholders can watch on your own time.', 'aanur' ); ?>
					</p>
				</div>
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat">GitHub / GitLab</h3>
					<p style="font-size: 13px; color: var(--aanur-muted); margin: 6px 0 0;">
						<?php esc_html_e( 'Clean git repositories with detailed commit messages, pull requests, and CI/CD pipelines.', 'aanur' ); ?>
					</p>
				</div>
			</div>
		</div>
	</section>

	<!-- Process FAQ -->
	<section class="wrap aanur-services-faq-section" style="margin-top: 100px;">
		<div class="g12">
			<div class="c5">
				<p class="label"><?php esc_html_e( 'Process FAQ', 'aanur' ); ?></p>
				<h2 class="aanur-section-heading"><?php esc_html_e( 'How engagements work in practice.', 'aanur' ); ?></h2>
				<p style="color: var(--aanur-muted); font-family: var(--aanur-font-body); font-size: 15px; margin-top: 16px;">
					<?php esc_html_e( 'Have a specific question about sprint cadence or payment schedules? Explore our common inquiries.', 'aanur' ); ?>
				</p>
			</div>

			<div class="c7 aanur-faq-accordion">
				<details open>
					<summary><?php esc_html_e( 'What if our requirements evolve mid-project?', 'aanur' ); ?></summary>
					<p><?php esc_html_e( 'Software evolves as you learn from users. We manage scope changes dynamically: if a new priority arises, we swap out an equivalent low-priority ticket in the current sprint or queue it for the next phase, keeping your budget and deadline intact.', 'aanur' ); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e( 'How do time zone differences work?', 'aanur' ); ?></summary>
					<p><?php esc_html_e( 'We have established scheduled overlap hours with clients across North America (EST/PST), Europe (GMT/CET), and Asia-Pacific (AEST). Async video updates and structured Notion boards keep progress moving 24 hours a day.', 'aanur' ); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e( 'Who will be my primary point of contact?', 'aanur' ); ?></summary>
					<p><?php esc_html_e( 'You work directly with our Founder and Product Lead, Md. Khairul Islam, alongside the senior engineers building your project. You never get passed down to a junior account manager.', 'aanur' ); ?></p>
				</details>
			</div>
		</div>
	</section>

	<!-- Bottom Discovery CTA -->
	<section class="wrap aanur-bottom-cta" style="margin-top: 120px;">
		<div class="aanur-bottom-cta-box">
			<div class="g12" style="align-items: center;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Next Steps', 'aanur' ); ?></p>
					<h2 class="aanur-bottom-cta-title">
						<?php esc_html_e( 'Ready to experience a modern development process?', 'aanur' ); ?>
					</h2>
					<p class="aanur-bottom-cta-text">
						<?php esc_html_e( 'Book a discovery conversation. We will walk through your roadmap and show you exactly what the first sprint looks like.', 'aanur' ); ?>
					</p>
				</div>
				<div class="c4 aanur-bottom-cta-action">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn">
						<?php esc_html_e( 'Book a discovery call', 'aanur' ); ?> &rarr;
					</a>
				</div>
			</div>
		</div>
	</section>
</div>

<?php
}

get_footer();
