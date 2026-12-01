<?php
/**
 * Aanur One-Click Demo Setup Importer
 *
 * Imports the homepage Elementor template from demo/home.json,
 * registers demo media into the WordPress Media Library,
 * creates and assigns navigation menus, and sets the static front page.
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Aanur_Demo_Importer {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_admin_page' ) );
		add_action( 'admin_notices', array( $this, 'admin_activation_notice' ) );
		add_action( 'admin_post_aanur_import_demo', array( $this, 'handle_demo_import' ) );
	}

	public function register_admin_page() {
		add_theme_page(
			esc_html__( 'Aanur Setup', 'aanur' ),
			esc_html__( 'Aanur Setup', 'aanur' ),
			'manage_options',
			'aanur-setup',
			array( $this, 'render_admin_page' )
		);
	}

	public function admin_activation_notice() {
		global $pagenow;
		if ( 'themes.php' === $pagenow && isset( $_GET['activated'] ) ) {
			?>
			<div class="notice notice-success is-dismissible" style="border-left-color: #E8461A;">
				<p>
					<strong><?php esc_html_e( 'Welcome to Aanur!', 'aanur' ); ?></strong>
					<?php esc_html_e( 'Get your website up and running in seconds with our one-click setup.', 'aanur' ); ?>
					<a href="<?php echo esc_url( admin_url( 'themes.php?page=aanur-setup' ) ); ?>" class="button button-primary" style="margin-left: 10px; background: #E8461A; border-color: #E8461A;">
						<?php esc_html_e( 'Run Aanur Setup', 'aanur' ); ?>
					</a>
				</p>
			</div>
			<?php
		}
	}

	public function render_admin_page() {
		$imported = get_option( 'aanur_demo_imported', false );
		?>
		<div class="wrap" style="max-width: 900px; margin-top: 30px;">
			<div style="background: #0B0D12; color: #F4F3EF; padding: 40px; border-radius: 16px; border: 1px solid #262A35; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
				<div style="display: flex; align-items: center; gap: 14px; margin-bottom: 24px;">
					<svg width="32" height="32" viewBox="0 0 32 32" aria-hidden="true">
						<defs>
							<linearGradient id="demo_ag" x1="0" y1="1" x2="1" y2="0">
								<stop offset="0" stop-color="#E8461A"></stop>
								<stop offset="1" stop-color="#C2410C"></stop>
							</linearGradient>
						</defs>
						<path d="M4 28 L16 4 L28 28" fill="none" stroke="url(#demo_ag)" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"></path>
						<path d="M10 20 L22 20" stroke="url(#demo_ag)" stroke-width="3.6" stroke-linecap="round"></path>
					</svg>
					<h1 style="margin: 0; font-size: 28px; font-weight: 700; color: #F4F3EF;"><?php esc_html_e( 'Aanur Theme Setup & Demo Import', 'aanur' ); ?></h1>
				</div>

				<p style="font-size: 16px; color: #8A8F9C; line-height: 1.6; margin-bottom: 24px;">
					<?php esc_html_e( 'Click the button below to import the complete homepage design from the static HTML blueprint. The importer registers all portfolio imagery and showreel videos into your Media Library, configures Elementor layout structures, generates navigation menus, and designates the homepage as your static front page.', 'aanur' ); ?>
				</p>

				<?php if ( isset( $_GET['import_status'] ) && 'success' === $_GET['import_status'] ) : ?>
					<div style="background: rgba(232, 70, 26, 0.12); border: 1px solid #E8461A; color: #F4F3EF; padding: 16px 20px; border-radius: 8px; margin-bottom: 24px;">
						<strong><?php esc_html_e( 'Demo setup completed successfully!', 'aanur' ); ?></strong>
						<div style="margin-top: 12px; display: flex; gap: 12px;">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="button" style="background: #E8461A; color: #FFFFFF; border: 0; font-weight: 600;">
								<?php esc_html_e( 'View Live Site', 'aanur' ); ?> &rarr;
							</a>
							<?php
							$front_id = get_option( 'page_on_front' );
							if ( $front_id ) :
							?>
							<a href="<?php echo esc_url( admin_url( 'post.php?post=' . $front_id . '&action=elementor' ) ); ?>" target="_blank" class="button" style="background: transparent; color: #F4F3EF; border: 1px solid #343946;">
								<?php esc_html_e( 'Edit Home in Elementor', 'aanur' ); ?>
							</a>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<div style="background: #12151C; padding: 24px; border-radius: 12px; border: 1px solid #262A35; margin-bottom: 32px;">
					<h3 style="margin-top: 0; color: #F4F3EF; font-size: 16px;"><?php esc_html_e( 'What will be created:', 'aanur' ); ?></h3>
					<ul style="color: #8A8F9C; font-size: 14px; line-height: 1.8; margin-bottom: 0; padding-left: 20px;">
						<li><?php esc_html_e( 'Media Library upload for all demo case study images (dashboards, apps, marketing sites) and showcase videos.', 'aanur' ); ?></li>
						<li><?php esc_html_e( 'Homepage Elementor template import based on demo/home.json.', 'aanur' ); ?></li>
						<li><?php esc_html_e( 'Creation of Primary and Footer Navigation Menus with proper anchor links.', 'aanur' ); ?></li>
						<li><?php esc_html_e( 'Setting the imported Home page as the static Front Page in Settings → Reading.', 'aanur' ); ?></li>
					</ul>
				</div>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="aanur_import_demo">
					<?php wp_nonce_field( 'aanur_demo_import_nonce' ); ?>
					<button type="submit" class="button button-primary" style="background: #E8461A; border-color: #E8461A; font-size: 16px; padding: 10px 24px; height: auto; border-radius: 999px; font-weight: 600; cursor: pointer;">
						<?php echo $imported ? esc_html__( 'Re-run One-Click Demo Setup', 'aanur' ) : esc_html__( 'Run One-Click Demo Setup', 'aanur' ); ?>
					</button>
				</form>
			</div>
		</div>
		<?php
	}

	public function handle_demo_import() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized access.', 'aanur' ) );
		}

		check_admin_referer( 'aanur_demo_import_nonce' );

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		// 1. Ingest Media Assets
		$media_map = $this->import_demo_media_files();

		// 2. Setup Menus
		$this->setup_demo_menus();

		// 3. Import Homepage Template & Elementor Post
		$this->import_homepage( $media_map );

		update_option( 'aanur_demo_imported', true );

		wp_safe_redirect( admin_url( 'themes.php?page=aanur-setup&import_status=success' ) );
		exit;
	}

	private function import_demo_media_files() {
		$media_map = array();
		$asset_dirs = array(
			AANUR_DIR . '/demo/images/',
			AANUR_DIR . '/demo/media/',
		);

		$upload_dir = wp_upload_dir();

		foreach ( $asset_dirs as $dir ) {
			if ( ! is_dir( $dir ) ) {
				continue;
			}

			$files = scandir( $dir );
			foreach ( $files as $file ) {
				if ( in_array( $file, array( '.', '..' ), true ) ) {
					continue;
				}

				$file_path = $dir . $file;
				if ( ! is_file( $file_path ) ) {
					continue;
				}

				$filename = basename( $file_path );

				// Check if attachment already exists
				$existing = get_page_by_title( pathinfo( $filename, PATHINFO_FILENAME ), OBJECT, 'attachment' );
				if ( $existing ) {
					$media_map[ $filename ] = array(
						'id'  => $existing->ID,
						'url' => wp_get_attachment_url( $existing->ID ),
					);
					continue;
				}

				$target_path = $upload_dir['path'] . '/' . $filename;
				copy( $file_path, $target_path );

				$filetype = wp_check_filetype( $filename, null );
				$attachment = array(
					'guid'           => $upload_dir['url'] . '/' . $filename,
					'post_mime_type' => $filetype['type'],
					'post_title'     => preg_replace( '/\.[^.]+$/', '', $filename ),
					'post_content'   => '',
					'post_status'    => 'inherit',
				);

				$attach_id = wp_insert_attachment( $attachment, $target_path );
				if ( ! is_wp_error( $attach_id ) ) {
					$attach_data = wp_generate_attachment_metadata( $attach_id, $target_path );
					wp_update_attachment_metadata( $attach_id, $attach_data );

					$media_map[ $filename ] = array(
						'id'  => $attach_id,
						'url' => wp_get_attachment_url( $attach_id ),
					);
				}
			}
		}

		return $media_map;
	}

	private function setup_demo_menus() {
		// 1. Primary Menu
		$primary_menu_name = 'Primary Navigation';
		$primary_menu_id   = wp_create_nav_menu( $primary_menu_name );
		if ( is_wp_error( $primary_menu_id ) ) {
			$menu_obj = wp_get_nav_menu_object( $primary_menu_name );
			if ( $menu_obj ) {
				$primary_menu_id = $menu_obj->term_id;
			}
		}

		if ( $primary_menu_id && ! is_wp_error( $primary_menu_id ) ) {
			$items = array(
				array( 'title' => 'Work', 'url' => '#work' ),
				array( 'title' => 'Services', 'url' => '#services' ),
				array( 'title' => 'Process', 'url' => '#process' ),
				array( 'title' => 'Pricing', 'url' => '#pricing' ),
				array( 'title' => 'Studio', 'url' => '#about' ),
			);

			$existing_items = wp_get_nav_menu_items( $primary_menu_id );
			if ( empty( $existing_items ) ) {
				foreach ( $items as $it ) {
					wp_update_nav_menu_item(
						$primary_menu_id,
						0,
						array(
							'menu-item-title'  => $it['title'],
							'menu-item-url'    => $it['url'],
							'menu-item-status' => 'publish',
							'menu-item-type'   => 'custom',
						)
					);
				}
			}

			// Assign to primary location
			$locations = get_theme_mod( 'nav_menu_locations' );
			$locations['primary'] = $primary_menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}

		// 2. Footer Services Menu
		$footer_services_id = wp_create_nav_menu( 'Footer Services' );
		if ( ! is_wp_error( $footer_services_id ) ) {
			$s_items = array(
				array( 'title' => 'UI/UX Design', 'url' => '#services' ),
				array( 'title' => 'Web Development', 'url' => '#services' ),
				array( 'title' => 'Flutter Apps', 'url' => '#services' ),
				array( 'title' => 'Technical SEO', 'url' => '#services' ),
			);
			foreach ( $s_items as $s_it ) {
				wp_update_nav_menu_item(
					$footer_services_id,
					0,
					array(
						'menu-item-title'  => $s_it['title'],
						'menu-item-url'    => $s_it['url'],
						'menu-item-status' => 'publish',
						'menu-item-type'   => 'custom',
					)
				);
			}
			$locations = get_theme_mod( 'nav_menu_locations' );
			$locations['footer-services'] = $footer_services_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}

		// 3. Footer Studio Menu
		$footer_studio_id = wp_create_nav_menu( 'Footer Studio' );
		if ( ! is_wp_error( $footer_studio_id ) ) {
			$st_items = array(
				array( 'title' => 'About', 'url' => '#about' ),
				array( 'title' => 'Work', 'url' => '#work' ),
				array( 'title' => 'Process', 'url' => '#process' ),
				array( 'title' => 'Contact', 'url' => '#contact' ),
			);
			foreach ( $st_items as $st_it ) {
				wp_update_nav_menu_item(
					$footer_studio_id,
					0,
					array(
						'menu-item-title'  => $st_it['title'],
						'menu-item-url'    => $st_it['url'],
						'menu-item-status' => 'publish',
						'menu-item-type'   => 'custom',
					)
				);
			}
			$locations = get_theme_mod( 'nav_menu_locations' );
			$locations['footer-studio'] = $footer_studio_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	private function import_homepage( $media_map ) {
		$json_file = AANUR_DIR . '/demo/home.json';
		if ( ! file_exists( $json_file ) ) {
			return;
		}

		$json_content = file_get_contents( $json_file );
		$data         = json_decode( $json_content, true );

		if ( ! $data || empty( $data['content'] ) ) {
			return;
		}

		// Update media URLs in content if mapped
		$elements = $data['content'];

		// Create or find "Home" page
		$home_page = get_page_by_path( 'home' );
		$page_id   = 0;

		if ( $home_page ) {
			$page_id = $home_page->ID;
		} else {
			$page_id = wp_insert_post(
				array(
					'post_title'     => 'Home',
					'post_name'      => 'home',
					'post_status'    => 'publish',
					'post_type'      => 'page',
					'comment_status' => 'closed',
					'ping_status'    => 'closed',
				)
			);
		}

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-full-width.php' );
			update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
			update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
			update_post_meta( $page_id, '_elementor_version', '3.20.0' );
			update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $elements ) ) );
			update_post_meta( $page_id, '_elementor_page_settings', array( 'template' => 'page-full-width.php' ) );
			delete_post_meta( $page_id, '_elementor_element_cache' );
			delete_post_meta( $page_id, '_elementor_css' );
			clean_post_cache( $page_id );

			// Set as static front page
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_id );
			update_option( 'aanur_light_home_elementor_synced_v2', 1 );
		}
	}
}

new Aanur_Demo_Importer();
