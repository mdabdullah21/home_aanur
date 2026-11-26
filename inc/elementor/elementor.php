<?php
/**
 * Elementor Compatibility & Custom Widgets Initialization
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Aanur_Elementor_Extension {

	private static $_instance = null;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	public function __construct() {
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_categories' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/init', array( $this, 'setup_elementor_kit_defaults' ) );
	}

	/**
	 * Register 'Aanur' category in Elementor
	 */
	public function register_categories( $elements_manager ) {
		$elements_manager->add_category(
			'aanur',
			array(
				'title' => esc_html__( 'Aanur Studio', 'aanur' ),
				'icon'  => 'eicon-folder',
			)
		);
		$elements_manager->add_category(
			'aanur-orbix',
			array(
				'title' => esc_html__( 'Orbix Studio (Home 2)', 'aanur' ),
				'icon'  => 'eicon-site-logo',
			)
		);
	}

	/**
	 * Register all custom Aanur widgets
	 */
	public function register_widgets( $widgets_manager ) {
		$widget_files = array(
			'hero.php'               => 'Aanur_Hero_Widget',
			'capability-strip.php'   => 'Aanur_Capability_Strip_Widget',
			'case-study-grid.php'    => 'Aanur_Case_Study_Grid_Widget',
			'statement-stats.php'    => 'Aanur_Statement_Stats_Widget',
			'services-list.php'      => 'Aanur_Services_List_Widget',
			'showreel.php'           => 'Aanur_Showreel_Widget',
			'why-us.php'             => 'Aanur_Why_Us_Widget',
			'process-steps.php'      => 'Aanur_Process_Steps_Widget',
			'pricing-table.php'      => 'Aanur_Pricing_Table_Widget',
			'testimonials.php'       => 'Aanur_Testimonials_Widget',
			'faq.php'                => 'Aanur_FAQ_Widget',
			'contact.php'            => 'Aanur_Contact_Widget',
			'orbix-hero.php'         => 'Aanur_Orbix_Hero_Widget',
			'orbix-logos.php'        => 'Aanur_Orbix_Logos_Widget',
			'orbix-comparison.php'   => 'Aanur_Orbix_Comparison_Widget',
			'orbix-video.php'        => 'Aanur_Orbix_Video_Widget',
			'orbix-showcase.php'     => 'Aanur_Orbix_Showcase_Widget',
			'orbix-about.php'        => 'Aanur_Orbix_About_Widget',
			'orbix-approach.php'     => 'Aanur_Orbix_Approach_Widget',
			'orbix-ai.php'           => 'Aanur_Orbix_AI_Widget',
			'orbix-case-studies.php' => 'Aanur_Orbix_Case_Studies_Widget',
			'orbix-brand.php'        => 'Aanur_Orbix_Brand_Widget',
			'orbix-services.php'     => 'Aanur_Orbix_Services_Widget',
			'orbix-testimonials.php' => 'Aanur_Orbix_Testimonials_Widget',
			'orbix-awards.php'       => 'Aanur_Orbix_Awards_Widget',
			'orbix-deep-dive.php'    => 'Aanur_Orbix_Deep_Dive_Widget',
			'orbix-resources.php'    => 'Aanur_Orbix_Resources_Widget',
			'orbix-pricing.php'      => 'Aanur_Orbix_Pricing_Widget',
			'orbix-faq.php'          => 'Aanur_Orbix_FAQ_Widget',
			'orbix-cta.php'          => 'Aanur_Orbix_CTA_Widget',
		);

		foreach ( $widget_files as $file => $class_name ) {
			$file_path = AANUR_DIR . '/inc/elementor/widgets/' . $file;
			if ( file_exists( $file_path ) ) {
				require_once $file_path;
				if ( class_exists( $class_name ) ) {
					try {
						$widgets_manager->register( new $class_name() );
					} catch ( \Throwable $e ) {
						error_log( "Failed to register $class_name: " . $e->getMessage() );
					}
				} else {
					error_log( "Class does not exist: $class_name in $file" );
				}
			} else {
				error_log( "File does not exist: $file_path" );
			}
		}
	}

	/**
	 * Configure Default Global Kit Tokens (Colors & Typography)
	 */
	public function setup_elementor_kit_defaults() {
		$kit_id = get_option( 'elementor_active_kit' );
		if ( ! $kit_id ) {
			return;
		}

		$is_configured = get_option( 'aanur_kit_configured' );
		if ( $is_configured ) {
			return;
		}

		$page_settings_manager = \Elementor\Core\Settings\Manager::get_settings_managers( 'page' );
		$kit_model             = $page_settings_manager->get_model( $kit_id );

		if ( ! $kit_model ) {
			return;
		}

		$custom_colors = array(
			array(
				'_id'   => 'aanur_bg',
				'title' => 'Aanur Obsidian Dark',
				'color' => '#0B0D12',
			),
			array(
				'_id'   => 'aanur_cream',
				'title' => 'Aanur Cream Light',
				'color' => '#F4F3EF',
			),
			array(
				'_id'   => 'aanur_muted',
				'title' => 'Aanur Muted Gray',
				'color' => '#8A8F9C',
			),
			array(
				'_id'   => 'aanur_hairline',
				'title' => 'Aanur Hairline Dark',
				'color' => '#262A35',
			),
			array(
				'_id'   => 'aanur_accent_purple',
				'title' => 'Aanur Indigo',
				'color' => '#635BFF',
			),
			array(
				'_id'   => 'aanur_accent_cyan',
				'title' => 'Aanur Cyan',
				'color' => '#22D3EE',
			),
		);

		$custom_typography = array(
			array(
				'_id'                   => 'aanur_heading_typography',
				'title'                 => 'Aanur Headings (Bricolage)',
				'typography_font_family'=> 'Bricolage Grotesque',
			),
			array(
				'_id'                   => 'aanur_body_typography',
				'title'                 => 'Aanur Body (Inter)',
				'typography_font_family'=> 'Inter',
			),
		);

		$page_settings_manager->save_settings(
			array(
				'system_colors' => array(
					array(
						'_id'   => 'primary',
						'title' => 'Primary',
						'color' => '#F4F3EF',
					),
					array(
						'_id'   => 'secondary',
						'title' => 'Secondary',
						'color' => '#8A8F9C',
					),
					array(
						'_id'   => 'text',
						'title' => 'Text',
						'color' => '#F4F3EF',
					),
					array(
						'_id'   => 'accent',
						'title' => 'Accent',
						'color' => '#635BFF',
					),
				),
				'custom_colors'     => $custom_colors,
				'custom_typography' => $custom_typography,
			),
			$kit_id
		);

		update_option( 'aanur_kit_configured', true );
	}
}

// Instantiate Extension when Elementor is loaded
function aanur_elementor_init() {
	if ( did_action( 'elementor/loaded' ) ) {
		Aanur_Elementor_Extension::instance();
	}
}
add_action( 'init', 'aanur_elementor_init' );
