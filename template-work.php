<?php
/**
 * Template Name: Aanur Work & Case Studies
 * Template Post Type: page
 *
 * Senior Editorial Light showcase displaying 6 live client websites
 * with interactive discipline filters and hover-scroll frames.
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

$projects = array(
	array(
		'cat'   => 'design web seo',
		'name'  => 'Audit Shortcut',
		'url'   => 'auditshortcut.com',
		'link'  => 'https://auditshortcut.com',
		'desc'  => 'SaaS design & engineering — Automated compliance & operational dashboard system.',
		'tags'  => array( 'UI/UX', 'SaaS Web', 'SEO' ),
		'image' => AANUR_URI . '/assets/images/case-studies/audit-shortcut.jpg',
	),
	array(
		'cat'   => 'design web',
		'name'  => 'Golden Grove Co.',
		'url'   => 'goldengrove.co',
		'link'  => 'https://goldengrove.co',
		'desc'  => 'DTC e-commerce — Functional beverage storefront engineered for conversion & speed.',
		'tags'  => array( 'E-Commerce', 'Design', 'WordPress' ),
		'image' => AANUR_URI . '/assets/images/case-studies/golden-grove.jpg',
	),
	array(
		'cat'   => 'design web',
		'name'  => 'Aura Beauty & Spa',
		'url'   => 'aurabeautyspa.com',
		'link'  => 'https://aurabeautyspa.com',
		'desc'  => 'Editorial booking UX — High-conversion service showcase and effortless mobile scheduling.',
		'tags'  => array( 'Brand UI', 'Webflow', 'Booking UX' ),
		'image' => AANUR_URI . '/assets/images/case-studies/beauty-skincare.jpg',
	),
	array(
		'cat'   => 'web seo',
		'name'  => 'Electric Solution',
		'url'   => 'electricsolution.io',
		'link'  => 'https://electricsolution.io',
		'desc'  => 'B2B/B2C service architecture — Clean typography, service estimation & lead generation funnels.',
		'tags'  => array( 'WordPress', 'Lead Gen', 'SEO' ),
		'image' => AANUR_URI . '/assets/images/case-studies/electrical-services.jpg',
	),
	array(
		'cat'   => 'mobile seo',
		'name'  => 'Colorado Roofing & Exterior',
		'url'   => 'coloradoroofing.com',
		'link'  => 'https://coloradoroofing.com',
		'desc'  => 'Local authority platform — Multi-service estimation flows & sub-1.5s mobile load speed.',
		'tags'  => array( 'Mobile UX', 'Web', 'CWV SEO' ),
		'image' => AANUR_URI . '/assets/images/case-studies/roofing-exterior.jpg',
	),
	array(
		'cat'   => 'design mobile',
		'name'  => 'Magical Forest Resort',
		'url'   => 'magicalforestresort.com',
		'link'  => 'https://magicalforestresort.com',
		'desc'  => 'Hospitality digital experience — Immersive gallery & mobile-first cabin booking engine.',
		'tags'  => array( 'Hospitality', 'Booking UX', 'Mobile' ),
		'image' => AANUR_URI . '/assets/images/case-studies/magical-resort.jpg',
	),
);
?>

<main id="primary" class="aanur-light-main">

	<!-- 1. Editorial Portfolio Hero -->
	<header class="aanur-sub-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>

			<div class="aanur-sub-hero-top">
				<div style="flex: 2 1 480px;">
					<span class="aanur-sub-eyebrow">
						<span class="aanur-sub-eyebrow-dot"></span>
						<?php esc_html_e( 'Selected Work · 2020–2026', 'aanur' ); ?>
					</span>
					<h1 class="aanur-sub-hero-title">
						<?php esc_html_e( 'Products designed, engineered &amp; grown', 'aanur' ); ?><span style="color: #B8340A;">.</span>
					</h1>
				</div>

				<div class="aanur-sub-hero-rail">
					<p class="aanur-sub-lead">
						<?php esc_html_e( 'From SaaS platforms and DTC storefronts to local service portals — hover any desktop frame below to inspect full-page craft.', 'aanur' ); ?>
					</p>
					<div class="aanur-sub-actions">
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="aanur-btn-primary-light">
							<?php esc_html_e( 'Start a similar project →', 'aanur' ); ?>
						</a>
					</div>
				</div>
			</div>

			<!-- Discipline Filter Bar -->
			<div class="aanur-filter-bar" role="tablist" aria-label="<?php esc_attr_e( 'Filter work by discipline', 'aanur' ); ?>" style="margin-top: 36px; display: flex; gap: 10px; flex-wrap: wrap;">
				<button type="button" class="chip aanur-filter-btn is-active" data-filter="all" role="tab" aria-selected="true">
					<?php esc_html_e( 'All Projects (6)', 'aanur' ); ?>
				</button>
				<button type="button" class="chip aanur-filter-btn" data-filter="design" role="tab" aria-selected="false">
					<?php esc_html_e( 'UI/UX Design', 'aanur' ); ?>
				</button>
				<button type="button" class="chip aanur-filter-btn" data-filter="web" role="tab" aria-selected="false">
					<?php esc_html_e( 'WordPress &amp; Web', 'aanur' ); ?>
				</button>
				<button type="button" class="chip aanur-filter-btn" data-filter="mobile" role="tab" aria-selected="false">
					<?php esc_html_e( 'Mobile &amp; App UX', 'aanur' ); ?>
				</button>
				<button type="button" class="chip aanur-filter-btn" data-filter="seo" role="tab" aria-selected="false">
					<?php esc_html_e( 'Technical SEO', 'aanur' ); ?>
				</button>
			</div>
		</div>
	</header>

	<!-- 2. Browser-Mockup Portfolio Grid -->
	<section class="wrap" style="margin-top: 56px;" aria-label="<?php esc_attr_e( 'Client Case Studies', 'aanur' ); ?>">
		<div class="aanur-light-work-grid">
			<?php foreach ( $projects as $w ) : ?>
			<article class="aanur-light-work-card aanur-work-card" data-category="<?php echo esc_attr( $w['cat'] ); ?>">
				<a href="<?php echo esc_url( $w['link'] ); ?>" target="_blank" rel="noopener noreferrer" class="aanur-case-mockup-frame" aria-label="<?php echo esc_attr( $w['name'] ); ?>">
					<div class="aanur-case-browser-bar">
						<span class="aanur-case-dot dot-red"></span>
						<span class="aanur-case-dot dot-yellow"></span>
						<span class="aanur-case-dot dot-green"></span>
						<span class="aanur-case-url-badge"><?php echo esc_html( $w['url'] ); ?></span>
						<span class="aanur-case-external-icon">&#8599;</span>
					</div>
					<div class="aanur-case-scroll-viewport">
						<img src="<?php echo esc_url( $w['image'] ); ?>"
						     alt="<?php echo esc_attr( $w['name'] . ' — ' . $w['desc'] ); ?>"
						     class="aanur-case-scroll-img"
						     loading="lazy"
						     decoding="async"
						     width="1200"
						     height="3000">
						<div class="aanur-case-scroll-hint">
							<span><?php esc_html_e( 'Hover to scroll', 'aanur' ); ?></span> &darr;
						</div>
					</div>
				</a>
				<div class="aanur-case-meta">
					<div style="flex: 1; min-width: 240px;">
						<a href="<?php echo esc_url( $w['link'] ); ?>" target="_blank" rel="noopener noreferrer" style="text-decoration: none; color: inherit;">
							<span class="d aanur-case-title"><?php echo esc_html( $w['name'] ); ?></span>
						</a>
						<span class="aanur-case-desc"><?php echo esc_html( $w['desc'] ); ?></span>
					</div>
					<div style="display: flex; gap: 8px; flex-wrap: wrap;">
						<?php foreach ( $w['tags'] as $tg ) : ?>
							<span class="tag"><?php echo esc_html( $tg ); ?></span>
						<?php endforeach; ?>
					</div>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 3. Signature Dark Contrast Impact Metrics Band -->
	<section class="wrap" style="margin-top: 88px;" aria-label="<?php esc_attr_e( 'Measurable Studio Outcomes', 'aanur' ); ?>">
		<div class="aanur-dark-band">
			<div style="max-width: 68ch; margin-bottom: 36px;">
				<span style="font-size: 14px; font-weight: 600; color: #D94312;"><?php esc_html_e( 'Measured Outcomes', 'aanur' ); ?></span>
				<h2 class="d" style="margin: 10px 0 0; font-size: clamp(28px, 3.8vw, 44px); font-weight: 700; line-height: 1.08; color: #F4F3EF;">
					<?php esc_html_e( 'We measure craft by conversion lift, sub-second speed, and organic demand.', 'aanur' ); ?>
				</h2>
			</div>

			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">
				<div class="aanur-dark-band-surface">
					<span class="d" style="font-size: 40px; font-weight: 700; color: #F4F3EF; display: block;">&lt; 1.8s</span>
					<span style="font-size: 14px; color: #AEB7C8; display: block; margin-top: 6px;"><?php esc_html_e( 'Target mobile Largest Contentful Paint', 'aanur' ); ?></span>
				</div>
				<div class="aanur-dark-band-surface">
					<span class="d" style="font-size: 40px; font-weight: 700; color: #D94312; display: block;">100%</span>
					<span style="font-size: 14px; color: #AEB7C8; display: block; margin-top: 6px;"><?php esc_html_e( 'WCAG 2.2 AA accessibility compliance', 'aanur' ); ?></span>
				</div>
				<div class="aanur-dark-band-surface">
					<span class="d" style="font-size: 40px; font-weight: 700; color: #F4F3EF; display: block;">4.9 ★</span>
					<span style="font-size: 14px; color: #AEB7C8; display: block; margin-top: 6px;"><?php esc_html_e( 'Average client rating across 96+ reviews', 'aanur' ); ?></span>
				</div>
				<div class="aanur-dark-band-surface">
					<span class="d" style="font-size: 40px; font-weight: 700; color: #F4F3EF; display: block;">7 Zones</span>
					<span style="font-size: 14px; color: #AEB7C8; display: block; margin-top: 6px;"><?php esc_html_e( 'US, UK, CA, AU, NZ, CH &amp; Korea', 'aanur' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<?php aanur_render_related_disciplines(); ?>

	<?php aanur_render_bottom_cta(
		__( 'Have a build that belongs here next', 'aanur' ),
		__( 'Share your goals and timeline. Our product lead replies within one business day with sprint timing and budget options.', 'aanur' ),
		__( 'Start your project', 'aanur' )
	); ?>

</main>

<?php
}

get_footer();
