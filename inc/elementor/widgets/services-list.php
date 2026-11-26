<?php
/**
 * Aanur Services List Widget
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_Services_List_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-services-list';
	}

	public function get_title() {
		return esc_html__( 'Aanur Services List', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-bullet-list';
	}

	public function get_categories() {
		return array( 'aanur' );
	}

	protected function register_controls() {
		// Header controls
		$this->start_controls_section(
			'section_header',
			array(
				'label' => esc_html__( 'Section Header', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => esc_html__( 'Section ID (Anchor)', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'services',
			)
		);

		$this->add_control(
			'section_title',
			array(
				'label'   => esc_html__( 'Section Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'What we do',
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => esc_html__( 'Heading Tag', 'aanur' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'h2' => 'H2',
					'h3' => 'H3',
				),
				'default' => 'h2',
			)
		);

		$this->add_control(
			'section_subtitle',
			array(
				'label'   => esc_html__( 'Section Subtext', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Take one discipline or all three. Every project ships accessible, fast and search-ready.',
			)
		);

		$this->end_controls_section();

		// Services Repeater
		$this->start_controls_section(
			'section_services',
			array(
				'label' => esc_html__( 'Services', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'number',
			array(
				'label'   => esc_html__( 'Number', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '01',
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Service Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Product & UI/UX design',
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Description', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Research-led design and Figma design systems that make complex software feel simple.',
			)
		);

		$repeater->add_control(
			'tags',
			array(
				'label'   => esc_html__( 'Tags (Comma-separated)', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'User research, Wireframes, Design systems, Prototypes',
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Thumbnail Image', 'aanur' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);

		$repeater->add_control(
			'fallback_image_name',
			array(
				'label'   => esc_html__( 'Demo Image Filename', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'ds.jpg',
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Link URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#contact' ),
			)
		);

		$this->add_control(
			'services',
			array(
				'label'       => esc_html__( 'Services List', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'number'              => '01',
						'title'               => 'Product & UI/UX design',
						'description'         => 'Research-led design and Figma design systems that make complex software feel simple.',
						'tags'                => 'User research, Wireframes, Design systems, Prototypes',
						'fallback_image_name' => 'ds.jpg',
						'link'                => array( 'url' => '#contact' ),
					),
					array(
						'number'              => '02',
						'title'               => 'Websites on WordPress & Webflow',
						'description'         => 'Fast, editable marketing sites and custom WordPress themes, built to convert.',
						'tags'                => 'Custom themes, Webflow CMS, Headless, Migrations',
						'fallback_image_name' => 'web.jpg',
						'link'                => array( 'url' => '#contact' ),
					),
					array(
						'number'              => '03',
						'title'               => 'Flutter apps & plugins',
						'description'         => 'Native-quality iOS and Android apps from one codebase, plus custom WordPress plugins and integrations.',
						'tags'                => 'Flutter, Plugin development, REST & GraphQL',
						'fallback_image_name' => 'code.jpg',
						'link'                => array( 'url' => '#contact' ),
					),
					array(
						'number'              => '04',
						'title'               => 'Technical SEO & performance',
						'description'         => 'Search-first architecture, schema and Core Web Vitals work that turns traffic into revenue.',
						'tags'                => 'Audits, Schema, Core Web Vitals, International SEO',
						'fallback_image_name' => 'seo.jpg',
						'link'                => array( 'url' => '#contact' ),
					),
				),
				'title_field' => '{{{ number }}} — {{{ title }}}',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$section_id = ! empty( $settings['section_id'] ) ? esc_attr( $settings['section_id'] ) : 'services';
		$title_tag  = ! empty( $settings['heading_tag'] ) ? esc_attr( $settings['heading_tag'] ) : 'h2';
		?>
		<section id="<?php echo $section_id; ?>" class="wrap aanur-services-section">
			<div class="g12 aanur-services-header-grid">
				<<?php echo $title_tag; ?> class="c7 aanur-section-heading">
					<?php echo esc_html( $settings['section_title'] ); ?>
				</<?php echo $title_tag; ?>>
				<p class="c5 aanur-services-subtext">
					<?php echo esc_html( $settings['section_subtitle'] ); ?>
				</p>
			</div>

			<?php if ( ! empty( $settings['services'] ) ) : ?>
			<div class="aanur-services-list-container">
				<?php
				foreach ( $settings['services'] as $item ) :
					$link_url = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '#contact';
					$img_url  = '';
					if ( ! empty( $item['image']['url'] ) ) {
						$img_url = esc_url( $item['image']['url'] );
					} elseif ( ! empty( $item['fallback_image_name'] ) ) {
						$img_url = AANUR_URI . '/assets/images/' . esc_attr( $item['fallback_image_name'] );
					}

					$tags = array();
					if ( ! empty( $item['tags'] ) ) {
						$tags = array_map( 'trim', explode( ',', $item['tags'] ) );
					}
					?>
					<a href="<?php echo $link_url; ?>" class="svc aanur-service-row">
						<span class="c1 hide-m aanur-service-num"><?php echo esc_html( $item['number'] ); ?></span>
						<div class="c6 aanur-service-info">
							<h3 class="svc-t aanur-service-title"><?php echo esc_html( $item['title'] ); ?></h3>
							<p class="aanur-service-desc"><?php echo esc_html( $item['description'] ); ?></p>
							<?php if ( ! empty( $tags ) ) : ?>
							<div style="display: flex; flex-wrap: wrap; gap: 6px; margin-top: 4px;">
								<?php foreach ( $tags as $tag_item ) : ?>
									<span class="tag"><?php echo esc_html( $tag_item ); ?></span>
								<?php endforeach; ?>
							</div>
							<?php endif; ?>
						</div>
						<div class="hide-m aanur-service-thumb" style="grid-column: 9 / span 4;">
							<img src="<?php echo $img_url; ?>" alt="<?php echo esc_attr( sprintf( __( '%s service preview by Aanur Studio', 'aanur' ), $item['title'] ) ); ?>" loading="lazy" decoding="async" width="600" height="300">
						</div>
					</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
