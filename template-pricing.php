<?php
/**
 * Template Name: Aanur Pricing & Engagement
 * Template Post Type: page
 *
 * Senior Editorial Light pricing tiers mirroring the Homepage Pricing Table,
 * paired with a full capability matrix & transparent FAQ.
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

	<!-- 1. Editorial Pricing Hero -->
	<header class="aanur-sub-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>

			<div class="aanur-sub-hero-top">
				<div style="flex: 2 1 480px;">
					<span class="aanur-sub-eyebrow">
						<span class="aanur-sub-eyebrow-dot"></span>
						<?php esc_html_e( 'Engagement models · USD', 'aanur' ); ?>
					</span>
					<h1 class="aanur-sub-hero-title">
						<?php esc_html_e( 'Transparent investment. Zero hidden fees', 'aanur' ); ?><span style="color: #B8340A;">.</span>
					</h1>
				</div>

				<div class="aanur-sub-hero-rail">
					<p class="aanur-sub-lead">
						<?php esc_html_e( 'Fixed-scope milestones for clearly defined builds, or embedded monthly retainers for continuous product velocity. 100% source code transfer guaranteed.', 'aanur' ); ?>
					</p>
				</div>
			</div>
		</div>
	</header>

	<!-- 2. 3-Tier Pricing Grid (Matches Homepage Pricing 1:1) -->
	<section class="wrap" style="margin-top: 64px;" aria-label="<?php esc_attr_e( 'Pricing Packages', 'aanur' ); ?>">
		<div class="aanur-light-pricing-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">

			<!-- Tier 1: Sprint -->
			<div class="aanur-price-hover-card" style="background: #FFFFFF; border: 1px solid #E4E3DE; border-radius: 20px; padding: 36px; display: flex; flex-direction: column; justify-content: space-between;">
				<div>
					<span class="tag" style="margin-bottom: 14px;"><?php esc_html_e( 'Fast Impact · 2–4 Weeks', 'aanur' ); ?></span>
					<h2 class="d" style="margin: 0; font-size: 26px; font-weight: 700; color: #0B0D12;"><?php esc_html_e( 'Sprint', 'aanur' ); ?></h2>
					<p style="color: #4A4F5C; font-size: 15px; line-height: 1.55; margin-top: 8px;"><?php esc_html_e( 'Focused engagement for UI/UX audits, Figma prototypes, or Core Web Vitals fixes.', 'aanur' ); ?></p>
					<div class="d" style="font-size: 36px; font-weight: 700; margin-top: 24px; color: #0B0D12;">$4,500 – $7,500</div>
					<div style="font-size: 14px; color: #4A4F5C; margin-top: 4px;"><?php esc_html_e( 'per sprint · fixed scope', 'aanur' ); ?></div>

					<ul style="list-style: none; padding: 0; margin: 28px 0 0; display: flex; flex-direction: column; gap: 12px; font-size: 15px; color: #0B0D12;">
						<li>&#10003; <?php esc_html_e( 'UX, codebase, or Technical SEO audit', 'aanur' ); ?></li>
						<li>&#10003; <?php esc_html_e( 'Interactive Figma prototype or CWV overhaul', 'aanur' ); ?></li>
						<li>&#10003; <?php esc_html_e( 'Prioritized roadmap &amp; handoff specification', 'aanur' ); ?></li>
						<li>&#10003; <?php esc_html_e( 'Direct Slack communication with lead', 'aanur' ); ?></li>
					</ul>
				</div>
				<div class="aanur-price-static-action">
					<a href="<?php echo esc_url( home_url( '/contact/?plan=sprint' ) ); ?>" class="aanur-btn-outline-light" style="margin-top: 32px; width: 100%;">
						<?php esc_html_e( 'Book a sprint →', 'aanur' ); ?>
					</a>
				</div>
				<?php
				if ( function_exists( 'aanur_render_price_hover_overlay' ) ) {
					aanur_render_price_hover_overlay(
						__( 'Book a Free Call', 'aanur' ),
						home_url( '/contact/?plan=sprint' ),
						__( 'No fluff. Just fast, focused UX & SEO fixes. Unlimited clarity. Flat scope.', 'aanur' ),
						'Sprint',
						false
					);
				}
				?>
			</div>

			<!-- Tier 2: Product Build (Featured Dark) -->
			<div class="aanur-price-hover-card aanur-price-card is-featured" style="background: #0B0D12; color: #F4F3EF; border: 1px solid #0B0D12; border-radius: 20px; padding: 36px; display: flex; flex-direction: column; justify-content: space-between;">
				<div>
					<span style="display: inline-flex; font-size: 14px; font-weight: 600; padding: 6px 14px; border-radius: 999px; background: rgba(217, 67, 18, 0.22); color: #F4F3EF; border: 1px solid rgba(217, 67, 18, 0.55); margin-bottom: 14px;">
						<?php esc_html_e( 'Most Popular · End-to-End', 'aanur' ); ?>
					</span>
					<h2 class="d" style="margin: 0; font-size: 26px; font-weight: 700; color: #F4F3EF;"><?php esc_html_e( 'Product build', 'aanur' ); ?></h2>
					<p style="color: #AEB7C8; font-size: 15px; line-height: 1.55; margin-top: 8px;"><?php esc_html_e( 'Complete research, Figma design system, WordPress or Flutter engineering, and SEO launch.', 'aanur' ); ?></p>
					<div class="d" style="font-size: 36px; font-weight: 700; margin-top: 24px; color: #F4F3EF;">$12,000 – $28,000</div>
					<div style="font-size: 14px; color: #AEB7C8; margin-top: 4px;"><?php esc_html_e( 'per build · milestone based', 'aanur' ); ?></div>

					<ul style="list-style: none; padding: 0; margin: 28px 0 0; display: flex; flex-direction: column; gap: 12px; font-size: 15px; color: #F4F3EF;">
						<li>&#10003; <?php esc_html_e( 'Research-led UI/UX &amp; Figma system', 'aanur' ); ?></li>
						<li>&#10003; <?php esc_html_e( 'WordPress site or Flutter iOS/Android app', 'aanur' ); ?></li>
						<li>&#10003; <?php esc_html_e( 'Sub-1.8s LCP &amp; WCAG 2.2 AA accessibility', 'aanur' ); ?></li>
						<li>&#10003; <?php esc_html_e( 'JSON-LD schema &amp; 30-day launch warranty', 'aanur' ); ?></li>
						<li>&#10003; <?php esc_html_e( '100% IP &amp; source code ownership', 'aanur' ); ?></li>
					</ul>
				</div>
				<div class="aanur-price-static-action">
					<a href="<?php echo esc_url( home_url( '/contact/?plan=product-build' ) ); ?>" class="aanur-btn-primary-light" style="margin-top: 32px; width: 100%;">
						<?php esc_html_e( 'Start a build →', 'aanur' ); ?>
					</a>
				</div>
				<?php
				if ( function_exists( 'aanur_render_price_hover_overlay' ) ) {
					aanur_render_price_hover_overlay(
						__( 'Book a Free Call', 'aanur' ),
						home_url( '/contact/?plan=product-build' ),
						__( 'End-to-end Figma system + production engineering. Weekly demos, zero surprises.', 'aanur' ),
						'Product build',
						true
					);
				}
				?>
			</div>

			<!-- Tier 3: Retainer -->
			<div class="aanur-price-hover-card" style="background: #FFFFFF; border: 1px solid #E4E3DE; border-radius: 20px; padding: 36px; display: flex; flex-direction: column; justify-content: space-between;">
				<div>
					<span class="tag" style="margin-bottom: 14px;"><?php esc_html_e( 'Dedicated Pod · Monthly', 'aanur' ); ?></span>
					<h2 class="d" style="margin: 0; font-size: 26px; font-weight: 700; color: #0B0D12;"><?php esc_html_e( 'Retainer', 'aanur' ); ?></h2>
					<p style="color: #4A4F5C; font-size: 15px; line-height: 1.55; margin-top: 8px;"><?php esc_html_e( 'Embedded senior designer and engineering pod for ongoing roadmap execution.', 'aanur' ); ?></p>
					<div class="d" style="font-size: 36px; font-weight: 700; margin-top: 24px; color: #0B0D12;">$6,000 – $12,000</div>
					<div style="font-size: 14px; color: #4A4F5C; margin-top: 4px;"><?php esc_html_e( 'per month · flexible cadence', 'aanur' ); ?></div>

					<ul style="list-style: none; padding: 0; margin: 28px 0 0; display: flex; flex-direction: column; gap: 12px; font-size: 15px; color: #0B0D12;">
						<li>&#10003; <?php esc_html_e( 'Monthly sprint roadmap &amp; feature releases', 'aanur' ); ?></li>
						<li>&#10003; <?php esc_html_e( 'Design + Engineering + Technical SEO access', 'aanur' ); ?></li>
						<li>&#10003; <?php esc_html_e( 'Priority Slack channel &amp; SLA guarantee', 'aanur' ); ?></li>
						<li>&#10003; <?php esc_html_e( 'Monthly speed &amp; ranking telemetry report', 'aanur' ); ?></li>
					</ul>
				</div>
				<div class="aanur-price-static-action">
					<a href="<?php echo esc_url( home_url( '/contact/?plan=retainer' ) ); ?>" class="aanur-btn-outline-light" style="margin-top: 32px; width: 100%;">
						<?php esc_html_e( 'Inquire on retainer →', 'aanur' ); ?>
					</a>
				</div>
				<?php
				if ( function_exists( 'aanur_render_price_hover_overlay' ) ) {
					aanur_render_price_hover_overlay(
						__( 'Book a Free Call', 'aanur' ),
						home_url( '/contact/?plan=retainer' ),
						__( 'Embedded senior design, dev & SEO pod. Predictable monthly velocity.', 'aanur' ),
						'Retainer',
						false
					);
				}
				?>
			</div>

		</div>

		<?php $portal_url = get_theme_mod( 'aanur_portal_url', 'https://portal.aanur.com' ); ?>
		<?php if ( ! empty( $portal_url ) ) : ?>
		<div class="aanur-light-card" style="margin-top: 24px; padding: 24px 28px; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;">
			<div>
				<strong class="d" style="font-size: 19px; color: #0B0D12; display: block;"><?php esc_html_e( 'Order Management &amp; Verified Review Portal', 'aanur' ); ?></strong>
				<span style="font-size: 15px; color: #4A4F5C;"><?php esc_html_e( 'Ready to book a scoped gig, manage active milestones, or leave a verified review?', 'aanur' ); ?></span>
			</div>
			<a href="<?php echo esc_url( trailingslashit( $portal_url ) . 'services/' ); ?>" target="_blank" rel="noopener noreferrer" class="aanur-btn-outline-light">
				<?php esc_html_e( 'Open Client Portal (portal.aanur.com) ↗', 'aanur' ); ?>
			</a>
		</div>
		<?php endif; ?>
	</section>

	<!-- 3. Transparent Comparison Matrix -->
	<section class="wrap" style="margin-top: 80px;" aria-label="<?php esc_attr_e( 'Plan Feature Comparison', 'aanur' ); ?>">
		<div class="aanur-light-card" style="overflow-x: auto;">
			<h2 class="d" style="margin: 0 0 24px; font-size: 28px; font-weight: 700; color: #0B0D12;">
				<?php esc_html_e( 'Compare engagement capabilities', 'aanur' ); ?><span style="color: #B8340A;">.</span>
			</h2>
			<table style="width: 100%; border-collapse: collapse; min-width: 600px; font-size: 15px;">
				<thead>
					<tr style="border-bottom: 2px solid #E4E3DE; text-align: left;">
						<th style="padding: 14px 12px; color: #0B0D12;"><?php esc_html_e( 'Deliverable / Standard', 'aanur' ); ?></th>
						<th style="padding: 14px 12px; text-align: center; color: #0B0D12;"><?php esc_html_e( 'Sprint', 'aanur' ); ?></th>
						<th style="padding: 14px 12px; text-align: center; color: #B8340A;"><?php esc_html_e( 'Product Build', 'aanur' ); ?></th>
						<th style="padding: 14px 12px; text-align: center; color: #0B0D12;"><?php esc_html_e( 'Retainer', 'aanur' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
					$rows = array(
						array( __( 'Direct senior lead access (Slack / Loom)', 'aanur' ), '&#10003;', '&#10003;', '&#10003;' ),
						array( __( '100% Figma &amp; source repository ownership', 'aanur' ), '&#10003;', '&#10003;', '&#10003;' ),
						array( __( 'Full production engineering &amp; launch QA', 'aanur' ), '&mdash;', '&#10003;', '&#10003;' ),
						array( __( 'Sub-1.8s LCP &amp; WCAG 2.2 AA validation', 'aanur' ), '&mdash;', '&#10003;', '&#10003;' ),
						array( __( 'Ongoing monthly SEO &amp; conversion optimization', 'aanur' ), '&mdash;', '&mdash;', '&#10003;' ),
					);
					foreach ( $rows as $row ) :
					?>
					<tr style="border-bottom: 1px solid #E4E3DE;">
						<td style="padding: 14px 12px; color: #0B0D12; font-weight: 500;"><?php echo wp_kses_post( $row[0] ); ?></td>
						<td style="padding: 14px 12px; text-align: center; color: #4A4F5C;"><?php echo wp_kses_post( $row[1] ); ?></td>
						<td style="padding: 14px 12px; text-align: center; color: #B8340A; font-weight: 700;"><?php echo wp_kses_post( $row[2] ); ?></td>
						<td style="padding: 14px 12px; text-align: center; color: #4A4F5C;"><?php echo wp_kses_post( $row[3] ); ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</section>

	<?php aanur_render_bottom_cta(
		__( 'Need a custom fixed-scope estimate', 'aanur' ),
		__( 'Share your product goals and target launch date. We send clear sprint pricing within 24 hours.', 'aanur' ),
		__( 'Custom estimate', 'aanur' )
	); ?>

</main>

<?php
}

get_footer();
