<?php
/**
 * Aanur Template Tags & Helpers
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check whether an SEO plugin (Rank Math, Yoast, AIOSEO, SEOPress) is active.
 */
function aanur_has_seo_plugin() {
	return (
		defined( 'RANK_MATH_VERSION' ) ||
		class_exists( 'RankMath' ) ||
		class_exists( '\RankMath\Frontend\Frontend' ) ||
		function_exists( 'rank_math' ) ||
		defined( 'WPSEO_VERSION' ) ||
		class_exists( 'WPSEO_Options' ) ||
		function_exists( 'aioseo' ) ||
		defined( 'SEOPRESS_VERSION' )
	);
}

/**
 * Resolve a section/page URL safely: returns the published WP page permalink if it exists,
 * otherwise falls back to the homepage anchor (preventing 404s when pages aren't created yet).
 */
function aanur_section_url( $page_slug, $home_anchor = '' ) {
	$page = get_page_by_path( trim( (string) $page_slug, '/' ) );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page->ID );
	}
	$anchor = $home_anchor ? '#' . ltrim( (string) $home_anchor, '#' ) : '';
	return home_url( '/' . $anchor );
}

/**
 * Render Official Aanur Ribbon 'A' Brand Mark SVG (Traced from logo_2_orange_brand.pdf)
 */
function aanur_logo_mark_svg( $width = 36, $color = '#D94312', $class = '' ) {
	$width  = absint( $width ) ?: 36;
	$height = (int) round( $width * ( 521 / 915 ) );
	$cls    = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	ob_start();
	?>
	<svg<?php echo $cls; ?> width="<?php echo esc_attr( $width ); ?>" height="<?php echo esc_attr( $height ); ?>" viewBox="0 0 915 521" fill="none" aria-hidden="true" style="flex-shrink: 0; display: block;">
		<g fill="<?php echo esc_attr( $color ); ?>">
			<path d="M378,12 L533,12 L534,13 L544,13 L566,19 L583,29 L591,36 L601,48 L625,83 L902,497 L903,501 L893,507 L885,509 L763,509 L744,506 L732,502 L718,495 L703,484 L691,472 L675,452 L457,140 L406,73 L363,26 L362,19 L365,15 L369,13 L377,13 Z"/>
			<path d="M345,156 L439,157 L440,162 L409,201 L256,432 L241,454 L226,472 L216,481 L200,492 L181,501 L159,507 L149,508 L28,508 L22,507 L16,504 L12,500 L12,496 L179,249 L210,206 L227,189 L236,182 L250,173 L265,166 L284,160 L303,157 L344,157 Z"/>
			<path d="M460,317 L491,318 L508,321 L521,325 L547,338 L567,353 L578,364 L590,379 L671,494 L678,506 L675,509 L539,509 L530,508 L507,502 L491,494 L475,482 L452,456 L415,403 L392,378 L370,362 L348,352 L342,351 L339,347 L344,342 L356,336 L368,331 L395,323 L433,318 L459,318 Z"/>
		</g>
	</svg>
	<?php
	return trim( ob_get_clean() );
}

/**
 * Render Brand Logo (Custom Logo or Official Brand Mark + Wordmark)
 * Unified Official Brand Orange (#D94312) across homepage and all inner pages.
 */
function aanur_site_logo() {
	if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
		the_custom_logo();
	} else {
		echo aanur_logo_mark_svg( 38, '#D94312' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
		<span class="d aanur-brand-title"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Aanur' ); ?></span>
		<?php
	}
}

/**
 * Fallback primary navigation links
 */
function aanur_default_nav_links() {
	?>
	<ul class="aanur-nav-links navlinks">
		<li><a href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>"><?php esc_html_e( 'Work', 'aanur' ); ?></a></li>
		<li><a href="<?php echo esc_url( aanur_section_url( 'services', '#services' ) ); ?>"><?php esc_html_e( 'Services', 'aanur' ); ?></a></li>
		<li><a href="<?php echo esc_url( aanur_section_url( 'process', '#process' ) ); ?>"><?php esc_html_e( 'Process', 'aanur' ); ?></a></li>
		<li><a href="<?php echo esc_url( aanur_section_url( 'pricing', '#pricing' ) ); ?>"><?php esc_html_e( 'Pricing', 'aanur' ); ?></a></li>
		<li><a href="<?php echo esc_url( aanur_section_url( 'about', '#studio' ) ); ?>"><?php esc_html_e( 'Studio', 'aanur' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#reviews' ) ); ?>"><?php esc_html_e( 'Reviews', 'aanur' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Fallback mobile navigation links
 */
function aanur_default_mobile_nav_links() {
	?>
	<ul class="aanur-mobile-nav">
		<li><a href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>"><?php esc_html_e( 'Work', 'aanur' ); ?></a></li>
		<li><a href="<?php echo esc_url( aanur_section_url( 'services', '#services' ) ); ?>"><?php esc_html_e( 'Services', 'aanur' ); ?></a></li>
		<li><a href="<?php echo esc_url( aanur_section_url( 'process', '#process' ) ); ?>"><?php esc_html_e( 'Process', 'aanur' ); ?></a></li>
		<li><a href="<?php echo esc_url( aanur_section_url( 'pricing', '#pricing' ) ); ?>"><?php esc_html_e( 'Pricing', 'aanur' ); ?></a></li>
		<li><a href="<?php echo esc_url( aanur_section_url( 'about', '#studio' ) ); ?>"><?php esc_html_e( 'Studio', 'aanur' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#reviews' ) ); ?>"><?php esc_html_e( 'Reviews', 'aanur' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Accessible Breadcrumb navigation
 */
function aanur_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	// 1. If Rank Math breadcrumbs are active, output Rank Math native breadcrumb
	if ( function_exists( 'rank_math_the_breadcrumbs' ) ) {
		rank_math_the_breadcrumbs();
		return;
	}

	// 2. If Yoast breadcrumbs are active, output Yoast native breadcrumb
	if ( function_exists( 'yoast_breadcrumb' ) ) {
		yoast_breadcrumb( '<nav aria-label="' . esc_attr__( 'Breadcrumbs', 'aanur' ) . '" class="aanur-breadcrumbs">', '</nav>' );
		return;
	}

	echo '<nav aria-label="' . esc_attr__( 'Breadcrumbs', 'aanur' ) . '" class="aanur-breadcrumbs">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'aanur' ) . '</a>';
	echo '<span class="aanur-breadcrumbs-sep">/</span>';

	if ( is_single() ) {
		$category = get_the_category();
		if ( ! empty( $category ) ) {
			echo '<a href="' . esc_url( get_category_link( $category[0]->term_id ) ) . '">' . esc_html( $category[0]->name ) . '</a>';
			echo '<span class="aanur-breadcrumbs-sep">/</span>';
		}
		echo '<span>' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_page() ) {
		global $post;
		if ( $post && $post->post_parent ) {
			$ancestors = get_post_ancestors( $post->ID );
			$ancestors = array_reverse( $ancestors );
			foreach ( $ancestors as $ancestor ) {
				echo '<a href="' . esc_url( get_permalink( $ancestor ) ) . '">' . esc_html( get_the_title( $ancestor ) ) . '</a>';
				echo '<span class="aanur-breadcrumbs-sep">/</span>';
			}
		}
		echo '<span>' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_home() ) {
		echo '<span>' . esc_html__( 'Insights & Articles', 'aanur' ) . '</span>';
	} elseif ( is_archive() ) {
		the_archive_title( '<span>', '</span>' );
	} elseif ( is_search() ) {
		echo '<span>' . sprintf( esc_html__( 'Search: %s', 'aanur' ), get_search_query() ) . '</span>';
	} elseif ( is_404() ) {
		echo '<span>' . esc_html__( '404 Not Found', 'aanur' ) . '</span>';
	}

	echo '</nav>';
}

/**
 * Estimated Reading Time Helper
 */
function aanur_reading_time( $post_id = 0 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$content    = get_post_field( 'post_content', $post_id );
	$word_count = str_word_count( wp_strip_all_tags( $content ) );
	$minutes    = max( 1, (int) ceil( $word_count / 200 ) );
	/* translators: %d: estimated minutes */
	return sprintf( esc_html__( '%d min read', 'aanur' ), $minutes );
}

/**
 * JSON-LD Structured Data Output
 * Emits Organization, WebSite, and ProfessionalService schema.
 * Skips if Rank Math or Yoast SEO are already managing schema.
 */
function aanur_render_jsonld() {
	// Check if Rank Math, Yoast, AIOSEO, or SEOPress are active to avoid duplicate Organization/WebSite schema
	if ( aanur_has_seo_plugin() ) {
		return;
	}

	$home_url   = home_url( '/' );
	$site_name  = get_bloginfo( 'name' );
	$site_desc  = get_bloginfo( 'description' );
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	$logo_url   = $custom_logo_id ? wp_get_attachment_image_url( $custom_logo_id, 'full' ) : $home_url . 'wp-content/themes/aanur/assets/images/dash_light.jpg';

	$same_as = function_exists( 'aanur_get_brand_same_as_urls' ) ? aanur_get_brand_same_as_urls() : array();
	if ( empty( $same_as ) ) {
		$socials = array( 'linkedin', 'clutch', 'dribbble', 'github' );
		foreach ( $socials as $soc ) {
			$url = get_theme_mod( 'aanur_social_' . $soc );
			if ( ! empty( $url ) ) {
				$same_as[] = esc_url( $url );
			}
		}
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			// Organization
			array(
				'@type'         => 'Organization',
				'@id'           => $home_url . '#organization',
				'name'          => 'Aanur',
				'alternateName' => array( 'AanurSoft', 'Aanur Studio' ),
				'url'           => $home_url,
				'logo'          => array(
					'@type'      => 'ImageObject',
					'@id'        => $home_url . '#logo',
					'inLanguage' => get_bloginfo( 'language' ),
					'url'        => $logo_url,
					'caption'    => 'Aanur Studio',
				),
				'founder'       => array(
					'@type' => 'Person',
					'name'  => 'Md. Khairul Islam',
					'jobTitle' => 'Founder & Product Lead',
				),
				'sameAs'        => $same_as,
			),
			// WebSite
			array(
				'@type'  => 'WebSite',
				'@id'    => $home_url . '#website',
				'url'    => $home_url,
				'name'   => $site_name,
				'description' => $site_desc,
				'publisher' => array(
					'@id' => $home_url . '#organization',
				),
				'potentialAction' => array(
					'@type'       => 'SearchAction',
					'target'      => $home_url . '?s={search_term_string}',
					'query-input' => 'required name=search_term_string',
				),
				'inLanguage' => get_bloginfo( 'language' ),
			),
			// ProfessionalService
			array(
				'@type'        => 'ProfessionalService',
				'@id'          => $home_url . '#service',
				'name'         => 'Aanur Digital Product & Engineering Studio',
				'url'          => $home_url,
				'image'        => $logo_url,
				'priceRange'   => '$$$',
				'address'      => array(
					'@type'          => 'PostalAddress',
					'addressCountry' => 'BD',
				),
				'areaServed'   => array( 'US', 'GB', 'CA', 'AU', 'NZ', 'CH', 'KR' ),
				'description'  => 'Product & UI/UX design, Flutter apps, WordPress engineering, and technical SEO for startups and scale-ups.',
			),
		),
	);

	if ( is_front_page() ) {
		$schema['@graph'][] = array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'What happens in the first week?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'We begin with an alignment workshop to define clear product metrics, lock down architecture choices, map core user flows, and establish a live weekly shipping rhythm.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Who actually does the design and engineering work?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'You work directly with senior product designers, WordPress engineers, and Flutter specialists — never handed off to junior freelancers or outside subcontractors.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can you work alongside our existing engineering team?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. We frequently plug into existing GitHub repositories, Slack workspaces, and Jira/Linear boards as a focused external product pod.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Do we own the Figma files, code, and intellectual property?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => '100%. Every design token, Figma library, custom theme, WordPress plugin, and mobile codebase is transferred directly to your organization upon handover.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How do you collaborate across US, UK, and APAC time zones?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'We maintain flexible synchronous overlap windows with EST, GMT, and AEST paired with asynchronous Loom updates and live staging deployments.',
					),
				),
			),
		);
	}

	echo "\n<!-- Aanur Theme Structured Data (JSON-LD) -->\n";
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . "</script>\n";
}

