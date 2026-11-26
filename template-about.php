<?php
/**
 * Template Name: Aanur About & Studio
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
					<p class="label" style="margin-bottom: 14px;"><?php esc_html_e( 'The Studio', 'aanur' ); ?></p>
					<h1 class="aanur-page-hero-title">
						<?php esc_html_e( 'Technology. Built for What’s Next.', 'aanur' ); ?>
					</h1>
				</div>
				<div class="c4">
					<p class="aanur-page-hero-desc">
						<?php esc_html_e( 'Aanur is a boutique digital product & engineering studio. We combine research-led UI/UX design, Flutter and WordPress development, and technical SEO under one accountable roof.', 'aanur' ); ?>
					</p>
				</div>
			</div>
		</div>
	</header>

	<!-- Studio Statement & Metrics -->
	<section class="wrap" style="margin-top: 60px;">
		<div class="aanur-statement-box">
			<div class="g12" style="align-items: start;">
				<div class="c8">
					<p class="label" style="color: var(--aanur-gradient-end); margin-bottom: 20px;"><?php esc_html_e( 'Our Purpose', 'aanur' ); ?></p>
					<blockquote class="aanur-statement-quote">
						&ldquo;<?php esc_html_e( 'Most growing companies juggle a designer, a dev shop, and an SEO agency, losing momentum and clarity at every handoff. Aanur owns the entire product lifecycle — so what we design is what we ship, and what we ship gets found.', 'aanur' ); ?>&rdquo;
					</blockquote>
				</div>
				<div class="c4">
					<div class="aanur-founder-card">
						<div class="aanur-founder-avatar-lg">KI</div>
						<div>
							<strong class="aanur-founder-name" style="display: block; font-size: 18px; font-weight: 600; color: var(--aanur-cream); margin-bottom: 2px;">Md. Khairul Islam</strong>
							<p class="aanur-founder-role"><?php esc_html_e( 'Founder & Product Lead', 'aanur' ); ?></p>
							<p style="font-size: 13px; color: var(--aanur-muted); line-height: 1.5; margin-top: 8px;">
								<?php esc_html_e( 'Guiding product design, cross-platform mobile engineering, and organic growth architectures for founders globally.', 'aanur' ); ?>
							</p>
						</div>
					</div>
				</div>
			</div>

			<!-- Studio Numbers Grid -->
			<div class="aanur-studio-stats-grid g12" style="margin-top: 64px; padding-top: 48px; border-top: 1px solid var(--aanur-hairline);">
				<div class="c3 aanur-stat-item">
					<span class="aanur-stat-big-val">2021</span>
					<span class="aanur-stat-big-lbl"><?php esc_html_e( 'Year Founded', 'aanur' ); ?></span>
				</div>
				<div class="c3 aanur-stat-item">
					<span class="aanur-stat-big-val">50+</span>
					<span class="aanur-stat-big-lbl"><?php esc_html_e( 'Products Shipped', 'aanur' ); ?></span>
				</div>
				<div class="c3 aanur-stat-item">
					<span class="aanur-stat-big-val">3 in 1</span>
					<span class="aanur-stat-big-lbl"><?php esc_html_e( 'Design &middot; Code &middot; SEO', 'aanur' ); ?></span>
				</div>
				<div class="c3 aanur-stat-item">
					<span class="aanur-stat-big-val">7</span>
					<span class="aanur-stat-big-lbl"><?php esc_html_e( 'Global Markets Served', 'aanur' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<!-- Studio Showreel Video Banner -->
	<section class="wrap" style="margin-top: 80px;">
		<div class="aanur-video-container" style="border-radius: 20px; overflow: hidden; border: 1px solid var(--aanur-hairline);">
			<video
				src="<?php echo esc_url( AANUR_URI . '/assets/media/reel.mp4' ); ?>"
				poster="<?php echo esc_url( AANUR_URI . '/assets/images/reel_poster.jpg' ); ?>"
				autoplay
				muted
				loop
				playsinline
				preload="metadata"
				aria-label="<?php esc_attr_e( 'Studio showreel showcase', 'aanur' ); ?>"
			></video>
			<div style="position: absolute; left: 24px; bottom: 20px; display: flex; gap: 12px; align-items: center;">
				<span class="aanur-video-badge"><?php esc_html_e( 'Aanur Studio Showreel', 'aanur' ); ?></span>
				<button type="button" class="btn aanur-sound-toggle" data-unmute-text="<?php esc_attr_e( 'Watch with sound', 'aanur' ); ?>" data-mute-text="<?php esc_attr_e( 'Mute sound', 'aanur' ); ?>" style="padding: 6px 14px; font-size: 12px; background: rgba(11, 13, 18, 0.85); border: 1px solid var(--aanur-hairline); color: var(--aanur-cream);">
					<?php esc_html_e( 'Watch with sound', 'aanur' ); ?>
				</button>
			</div>
		</div>
	</section>

	<!-- Core Studio Principles -->
	<section class="wrap aanur-principles-section" style="margin-top: 100px;">
		<div class="g12" style="align-items: end; margin-bottom: 48px;">
			<div class="c8">
				<p class="label"><?php esc_html_e( 'Our Principles', 'aanur' ); ?></p>
				<h2 class="aanur-section-heading"><?php esc_html_e( 'How we craft enduring software.', 'aanur' ); ?></h2>
			</div>
			<div class="c4">
				<p style="color: var(--aanur-muted); font-family: var(--aanur-font-body); font-size: 15px; margin: 0;">
					<?php esc_html_e( 'Four commitments that shape every line of code and every user interface we deliver.', 'aanur' ); ?>
				</p>
			</div>
		</div>

		<div class="g12 aanur-principles-grid">
			<div class="c6 aanur-principle-card">
				<span class="aanur-principle-num">01</span>
				<h3 class="aanur-principle-title"><?php esc_html_e( 'One Accountable Team', 'aanur' ); ?></h3>
				<p class="aanur-principle-desc">
					<?php esc_html_e( 'Design, engineering, and SEO are unified under one team. When the designers sit directly beside the software engineers, nothing gets lost in translation and execution speed doubles.', 'aanur' ); ?>
				</p>
			</div>
			<div class="c6 aanur-principle-card">
				<span class="aanur-principle-num">02</span>
				<h3 class="aanur-principle-title"><?php esc_html_e( 'Built to be Found', 'aanur' ); ?></h3>
				<p class="aanur-principle-desc">
					<?php esc_html_e( 'Every product ships with clean semantic markup, custom structured schema, and strict Core Web Vitals performance targets, so your business growth kicks off on launch day.', 'aanur' ); ?>
				</p>
			</div>
			<div class="c6 aanur-principle-card">
				<span class="aanur-principle-num">03</span>
				<h3 class="aanur-principle-title"><?php esc_html_e( 'Senior Maker Attention', 'aanur' ); ?></h3>
				<p class="aanur-principle-desc">
					<?php esc_html_e( 'You work directly with the product lead and experienced makers building your software every week. No junior agency handoffs, no middle management bloat.', 'aanur' ); ?>
				</p>
			</div>
			<div class="c6 aanur-principle-card">
				<span class="aanur-principle-num">04</span>
				<h3 class="aanur-principle-title"><?php esc_html_e( 'Engineered to Scale', 'aanur' ); ?></h3>
				<p class="aanur-principle-desc">
					<?php esc_html_e( 'We build maintainable codebases, comprehensive documentation, and atomic design systems that your in-house team can comfortably inherit and scale for years.', 'aanur' ); ?>
				</p>
			</div>
		</div>
	</section>

	<!-- Global Reach & Timezone Overlap -->
	<section class="wrap aanur-timezone-section" style="margin-top: 100px;">
		<div class="aanur-tech-box">
			<div class="g12" style="align-items: center; margin-bottom: 40px;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Global Collaboration', 'aanur' ); ?></p>
					<h2 class="aanur-section-heading"><?php esc_html_e( 'Working seamlessly across 7 time zones.', 'aanur' ); ?></h2>
				</div>
				<div class="c4">
					<p style="color: var(--aanur-muted); font-family: var(--aanur-font-body); font-size: 15px; margin: 0;">
						<?php esc_html_e( 'We manage scheduled overlap windows so collaboration is responsive and smooth regardless of where your team is headquartered.', 'aanur' ); ?>
					</p>
				</div>
			</div>

			<div class="g12 aanur-tech-grid">
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat"><?php esc_html_e( 'North America', 'aanur' ); ?></h3>
					<p style="font-size: 13px; color: var(--aanur-muted); margin: 6px 0 0;">
						<?php esc_html_e( 'United States (EST/PST) &middot; Canada', 'aanur' ); ?><br>
						<span style="color: var(--aanur-gradient-end); font-size: 12px;"><?php esc_html_e( 'Daily morning overlap & async video', 'aanur' ); ?></span>
					</p>
				</div>
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat"><?php esc_html_e( 'Europe & UK', 'aanur' ); ?></h3>
					<p style="font-size: 13px; color: var(--aanur-muted); margin: 6px 0 0;">
						<?php esc_html_e( 'United Kingdom &middot; Switzerland &middot; EU', 'aanur' ); ?><br>
						<span style="color: var(--aanur-gradient-end); font-size: 12px;"><?php esc_html_e( '4&ndash;6 hours daily real-time overlap', 'aanur' ); ?></span>
					</p>
				</div>
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat"><?php esc_html_e( 'Australia & NZ', 'aanur' ); ?></h3>
					<p style="font-size: 13px; color: var(--aanur-muted); margin: 6px 0 0;">
						<?php esc_html_e( 'Melbourne &middot; Sydney &middot; Auckland', 'aanur' ); ?><br>
						<span style="color: var(--aanur-gradient-end); font-size: 12px;"><?php esc_html_e( 'Full afternoon working overlap', 'aanur' ); ?></span>
					</p>
				</div>
				<div class="c3 aanur-tech-item">
					<h3 class="aanur-tech-cat"><?php esc_html_e( 'Asia', 'aanur' ); ?></h3>
					<p style="font-size: 13px; color: var(--aanur-muted); margin: 6px 0 0;">
						<?php esc_html_e( 'South Korea &middot; Japan &middot; Singapore', 'aanur' ); ?><br>
						<span style="color: var(--aanur-gradient-end); font-size: 12px;"><?php esc_html_e( 'Near synchronous collaboration', 'aanur' ); ?></span>
					</p>
				</div>
			</div>
		</div>
	</section>

	<!-- Quality Standards Certification -->
	<section class="wrap" style="margin-top: 80px;">
		<div class="aanur-standards-box">
			<div class="g12" style="align-items: center;">
				<div class="c6">
					<span class="label" style="color: var(--aanur-gradient-end);"><?php esc_html_e( 'Engineering Rigor', 'aanur' ); ?></span>
					<h2 style="font-size: 28px; font-weight: 600; color: var(--aanur-cream); margin: 12px 0 16px; letter-spacing: -0.02em;">
						<?php esc_html_e( 'We commit to strict performance and accessibility metrics on every build.', 'aanur' ); ?>
					</h2>
					<p style="color: var(--aanur-muted); font-size: 15px; line-height: 1.6; margin: 0;">
						<?php esc_html_e( 'Slow websites lose conversions, and inaccessible software excludes users. Every Aanur product is tested against rigorous lighthouse audits, color contrast algorithms, and screen reader tests before hitting production.', 'aanur' ); ?>
					</p>
				</div>
				<div class="c6">
					<div class="g12">
						<div class="c6" style="background: var(--aanur-card-dark); border: 1px solid var(--aanur-hairline); border-radius: 12px; padding: 24px; text-align: center;">
							<span style="font-size: 40px; font-weight: 700; color: #22D3EE; display: block; font-family: var(--aanur-font-heading);">&lt; 1.8s</span>
							<span style="font-size: 13px; color: var(--aanur-muted); font-weight: 500; text-transform: uppercase;"><?php esc_html_e( 'Largest Contentful Paint', 'aanur' ); ?></span>
						</div>
						<div class="c6" style="background: var(--aanur-card-dark); border: 1px solid var(--aanur-hairline); border-radius: 12px; padding: 24px; text-align: center;">
							<span style="font-size: 40px; font-weight: 700; color: #635BFF; display: block; font-family: var(--aanur-font-heading);">100%</span>
							<span style="font-size: 13px; color: var(--aanur-muted); font-weight: 500; text-transform: uppercase;"><?php esc_html_e( 'WCAG 2.2 AA Pass', 'aanur' ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Bottom Discovery CTA -->
	<section class="wrap aanur-bottom-cta" style="margin-top: 120px;">
		<div class="aanur-bottom-cta-box">
			<div class="g12" style="align-items: center;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Work With Us', 'aanur' ); ?></p>
					<h2 class="aanur-bottom-cta-title">
						<?php esc_html_e( 'Looking for a dedicated technical product partner?', 'aanur' ); ?>
					</h2>
					<p class="aanur-bottom-cta-text">
						<?php esc_html_e( 'Let’s discuss your vision and see how our integrated studio can help you launch faster and rank higher.', 'aanur' ); ?>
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
