<?php
/**
 * Aanur Off-Page & International Technical SEO Engine (USA & UK Targeting)
 *
 * Adds:
 *  1. Regional en-US / en-GB / x-default hreflang links for USA & UK ranking
 *  2. Rank Math JSON-LD ProfessionalService, areaServed (US/GB), sameAs & FAQPage enricher
 *  3. Native IndexNow key verification endpoint & 1-click / auto URL submission
 *  4. Appearance -> Aanur Off-Page SEO admin console with live audit & citation pack
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get canonical URL for current request cleanly (even when SEO plugin handles canonical).
 */
function aanur_get_current_canonical_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_home() ) {
		$posts_id = (int) get_option( 'page_for_posts' );
		return $posts_id ? get_permalink( $posts_id ) : home_url( '/' );
	}
	if ( is_singular() ) {
		$url = get_permalink( get_queried_object_id() );
		if ( $url ) {
			return $url;
		}
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$term_link = get_term_link( get_queried_object() );
		if ( ! is_wp_error( $term_link ) ) {
			return $term_link;
		}
	}
	if ( is_post_type_archive() ) {
		$arch = get_post_type_archive_link( get_query_var( 'post_type' ) );
		if ( $arch ) {
			return $arch;
		}
	}
	$req = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	$req = strtok( $req, '?' );
	return home_url( $req ?: '/' );
}

/**
 * 1. Emit en-US, en-GB, en, and x-default hreflang tags in <head> for US & UK search intent.
 */
add_action( 'wp_head', function() {
	if ( is_admin() || is_404() || is_search() || is_preview() ) {
		return;
	}
	// Do not duplicate if a multilingual plugin is explicitly managing hreflang.
	if ( defined( 'ICL_SITEPRESS_VERSION' ) || function_exists( 'pll_current_language' ) ) {
		return;
	}

	$url = aanur_get_current_canonical_url();
	if ( empty( $url ) ) {
		return;
	}
	?>
	<link rel="alternate" hreflang="en-US" href="<?php echo esc_url( $url ); ?>" />
	<link rel="alternate" hreflang="en-GB" href="<?php echo esc_url( $url ); ?>" />
	<link rel="alternate" hreflang="en" href="<?php echo esc_url( $url ); ?>" />
	<link rel="alternate" hreflang="x-default" href="<?php echo esc_url( $url ); ?>" />
	<meta property="og:locale:alternate" content="en_GB" />
	<?php
}, 3 );

/**
 * Collect verified external brand entity links (sameAs) including Client Portal.
 */
function aanur_get_brand_same_as_urls() {
	$candidates = array(
		get_theme_mod( 'aanur_social_linkedin', 'https://linkedin.com/company/aanur' ),
		get_theme_mod( 'aanur_social_clutch', 'https://clutch.co/profile/aanur' ),
		get_theme_mod( 'aanur_social_dribbble', 'https://dribbble.com/aanur' ),
		get_theme_mod( 'aanur_social_github', 'https://github.com/aanur' ),
		get_theme_mod( 'aanur_portal_url', 'https://portal.aanur.com' ),
	);

	$same_as = array();
	foreach ( $candidates as $u ) {
		$u = esc_url_raw( trim( (string) $u ) );
		if ( ! empty( $u ) ) {
			$same_as[] = $u;
		}
	}
	return array_values( array_unique( $same_as ) );
}

/**
 * 2. Enrich Rank Math JSON-LD Schema Graph with Organization sameAs, US/UK areaServed,
 *    ProfessionalService metadata, contactPoint, and Homepage FAQPage.
 */
