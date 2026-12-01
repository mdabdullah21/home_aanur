<?php
/**
 * Template Name: Aanur Services & Capabilities
 * Template Post Type: page
 *
 * Senior Editorial Light overview across all 4 studio disciplines.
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

$pillars = array(
	array(
		'id'       => 'design',
		'num'      => '01',
		'eyebrow'  => __( 'Research-Led Interface Design', 'aanur' ),
		'title'    => __( 'Product &amp; UI/UX Design', 'aanur' ),
		'desc'     => __( 'We design digital interfaces that turn complex workflows into calm, high-converting software. Every flow is tokenized in Figma for instant engineering handoff.', 'aanur' ),
		'url'      => home_url( '/services/ui-ux-design/' ),
		'rating'   => '4.9',
		'reviews'  => '24',
		'img'      => AANUR_URI . '/assets/images/ds.jpg',
		'alt'      => __( 'Product and UI/UX Figma design system showcase', 'aanur' ),
		'items'    => array(
			__( 'User journey maps & information architecture', 'aanur' ),
			__( 'Atomic design systems with Figma variables', 'aanur' ),
			__( 'High-fidelity interactive prototypes', 'aanur' ),
			__( 'WCAG 2.2 AA accessibility verification', 'aanur' ),
		),
	),
	array(
		'id'       => 'web',
		'num'      => '02',
		'eyebrow'  => __( 'High-Performance Web Platforms', 'aanur' ),
		'title'    => __( 'WordPress &amp; Webflow Builds', 'aanur' ),
		'desc'     => __( 'Fast, maintainable marketing sites and bespoke WordPress platforms engineered for clean editing and sub-1.8s Largest Contentful Paint.', 'aanur' ),
		'url'      => home_url( '/services/wordpress-development/' ),
		'rating'   => '4.9',
		'reviews'  => '31',
		'img'      => AANUR_URI . '/assets/images/web.jpg',
		'alt'      => __( 'WordPress and Webflow web engineering showcase', 'aanur' ),
		'items'    => array(
			__( 'Custom bespoke WordPress themes & block patterns', 'aanur' ),
			__( 'Clean Elementor & ACF editable sections', 'aanur' ),
			__( 'Sub-1.8s Core Web Vitals optimization', 'aanur' ),
			__( 'Zero-drop SEO platform migrations', 'aanur' ),
		),
	),
	array(
		'id'       => 'mobile',
		'num'      => '03',
		'eyebrow'  => __( 'Cross-Platform Mobile Engineering', 'aanur' ),
		'title'    => __( 'Flutter Apps &amp; API Engineering', 'aanur' ),
		'desc'     => __( 'Native-grade iOS and Android apps engineered from a single clean codebase—with 60fps UI, offline-first sync, and App Store release management.', 'aanur' ),
		'url'      => home_url( '/services/flutter-app-development/' ),
		'rating'   => '5.0',
		'reviews'  => '19',
		'img'      => AANUR_URI . '/assets/images/mobile.jpg',
		'alt'      => __( 'Flutter iOS and Android mobile application preview', 'aanur' ),
		'items'    => array(
			__( 'Unified Flutter codebase for iOS & Android', 'aanur' ),
			__( 'Offline-first caching with SQLite / Hive sync', 'aanur' ),
			__( 'WordPress REST & GraphQL mobile bridges', 'aanur' ),
			__( 'End-to-end App Store & Play Store submission', 'aanur' ),
		),
	),
	array(
		'id'       => 'seo',
		'num'      => '04',
		'eyebrow'  => __( 'Organic Search Architecture', 'aanur' ),
		'title'    => __( 'Technical SEO &amp; Speed Audits', 'aanur' ),
		'desc'     => __( 'SEO built into HTML hierarchy, structured Schema.org JSON-LD graphs, and server caching from day one so search engines index and rank your work cleanly.', 'aanur' ),
		'url'      => home_url( '/services/technical-seo/' ),
		'rating'   => '4.9',
		'reviews'  => '22',
		'img'      => AANUR_URI . '/assets/images/seo.jpg',
		'alt'      => __( 'Technical SEO and Core Web Vitals analytics audit', 'aanur' ),
		'items'    => array(
			__( 'Deep crawl, indexing & sitemap hygiene audits', 'aanur' ),
			__( 'Custom Schema.org JSON-LD implementation', 'aanur' ),
			__( 'Core Web Vitals remediation (LCP, INP, CLS)', 'aanur' ),
			__( 'International hreflang & Search Console telemetry', 'aanur' ),
		),
	),
);
?>

<main id="primary" class="aanur-light-main">

	<!-- 1. Editorial Services Hero -->
	<header class="aanur-sub-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>

			<div class="aanur-sub-hero-top">
				<div style="flex: 2 1 480px;">
					<span class="aanur-sub-eyebrow">
						<span class="aanur-sub-eyebrow-dot"></span>
						<?php esc_html_e( 'What we do', 'aanur' ); ?>
					</span>
					<h1 class="aanur-sub-hero-title">
						<?php esc_html_e( 'Four disciplines. One accountable team', 'aanur' ); ?><span style="color: #B8340A;">.</span>
					</h1>
				</div>

				<div class="aanur-sub-hero-rail">
					<p class="aanur-sub-lead">
						<?php esc_html_e( 'Senior digital product design and engineering services for US and UK teams. Take one sprint or all four disciplines—every build ships accessible, fast, and architected to rank.', 'aanur' ); ?>
					</p>
					<div class="aanur-sub-actions">
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="aanur-btn-primary-light">
							<?php esc_html_e( 'Book a discovery call →', 'aanur' ); ?>
						</a>
					</div>
				</div>
			</div>

			<!-- Quick Discipline Jump Pills -->
			<div style="margin-top: 36px; display: flex; gap: 10px; flex-wrap: wrap;">
				<?php foreach ( $pillars as $p ) : ?>
					<a href="#<?php echo esc_attr( $p['id'] ); ?>" class="chip" style="text-decoration: none; font-size: 14px;">
						<?php echo esc_html( $p['num'] . '. ' . wp_strip_all_tags( $p['title'] ) ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</header>

	<!-- 2. Four Deep Editorial Service Spreads -->
	<section class="wrap" style="margin-top: 64px;" aria-label="<?php esc_attr_e( 'Studio Disciplines', 'aanur' ); ?>">
		<div style="display: grid; gap: 36px;">
			<?php foreach ( $pillars as $p ) : ?>
			<article id="<?php echo esc_attr( $p['id'] ); ?>" class="aanur-light-card" style="padding: clamp(24px, 4vw, 44px);">
				<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; align-items: center;">
					<div>
						<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; gap: 12px; flex-wrap: wrap;">
							<span style="font-size: 15px; font-weight: 700; color: #B8340A;"><?php echo esc_html( $p['num'] ); ?></span>
							<a href="<?php echo esc_url( $p['url'] . '#reviews' ); ?>" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 999px; background: #F4F3EF; border: 1px solid #E4E3DE; font-size: 14px; color: #0B0D12; text-decoration: none; min-height: 44px;">
								<span style="color: #D94312;">&#9733;</span>
								<strong><?php echo esc_html( $p['rating'] ); ?></strong>
								<span style="color: #4A4F5C;">(<?php echo esc_html( $p['reviews'] ); ?> reviews)</span>
							</a>
						</div>

						<span style="font-size: 14px; font-weight: 600; color: #4A4F5C; display: block; margin-bottom: 8px;">
							<?php echo esc_html( $p['eyebrow'] ); ?>
						</span>
						<h2 class="d" style="margin: 0 0 16px; font-size: clamp(28px, 3.2vw, 38px); font-weight: 700; line-height: 1.08; color: #0B0D12;">
							<a href="<?php echo esc_url( $p['url'] ); ?>" style="text-decoration: none; color: inherit;">
								<?php echo wp_kses_post( $p['title'] ); ?>
							</a>
						</h2>
						<p style="margin: 0 0 24px; font-size: 16px; line-height: 1.65; color: #3A3F4B; max-width: 56ch;">
							<?php echo esc_html( $p['desc'] ); ?>
						</p>

						<ul style="list-style: none; padding: 0; margin: 0 0 28px; display: grid; gap: 10px;">
							<?php foreach ( $p['items'] as $it ) : ?>
							<li style="display: flex; align-items: flex-start; gap: 10px; font-size: 15px; color: #0B0D12;">
								<span style="color: #D94312; font-weight: 700;" aria-hidden="true">&#10003;</span>
								<span><?php echo esc_html( $it ); ?></span>
							</li>
							<?php endforeach; ?>
						</ul>

						<div style="display: flex; gap: 12px; flex-wrap: wrap;">
							<a href="<?php echo esc_url( $p['url'] ); ?>" class="aanur-btn-primary-light">
								<?php esc_html_e( 'Explore service &amp; reviews →', 'aanur' ); ?>
							</a>
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="aanur-btn-outline-light">
								<?php esc_html_e( 'Scope a sprint', 'aanur' ); ?>
							</a>
						</div>
					</div>

					<div>
						<a href="<?php echo esc_url( $p['url'] ); ?>" style="display: block; background: #EDECE6; border: 1px solid #E4E3DE; border-radius: 16px; overflow: hidden;">
							<img src="<?php echo esc_url( $p['img'] ); ?>"
							     alt="<?php echo esc_attr( $p['alt'] ); ?>"
							     loading="lazy"
							     decoding="async"
							     width="900"
							     height="600"
							     style="width: 100%; height: auto; display: block; aspect-ratio: 3 / 2; object-fit: cover;">
						</a>
					</div>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 3. Signature Dark Contrast Standards Band -->
	<section class="wrap" style="margin-top: 88px;" aria-label="<?php esc_attr_e( 'Engineering Standards', 'aanur' ); ?>">
		<div class="aanur-dark-band">
			<div style="max-width: 66ch; margin-bottom: 36px;">
				<span style="font-size: 14px; font-weight: 600; color: #D94312;"><?php esc_html_e( 'One Accountable Pod', 'aanur' ); ?></span>
				<h2 class="d" style="margin: 10px 0 0; font-size: clamp(28px, 3.8vw, 44px); font-weight: 700; line-height: 1.08; color: #F4F3EF;">
					<?php esc_html_e( 'Zero translation loss between Figma, production code, and search rankings.', 'aanur' ); ?>
				</h2>
			</div>

			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">
				<div class="aanur-dark-band-surface">
					<strong class="d" style="display: block; font-size: 20px; color: #F4F3EF; margin-bottom: 8px;"><?php esc_html_e( 'Direct Senior Leads', 'aanur' ); ?></strong>
					<p style="margin: 0; font-size: 15px; color: #AEB7C8; line-height: 1.6;"><?php esc_html_e( 'You work directly with product designers and engineers — never junior account handlers.', 'aanur' ); ?></p>
				</div>
				<div class="aanur-dark-band-surface">
					<strong class="d" style="display: block; font-size: 20px; color: #F4F3EF; margin-bottom: 8px;"><?php esc_html_e( 'Weekly Staging Demos', 'aanur' ); ?></strong>
					<p style="margin: 0; font-size: 15px; color: #AEB7C8; line-height: 1.6;"><?php esc_html_e( 'Working code and clickable links every week, paired with async Loom walkthroughs.', 'aanur' ); ?></p>
				</div>
				<div class="aanur-dark-band-surface">
					<strong class="d" style="display: block; font-size: 20px; color: #F4F3EF; margin-bottom: 8px;"><?php esc_html_e( '100% IP &amp; Code Ownership', 'aanur' ); ?></strong>
					<p style="margin: 0; font-size: 15px; color: #AEB7C8; line-height: 1.6;"><?php esc_html_e( 'Every Figma token, repo, and CMS asset belongs cleanly to your team on handover.', 'aanur' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<?php aanur_render_bottom_cta(
		__( 'Not sure which discipline to prioritize first', 'aanur' ),
		__( 'Share where your product is today. We will map the highest-leverage two-week sprint in one 30-minute call.', 'aanur' ),
		__( 'Scope guidance', 'aanur' )
	); ?>

</main>

<?php
}

get_footer();