/**
 * Service Configuration Registry
 */
function aanur_get_service_config( $slug = '' ) {
	$services = array(
		'ui-ux-design' => array(
			'title'       => 'Product & UI/UX Design',
			'hero_badge'  => 'B2B SaaS UI/UX Design Agency &middot; USA &amp; UK',
			'meta_title'  => 'SaaS UI/UX Design Agency (USA & UK) | Aanur',
			'meta_desc'   => 'Research-led SaaS UI/UX design, tokenized Figma systems, and clickable prototypes for US & UK startups. WCAG 2.2 AA & direct senior lead access.',
			'lead'        => 'A senior B2B SaaS UI/UX design agency crafting intuitive digital products and tokenized Figma systems for fast-moving US & UK teams.',
			'description' => 'Great software begins with rigorous product research, clear visual hierarchy, and frictionless user flows. Our senior UI/UX designers serve SaaS startups and scale-ups across the USA and UK with production-ready Figma design systems built for engineering speed.',
			'deliverables' => array(
				'User journey mapping & information architecture',
				'Tokenized Figma component library with variables',
				'High-fidelity interactive clickable prototypes',
				'WCAG 2.2 AA accessibility audit & color contrast testing',
				'Design-to-code technical handoff specifications',
				'Comprehensive design QA during engineering sprints',
			),
			'process' => array(
				array( 'step' => '01', 'title' => 'Discovery & User Research', 'desc' => 'Stakeholder workshops, competitor heuristic benchmarking, and user persona validation.' ),
				array( 'step' => '02', 'title' => 'Information Architecture', 'desc' => 'Wireframing key interaction flows, navigation hierarchies, and data tables.' ),
				array( 'step' => '03', 'title' => 'Design System & Tokens', 'desc' => 'Atomic component library with Figma variables for light/dark themes and density modes.' ),
				array( 'step' => '04', 'title' => 'Prototype & User Testing', 'desc' => 'Clickable micro-interactions tested with target users before committing engineering resources.' ),
			),
			'tools' => array( 'Figma', 'FigJam', 'Principle', 'Contrast WCAG', 'Maze', 'Lottie' ),
			'case_studies' => array(
				array( 'title' => 'Audit Shortcut', 'tag' => 'Compliance SaaS', 'desc' => 'Dashboard UI, design tokens & marketing architecture for automated audit workflows.', 'img' => 'case-studies/audit-shortcut.jpg', 'url' => 'https://auditshortcut.com', 'external' => true ),
				array( 'title' => 'Aura Beauty & Spa', 'tag' => 'Booking UX', 'desc' => 'Calm service-booking interface engineered for mobile clarity and high conversion.', 'img' => 'case-studies/beauty-skincare.jpg', 'url' => 'https://aurabeautyspa.com', 'external' => true ),
			),
			'faqs' => array(
				array( 'q' => 'What deliverables do you provide in Figma?', 'a' => 'You receive a complete, organized Figma file with atomic components, typography and color variables, responsive Auto Layout frames, interactive prototype states, and developer handoff notes.' ),
				array( 'q' => 'How long does a product design sprint take?', 'a' => 'A focused UI/UX sprint typically spans 2 to 4 weeks. End-to-end design for an MVP product takes 4 to 8 weeks depending on scope.' ),
				array( 'q' => 'Do your designs adhere to accessibility standards?', 'a' => 'Yes. Every interface is checked against WCAG 2.2 AA criteria for color contrast, minimum tap target sizing, focus ring indicators, and screen reader semantic tagging.' ),
				array( 'q' => 'How do you coordinate with our development team?', 'a' => 'We provide documented design tokens, CSS variable exports, and participate directly in sprint planning to review staging builds and maintain 100% design fidelity.' ),
			),
			'curated_reviews' => array(
				array(
					'name'     => 'Alex Vance',
					'initials' => 'AV',
					'role'     => 'VP of Product',
					'company'  => 'Ledgerly Inc. (USA)',
					'project'  => 'Fintech Treasury Dashboard',
					'rating'   => 5,
					'title'    => 'Exceptional design execution and speed',
					'date'     => 'March 14, 2026',
					'content'  => 'Aanur delivered our design system in 12 weeks. Our engineering team praised how cleanly the Figma tokens mapped to React. Our active user retention increased by 340% post-launch.',
				),
				array(
					'name'     => 'Elena Rostova',
					'initials' => 'ER',
					'role'     => 'Head of Design',
					'company'  => 'Orbit Metrics (UK)',
					'project'  => 'Analytics Web Application',
					'rating'   => 5,
					'title'    => 'Turned complex data into an effortless interface',
					'date'     => 'January 28, 2026',
					'content'  => 'Displaying thousands of cohort data points without overwhelming non-technical users was our biggest challenge. Aanur solved it with clean hierarchy and accessible visual indicators.',
				),
				array(
					'name'     => 'Marcus Chen',
					'initials' => 'MC',
					'role'     => 'Co-Founder & CEO',
					'company'  => 'Synthetix Labs (Korea)',
					'project'  => 'AI Workbench Interface',
					'rating'   => 5,
					'title'    => 'Deep technical understanding and rapid turnaround',
					'date'     => 'February 9, 2026',
					'content'  => 'Working directly with senior product designers who understand developer ergonomics cut our discovery cycle in half. Highly recommended for complex technical software.',
				),
			),
		),
		'web-development' => array(
			'title'       => 'Websites on WordPress & Webflow',
			'hero_badge'  => 'Custom WordPress Development Agency &middot; USA &amp; UK',
			'meta_title'  => 'Custom WordPress Development Agency (US & UK) | Aanur',
			'meta_desc'   => 'Bespoke, bloat-free custom WordPress themes engineered for US & UK scale-ups. Sub-1.8s LCP, clean schema, and risk-free SEO migrations.',
			'lead'        => 'As a custom WordPress development agency serving the USA and UK, we engineer fast, secure marketing sites built to rank and convert.',
			'description' => 'We build bespoke WordPress themes, clean block architectures, and headless builds for growth teams in the US and UK. Zero third-party page builder bloat, semantic HTML5, clean JSON-LD schema, and verified sub-1.8 second LCP on mobile devices.',
			'deliverables' => array(
				'Custom WordPress classic & block theme engineering',
				'Tailored Webflow CMS setups with smooth interactions',
				'Sub-1.8s Largest Contentful Paint (LCP) performance',
				'Headless WordPress integrations with Next.js & REST API',
				'Risk-free platform migrations with 301 SEO mapping',
				'Full WCAG 2.2 AA accessibility and cross-browser testing',
			),
			'process' => array(
				array( 'step' => '01', 'title' => 'Technical Architecture', 'desc' => 'Choosing between custom WordPress, Webflow, or Headless based on content editors and scale.' ),
				array( 'step' => '02', 'title' => 'Semantic Slicing & Tokens', 'desc' => 'Translating Figma design tokens into clean, modular CSS and semantic HTML5.' ),
				array( 'step' => '03', 'title' => 'CMS Customization', 'desc' => 'Configuring intuitive custom fields and block patterns so content editing is straightforward.' ),
				array( 'step' => '04', 'title' => 'Core Web Vitals QA & Cutover', 'desc' => 'Lighthouse audits, zero layout shift verification, and zero-downtime DNS deployment.' ),
			),
			'tools' => array( 'WordPress', 'Webflow', 'PHP 8.4', 'Next.js', 'Tailwind', 'Lighthouse' ),
			'case_studies' => array(
				array( 'title' => 'Golden Grove Co.', 'tag' => 'DTC & E-Commerce', 'desc' => 'High-speed editorial storefront engineered for sub-1.6s LCP and checkout flow.', 'img' => 'case-studies/golden-grove.jpg', 'url' => 'https://goldengrove.co', 'external' => true ),
				array( 'title' => 'Electric Solution', 'tag' => 'WordPress Platform', 'desc' => 'Custom B2B/B2C service architecture with structured schema and lead funnels.', 'img' => 'case-studies/electrical-services.jpg', 'url' => 'https://electricsolution.io', 'external' => true ),
			),
			'faqs' => array(
				array( 'q' => 'Do you use Elementor or custom bespoke themes?', 'a' => 'We build custom lightweight PHP themes and clean, bloat-free Elementor widget architectures so your team gets visual editing flexibility without sacrificing sub-1.8s load speed.' ),
				array( 'q' => 'Can our marketing team edit text and images easily?', 'a' => 'Yes. We configure intuitive Gutenberg block patterns and custom fields so anyone on your marketing team can publish new landing pages without writing code.' ),
				array( 'q' => 'How do you guarantee Core Web Vitals?', 'a' => 'We self-host WOFF2 variable fonts, defer non-critical scripts, enforce strict aspect ratios to eliminate layout shifts (CLS = 0), and implement server-side page caching.' ),
				array( 'q' => 'Can you migrate our existing site without losing SEO rankings?', 'a' => 'Yes. We extract and audit all existing URLs, map 1:1 301 redirects, replicate structured JSON-LD schema, and verify indexation in Google Search Console post-launch.' ),
			),
			'curated_reviews' => array(
				array(
					'name'     => 'Julian Meyer',
					'initials' => 'JM',
					'role'     => 'CTO',
					'company'  => 'Fieldnote Research (Switzerland)',
					'project'  => 'Webflow CMS & Marketing Hub',
					'rating'   => 5,
					'title'    => 'Achieved 98 on mobile Lighthouse score',
					'date'     => 'February 18, 2026',
					'content'  => 'Aanur engineered our marketing site with unbelievable speed. The page transitions are instantaneous, and our editorial team can publish articles in minutes without technical assistance.',
				),
				array(
					'name'     => 'David Sterling',
					'initials' => 'DS',
					'role'     => 'Director of Marketing',
					'company'  => 'B2B Cloud (Canada)',
					'project'  => 'Custom WordPress Platform',
					'rating'   => 5,
					'title'    => 'Migrated 300+ pages with zero organic traffic loss',
					'date'     => 'January 12, 2026',
					'content'  => 'Their technical precision during our website migration was stellar. 301 redirects were flawless, and our Core Web Vitals passed all Google Search Console assessments on day one.',
				),
				array(
					'name'     => 'Sophia Laurent',
					'initials' => 'SL',
					'role'     => 'Co-Founder',
					'company'  => 'Vesper Studio (France)',
					'project'  => 'Editorial eCommerce Experience',
					'rating'   => 5,
					'title'    => 'Craftsmanship without page builder bloat',
					'date'     => 'December 20, 2025',
					'content'  => 'Most agencies install 40 plugins that slow everything down. Aanur wrote clean, bespoke PHP and modular CSS. The speed improvement directly increased our checkout conversions.',
				),
			),
		),
		'flutter-apps' => array(
			'title'       => 'Flutter Apps & Mobile Engineering',
			'hero_badge'  => 'Flutter App Development Agency &middot; USA &amp; UK',
			'meta_title'  => 'Flutter App Development Agency (US & UK) | Aanur',
			'meta_desc'   => 'Cross-platform iOS & Android Flutter mobile apps engineered for US & UK startups. 60fps performance, offline sync, and full App Store launch.',
			'lead'        => 'Cross-platform Flutter app development for US and UK startups shipping native-grade iOS and Android products from a unified codebase.',
			'description' => 'Our Flutter app development agency helps startups across the USA and UK launch native-grade iOS, Android, and desktop applications faster. We engineer 60fps Impeller animations, offline-first SQLite architectures, and seamless API integrations.',
			'deliverables' => array(
				'Unified Flutter codebase for iOS and Android',
				'60fps & 120fps silky animations with Impeller engine',
				'Offline-first caching with SQLite, Hive & background sync',
				'Custom WordPress REST & GraphQL API bridges',
				'Push notifications, deep linking & biometric auth',
				'App Store & Google Play submission and CI/CD setup',
			),
			'process' => array(
				array( 'step' => '01', 'title' => 'Architecture & Schema', 'desc' => 'Designing state management (Bloc/Riverpod), offline caching layers, and API endpoints.' ),
				array( 'step' => '02', 'title' => 'Widget Hierarchy', 'desc' => 'Building modular Flutter widget trees with strict token adherence to the Figma design system.' ),
				array( 'step' => '03', 'title' => 'API & State Integration', 'desc' => 'Wiring REST/GraphQL endpoints, handling offline queues, and implementing push notifications.' ),
				array( 'step' => '04', 'title' => 'Device QA & Store Launch', 'desc' => 'Testing across physical iOS and Android devices, resolving edge cases, and publishing to stores.' ),
			),
			'tools' => array( 'Flutter 3.x', 'Dart', 'Firebase', 'SQLite', 'Bloc', 'Codemagic' ),
			'case_studies' => array(
				array( 'title' => 'Colorado Roofing', 'tag' => 'Field & Mobile Web', 'desc' => 'Mobile-first inspection estimator and real-time job scheduling experience.', 'img' => 'case-studies/roofing-exterior.jpg', 'url' => 'https://coloradoroofing.com', 'external' => true ),
				array( 'title' => 'Magical Forest Resort', 'tag' => 'Booking & App UX', 'desc' => 'Seamless mobile reservation flow and real-time cabin availability UX.', 'img' => 'case-studies/magical-resort.jpg', 'url' => 'https://magicalforestresort.com', 'external' => true ),
			),
			'faqs' => array(
				array( 'q' => 'Why choose Flutter over native Swift and Kotlin?', 'a' => 'Flutter cuts initial development and ongoing maintenance costs by approximately 40% while sharing 100% of business logic across iOS and Android with genuine 60fps native performance.' ),
				array( 'q' => 'Can Flutter apps work offline?', 'a' => 'Yes. We architect all our apps with offline-first local database caching (using SQLite or Hive), so users can continue working seamlessly without an internet connection.' ),
				array( 'q' => 'Can Flutter connect to our WordPress backend?', 'a' => 'Absolutely. We regularly engineer custom REST API endpoints in WordPress to power mobile app feeds, authentication, and push notifications.' ),
				array( 'q' => 'Do you manage App Store and Google Play submissions?', 'a' => 'Yes. We handle developer provisioning profiles, release signing, screenshots, compliance review guidelines, and staging TestFlight deployments.' ),
			),
			'curated_reviews' => array(
				array(
					'name'     => 'Liam O\'Connor',
					'initials' => 'LO',
					'role'     => 'Founder & CEO',
					'company'  => 'Pulse Fitness (Australia)',
					'project'  => 'Cross-Platform Coaching App',
					'rating'   => 5,
					'title'    => '4.9 stars on the App Store from week two',
					'date'     => 'March 2, 2026',
					'content'  => 'Building with Flutter allowed us to launch simultaneously on iPhone and Android. The offline workout logging and real-time biometric charts feel completely native.',
				),
				array(
					'name'     => 'Dr. Aris Thorne',
					'initials' => 'AT',
					'role'     => 'Co-Founder',
					'company'  => 'MedLog Health (USA)',
					'project'  => 'Healthcare Telemetry App',
					'rating'   => 5,
					'title'    => 'Flawless Bluetooth sync and local database caching',
					'date'     => 'January 20, 2026',
					'content'  => 'Aanur delivered clean, documented Dart code that easily passed our HIPAA and clinical security compliance audits. Their weekly video walkthroughs kept us in sync.',
				),
				array(
					'name'     => 'Hannah Schmidt',
					'initials' => 'HS',
					'role'     => 'Head of Product',
					'company'  => 'Kairo Delivery (Germany)',
					'project'  => 'Driver & Logistics App',
					'rating'   => 5,
					'title'    => 'Zero stutter and rock-solid crash-free rate',
					'date'     => 'November 15, 2025',
					'content'  => '99.8% crash-free sessions across over 10,000 active delivery drivers. The architecture handles real-time GPS streaming without draining device batteries.',
				),
			),
		),
		'technical-seo' => array(
			'title'       => 'Technical SEO & Core Web Vitals',
			'hero_badge'  => 'Technical SEO Agency &middot; USA &amp; UK Startups',
			'meta_title'  => 'Technical SEO & Core Web Vitals Agency (US/UK) | Aanur',
			'meta_desc'   => 'Engineering-led technical SEO, Core Web Vitals (LCP < 1.8s), hreflang & JSON-LD schema audits driving pipeline for US & UK startups.',
			'lead'        => 'An engineering-led technical SEO agency helping US and UK startups eliminate crawl waste, pass Core Web Vitals, and grow organic pipeline.',
			'description' => 'Effective organic growth for SaaS and B2B brands in the USA and UK starts below the surface: clean crawl architecture, fast DOM rendering, rich JSON-LD schema graphs, international hreflang targeting, and verified Core Web Vitals.',
			'deliverables' => array(
				'Exhaustive technical crawlability & indexing diagnostic audit',
				'Core Web Vitals remediation (LCP < 1.8s, INP < 150ms, CLS = 0)',
				'Custom Schema.org JSON-LD graphs (Service, FAQ, Review, Organization)',
				'Multi-regional hreflang & international SEO targeting',
				'JavaScript hydration & DOM depth optimization',
				'Monthly search revenue telemetry & organic attribution report',
			),
			'process' => array(
				array( 'step' => '01', 'title' => 'Deep Crawl Diagnostic', 'desc' => 'Simulating Googlebot crawls using Screaming Frog to identify redirect loops and index bloat.' ),
				array( 'step' => '02', 'title' => 'Schema & Architecture', 'desc' => 'Implementing rich JSON-LD schema entities so Google extracts star ratings and FAQ snippets.' ),
				array( 'step' => '03', 'title' => 'Core Web Vitals Fixes', 'desc' => 'Remediating Interaction to Next Paint (INP) and Largest Contentful Paint (LCP) bottlenecks.' ),
				array( 'step' => '04', 'title' => 'Search Console Telemetry', 'desc' => 'Monitoring live field data and organic keyword positions across key target markets.' ),
			),
			'tools' => array( 'Google Search Console', 'Screaming Frog', 'Lighthouse', 'PageSpeed Insights', 'Schema.org' ),
			'case_studies' => array(
				array( 'title' => 'Audit Shortcut', 'tag' => 'Technical SEO & SaaS', 'desc' => 'Structured JSON-LD, clean URL hierarchy & +140% organic SaaS visibility.', 'img' => 'case-studies/audit-shortcut.jpg', 'url' => 'https://auditshortcut.com', 'external' => true ),
				array( 'title' => 'Colorado Roofing', 'tag' => 'Local & CWV SEO', 'desc' => 'Sub-1.5s mobile LCP and service-area schema driving qualified local leads.', 'img' => 'case-studies/roofing-exterior.jpg', 'url' => 'https://coloradoroofing.com', 'external' => true ),
			),
			'faqs' => array(
				array( 'q' => 'How does technical SEO differ from content marketing?', 'a' => 'Technical SEO ensures that search engines can discover, crawl, render, and index your content efficiently without hitting speed, script, or architecture bottlenecks.' ),
				array( 'q' => 'What are Core Web Vitals and why do they affect rankings?', 'a' => 'Core Web Vitals (LCP, INP, CLS) are Google’s official page experience metrics. Sites that pass all three metrics receive ranking preference and experience higher conversion rates.' ),
				array( 'q' => 'Do you provide structured schema markup for star ratings?', 'a' => 'Yes. We implement Schema.org Service, AggregateRating, and Review JSON-LD data so star ratings and review counts can appear directly on Google search result snippets.' ),
				array( 'q' => 'How soon do technical SEO changes reflect in Google?', 'a' => 'Crawl and indexing improvements typically reflect within 2 to 4 weeks after sitemap re-submission, while full organic rank gains mature over 60 to 90 days.' ),
			),
			'curated_reviews' => array(
				array(
					'name'     => 'Sarah Jenkins',
					'initials' => 'SJ',
					'role'     => 'VP of Growth',
					'company'  => 'ScaleIQ (USA)',
					'project'  => 'Technical SEO Overhaul',
					'rating'   => 5,
					'title'    => '+140% organic search traffic in four months',
					'date'     => 'February 24, 2026',
					'content'  => 'Aanur resolved our JavaScript hydration issues and implemented structured schema graphs. We began outranking legacy competitors for high-intent keywords.',
				),
				array(
					'name'     => 'Oliver Bennett',
					'initials' => 'OB',
					'role'     => 'Head of Marketing',
					'company'  => 'FinEdge Solutions (UK)',
					'project'  => 'Core Web Vitals Remediation',
					'rating'   => 5,
					'title'    => 'Passed all Core Web Vitals assessments',
					'date'     => 'January 18, 2026',
					'content'  => 'Our mobile URLs failed LCP and INP metrics on Google Search Console. Aanur audited our code, eliminated render-blocking assets, and got us 100% passing status.',
				),
				array(
					'name'     => 'Kevin Park',
					'initials' => 'KP',
					'role'     => 'Director of Organic Search',
					'company'  => 'TechVenture Asia (Korea)',
					'project'  => 'International hreflang & Indexing',
					'rating'   => 5,
					'title'    => 'Impeccable multi-region technical architecture',
					'date'     => 'December 10, 2025',
					'content'  => 'Managing search indexation across English, Japanese, and Korean portals was a nightmare before Aanur restructured our hreflang tags and sitemap feeds. Exceptional work.',
				),
			),
		),
		'wordpress-plugin-development' => array(
			'title'       => 'Custom WordPress Plugin Development',
			'hero_badge'  => 'WordPress Plugin Engineering &middot; USA &amp; UK',
			'meta_title'  => 'Custom WordPress Plugin Development Agency | Aanur',
			'meta_desc'   => 'Secure, scalable custom WordPress plugins, WooCommerce logic, and REST API integrations engineered for growing US & UK businesses.',
			'lead'        => 'A custom WordPress plugin development agency building secure extensions, WooCommerce workflows, and REST API bridges built to scale.',
			'description' => 'Off-the-shelf plugins slow down databases and create security risks. We engineer clean, object-oriented custom WordPress plugins following WordPress Coding Standards, nonce security, custom REST endpoints, and zero bloat for US and UK companies.',
			'deliverables' => array(
				'Bespoke WordPress plugins built with PHP 8.2+ OOP standards',
				'Custom REST API & webhook bridges for CRM, ERP & SaaS sync',
				'Custom WooCommerce checkout, pricing & fulfillment logic',
				'Custom Gutenberg blocks & Elementor widget extensions',
				'Hardened security: nonces, capability checks & prepared SQL',
				'Automated PHPUnit checks, clean Git repo & upgrade docs',
			),
			'process' => array(
				array( 'step' => '01', 'title' => 'Plugin Scope & Hooks', 'desc' => 'Mapping WordPress actions, filters, custom post types, and database indexing needs.' ),
				array( 'step' => '02', 'title' => 'Modular Architecture', 'desc' => 'Writing PSR-4 / WPCS compliant classes with clean admin settings and sanitized inputs.' ),
				array( 'step' => '03', 'title' => 'API & WooCommerce Integration', 'desc' => 'Connecting third-party webhooks, Stripe/payment flows, and background Action Scheduler queues.' ),
				array( 'step' => '04', 'title' => 'Security Audit & Handover', 'desc' => 'Verifying zero PHP notices, nonce protection, and transferring full plugin IP.' ),
			),
			'tools' => array( 'PHP 8.4', 'WordPress REST API', 'WooCommerce', 'WP-CLI', 'ACF', 'Action Scheduler' ),
			'case_studies' => array(
				array( 'title' => 'Electric Solution', 'tag' => 'Custom Plugin & API', 'desc' => 'Bespoke service dispatch rules, quote pricing calculator & CRM webhook sync.', 'img' => 'case-studies/electrical-services.jpg', 'url' => 'https://electricsolution.io', 'external' => true ),
				array( 'title' => 'Golden Grove Co.', 'tag' => 'WooCommerce Logic', 'desc' => 'Custom bundle pricing engine and lightning-fast headless cart caching.', 'img' => 'case-studies/golden-grove.jpg', 'url' => 'https://goldengrove.co', 'external' => true ),
			),
			'faqs' => array(
				array( 'q' => 'When should we commission a custom WordPress plugin instead of off-the-shelf?', 'a' => 'When multiple heavy plugins cause database slowdowns, security conflicts, or fail to match your exact WooCommerce, SaaS billing, or CRM workflow.' ),
				array( 'q' => 'Will custom plugins survive future WordPress core updates?', 'a' => 'Yes. We rely strictly on documented WordPress Core APIs, hooks, and Action Scheduler patterns without modifying core files.' ),
				array( 'q' => 'Can you connect WordPress to our SaaS app, HubSpot, or Stripe?', 'a' => 'Yes. We engineer secure OAuth2, REST API, and webhook integrations with retry queues and structured error logging.' ),
				array( 'q' => 'Do we receive full ownership of the plugin source code?', 'a' => '100%. All PHP, JavaScript, and documentation files are delivered directly to your repository with zero licensing lock-in.' ),
			),
			'curated_reviews' => array(
				array(
					'name'     => 'Daniel Brooks',
					'initials' => 'DB',
					'role'     => 'Head of Engineering',
					'company'  => 'NorthStar Commerce (USA)',
					'project'  => 'Custom WooCommerce Sync Plugin',
					'rating'   => 5,
					'title'    => 'Replaced 7 bloated plugins with one fast custom module',
					'date'     => 'March 8, 2026',
					'content'  => 'Aanur consolidated our inventory sync, custom checkout pricing, and CRM webhooks into one clean plugin. Admin response times dropped by over 60%.',
				),
				array(
					'name'     => 'Claire Dawson',
					'initials' => 'CD',
					'role'     => 'Operations Director',
					'company'  => 'Thames Legal Tech (UK)',
					'project'  => 'Member Portal & REST Bridge',
					'rating'   => 5,
					'title'    => 'Enterprise-grade WordPress security and clean docs',
					'date'     => 'February 12, 2026',
					'content'  => 'Their custom REST API plugin passed our external UK penetration test on the first pass. Clear code comments and zero downtime during deployment.',
				),
			),
		),
		'webflow-development' => array(
			'title'       => 'Webflow Development & CMS',
			'hero_badge'  => 'Webflow Development Agency &middot; USA &amp; UK',
			'meta_title'  => 'Webflow Development Agency for US & UK SaaS | Aanur',
			'meta_desc'   => 'Pixel-accurate Webflow CMS builds, Client-First architecture, smooth motion, and technical SEO foundations for US & UK SaaS & B2B teams.',
			'lead'        => 'A Webflow development agency for US and UK SaaS teams shipping scalable CMS sites, Client-First class systems, and sub-1.8s load speed.',
			'description' => 'We translate Figma designs into clean, Client-First Webflow builds engineered for marketing agility. Every Webflow site ships with structured CMS collections, GSAP/Webflow interactions, WCAG contrast compliance, and technical SEO foundations ready for US and UK growth.',
			'deliverables' => array(
				'Client-First Webflow architecture with reusable component library',
				'Scalable Webflow CMS collections for case studies, blogs & roles',
				'Pixel-accurate Figma-to-Webflow responsive build',
				'On-page SEO, clean URL hierarchy & schema JSON-LD setup',
				'Refined scroll motion & micro-interactions with zero jank',
				'Marketing team editor training & Loom video handoff library',
			),
			'process' => array(
				array( 'step' => '01', 'title' => 'Class & CMS Modeling', 'desc' => 'Structuring Client-First style guides and relational CMS collections before building.' ),
				array( 'step' => '02', 'title' => 'Component Assembly', 'desc' => 'Building responsive sections with fluid typography and variable design tokens.' ),
				array( 'step' => '03', 'title' => 'Motion & Form Wiring', 'desc' => 'Adding smooth interactions and integrating HubSpot, Marketo, or Slack lead capture.' ),
				array( 'step' => '04', 'title' => 'SEO QA & Launch', 'desc' => 'Checking Core Web Vitals, 301 redirects, Open Graph tags, and Webflow Localization.' ),
			),
			'tools' => array( 'Webflow', 'Client-First', 'Figma', 'GSAP', 'HubSpot', 'Lighthouse' ),
			'case_studies' => array(
				array( 'title' => 'Audit Shortcut', 'tag' => 'SaaS Marketing Build', 'desc' => 'Conversion-focused SaaS pages and structured solution templates built to scale.', 'img' => 'case-studies/audit-shortcut.jpg', 'url' => 'https://auditshortcut.com', 'external' => true ),
				array( 'title' => 'Magical Forest Resort', 'tag' => 'Hospitality CMS', 'desc' => 'Interactive booking showcase with multi-property CMS filtering.', 'img' => 'case-studies/magical-resort.jpg', 'url' => 'https://magicalforestresort.com', 'external' => true ),
			),
			'faqs' => array(
				array( 'q' => 'Do you follow Finsweet Client-First naming in Webflow?', 'a' => 'Yes. Every Webflow project uses clean Client-First class naming, global style variables, and reusable components so your team can scale pages cleanly.' ),
				array( 'q' => 'Can you migrate our SaaS marketing site from WordPress or HubSpot to Webflow?', 'a' => 'Yes. We map every legacy URL with exact 301 redirects, migrate blog CMS collections, and preserve meta tags and schema markup without traffic loss.' ),
				array( 'q' => 'How fast do Webflow builds take?', 'a' => 'Most SaaS marketing sites ship in 3 to 5 weeks from Figma approval, including CMS setup, HubSpot integration, and SEO launch QA.' ),
				array( 'q' => 'Will our marketing team need developers to publish new landing pages?', 'a' => 'No. We build modular section components and CMS templates so your marketers can launch campaign pages in minutes.' ),
			),
			'curated_reviews' => array(
				array(
					'name'     => 'Rachel Kim',
					'initials' => 'RK',
					'role'     => 'VP of Marketing',
					'company'  => 'ClarityFlow AI (USA)',
					'project'  => 'Series A Webflow Relaunch',
					'rating'   => 5,
					'title'    => 'Shipped 20+ SaaS landing pages in our first month',
					'date'     => 'March 19, 2026',
					'content'  => 'Aanur built our Webflow component system so cleanly that our demand gen team stopped waiting on engineering sprints. Mobile Lighthouse jumped to 98.',
				),
				array(
					'name'     => 'Tom Hargreaves',
					'initials' => 'TH',
					'role'     => 'Founder',
					'company'  => 'Harbour Cloud (UK)',
					'project'  => 'Figma to Webflow & SEO Setup',
					'rating'   => 5,
					'title'    => 'Zero traffic dip during our UK site migration',
					'date'     => 'February 2, 2026',
					'content'  => 'Every 301 redirect, HubSpot form, and CMS collection worked out of the box on launch day. Best Webflow partner we have worked with.',
				),
			),
		),
	);

	$slug_aliases = array(
		'wordpress-development'   => 'web-development',
		'flutter-app-development' => 'flutter-apps',
	);
	if ( ! empty( $slug ) && isset( $slug_aliases[ $slug ] ) ) {
		$slug = $slug_aliases[ $slug ];
	}

	if ( ! empty( $slug ) && isset( $services[ $slug ] ) ) {
		return $services[ $slug ];
	}

	return $services;
}

