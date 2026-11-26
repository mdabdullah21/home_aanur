<?php
/**
 * Template Name: Aanur Work & Case Studies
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
					<p class="label" style="margin-bottom: 14px;"><?php esc_html_e( 'Selected Work', 'aanur' ); ?></p>
					<h1 class="aanur-page-hero-title">
						<?php esc_html_e( 'Products designed, engineered & grown.', 'aanur' ); ?>
					</h1>
				</div>
				<div class="c4">
					<p class="aanur-page-hero-desc">
						<?php esc_html_e( 'From early-stage MVPs to scaled international platforms — explore how our integrated design, code, and search team ships tangible results.', 'aanur' ); ?>
					</p>
				</div>
			</div>

			<!-- Filter Bar -->
			<div class="aanur-filter-bar" role="tablist" aria-label="<?php esc_attr_e( 'Filter work by discipline', 'aanur' ); ?>">
				<button type="button" class="aanur-filter-btn is-active" data-filter="all" role="tab" aria-selected="true">
					<?php esc_html_e( 'All Projects', 'aanur' ); ?> <span class="aanur-filter-count">6</span>
				</button>
				<button type="button" class="aanur-filter-btn" data-filter="design" role="tab" aria-selected="false">
					<?php esc_html_e( 'Product & UI/UX', 'aanur' ); ?> <span class="aanur-filter-count">3</span>
				</button>
				<button type="button" class="aanur-filter-btn" data-filter="mobile" role="tab" aria-selected="false">
					<?php esc_html_e( 'Flutter & Mobile', 'aanur' ); ?> <span class="aanur-filter-count">2</span>
				</button>
				<button type="button" class="aanur-filter-btn" data-filter="web" role="tab" aria-selected="false">
					<?php esc_html_e( 'WordPress & Web', 'aanur' ); ?> <span class="aanur-filter-count">3</span>
				</button>
				<button type="button" class="aanur-filter-btn" data-filter="seo" role="tab" aria-selected="false">
					<?php esc_html_e( 'Technical SEO', 'aanur' ); ?> <span class="aanur-filter-count">2</span>
				</button>
			</div>
		</div>
	</header>

	<!-- Projects Section -->
	<section class="wrap aanur-work-listing" aria-label="<?php esc_attr_e( 'Case Studies Showcase', 'aanur' ); ?>">
		<div class="g12 aanur-work-grid">

			<!-- Project 1: Ledgerly -->
			<article class="c12 aanur-work-card" data-category="design web">
				<div class="g12 aanur-work-card-inner">
					<div class="c7 aanur-work-media-col">
						<div class="aanur-work-media-wrap" style="background: #191D26;">
							<img src="<?php echo esc_url( AANUR_URI . '/assets/images/dash_light.jpg' ); ?>" 
							     alt="<?php esc_attr_e( 'Ledgerly financial operating system interface', 'aanur' ); ?>" 
							     loading="lazy" width="1200" height="750">
							<span class="aanur-work-badge"><?php esc_html_e( 'Featured Case Study', 'aanur' ); ?></span>
						</div>
					</div>
					<div class="c5 aanur-work-content-col">
						<div class="aanur-work-meta-top">
							<span class="aanur-client-name">Ledgerly Inc. &middot; San Francisco, CA</span>
							<span class="aanur-work-year">2026</span>
						</div>
						<h2 class="aanur-work-title">
							<a href="<?php echo esc_url( home_url( '/work/ledgerly/' ) ); ?>">Ledgerly</a>
						</h2>
						<p class="aanur-work-tagline">
							<?php esc_html_e( 'Next-generation financial operations and treasury dashboard for high-growth tech ventures.', 'aanur' ); ?>
						</p>

						<div class="aanur-metric-strip">
							<div class="aanur-metric-item">
								<span class="aanur-metric-val">+340%</span>
								<span class="aanur-metric-lbl"><?php esc_html_e( 'Active Users', 'aanur' ); ?></span>
							</div>
							<div class="aanur-metric-item">
								<span class="aanur-metric-val">12 wks</span>
								<span class="aanur-metric-lbl"><?php esc_html_e( 'Concept to Beta', 'aanur' ); ?></span>
							</div>
							<div class="aanur-metric-item">
								<span class="aanur-metric-val">0 &rarr; 1</span>
								<span class="aanur-metric-lbl"><?php esc_html_e( 'Design System', 'aanur' ); ?></span>
							</div>
						</div>

						<p class="aanur-work-summary">
							<?php esc_html_e( 'Designed an intuitive multi-currency treasury and cash flow interface from blank canvas to production design system, eliminating complex spreadsheet workflows.', 'aanur' ); ?>
						</p>

						<div class="aanur-work-tags">
							<span class="tag">Product Design</span>
							<span class="tag">Design System</span>
							<span class="tag">Next.js & React</span>
							<span class="tag">Fintech</span>
						</div>

						<div class="aanur-work-action">
							<a href="<?php echo esc_url( home_url( '/work/ledgerly/' ) ); ?>" class="btn btn-outline">
								<?php esc_html_e( 'Read case study', 'aanur' ); ?> &rarr;
							</a>
						</div>
					</div>
				</div>
			</article>

			<!-- Project 2: Pulse -->
			<article class="c6 aanur-work-card aanur-work-card-compact" data-category="mobile design">
				<div class="aanur-work-media-wrap" style="background: #141A24; height: 380px;">
					<img src="<?php echo esc_url( AANUR_URI . '/assets/images/mobile.jpg' ); ?>" 
					     alt="<?php esc_attr_e( 'Pulse adaptive fitness mobile application', 'aanur' ); ?>" 
					     loading="lazy" width="800" height="600">
				</div>
				<div class="aanur-work-content-col" style="padding: 28px 0 0;">
					<div class="aanur-work-meta-top">
						<span class="aanur-client-name">Pulse Health &middot; Melbourne</span>
						<span class="aanur-work-year">2025</span>
					</div>
					<h3 class="aanur-work-title">
						<a href="<?php echo esc_url( home_url( '/work/pulse/' ) ); ?>">Pulse Mobile</a>
					</h3>
					<p class="aanur-work-tagline">
						<?php esc_html_e( 'Adaptive workout coaching & habit tracking app for iOS & Android built with Flutter.', 'aanur' ); ?>
					</p>
					<div class="aanur-metric-strip">
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">4.9 ★</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'Store Rating', 'aanur' ); ?></span>
						</div>
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">99.8%</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'Crash-Free', 'aanur' ); ?></span>
						</div>
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">1</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'Codebase', 'aanur' ); ?></span>
						</div>
					</div>
					<div class="aanur-work-tags">
						<span class="tag">Flutter</span>
						<span class="tag">iOS & Android</span>
						<span class="tag">Offline-First</span>
					</div>
					<div class="aanur-work-action" style="margin-top: 20px;">
						<a href="<?php echo esc_url( home_url( '/work/pulse/' ) ); ?>" class="link">
							<?php esc_html_e( 'View project breakdown', 'aanur' ); ?> &rarr;
						</a>
					</div>
				</div>
			</article>

			<!-- Project 3: Orbit -->
			<article class="c6 aanur-work-card aanur-work-card-compact" data-category="design web">
				<div class="aanur-work-media-wrap" style="background: #0D1C18; height: 380px;">
					<img src="<?php echo esc_url( AANUR_URI . '/assets/images/dash_dark.jpg' ); ?>" 
					     alt="<?php esc_attr_e( 'Orbit analytics dashboard dark mode', 'aanur' ); ?>" 
					     loading="lazy" width="800" height="600">
				</div>
				<div class="aanur-work-content-col" style="padding: 28px 0 0;">
					<div class="aanur-work-meta-top">
						<span class="aanur-client-name">Orbit Metrics &middot; London, UK</span>
						<span class="aanur-work-year">2025</span>
					</div>
					<h3 class="aanur-work-title">
						<a href="<?php echo esc_url( home_url( '/work/orbit/' ) ); ?>">Orbit Analytics</a>
					</h3>
					<p class="aanur-work-tagline">
						<?php esc_html_e( 'Real-time cohort retention and funnel visualization web application.', 'aanur' ); ?>
					</p>
					<div class="aanur-metric-strip">
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">&lt; 100ms</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'Query Render', 'aanur' ); ?></span>
						</div>
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">15k+</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'Daily Queries', 'aanur' ); ?></span>
						</div>
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">AA</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'WCAG 2.2', 'aanur' ); ?></span>
						</div>
					</div>
					<div class="aanur-work-tags">
						<span class="tag">UI/UX Design</span>
						<span class="tag">Data Viz</span>
						<span class="tag">Web App</span>
					</div>
					<div class="aanur-work-action" style="margin-top: 20px;">
						<a href="<?php echo esc_url( home_url( '/work/orbit/' ) ); ?>" class="link">
							<?php esc_html_e( 'View project breakdown', 'aanur' ); ?> &rarr;
						</a>
					</div>
				</div>
			</article>

			<!-- Project 4: Fieldnote -->
			<article class="c6 aanur-work-card aanur-work-card-compact" data-category="web seo">
				<div class="aanur-work-media-wrap" style="background: #181A20; height: 380px;">
					<img src="<?php echo esc_url( AANUR_URI . '/assets/images/web.jpg' ); ?>" 
					     alt="<?php esc_attr_e( 'Fieldnote CMS marketing site', 'aanur' ); ?>" 
					     loading="lazy" width="800" height="600">
				</div>
				<div class="aanur-work-content-col" style="padding: 28px 0 0;">
					<div class="aanur-work-meta-top">
						<span class="aanur-client-name">Fieldnote &middot; Zurich, Switzerland</span>
						<span class="aanur-work-year">2025</span>
					</div>
					<h3 class="aanur-work-title">
						<a href="<?php echo esc_url( home_url( '/work/fieldnote/' ) ); ?>">Fieldnote Studio</a>
					</h3>
					<p class="aanur-work-tagline">
						<?php esc_html_e( 'Editorial research publishing hub and interactive marketing CMS.', 'aanur' ); ?>
					</p>
					<div class="aanur-metric-strip">
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">98 / 100</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'Lighthouse', 'aanur' ); ?></span>
						</div>
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">+180%</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'Inbound Leads', 'aanur' ); ?></span>
						</div>
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">1.1s</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'LCP Speed', 'aanur' ); ?></span>
						</div>
					</div>
					<div class="aanur-work-tags">
						<span class="tag">Webflow & WP</span>
						<span class="tag">Technical SEO</span>
						<span class="tag">CMS Architecture</span>
					</div>
					<div class="aanur-work-action" style="margin-top: 20px;">
						<a href="<?php echo esc_url( home_url( '/work/fieldnote/' ) ); ?>" class="link">
							<?php esc_html_e( 'View project breakdown', 'aanur' ); ?> &rarr;
						</a>
					</div>
				</div>
			</article>

			<!-- Project 5: Search Growth Programme -->
			<article class="c6 aanur-work-card aanur-work-card-compact" data-category="seo web">
				<div class="aanur-work-media-wrap" style="background: #1C202B; height: 380px;">
					<img src="<?php echo esc_url( AANUR_URI . '/assets/images/seo.jpg' ); ?>" 
					     alt="<?php esc_attr_e( 'Search growth metrics dashboard', 'aanur' ); ?>" 
					     loading="lazy" width="800" height="600">
				</div>
				<div class="aanur-work-content-col" style="padding: 28px 0 0;">
					<div class="aanur-work-meta-top">
						<span class="aanur-client-name">Enterprise B2B SaaS &middot; Toronto</span>
						<span class="aanur-work-year">2026</span>
					</div>
					<h3 class="aanur-work-title">
						<a href="<?php echo esc_url( home_url( '/work/search-growth/' ) ); ?>">Search Growth Retainer</a>
					</h3>
					<p class="aanur-work-tagline">
						<?php esc_html_e( 'Technical SEO overhaul, CWV optimization, and international indexing.', 'aanur' ); ?>
					</p>
					<div class="aanur-metric-strip">
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">+140%</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'Organic Visits', 'aanur' ); ?></span>
						</div>
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">1.2s</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'Avg LCP', 'aanur' ); ?></span>
						</div>
						<div class="aanur-metric-item">
							<span class="aanur-metric-val">3</span>
							<span class="aanur-metric-lbl"><?php esc_html_e( 'Global Markets', 'aanur' ); ?></span>
						</div>
					</div>
					<div class="aanur-work-tags">
						<span class="tag">Technical SEO</span>
						<span class="tag">Core Web Vitals</span>
						<span class="tag">Schema JSON-LD</span>
					</div>
					<div class="aanur-work-action" style="margin-top: 20px;">
						<a href="<?php echo esc_url( home_url( '/work/search-growth/' ) ); ?>" class="link">
							<?php esc_html_e( 'View project breakdown', 'aanur' ); ?> &rarr;
						</a>
					</div>
				</div>
			</article>

			<!-- Project 6: Synthetix -->
			<article class="c12 aanur-work-card" data-category="design web mobile">
				<div class="g12 aanur-work-card-inner">
					<div class="c7 aanur-work-media-col">
						<div class="aanur-work-media-wrap" style="background: #11141C;">
							<img src="<?php echo esc_url( AANUR_URI . '/assets/images/code.jpg' ); ?>" 
							     alt="<?php esc_attr_e( 'Synthetix AI prompt workspace', 'aanur' ); ?>" 
							     loading="lazy" width="1200" height="750">
						</div>
					</div>
					<div class="c5 aanur-work-content-col">
						<div class="aanur-work-meta-top">
							<span class="aanur-client-name">Synthetix Labs &middot; Seoul, Korea</span>
							<span class="aanur-work-year">2026</span>
						</div>
						<h2 class="aanur-work-title">
							<a href="<?php echo esc_url( home_url( '/work/synthetix/' ) ); ?>">Synthetix AI</a>
						</h2>
						<p class="aanur-work-tagline">
							<?php esc_html_e( 'Developer workbench for LLM prompt engineering, evaluation suites, and agent testing.', 'aanur' ); ?>
						</p>

						<div class="aanur-metric-strip">
							<div class="aanur-metric-item">
								<span class="aanur-metric-val">8x</span>
								<span class="aanur-metric-lbl"><?php esc_html_e( 'Eval Speedup', 'aanur' ); ?></span>
							</div>
							<div class="aanur-metric-item">
								<span class="aanur-metric-val">40+</span>
								<span class="aanur-metric-lbl"><?php esc_html_e( 'UI Components', 'aanur' ); ?></span>
							</div>
							<div class="aanur-metric-item">
								<span class="aanur-metric-val">API</span>
								<span class="aanur-metric-lbl"><?php esc_html_e( 'Streaming', 'aanur' ); ?></span>
							</div>
						</div>

						<p class="aanur-work-summary">
							<?php esc_html_e( 'Engineered a streaming Monaco code editor interface with custom syntax highlighters and comparative evaluation charts for researchers testing multi-agent workflows.', 'aanur' ); ?>
						</p>

						<div class="aanur-work-tags">
							<span class="tag">AI Developer Tools</span>
							<span class="tag">UI/UX</span>
							<span class="tag">React & TypeScript</span>
							<span class="tag">API Integration</span>
						</div>

						<div class="aanur-work-action">
							<a href="<?php echo esc_url( home_url( '/work/synthetix/' ) ); ?>" class="btn btn-outline">
								<?php esc_html_e( 'Read case study', 'aanur' ); ?> &rarr;
							</a>
						</div>
					</div>
				</div>
			</article>

		</div>
	</section>

	<!-- Client Testimonial Banner -->
	<section class="wrap aanur-work-testimonial-strip">
		<div class="aanur-quote-card">
			<span class="label" style="color: var(--aanur-gradient-end);"><?php esc_html_e( 'Client Endorsement', 'aanur' ); ?></span>
			<blockquote class="aanur-quote-body">
				&ldquo;<?php esc_html_e( 'Aanur is rare because they think like product owners. They did not just design a pretty interface — they delivered an accessible, blistering fast production app that drove a 340% increase in active users within 90 days.', 'aanur' ); ?>&rdquo;
			</blockquote>
			<div class="aanur-quote-author">
				<div class="aanur-author-avatar">KI</div>
				<div>
					<strong>Alex Vance</strong> &middot; <span>VP Product, Ledgerly Inc.</span>
				</div>
			</div>
		</div>
	</section>

	<!-- Bottom Discovery CTA -->
	<section class="wrap aanur-bottom-cta">
		<div class="aanur-bottom-cta-box">
			<div class="g12" style="align-items: center;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Start Your Project', 'aanur' ); ?></p>
					<h2 class="aanur-bottom-cta-title">
						<?php esc_html_e( 'Have a product to build or redesign?', 'aanur' ); ?>
					</h2>
					<p class="aanur-bottom-cta-text">
						<?php esc_html_e( 'Tell us about your requirements. We respond within one business day with a structured scoping proposal and scheduled discovery call slot.', 'aanur' ); ?>
					</p>
				</div>
				<div class="c4 aanur-bottom-cta-action">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn">
						<?php esc_html_e( 'Book a discovery call', 'aanur' ); ?> &rarr;
					</a>
					<span style="font-size: 13px; color: var(--aanur-muted); margin-top: 10px; display: block;">
						<?php esc_html_e( 'or email', 'aanur' ); ?> <a href="mailto:hello@aanur.com" style="color: var(--aanur-cream); text-decoration: underline;">hello@aanur.com</a>
					</span>
				</div>
			</div>
		</div>
	</section>
</div>

<?php
}

get_footer();
