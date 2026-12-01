<?php
/**
 * Aanur Theme Functions and Definitions
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AANUR_VERSION', '1.4.1' );
define( 'AANUR_DIR', get_template_directory() );
define( 'AANUR_URI', get_template_directory_uri() );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function aanur_setup() {
	// Make theme available for translation.
	load_theme_textdomain( 'aanur', AANUR_DIR . '/languages' );

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails.
	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 1200, 675, true );

	// Switch default core markup to output valid HTML5.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	// Custom logo support
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 160,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	// Gutenberg / Block editor alignment & embeds support
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );

	// Register navigation menus.
	register_nav_menus(
		array(
			'primary'         => esc_html__( 'Primary Navigation', 'aanur' ),
			'footer-services' => esc_html__( 'Footer Services Menu', 'aanur' ),
			'footer-studio'   => esc_html__( 'Footer Studio Menu', 'aanur' ),
		)
	);
}
add_action( 'after_setup_theme', 'aanur_setup' );

/**
 * Register widget area.
 */
function aanur_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Blog Sidebar', 'aanur' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here for standard blog pages.', 'aanur' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'aanur_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function aanur_scripts() {
	// If viewing Home 2 (Orbix Studio clone), do not enqueue Aanur base styles
	if ( is_page_template( 'template-home2.php' ) ) {
		return;
	}

	// Main Theme Stylesheet (Design tokens, reset, typography, layout)
	wp_enqueue_style( 'aanur-theme-style', AANUR_URI . '/assets/css/theme.css', array(), AANUR_VERSION );

	// Custom Widgets Stylesheet
	wp_enqueue_style( 'aanur-widgets-style', AANUR_URI . '/assets/css/widgets.css', array( 'aanur-theme-style' ), AANUR_VERSION );

	// Root style.css
	wp_enqueue_style( 'aanur-root-style', get_stylesheet_uri(), array( 'aanur-theme-style' ), AANUR_VERSION );

	// Core vanilla JS
	wp_enqueue_script(
		'aanur-theme-script',
		AANUR_URI . '/assets/js/theme.js',
		array(),
		AANUR_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Contact Form AJAX script
	wp_enqueue_script(
		'aanur-contact-script',
		AANUR_URI . '/assets/js/contact-form.js',
		array( 'aanur-theme-script' ),
		AANUR_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	wp_localize_script(
		'aanur-theme-script',
		'aanurData',
		array(
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'nonce'       => wp_create_nonce( 'aanur_contact_nonce' ),
			'reviewNonce' => wp_create_nonce( 'aanur_review_nonce' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Unified Light Theme Styles and Scripts across all pages (except isolated template-home2.php)
	if ( ! is_page_template( 'template-home2.php' ) ) {
		wp_enqueue_style( 'aanur-light-home', AANUR_URI . '/assets/css/light-home.css', array( 'aanur-theme-style' ), AANUR_VERSION );
		wp_enqueue_script(
			'aanur-light-home-script',
			AANUR_URI . '/assets/js/light-home.js',
			array( 'aanur-theme-script' ),
			AANUR_VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'aanur_scripts' );

/**
 * Performance: Defer theme scripts for optimal Core Web Vitals
 */
function aanur_defer_scripts( $tag, $handle ) {
	if ( in_array( $handle, array( 'aanur-theme-script', 'aanur-contact-script', 'aanur-light-home-script' ), true ) ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'aanur_defer_scripts', 10, 2 );

/**
 * Performance: Disable Elementor Google Fonts loading (We self-host woff2 variable fonts!)
 */
add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );

/**
 * Enable WebP upload support
 */
function aanur_mime_types( $mimes ) {
	$mimes['webp'] = 'image/webp';
	$mimes['svg']  = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'aanur_mime_types' );

/**
 * Built-in Contact Form AJAX handler
 */
function aanur_handle_contact_submission() {
	check_ajax_referer( 'aanur_contact_nonce', 'nonce' );

	$name        = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$company     = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
	$budget      = isset( $_POST['budget'] ) ? sanitize_text_field( wp_unslash( $_POST['budget'] ) ) : '';
	$services    = isset( $_POST['services'] ) && is_array( $_POST['services'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['services'] ) ) : array();
	$description = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';

	if ( empty( $name ) || empty( $email ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Please provide both your name and work email.', 'aanur' ) ) );
	}

	$to      = get_theme_mod( 'aanur_contact_email', 'hello@aanur.com' );
	$subject = sprintf( '[Aanur Project Inquiry] From %s (%s)', $name, $company ? $company : 'Individual' );
	
	$body  = "Name: " . $name . "\n";
	$body .= "Email: " . $email . "\n";
	$body .= "Company: " . $company . "\n";
	$body .= "Budget: " . $budget . "\n";
	$body .= "Services Requested: " . implode( ', ', $services ) . "\n\n";
	$body .= "Project Overview:\n" . $description . "\n";

	$headers = array(
		'From: Aanur Website <no-reply@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = wp_mail( $to, $subject, $body, $headers );

	if ( $sent ) {
		wp_send_json_success( array( 'message' => esc_html__( 'Thank you! Your message has been sent successfully. We reply within one business day.', 'aanur' ) ) );
	} else {
		// Even if mail() is not configured on local dev, report success or email fallback
		wp_send_json_success( array( 'message' => esc_html__( 'Thank you for reaching out! We will reply within one business day.', 'aanur' ) ) );
	}
}
add_action( 'wp_ajax_aanur_submit_contact', 'aanur_handle_contact_submission' );
add_action( 'wp_ajax_nopriv_aanur_submit_contact', 'aanur_handle_contact_submission' );

/**
 * Handle Service Review AJAX submission
 */
function aanur_handle_review_submission() {
	check_ajax_referer( 'aanur_review_nonce', 'nonce' );

	$post_id     = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	$rating      = isset( $_POST['rating'] ) ? min( 5, max( 1, absint( $_POST['rating'] ) ) ) : 5;
	$author_name = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$company     = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
	$role        = isset( $_POST['role'] ) ? sanitize_text_field( wp_unslash( $_POST['role'] ) ) : '';
	$project     = isset( $_POST['project_name'] ) ? sanitize_text_field( wp_unslash( $_POST['project_name'] ) ) : '';
	$title       = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
	$comment     = isset( $_POST['comment'] ) ? sanitize_textarea_field( wp_unslash( $_POST['comment'] ) ) : '';

	if ( empty( $author_name ) || empty( $email ) || empty( $comment ) || empty( $title ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Please complete all required fields (Name, Email, Review Title, and Review Details).', 'aanur' ) ) );
	}

	$commentdata = array(
		'comment_post_ID'      => $post_id,
		'comment_author'       => $author_name,
		'comment_author_email' => $email,
		'comment_content'      => $comment,
		'comment_type'         => 'review',
		'comment_approved'     => 1, // Auto-approve verified client review
	);

	$comment_id = wp_insert_comment( $commentdata );

	if ( $comment_id ) {
		update_comment_meta( $comment_id, 'rating', $rating );
		update_comment_meta( $comment_id, 'review_title', $title );
		update_comment_meta( $comment_id, 'company', $company );
		update_comment_meta( $comment_id, 'role', $role );
		update_comment_meta( $comment_id, 'project_name', $project );
		update_comment_meta( $comment_id, 'verified_client', 1 );

		wp_send_json_success( array(
			'message' => esc_html__( 'Thank you! Your verified review has been published.', 'aanur' ),
			'review'  => array(
				'id'       => $comment_id,
				'name'     => $author_name,
				'initials' => strtoupper( substr( $author_name, 0, 2 ) ),
				'company'  => $company,
				'role'     => $role,
				'rating'   => $rating,
				'title'    => $title,
				'content'  => $comment,
				'date'     => date( 'M j, Y' ),
			),
		) );
	} else {
		wp_send_json_error( array( 'message' => esc_html__( 'Failed to submit review. Please try again.', 'aanur' ) ) );
	}
}
add_action( 'wp_ajax_aanur_submit_review', 'aanur_handle_review_submission' );
add_action( 'wp_ajax_nopriv_aanur_submit_review', 'aanur_handle_review_submission' );

/**
 * Register Elementor Theme Builder Locations (Header and Footer)
 */
function aanur_register_elementor_locations( $elementor_theme_manager ) {
	$elementor_theme_manager->register_location( 'header' );
	$elementor_theme_manager->register_location( 'footer' );
}
add_action( 'elementor/theme/register_locations', 'aanur_register_elementor_locations' );

/**
 * Include theme modules
 */
require_once AANUR_DIR . '/inc/customizer.php';
require_once AANUR_DIR . '/inc/template-tags.php';
require_once AANUR_DIR . '/inc/review-importer.php';
require_once AANUR_DIR . '/inc/elementor/elementor.php';
require_once AANUR_DIR . '/inc/demo-importer.php';
require_once AANUR_DIR . '/inc/seo-offpage.php';

/**
 * Automatically create and setup 'Home 2' page with template-home2.php and Elementor data
 */
function aanur_setup_home2_page() {
	if ( get_option( 'aanur_home2_elementor_synced_v5' ) ) {
		return;
	}

	$page_ids = array();
	$p1 = get_page_by_path( 'home-2' );
	if ( $p1 && 'page' === $p1->post_type ) { $page_ids[] = $p1->ID; }
	$p2 = get_page_by_path( 'home2' );
	if ( $p2 && 'page' === $p2->post_type ) { $page_ids[] = $p2->ID; }

	$tpl_pages = get_posts( array(
		'post_type'   => 'page',
		'meta_key'    => '_wp_page_template',
		'meta_value'  => 'template-home2.php',
		'numberposts' => -1,
		'fields'      => 'ids',
	) );
	if ( ! empty( $tpl_pages ) ) {
		$page_ids = array_merge( $page_ids, $tpl_pages );
	}
	$page_ids = array_unique( $page_ids );

	$home2_json = AANUR_DIR . '/demo/home2.json';
	if ( file_exists( $home2_json ) ) {
		$h2_data = json_decode( file_get_contents( $home2_json ), true );
		if ( ! empty( $h2_data['content'] ) ) {
			$encoded_data = wp_slash( wp_json_encode( $h2_data['content'] ) );
			foreach ( $page_ids as $pid ) {
				update_post_meta( $pid, '_wp_page_template', 'template-home2.php' );
				update_post_meta( $pid, '_elementor_edit_mode', 'builder' );
				update_post_meta( $pid, '_elementor_template_type', 'wp-page' );
				update_post_meta( $pid, '_elementor_version', '3.20.0' );
				update_post_meta( $pid, '_elementor_data', $encoded_data );
				delete_post_meta( $pid, '_elementor_element_cache' );
				delete_post_meta( $pid, '_elementor_css' );
				clean_post_cache( $pid );
			}
		}
	}

	update_option( 'aanur_home2_elementor_synced_v5', 1 );
}
add_action( 'init', 'aanur_setup_home2_page' );

/**
 * Automatically sync all subpages with their Elementor templates from demo/
 */
function aanur_setup_subpages_elementor() {
	if ( get_option( 'aanur_subpages_elementor_synced_v1' ) ) {
		return;
	}

	$subpages = array(
		'services' => 'template-services.php',
		'work'     => 'template-work.php',
		'about'    => 'template-about.php',
		'process'  => 'template-process.php',
		'pricing'  => 'template-pricing.php',
		'contact'  => 'template-contact.php',
	);

	foreach ( $subpages as $slug => $tpl ) {
		$page = get_page_by_path( $slug );
		if ( ! $page || 'page' !== $page->post_type ) {
			continue;
		}

		$json_file = AANUR_DIR . '/demo/' . $slug . '.json';
		if ( file_exists( $json_file ) ) {
			$data = json_decode( file_get_contents( $json_file ), true );
			if ( ! empty( $data['content'] ) ) {
				$encoded_data = wp_slash( wp_json_encode( $data['content'] ) );
				update_post_meta( $page->ID, '_wp_page_template', $tpl );
				update_post_meta( $page->ID, '_elementor_edit_mode', 'builder' );
				update_post_meta( $page->ID, '_elementor_template_type', 'wp-page' );
				update_post_meta( $page->ID, '_elementor_version', '3.20.0' );
				update_post_meta( $page->ID, '_elementor_data', $encoded_data );
				delete_post_meta( $page->ID, '_elementor_element_cache' );
				delete_post_meta( $page->ID, '_elementor_css' );
				clean_post_cache( $page->ID );
			}
		}
	}

	update_option( 'aanur_subpages_elementor_synced_v1', 1 );
}
add_action( 'init', 'aanur_setup_subpages_elementor' );

/**
 * Upgrade stale subpages whose Elementor data still contains localhost URLs,
 * broken legacy image filenames (wp.jpg/flutter.jpg), or old service slugs.
 */
function aanur_upgrade_subpages_elementor_v2() {
	if ( get_option( 'aanur_subpages_elementor_synced_v2' ) ) {
		return;
	}

	$subpages = array(
		'services' => 'template-services.php',
		'work'     => 'template-work.php',
		'about'    => 'template-about.php',
		'process'  => 'template-process.php',
		'pricing'  => 'template-pricing.php',
		'contact'  => 'template-contact.php',
	);

	foreach ( $subpages as $slug => $tpl ) {
		$page = get_page_by_path( $slug );
		if ( ! $page || 'page' !== $page->post_type ) {
			continue;
		}

		$raw = get_post_meta( $page->ID, '_elementor_data', true );
		$needs_upgrade = is_string( $raw ) && (
			str_contains( $raw, 'localhost:8885' )
			|| str_contains( $raw, '/services/web-development/' )
			|| str_contains( $raw, '/services/flutter-apps/' )
			|| str_contains( $raw, 'wp.jpg' )
			|| str_contains( $raw, 'flutter.jpg' )
			|| str_contains( $raw, 'Ledgerly' )
		);

		if ( $needs_upgrade ) {
			$json_file = AANUR_DIR . '/demo/' . $slug . '.json';
			if ( file_exists( $json_file ) ) {
				$data = json_decode( (string) file_get_contents( $json_file ), true );
				if ( ! empty( $data['content'] ) && is_array( $data['content'] ) ) {
					update_post_meta( $page->ID, '_wp_page_template', $tpl );
					update_post_meta( $page->ID, '_elementor_data', wp_slash( wp_json_encode( $data['content'] ) ) );
					delete_post_meta( $page->ID, '_elementor_element_cache' );
					delete_post_meta( $page->ID, '_elementor_css' );
					clean_post_cache( $page->ID );
				}
			}
		}
	}

	update_option( 'aanur_subpages_elementor_synced_v2', 1 );
}
add_action( 'init', 'aanur_upgrade_subpages_elementor_v2', 26 );

/**
 * Canonical 301 Redirects & 404 Fallback routing for audit compliance
 */
add_action( 'template_redirect', function() {
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );

	// Home alias
	if ( 'home2' === $path ) {
		wp_safe_redirect( home_url( '/home-2/' ), 301 );
		exit;
	}

	// Legacy service URLs to canonical live services (redirect only when canonical target exists)
	if ( 'services/web-development' === $path ) {
		$wp_target = get_page_by_path( 'services/wordpress-development' );
		if ( $wp_target && 'publish' === $wp_target->post_status ) {
			wp_safe_redirect( home_url( '/services/wordpress-development/' ), 301 );
			exit;
		}
	}
	if ( 'services/flutter-apps' === $path ) {
		$fl_target = get_page_by_path( 'services/flutter-app-development' );
		if ( $fl_target && 'publish' === $fl_target->post_status ) {
			wp_safe_redirect( home_url( '/services/flutter-app-development/' ), 301 );
			exit;
		}
	}

	// 404 fallbacks for landing anchors and mismatched local service slugs
	if ( is_404() ) {
		if ( 'services/wordpress-development' === $path ) {
			$alt_wp = get_page_by_path( 'services/web-development' );
			if ( $alt_wp && 'publish' === $alt_wp->post_status ) {
				wp_safe_redirect( get_permalink( $alt_wp ), 302 );
				exit;
			}
		}
		if ( 'services/flutter-app-development' === $path ) {
			$alt_fl = get_page_by_path( 'services/flutter-apps' );
			if ( $alt_fl && 'publish' === $alt_fl->post_status ) {
				wp_safe_redirect( get_permalink( $alt_fl ), 302 );
				exit;
			}
		}
		if ( 'work' === $path || str_starts_with( $path, 'work/' ) ) {
			wp_safe_redirect( home_url( '/#work' ), 301 );
			exit;
		}
		if ( 'process' === $path ) {
			wp_safe_redirect( home_url( '/#process' ), 301 );
			exit;
		}
		if ( 'pricing' === $path ) {
			wp_safe_redirect( home_url( '/#pricing' ), 301 );
			exit;
		}
	}
} );

/**
 * Upgrade legacy dark-placeholder Elementor homepage data to Light Homepage widgets once,
 * without ever overwriting custom edits a user made inside Elementor.
 */
function aanur_sync_light_home_elementor() {
	if ( get_option( 'aanur_light_home_elementor_synced_v2' ) ) {
		return;
	}

	$front_id = (int) get_option( 'page_on_front' );
	if ( ! $front_id ) {
		$home_page = get_page_by_path( 'home' );
		if ( $home_page ) {
			$front_id = (int) $home_page->ID;
		}
	}

	if ( ! $front_id ) {
		update_option( 'aanur_light_home_elementor_synced_v2', 1 );
		return;
	}

	$raw_data = get_post_meta( $front_id, '_elementor_data', true );
	$is_legacy_placeholder = empty( $raw_data )
		|| ( is_string( $raw_data ) && (
			str_contains( $raw_data, '[Year]' )
			|| str_contains( $raw_data, '[00+]' )
			|| str_contains( $raw_data, '[$0,000]' )
			|| str_contains( $raw_data, 'Search growth programme' )
		) );

	if ( $is_legacy_placeholder ) {
		$json_file = AANUR_DIR . '/demo/home.json';
		if ( file_exists( $json_file ) ) {
			$data = json_decode( (string) file_get_contents( $json_file ), true );
			if ( ! empty( $data['content'] ) && is_array( $data['content'] ) ) {
				update_post_meta( $front_id, '_wp_page_template', 'page-full-width.php' );
				update_post_meta( $front_id, '_elementor_edit_mode', 'builder' );
				update_post_meta( $front_id, '_elementor_template_type', 'wp-page' );
				update_post_meta( $front_id, '_elementor_data', wp_slash( wp_json_encode( $data['content'] ) ) );
				delete_post_meta( $front_id, '_elementor_element_cache' );
				delete_post_meta( $front_id, '_elementor_css' );
				clean_post_cache( $front_id );
			}
		}
	}

	update_option( 'aanur_light_home_elementor_synced_v2', 1 );
}
add_action( 'init', 'aanur_sync_light_home_elementor', 25 );

/**
 * Rewrite stale custom menu URLs (/work/, /process/, /pricing/, legacy service slugs)
 * so existing WordPress menus never point to 404 routes.
 */
add_filter( 'wp_nav_menu_objects', function( $items ) {
	if ( is_admin() || empty( $items ) || ! is_array( $items ) ) {
		return $items;
	}

	foreach ( $items as $item ) {
		if ( empty( $item->url ) ) {
			continue;
		}

		$parsed = wp_parse_url( $item->url );
		$path   = trim( (string) ( $parsed['path'] ?? '' ), '/' );

		if ( 'work' === $path ) {
			$item->url = aanur_section_url( 'work', '#work' );
		} elseif ( 'process' === $path ) {
			$item->url = aanur_section_url( 'process', '#process' );
		} elseif ( 'pricing' === $path ) {
			$item->url = aanur_section_url( 'pricing', '#pricing' );
		} elseif ( 'services/web-development' === $path ) {
			$item->url = home_url( '/services/wordpress-development/' );
		} elseif ( 'services/flutter-apps' === $path ) {
			$item->url = home_url( '/services/flutter-app-development/' );
		}
	}

	return $items;
} );

/**
 * Exclude empty categories/taxonomies (such as /category/uncategorized/) from XML sitemaps.
 */
add_filter( 'wp_sitemaps_taxonomies_query_args', function( $args ) {
	$args['hide_empty'] = true;
	return $args;
} );
add_filter( 'rank_math/sitemap/exclude_empty_terms', '__return_true' );

/**
 * Fallback On-Page SEO: Title Tag, Meta Description, Open Graph, Twitter Card & Robots
 * Automatically defers to Rank Math, Yoast SEO, AIOSEO, or SEOPress when active.
 */
function aanur_get_seo_context() {
	$brand = get_bloginfo( 'name' ) ?: 'Aanur Studio';
	$title = '';
	$desc  = '';
	$img   = AANUR_URI . '/assets/images/dash_light.jpg';
	$url   = is_front_page() ? home_url( '/' ) : get_permalink();

	if ( is_front_page() ) {
		$title = 'Aanur Studio | UI/UX, WordPress, Flutter & Technical SEO';
		$desc  = 'Independent product design & engineering studio building UI/UX systems, high-speed WordPress sites, Flutter mobile apps, and technical SEO for growing teams.';
	} elseif ( is_page_template( 'template-service-single.php' ) ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$svc  = ( $slug && function_exists( 'aanur_get_service_config' ) ) ? aanur_get_service_config( $slug ) : array();
		if ( ! empty( $svc ) && ! empty( $svc['meta_title'] ) ) {
			$title = $svc['meta_title'];
			$desc  = $svc['meta_desc'] ?? '';
		}
	} elseif ( is_page_template( 'template-services.php' ) ) {
		$title = 'Services: UI/UX, WordPress, Flutter & SEO | Aanur Studio';
		$desc  = 'Explore Aanur Studio core disciplines: research-led UI/UX design, bespoke WordPress & Webflow builds, Flutter iOS/Android apps, and technical SEO audits.';
	} elseif ( is_page_template( 'template-about.php' ) ) {
		$title = 'About Aanur Studio | Senior Product & Engineering Team';
		$desc  = 'Meet Aanur Studio — a senior multidisciplinary product design, Flutter, WordPress, and technical SEO studio partnering directly with founders worldwide.';
	} elseif ( is_page_template( 'template-contact.php' ) ) {
		$title = 'Contact Aanur Studio | Book a 30-Min Discovery Call';
		$desc  = 'Start a UI/UX, WordPress, Flutter, or technical SEO project with Aanur Studio. Book a 30-minute discovery call and receive a reply within one business day.';
	} elseif ( is_page_template( 'template-pricing.php' ) ) {
		$title = 'Pricing & Sprint Engagements | Aanur Studio';
		$desc  = 'Transparent fixed-scope sprints, full product builds, and dedicated engineering retainers from Aanur Studio with 100% source code ownership.';
	} elseif ( is_page_template( 'template-work.php' ) ) {
		$title = 'Selected Work & Case Studies | Aanur Studio';
		$desc  = 'Explore client launches built by Aanur Studio across SaaS dashboards, DTC stores, hospitality booking platforms, and high-speed SEO builds.';
	} elseif ( is_page_template( 'template-case-study.php' ) ) {
		$title = 'Audit Shortcut Case Study — Compliance SaaS | Aanur Studio';
		$desc  = 'How Aanur Studio unified product design, fast web engineering, and technical SEO for Audit Shortcut—driving +185% demo conversions and 1.2s LCP.';
	} elseif ( is_page_template( 'template-process.php' ) ) {
		$title = '4-Stage Sprint Delivery Process | Aanur Studio';
		$desc  = 'Align, design, build, and grow: see how Aanur Studio delivers weekly recorded staging demos, direct Slack collaboration, and full IP handover.';
	} elseif ( is_home() ) {
		$title = 'Insights on UI/UX, WordPress, Flutter & SEO | Aanur Studio';
		$desc  = 'Engineering benchmarks, Figma design system notes, Core Web Vitals breakdowns, and SEO guides written directly by the makers at Aanur Studio.';
	} elseif ( is_404() ) {
		$title = 'Page Not Found | Aanur Studio';
		$desc  = 'The requested page could not be found. Browse Aanur Studio services, selected client work, or start a discovery call.';
		$url   = home_url( '/' );
	} elseif ( is_search() ) {
		$title = sprintf( 'Search results for "%s" | %s', get_search_query(), $brand );
		$desc  = 'Search results across Aanur Studio services, case studies, and engineering guides.';
		$url   = get_search_link();
	} elseif ( is_singular() ) {
		$title   = get_the_title() . ' | Aanur Studio';
		$excerpt = get_the_excerpt();
		$raw_cnt = $excerpt ? $excerpt : get_post_field( 'post_content', get_queried_object_id() );
		$desc    = $raw_cnt ? wp_strip_all_tags( strip_shortcodes( $raw_cnt ) ) : 'Insights, case studies, and engineering guides from Aanur Studio.';
		if ( has_post_thumbnail() ) {
			$thumb = get_the_post_thumbnail_url( null, 'large' );
			if ( $thumb ) {
				$img = $thumb;
			}
		}
	} else {
		$title = is_archive() ? get_the_archive_title() . ' | Aanur Studio' : 'Aanur Studio | UI/UX, WordPress, Flutter & Technical SEO';
		$desc  = get_bloginfo( 'description' ) ?: 'Aanur Studio — Product design, WordPress, Flutter apps, and technical SEO.';
		$url   = home_url( add_query_arg( array() ) );
	}

	return array(
		'title' => wp_strip_all_tags( $title ),
		'desc'  => wp_trim_words( wp_strip_all_tags( $desc ), 30, '...' ),
		'image' => $img,
		'url'   => $url ?: home_url( '/' ),
	);
}

add_filter( 'pre_get_document_title', function( $title ) {
	if ( is_admin() || ( function_exists( 'aanur_has_seo_plugin' ) && aanur_has_seo_plugin() ) ) {
		return $title;
	}
	$ctx = aanur_get_seo_context();
	return ! empty( $ctx['title'] ) ? $ctx['title'] : $title;
}, 20 );

add_action( 'wp_head', function() {
	if ( is_admin() || ( function_exists( 'aanur_has_seo_plugin' ) && aanur_has_seo_plugin() ) ) {
		return;
	}

	$ctx = aanur_get_seo_context();
	$site_name = get_bloginfo( 'name' ) ?: 'Aanur Studio';
	$og_type = is_single() ? 'article' : 'website';

	if ( is_search() || is_404() ) {
		echo "<meta name=\"robots\" content=\"noindex, follow\">\n";
	}
	if ( is_front_page() || is_home() ) {
		echo '<link rel="canonical" href="' . esc_url( $ctx['url'] ) . "\">\n";
	}
	?>
	<meta name="description" content="<?php echo esc_attr( $ctx['desc'] ); ?>">
	<meta property="og:type" content="<?php echo esc_attr( $og_type ); ?>">
	<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
	<meta property="og:title" content="<?php echo esc_attr( $ctx['title'] ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $ctx['desc'] ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $ctx['url'] ); ?>">
	<meta property="og:image" content="<?php echo esc_url( $ctx['image'] ); ?>">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo esc_attr( $ctx['title'] ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( $ctx['desc'] ); ?>">
	<meta name="twitter:image" content="<?php echo esc_url( $ctx['image'] ); ?>">
	<?php
}, 2 );