/**
 * Get Service Reviews combining WP Comments and Curated Reviews
 */
function aanur_get_service_reviews( $post_id = 0, $slug = '' ) {
	$config = aanur_get_service_config( $slug );
	$reviews = isset( $config['curated_reviews'] ) ? $config['curated_reviews'] : array();

	// Fetch database reviews (comments with comment_type = 'review')
	if ( $post_id ) {
		$db_comments = get_comments( array(
			'post_id' => $post_id,
			'status'  => 'approve',
			'type'    => 'review',
		) );

		if ( ! empty( $db_comments ) ) {
			foreach ( $db_comments as $c ) {
				$r_rating  = get_comment_meta( $c->comment_ID, 'rating', true );
				$r_title   = get_comment_meta( $c->comment_ID, 'review_title', true );
				$r_company = get_comment_meta( $c->comment_ID, 'company', true );
				$r_role    = get_comment_meta( $c->comment_ID, 'role', true );
				$r_proj    = get_comment_meta( $c->comment_ID, 'project_name', true );

				$reviews[] = array(
					'name'     => $c->comment_author,
					'initials' => strtoupper( substr( $c->comment_author, 0, 2 ) ),
					'role'     => $r_role ? $r_role : 'Client',
					'company'  => $r_company ? $r_company : '',
					'project'  => $r_proj ? $r_proj : '',
					'rating'   => $r_rating ? (int) $r_rating : 5,
					'title'    => $r_title ? $r_title : 'Verified Client Review',
					'date'     => get_comment_date( 'M j, Y', $c->comment_ID ),
					'content'  => $c->comment_content,
				);
			}
		}
	}

	$total = count( $reviews );
	if ( $total === 0 ) {
		return array(
			'average'   => 5.0,
			'total'     => 0,
			'breakdown' => array( 5 => 100, 4 => 0, 3 => 0, 2 => 0, 1 => 0 ),
			'reviews'   => array(),
		);
	}

	$sum = 0;
	$stars_count = array( 5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0 );
	foreach ( $reviews as $r ) {
		$rate = (int) $r['rating'];
		$sum += $rate;
		if ( isset( $stars_count[ $rate ] ) ) {
			$stars_count[ $rate ]++;
		}
	}

	$avg = round( $sum / $total, 1 );

	$breakdown = array();
	foreach ( $stars_count as $star => $count ) {
		$breakdown[ $star ] = round( ( $count / $total ) * 100 );
	}

	return array(
		'average'   => number_format( $avg, 1 ),
		'total'     => $total,
		'breakdown' => $breakdown,
		'reviews'   => $reviews,
	);
}

