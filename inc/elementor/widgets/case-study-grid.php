<?php
/**
 * Aanur Case Study Grid Widget
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_Case_Study_Grid_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-case-study-grid';
	}

	public function get_title() {
		return esc_html__( 'Aanur Case Study Grid', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return array( 'aanur' );
	}

	protected function register_controls() {
		// Section Header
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
				'default' => 'work',
			)
		);

		$this->add_control(
			'section_title',
			array(
				'label'   => esc_html__( 'Section Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Selected work',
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
					'h1' => 'H1',
				),
				'default' => 'h2',
			)
		);

		$this->add_control(
			'all_link_text',
			array(
				'label'   => esc_html__( 'Archive Link Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'All case studies',
			)
		);

		$this->add_control(
			'all_link_url',
			array(
				'label'   => esc_html__( 'Archive Link URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#work' ),
			)
		);

		$this->end_controls_section();

		// Case Studies Repeater
		$this->start_controls_section(
			'section_cases',
			array(
				'label' => esc_html__( 'Case Studies', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Project Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Ledgerly',
			)
		);

		$repeater->add_control(
			'subtitle',
			array(
				'label'   => esc_html__( 'Subtitle / Scope', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Finance dashboard for a fintech startup',
			)
		);

		$repeater->add_control(
			'tags',
			array(
				'label'       => esc_html__( 'Tags (Comma-separated)', 'aanur' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Product design, Design system',
				'description' => esc_html__( 'Separate multiple tags with a comma', 'aanur' ),
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Featured Image', 'aanur' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);

		$repeater->add_control(
			'fallback_image_name',
			array(
				'label'       => esc_html__( 'Demo Image Filename', 'aanur' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'dash_light.jpg',
				'description' => esc_html__( 'Used if no media image is selected.', 'aanur' ),
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Case Study Link', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#work' ),
			)
		);

		$repeater->add_control(
			'col_span',
			array(
				'label'   => esc_html__( 'Grid Column Span', 'aanur' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'c5'  => 'Span 5 (approx 42%)',
					'c7'  => 'Span 7 (approx 58%)',
					'c12' => 'Span 12 (Full width)',
					'c6'  => 'Span 6 (Half width)',
				),
				'default' => 'c7',
			)
		);

		$repeater->add_control(
			'card_height',
			array(
				'label'   => esc_html__( 'Card Height', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '560px',
			)
		);

		$repeater->add_control(
			'bg_color',
			array(
				'label'   => esc_html__( 'Image Container Background', 'aanur' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#E8E3D9',
			)
		);

		$this->add_control(
			'case_studies',
			array(
				'label'       => esc_html__( 'Projects List', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'title'               => 'Ledgerly',
						'subtitle'            => 'Finance dashboard for a fintech startup',
						'tags'                => 'Product design, Design system',
						'fallback_image_name' => 'dash_light.jpg',
						'col_span'            => 'c7',
						'card_height'         => '560px',
						'bg_color'            => '#E8E3D9',
					),
					array(
						'title'               => 'Pulse',
						'subtitle'            => 'Fitness coaching app for iOS and Android',
						'tags'                => 'Flutter, UI/UX',
						'fallback_image_name' => 'mobile.jpg',
						'col_span'            => 'c5',
						'card_height'         => '560px',
						'bg_color'            => '#DCE4EE',
					),
					array(
						'title'               => 'Orbit',
						'subtitle'            => 'Product analytics platform',
						'tags'                => 'UI/UX, Web app',
						'fallback_image_name' => 'dash_dark.jpg',
						'col_span'            => 'c5',
						'card_height'         => '460px',
						'bg_color'            => '#0E2A23',
					),
					array(
						'title'               => 'Fieldnote',
						'subtitle'            => 'Marketing site and CMS for a research tool',
						'tags'                => 'Webflow, SEO',
						'fallback_image_name' => 'web.jpg',
						'col_span'            => 'c7',
						'card_height'         => '460px',
						'bg_color'            => '#1B1D22',
					),
					array(
						'title'               => 'Search growth programme',
						'subtitle'            => 'Technical SEO and Core Web Vitals across 3 markets',
						'tags'                => 'Technical SEO, Content architecture',
						'fallback_image_name' => 'seo.jpg',
						'col_span'            => 'c12',
						'card_height'         => '520px',
						'bg_color'            => '#E6E9EF',
					),
				),
				'title_field' => '{{{ title }}} ({{{ col_span }}})',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$section_id  = ! empty( $settings['section_id'] ) ? esc_attr( $settings['section_id'] ) : 'work';
		$title_tag   = ! empty( $settings['heading_tag'] ) ? esc_attr( $settings['heading_tag'] ) : 'h2';
		$all_url     = ! empty( $settings['all_link_url']['url'] ) ? esc_url( $settings['all_link_url']['url'] ) : '#work';
		?>
		<section id="<?php echo $section_id; ?>" class="wrap aanur-case-study-section">
			<div class="aanur-section-header-flex">
				<<?php echo $title_tag; ?> class="aanur-section-heading">
					<?php echo esc_html( $settings['section_title'] ); ?>
				</<?php echo $title_tag; ?>>

				<?php if ( ! empty( $settings['all_link_text'] ) ) : ?>
				<a href="<?php echo $all_url; ?>" class="link">
					<?php echo esc_html( $settings['all_link_text'] ); ?>
				</a>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $settings['case_studies'] ) ) : ?>
			<div class="g12 aanur-case-study-grid">
				<?php
				foreach ( $settings['case_studies'] as $item ) :
					$col_span = ! empty( $item['col_span'] ) ? esc_attr( $item['col_span'] ) : 'c7';
					$height   = ! empty( $item['card_height'] ) ? esc_attr( $item['card_height'] ) : '560px';
					$bg_color = ! empty( $item['bg_color'] ) ? esc_attr( $item['bg_color'] ) : '#E8E3D9';
					$card_url = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '#work';

					// Image resolution: media library upload or fallback
					$img_url = '';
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
					<article class="<?php echo $col_span; ?> aanur-case-card">
						<a href="<?php echo $card_url; ?>" class="wimg aanur-case-thumb" style="height: <?php echo $height; ?>; background: <?php echo $bg_color; ?>">
							<img src="<?php echo $img_url; ?>" alt="<?php echo esc_attr( $item['title'] . ': ' . $item['subtitle'] ); ?>" loading="lazy" width="1200" height="800">
						</a>
						<div class="aanur-case-meta-row">
							<div class="aanur-case-titles">
								<h3 class="aanur-case-title"><?php echo esc_html( $item['title'] ); ?></h3>
								<p class="aanur-case-desc"><?php echo esc_html( $item['subtitle'] ); ?></p>
							</div>
							<?php if ( ! empty( $tags ) ) : ?>
							<div class="aanur-case-tags">
								<?php foreach ( $tags as $tag_item ) : ?>
									<span class="tag"><?php echo esc_html( $tag_item ); ?></span>
								<?php endforeach; ?>
							</div>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
