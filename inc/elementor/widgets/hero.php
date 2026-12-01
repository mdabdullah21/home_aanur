<?php
/**
 * Aanur Hero Widget (Light Homepage & Elementor Editable)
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
					'h1'  => 'H1',
					'h2'  => 'H2',
					'h3'  => 'H3',
					'div' => 'div',
				),
				'default' => 'h1',
			)
		);

		$this->add_control(
			'studio_badge',
			array(
				'label'   => esc_html__( 'Studio Badge Label', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Product & engineering studio',
			)
		);

		$meta_repeater = new Repeater();
		$meta_repeater->add_control(
			'meta_text',
			array(
				'label'   => esc_html__( 'Meta Line', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Working with teams in the US, UK, Canada, Australia, NZ, Switzerland & Korea',
			)
		);

		$this->add_control(
			'meta_lines',
			array(
				'label'       => esc_html__( 'Locations / Meta Text', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $meta_repeater->get_controls(),
				'default'     => array(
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
				'label'   => esc_html__( 'Secondary Button Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'See selected work',
			)
		);

		$this->add_control(
			'link_url',
			array(
				'label'   => esc_html__( 'Secondary Button URL', 'aanur' ),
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
				'default' => array( 'url' => '/contact/' ),
			)
		);

		$this->end_controls_section();

		// Content: Showcase Browser Card
		$this->start_controls_section(
			'section_hero_showcase',
			array(
				'label' => esc_html__( 'Hero Showcase Card', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_video',
			array(
				'label'   => esc_html__( 'Display Showcase Card', 'aanur' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'showcase_domain',
			array(
				'label'   => esc_html__( 'Browser Domain Label', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Client Case Study · fieldnote.so',
			)
		);

		$this->add_control(
			'video_badge',
			array(
				'label'   => esc_html__( 'Showcase Tagline', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Featured Client Build · Webflow & SEO',
			)
		);

		$this->add_control(
			'showcase_headline',
			array(
				'label'   => esc_html__( 'Showcase Card Headline', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Research notes your whole team can trust.',
			)
		);

		$this->add_control(
			'showcase_btn_text',
			array(
				'label'   => esc_html__( 'Showcase Card Button Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Explore client case studies →',
			)
		);

		$this->add_control(
			'showcase_btn_url',
			array(
				'label'   => esc_html__( 'Showcase Card Button URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#work' ),
			)
		);

		$this->add_control(
			'poster_image',
			array(
				'label'       => esc_html__( 'Custom Showcase Image (Optional)', 'aanur' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => array( 'url' => '' ),
				'description' => esc_html__( 'Upload an image to replace the UI mockup graphic inside the browser showcase card.', 'aanur' ),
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
				'default'   => '#0B0D12',
				'selectors' => array(
					'{{WRAPPER}} .aanur-light-hero-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'desc_color',
			array(
				'label'     => esc_html__( 'Description Color', 'aanur' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#3A3F4B',
				'selectors' => array(
					'{{WRAPPER}} .aanur-hero-intro-copy' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$heading_tag  = ! empty( $settings['heading_tag'] ) ? esc_attr( $settings['heading_tag'] ) : 'h1';
		$heading_text = ! empty( $settings['heading_text'] ) ? $settings['heading_text'] : 'We design, build and grow digital products.';
		$heading_clean = rtrim( $heading_text, '.' );
		$has_dot      = substr( trim( $heading_text ), -1 ) === '.';

		$sec_url      = ! empty( $settings['link_url']['url'] ) ? $settings['link_url']['url'] : '#work';
		$pri_url      = ! empty( $settings['btn_url']['url'] ) ? $settings['btn_url']['url'] : '/contact/';
		$showcase_url = ! empty( $settings['showcase_btn_url']['url'] ) ? $settings['showcase_btn_url']['url'] : '#work';

		if ( '#work' === $sec_url && function_exists( 'aanur_section_url' ) ) {
			$sec_url = aanur_section_url( 'work', '#work' );
		}
		if ( '/contact/' === $pri_url && function_exists( 'aanur_section_url' ) ) {
			$pri_url = aanur_section_url( 'contact', '#contact' );
		}
		if ( '#work' === $showcase_url && function_exists( 'aanur_section_url' ) ) {
			$showcase_url = aanur_section_url( 'work', '#work' );
		}
		?>
		<section id="top" class="wrap aanur-light-hero">
			<div style="display: flex; gap: 48px; align-items: flex-end; flex-wrap: wrap;">
				<<?php echo $heading_tag; ?> class="d aanur-light-hero-title">
					<?php echo esc_html( $heading_clean ); ?><?php if ( $has_dot ) : ?><span style="color: var(--aanur-light-accent-text, #C2410C);">.</span><?php endif; ?>
				</<?php echo $heading_tag; ?>>

				<div style="flex: 1 1 240px; font-size: 14px; line-height: 1.6; color: #4A4F5C;">
					<?php if ( ! empty( $settings['studio_badge'] ) ) : ?>
					<div style="display: flex; align-items: center; gap: 8px; color: #0B0D12; margin-bottom: 8px; font-weight: 500;">
						<span style="width: 8px; height: 8px; border-radius: 50%; background: #E8461A; display: inline-block;"></span>
						<?php echo esc_html( $settings['studio_badge'] ); ?>
					</div>
					<?php endif; ?>
					<?php
					if ( ! empty( $settings['meta_lines'] ) ) {
						$lines_out = array();
						foreach ( $settings['meta_lines'] as $line ) {
							if ( ! empty( $line['meta_text'] ) && $line['meta_text'] !== $settings['studio_badge'] ) {
								$lines_out[] = esc_html( $line['meta_text'] );
							}
						}
						echo implode( '<br>', $lines_out );
					}
					?>
				</div>
			</div>

			<div style="display: flex; gap: 32px; align-items: center; justify-content: space-between; margin-top: 48px; flex-wrap: wrap;">
				<p class="aanur-hero-intro-copy" style="margin: 0; max-width: 560px; font-size: 19px; line-height: 1.6; color: #3A3F4B;">
					<?php echo esc_html( $settings['intro_text'] ); ?>
				</p>
				<div style="display: flex; gap: 12px; flex-wrap: wrap;">
					<?php if ( ! empty( $settings['link_text'] ) ) : ?>
					<a href="<?php echo esc_url( $sec_url ); ?>" style="border: 1px solid #D3D1CA; font-weight: 600; font-size: 15px; padding: 12px 24px; min-height: 44px; border-radius: 999px; color: #0B0D12; background: transparent; display: inline-flex; align-items: center;">
						<?php echo esc_html( $settings['link_text'] ); ?>
					</a>
					<?php endif; ?>
					<?php if ( ! empty( $settings['btn_text'] ) ) : ?>
					<a href="<?php echo esc_url( $pri_url ); ?>" style="background: #E8461A; color: #0B0D12; font-weight: 600; font-size: 15px; padding: 12px 24px; min-height: 44px; border-radius: 999px; display: inline-flex; align-items: center;">
						<?php echo esc_html( $settings['btn_text'] ); ?> &rarr;
					</a>
					<?php endif; ?>
					<?php
					if ( function_exists( 'aanur_whatsapp_quick_pill' ) ) {
						aanur_whatsapp_quick_pill( __( 'Quick Chat · WhatsApp', 'aanur' ), '', 'light' );
					}
					?>
				</div>
			</div>
		</section>

		<?php if ( 'yes' === $settings['show_video'] ) : ?>
		<section class="wrap" aria-label="<?php esc_attr_e( 'Showreel', 'aanur' ); ?>">
			<div class="aanur-light-showreel-card">
				<div style="background: #0B0D12; border-radius: 14px 14px 0 0; color: #F4F3EF; overflow: hidden;">
					<div style="display: flex; gap: 6px; align-items: center; padding: 12px 16px; background: #262A35; flex-wrap: wrap;">
						<span style="width: 10px; height: 10px; border-radius: 50%; background: #C9C7C0;"></span>
						<span style="width: 10px; height: 10px; border-radius: 50%; background: #C9C7C0;"></span>
						<span style="width: 10px; height: 10px; border-radius: 50%; background: #C9C7C0;"></span>
						<?php if ( ! empty( $settings['showcase_domain'] ) ) : ?>
						<span style="margin-left: 12px; font-size: 14px; color: #AEB7C8; background: #0B0D12; padding: 4px 14px; border-radius: 6px;">
							<?php echo esc_html( $settings['showcase_domain'] ); ?>
						</span>
						<?php endif; ?>
						<?php if ( ! empty( $settings['video_badge'] ) ) : ?>
						<span style="margin-left: auto; font-size: 14px; color: #AEB7C8;">
							<?php echo esc_html( $settings['video_badge'] ); ?>
						</span>
						<?php endif; ?>
					</div>

					<div style="display: flex; gap: 40px; padding: 48px 56px 40px; flex-wrap: wrap; align-items: center;">
						<div style="flex: 1 1 360px;">
							<div class="d" style="font-size: clamp(32px, 4vw, 48px); font-weight: 700; line-height: 1.05;">
								<?php echo esc_html( $settings['showcase_headline'] ); ?>
							</div>
							<?php if ( ! empty( $settings['showcase_btn_text'] ) ) : ?>
							<a href="<?php echo esc_url( $showcase_url ); ?>" style="margin-top: 24px; display: inline-flex; align-items: center; min-height: 44px; background: #F4F3EF; color: #0B0D12; font-size: 14px; font-weight: 600; padding: 10px 20px; border-radius: 999px; text-decoration: none;">
								<?php echo esc_html( $settings['showcase_btn_text'] ); ?>
							</a>
							<?php endif; ?>
						</div>
						<div style="flex: 1 1 360px;">
							<?php if ( ! empty( $settings['poster_image']['url'] ) ) : ?>
								<img src="<?php echo esc_url( $settings['poster_image']['url'] ); ?>" alt="<?php echo esc_attr( $settings['showcase_headline'] ); ?>" style="width: 100%; height: auto; border-radius: 12px; display: block;" width="600" height="360">
							<?php else : ?>
								<div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px;">
									<div style="background: #FFE9DF; border-radius: 10px; height: 120px;"></div>
									<div style="background: #E3E8F2; border-radius: 10px; height: 120px;"></div>
									<div style="background: #E5EDE3; border-radius: 10px; height: 120px;"></div>
									<div style="grid-column: span 3; background: #12151C; border: 1px solid #262A35; border-radius: 10px; height: 96px; padding: 16px; display: flex; flex-direction: column; gap: 10px;">
										<div style="height: 8px; width: 60%; background: #262A35; border-radius: 4px;"></div>
										<div style="height: 8px; width: 85%; background: #262A35; border-radius: 4px;"></div>
										<div style="height: 8px; width: 40%; background: #E8461A; border-radius: 4px;"></div>
									</div>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php endif; ?>
		<?php
	}
}