/**
 * Output SEO JSON-LD for Single Service with AggregateRating and Reviews
 */
function aanur_render_service_jsonld( $service, $reviews_data, $service_url ) {
	$home_url = home_url( '/' );

	$review_schema_items = array();
	foreach ( array_slice( $reviews_data['reviews'], 0, 5 ) as $rev ) {
		$review_schema_items[] = array(
			'@type'         => 'Review',
			'author'        => array(
				'@type' => 'Person',
				'name'  => $rev['name'],
			),
			'reviewRating'  => array(
				'@type'       => 'Rating',
				'ratingValue' => (string) $rev['rating'],
				'bestRating'  => '5',
				'worstRating' => '1',
			),
			'name'          => $rev['title'],
			'reviewBody'    => $rev['content'],
		);
	}

	$faq_schema_items = array();
	if ( ! empty( $service['faqs'] ) ) {
		foreach ( $service['faqs'] as $faq ) {
			$faq_schema_items[] = array(
				'@type'          => 'Question',
				'name'           => $faq['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $faq['a'],
				),
			);
		}
	}

	// Check if an SEO plugin (Rank Math, Yoast, AIOSEO) is active
	$has_seo_plugin = aanur_has_seo_plugin();

	$graph_items = array(
		// 1. Service Schema with AggregateRating and Reviews (Safe to output, not duplicated by Rank Math)
		array(
			'@type'           => 'Service',
			'@id'             => $service_url . '#service',
			'name'            => $service['title'],
			'serviceType'     => $service['title'],
			'url'             => $service_url,
			'description'     => $service['meta_desc'],
			'provider'        => array(
				'@type' => 'Organization',
				'name'  => 'Aanur Studio',
				'url'   => $home_url,
			),
			'areaServed'      => array( 'US', 'GB', 'CA', 'AU', 'NZ', 'CH', 'KR' ),
			'aggregateRating' => array(
				'@type'       => 'AggregateRating',
				'ratingValue' => (string) $reviews_data['average'],
				'reviewCount' => (string) $reviews_data['total'],
				'bestRating'  => '5',
				'worstRating' => '1',
			),
			'review'          => $review_schema_items,
		),
	);

	// 2. BreadcrumbList (Only output if NO SEO plugin is managing breadcrumb schema)
	if ( ! $has_seo_plugin && apply_filters( 'aanur_enable_breadcrumb_schema', true ) ) {
		$graph_items[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $service_url . '#breadcrumb',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'Home',
					'item'     => $home_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'Services',
					'item'     => home_url( '/services/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => $service['title'],
					'item'     => $service_url,
				),
			),
		);
	}

	// 3. FAQPage Schema (Only output if NO SEO plugin is active to avoid duplicate FAQ schema)
	if ( ! $has_seo_plugin && ! empty( $faq_schema_items ) && apply_filters( 'aanur_enable_faq_schema', true ) ) {
		$graph_items[] = array(
			'@type'      => 'FAQPage',
			'@id'        => $service_url . '#faq',
			'mainEntity' => $faq_schema_items,
		);
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph_items,
	);

	echo "\n<!-- Aanur Service SEO & Review Schema (JSON-LD) -->\n";
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . "</script>\n";
}

