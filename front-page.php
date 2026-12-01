<?php
/**
 * The Front Page Template (Light Design)
 *
 * Faithfully renders the light homepage design matching MainLight.dc.html
 * including an integrated dynamic Client Reviews section.
 *
 * @package Aanur
 */

get_header( 'light' );

$is_elementor = false;
if ( class_exists( '\Elementor\Plugin' ) ) {
	$page_id = get_the_ID();
	$in_preview = \Elementor\Plugin::$instance->preview->is_preview_mode();
	$built_with_el = \Elementor\Plugin::$instance->db->is_built_with_elementor( $page_id );
	if ( $in_preview ) {
		$is_elementor = true;
	} elseif ( $built_with_el ) {
		$el_raw = (string) get_post_meta( $page_id, '_elementor_data', true );
		$has_legacy_placeholders = (
			strpos( $el_raw, '[Year]' ) !== false ||
			strpos( $el_raw, '[00+]' ) !== false ||
			strpos( $el_raw, '[$0,000]' ) !== false ||
			strpos( $el_raw, 'Search growth programme' ) !== false
		);
		if ( ! $has_legacy_placeholders ) {
			$is_elementor = true;
		}
	}
}
?>

<main id="primary" class="site-main">

<?php
if ( $is_elementor ) :
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
else :
?>

	<!-- 1. Hero Section -->
	<section id="top" class="wrap aanur-light-hero">
		<div style="display: flex; gap: 48px; align-items: flex-end; flex-wrap: wrap;">
			<h1 class="d aanur-light-hero-title">
				<?php esc_html_e( 'We design, build and grow digital products', 'aanur' ); ?><span style="color: var(--aanur-light-accent-text, #B8340A);">.</span>
			</h1>
			<div style="flex: 1 1 240px; font-size: 14px; line-height: 1.6; color: #4A4F5C;">
				<div style="display: flex; align-items: center; gap: 8px; color: #0B0D12; margin-bottom: 8px; font-weight: 500;">
					<span style="width: 8px; height: 8px; border-radius: 50%; background: #D94312; display: inline-block;"></span>
					<?php esc_html_e( 'Product design & engineering studio', 'aanur' ); ?>
				</div>
				<?php esc_html_e( 'Partnering with startups in the USA, UK, Canada, Australia, NZ, Switzerland & Korea', 'aanur' ); ?>
			</div>
		</div>

		<div style="display: flex; gap: 32px; align-items: center; justify-content: space-between; margin-top: 48px; flex-wrap: wrap;">
			<p style="margin: 0; max-width: 580px; font-size: 19px; line-height: 1.6; color: #3A3F4B;">
				<?php esc_html_e( 'Senior UI/UX design, custom WordPress and Webflow builds, Flutter app development, and technical SEO from one accountable studio. Built for US and UK startups wanting fast launches without agency handoffs.', 'aanur' ); ?>
			</p>
			<div style="display: flex; gap: 12px; flex-wrap: wrap;">
				<a href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>" style="border: 1px solid #D3D1CA; font-weight: 600; font-size: 15px; padding: 12px 24px; min-height: 44px; border-radius: 999px; color: #0B0D12; background: transparent; display: inline-flex; align-items: center;">
					<?php esc_html_e( 'See selected work', 'aanur' ); ?>
				</a>
				<a href="<?php echo esc_url( aanur_section_url( 'contact', '#contact' ) ); ?>" style="background: #D94312; color: #FFFFFF; font-weight: 600; font-size: 15px; padding: 12px 24px; min-height: 44px; border-radius: 999px; display: inline-flex; align-items: center;">
					<?php esc_html_e( 'Book a discovery call →', 'aanur' ); ?>
				</a>
				<?php
				if ( function_exists( 'aanur_whatsapp_quick_pill' ) ) {
					aanur_whatsapp_quick_pill( __( 'Quick Chat · WhatsApp', 'aanur' ), __( 'Hi Aanur Studio! I would like to discuss a project.', 'aanur' ), 'light' );
				}
				?>
			</div>
		</div>
	</section>

	<!-- 2. Showcase / Showreel Card Section -->
	<section class="wrap" aria-label="<?php esc_attr_e( 'Showreel', 'aanur' ); ?>">
		<div class="aanur-light-showreel-card">
			<div style="background: #0B0D12; border-radius: 14px 14px 0 0; color: #F4F3EF; overflow: hidden;">
				<!-- Browser chrome header -->
				<div style="display: flex; gap: 6px; align-items: center; padding: 12px 16px; background: #262A35; flex-wrap: wrap;">
					<span style="width: 10px; height: 10px; border-radius: 50%; background: #C9C7C0;"></span>
					<span style="width: 10px; height: 10px; border-radius: 50%; background: #C9C7C0;"></span>
					<span style="width: 10px; height: 10px; border-radius: 50%; background: #C9C7C0;"></span>
					<span style="margin-left: 12px; font-size: 14px; color: #AEB7C8; background: #0B0D12; padding: 4px 14px; border-radius: 6px;">Client Case Study · fieldnote.so</span>
					<span style="margin-left: auto; font-size: 14px; color: #AEB7C8;">Featured Client Build · Webflow &amp; SEO</span>
				</div>

				<!-- Card body -->
				<div style="display: flex; gap: 40px; padding: 48px 56px 40px; flex-wrap: wrap;">
					<div style="flex: 1 1 360px;">
						<div class="d" style="font-size: clamp(32px, 4vw, 48px); font-weight: 700; line-height: 1.05;">
							<?php esc_html_e( 'Research notes your whole team can trust.', 'aanur' ); ?>
						</div>
						<a href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>" style="margin-top: 24px; display: inline-flex; align-items: center; min-height: 44px; background: #F4F3EF; color: #0B0D12; font-size: 14px; font-weight: 600; padding: 10px 20px; border-radius: 999px; text-decoration: none;">
							<?php esc_html_e( 'Explore client case studies →', 'aanur' ); ?>
						</a>
					</div>
					<div style="flex: 1 1 360px; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px;">
						<div style="background: #FFE9DF; border-radius: 10px; height: 120px;"></div>
						<div style="background: #E3E8F2; border-radius: 10px; height: 120px;"></div>
						<div style="background: #E5EDE3; border-radius: 10px; height: 120px;"></div>
						<div style="grid-column: span 3; background: #12151C; border: 1px solid #262A35; border-radius: 10px; height: 96px; padding: 16px; display: flex; flex-direction: column; gap: 10px;">
							<div style="height: 8px; width: 60%; background: #262A35; border-radius: 4px;"></div>
							<div style="height: 8px; width: 85%; background: #262A35; border-radius: 4px;"></div>
							<div style="height: 8px; width: 40%; background: #D94312; border-radius: 4px;"></div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- 4 Capability Pillars Under Showreel -->
		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; margin-top: 40px;">
			<a href="<?php echo esc_url( home_url( '/services/ui-ux-design/' ) ); ?>" style="border-top: 1px solid #E4E3DE; padding-top: 16px; min-height: 44px; text-decoration: none; color: inherit; display: block; transition: opacity 0.15s ease;">
				<div style="font-weight: 600; font-size: 15px; color: #0B0D12;"><?php esc_html_e( 'Design', 'aanur' ); ?></div>
				<div style="font-size: 14px; color: #4A4F5C; margin-top: 6px;"><?php esc_html_e( 'UI/UX · Design systems · Prototyping', 'aanur' ); ?></div>
			</a>
			<a href="<?php echo esc_url( home_url( '/services/wordpress-development/' ) ); ?>" style="border-top: 1px solid #E4E3DE; padding-top: 16px; min-height: 44px; text-decoration: none; color: inherit; display: block; transition: opacity 0.15s ease;">
				<div style="font-weight: 600; font-size: 15px; color: #0B0D12;"><?php esc_html_e( 'Engineering', 'aanur' ); ?></div>
				<div style="font-size: 14px; color: #4A4F5C; margin-top: 6px;"><?php esc_html_e( 'Flutter · WordPress · Webflow · APIs', 'aanur' ); ?></div>
			</a>
			<a href="<?php echo esc_url( home_url( '/services/technical-seo/' ) ); ?>" style="border-top: 1px solid #E4E3DE; padding-top: 16px; min-height: 44px; text-decoration: none; color: inherit; display: block; transition: opacity 0.15s ease;">
				<div style="font-weight: 600; font-size: 15px; color: #0B0D12;"><?php esc_html_e( 'Growth', 'aanur' ); ?></div>
				<div style="font-size: 14px; color: #4A4F5C; margin-top: 6px;"><?php esc_html_e( 'Technical SEO · Core Web Vitals', 'aanur' ); ?></div>
			</a>
			<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" style="border-top: 1px solid #E4E3DE; padding-top: 16px; min-height: 44px; text-decoration: none; color: inherit; display: block; transition: opacity 0.15s ease;">
				<div style="font-weight: 600; font-size: 15px; color: #0B0D12;"><?php esc_html_e( 'Standards', 'aanur' ); ?></div>
				<div style="font-size: 14px; color: #4A4F5C; margin-top: 6px;"><?php esc_html_e( 'WCAG 2.2 AA · LCP under 1.8s', 'aanur' ); ?></div>
			</a>
		</div>
	</section>

	<!-- 3. Selected Work Section -->
	<section id="work" class="wrap aanur-light-section">
		<div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 24px; flex-wrap: wrap; margin-bottom: 40px;">
			<h2 class="d" style="margin: 0; font-size: clamp(40px, 5vw, 64px); font-weight: 700; line-height: 1;">
				<?php esc_html_e( 'Selected work', 'aanur' ); ?>
			</h2>
			<a href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>" class="aanur-light-inline-link" style="font-size: 15px; font-weight: 600; border-bottom: 2px solid #D94312; color: #0B0D12;">
				<?php esc_html_e( 'All case studies →', 'aanur' ); ?>
			</a>
		</div>

		<div class="aanur-light-work-grid">
			<?php
			$selected_works = array(
				array(
					'name'  => 'Audit Shortcut',
					'desc'  => __( 'Automated compliance & audit SaaS platform', 'aanur' ),
					't1'    => __( 'SaaS Platform', 'aanur' ),
					't2'    => __( 'Next.js & Cloud', 'aanur' ),
					'url'   => 'auditshortcut.com',
					'image' => get_template_directory_uri() . '/assets/images/case-studies/audit-shortcut.jpg',
					'link'  => 'https://auditshortcut.com',
				),
				array(
					'name'  => 'Golden Grove',
					'desc'  => __( 'Functional wellness beverage & e-commerce brand', 'aanur' ),
					't1'    => __( 'E-commerce', 'aanur' ),
					't2'    => __( 'Shopify & Branding', 'aanur' ),
					'url'   => 'goldengrove.co',
					'image' => get_template_directory_uri() . '/assets/images/case-studies/golden-grove.jpg',
					'link'  => 'https://goldengrove.co',
				),
				array(
					'name'  => 'Aura Beauty',
					'desc'  => __( 'Aesthetic skincare & salon booking platform', 'aanur' ),
					't1'    => __( 'Booking System', 'aanur' ),
					't2'    => __( 'UI/UX Design', 'aanur' ),
					'url'   => 'aurabeautyspa.com',
					'image' => get_template_directory_uri() . '/assets/images/case-studies/beauty-skincare.jpg',
					'link'  => 'https://aurabeautyspa.com',
				),
				array(
					'name'  => 'Electric Pro',
					'desc'  => __( 'Commercial & residential electrical services portal', 'aanur' ),
					't1'    => __( 'Service Portal', 'aanur' ),
					't2'    => __( 'WordPress', 'aanur' ),
					'url'   => 'electricsolution.io',
					'image' => get_template_directory_uri() . '/assets/images/case-studies/electrical-services.jpg',
					'link'  => 'https://electricsolution.io',
				),
				array(
					'name'  => 'Colorado Roofing',
					'desc'  => __( 'High-conversion roofing & exterior contractor site', 'aanur' ),
					't1'    => __( 'Local SEO', 'aanur' ),
					't2'    => __( 'High-Converting Web', 'aanur' ),
					'url'   => 'coloradoroofing.com',
					'image' => get_template_directory_uri() . '/assets/images/case-studies/roofing-exterior.jpg',
					'link'  => 'https://coloradoroofing.com',
				),
				array(
					'name'  => 'Magical Forest Resort',
					'desc'  => __( 'Eco-luxury cabin booking & retreat hospitality site', 'aanur' ),
					't1'    => __( 'Hospitality', 'aanur' ),
					't2'    => __( 'Custom Booking', 'aanur' ),
					'url'   => 'magicalforestresort.com',
					'image' => get_template_directory_uri() . '/assets/images/case-studies/magical-resort.jpg',
					'link'  => 'https://magicalforestresort.com',
				),
			);

			foreach ( $selected_works as $w ) :
				?>
				<article class="aanur-light-work-card">
					<a href="<?php echo esc_url( $w['link'] ); ?>" target="_blank" rel="noopener noreferrer" class="aanur-case-mockup-frame" aria-label="<?php echo esc_attr( $w['name'] ); ?>">
						<div class="aanur-case-browser-bar">
							<span class="aanur-case-dot dot-red"></span>
							<span class="aanur-case-dot dot-yellow"></span>
							<span class="aanur-case-dot dot-green"></span>
							<span class="aanur-case-url-badge"><?php echo esc_html( $w['url'] ); ?></span>
							<span class="aanur-case-external-icon">↗</span>
						</div>
						<div class="aanur-case-scroll-viewport">
							<img src="<?php echo esc_url( $w['image'] ); ?>" 
							     alt="<?php echo esc_attr( $w['name'] ); ?>" 
							     class="aanur-case-scroll-img" 
							     loading="lazy" 
							     decoding="async"
							     width="1200" 
							     height="3000">
							<div class="aanur-case-scroll-hint">
								<span>Hover to scroll</span> ↓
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
						<div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
							<span class="tag"><?php echo esc_html( $w['t1'] ); ?></span>
							<span class="tag"><?php echo esc_html( $w['t2'] ); ?></span>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 4. The Studio (Dark Full-Width Section) -->
	<section id="studio" style="background: #0B0D12; color: #F4F3EF; margin-top: clamp(72px, 10vw, 140px); padding: clamp(64px, 8vw, 120px) 0;">
		<div class="wrap">
			<div style="font-size: 14px; letter-spacing: 0.12em; font-weight: 600; color: #AEB7C8; margin-bottom: 24px;">
				<a href="<?php echo esc_url( aanur_section_url( 'about', '#studio' ) ); ?>" class="aanur-light-inline-link" style="color: inherit; text-decoration: none;"><?php esc_html_e( 'THE STUDIO', 'aanur' ); ?></a>
			</div>
			<p class="d" style="margin: 0; font-size: clamp(28px, 3.4vw, 46px); line-height: 1.15; font-weight: 500; max-width: 980px;">
				<?php esc_html_e( 'Most growing companies juggle a designer, a dev shop and an SEO agency, and lose time at every handoff.', 'aanur' ); ?>
				<span style="font-weight: 700; color: #FFFFFF;"><?php esc_html_e( 'Aanur owns the whole product', 'aanur' ); ?></span><?php esc_html_e( ', so what we design is what we ship, and what we ship gets found.', 'aanur' ); ?>
			</p>

			<div style="display: flex; gap: 48px; align-items: center; margin-top: 64px; flex-wrap: wrap;">
				<!-- Founder Card -->
				<a href="<?php echo esc_url( aanur_section_url( 'about', '#studio' ) ); ?>" style="display: flex; gap: 14px; align-items: center; flex: 1 1 260px; min-height: 44px; text-decoration: none; color: inherit;">
					<div style="width: 52px; height: 52px; border-radius: 50%; background: #F4F3EF; color: #0B0D12; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px;">
						KI
					</div>
					<div>
						<div style="font-weight: 600; font-size: 16px; color: #FFFFFF;">Md. Khairul Islam</div>
						<div style="font-size: 14px; color: #AEB7C8;"><?php esc_html_e( 'Founder & Product Lead →', 'aanur' ); ?></div>
					</div>
				</a>

				<!-- Metrics -->
				<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 32px; flex: 3 1 600px;">
					<div>
						<div class="d" style="font-size: 44px; font-weight: 700; color: #FFFFFF;">4</div>
						<div style="font-size: 14px; color: #AEB7C8; margin-top: 4px;"><?php esc_html_e( 'Disciplines, one team', 'aanur' ); ?></div>
					</div>
					<div>
						<div class="d" style="font-size: 44px; font-weight: 700; color: #FFFFFF;">7</div>
						<div style="font-size: 14px; color: #AEB7C8; margin-top: 4px;"><?php esc_html_e( 'Markets served', 'aanur' ); ?></div>
					</div>
					<div>
						<div class="d" style="font-size: 44px; font-weight: 700; color: #FFFFFF;">1</div>
						<div style="font-size: 14px; color: #AEB7C8; margin-top: 4px;"><?php esc_html_e( 'Product lead you talk to', 'aanur' ); ?></div>
					</div>
					<div>
						<div class="d" style="font-size: 44px; font-weight: 700; color: #FFFFFF;">Weekly</div>
						<div style="font-size: 14px; color: #AEB7C8; margin-top: 4px;"><?php esc_html_e( 'Demos, every project', 'aanur' ); ?></div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 5. What We Do Section -->
	<section id="services" class="wrap aanur-light-section">
		<div style="display: flex; justify-content: space-between; gap: 32px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 48px;">
			<div>
				<h2 class="d" style="margin: 0; font-size: clamp(40px, 5vw, 64px); font-weight: 700; line-height: 1;">
					<?php esc_html_e( 'What we do', 'aanur' ); ?>
				</h2>
			</div>
			<div style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px;">
				<p style="margin: 0; max-width: 380px; color: #4A4F5C; font-size: 16px; line-height: 1.6;">
					<?php esc_html_e( 'Take one discipline or all four. Every project ships accessible, fast and search-ready.', 'aanur' ); ?>
				</p>
				<a href="<?php echo esc_url( aanur_section_url( 'services', '#services' ) ); ?>" class="aanur-light-inline-link" style="font-size: 15px; font-weight: 600; border-bottom: 2px solid #D94312; color: #0B0D12; text-decoration: none;">
					<?php esc_html_e( 'View all services →', 'aanur' ); ?>
				</a>
			</div>
		</div>

		<?php
		$services_data = array(
			array(
				'n'     => '01',
				'title' => __( 'Product & UI/UX design', 'aanur' ),
				'desc'  => __( 'Research-led design and Figma design systems that make complex software feel simple.', 'aanur' ),
				'tags'  => array( 'User research', 'Wireframes', 'Design systems', 'Prototypes' ),
				'link'  => home_url( '/services/ui-ux-design/' ),
				'image' => get_template_directory_uri() . '/assets/images/ds.jpg',
			),
			array(
				'n'     => '02',
				'title' => __( 'Websites on WordPress & Webflow', 'aanur' ),
				'desc'  => __( 'Fast, editable marketing sites and custom WordPress themes, built to convert.', 'aanur' ),
				'tags'  => array( 'Custom themes', 'Webflow CMS', 'Headless', 'Migrations' ),
				'link'  => home_url( '/services/wordpress-development/' ),
				'image' => get_template_directory_uri() . '/assets/images/web.jpg',
			),
			array(
				'n'     => '03',
				'title' => __( 'Flutter apps & plugins', 'aanur' ),
				'desc'  => __( 'Native-quality iOS and Android apps from one codebase, plus custom WordPress plugins and integrations.', 'aanur' ),
				'tags'  => array( 'Flutter', 'Plugin development', 'REST & GraphQL' ),
				'link'  => home_url( '/services/flutter-app-development/' ),
				'image' => get_template_directory_uri() . '/assets/images/mobile.jpg',
			),
			array(
				'n'     => '04',
				'title' => __( 'Technical SEO & performance', 'aanur' ),
				'desc'  => __( 'Search-first architecture, schema and Core Web Vitals work that turns traffic into revenue.', 'aanur' ),
				'tags'  => array( 'Audits', 'Schema', 'Core Web Vitals', 'International SEO' ),
				'link'  => home_url( '/services/technical-seo/' ),
				'image' => get_template_directory_uri() . '/assets/images/seo.jpg',
			),
		);
		?>

		<!-- Floating Cursor Follower Image Preview (Follows mouse on hover) -->
		<div id="aanur-service-cursor-preview" class="aanur-service-cursor-preview" aria-hidden="true">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/ds.jpg' ); ?>" alt="<?php esc_attr_e( 'Product & UI/UX design preview by Aanur Studio', 'aanur' ); ?>" id="aanur-service-cursor-img" class="aanur-service-cursor-img" loading="lazy" width="320" height="210">
		</div>

		<div class="aanur-services-list">
			<?php foreach ( $services_data as $s ) : ?>
				<div class="aanur-service-row" data-service-img="<?php echo esc_url( $s['image'] ); ?>" data-service-title="<?php echo esc_attr( $s['title'] ); ?>">
					<!-- Clickable Full-Row Overlay Link -->
					<a href="<?php echo esc_url( $s['link'] ); ?>" class="aanur-service-row-link-overlay" aria-label="<?php echo esc_attr( $s['title'] ); ?>">
						<?php echo esc_html( $s['title'] ); ?>
					</a>

					<div class="aanur-service-num">
						<?php echo esc_html( $s['n'] ); ?>
					</div>
					<div style="flex: 2 1 380px;">
						<h3 class="d aanur-service-title">
							<a href="<?php echo esc_url( $s['link'] ); ?>" style="color: inherit; text-decoration: none;">
								<?php echo esc_html( $s['title'] ); ?>
							</a>
							<span class="aanur-service-arrow" aria-hidden="true">↗</span>
						</h3>
						<p style="margin: 10px 0 0; color: #4A4F5C; font-size: 16px; line-height: 1.6; max-width: 520px;">
							<?php echo esc_html( $s['desc'] ); ?>
						</p>

						<!-- Mobile & Tablet inline preview image -->
						<div class="aanur-service-mobile-thumb">
							<img src="<?php echo esc_url( $s['image'] ); ?>" alt="<?php echo esc_attr( $s['title'] ); ?>" loading="lazy" width="600" height="360">
						</div>
					</div>
					<div style="flex: 1 1 280px; display: flex; gap: 8px; flex-wrap: wrap; position: relative; z-index: 1;">
						<?php foreach ( $s['tags'] as $t ) : ?>
							<span class="tag"><?php echo esc_html( $t ); ?></span>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 6. Why Teams Choose Us Section -->
	<section class="wrap aanur-light-section">
		<div style="display: flex; gap: 48px; flex-wrap: wrap;">
			<h2 class="d" style="margin: 0; font-size: clamp(38px, 4.5vw, 56px); font-weight: 700; line-height: 1; flex: 1 1 300px;">
				<?php esc_html_e( 'Why teams choose us', 'aanur' ); ?>
			</h2>
			<div style="flex: 2 1 600px; display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 40px 32px;">
				<?php
				$why_data = array(
					array(
						'n'     => '01',
						'title' => __( 'One accountable team', 'aanur' ),
						'desc'  => __( 'Design, engineering and SEO under one roof. No handoffs between agencies, no finger-pointing.', 'aanur' ),
					),
					array(
						'n'     => '02',
						'title' => __( 'Built to be found', 'aanur' ),
						'desc'  => __( 'Every build ships with clean markup, schema and Core Web Vitals targets, so growth starts on launch day.', 'aanur' ),
					),
					array(
						'n'     => '03',
						'title' => __( 'Senior attention', 'aanur' ),
						'desc'  => __( 'You work directly with the product lead and the people building your product, every week.', 'aanur' ),
					),
					array(
						'n'     => '04',
						'title' => __( 'Made to scale', 'aanur' ),
						'desc'  => __( 'Maintainable code and design systems your own team can extend long after launch.', 'aanur' ),
					),
				);

				foreach ( $why_data as $y ) :
					?>
					<div style="border-top: 1px solid #E4E3DE; padding-top: 20px;">
						<div style="font-size: 14px; color: var(--aanur-light-accent-text, #B8340A); font-weight: 700;">
							<?php echo esc_html( $y['n'] ); ?>
						</div>
						<h3 style="margin: 10px 0 8px; font-size: 20px; font-weight: 600; color: #0B0D12;">
							<?php echo esc_html( $y['title'] ); ?>
						</h3>
						<p style="margin: 0; color: #4A4F5C; font-size: 15px; line-height: 1.6;">
							<?php echo esc_html( $y['desc'] ); ?>
						</p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 7. How We Work Section -->
	<section id="process" class="wrap aanur-light-section">
		<div style="display: flex; justify-content: space-between; gap: 32px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 48px;">
			<div>
				<h2 class="d" style="margin: 0; font-size: clamp(40px, 5vw, 64px); font-weight: 700; line-height: 1;">
					<?php esc_html_e( 'How we work', 'aanur' ); ?>
				</h2>
			</div>
			<div style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px;">
				<p style="margin: 0; max-width: 420px; color: #4A4F5C; font-size: 16px; line-height: 1.6;">
					<?php esc_html_e( 'Weekly demos, a shared roadmap and one product lead you talk to directly.', 'aanur' ); ?>
				</p>
				<a href="<?php echo esc_url( aanur_section_url( 'process', '#process' ) ); ?>" class="aanur-light-inline-link" style="font-size: 15px; font-weight: 600; border-bottom: 2px solid #D94312; color: #0B0D12; text-decoration: none;">
					<?php esc_html_e( 'Explore our process →', 'aanur' ); ?>
				</a>
			</div>
		</div>

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
			<?php
			$steps_data = array(
				array(
					'step' => 'Step 1',
					'time' => '1–2 weeks',
					'title' => __( 'Discover', 'aanur' ),
					'desc'  => __( 'Workshops, research and a technical audit. You get a scoped roadmap with clear success metrics.', 'aanur' ),
				),
				array(
					'step' => 'Step 2',
					'time' => '2–4 weeks',
					'title' => __( 'Design', 'aanur' ),
					'desc'  => __( 'Wireframes, a design system and clickable prototypes, tested before development starts.', 'aanur' ),
				),
				array(
					'step' => 'Step 3',
					'time' => 'Sprints',
					'title' => __( 'Build', 'aanur' ),
					'desc'  => __( 'Flutter, WordPress or Webflow builds with weekly demos, QA and performance checks.', 'aanur' ),
				),
				array(
					'step' => 'Step 4',
					'time' => 'Ongoing',
					'title' => __( 'Grow', 'aanur' ),
					'desc'  => __( 'Technical SEO, analytics and iteration, with a monthly report tied to revenue.', 'aanur' ),
				),
			);

			foreach ( $steps_data as $p ) :
				?>
				<a href="<?php echo esc_url( aanur_section_url( 'process', '#process' ) ); ?>" style="text-decoration: none; color: inherit; display: block;">
					<div style="background: #FFFFFF; border: 1px solid #E4E3DE; border-radius: 20px; padding: 28px; min-height: 240px; display: flex; flex-direction: column; gap: 12px; transition: transform 0.2s ease, box-shadow 0.2s ease;">
						<div style="display: flex; justify-content: space-between; font-size: 14px; color: #4A4F5C; font-weight: 500;">
							<span><?php echo esc_html( $p['step'] ); ?></span>
							<span><?php echo esc_html( $p['time'] ); ?></span>
						</div>
						<h3 class="d" style="margin: 24px 0 0; font-size: 30px; font-weight: 700; color: #0B0D12;">
							<?php echo esc_html( $p['title'] ); ?>
						</h3>
						<p style="margin: 0; color: #4A4F5C; font-size: 15px; line-height: 1.6;">
							<?php echo esc_html( $p['desc'] ); ?>
						</p>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 8. Engagement Models (Pricing) Section -->
	<section id="pricing" class="wrap aanur-light-section">
		<div style="display: flex; justify-content: space-between; gap: 32px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 48px;">
			<div>
				<h2 class="d" style="margin: 0; font-size: clamp(40px, 5vw, 64px); font-weight: 700; line-height: 1;">
					<?php esc_html_e( 'Engagement models', 'aanur' ); ?>
				</h2>
			</div>
			<div style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px;">
				<p style="margin: 0; max-width: 380px; color: #4A4F5C; font-size: 16px; line-height: 1.6;">
					<?php esc_html_e( 'Fixed scope for projects, a monthly retainer for ongoing work. Prices in USD.', 'aanur' ); ?>
				</p>
				<a href="<?php echo esc_url( aanur_section_url( 'pricing', '#pricing' ) ); ?>" class="aanur-light-inline-link" style="font-size: 15px; font-weight: 600; border-bottom: 2px solid #D94312; color: #0B0D12; text-decoration: none;">
					<?php esc_html_e( 'Compare all pricing →', 'aanur' ); ?>
				</a>
			</div>
		</div>

		<div class="aanur-light-pricing-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(300px, 100%), 1fr)); gap: 16px; align-items: stretch;">
			<!-- Model 1: Sprint -->
			<div class="aanur-price-hover-card" style="background: #FFFFFF; border: 1px solid #E4E3DE; border-radius: 24px; padding: 32px; display: flex; flex-direction: column; gap: 20px;">
				<div>
					<h3 style="margin: 0; font-size: 22px; font-weight: 600; color: #0B0D12;"><?php esc_html_e( 'Sprint', 'aanur' ); ?></h3>
					<div style="color: #4A4F5C; font-size: 14px; margin-top: 6px;"><?php esc_html_e( 'A focused 2–4 week engagement.', 'aanur' ); ?></div>
				</div>
				<div>
					<span class="d" style="font-size: 44px; font-weight: 700; color: #0B0D12;">From $1,500</span>
					<span style="color: #4A4F5C; font-size: 14px;"> / project</span>
				</div>
				<div class="aanur-price-features" style="display: flex; flex-direction: column; gap: 12px; font-size: 15px; border-top: 1px solid #E4E3DE; padding-top: 20px; flex-grow: 1; color: #0B0D12;">
					<div>• <?php esc_html_e( 'UX or technical SEO audit', 'aanur' ); ?></div>
					<div>• <?php esc_html_e( 'Prioritised action plan', 'aanur' ); ?></div>
					<div>• <?php esc_html_e( 'One round of revisions', 'aanur' ); ?></div>
				</div>
				<div class="aanur-price-static-action">
					<a href="<?php echo esc_url( home_url( '/contact/?plan=sprint' ) ); ?>" class="aanur-btn-outline-light" style="width: 100%; justify-content: center;">
						<?php esc_html_e( 'Book a sprint', 'aanur' ); ?>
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

			<!-- Model 2: Product Build (Featured Dark Card) -->
			<div class="aanur-price-hover-card aanur-price-card is-featured" style="background: #0B0D12; color: #F4F3EF; border-radius: 24px; padding: 32px; display: flex; flex-direction: column; gap: 20px; position: relative;">
				<div style="position: absolute; top: 24px; right: 24px; background: #D94312; color: #FFFFFF; font-size: 14px; font-weight: 700; padding: 6px 12px; border-radius: 999px; z-index: 2;">
					<?php esc_html_e( 'Most popular', 'aanur' ); ?>
				</div>
				<div>
					<h3 style="margin: 0; font-size: 22px; font-weight: 600; color: #FFFFFF;"><?php esc_html_e( 'Product build', 'aanur' ); ?></h3>
					<div style="color: #AEB7C8; font-size: 14px; margin-top: 6px;"><?php esc_html_e( 'End-to-end design and engineering.', 'aanur' ); ?></div>
				</div>
				<div>
					<span class="d" style="font-size: 44px; font-weight: 700; color: #FFFFFF;">From $4,500</span>
					<span style="color: #AEB7C8; font-size: 14px;"> / project</span>
				</div>
				<div class="aanur-price-features" style="display: flex; flex-direction: column; gap: 12px; font-size: 15px; border-top: 1px solid #262A35; padding-top: 20px; flex-grow: 1; color: #F4F3EF;">
					<div>• <?php esc_html_e( 'UI/UX and design system', 'aanur' ); ?></div>
					<div>• <?php esc_html_e( 'Flutter, WordPress or Webflow', 'aanur' ); ?></div>
					<div>• <?php esc_html_e( 'SEO-ready launch', 'aanur' ); ?></div>
					<div>• <?php esc_html_e( '30 days of support', 'aanur' ); ?></div>
				</div>
				<div class="aanur-price-static-action">
					<a href="<?php echo esc_url( home_url( '/contact/?plan=product-build' ) ); ?>" class="aanur-btn-primary-light" style="width: 100%; justify-content: center;">
						<?php esc_html_e( 'Start a project', 'aanur' ); ?>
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

			<!-- Model 3: Retainer -->
			<div class="aanur-price-hover-card" style="background: #FFFFFF; border: 1px solid #E4E3DE; border-radius: 24px; padding: 32px; display: flex; flex-direction: column; gap: 20px;">
				<div>
					<h3 style="margin: 0; font-size: 22px; font-weight: 600; color: #0B0D12;"><?php esc_html_e( 'Retainer', 'aanur' ); ?></h3>
					<div style="color: #4A4F5C; font-size: 14px; margin-top: 6px;"><?php esc_html_e( 'An embedded team for ongoing work.', 'aanur' ); ?></div>
				</div>
				<div>
					<span class="d" style="font-size: 44px; font-weight: 700; color: #0B0D12;">From $2,800</span>
					<span style="color: #4A4F5C; font-size: 14px;"> / month</span>
				</div>
				<div class="aanur-price-features" style="display: flex; flex-direction: column; gap: 12px; font-size: 15px; border-top: 1px solid #E4E3DE; padding-top: 20px; flex-grow: 1; color: #0B0D12;">
					<div>• <?php esc_html_e( 'Monthly roadmap and sprints', 'aanur' ); ?></div>
					<div>• <?php esc_html_e( 'Continuous SEO and performance', 'aanur' ); ?></div>
					<div>• <?php esc_html_e( 'Priority support', 'aanur' ); ?></div>
				</div>
				<div class="aanur-price-static-action">
					<a href="<?php echo esc_url( home_url( '/contact/?plan=retainer' ) ); ?>" class="aanur-btn-outline-light" style="width: 100%; justify-content: center;">
						<?php esc_html_e( 'Talk to us', 'aanur' ); ?>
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
	</section>

	<!-- 9. Standards (Dark Full-Width Section) -->
	<section style="background: #0B0D12; color: #F4F3EF; margin-top: clamp(72px, 10vw, 140px); padding: clamp(64px, 8vw, 110px) 0;">
		<div class="wrap">
			<div style="display: flex; justify-content: space-between; gap: 24px; flex-wrap: wrap; align-items: flex-end;">
				<h2 class="d" style="margin: 0; font-size: clamp(38px, 4.5vw, 56px); font-weight: 700; line-height: 1; max-width: 620px;">
					<?php esc_html_e( 'Every project ships with', 'aanur' ); ?>
				</h2>
				<p style="margin: 0; max-width: 380px; color: #AEB7C8; font-size: 16px; line-height: 1.6;">
					<?php esc_html_e( 'Measurable standards, written into the scope, not promised in a pitch.', 'aanur' ); ?>
				</p>
			</div>

			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-top: 48px;">
				<div style="background: #12151C; border: 1px solid #262A35; border-radius: 20px; padding: 28px;">
					<div class="d" style="font-size: 34px; font-weight: 700; color: #FFFFFF;">WCAG 2.2 AA</div>
					<p style="margin: 10px 0 0; color: #AEB7C8; font-size: 15px; line-height: 1.6;">
						<?php esc_html_e( 'Accessible colour, focus states and real form controls.', 'aanur' ); ?>
					</p>
				</div>
				<div style="background: #12151C; border: 1px solid #262A35; border-radius: 20px; padding: 28px;">
					<div class="d" style="font-size: 34px; font-weight: 700; color: #FFFFFF;">LCP &lt; 1.8s</div>
					<p style="margin: 10px 0 0; color: #AEB7C8; font-size: 15px; line-height: 1.6;">
						<?php esc_html_e( 'Core Web Vitals targets checked before launch.', 'aanur' ); ?>
					</p>
				</div>
				<div style="background: #12151C; border: 1px solid #262A35; border-radius: 20px; padding: 28px;">
					<div class="d" style="font-size: 34px; font-weight: 700; color: #FFFFFF;">Schema ready</div>
					<p style="margin: 10px 0 0; color: #AEB7C8; font-size: 15px; line-height: 1.6;">
						<?php esc_html_e( 'Clean markup, structured data and a submitted sitemap.', 'aanur' ); ?>
					</p>
				</div>
				<div style="background: #12151C; border: 1px solid #262A35; border-radius: 20px; padding: 28px;">
					<div class="d" style="font-size: 34px; font-weight: 700; color: #FFFFFF;">30 days</div>
					<p style="margin: 10px 0 0; color: #AEB7C8; font-size: 15px; line-height: 1.6;">
						<?php esc_html_e( 'Of post-launch support on every product build.', 'aanur' ); ?>
					</p>
				</div>
			</div>
		</div>
	</section>

	<!-- 10. Integrated Client Reviews & Testimonials Section (Requested Feature) -->
	<section id="reviews" class="wrap aanur-light-reviews-section">
		<div style="display: flex; justify-content: space-between; gap: 32px; flex-wrap: wrap; align-items: flex-end;">
			<div>
				<div style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: #B8340A; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 8px;">
					<span style="color: #FFB703;">★ ★ ★ ★ ★</span>
					<span>5.0 / 5.0 Rating</span>
				</div>
				<h2 class="d" style="margin: 0; font-size: clamp(40px, 5vw, 64px); font-weight: 700; line-height: 1;">
					<?php esc_html_e( 'What clients say', 'aanur' ); ?>
				</h2>
			</div>
			<p style="margin: 0; max-width: 420px; color: #4A4F5C; font-size: 16px; line-height: 1.6;">
				<?php esc_html_e( 'Real feedback from founder partnerships across the USA, UK, Canada, Australia, and worldwide.', 'aanur' ); ?>
			</p>
		</div>

		<?php
		$reviews      = class_exists( 'Aanur_Review_Importer' ) ? Aanur_Review_Importer::get_reviews( '', 6 ) : array();
		$clutch_url   = get_theme_mod( 'aanur_social_clutch', 'https://clutch.co/profile/aanur' );
		$linkedin_url = get_theme_mod( 'aanur_social_linkedin', 'https://linkedin.com/company/aanur' );
		$reviews_cnt  = count( $reviews );
		?>

		<div class="aanur-light-reviews-grid">
			<?php
			if ( ! empty( $reviews ) ) :
				foreach ( $reviews as $rev_idx => $rev ) :
					$stars       = isset( $rev['rating'] ) ? intval( $rev['rating'] ) : 5;
					$rev_content = ! empty( $rev['quote'] ) ? $rev['quote'] : ( ! empty( $rev['content'] ) ? $rev['content'] : '' );
					$rev_name    = ! empty( $rev['name'] ) ? $rev['name'] : ( ! empty( $rev['author_name'] ) ? $rev['author_name'] : __( 'Client', 'aanur' ) );
					$rev_role    = ! empty( $rev['role'] ) ? $rev['role'] : ( ! empty( $rev['author_role'] ) ? $rev['author_role'] : __( 'Client Partner', 'aanur' ) );
					$initials     = ! empty( $rev['initials'] ) ? $rev['initials'] : ( ! empty( $rev_name ) ? strtoupper( substr( $rev_name, 0, 2 ) ) : 'VC' );
					$portal_url   = get_theme_mod( 'aanur_portal_url', 'https://portal.aanur.com' );
					$verify_link  = ! empty( $rev['source_url'] ) ? $rev['source_url'] : ( $portal_url ? $portal_url : ( $clutch_url ? $clutch_url : $linkedin_url ) );
					$verify_label = ! empty( $rev['platform'] ) ? sprintf( '%s ↗', $rev['platform'] ) : __( 'Clutch ↗', 'aanur' );
					$extra_cls    = ( $rev_idx >= 3 ) ? ' is-mobile-hidden' : '';
					?>
					<div class="aanur-light-review-card<?php echo esc_attr( $extra_cls ); ?>">
						<!-- Stars and quote -->
						<div>
							<div style="color: #FFB703; font-size: 18px; letter-spacing: 2px; margin-bottom: 16px;">
								<?php echo esc_html( str_repeat( '★', max( 1, min( 5, $stars ) ) ) ); ?>
							</div>
							<p class="aanur-light-review-quote">
								&ldquo;<?php echo esc_html( wp_strip_all_tags( $rev_content ) ); ?>&rdquo;
							</p>
						</div>

						<!-- Author info -->
						<div class="aanur-light-review-author">
							<div class="aanur-light-review-avatar">
								<?php if ( ! empty( $rev['avatar'] ) ) : ?>
									<img src="<?php echo esc_url( $rev['avatar'] ); ?>" alt="<?php echo esc_attr( $rev_name ); ?>" loading="lazy" width="44" height="44">
								<?php else : ?>
									<span><?php echo esc_html( $initials ); ?></span>
								<?php endif; ?>
							</div>
							<div style="flex: 1; min-width: 0;">
								<div style="font-weight: 700; font-size: 15px; color: #0B0D12; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
									<?php echo esc_html( $rev_name ); ?>
								</div>
								<div style="font-size: 14px; color: #4A4F5C; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
									<?php echo esc_html( $rev_role ); ?>
								</div>
							</div>
							<?php if ( ! empty( $verify_link ) ) : ?>
								<a href="<?php echo esc_url( $verify_link ); ?>" target="_blank" rel="noopener noreferrer" style="font-size: 14px; font-weight: 600; color: #00695C; background: #E6F4EA; padding: 6px 12px; min-height: 44px; display: inline-flex; align-items: center; border-radius: 999px; white-space: nowrap;" aria-label="<?php echo esc_attr( sprintf( __( 'Verify %s review', 'aanur' ), $rev_name ) ); ?>">
									<?php echo esc_html( $verify_label ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
					<?php
				endforeach;
			endif;
			?>
		</div>

		<?php if ( $reviews_cnt > 3 ) : ?>
		<div class="aanur-reviews-more-wrap">
			<button type="button" class="aanur-reviews-more-btn" aria-expanded="false" data-show-text="<?php echo esc_attr( sprintf( __( 'Show all reviews (%d)', 'aanur' ), $reviews_cnt ) ); ?>" data-hide-text="<?php esc_attr_e( 'Show fewer reviews', 'aanur' ); ?>">
				<?php echo esc_html( sprintf( __( 'Show all reviews (%d)', 'aanur' ), $reviews_cnt ) ); ?>
			</button>
		</div>
		<?php endif; ?>
	</section>

	<!-- 11. Questions (FAQ) Section -->
	<section id="faq" class="wrap aanur-light-section">
		<div style="display: flex; gap: 48px; flex-wrap: wrap;">
			<div style="flex: 1 1 280px;">
				<h2 class="d" style="margin: 0; font-size: clamp(40px, 5vw, 64px); font-weight: 700; line-height: 1;">
					<?php esc_html_e( 'Questions', 'aanur' ); ?>
				</h2>
				<p style="color: #4A4F5C; font-size: 15px; margin-top: 16px;">
					<?php esc_html_e( 'Something else?', 'aanur' ); ?>
					<a href="<?php echo esc_url( aanur_section_url( 'contact', '#contact' ) ); ?>" class="aanur-light-inline-link" style="color: #0B0D12; font-weight: 600; border-bottom: 2px solid #D94312; text-decoration: none;">
						<?php esc_html_e( 'Ask us.', 'aanur' ); ?>
					</a>
				</p>
			</div>

			<div style="flex: 2 1 600px;">
				<?php
				$faqs_list = array(
					array(
						'q' => 'Do you work with clients outside Bangladesh?',
						'a' => 'Yes. Most of our clients are in the USA, UK, Canada, Australia, New Zealand, Switzerland and South Korea, and we keep scheduled overlap hours for each time zone.',
					),
					array(
						'q' => 'Can you handle design, development and SEO together?',
						'a' => 'Yes. That is the point of Aanur: one team owns the product end to end, so nothing is lost between agencies.',
					),
					array(
						'q' => 'WordPress, Webflow or a custom build?',
						'a' => 'It depends on who edits the site, your integrations and how you plan to scale. We recommend a platform during discovery, before any build starts.',
					),
					array(
						'q' => 'Why Flutter for mobile apps?',
						'a' => 'One codebase ships to iOS and Android with native performance, which cuts build time and long-term maintenance cost.',
					),
					array(
						'q' => 'How long does a project take?',
						'a' => 'You get a fixed timeline after discovery. Typical ranges: 3–6 weeks for a website and 6–10 weeks for an MVP app.',
					),
				);

				foreach ( $faqs_list as $index => $faq_item ) :
					$is_first = false; // Collapsed by default for cleaner mobile viewport height
					?>
					<div class="aanur-light-faq-item">
						<button type="button" class="aanur-light-faq-btn" aria-expanded="false">
							<span><?php echo esc_html( $faq_item['q'] ); ?></span>
							<span class="aanur-light-faq-icon">+</span>
						</button>
						<div class="aanur-light-faq-answer">
							<?php echo esc_html( $faq_item['a'] ); ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 12. Contact Form Section -->
	<section id="contact" class="wrap aanur-light-section" style="padding-bottom: clamp(64px, 8vw, 120px);">
		<div class="aanur-light-contact-box">
			<div style="flex: 1 1 320px;">
				<h2 class="d" style="margin: 0; font-size: clamp(38px, 4.5vw, 60px); font-weight: 700; line-height: 1;">
					<?php esc_html_e( 'Let\'s build what\'s next', 'aanur' ); ?><span style="color: var(--aanur-light-accent-text, #B8340A);">.</span>
				</h2>
				<p style="color: #4A4F5C; font-size: 16px; line-height: 1.6; margin-top: 20px;">
					<?php esc_html_e( 'Tell us about your product. We reply within one business day with next steps and a call slot in your time zone.', 'aanur' ); ?>
				</p>
				<div style="margin-top: 32px; font-size: 14px; color: #4A4F5C; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
					<?php esc_html_e( 'Email', 'aanur' ); ?>
				</div>
				<a href="mailto:hello@aanur.com" class="aanur-light-inline-link" style="font-size: 20px; font-weight: 700; color: #0B0D12; margin-top: 4px;">
					hello@aanur.com
				</a>
				<div style="margin-top: 24px;">
					<div style="font-size: 14px; color: #4A4F5C; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">
						<?php esc_html_e( 'Instant Chat', 'aanur' ); ?>
					</div>
					<?php
					if ( function_exists( 'aanur_whatsapp_quick_pill' ) ) {
						aanur_whatsapp_quick_pill( __( 'Quick Chat · WhatsApp', 'aanur' ), __( 'Hi Aanur Studio! I have a project inquiry.', 'aanur' ), 'light' );
					}
					?>
				</div>
			</div>

			<form id="aanur-light-contact-form" style="flex: 1.4 1 420px; display: flex; flex-direction: column; gap: 20px;">
				<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
					<label class="lbl" for="inquiry-name">
						<?php esc_html_e( 'Name', 'aanur' ); ?>
						<input class="in" type="text" id="inquiry-name" name="name" required placeholder="<?php esc_attr_e( 'Your name', 'aanur' ); ?>">
					</label>
					<label class="lbl" for="inquiry-email">
						<?php esc_html_e( 'Work email', 'aanur' ); ?>
						<input class="in" type="email" id="inquiry-email" name="email" required placeholder="<?php esc_attr_e( 'you@company.com', 'aanur' ); ?>">
					</label>
				</div>

				<label class="lbl" for="inquiry-company">
					<?php esc_html_e( 'Company', 'aanur' ); ?>
					<input class="in" type="text" id="inquiry-company" name="company" placeholder="<?php esc_attr_e( 'Your company or project name', 'aanur' ); ?>">
				</label>

				<!-- Interactive Budget Chips -->
				<div class="lbl" role="group" aria-label="<?php esc_attr_e( 'Budget (USD)', 'aanur' ); ?>">
					<?php esc_html_e( 'Budget (USD)', 'aanur' ); ?>
					<input type="hidden" id="selected-budget" name="budget" value="$5k – $15k">
					<div style="display: flex; gap: 8px; flex-wrap: wrap;">
						<button type="button" class="chip aanur-budget-chip" data-value="Under $5k">Under $5k</button>
						<button type="button" class="chip aanur-budget-chip is-active" data-value="$5k – $15k">$5k – $15k</button>
						<button type="button" class="chip aanur-budget-chip" data-value="$15k – $40k">$15k – $40k</button>
						<button type="button" class="chip aanur-budget-chip" data-value="$40k+">$40k+</button>
					</div>
				</div>

				<!-- Interactive Service Chips -->
				<div class="lbl" role="group" aria-label="<?php esc_attr_e( 'What do you need?', 'aanur' ); ?>">
					<?php esc_html_e( 'What do you need?', 'aanur' ); ?>
					<div style="display: flex; gap: 8px; flex-wrap: wrap;">
						<button type="button" class="chip aanur-service-chip" data-value="UI/UX design">UI/UX design</button>
						<button type="button" class="chip aanur-service-chip" data-value="Website">Website</button>
						<button type="button" class="chip aanur-service-chip" data-value="Flutter app">Flutter app</button>
						<button type="button" class="chip aanur-service-chip" data-value="WordPress plugin">WordPress plugin</button>
						<button type="button" class="chip aanur-service-chip" data-value="Technical SEO">Technical SEO</button>
					</div>
				</div>

				<label class="lbl" for="inquiry-message">
					<?php esc_html_e( 'About the project', 'aanur' ); ?>
					<textarea class="in" id="inquiry-message" name="message" rows="4" placeholder="<?php esc_attr_e( 'Briefly describe your goals, timeline, and requirements...', 'aanur' ); ?>"></textarea>
				</label>

				<button type="submit" style="align-self: flex-start; background: #D94312; color: #FFFFFF; border: 0; font: inherit; font-weight: 600; font-size: 15px; padding: 15px 28px; border-radius: 999px; min-height: 48px; cursor: pointer; transition: transform 0.15s ease, opacity 0.15s ease;">
					<?php esc_html_e( 'Send enquiry →', 'aanur' ); ?>
				</button>

				<div id="aanur-contact-response" role="status" aria-live="polite" style="margin-top: 10px; font-size: 14px; font-weight: 500; display: none;"></div>
			</form>
		</div>
	</section>

<?php endif; ?>
</main>

<?php
get_footer( 'light' );
