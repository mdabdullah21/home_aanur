<?php
/**
 * Template Name: Aanur Single Case Study
 * Template Post Type: page
 *
 * Senior Editorial Light layout for deep-dive project case studies.
 *
 * @package Aanur
 */

get_header();

if ( have_posts() && strlen( trim( get_the_content() ) ) > 20 && class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->db->is_built_with_elementor( get_the_ID() ) ) {
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
} else {
?>

<main id="primary" class="aanur-light-main">
	<article class="aanur-case-study-single">

		<!-- 1. Editorial Case Study Hero -->
		<header class="aanur-sub-hero">
			<div class="wrap">
				<?php aanur_breadcrumbs(); ?>

				<div class="aanur-sub-hero-top">
					<div style="flex: 2 1 500px;">
						<div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px;">
							<span class="tag" style="background: rgba(232, 70, 26, 0.1); border-color: rgba(232, 70, 26, 0.35); color: #B8340A; font-weight: 600;">
								<?php esc_html_e( 'Compliance SaaS', 'aanur' ); ?>
							</span>
							<span class="tag"><?php esc_html_e( 'Product Design', 'aanur' ); ?></span>
							<span class="tag"><?php esc_html_e( 'Technical SEO', 'aanur' ); ?></span>
						</div>

						<h1 class="aanur-sub-hero-title" style="max-width: 16ch;">
							<?php esc_html_e( 'Audit Shortcut — Turning manual compliance workflows into calm automation', 'aanur' ); ?><span style="color: #B8340A;">.</span>
						</h1>
					</div>

					<div class="aanur-sub-hero-rail">
						<div class="aanur-light-card" style="padding: 24px;">
							<div style="display: grid; gap: 12px;">
								<div style="display: flex; justify-content: space-between; border-bottom: 1px solid #E4E3DE; padding-bottom: 10px;">
									<span style="font-size: 14px; color: #4A4F5C;"><?php esc_html_e( 'Client', 'aanur' ); ?></span>
									<strong style="font-size: 14px; color: #0B0D12;">Audit Shortcut (USA)</strong>
								</div>
								<div style="display: flex; justify-content: space-between; border-bottom: 1px solid #E4E3DE; padding-bottom: 10px;">
									<span style="font-size: 14px; color: #4A4F5C;"><?php esc_html_e( 'Timeline', 'aanur' ); ?></span>
									<strong style="font-size: 14px; color: #0B0D12;">12 Weeks</strong>
								</div>
								<div style="display: flex; justify-content: space-between;">
									<span style="font-size: 14px; color: #4A4F5C;"><?php esc_html_e( 'Live Product', 'aanur' ); ?></span>
									<a href="https://auditshortcut.com" target="_blank" rel="noopener noreferrer" style="font-size: 14px; font-weight: 600; color: #B8340A; text-decoration: none;">
										auditshortcut.com &#8599;
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</header>

		<!-- 2. Browser-Framed Visual Showcase -->
		<div class="wrap" style="margin-top: 48px;">
			<div class="aanur-case-mockup-frame">
				<div class="aanur-case-browser-bar">
					<span class="aanur-case-dot dot-red"></span>
					<span class="aanur-case-dot dot-yellow"></span>
					<span class="aanur-case-dot dot-green"></span>
					<span class="aanur-case-url-badge">auditshortcut.com</span>
				</div>
				<div class="aanur-case-scroll-viewport" style="height: 460px;">
					<img src="<?php echo esc_url( AANUR_URI . '/assets/images/case-studies/audit-shortcut.jpg' ); ?>"
					     alt="<?php esc_attr_e( 'Audit Shortcut automated compliance platform interface', 'aanur' ); ?>"
					     class="aanur-case-scroll-img"
					     loading="eager"
					     fetchpriority="high"
					     width="1200"
					     height="3200">
					<div class="aanur-case-scroll-hint">
						<span><?php esc_html_e( 'Hover to scroll', 'aanur' ); ?></span> &darr;
					</div>
				</div>
			</div>
		</div>

		<!-- 3. Impact Metrics Strip -->
		<section class="wrap" style="margin-top: 48px;" aria-label="<?php esc_attr_e( 'Project Outcomes', 'aanur' ); ?>">
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
				<div class="aanur-light-card" style="padding: 24px;">
					<span class="d" style="font-size: 40px; font-weight: 700; color: #B8340A; display: block;">+185%</span>
					<strong style="display: block; font-size: 15px; color: #0B0D12; margin-top: 6px;"><?php esc_html_e( 'Demo Conversion Rate', 'aanur' ); ?></strong>
					<p style="margin: 6px 0 0; font-size: 14px; color: #4A4F5C; line-height: 1.5;"><?php esc_html_e( 'Achieved within 60 days of new product positioning & onboarding.', 'aanur' ); ?></p>
				</div>
				<div class="aanur-light-card" style="padding: 24px;">
					<span class="d" style="font-size: 40px; font-weight: 700; color: #0B0D12; display: block;">1.2s</span>
					<strong style="display: block; font-size: 15px; color: #0B0D12; margin-top: 6px;"><?php esc_html_e( 'Mobile LCP Speed', 'aanur' ); ?></strong>
					<p style="margin: 6px 0 0; font-size: 14px; color: #4A4F5C; line-height: 1.5;"><?php esc_html_e( 'Engineered with semantic markup & zero layout shift.', 'aanur' ); ?></p>
				</div>
				<div class="aanur-light-card" style="padding: 24px;">
					<span class="d" style="font-size: 40px; font-weight: 700; color: #0B0D12; display: block;">62%</span>
					<strong style="display: block; font-size: 15px; color: #0B0D12; margin-top: 6px;"><?php esc_html_e( 'Faster Audit Prep', 'aanur' ); ?></strong>
					<p style="margin: 6px 0 0; font-size: 14px; color: #4A4F5C; line-height: 1.5;"><?php esc_html_e( 'Teams complete recurring readiness checks in minutes instead of hours.', 'aanur' ); ?></p>
				</div>
				<div class="aanur-light-card" style="padding: 24px;">
					<span class="d" style="font-size: 40px; font-weight: 700; color: #0B0D12; display: block;">100%</span>
					<strong style="display: block; font-size: 15px; color: #0B0D12; margin-top: 6px;"><?php esc_html_e( 'WCAG 2.2 AA Score', 'aanur' ); ?></strong>
					<p style="margin: 6px 0 0; font-size: 14px; color: #4A4F5C; line-height: 1.5;"><?php esc_html_e( 'Verified keyboard navigation & accessible contrast ratios.', 'aanur' ); ?></p>
				</div>
			</div>
		</section>

		<!-- 4. Editorial Case Narrative -->
		<section class="wrap" style="margin-top: 72px;">
			<div style="display: grid; grid-template-columns: minmax(220px, 280px) minmax(0, 1fr); gap: 56px; align-items: start;" class="aanur-cs-layout-split">
				<aside style="position: sticky; top: 32px;" class="hide-m">
					<div class="aanur-light-card" style="padding: 24px;">
						<span style="font-size: 14px; font-weight: 600; color: #B8340A; display: block; margin-bottom: 14px;"><?php esc_html_e( 'Case Study Index', 'aanur' ); ?></span>
						<ul style="list-style: none; padding: 0; margin: 0; display: grid; gap: 10px; font-size: 14px;">
							<li><a href="#challenge" style="color: #0B0D12; font-weight: 500;">01. <?php esc_html_e( 'The Challenge', 'aanur' ); ?></a></li>
							<li><a href="#architecture" style="color: #0B0D12; font-weight: 500;">02. <?php esc_html_e( 'Design System', 'aanur' ); ?></a></li>
							<li><a href="#results" style="color: #0B0D12; font-weight: 500;">03. <?php esc_html_e( 'Engineering &amp; SEO', 'aanur' ); ?></a></li>
						</ul>
					</div>
				</aside>

				<div class="aanur-cs-prose" style="display: grid; gap: 48px;">
					<section id="challenge">
						<span style="font-size: 14px; font-weight: 600; color: #B8340A;">01. <?php esc_html_e( 'The Challenge', 'aanur' ); ?></span>
						<h2 class="d" style="margin: 8px 0 16px; font-size: 32px; font-weight: 700; color: #0B0D12;">
							<?php esc_html_e( 'Eliminating spreadsheet fatigue across compliance teams.', 'aanur' ); ?>
						</h2>
						<p style="font-size: 17px; line-height: 1.7; color: #3A3F4B; max-width: 72ch;">
							<?php esc_html_e( 'Audit Shortcut needed to explain an advanced compliance automation engine clearly in under five seconds — while providing enterprise buyers interactive proof of live dashboard workflows.', 'aanur' ); ?>
						</p>
					</section>

					<section id="architecture">
						<span style="font-size: 14px; font-weight: 600; color: #B8340A;">02. <?php esc_html_e( 'Design System &amp; Conversion UX', 'aanur' ); ?></span>
						<h2 class="d" style="margin: 8px 0 16px; font-size: 32px; font-weight: 700; color: #0B0D12;">
							<?php esc_html_e( 'Modular tokens engineered for rapid iteration.', 'aanur' ); ?>
						</h2>
						<p style="font-size: 17px; line-height: 1.7; color: #3A3F4B; max-width: 72ch;">
							<?php esc_html_e( 'We unified the brand palette, interactive pricing comparators, and customer FAQ schema under a single Figma token library that mapped cleanly into semantic code.', 'aanur' ); ?>
						</p>
					</section>

					<section id="results" class="aanur-dark-band" style="padding: 36px;">
						<span style="font-size: 14px; font-weight: 600; color: #D94312;">03. <?php esc_html_e( 'Engineering &amp; Technical SEO', 'aanur' ); ?></span>
						<h2 class="d" style="margin: 8px 0 14px; font-size: 28px; font-weight: 700; color: #F4F3EF;">
							<?php esc_html_e( 'Built to rank cleanly from launch week.', 'aanur' ); ?>
						</h2>
						<p style="margin: 0; font-size: 16px; line-height: 1.65; color: #AEB7C8; max-width: 68ch;">
							<?php esc_html_e( 'Structured JSON-LD entities, clean heading hierarchy, self-hosted WOFF2 typography, and zero layout shift delivered near-instant mobile performance.', 'aanur' ); ?>
						</p>
					</section>
				</div>
			</div>
		</section>

		<?php aanur_render_related_disciplines(); ?>

		<?php aanur_render_bottom_cta(
			__( 'Want outcomes like Audit Shortcut for your product', 'aanur' ),
			__( 'Let’s scope your UI/UX, engineering, and organic growth priorities in one focused discovery call.', 'aanur' ),
			__( 'Start a project', 'aanur' )
		); ?>

	</article>
</main>

<?php
}

get_footer();