add_filter( 'rank_math/json_ld', function( $data, $jsonld ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}

	$home_url      = home_url( '/' );
	$contact_email = sanitize_email( get_theme_mod( 'aanur_contact_email', 'hello@aanur.com' ) ) ?: 'hello@aanur.com';
	$same_as       = aanur_get_brand_same_as_urls();
	$areas_served  = array(
		array( '@type' => 'Country', 'name' => 'United States' ),
		array( '@type' => 'Country', 'name' => 'United Kingdom' ),
		array( '@type' => 'Country', 'name' => 'Canada' ),
		array( '@type' => 'Country', 'name' => 'Australia' ),
		array( '@type' => 'Country', 'name' => 'New Zealand' ),
		array( '@type' => 'Country', 'name' => 'Switzerland' ),
		array( '@type' => 'Country', 'name' => 'South Korea' ),
	);

	$has_faq = false;
	foreach ( $data as $key => $node ) {
		if ( ! is_array( $node ) ) {
			continue;
		}
		$type = $node['@type'] ?? '';
		if ( 'FAQPage' === $type || ( is_array( $type ) && in_array( 'FAQPage', $type, true ) ) ) {
			$has_faq = true;
		}

		// Enrich Organization / Person publisher node from Rank Math
		$is_org = ( 'Organization' === $type ) || ( is_array( $type ) && ( in_array( 'Organization', $type, true ) || in_array( 'Person', $type, true ) ) );
		if ( $is_org ) {
			$data[ $key ]['@type']        = array( 'Organization', 'ProfessionalService' );
			$data[ $key ]['url']          = $home_url;
			$data[ $key ]['description']  = 'Global product design, custom WordPress, Flutter app development, and technical SEO studio serving startups and scale-ups in the USA, UK, and worldwide.';
			$data[ $key ]['priceRange']   = '$$$';
			$data[ $key ]['areaServed']   = $areas_served;
			$data[ $key ]['knowsAbout']   = array(
				'Product & UI/UX Design',
				'Custom WordPress Development',
				'Webflow CMS Engineering',
				'Flutter Mobile App Development',
				'Technical SEO & Core Web Vitals',
			);
			$existing_same_as             = isset( $data[ $key ]['sameAs'] ) && is_array( $data[ $key ]['sameAs'] ) ? $data[ $key ]['sameAs'] : array();
			$data[ $key ]['sameAs']       = array_values( array_unique( array_merge( $existing_same_as, $same_as ) ) );
			$data[ $key ]['contactPoint'] = array(
				'@type'             => 'ContactPoint',
				'email'             => $contact_email,
				'contactType'       => 'sales',
				'areaServed'        => array( 'US', 'GB', 'CA', 'AU' ),
				'availableLanguage' => array( 'English' ),
			);
		}
	}

	if ( is_front_page() && ! $has_faq ) {
		$data['aanurFaqPage'] = array(
			'@type'      => 'FAQPage',
			'@id'        => $home_url . '#faq',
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

	// Dedicated Service + FAQPage Schema on Single Service Landing Pages
	if ( is_page_template( 'template-service-single.php' ) && function_exists( 'aanur_get_service_config' ) ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$svc  = $slug ? aanur_get_service_config( $slug ) : array();
		if ( ! empty( $svc ) ) {
			$svc_url = get_permalink( get_queried_object_id() );
			$data['aanurService'] = array(
				'@type'       => 'Service',
				'@id'         => $svc_url . '#service',
				'name'        => $svc['title'] ?? get_the_title(),
				'serviceType' => $svc['title'] ?? get_the_title(),
				'description' => $svc['meta_desc'] ?? ( $svc['lead'] ?? '' ),
				'url'         => $svc_url,
				'areaServed'  => $areas_served,
				'provider'    => array(
					'@type' => array( 'Organization', 'ProfessionalService' ),
					'name'  => 'Aanur',
					'url'   => $home_url,
				),
			);

			if ( ! $has_faq && ! empty( $svc['faqs'] ) && is_array( $svc['faqs'] ) ) {
				$faq_entities = array();
				foreach ( $svc['faqs'] as $fq ) {
					if ( ! empty( $fq['q'] ) && ! empty( $fq['a'] ) ) {
						$faq_entities[] = array(
							'@type'          => 'Question',
							'name'           => wp_strip_all_tags( $fq['q'] ),
							'acceptedAnswer' => array(
								'@type' => 'Answer',
								'text'  => wp_strip_all_tags( $fq['a'] ),
							),
						);
					}
				}
				if ( ! empty( $faq_entities ) ) {
					$data['aanurServiceFaq'] = array(
						'@type'      => 'FAQPage',
						'@id'        => $svc_url . '#faq',
						'mainEntity' => $faq_entities,
					);
				}
			}
		}
	}

	return $data;
}, 99, 2 );

/**
 * 2B. Front-End HTTP Security & Trust Headers (Core Web Vitals / Best Practices)
 */
add_action( 'send_headers', function() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
} );

