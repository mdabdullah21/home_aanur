<?php
/**
 * Template Name: Aanur Case Study Single
 * Template Post Type: page, post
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

<article class="aanur-case-study-single">
	<!-- Hero Header -->
	<header class="aanur-cs-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>
			
			<div class="aanur-cs-hero-grid g12" style="margin-top: 24px; align-items: end;">
				<div class="c8">
					<div class="aanur-cs-pills" style="margin-bottom: 16px;">
						<span class="tag" style="background: rgba(232, 70, 26, 0.12); border-color: rgba(232, 70, 26, 0.35); color: #C2410C;">Fintech &amp; Treasury</span>
						<span class="tag">Product Design</span>
						<span class="tag">Design System</span>
					</div>
					<h1 class="aanur-cs-hero-title">
						Ledgerly &mdash; Reimagining Financial Operations for Startups.
					</h1>
				</div>
				<div class="c4 aanur-cs-hero-side">
					<div class="aanur-cs-meta-table">
						<div class="aanur-cs-meta-row">
							<span class="aanur-cs-meta-lbl"><?php esc_html_e( 'Client', 'aanur' ); ?></span>
							<span class="aanur-cs-meta-val">Ledgerly Inc. (USA)</span>
						</div>
						<div class="aanur-cs-meta-row">
							<span class="aanur-cs-meta-lbl"><?php esc_html_e( 'Timeline', 'aanur' ); ?></span>
							<span class="aanur-cs-meta-val">12 Weeks (Discovery to Launch)</span>
						</div>
						<div class="aanur-cs-meta-row">
							<span class="aanur-cs-meta-lbl"><?php esc_html_e( 'Services', 'aanur' ); ?></span>
							<span class="aanur-cs-meta-val">UI/UX, Design System, Web App</span>
						</div>
						<div class="aanur-cs-meta-row">
							<span class="aanur-cs-meta-lbl"><?php esc_html_e( 'Platforms', 'aanur' ); ?></span>
							<span class="aanur-cs-meta-val">Desktop Web, Tablet, Responsive</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<!-- Hero Media Showcase -->
	<div class="wrap" style="margin-top: 48px;">
		<div class="aanur-cs-featured-media" style="background: #181c26; border-radius: 20px; overflow: hidden; border: 1px solid var(--aanur-hairline);">
			<img src="<?php echo esc_url( AANUR_URI . '/assets/images/dash_light.jpg' ); ?>" 
			     alt="<?php esc_attr_e( 'Ledgerly financial management dashboard showcase', 'aanur' ); ?>" 
			     loading="eager" width="1280" height="780" style="width: 100%; height: auto; display: block;">
		</div>
	</div>

	<!-- Key Impact Metrics Strip -->
	<section class="wrap" style="margin-top: 60px;">
		<div class="aanur-cs-stats-strip g12">
			<div class="c3 aanur-cs-stat-card">
				<span class="aanur-cs-stat-num">+340%</span>
				<span class="aanur-cs-stat-label"><?php esc_html_e( 'Monthly Active Users', 'aanur' ); ?></span>
				<p class="aanur-cs-stat-desc"><?php esc_html_e( 'Surpassed target adoption within 90 days of beta launch.', 'aanur' ); ?></p>
			</div>
			<div class="c3 aanur-cs-stat-card">
				<span class="aanur-cs-stat-num">12 wks</span>
				<span class="aanur-cs-stat-label"><?php esc_html_e( 'Time to Market', 'aanur' ); ?></span>
				<p class="aanur-cs-stat-desc"><?php esc_html_e( 'From raw customer research to production-ready design tokens.', 'aanur' ); ?></p>
			</div>
			<div class="c3 aanur-cs-stat-card">
				<span class="aanur-cs-stat-num">65%</span>
				<span class="aanur-cs-stat-label"><?php esc_html_e( 'Reduction in Task Time', 'aanur' ); ?></span>
				<p class="aanur-cs-stat-desc"><?php esc_html_e( 'Founders reconcile treasury books in 8 minutes instead of 25.', 'aanur' ); ?></p>
			</div>
			<div class="c3 aanur-cs-stat-card">
				<span class="aanur-cs-stat-num">100%</span>
				<span class="aanur-cs-stat-label"><?php esc_html_e( 'WCAG 2.2 AA Pass', 'aanur' ); ?></span>
				<p class="aanur-cs-stat-desc"><?php esc_html_e( 'High contrast, full keyboard navigation, and screen reader tested.', 'aanur' ); ?></p>
			</div>
		</div>
	</section>

	<!-- Case Study Narrative Body -->
	<div class="wrap" style="margin-top: 80px;">
		<div class="g12">
			<!-- Sticky Sidebar TOC -->
			<aside class="c4 aanur-cs-sidebar hide-m">
				<div class="aanur-sticky-card">
					<p class="label"><?php esc_html_e( 'Case Study Index', 'aanur' ); ?></p>
					<ul class="aanur-cs-toc-list">
						<li><a href="#challenge"><?php esc_html_e( '01. The Challenge', 'aanur' ); ?></a></li>
						<li><a href="#research"><?php esc_html_e( '02. Research & Discovery', 'aanur' ); ?></a></li>
						<li><a href="#design-system"><?php esc_html_e( '03. The Design System', 'aanur' ); ?></a></li>
						<li><a href="#architecture"><?php esc_html_e( '04. Technical Architecture', 'aanur' ); ?></a></li>
						<li><a href="#results"><?php esc_html_e( '05. Results & Telemetry', 'aanur' ); ?></a></li>
					</ul>

					<div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--aanur-hairline);">
						<p class="label" style="margin-bottom: 8px;"><?php esc_html_e( 'Want similar results?', 'aanur' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn" style="width: 100%; text-align: center;">
							<?php esc_html_e( 'Discuss your project', 'aanur' ); ?> &rarr;
						</a>
					</div>
				</div>
			</aside>

			<!-- Narrative Main Column -->
			<div class="c8 aanur-cs-prose">
				<!-- Section 1: The Challenge -->
				<section id="challenge" class="aanur-cs-section">
					<span class="label"><?php esc_html_e( '01. The Challenge', 'aanur' ); ?></span>
					<h2 class="aanur-cs-section-title"><?php esc_html_e( 'Turning spreadsheets and fragmented bank logins into one unified operating system.', 'aanur' ); ?></h2>
					<p>
						<?php esc_html_e( 'Founders of series A and B startups routinely juggle 4 to 8 distinct bank accounts, credit cards, payment processors (Stripe, Wise, PayPal), and payroll portals. Most teams relied on fragile spreadsheets to calculate monthly runway and burn rate.', 'aanur' ); ?>
					</p>
					<p>
						<?php esc_html_e( 'Ledgerly came to Aanur with a clear mission: design an ultra-fast, high-density financial dashboard that unifies cash flow forecasting, multi-currency accounts, and expense categorization into a single intuitive interface without sacrificing speed.', 'aanur' ); ?>
					</p>
					<blockquote class="aanur-cs-quote">
						&ldquo;Our users are busy technical founders and CFOs. If a page takes more than a second to render or requires a training manual to navigate, they abandon it. We needed elegance paired with pure utility.&rdquo;
					</blockquote>
				</section>

				<!-- Section 2: Research & Discovery -->
				<section id="research" class="aanur-cs-section" style="margin-top: 64px;">
					<span class="label"><?php esc_html_e( '02. Research & Discovery', 'aanur' ); ?></span>
					<h2 class="aanur-cs-section-title"><?php esc_html_e( 'Mapping the mental model of financial operators.', 'aanur' ); ?></h2>
					<p>
						<?php esc_html_e( 'We conducted 18 recorded discovery sessions with finance directors and startup founders across San Francisco, London, and Toronto. Our primary discoveries revealed that traditional fintech interfaces hid critical daily metrics behind nested navigation trees.', 'aanur' ); ?>
					</p>
					
					<div class="aanur-cs-card-grid g12" style="margin: 32px 0;">
						<div class="c6 aanur-cs-mini-card">
							<h3 class="aanur-cs-mini-title"><?php esc_html_e( 'Key Finding 01', 'aanur' ); ?></h3>
							<p><?php esc_html_e( 'Founders check runway first thing in the morning. Real-time net cash burn must be visible on the first viewport without scrolling.', 'aanur' ); ?></p>
						</div>
						<div class="c6 aanur-cs-mini-card">
							<h3 class="aanur-cs-mini-title"><?php esc_html_e( 'Key Finding 02', 'aanur' ); ?></h3>
							<p><?php esc_html_e( 'Keyboard shortcuts are essential for high-volume reconciliation tasks. Every transaction needs instant categorization.', 'aanur' ); ?></p>
						</div>
					</div>
				</section>

				<!-- Section 3: The Design System -->
				<section id="design-system" class="aanur-cs-section" style="margin-top: 64px;">
					<span class="label"><?php esc_html_e( '03. The Design System', 'aanur' ); ?></span>
					<h2 class="aanur-cs-section-title"><?php esc_html_e( 'Building an atomic Figma library built to scale.', 'aanur' ); ?></h2>
					<p>
						<?php esc_html_e( 'Rather than creating static mockups, we created an enterprise-ready design system with strict tokens for typography, semantic color pairings, density spacing, and interactive data tables.', 'aanur' ); ?>
					</p>

					<div style="margin: 32px 0; border-radius: 16px; overflow: hidden; border: 1px solid var(--aanur-hairline);">
						<img src="<?php echo esc_url( AANUR_URI . '/assets/images/ds.jpg' ); ?>" 
						     alt="<?php esc_attr_e( 'Design system tokens and components', 'aanur' ); ?>" 
						     loading="lazy" width="800" height="500" style="width: 100%;">
					</div>

					<p>
						<?php esc_html_e( 'Every table component features built-in support for zebra striping, currency symbol alignments, sorting pills, and inline inline transaction tagging. Light mode was optimized for daytime bookkeeping, while dark mode provides eye comfort for evening reviews.', 'aanur' ); ?>
					</p>
				</section>

				<!-- Section 4: Technical Architecture -->
				<section id="architecture" class="aanur-cs-section" style="margin-top: 64px;">
					<span class="label"><?php esc_html_e( '04. Technical Architecture', 'aanur' ); ?></span>
					<h2 class="aanur-cs-section-title"><?php esc_html_e( 'Engineered for sub-100ms interactions.', 'aanur' ); ?></h2>
					<p>
						<?php esc_html_e( 'Our engineering handoff included fully documented component specifications, accessibility test cases, and clean HTML/CSS token definitions. We partnered directly with Ledgerly’s backend engineering team to ensure zero translation loss between Figma and production React code.', 'aanur' ); ?>
					</p>
					<ul class="aanur-cs-check-list">
						<li><strong>Sub-100ms Table Virtualization:</strong> Renders 50,000+ transaction rows with 60fps scrolling performance.</li>
						<li><strong>Accessible Data Visualizations:</strong> Chart series feature tactile pattern fills and keyboard focus targets compliant with WCAG 2.2 AA.</li>
						<li><strong>Zero Layout Shift (CLS = 0):</strong> Skeleton loaders reserve exact geometric space to avoid layout jumping during data fetches.</li>
					</ul>
				</section>

				<!-- Section 5: Results & Telemetry -->
				<section id="results" class="aanur-cs-section" style="margin-top: 64px;">
					<span class="label"><?php esc_html_e( '05. Results & Telemetry', 'aanur' ); ?></span>
					<h2 class="aanur-cs-section-title"><?php esc_html_e( 'Measurable outcomes that drove valuation growth.', 'aanur' ); ?></h2>
					<p>
						<?php esc_html_e( 'Following the public launch, Ledgerly closed their Series A funding round, citing customer satisfaction metrics and ease of onboarding as their strongest competitive moat.', 'aanur' ); ?>
					</p>

					<div class="aanur-quote-card" style="margin-top: 36px;">
						<blockquote class="aanur-quote-body">
							&ldquo;<?php esc_html_e( 'Aanur delivered the entire product experience in record time. Our users frequently mention that Ledgerly feels as fast as desktop software. We could not have achieved this with a standard dev shop.', 'aanur' ); ?>&rdquo;
						</blockquote>
						<div class="aanur-quote-author">
							<div class="aanur-author-avatar">AV</div>
							<div>
								<strong>Alex Vance</strong> &middot; <span>VP of Product, Ledgerly Inc.</span>
							</div>
						</div>
					</div>
				</section>

				<!-- Post-study Navigation -->
				<div class="aanur-cs-nav-bottom" style="margin-top: 80px; padding-top: 36px; border-top: 1px solid var(--aanur-hairline); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
					<a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="link">
						&larr; <?php esc_html_e( 'All Case Studies', 'aanur' ); ?>
					</a>
					<a href="<?php echo esc_url( home_url( '/work/pulse/' ) ); ?>" class="btn btn-outline">
						<?php esc_html_e( 'Next: Pulse Mobile App', 'aanur' ); ?> &rarr;
					</a>
				</div>
			</div>
		</div>
	</div>

	<!-- Bottom Discovery CTA -->
	<section class="wrap aanur-bottom-cta" style="margin-top: 120px;">
		<div class="aanur-bottom-cta-box">
			<div class="g12" style="align-items: center;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Start Your Project', 'aanur' ); ?></p>
					<h2 class="aanur-bottom-cta-title">
						<?php esc_html_e( 'Ready to build your breakthrough product?', 'aanur' ); ?>
					</h2>
					<p class="aanur-bottom-cta-text">
						<?php esc_html_e( 'Work directly with our senior product and engineering leads. We provide fixed-scope sprint roadmaps or embedded retainers.', 'aanur' ); ?>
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
</article>

<?php
}

get_footer();
