<?php
/**
 * Template Name: Aanur Process & Methodology
 * Template Post Type: page
 *
 * Senior Editorial Light walkthrough of Aanur Studio's 4-step sprint delivery model.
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

$phases = array(
	array(
		'step'  => '01',
		'name'  => __( 'Align', 'aanur' ),
		'time'  => __( 'Week 1', 'aanur' ),
		'title' => __( 'Product framing &amp; technical architecture', 'aanur' ),
		'desc'  => __( 'We audit your current product, clarify conversion metrics, map core user journeys, and lock architecture choices before pushing a single pixel.', 'aanur' ),
		'out'   => array( __( 'Scope &amp; PRD', 'aanur' ), __( 'User Flows', 'aanur' ), __( 'Fixed Sprint Roadmap', 'aanur' ) ),
	),
	array(
		'step'  => '02',
		'name'  => __( 'Design', 'aanur' ),
		'time'  => __( 'Weeks 2–4', 'aanur' ),
		'title' => __( 'Tokenized Figma systems &amp; prototypes', 'aanur' ),
		'desc'  => __( 'High-contrast typography, reusable component variables, mobile-first breakpoints, and interactive prototypes verified against real users.', 'aanur' ),
		'out'   => array( __( 'Figma Library', 'aanur' ), __( 'Design Tokens', 'aanur' ), __( 'WCAG 2.2 AA Audit', 'aanur' ) ),
	),
	array(
		'step'  => '03',
		'name'  => __( 'Build', 'aanur' ),
		'time'  => __( 'Weeks 5–9', 'aanur' ),
		'title' => __( 'Semantic engineering &amp; weekly demos', 'aanur' ),
		'desc'  => __( 'Clean WordPress/Webflow builds or 60fps Flutter mobile apps shipped to staging every Friday with recorded Loom walkthroughs.', 'aanur' ),
		'out'   => array( __( 'Live Staging URL', 'aanur' ), __( 'Git Repository', 'aanur' ), __( 'Automated QA', 'aanur' ) ),
	),
	array(
		'step'  => '04',
		'name'  => __( 'Grow', 'aanur' ),
		'time'  => __( 'Launch &amp; Beyond', 'aanur' ),
		'title' => __( 'Zero-drop launch, schema &amp; 30-day warranty', 'aanur' ),
		'desc'  => __( 'Strict Core Web Vitals checks, JSON-LD rich schema, Search Console telemetry, and 30 days of included post-launch support.', 'aanur' ),
		'out'   => array( __( 'JSON-LD Schema', 'aanur' ), __( 'Sub-1.8s LCP Check', 'aanur' ), __( '100% IP Handover', 'aanur' ) ),
	),
);
?>

<main id="primary" class="aanur-light-main">

	<!-- 1. Editorial Process Hero -->
	<header class="aanur-sub-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>

			<div class="aanur-sub-hero-top">
				<div style="flex: 2 1 480px;">
					<span class="aanur-sub-eyebrow">
						<span class="aanur-sub-eyebrow-dot"></span>
						<?php esc_html_e( 'How we work', 'aanur' ); ?>
					</span>
					<h1 class="aanur-sub-hero-title">
						<?php esc_html_e( 'Predictable delivery. No telephone games', 'aanur' ); ?><span style="color: #B8340A;">.</span>
					</h1>
				</div>

				<div class="aanur-sub-hero-rail">
					<p class="aanur-sub-lead">
						<?php esc_html_e( 'Weekly video demos, a shared Notion sprint board, and direct Slack access to the designers and engineers building your product.', 'aanur' ); ?>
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

	<!-- 2. Highlight Commitments Strip -->
	<section class="wrap" style="margin-top: 56px;" aria-label="<?php esc_attr_e( 'Delivery Commitments', 'aanur' ); ?>">
		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
			<div class="aanur-light-card" style="padding: 24px;">
				<span class="d" style="font-size: 32px; font-weight: 700; color: #B8340A; display: block;">Weekly</span>
				<strong style="display: block; font-size: 15px; color: #0B0D12; margin-top: 6px;"><?php esc_html_e( 'Recorded Staging Demos', 'aanur' ); ?></strong>
				<p style="margin: 6px 0 0; font-size: 14px; color: #4A4F5C; line-height: 1.5;"><?php esc_html_e( 'Inspect real working software every week — not status slide decks.', 'aanur' ); ?></p>
			</div>
			<div class="aanur-light-card" style="padding: 24px;">
				<span class="d" style="font-size: 32px; font-weight: 700; color: #0B0D12; display: block;">Direct</span>
				<strong style="display: block; font-size: 15px; color: #0B0D12; margin-top: 6px;"><?php esc_html_e( 'Senior Maker Slack', 'aanur' ); ?></strong>
				<p style="margin: 6px 0 0; font-size: 14px; color: #4A4F5C; line-height: 1.5;"><?php esc_html_e( 'Talk straight to the lead designer and developer handling your codebase.', 'aanur' ); ?></p>
			</div>
			<div class="aanur-light-card" style="padding: 24px;">
				<span class="d" style="font-size: 32px; font-weight: 700; color: #0B0D12; display: block;">100%</span>
				<strong style="display: block; font-size: 15px; color: #0B0D12; margin-top: 6px;"><?php esc_html_e( 'IP &amp; Git Ownership', 'aanur' ); ?></strong>
				<p style="margin: 6px 0 0; font-size: 14px; color: #4A4F5C; line-height: 1.5;"><?php esc_html_e( 'Full repository, Figma tokens, and accounts transferred directly to you.', 'aanur' ); ?></p>
			</div>
			<div class="aanur-light-card" style="padding: 24px;">
				<span class="d" style="font-size: 32px; font-weight: 700; color: #0B0D12; display: block;">30 Days</span>
				<strong style="display: block; font-size: 15px; color: #0B0D12; margin-top: 6px;"><?php esc_html_e( 'Post-Launch Warranty', 'aanur' ); ?></strong>
				<p style="margin: 6px 0 0; font-size: 14px; color: #4A4F5C; line-height: 1.5;"><?php esc_html_e( 'Included production monitoring and refinement after launch day.', 'aanur' ); ?></p>
			</div>
		</div>
	</section>

	<!-- 3. Numbered 4-Phase Sprint Timeline -->
	<section class="wrap" style="margin-top: 80px;" aria-label="<?php esc_attr_e( 'Sprint Phases', 'aanur' ); ?>">
		<div style="display: grid; gap: 20px;">
			<?php foreach ( $phases as $ph ) : ?>
			<article class="aanur-light-card" style="padding: clamp(24px, 3.5vw, 36px);">
				<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 28px; align-items: center;">
					<div>
						<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
							<span style="font-size: 15px; font-weight: 700; color: #B8340A;"><?php echo esc_html( $ph['step'] . ' · ' . $ph['name'] ); ?></span>
							<span class="tag"><?php echo esc_html( $ph['time'] ); ?></span>
						</div>
						<h2 class="d" style="margin: 0; font-size: clamp(24px, 2.8vw, 32px); font-weight: 700; color: #0B0D12;">
							<?php echo wp_kses_post( $ph['title'] ); ?>
						</h2>
					</div>
					<div>
						<p style="margin: 0 0 16px; font-size: 15px; line-height: 1.65; color: #3A3F4B;">
							<?php echo esc_html( $ph['desc'] ); ?>
						</p>
						<div style="display: flex; gap: 8px; flex-wrap: wrap;">
							<?php foreach ( $ph['out'] as $o ) : ?>
								<span class="tag"><?php echo wp_kses_post( $o ); ?></span>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 4. Dark Contrast Weekly Cadence Band -->
	<section class="wrap" style="margin-top: 88px;" aria-label="<?php esc_attr_e( 'Global Timezone Rhythm', 'aanur' ); ?>">
		<div class="aanur-dark-band" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 36px; align-items: center;">
			<div>
				<span style="font-size: 14px; font-weight: 600; color: #D94312;"><?php esc_html_e( 'Async &amp; Overlap', 'aanur' ); ?></span>
				<h2 class="d" style="margin: 10px 0 14px; font-size: clamp(28px, 3.6vw, 42px); font-weight: 700; line-height: 1.08; color: #F4F3EF;">
					<?php esc_html_e( 'Seamless cadence across US, UK, EU &amp; APAC time zones.', 'aanur' ); ?>
				</h2>
				<p style="margin: 0; font-size: 16px; line-height: 1.65; color: #AEB7C8;">
					<?php esc_html_e( 'Written technical updates every morning, live working links on staging, and scheduled overlap hours so your team never waits on timezone handoffs.', 'aanur' ); ?>
				</p>
			</div>
			<div style="display: grid; gap: 12px;">
				<div class="aanur-dark-band-surface">
					<strong style="color: #F4F3EF; display: block; margin-bottom: 4px;"><?php esc_html_e( 'Shared Notion &amp; Linear Board', 'aanur' ); ?></strong>
					<span style="font-size: 14px; color: #AEB7C8;"><?php esc_html_e( 'Live sprint visibility with clear owners and ship dates.', 'aanur' ); ?></span>
				</div>
				<div class="aanur-dark-band-surface">
					<strong style="color: #F4F3EF; display: block; margin-bottom: 4px;"><?php esc_html_e( 'Staging Links Before Every Weekend', 'aanur' ); ?></strong>
					<span style="font-size: 14px; color: #AEB7C8;"><?php esc_html_e( 'Click through real builds on your phone and desktop.', 'aanur' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<?php aanur_render_bottom_cta(
		__( 'Start Week 1 alignment with our product lead', 'aanur' ),
		__( 'Tell us your launch goals and receive a concrete Week 1 sprint plan within 24 hours.', 'aanur' ),
		__( 'Begin a sprint', 'aanur' )
	); ?>

</main>

<?php
}

get_footer();