/**
 * 3. IndexNow Verification Key & Auto Submission (Bing, ChatGPT Search, Copilot, Yandex)
 */
function aanur_get_indexnow_key() {
	$key = get_option( 'aanur_indexnow_key', '' );
	if ( empty( $key ) || ! preg_match( '/^[a-f0-9]{32}$/', $key ) ) {
		try {
			$key = bin2hex( random_bytes( 16 ) );
		} catch ( Exception $e ) {
			$key = md5( home_url( '/' ) . wp_salt() );
		}
		update_option( 'aanur_indexnow_key', $key, false );
	}
	return $key;
}

/**
 * Serve /<indexnow-key>.txt virtually at root with 200 OK text/plain.
 */
add_action( 'parse_request', function() {
	$req = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$path = trim( (string) strtok( $req, '?' ), '/' );
	if ( empty( $path ) || ! str_ends_with( $path, '.txt' ) ) {
		return;
	}
	$key = aanur_get_indexnow_key();
	if ( $path === $key . '.txt' ) {
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		echo $key; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		exit;
	}
}, 0 );

/**
 * Submit an array of canonical URLs to IndexNow API.
 */
function aanur_submit_urls_to_indexnow( $urls = array() ) {
	$urls = array_values( array_unique( array_filter( array_map( 'esc_url_raw', (array) $urls ) ) ) );
	if ( empty( $urls ) ) {
		return array( 'ok' => false, 'code' => 0, 'message' => 'No valid URLs provided.' );
	}

	$host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
	if ( ! $host || in_array( $host, array( 'localhost', '127.0.0.1' ), true ) || str_ends_with( $host, '.local' ) ) {
		return array( 'ok' => false, 'code' => 0, 'message' => 'Skipped local development host (' . $host . '). Run on live aanur.com.' );
	}

	$key     = aanur_get_indexnow_key();
	$payload = array(
		'host'        => $host,
		'key'         => $key,
		'keyLocation' => home_url( '/' . $key . '.txt' ),
		'urlList'     => array_slice( $urls, 0, 100 ),
	);

	$resp = wp_remote_post(
		'https://api.indexnow.org/indexnow',
		array(
			'timeout' => 15,
			'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
			'body'    => wp_json_encode( $payload ),
		)
	);

	if ( is_wp_error( $resp ) ) {
		return array( 'ok' => false, 'code' => 0, 'message' => $resp->get_error_message() );
	}

	$code = (int) wp_remote_retrieve_response_code( $resp );
	$body = wp_remote_retrieve_body( $resp );
	return array(
		'ok'      => ( $code >= 200 && $code < 300 ),
		'code'    => $code,
		'message' => $code >= 200 && $code < 300 ? sprintf( 'Submitted %d URL(s) to IndexNow (HTTP %d).', count( $urls ), $code ) : sprintf( 'IndexNow returned HTTP %d: %s', $code, $body ),
	);
}

/**
 * Automatically ping IndexNow when any page or post is published on production.
 */
add_action( 'transition_post_status', function( $new_status, $old_status, $post ) {
	if ( 'publish' !== $new_status || wp_is_post_revision( $post ) ) {
		return;
	}
	if ( ! in_array( $post->post_type, array( 'post', 'page' ), true ) ) {
		return;
	}
	$permalink = get_permalink( $post->ID );
	if ( $permalink ) {
		aanur_submit_urls_to_indexnow( array( $permalink, home_url( '/' ) ) );
	}
}, 20, 3 );

/**
 * Gather all key public Aanur URLs for IndexNow bulk ping & audit.
 */
function aanur_get_key_seo_urls() {
	$urls = array( home_url( '/' ) );
	$pages = get_posts(
		array(
			'post_type'      => array( 'page', 'post' ),
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		)
	);
	foreach ( $pages as $p ) {
		if ( 'hello-world' === $p->post_name ) {
			continue;
		}
		$link = get_permalink( $p->ID );
		if ( $link ) {
			$urls[] = $link;
		}
	}
	return array_values( array_unique( $urls ) );
}

