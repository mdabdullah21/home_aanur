<?php
/**
 * Template Name: Aanur About & Studio
 * Template Post Type: page
 *
 * Senior Editorial Light studio philosophy, founder leadership & quality benchmarks.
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

<main id="primary" class="aanur-light-main">

	<!-- 1. Editorial Studio Hero -->
	<header class="aanur-sub-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>

			<div class="aanur-sub-hero-top">
				<div style="flex: 2 1 480px;">
					<span class="aanur-sub-eyebrow">
						<span class="aanur-sub-eyebrow-dot"></span>
						<?php esc_html_e( 'The Studio', 'aanur' ); ?>
					</span>
					<h1 class="aanur-sub-hero-title">
						<?php esc_html_e( 'Technology. Built for what’s next', 'aanur' ); ?><span style="color: #B8340A;">.</span>
					</h1>
				</div>

				<div class="aanur-sub-hero-rail">
					<p class="aanur-sub-lead">
						<?php esc_html_e( 'Aanur is an independent product design and engineering studio unifying UI/UX, WordPress, Flutter apps, and technical SEO under one accountable team.', 'aanur' ); ?>
					</p>
					<div class="aanur-sub-actions">
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="aanur-btn-primary-light">
							<?php esc_html_e( 'Book a discovery call →', 'aanur' ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</header>

	<!-- 2. Studio Manifesto & Founder Note -->
	<section class="wrap" style="margin-top: 64px;" aria-label="<?php esc_attr_e( 'Studio Manifesto', 'aanur' ); ?>">
		<div class="aanur-light-card" style="padding: clamp(28px, 4.5vw, 52px);">
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px; align-items: start;">
				<div style="grid-column: span 1;">
					<span style="font-size: 14px; font-weight: 600; color: #B8340A; display: block; margin-bottom: 16px;"><?php esc_html_e( 'Our Purpose', 'aanur' ); ?></span>
					<blockquote class="d" style="margin: 0; font-size: clamp(24px, 2.8vw, 34px); font-weight: 700; line-height: 1.2; letter-spacing: -0.02em; color: #0B0D12;">
						&ldquo;<?php esc_html_e( 'Most growing teams juggle a designer, a dev shop, and an SEO agency—losing clarity at every handoff. Aanur owns the full product cycle so what we design is what ships, and what ships gets found.', 'aanur' ); ?>&rdquo;
					</blockquote>
				</div>

				<div style="background: #F4F3EF; border: 1px solid #E4E3DE; border-radius: 16px; padding: 28px;">
					<div style="display: flex; align-items: center; gap: 14px; margin-bottom: 14px;">
						<div style="width: 52px; height: 52px; border-radius: 50%; background: #0B0D12; color: #F4F3EF; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 18px; flex-shrink: 0;">KI</div>
						<div>
							<strong style="display: block; font-size: 18px; color: #0B0D12;">Md. Khairul Islam</strong>
							<span style="font-size: 14px; color: #B8340A; font-weight: 600;"><?php esc_html_e( 'Founder &amp; Product Lead', 'aanur' ); ?></span>
						</div>
					</div>
					<p style="margin: 0; font-size: 15px; color: #3A3F4B; line-height: 1.65;">
						<?php esc_html_e( 'Partnering directly with founders and product leaders across the US, UK, Europe, Australia, Switzerland &amp; Korea since 2020.', 'aanur' ); ?>
					</p>
				</div>
			</div>

			<!-- Key Studio Numbers -->
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 24px; margin-top: 40px; padding-top: 32px; border-top: 1px solid #E4E3DE;">
				<div>
					<span class="d" style="font-size: 44px; font-weight: 700; color: #0B0D12; display: block; line-height: 1;">4</span>
					<span style="font-size: 14px; color: #4A4F5C; display: block; margin-top: 6px;"><?php esc_html_e( 'Core disciplines in-house', 'aanur' ); ?></span>
				</div>
				<div>
					<span class="d" style="font-size: 44px; font-weight: 700; color: #0B0D12; display: block; line-height: 1;">Weekly</span>
					<span style="font-size: 14px; color: #4A4F5C; display: block; margin-top: 6px;"><?php esc_html_e( 'Recorded staging demos', 'aanur' ); ?></span>
				</div>
				<div>
					<span class="d" style="font-size: 44px; font-weight: 700; color: #0B0D12; display: block; line-height: 1;">96+</span>
					<span style="font-size: 14px; color: #4A4F5C; display: block; margin-top: 6px;"><?php esc_html_e( 'Verified client reviews (4.9 ★)', 'aanur' ); ?></span>
				</div>
				<div>
					<span class="d" style="font-size: 44px; font-weight: 700; color: #0B0D12; display: block; line-height: 1;">100%</span>
					<span style="font-size: 14px; color: #4A4F5C; display: block; margin-top: 6px;"><?php esc_html_e( 'IP &amp; source ownership', 'aanur' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. Why Teams Switch to Aanur (4 Principles) -->
	<section class="wrap" style="margin-top: 88px;" aria-label="<?php esc_attr_e( 'How Aanur Works Differently', 'aanur' ); ?>">
		<div class="aanur-section-head-split">
			<div>
				<span style="font-size: 14px; font-weight: 600; color: #B8340A;"><?php esc_html_e( 'Why Founders Choose Us', 'aanur' ); ?></span>
				<h2 class="aanur-section-display" style="margin-top: 8px;">
					<?php esc_html_e( 'Built to eliminate agency bloat', 'aanur' ); ?><span style="color: #B8340A;">.</span>
				</h2>
			</div>
		</div>

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
			<?php
			$pillars_about = array(
				array( '01', __( '4 in 1 accountability', 'aanur' ), __( 'Design, WordPress, Flutter mobile, and Technical SEO live in one tight pod — zero finger-pointing across vendors.', 'aanur' ) ),
				array( '02', __( 'Speed & accessibility default', 'aanur' ), __( 'Sub-1.8s LCP and WCAG 2.2 AA compliance are engineered from commit one, never patched right before launch.', 'aanur' ) ),
				array( '03', __( 'Talk straight to the builders', 'aanur' ), __( 'No layers of account managers. You message the designer and lead developer directly in Slack and Notion.', 'aanur' ) ),
				array( '04', __( 'Calm async global cadence', 'aanur' ), __( 'Consistent time-zone overlap across North America, Europe & APAC paired with Loom walkthroughs every Friday.', 'aanur' ) ),
			);
			foreach ( $pillars_about as $pa ) :
			?>
			<div class="aanur-light-card">
				<span style="font-size: 14px; font-weight: 700; color: #B8340A;"><?php echo esc_html( $pa[0] ); ?></span>
				<h3 class="d" style="margin: 12px 0 10px; font-size: 22px; font-weight: 700; color: #0B0D12;"><?php echo esc_html( $pa[1] ); ?></h3>
				<p style="margin: 0; font-size: 15px; line-height: 1.65; color: #4A4F5C;"><?php echo esc_html( $pa[2] ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 4. Signature Dark Contrast Performance & Accessibility Benchmarks -->
	<section class="wrap" style="margin-top: 88px;" aria-label="<?php esc_attr_e( 'Quality Benchmarks', 'aanur' ); ?>">
		<div class="aanur-dark-band" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px; align-items: center;">
			<div>
				<span style="font-size: 14px; font-weight: 600; color: #D94312;"><?php esc_html_e( 'Engineering Benchmarks', 'aanur' ); ?></span>
				<h2 class="d" style="margin: 10px 0 16px; font-size: clamp(28px, 3.6vw, 42px); font-weight: 700; line-height: 1.08; color: #F4F3EF;">
					<?php esc_html_e( 'Speed and accessibility are not optional add-ons', 'aanur' ); ?><span style="color: #D94312;">.</span>
				</h2>
				<p style="margin: 0; font-size: 16px; line-height: 1.65; color: #AEB7C8;">
					<?php esc_html_e( 'Slow sites bleed conversions and inaccessible interfaces exclude users. Every Aanur launch passes real-device Lighthouse and screen-reader audits before shipping.', 'aanur' ); ?>
				</p>
			</div>

			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px;">
				<div class="aanur-dark-band-surface" style="text-align: center;">
					<span class="d" style="font-size: 40px; font-weight: 700; color: #D94312; display: block;">&lt; 1.8s</span>
					<span style="font-size: 14px; color: #AEB7C8; display: block; margin-top: 6px;"><?php esc_html_e( 'Largest Contentful Paint', 'aanur' ); ?></span>
				</div>
				<div class="aanur-dark-band-surface" style="text-align: center;">
					<span class="d" style="font-size: 40px; font-weight: 700; color: #F4F3EF; display: block;">100%</span>
					<span style="font-size: 14px; color: #AEB7C8; display: block; margin-top: 6px;"><?php esc_html_e( 'WCAG 2.2 AA Verification', 'aanur' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<?php aanur_render_related_disciplines(); ?>

	<?php aanur_render_bottom_cta(
		__( 'Ready to partner with one accountable studio', 'aanur' ),
		__( 'Book a 30-minute discovery call directly with Khairul and our engineering lead.', 'aanur' ),
		__( 'Work with us', 'aanur' )
	); ?>

</main>

<?php
}

get_footer();