/**
 * Build dynamic WhatsApp wa.me deep-link from Customizer number.
 */
function aanur_get_whatsapp_url( $prefill_message = '' ) {
	$wa_number = get_theme_mod( 'aanur_whatsapp_number', '+1 (555) 019-2834' );
	$wa_digits = preg_replace( '/[^0-9]/', '', (string) $wa_number );
	if ( empty( $wa_digits ) ) {
		$wa_digits = '15550192834';
	}
	$url = 'https://wa.me/' . rawurlencode( $wa_digits );
	if ( ! empty( $prefill_message ) ) {
		$url .= '?text=' . rawurlencode( $prefill_message );
	}
	return $url;
}

/**
 * Render Trexalab-inspired 1-Click "Quick Chat · WhatsApp" Pill Button.
 */
function aanur_whatsapp_quick_pill( $label = '', $prefill_message = '', $variant = 'light' ) {
	if ( ! get_theme_mod( 'aanur_whatsapp_enable', true ) ) {
		return;
	}
	if ( empty( $label ) ) {
		$label = __( 'Quick Chat · WhatsApp', 'aanur' );
	}
	if ( empty( $prefill_message ) ) {
		$prefill_message = __( 'Hi Aanur Studio! I would like to discuss a project.', 'aanur' );
	}
	$cls = ( 'dark' === $variant ) ? 'aanur-wa-pill-btn is-dark' : 'aanur-wa-pill-btn is-light';
	?>
	<a href="<?php echo esc_url( aanur_get_whatsapp_url( $prefill_message ) ); ?>" target="_blank" rel="noopener noreferrer" class="<?php echo esc_attr( $cls ); ?>" aria-label="<?php echo esc_attr( $label ); ?>">
		<span class="aanur-wa-pill-icon" aria-hidden="true">
			<svg width="16" height="16" viewBox="0 0 32 32" fill="none">
				<path fill-rule="evenodd" clip-rule="evenodd" d="M16 2C8.268 2 2 8.268 2 16C2 18.706 2.766 21.233 4.095 23.386L2.247 29.353L8.384 27.568C10.648 29.117 13.224 30 16 30C23.732 30 30 23.732 30 16C30 8.268 23.732 2 16 2ZM11.895 9.873C11.645 9.274 11.385 9.262 11.026 9.247C10.841 9.239 10.63 9.239 10.42 9.239C10.209 9.239 9.873 9.318 9.589 9.627C9.304 9.937 8.5 10.689 8.5 12.228C8.5 13.766 9.619 15.253 9.773 15.463C9.93 15.674 11.975 18.825 15.1 20.174C15.845 20.495 16.425 20.686 16.879 20.83C17.625 21.066 18.304 21.033 18.841 20.953C19.44 20.864 20.68 20.202 20.938 19.472C21.196 18.742 21.196 18.122 21.12 17.99C21.042 17.859 20.832 17.781 20.516 17.623C20.2 17.465 18.647 16.702 18.358 16.597C18.068 16.492 17.858 16.439 17.647 16.755C17.437 17.071 16.832 17.781 16.647 17.99C16.463 18.201 16.279 18.227 15.963 18.069C15.647 17.911 14.629 17.577 13.421 16.5C12.481 15.662 11.846 14.627 11.662 14.311C11.478 13.995 11.642 13.824 11.8 13.667C11.943 13.526 12.119 13.297 12.277 13.113C12.435 12.929 12.487 12.797 12.593 12.587C12.698 12.376 12.645 12.192 12.566 12.034C12.487 11.876 11.882 10.399 11.895 9.873Z" fill="currentColor"/>
			</svg>
		</span>
		<span><?php echo esc_html( $label ); ?></span>
	</a>
	<?php
}