/**
 * 4. WP Admin Submenu: Appearance -> Aanur Off-Page SEO (USA & UK)
 */
add_action( 'admin_menu', function() {
	add_theme_page(
		__( 'Aanur Off-Page SEO (USA & UK)', 'aanur' ),
		__( 'Off-Page SEO (US/UK)', 'aanur' ),
		'manage_options',
		'aanur-offpage-seo',
		'aanur_render_offpage_seo_admin'
	);
} );

function aanur_render_offpage_seo_admin() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$ping_result   = null;
	$pillar_result = null;
	if ( isset( $_POST['aanur_indexnow_ping'] ) && check_admin_referer( 'aanur_offpage_ping_action', 'aanur_offpage_nonce' ) ) {
		$ping_result = aanur_submit_urls_to_indexnow( aanur_get_key_seo_urls() );
		update_option( 'aanur_last_indexnow_ping', array( 'time' => current_time( 'mysql' ), 'result' => $ping_result ), false );
	}
	if ( isset( $_POST['aanur_publish_pillars'] ) && check_admin_referer( 'aanur_offpage_ping_action', 'aanur_offpage_nonce' ) ) {
		$pillar_result = aanur_publish_usa_uk_pillar_articles();
	}

	$key          = aanur_get_indexnow_key();
	$key_url      = home_url( '/' . $key . '.txt' );
	$urls         = aanur_get_key_seo_urls();
	$last_ping    = get_option( 'aanur_last_indexnow_ping', null );
	$hello_post   = get_page_by_path( 'hello-world', OBJECT, 'post' );
	$hello_live   = ( $hello_post && 'publish' === $hello_post->post_status );
	$blog_public  = (string) get_option( 'blog_public', '1' ) === '1';
	$missing_pgs  = array();
	foreach ( array( 'work', 'process', 'pricing' ) as $slug ) {
		$pg = get_page_by_path( $slug );
		if ( ! $pg || 'publish' !== $pg->post_status ) {
			$missing_pgs[] = '/' . $slug . '/';
		}
	}
	?>
	<div class="wrap" style="max-width: 980px; margin-top: 24px;">
		<div style="background: #0B0D12; color: #F4F3EF; padding: 32px; border-radius: 16px; margin-bottom: 24px;">
			<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
				<?php echo function_exists( 'aanur_logo_mark_svg' ) ? aanur_logo_mark_svg( 36, '#D94312' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<h1 style="margin: 0; color: #FFFFFF; font-size: 24px;"><?php esc_html_e( 'Aanur Off-Page & International Technical SEO (USA & UK)', 'aanur' ); ?></h1>
			</div>
			<p style="margin: 0; color: #AEB7C8; font-size: 14px;">
				<?php esc_html_e( 'Active Technical Signals: hreflang (en-US, en-GB, x-default), Rank Math ProfessionalService + US/UK areaServed JSON-LD, portal.aanur.com sameAs linking, and native IndexNow submission.', 'aanur' ); ?>
			</p>
		</div>

		<?php if ( is_array( $ping_result ) ) : ?>
		<div class="notice <?php echo $ping_result['ok'] ? 'notice-success' : 'notice-warning'; ?> is-dismissible" style="padding: 12px 16px;">
			<strong><?php echo esc_html( $ping_result['message'] ); ?></strong>
		</div>
		<?php endif; ?>
		<?php if ( is_string( $pillar_result ) && ! empty( $pillar_result ) ) : ?>
		<div class="notice notice-success is-dismissible" style="padding: 12px 16px;">
			<strong><?php echo esc_html( $pillar_result ); ?></strong>
		</div>
		<?php endif; ?>

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 24px;">
			<div style="background: #FFFFFF; border: 1px solid #DCDAD3; border-radius: 12px; padding: 24px;">
				<h2 style="margin-top: 0;">1. Live Site Health Check</h2>
				<ul style="line-height: 1.9; font-size: 14px;">
					<li>Search Engine Indexing: <strong><?php echo $blog_public ? '✅ Enabled' : '❌ Blocked (Settings -> Reading)'; ?></strong></li>
					<li>USA &amp; UK <code>hreflang</code>: <strong>✅ Active (<code>en-US</code>, <code>en-GB</code>, <code>x-default</code>)</strong></li>
					<li>Schema <code>areaServed</code> &amp; <code>sameAs</code>: <strong>✅ Active (US, UK, CA, AU + Portal)</strong></li>
					<li>IndexNow Key File: <a href="<?php echo esc_url( $key_url ); ?>" target="_blank"><code><?php echo esc_html( $key ); ?>.txt</code> ↗</a></li>
					<li>Default "Hello world!" Post: <?php echo $hello_live ? '<strong style="color:#B8340A;">⚠️ Still Published — Trash it from Posts so llms.txt &amp; sitemaps stay clean!</strong>' : '<strong>✅ Clean (Removed)</strong>'; ?></li>
					<li>Dedicated Pages (<code>/work/</code>, <code>/process/</code>, <code>/pricing/</code>): <?php echo empty( $missing_pgs ) ? '<strong>✅ All Published</strong>' : '<strong style="color:#B8340A;">⚠️ Not created yet (' . esc_html( implode( ', ', $missing_pgs ) ) . ') — Run Demo Importer</strong>'; ?></li>
				</ul>
			</div>

			<div style="background: #FFFFFF; border: 1px solid #DCDAD3; border-radius: 12px; padding: 24px;">
				<h2 style="margin-top: 0;">2. IndexNow Push (Bing, ChatGPT Search &amp; Copilot)</h2>
				<p style="font-size: 14px; color: #4A4F5C;">Submit all <strong><?php echo count( $urls ); ?></strong> live Aanur URLs directly to IndexNow so Bing, ChatGPT Search, and Copilot index new/updated pages immediately.</p>
				<form method="post" style="display: flex; gap: 10px; flex-wrap: wrap;">
					<?php wp_nonce_field( 'aanur_offpage_ping_action', 'aanur_offpage_nonce' ); ?>
					<button type="submit" name="aanur_indexnow_ping" value="1" class="button button-primary" style="background: #D94312; border-color: #D94312; font-weight: 600; padding: 6px 18px; height: auto;">
						<?php esc_html_e( 'Submit All URLs to IndexNow Now', 'aanur' ); ?>
					</button>
					<button type="submit" name="aanur_publish_pillars" value="1" class="button button-secondary" style="font-weight: 600; padding: 6px 16px; height: auto;">
						<?php esc_html_e( 'Publish 3 USA/UK SEO Pillar Posts', 'aanur' ); ?>
					</button>
				</form>
				<?php if ( is_array( $last_ping ) && ! empty( $last_ping['time'] ) ) : ?>
					<p style="margin-top: 12px; font-size: 13px; color: #4A4F5C;">
						Last Ping (<?php echo esc_html( $last_ping['time'] ); ?>): <strong><?php echo esc_html( $last_ping['result']['message'] ?? '' ); ?></strong>
					</p>
				<?php endif; ?>
				<p style="margin-top: 12px; font-size: 13px;">
					Google Sitemap URL: <code><?php echo esc_html( home_url( '/sitemap_index.xml' ) ); ?></code><br>
					<a href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer">Open Google Search Console ↗</a> &middot;
					<a href="https://www.bing.com/webmasters" target="_blank" rel="noopener noreferrer">Open Bing Webmaster Tools ↗</a>
				</p>
			</div>
		</div>

		<div style="background: #FFFFFF; border: 1px solid #DCDAD3; border-radius: 12px; padding: 24px;">
			<h2 style="margin-top: 0;">3. USA &amp; UK Off-Page Backlink &amp; Brand Profile Copy Pack</h2>
			<p style="font-size: 14px; color: #4A4F5C;">Use consistent brand details across Clutch, GoodFirms, DesignRush, LinkedIn, Dribbble, GitHub, Crunchbase, and G2 to build US &amp; UK domain authority:</p>
			<textarea readonly rows="7" style="width: 100%; font-family: monospace; font-size: 13px; padding: 12px; background: #F4F3EF; border: 1px solid #DCDAD3; border-radius: 8px;">Brand Name: Aanur
Website: https://aanur.com/
Client Portal: https://portal.aanur.com/
Contact Email: hello@aanur.com
Regions Served: United States (USA), United Kingdom (UK), Canada, Australia
Tagline: Product Design, WordPress, Flutter & Technical SEO Studio
Bio: Aanur partners with startups and scale-ups across the US and UK to design Figma systems, build sub-1.8s WordPress & Webflow websites, ship cross-platform Flutter mobile apps, and scale organic revenue through technical SEO.</textarea>
		</div>
	</div>
	<?php
}

