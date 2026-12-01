<?php
/**
 * Aanur Services List Widget (Light Homepage & Cursor Preview Editable)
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
				'default' => 'Take one discipline or all four. Every project ships accessible, fast and search-ready.',
			)
		);

		$this->add_control(
			'all_link_text',
			array(
				'label'   => esc_html__( 'All Services Link Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'View all services →',
			)
		);

		$this->add_control(
			'all_link_url',
			array(
				'label'   => esc_html__( 'All Services Link URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '/services/' ),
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
				'label'   => esc_html__( 'Hover Preview Image', 'aanur' ),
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
				'label'   => esc_html__( 'Service Page URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '/services/ui-ux-design/' ),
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
						'link'                => array( 'url' => '/services/ui-ux-design/' ),
					),
					array(
						'number'              => '02',
						'title'               => 'Websites on WordPress & Webflow',
						'description'         => 'Fast, editable marketing sites and custom WordPress themes, built to convert.',
						'tags'                => 'Custom themes, Webflow CMS, Headless, Migrations',
						'fallback_image_name' => 'web.jpg',
						'link'                => array( 'url' => '/services/wordpress-development/' ),
					),
					array(
						'number'              => '03',
						'title'               => 'Flutter apps & plugins',
						'description'         => 'Native-quality iOS and Android apps from one codebase, plus custom WordPress plugins and integrations.',
						'tags'                => 'Flutter, Plugin development, REST & GraphQL',
						'fallback_image_name' => 'mobile.jpg',
						'link'                => array( 'url' => '/services/flutter-app-development/' ),
					),
					array(
						'number'              => '04',
						'title'               => 'Technical SEO & performance',
						'description'         => 'Search-first architecture, schema and Core Web Vitals work that turns traffic into revenue.',
						'tags'                => 'Audits, Schema, Core Web Vitals, International SEO',
						'fallback_image_name' => 'seo.jpg',
						'link'                => array( 'url' => '/services/technical-seo/' ),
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
		$all_url    = ! empty( $settings['all_link_url']['url'] ) ? $settings['all_link_url']['url'] : '/services/';
		if ( str_starts_with( $all_url, '/' ) && ! str_starts_with( $all_url, '//' ) ) {
			$all_url = home_url( $all_url );
		}
		?>
		<section id="<?php echo $section_id; ?>" class="wrap aanur-light-section">
			<div style="display: flex; justify-content: space-between; gap: 32px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 48px;">
				<div>
					<<?php echo $title_tag; ?> class="d" style="margin: 0; font-size: clamp(40px, 5vw, 64px); font-weight: 700; line-height: 1; color: #0B0D12;">
						<?php echo esc_html( $settings['section_title'] ); ?>
					</<?php echo $title_tag; ?>>
				</div>
				<div style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px;">
					<p style="margin: 0; max-width: 380px; color: #4A4F5C; font-size: 16px; line-height: 1.6;">
						<?php echo esc_html( $settings['section_subtitle'] ); ?>
					</p>
					<?php if ( ! empty( $settings['all_link_text'] ) ) : ?>
					<a href="<?php echo esc_url( $all_url ); ?>" class="aanur-light-inline-link" style="font-size: 15px; font-weight: 600; border-bottom: 2px solid #D94312; color: #0B0D12; text-decoration: none;">
						<?php echo esc_html( $settings['all_link_text'] ); ?>
					</a>
					<?php endif; ?>
				</div>
			</div>

			<div id="aanur-service-cursor-preview" class="aanur-service-cursor-preview" aria-hidden="true">
				<img src="<?php echo esc_url( AANUR_URI . '/assets/images/ds.jpg' ); ?>" alt="<?php esc_attr_e( 'Product & UI/UX design preview by Aanur Studio', 'aanur' ); ?>" id="aanur-service-cursor-img" class="aanur-service-cursor-img" loading="lazy" width="320" height="210">
			</div>

			<?php if ( ! empty( $settings['services'] ) ) : ?>
			<div class="aanur-services-list">
				<?php
				foreach ( $settings['services'] as $item ) :
					$link_url = ! empty( $item['link']['url'] ) ? $item['link']['url'] : '/services/';
					if ( str_starts_with( $link_url, '/' ) && ! str_starts_with( $link_url, '//' ) ) {
						$link_url = home_url( $link_url );
					}
					$img_url = '';
					if ( ! empty( $item['image']['url'] ) ) {
						$img_url = $item['image']['url'];
					} elseif ( ! empty( $item['fallback_image_name'] ) ) {
						$img_url = AANUR_URI . '/assets/images/' . esc_attr( $item['fallback_image_name'] );
					}

					$tags = array();
					if ( ! empty( $item['tags'] ) ) {
						$tags = array_map( 'trim', explode( ',', $item['tags'] ) );
					}
					?>
					<div class="aanur-service-row" data-service-img="<?php echo esc_url( $img_url ); ?>" data-service-title="<?php echo esc_attr( $item['title'] ); ?>">
						<a href="<?php echo esc_url( $link_url ); ?>" class="aanur-service-row-link-overlay" aria-label="<?php echo esc_attr( $item['title'] ); ?>">
							<?php echo esc_html( $item['title'] ); ?>
						</a>

						<div class="aanur-service-num">
							<?php echo esc_html( $item['number'] ); ?>
						</div>
						<div style="flex: 2 1 380px;">
							<h3 class="d aanur-service-title">
								<a href="<?php echo esc_url( $link_url ); ?>" style="color: inherit; text-decoration: none;">
									<?php echo esc_html( $item['title'] ); ?>
								</a>
								<span class="aanur-service-arrow" aria-hidden="true">↗</span>
							</h3>
							<p style="margin: 10px 0 0; color: #4A4F5C; font-size: 16px; line-height: 1.6; max-width: 520px;">
								<?php echo esc_html( $item['description'] ); ?>
							</p>

							<?php if ( $img_url ) : ?>
							<div class="aanur-service-mobile-thumb">
								<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" width="600" height="360">
							</div>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $tags ) ) : ?>
						<div style="flex: 1 1 280px; display: flex; gap: 8px; flex-wrap: wrap; position: relative; z-index: 1;">
							<?php foreach ( $tags as $tag_item ) : ?>
								<span class="tag"><?php echo esc_html( $tag_item ); ?></span>
							<?php endforeach; ?>
						</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