/**
 * Render Aanur WhatsApp Live Chat Widget
 */
function aanur_whatsapp_widget() {
	$wa_enabled    = get_theme_mod( 'aanur_whatsapp_enable', true );
	if ( ! $wa_enabled ) {
		return;
	}

	$wa_number     = get_theme_mod( 'aanur_whatsapp_number', '+1 (555) 019-2834' );
	$wa_agent_name = get_theme_mod( 'aanur_whatsapp_agent_name', __( 'Aanur Engineering Desk', 'aanur' ) );
	$wa_digits     = preg_replace( '/[^0-9]/', '', $wa_number );
	if ( empty( $wa_digits ) ) {
		$wa_digits = '15550192834';
	}
	?>
	<!-- Aanur Studio WhatsApp Live Chat Widget -->
	<div id="aanur-whatsapp-widget" class="aanur-wa-widget" data-phone="<?php echo esc_attr( $wa_digits ); ?>">
		
		<!-- Floating Quick Chat Trigger Pill -->
		<button type="button" class="aanur-wa-trigger-btn" id="aanur-wa-trigger" aria-label="<?php esc_attr_e( 'Open WhatsApp quick chat with Aanur Studio', 'aanur' ); ?>" aria-expanded="false" aria-controls="aanur-wa-card">
			<span class="aanur-wa-badge-pulse" aria-hidden="true"></span>
			<span class="aanur-wa-notif-dot" aria-hidden="true">1</span>
			
			<!-- WhatsApp Icon (Official SVG) -->
			<svg class="aanur-wa-icon-main" width="24" height="24" viewBox="0 0 32 32" fill="none" aria-hidden="true">
				<path fill-rule="evenodd" clip-rule="evenodd" d="M16 2C8.268 2 2 8.268 2 16C2 18.706 2.766 21.233 4.095 23.386L2.247 29.353L8.384 27.568C10.648 29.117 13.224 30 16 30C23.732 30 30 23.732 30 16C30 8.268 23.732 2 16 2ZM11.895 9.873C11.645 9.274 11.385 9.262 11.026 9.247C10.841 9.239 10.63 9.239 10.42 9.239C10.209 9.239 9.873 9.318 9.589 9.627C9.304 9.937 8.5 10.689 8.5 12.228C8.5 13.766 9.619 15.253 9.773 15.463C9.93 15.674 11.975 18.825 15.1 20.174C15.845 20.495 16.425 20.686 16.879 20.83C17.625 21.066 18.304 21.033 18.841 20.953C19.44 20.864 20.68 20.202 20.938 19.472C21.196 18.742 21.196 18.122 21.12 17.99C21.042 17.859 20.832 17.781 20.516 17.623C20.2 17.465 18.647 16.702 18.358 16.597C18.068 16.492 17.858 16.439 17.647 16.755C17.437 17.071 16.832 17.781 16.647 17.99C16.463 18.201 16.279 18.227 15.963 18.069C15.647 17.911 14.629 17.577 13.421 16.5C12.481 15.662 11.846 14.627 11.662 14.311C11.478 13.995 11.642 13.824 11.8 13.667C11.943 13.526 12.119 13.297 12.277 13.113C12.435 12.929 12.487 12.797 12.593 12.587C12.698 12.376 12.645 12.192 12.566 12.034C12.487 11.876 11.882 10.399 11.895 9.873Z" fill="currentColor"/>
			</svg>
			<span class="aanur-wa-trigger-label"><?php esc_html_e( 'Quick Chat', 'aanur' ); ?></span>

			<!-- Close 'X' Icon when open -->
			<svg class="aanur-wa-icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<line x1="18" y1="6" x2="6" y2="18"></line>
				<line x1="6" y1="6" x2="18" y2="18"></line>
			</svg>
		</button>

		<!-- WhatsApp Chat Card Box -->
		<div id="aanur-wa-card" class="aanur-wa-card" role="dialog" aria-labelledby="aanur-wa-agent-title" aria-hidden="true">
			
			<!-- Card Header -->
			<div class="aanur-wa-header">
				<div class="aanur-wa-avatar-wrap">
					<div class="aanur-wa-avatar">
						<?php echo aanur_logo_mark_svg( 24, '#D94312' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="aanur-wa-status-online" title="<?php esc_attr_e( 'Online now', 'aanur' ); ?>"></span>
					</div>
					<div>
						<h4 id="aanur-wa-agent-title" class="aanur-wa-title"><?php echo esc_html( $wa_agent_name ); ?></h4>
						<p class="aanur-wa-status-text">
							<span class="aanur-wa-status-pulse"></span>
							<?php esc_html_e( 'Active now · Replies in minutes', 'aanur' ); ?>
						</p>
					</div>
				</div>
				<button type="button" class="aanur-wa-close-card" id="aanur-wa-close-card" aria-label="<?php esc_attr_e( 'Close chat', 'aanur' ); ?>">
					&times;
				</button>
			</div>

			<!-- Chat Conversation Body -->
			<div class="aanur-wa-body">
				
				<div class="aanur-wa-timestamp">
					<span><?php echo esc_html( date( 'M j, g:i a' ) ); ?></span>
				</div>

				<!-- Agent Message Bubble -->
				<div class="aanur-wa-msg-bubble">
					<p class="aanur-wa-msg-text">
						<?php esc_html_e( 'Welcome to Aanur Studio. Pick a topic below to open WhatsApp directly, or write your own message.', 'aanur' ); ?>
					</p>
					<span class="aanur-wa-msg-time"><?php echo esc_html( date( 'g:i a' ) ); ?> &bull; Aanur Team</span>
				</div>

				<!-- 1-Click Direct Prompt Chips (Opens WhatsApp immediately with pre-filled context) -->
				<div class="aanur-wa-prompts">
					<span class="aanur-wa-prompts-label"><?php esc_html_e( '1-click instant WhatsApp chat:', 'aanur' ); ?></span>
					<div class="aanur-wa-chips-row">
						<button type="button" class="aanur-wa-chip" data-wa-instant="1" data-msg="<?php esc_attr_e( 'Hi Aanur Studio! I would like to discuss a UI/UX Design sprint for our product.', 'aanur' ); ?>">
							<?php esc_html_e( 'UI/UX Design ↗', 'aanur' ); ?>
						</button>
						<button type="button" class="aanur-wa-chip" data-wa-instant="1" data-msg="<?php esc_attr_e( 'Hi Aanur Studio! We need a high-performance WordPress / Webflow website.', 'aanur' ); ?>">
							<?php esc_html_e( 'WordPress &amp; Web ↗', 'aanur' ); ?>
						</button>
						<button type="button" class="aanur-wa-chip" data-wa-instant="1" data-msg="<?php esc_attr_e( 'Hello! We are looking to build a Flutter Mobile App for iOS and Android.', 'aanur' ); ?>">
							<?php esc_html_e( 'Flutter App ↗', 'aanur' ); ?>
						</button>
						<button type="button" class="aanur-wa-chip" data-wa-instant="1" data-msg="<?php esc_attr_e( 'Hi Aanur Studio! Can we discuss Technical SEO & Core Web Vitals?', 'aanur' ); ?>">
							<?php esc_html_e( 'Technical SEO ↗', 'aanur' ); ?>
						</button>
						<button type="button" class="aanur-wa-chip" data-wa-instant="1" data-msg="<?php esc_attr_e( 'Hi Aanur Studio! I want to get a sprint quote and timeline.', 'aanur' ); ?>">
							<?php esc_html_e( 'Get a Quote ↗', 'aanur' ); ?>
						</button>
					</div>
				</div>

				<a href="<?php echo esc_url( aanur_get_whatsapp_url( __( 'Hi Aanur Studio! I would like to chat about a project.', 'aanur' ) ) ); ?>" target="_blank" rel="noopener noreferrer" class="aanur-wa-direct-bar">
					<span><?php esc_html_e( 'Open WhatsApp directly', 'aanur' ); ?></span>
					<span>&#8599;</span>
				</a>

			</div>

			<!-- Card Footer (Input & Send) -->
			<form class="aanur-wa-footer" id="aanur-wa-form" action="#" method="get">
				<input type="text" id="aanur-wa-input" class="aanur-wa-input" placeholder="<?php esc_attr_e( 'Or type a custom message...', 'aanur' ); ?>" aria-label="<?php esc_attr_e( 'Type your WhatsApp message', 'aanur' ); ?>" autocomplete="off" required>
				<button type="submit" class="aanur-wa-send-btn" aria-label="<?php esc_attr_e( 'Start WhatsApp chat', 'aanur' ); ?>">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
						<line x1="22" y1="2" x2="11" y2="13"></line>
						<polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
					</svg>
				</button>
			</form>

		</div>
	</div>
	<?php
}

/**
 * Render Cross-Discipline Internal Links Strip for SEO Topic Clusters
 */
function aanur_render_related_disciplines( $exclude_slug = '' ) {
	$disciplines = array(
		array(
			'num'   => '01',
			'slug'  => 'ui-ux-design',
			'alt'   => 'ui-ux-design',
			'title' => __( 'Product & UI/UX design', 'aanur' ),
			'desc'  => __( 'Research, Figma design systems & high-fidelity prototyping.', 'aanur' ),
			'url'   => home_url( '/services/ui-ux-design/' ),
		),
		array(
			'num'   => '02',
			'slug'  => 'wordpress-development',
			'alt'   => 'web-development',
			'title' => __( 'WordPress & Webflow builds', 'aanur' ),
			'desc'  => __( 'Fast marketing & product websites engineered with sub-1.8s LCP.', 'aanur' ),
			'url'   => home_url( '/services/wordpress-development/' ),
		),
		array(
			'num'   => '03',
			'slug'  => 'flutter-app-development',
			'alt'   => 'flutter-apps',
			'title' => __( 'Flutter apps & engineering', 'aanur' ),
			'desc'  => __( '60fps cross-platform iOS & Android apps from a single codebase.', 'aanur' ),
			'url'   => home_url( '/services/flutter-app-development/' ),
		),
		array(
			'num'   => '04',
			'slug'  => 'technical-seo',
			'alt'   => 'technical-seo',
			'title' => __( 'Technical SEO & growth', 'aanur' ),
			'desc'  => __( 'Structured JSON-LD schema, Core Web Vitals & organic growth.', 'aanur' ),
			'url'   => home_url( '/services/technical-seo/' ),
		),
	);
	?>
	<section class="wrap" style="margin-top: 88px;" aria-label="<?php esc_attr_e( 'Explore Core Disciplines', 'aanur' ); ?>">
		<div class="aanur-section-head-split" style="margin-bottom: 24px;">
			<div>
				<span style="font-size: 14px; font-weight: 600; color: #B8340A;"><?php esc_html_e( 'Studio Capabilities', 'aanur' ); ?></span>
				<h2 class="aanur-section-display" style="margin-top: 6px; font-size: clamp(28px, 3.6vw, 42px);">
					<?php esc_html_e( 'All four disciplines under one roof', 'aanur' ); ?><span style="color: #B8340A;">.</span>
				</h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="aanur-light-inline-link" style="font-size: 15px; font-weight: 600; border-bottom: 2px solid #D94312;">
				<?php esc_html_e( 'Explore all services →', 'aanur' ); ?>
			</a>
		</div>

		<div class="aanur-cross-links-grid">
			<?php foreach ( $disciplines as $d ) :
				if ( $exclude_slug && ( $exclude_slug === $d['slug'] || $exclude_slug === $d['alt'] ) ) {
					continue;
				}
			?>
			<a href="<?php echo esc_url( $d['url'] ); ?>" class="aanur-cross-link-card">
				<div>
					<span style="font-size: 14px; font-weight: 700; color: #B8340A;"><?php echo esc_html( $d['num'] ); ?></span>
					<h3 class="d" style="margin: 10px 0 8px; font-size: 20px; font-weight: 700; color: #0B0D12;">
						<?php echo esc_html( $d['title'] ); ?>
					</h3>
					<p style="margin: 0; font-size: 14px; color: #4A4F5C; line-height: 1.55;">
						<?php echo esc_html( $d['desc'] ); ?>
					</p>
				</div>
				<span style="font-size: 14px; font-weight: 600; color: #0B0D12;">
					<?php esc_html_e( 'Explore service →', 'aanur' ); ?>
				</span>
			</a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
}

/**
 * Render Unified Dark Contrast Bottom Discovery CTA Band
 */
function aanur_render_bottom_cta( $headline = '', $subcopy = '', $eyebrow = '' ) {
	if ( ! $headline ) {
		$headline = __( 'Let’s build what’s next', 'aanur' );
	}
	if ( ! $subcopy ) {
		$subcopy = __( 'Speak directly with our senior product lead. We reply within one business day with a clear roadmap and call slot.', 'aanur' );
	}
	if ( ! $eyebrow ) {
		$eyebrow = __( 'Ready to start', 'aanur' );
	}
	?>
	<section class="wrap" style="margin-top: 88px; margin-bottom: 48px;" aria-label="<?php esc_attr_e( 'Start a Project CTA', 'aanur' ); ?>">
		<div class="aanur-dark-band" style="display: flex; align-items: center; justify-content: space-between; gap: 36px; flex-wrap: wrap;">
			<div style="flex: 2 1 420px;">
				<div style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; color: #AEB7C8; margin-bottom: 14px;">
					<span style="width: 8px; height: 8px; border-radius: 50%; background: #D94312; display: inline-block;"></span>
					<?php echo esc_html( $eyebrow ); ?>
				</div>
				<h2 class="d" style="margin: 0; font-size: clamp(32px, 4vw, 48px); font-weight: 700; line-height: 1.05; color: #F4F3EF;">
					<?php echo esc_html( rtrim( $headline, '.' ) ); ?><span style="color: #D94312;">.</span>
				</h2>
				<p style="margin: 16px 0 0; font-size: 16px; line-height: 1.65; color: #AEB7C8; max-width: 60ch;">
					<?php echo esc_html( $subcopy ); ?>
				</p>
			</div>
			<div style="flex: 1 1 260px; display: flex; gap: 12px; flex-wrap: wrap; justify-content: flex-end;">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="aanur-btn-primary-light">
					<?php esc_html_e( 'Book a discovery call →', 'aanur' ); ?>
				</a>
				<?php aanur_whatsapp_quick_pill( __( 'Quick Chat · WhatsApp', 'aanur' ), '', 'dark' ); ?>
				<a href="<?php echo esc_url( aanur_section_url( 'pricing', '#pricing' ) ); ?>" style="display: inline-flex; align-items: center; min-height: 44px; padding: 12px 24px; border-radius: 999px; border: 1px solid #343946; color: #F4F3EF; font-weight: 600; font-size: 15px; text-decoration: none;">
					<?php esc_html_e( 'View pricing', 'aanur' ); ?>
				</a>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Render Trexalab-Inspired Floating Bottom Dock Pill ("Logo | Book a call | Menu")
 */
function aanur_floating_dock() {
	if ( is_page_template( 'template-home2.php' ) ) {
		return;
	}
	$book_url   = function_exists( 'aanur_section_url' ) ? aanur_section_url( 'contact', '#contact' ) : home_url( '/contact/' );
	$portal_url = get_theme_mod( 'aanur_portal_url', 'https://portal.aanur.com' );
	$wa_digits  = preg_replace( '/[^0-9]/', '', (string) get_theme_mod( 'aanur_whatsapp_number', '15550199283' ) );
	$wa_href    = $wa_digits ? 'https://wa.me/' . $wa_digits : $book_url;
	?>
	<div class="aanur-dock-wrap" id="aanur-floating-dock" role="navigation" aria-label="<?php esc_attr_e( 'Quick Studio Bar', 'aanur' ); ?>">
		<!-- Quick Popover Menu above Dock -->
		<div class="aanur-dock-popover" id="aanur-dock-popover" aria-hidden="true">
			<div class="aanur-dock-popover-head">
				<span><?php esc_html_e( 'Navigate Aanur', 'aanur' ); ?></span>
				<span class="aanur-dock-status"><span class="aanur-dock-status-dot"></span><?php esc_html_e( 'Available', 'aanur' ); ?></span>
			</div>
			<div class="aanur-dock-popover-links">
				<a href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>"><?php esc_html_e( 'Work & Case Studies', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'services', '#services' ) ); ?>"><?php esc_html_e( 'Services', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'process', '#process' ) ); ?>"><?php esc_html_e( 'Process', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'pricing', '#pricing' ) ); ?>"><?php esc_html_e( 'Pricing', 'aanur' ); ?></a>
				<a href="<?php echo esc_url( aanur_section_url( 'about', '#studio' ) ); ?>"><?php esc_html_e( 'About Studio', 'aanur' ); ?></a>
				<?php if ( ! empty( $portal_url ) ) : ?>
				<a href="<?php echo esc_url( $portal_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Client Portal & Orders ↗', 'aanur' ); ?></a>
				<?php endif; ?>
				<a href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noopener noreferrer" class="aanur-dock-wa-row"><?php esc_html_e( 'Quick Chat · WhatsApp →', 'aanur' ); ?></a>
			</div>
		</div>

		<!-- Floating White Frosted Pill Bar -->
		<div class="aanur-dock-pill">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aanur-dock-circle aanur-dock-logo-btn" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'Aanur' ); ?> home">
				<?php echo aanur_logo_mark_svg( 22, '#D94312' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>

			<a href="<?php echo esc_url( $book_url ); ?>" class="aanur-dock-cta">
				<?php esc_html_e( 'Book a call', 'aanur' ); ?>
			</a>

			<button type="button" class="aanur-dock-circle aanur-dock-menu-btn" id="aanur-dock-menu-toggle" aria-expanded="false" aria-controls="aanur-dock-popover" aria-label="<?php esc_attr_e( 'Open quick navigation menu', 'aanur' ); ?>">
				<span class="aanur-dock-bars" aria-hidden="true">
					<span></span>
					<span></span>
				</span>
			</button>
		</div>
	</div>
	<?php
}

/**
 * Render Trexalab-Inspired Dual-Button Pricing Hover Overlay
 */
function aanur_render_price_hover_overlay( $cta_label, $cta_url, $hover_note, $plan_name, $is_dark = false ) {
	$wa_prefill = sprintf(
		/* translators: %s: package name */
		__( 'Hi Aanur! I want to discuss the %s package.', 'aanur' ),
		$plan_name
	);
	$card_cls = $is_dark ? 'aanur-price-hover-overlay is-dark' : 'aanur-price-hover-overlay';
	$btn_cls  = $is_dark ? 'aanur-price-cta-dark is-brand' : 'aanur-price-cta-dark';
	?>
	<div class="<?php echo esc_attr( $card_cls ); ?>">
		<div class="aanur-price-hover-inner">
			<p class="aanur-price-hover-note"><?php echo esc_html( $hover_note ); ?></p>
			<div class="aanur-price-hover-actions">
				<a href="<?php echo esc_url( $cta_url ); ?>" class="<?php echo esc_attr( $btn_cls ); ?>">
					<?php echo esc_html( $cta_label ); ?>
				</a>
				<?php
				if ( function_exists( 'aanur_whatsapp_quick_pill' ) ) {
					aanur_whatsapp_quick_pill( __( 'Quick Chat - WhatsApp', 'aanur' ), $wa_prefill, $is_dark ? 'dark' : 'light' );
				}
				?>
			</div>
		</div>
	</div>
	<?php
}