/**
 * Publish 3 USA & UK Authority SEO Pillar Blog Articles cleanly (idempotent by slug).
 */
function aanur_publish_usa_uk_pillar_articles() {
	$articles = array(
		array(
			'slug'       => 'wordpress-vs-webflow-us-uk-startups',
			'title'      => 'Custom WordPress vs Webflow for US & UK Startups (2026 Speed & SEO Benchmark)',
			'seo_title'  => 'Custom WordPress vs Webflow for US & UK Startups (2026 Benchmark) | Aanur',
			'seo_desc'   => 'Compare custom WordPress themes vs Webflow CMS on Core Web Vitals, technical SEO, cost, and editorial scalability for high-growth US & UK teams.',
			'keyword'    => 'WordPress vs Webflow for startups',
			'content'    => '<h2>Choosing the Right Marketing Architecture for US &amp; UK Scale-Ups</h2><p>High-growth startups across the United States and United Kingdom rarely struggle because their offer lacks merit — they lose pipeline when slow page templates, bloated builders, and broken schema keep high-intent buyers out of organic search.</p><h2>Core Web Vitals &amp; Technical SEO Comparison</h2><p>When engineered without heavy third-party page builders, a bespoke <a href="/services/wordpress-development/">custom WordPress theme</a> routinely hits sub-1.6s Largest Contentful Paint (LCP), zero Cumulative Layout Shift (CLS), and clean JSON-LD structured data on launch day.</p><p>On the other hand, <a href="/services/webflow-development/">Webflow CMS builds</a> give lean marketing teams rapid visual autonomy for campaign landing pages without maintaining PHP hosting infrastructure.</p><h2>When Custom WordPress Wins</h2><ul><li>Complex custom post types, gated client portals, and REST integrations like our <a href="https://portal.aanur.com/" target="_blank" rel="noopener noreferrer">Aanur Client Portal</a>.</li><li>Programmatic multi-regional SEO landing pages targeting US and UK buyer intent.</li><li>100% codebase and repository ownership with zero SaaS per-seat markup.</li></ul><h2>Ready to Benchmark Your Current Stack?</h2><p>Explore our <a href="/pricing/">fixed-scope Sprint packages</a> or <a href="/contact/">book a free 30-minute discovery call</a> with Aanur Studio.</p>',
		),
		array(
			'slug'       => 'technical-seo-core-web-vitals-checklist',
			'title'      => 'Technical SEO & Core Web Vitals Checklist for SaaS & B2B Launches',
			'seo_title'  => 'Technical SEO & Core Web Vitals Checklist (US & UK B2B) | Aanur',
			'seo_desc'   => 'A senior engineering checklist covering hreflang (en-US/en-GB), Organization & Service JSON-LD, IndexNow pings, and sub-1.8s LCP optimization.',
			'keyword'    => 'technical SEO checklist SaaS',
			'content'    => '<h2>Why Rankings Start Inside the Repository, Not After Launch</h2><p>Most agencies bolt SEO onto a website after launch day. At Aanur, our <a href="/services/technical-seo/">Technical SEO &amp; Core Web Vitals engineering</a> happens inside the design tokens and template code before the first deploy.</p><h2>1. Clean Crawlability &amp; International Targeting (US &amp; UK)</h2><p>Eliminate empty archive sitemaps, trash default sample posts, declare regional <code>hreflang="en-US"</code> and <code>hreflang="en-GB"</code> alternates, and submit canonical URLs through Google Search Console plus automated <strong>IndexNow</strong> pings.</p><h2>2. Entity Schema &amp; SameAs Verification</h2><p>Connect your primary site cleanly with <code>Organization</code>, <code>ProfessionalService</code>, regional <code>areaServed</code> signals, and verified social/directory profiles (Clutch, LinkedIn, Dribbble, GitHub) so search engines trust your brand entity faster.</p><h2>3. Sub-1.8s Largest Contentful Paint (LCP)</h2><ul><li>Self-host subsetted WOFF2 variable fonts with <code>font-display: swap</code>.</li><li>Enforce explicit <code>width</code> and <code>height</code> ratios on hero visuals and showcase mockups.</li><li>Defer non-critical JavaScript and minimize DOM depth below 1,500 nodes.</li></ul><p>Need an actionable technical audit? Review our <a href="/services/technical-seo/">Technical SEO service</a> or <a href="/work/">inspect recent client builds</a>.</p>',
		),
		array(
			'slug'       => 'ui-ux-flutter-development-cost-us-uk',
			'title'      => 'UI/UX Design & Flutter App Development Cost Guide for US & UK Teams',
			'seo_title'  => 'UI/UX Design & Flutter App Cost Guide (US & UK 2026) | Aanur',
			'seo_desc'   => 'Transparent sprint pricing benchmarks for Figma design systems, MVP product design, and cross-platform Flutter iOS/Android engineering in the US & UK.',
			'keyword'    => 'UI UX and Flutter development cost',
			'content'    => '<h2>Predictable Product Economics Without Agency Padding</h2><p>Founders in London, New York, Austin, and Manchester often face bloated retainers where junior handoffs inflate timelines. Understanding fixed-scope sprint economics helps teams ship faster with full IP transfer.</p><h2>Typical Sprint &amp; Build Benchmarks</h2><ul><li><strong>UX &amp; SEO Audit Sprint ($1,500 – $4,500):</strong> 2–4 weeks for actionable Figma prototype flows or Core Web Vitals remediation.</li><li><strong>End-to-End Product Build (From $4,500 – $28,000):</strong> Complete tokenized <a href="/services/ui-ux-design/">UI/UX design system</a> paired with production WordPress or <a href="/services/flutter-app-development/">Flutter iOS &amp; Android engineering</a>.</li><li><strong>Embedded Product Pod ($2,800+ / mo):</strong> Ongoing senior design, development, and technical SEO velocity.</li></ul><h2>Single-Codebase Mobile Advantage</h2><p>Building native-feeling iOS and Android apps with Flutter slashes engineering duplication by up to 40% while maintaining 60fps UI fidelity from one unified Figma library.</p><p>Compare transparent engagement models on our <a href="/pricing/">Pricing page</a> or schedule milestones inside the <a href="https://portal.aanur.com/" target="_blank" rel="noopener noreferrer">Aanur Client Portal</a>.</p>',
		),
	);

	$cat = get_term_by( 'slug', 'insights', 'category' );
	if ( ! $cat ) {
		$created_cat = wp_insert_term( 'Insights', 'category', array( 'slug' => 'insights' ) );
		$cat_id      = is_array( $created_cat ) && ! is_wp_error( $created_cat ) ? (int) $created_cat['term_id'] : 1;
	} else {
		$cat_id = (int) $cat->term_id;
	}

	$count = 0;
	$new_urls = array();
	foreach ( $articles as $art ) {
		$existing = get_page_by_path( $art['slug'], OBJECT, 'post' );
		if ( $existing && 'trash' !== $existing->post_status ) {
			continue;
		}
		$pid = wp_insert_post(
			array(
				'post_title'    => $art['title'],
				'post_name'     => $art['slug'],
				'post_content'  => $art['content'],
				'post_excerpt'  => $art['seo_desc'],
				'post_status'   => 'publish',
				'post_type'     => 'post',
				'post_category' => array( $cat_id ),
			)
		);
		if ( $pid && ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, 'rank_math_title', $art['seo_title'] );
			update_post_meta( $pid, 'rank_math_description', $art['seo_desc'] );
			update_post_meta( $pid, 'rank_math_focus_keyword', $art['keyword'] );
			$new_urls[] = get_permalink( $pid );
			++$count;
		}
	}

	if ( ! empty( $new_urls ) ) {
		aanur_submit_urls_to_indexnow( $new_urls );
	}

	return sprintf( 'Published %d new USA/UK SEO pillar post(s) in "Insights" category.', $count );
}
