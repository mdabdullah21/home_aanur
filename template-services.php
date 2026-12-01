<?php
/**
 * Template Name: Aanur Services & Capabilities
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
					<p class="label" style="margin-bottom: 14px;"><?php esc_html_e( 'What We Do', 'aanur' ); ?></p>
					<h1 class="aanur-page-hero-title">
						<?php esc_html_e( 'Four disciplines. One accountable team.', 'aanur' ); ?>
					</h1>
				</div>
				<div class="c4">
					<p class="aanur-page-hero-desc">
						<?php esc_html_e( 'Take one discipline or all four. Every product we build ships accessible, blistering fast, and architected to be found on Google.', 'aanur' ); ?>
					</p>
				</div>
			</div>
		</div>
	</header>

	<!-- Quick Navigation Anchor Pills -->
	<div class="wrap" style="margin-top: 40px;">
		<div class="aanur-service-nav-pills">
			<a href="#design" class="aanur-service-pill">01. Product &amp; UI/UX Design</a>
			<a href="#web" class="aanur-service-pill">02. WordPress &amp; Web</a>
			<a href="#mobile" class="aanur-service-pill">03. Flutter Apps</a>
			<a href="#seo" class="aanur-service-pill">04. Technical SEO</a>
		</div>
	</div>

	<!-- In-Depth Services Section -->
	<section class="wrap aanur-services-deep-dive" aria-label="<?php esc_attr_e( 'Detailed Services', 'aanur' ); ?>" style="margin-top: 60px;">

		<!-- Pillar 01: Product & UI/UX Design -->
		<article id="design" class="aanur-service-pillar-card">
			<div class="g12">
				<div class="c5 aanur-pillar-info">
					<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
						<span class="aanur-pillar-num">01</span>
						<a href="<?php echo esc_url( home_url( '/services/ui-ux-design/#reviews' ) ); ?>" class="aanur-rating-pill">
							<span class="aanur-stars-gold">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
							<strong style="color: var(--aanur-cream); font-size: 14px;">4.9</strong>
							<span style="color: var(--aanur-muted); font-size: 14px;">(24 reviews)</span>
						</a>
					</div>
					<p class="label"><?php esc_html_e( 'Research-Led Interface Design', 'aanur' ); ?></p>
					<h2 class="aanur-pillar-title">
						<a href="<?php echo esc_url( home_url( '/services/ui-ux-design/' ) ); ?>"><?php esc_html_e( 'Product &amp; UI/UX Design', 'aanur' ); ?></a>
					</h2>
					<p class="aanur-pillar-desc">
						<?php esc_html_e( 'We design digital interfaces that turn complex data structures into effortless, delightful software. Every screen is grounded in user research and tokenized in Figma for instant engineering translation.', 'aanur' ); ?>
					</p>

					<div class="aanur-pillar-deliverables">
						<h3 class="aanur-deliverable-title"><?php esc_html_e( 'Key Deliverables:', 'aanur' ); ?></h3>
						<ul class="aanur-check-list">
							<li><?php esc_html_e( 'User journey maps & information architecture', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Atomic design systems with Figma variables & tokens', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Clickable high-fidelity interactive prototypes', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'WCAG 2.2 AA accessibility audit & tactile contrast checks', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Design-to-code specs with zero translation loss', 'aanur' ); ?></li>
						</ul>
					</div>

					<div class="aanur-pillar-action" style="margin-top: 32px; display: flex; gap: 12px; flex-wrap: wrap;">
						<a href="<?php echo esc_url( home_url( '/services/ui-ux-design/' ) ); ?>" class="btn">
							<?php esc_html_e( 'Explore service & reviews', 'aanur' ); ?> &rarr;
						</a>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline">
							<?php esc_html_e( 'Start a project', 'aanur' ); ?>
						</a>
					</div>
				</div>

				<div class="c7 aanur-pillar-visual">
					<div class="aanur-pillar-visual-box" style="background: #141720;">
						<a href="<?php echo esc_url( home_url( '/services/ui-ux-design/' ) ); ?>">
							<img src="<?php echo esc_url( AANUR_URI . '/assets/images/ds.jpg' ); ?>" 
							     alt="<?php esc_attr_e( 'Figma design system and UI components', 'aanur' ); ?>" 
							     loading="lazy" width="900" height="600">
						</a>
						<div class="aanur-pillar-caption">
							<span><?php esc_html_e( 'Design Systems &middot; Micro-interactions &middot; Prototyping', 'aanur' ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</article>

		<!-- Pillar 02: WordPress & Web Development -->
		<article id="web" class="aanur-service-pillar-card" style="margin-top: 80px;">
			<div class="g12">
				<div class="c5 aanur-pillar-info">
					<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
						<span class="aanur-pillar-num">02</span>
						<a href="<?php echo esc_url( home_url( '/services/wordpress-development/#reviews' ) ); ?>" class="aanur-rating-pill">
							<span class="aanur-stars-gold">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
							<strong style="color: var(--aanur-cream); font-size: 14px;">4.9</strong>
							<span style="color: var(--aanur-muted); font-size: 14px;">(31 reviews)</span>
						</a>
					</div>
					<p class="label"><?php esc_html_e( 'High-Performance Web Platforms', 'aanur' ); ?></p>
					<h2 class="aanur-pillar-title">
						<a href="<?php echo esc_url( home_url( '/services/wordpress-development/' ) ); ?>"><?php esc_html_e( 'Websites on WordPress &amp; Webflow', 'aanur' ); ?></a>
					</h2>
					<p class="aanur-pillar-desc">
						<?php esc_html_e( 'Fast, maintainable marketing websites and custom WordPress themes engineered without third-party page builder bloat. Built with clean semantic HTML5, native block patterns, and sub-1.8 second LCP.', 'aanur' ); ?>
					</p>

					<div class="aanur-pillar-deliverables">
						<h3 class="aanur-deliverable-title"><?php esc_html_e( 'Key Deliverables:', 'aanur' ); ?></h3>
						<ul class="aanur-check-list">
							<li><?php esc_html_e( 'Custom bespoke WordPress themes & block patterns', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Webflow CMS architectures with smooth micro-animations', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Sub-1.8s Largest Contentful Paint (LCP) performance', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Headless WordPress integrations with Next.js & REST API', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Safe platform migrations with zero SEO traffic drop', 'aanur' ); ?></li>
						</ul>
					</div>

					<div class="aanur-pillar-action" style="margin-top: 32px; display: flex; gap: 12px; flex-wrap: wrap;">
						<a href="<?php echo esc_url( home_url( '/services/wordpress-development/' ) ); ?>" class="btn">
							<?php esc_html_e( 'Explore service & reviews', 'aanur' ); ?> &rarr;
						</a>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline">
							<?php esc_html_e( 'Start a project', 'aanur' ); ?>
						</a>
					</div>
				</div>

				<div class="c7 aanur-pillar-visual">
					<div class="aanur-pillar-visual-box" style="background: #181c24;">
						<a href="<?php echo esc_url( home_url( '/services/wordpress-development/' ) ); ?>">
							<img src="<?php echo esc_url( AANUR_URI . '/assets/images/web.jpg' ); ?>" 
							     alt="<?php esc_attr_e( 'Webflow and WordPress high speed web builds', 'aanur' ); ?>" 
							     loading="lazy" width="900" height="600">
						</a>
						<div class="aanur-pillar-caption">
							<span><?php esc_html_e( 'Zero Bloat &middot; Core Web Vitals Ready &middot; Custom CMS', 'aanur' ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</article>

		<!-- Pillar 03: Flutter Apps & Engineering -->
		<article id="mobile" class="aanur-service-pillar-card" style="margin-top: 80px;">
			<div class="g12">
				<div class="c5 aanur-pillar-info">
					<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
						<span class="aanur-pillar-num">03</span>
						<a href="<?php echo esc_url( home_url( '/services/flutter-app-development/#reviews' ) ); ?>" class="aanur-rating-pill">
							<span class="aanur-stars-gold">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
							<strong style="color: var(--aanur-cream); font-size: 14px;">5.0</strong>
							<span style="color: var(--aanur-muted); font-size: 14px;">(19 reviews)</span>
						</a>
					</div>
					<p class="label"><?php esc_html_e( 'Cross-Platform Mobile Apps', 'aanur' ); ?></p>
					<h2 class="aanur-pillar-title">
						<a href="<?php echo esc_url( home_url( '/services/flutter-app-development/' ) ); ?>"><?php esc_html_e( 'Flutter Apps &amp; Custom Plugins', 'aanur' ); ?></a>
					</h2>
					<p class="aanur-pillar-desc">
						<?php esc_html_e( 'Native-grade iOS and Android mobile apps engineered from a single performant codebase. We eliminate duplicate development costs while delivering 60fps animations and offline-first data sync.', 'aanur' ); ?>
					</p>

					<div class="aanur-pillar-deliverables">
						<h3 class="aanur-deliverable-title"><?php esc_html_e( 'Key Deliverables:', 'aanur' ); ?></h3>
						<ul class="aanur-check-list">
							<li><?php esc_html_e( 'Unified Flutter codebases for iOS, Android & Desktop', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Offline-first caching with SQLite, Hive & local sync', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Custom WordPress REST & GraphQL API bridges', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Biometric authentication, push notifications & in-app purchases', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'App Store & Google Play submission management', 'aanur' ); ?></li>
						</ul>
					</div>

					<div class="aanur-pillar-action" style="margin-top: 32px; display: flex; gap: 12px; flex-wrap: wrap;">
						<a href="<?php echo esc_url( home_url( '/services/flutter-app-development/' ) ); ?>" class="btn">
							<?php esc_html_e( 'Explore service & reviews', 'aanur' ); ?> &rarr;
						</a>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline">
							<?php esc_html_e( 'Start a project', 'aanur' ); ?>
						</a>
					</div>
				</div>

				<div class="c7 aanur-pillar-visual">
					<div class="aanur-pillar-visual-box" style="background: #11151F;">
						<a href="<?php echo esc_url( home_url( '/services/flutter-app-development/' ) ); ?>">
							<img src="<?php echo esc_url( AANUR_URI . '/assets/images/mobile.jpg' ); ?>" 
							     alt="<?php esc_attr_e( 'Cross platform Flutter mobile application preview', 'aanur' ); ?>" 
							     loading="lazy" width="900" height="600">
						</a>
						<div class="aanur-pillar-caption">
							<span><?php esc_html_e( 'Flutter &middot; iOS &amp; Android &middot; 60fps Native Feel', 'aanur' ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</article>

		<!-- Pillar 04: Technical SEO & Performance -->
		<article id="seo" class="aanur-service-pillar-card" style="margin-top: 80px;">
			<div class="g12">
				<div class="c5 aanur-pillar-info">
					<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
						<span class="aanur-pillar-num">04</span>
						<a href="<?php echo esc_url( home_url( '/services/technical-seo/#reviews' ) ); ?>" class="aanur-rating-pill">
							<span class="aanur-stars-gold">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
							<strong style="color: var(--aanur-cream); font-size: 14px;">4.9</strong>
							<span style="color: var(--aanur-muted); font-size: 14px;">(22 reviews)</span>
						</a>
					</div>
					<p class="label"><?php esc_html_e( 'Organic Search Architecture', 'aanur' ); ?></p>
					<h2 class="aanur-pillar-title">
						<a href="<?php echo esc_url( home_url( '/services/technical-seo/' ) ); ?>"><?php esc_html_e( 'Technical SEO &amp; Performance', 'aanur' ); ?></a>
					</h2>
					<p class="aanur-pillar-desc">
						<?php esc_html_e( 'SEO is not an afterthought added after launch; it is engineered into the HTML structure, schema markup, and server response headers from day one so your product ranks immediately.', 'aanur' ); ?>
					</p>

					<div class="aanur-pillar-deliverables">
						<h3 class="aanur-deliverable-title"><?php esc_html_e( 'Key Deliverables:', 'aanur' ); ?></h3>
						<ul class="aanur-check-list">
							<li><?php esc_html_e( 'Comprehensive technical indexing & crawl budget audits', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Custom JSON-LD schema (Organization, Service, FAQ, Product)', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Core Web Vitals remediation (LCP < 1.8s, INP < 150ms, CLS 0)', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Multi-regional hreflang & international SEO targeting', 'aanur' ); ?></li>
							<li><?php esc_html_e( 'Monthly search revenue & conversion telemetry reports', 'aanur' ); ?></li>
						</ul>
					</div>

					<div class="aanur-pillar-action" style="margin-top: 32px; display: flex; gap: 12px; flex-wrap: wrap;">
						<a href="<?php echo esc_url( home_url( '/services/technical-seo/' ) ); ?>" class="btn">
							<?php esc_html_e( 'Explore service & reviews', 'aanur' ); ?> &rarr;
						</a>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline">
							<?php esc_html_e( 'Start a project', 'aanur' ); ?>
						</a>
					</div>
				</div>

				<div class="c7 aanur-pillar-visual">
					<div class="aanur-pillar-visual-box" style="background: #181e28;">
						<a href="<?php echo esc_url( home_url( '/services/technical-seo/' ) ); ?>">
							<img src="<?php echo esc_url( AANUR_URI . '/assets/images/seo.jpg' ); ?>" 
							     alt="<?php esc_attr_e( 'Technical SEO telemetry and Google analytics dashboard', 'aanur' ); ?>" 
							     loading="lazy" width="900" height="600">
						</a>
						<div class="aanur-pillar-caption">
							<span><?php esc_html_e( 'Schema Graphs &middot; Core Web Vitals &middot; Crawl Health', 'aanur' ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</article>

	</section>

	<!-- Tech Stack Grid -->
	<section class="wrap aanur-tech-stack-section" style="margin-top: 120px;">
		<div class="aanur-tech-box">
			<div class="g12" style="align-items: center; margin-bottom: 40px;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Modern Tooling', 'aanur' ); ?></p>
					<h2 class="aanur-section-heading"><?php esc_html_e( 'The technology behind our builds.', 'aanur' ); ?></h2>
				</div>
				<div class="c4">
					<p style="color: var(--aanur-muted); font-family: var(--aanur-font-body); font-size: 15px; margin: 0;">
						<?php esc_html_e( 'We pick battle-tested, modern tools that offer long-term support and rapid iteration speeds.', 'aanur' ); ?>
					</p>
				</div>
			</div>

			<div class="g12 aanur-tech-grid">
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat"><?php esc_html_e( 'Design &amp; Prototyping', 'aanur' ); ?></h3>
					<ul class="aanur-tech-list">
						<li>Figma (Variables &amp; Auto Layout)</li>
						<li>FigJam for user discovery</li>
						<li>Principle &amp; Lottie</li>
						<li>Contrast WCAG checkers</li>
					</ul>
				</div>
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat"><?php esc_html_e( 'Web Engineering', 'aanur' ); ?></h3>
					<ul class="aanur-tech-list">
						<li>WordPress (Custom Block &amp; Classic)</li>
						<li>Webflow CMS &amp; Interactions</li>
						<li>Next.js, React &amp; TypeScript</li>
						<li>PHP 8.4 &amp; REST / GraphQL</li>
					</ul>
				</div>
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat"><?php esc_html_e( 'Mobile Apps', 'aanur' ); ?></h3>
					<ul class="aanur-tech-list">
						<li>Flutter &amp; Dart</li>
						<li>Bloc &amp; Riverpod state</li>
						<li>Firebase &amp; SQLite</li>
						<li>Native platform bridges</li>
					</ul>
				</div>
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat"><?php esc_html_e( 'SEO &amp; Telemetry', 'aanur' ); ?></h3>
					<ul class="aanur-tech-list">
						<li>Google Search Console</li>
						<li>Screaming Frog SEO Spider</li>
						<li>Lighthouse &amp; PageSpeed</li>
						<li>Schema.org JSON-LD</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- Services FAQ -->
	<section class="wrap aanur-services-faq-section" style="margin-top: 100px;">
		<div class="g12">
			<div class="c5">
				<p class="label"><?php esc_html_e( 'Common Inquiries', 'aanur' ); ?></p>
				<h2 class="aanur-section-heading"><?php esc_html_e( 'Frequently asked questions about our services.', 'aanur' ); ?></h2>
				<p style="color: var(--aanur-muted); font-family: var(--aanur-font-body); font-size: 15px; margin-top: 16px;">
					<?php esc_html_e( 'Have a unique requirement or technical question? Feel free to reach out directly.', 'aanur' ); ?>
				</p>
				<div style="margin-top: 24px;">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="link">
						<?php esc_html_e( 'Speak with our product lead', 'aanur' ); ?> &rarr;
					</a>
				</div>
			</div>

			<div class="c7 aanur-faq-accordion">
				<details open>
					<summary><?php esc_html_e( 'Can we engage Aanur for just one discipline?', 'aanur' ); ?></summary>
					<p><?php esc_html_e( 'Absolutely. Many of our clients start with a 2-week Product Design sprint, an isolated technical SEO audit, or a custom Flutter plugin build before expanding into full-stack engagements.', 'aanur' ); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e( 'Do you collaborate with our existing in-house engineers?', 'aanur' ); ?></summary>
					<p><?php esc_html_e( 'Yes. We often act as an embedded strike team. We provide fully documented Figma design systems, frontend code slices, or API endpoints that your core engineering team can plug into effortlessly.', 'aanur' ); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e( 'How do you guarantee Core Web Vitals performance?', 'aanur' ); ?></summary>
					<p><?php esc_html_e( 'We build with modern performance fundamentals: self-hosted variable WOFF2 fonts with preloading, zero heavy third-party tracker bloat, explicit image aspect-ratios to prevent layout shifts (CLS = 0), and optimized server-side caching.', 'aanur' ); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e( 'What does post-launch support look like?', 'aanur' ); ?></summary>
					<p><?php esc_html_e( 'Every project build includes 30 days of comprehensive post-launch warranty covering bug fixes and browser adjustments. Following launch, we offer dedicated monthly retainers for continuous feature iteration and SEO growth.', 'aanur' ); ?></p>
				</details>
			</div>
		</div>
	</section>

	<!-- Bottom Discovery CTA -->
	<section class="wrap aanur-bottom-cta" style="margin-top: 120px;">
		<div class="aanur-bottom-cta-box">
			<div class="g12" style="align-items: center;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Get Started', 'aanur' ); ?></p>
					<h2 class="aanur-bottom-cta-title">
						<?php esc_html_e( 'Let’s architect your digital product.', 'aanur' ); ?>
					</h2>
					<p class="aanur-bottom-cta-text">
						<?php esc_html_e( 'Reach out with your goals and timeline. We will review your requirements and provide clear recommendations within 24 hours.', 'aanur' ); ?>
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
