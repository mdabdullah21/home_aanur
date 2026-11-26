<?php
/**
 * Aanur Hero Widget
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_Hero_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-hero';
	}

	public function get_title() {
		return esc_html__( 'Aanur Hero', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-header';
	}

	public function get_categories() {
		return array( 'aanur' );
	}

	protected function register_controls() {
		// Content: Heading & Meta
		$this->start_controls_section(
			'section_hero_header',
			array(
				'label' => esc_html__( 'Heading & Meta', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading_text',
			array(
				'label'       => esc_html__( 'Main Heading (H1)', 'aanur' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => 'We design, build and grow digital products.',
				'placeholder' => esc_html__( 'Enter hero headline', 'aanur' ),
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => esc_html__( 'Heading HTML Tag', 'aanur' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'div'  => 'div',
				),
				'default' => 'h1',
			)
		);

		$meta_repeater = new Repeater();
		$meta_repeater->add_control(
			'meta_text',
			array(
				'label'   => esc_html__( 'Meta Line', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Product & engineering studio',
			)
		);

		$this->add_control(
			'meta_lines',
			array(
				'label'       => esc_html__( 'Meta Lines (Right Column)', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $meta_repeater->get_controls(),
				'default'     => array(
					array( 'meta_text' => 'Product & engineering studio' ),
					array( 'meta_text' => 'Working with teams in the US, UK, Canada, Australia, NZ, Switzerland & Korea' ),
				),
				'title_field' => '{{{ meta_text }}}',
			)
		);

		$this->end_controls_section();

		// Content: Intro & CTAs
		$this->start_controls_section(
			'section_hero_intro',
			array(
				'label' => esc_html__( 'Intro & Action Links', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'intro_text',
			array(
				'label'   => esc_html__( 'Intro Description', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'UI/UX, Flutter and WordPress engineering, and technical SEO, from one accountable team. For startups and scale-ups that want a long-term technical partner, not a chain of handoffs.',
			)
		);

		$this->add_control(
			'link_text',
			array(
				'label'   => esc_html__( 'Secondary Link Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'See selected work',
			)
		);

		$this->add_control(
			'link_url',
			array(
				'label'   => esc_html__( 'Secondary Link URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#work' ),
			)
		);

		$this->add_control(
			'btn_text',
			array(
				'label'   => esc_html__( 'Primary Button Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Book a discovery call',
			)
		);

		$this->add_control(
			'btn_url',
			array(
				'label'   => esc_html__( 'Primary Button URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#contact' ),
			)
		);

		$this->end_controls_section();

		// Content: Video Media
		$this->start_controls_section(
			'section_hero_video',
			array(
				'label' => esc_html__( 'Hero Video Showcase', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_video',
			array(
				'label'     => esc_html__( 'Display Video Section', 'aanur' ),
				'type'      => Controls_Manager::SWITCHER,
				'default'   => 'yes',
			)
		);

		$this->add_control(
			'video_url',
			array(
				'label'       => esc_html__( 'Video File URL', 'aanur' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'description' => esc_html__( 'Leave empty to use bundled demo video (media/hero.mp4).', 'aanur' ),
			)
		);

		$this->add_control(
			'poster_image',
			array(
				'label'   => esc_html__( 'Poster Image', 'aanur' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);

		$this->add_control(
			'video_badge',
			array(
				'label'   => esc_html__( 'Floating Badge Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Fieldnote · Marketing site · Webflow',
			)
		);

		$this->end_controls_section();

		// Style: Typography & Colors
		$this->start_controls_section(
			'section_hero_style',
			array(
				'label' => esc_html__( 'Style & Typography', 'aanur' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => esc_html__( 'Heading Color', 'aanur' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#F4F3EF',
				'selectors' => array(
					'{{WRAPPER}} .aanur-hero-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'desc_color',
			array(
				'label'     => esc_html__( 'Description Color', 'aanur' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#B9BDC7',
				'selectors' => array(
					'{{WRAPPER}} .aanur-hero-desc' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'hero_min_height',
			array(
				'label'      => esc_html__( 'Section Minimum Height', 'aanur' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'vh', 'px', 'em' ),
				'range'      => array(
					'vh' => array( 'min' => 40, 'max' => 100 ),
					'px' => array( 'min' => 400, 'max' => 1200 ),
				),
				'default'    => array(
					'unit' => 'vh',
					'size' => 100,
				),
				'selectors'  => array(
					'{{WRAPPER}} .aanur-hero-section' => 'min-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$heading_tag = ! empty( $settings['heading_tag'] ) ? esc_attr( $settings['heading_tag'] ) : 'h1';
		$heading_text = ! empty( $settings['heading_text'] ) ? esc_html( $settings['heading_text'] ) : '';
		$intro_text = ! empty( $settings['intro_text'] ) ? esc_html( $settings['intro_text'] ) : '';

		$sec_url = ! empty( $settings['link_url']['url'] ) ? esc_url( $settings['link_url']['url'] ) : '#work';
		$pri_url = ! empty( $settings['btn_url']['url'] ) ? esc_url( $settings['btn_url']['url'] ) : '#contact';

		// Video defaults
		$default_video = AANUR_URI . '/assets/media/hero.mp4';
		$default_poster = AANUR_URI . '/assets/images/hero_poster.jpg';

		$video_src = ! empty( $settings['video_url'] ) ? esc_url( $settings['video_url'] ) : $default_video;
		$poster_src = ! empty( $settings['poster_image']['url'] ) ? esc_url( $settings['poster_image']['url'] ) : $default_poster;
		?>
		<section id="top" class="wrap aanur-hero-section">
			<div class="g12" style="align-items: end">
				<<?php echo $heading_tag; ?> class="c9 aanur-hero-title">
					<?php echo $heading_text; ?>
				</<?php echo $heading_tag; ?>>

				<?php if ( ! empty( $settings['meta_lines'] ) ) : ?>
				<div class="c3 aanur-hero-meta">
					<?php foreach ( $settings['meta_lines'] as $line ) : ?>
						<span><?php echo esc_html( $line['meta_text'] ); ?></span>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>

			<div class="g12 aanur-hero-sub-grid">
				<p class="c6 aanur-hero-desc">
					<?php echo $intro_text; ?>
				</p>
				<div class="c6 aanur-hero-actions">
					<?php if ( ! empty( $settings['link_text'] ) ) : ?>
					<a href="<?php echo $sec_url; ?>" class="link">
						<?php echo esc_html( $settings['link_text'] ); ?>
					</a>
					<?php endif; ?>

					<?php if ( ! empty( $settings['btn_text'] ) ) : ?>
					<a href="<?php echo $pri_url; ?>" class="btn">
						<?php echo esc_html( $settings['btn_text'] ); ?> <span aria-hidden="true">&rarr;</span>
					</a>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<?php if ( 'yes' === $settings['show_video'] ) : ?>
		<section aria-label="<?php esc_attr_e( 'Studio reel', 'aanur' ); ?>" class="wrap aanur-video-section">
			<div class="aanur-video-container">
				<video
					class="aanur-lazy-video"
					data-src="<?php echo $video_src; ?>"
					poster="<?php echo $poster_src; ?>"
					muted
					loop
					playsinline
					preload="none"
					width="1280"
					height="720"
					aria-label="<?php esc_attr_e( 'Scrolling preview of a website built by Aanur', 'aanur' ); ?>"
				></video>
				<?php if ( ! empty( $settings['video_badge'] ) ) : ?>
				<p class="aanur-video-badge">
					<?php echo esc_html( $settings['video_badge'] ); ?>
				</p>
				<?php endif; ?>
			</div>
		</section>
		<?php endif; ?>
		<?php
	}
}
