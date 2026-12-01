<?php
/**
 * Aanur Studio Statement & Stats Widget (Dark Section inside Light Homepage)
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_Statement_Stats_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-statement-stats';
	}

	public function get_title() {
		return esc_html__( 'Aanur Statement & Stats', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-editor-quote';
	}

	public function get_categories() {
		return array( 'aanur' );
	}

	protected function register_controls() {
		// Manifesto Statement
		$this->start_controls_section(
			'section_statement',
			array(
				'label' => esc_html__( 'Manifesto Statement', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => esc_html__( 'Section ID (Anchor)', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'studio',
			)
		);

		$this->add_control(
			'label_text',
			array(
				'label'   => esc_html__( 'Top Eyebrow Label', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'THE STUDIO',
			)
		);

		$this->add_control(
			'statement_lead',
			array(
				'label'   => esc_html__( 'Statement Opening', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Most growing companies juggle a designer, a dev shop and an SEO agency, and lose time at every handoff.',
			)
		);

		$this->add_control(
			'statement_highlight',
			array(
				'label'   => esc_html__( 'Highlighted Phrase (Bold White)', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Aanur owns the whole product',
			)
		);

		$this->add_control(
			'statement_text',
			array(
				'label'   => esc_html__( 'Statement Closing', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => ', so what we design is what we ship, and what we ship gets found.',
			)
		);

		$this->end_controls_section();

		// Founder Info
		$this->start_controls_section(
			'section_founder',
			array(
				'label' => esc_html__( 'Founder Details', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'founder_photo',
			array(
				'label'       => esc_html__( 'Founder Photo (Optional)', 'aanur' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => array( 'url' => '' ),
				'description' => esc_html__( 'Upload a photo to show instead of initials.', 'aanur' ),
			)
		);

		$this->add_control(
			'founder_initials',
			array(
				'label'   => esc_html__( 'Initials Avatar (Fallback)', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'KI',
			)
		);

		$this->add_control(
			'founder_name',
			array(
				'label'   => esc_html__( 'Founder Name', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Md. Khairul Islam',
			)
		);

		$this->add_control(
			'founder_title',
			array(
				'label'   => esc_html__( 'Founder Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Founder & Product Lead →',
			)
		);

		$this->add_control(
			'founder_link',
			array(
				'label'   => esc_html__( 'About / Studio Link', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '/about/' ),
			)
		);

		$this->end_controls_section();

		// Stats Repeater
		$this->start_controls_section(
			'section_stats',
			array(
				'label' => esc_html__( 'Stats Row', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'stat_value',
			array(
				'label'   => esc_html__( 'Stat Number / Metric', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '4',
			)
		);

		$repeater->add_control(
			'stat_label',
			array(
				'label'   => esc_html__( 'Stat Label', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Disciplines, one team',
			)
		);

		$this->add_control(
			'stats',
			array(
				'label'       => esc_html__( 'Key Metrics', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'stat_value' => '4',
						'stat_label' => 'Disciplines, one team',
					),
					array(
						'stat_value' => '7',
						'stat_label' => 'Markets served',
					),
					array(
						'stat_value' => '1',
						'stat_label' => 'Product lead you talk to',
					),
					array(
						'stat_value' => 'Weekly',
						'stat_label' => 'Demos, every project',
					),
				),
				'title_field' => '{{{ stat_value }}} — {{{ stat_label }}}',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings   = $this->get_settings_for_display();
		$section_id = ! empty( $settings['section_id'] ) ? esc_attr( $settings['section_id'] ) : 'studio';
		$about_url  = ! empty( $settings['founder_link']['url'] ) ? $settings['founder_link']['url'] : '/about/';
		if ( str_starts_with( $about_url, '/' ) && ! str_starts_with( $about_url, '//' ) ) {
			$about_url = function_exists( 'aanur_section_url' ) && '/about/' === $about_url ? aanur_section_url( 'about', '#studio' ) : home_url( $about_url );
		}
		?>
		<section id="<?php echo $section_id; ?>" style="background: #0B0D12; color: #F4F3EF; margin-top: clamp(72px, 10vw, 140px); padding: clamp(64px, 8vw, 120px) 0;">
			<div class="wrap">
				<?php if ( ! empty( $settings['label_text'] ) ) : ?>
				<div style="font-size: 14px; letter-spacing: 0.12em; font-weight: 600; color: #AEB7C8; margin-bottom: 24px;">
					<a href="<?php echo esc_url( $about_url ); ?>" class="aanur-light-inline-link" style="color: inherit; text-decoration: none;">
						<?php echo esc_html( $settings['label_text'] ); ?>
					</a>
				</div>
				<?php endif; ?>

				<p class="d" style="margin: 0; font-size: clamp(28px, 3.4vw, 46px); line-height: 1.15; font-weight: 500; max-width: 980px; color: #F4F3EF;">
					<?php if ( ! empty( $settings['statement_lead'] ) ) : ?>
						<?php echo esc_html( $settings['statement_lead'] ); ?>
					<?php endif; ?>
					<?php if ( ! empty( $settings['statement_highlight'] ) ) : ?>
						<span style="font-weight: 700; color: #FFFFFF;"><?php echo esc_html( $settings['statement_highlight'] ); ?></span><?php endif; ?><?php echo esc_html( $settings['statement_text'] ); ?>
				</p>

				<div style="display: flex; gap: 48px; align-items: center; margin-top: 64px; flex-wrap: wrap;">
					<a href="<?php echo esc_url( $about_url ); ?>" style="display: flex; gap: 14px; align-items: center; flex: 1 1 260px; min-height: 44px; text-decoration: none; color: inherit;">
						<?php if ( ! empty( $settings['founder_photo']['url'] ) ) : ?>
							<img src="<?php echo esc_url( $settings['founder_photo']['url'] ); ?>" alt="<?php echo esc_attr( $settings['founder_name'] ); ?>" style="width: 52px; height: 52px; border-radius: 50%; object-fit: cover; flex-shrink: 0;" width="52" height="52">
						<?php else : ?>
							<div style="width: 52px; height: 52px; border-radius: 50%; background: #F4F3EF; color: #0B0D12; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px; flex-shrink: 0;">
								<?php echo esc_html( $settings['founder_initials'] ); ?>
							</div>
						<?php endif; ?>
						<div>
							<div style="font-weight: 600; font-size: 16px; color: #FFFFFF;"><?php echo esc_html( $settings['founder_name'] ); ?></div>
							<div style="font-size: 14px; color: #AEB7C8;"><?php echo esc_html( $settings['founder_title'] ); ?></div>
						</div>
					</a>

					<?php if ( ! empty( $settings['stats'] ) ) : ?>
					<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 32px; flex: 3 1 600px;">
						<?php foreach ( $settings['stats'] as $item ) : ?>
							<div>
								<div class="d" style="font-size: 44px; font-weight: 700; color: #FFFFFF;"><?php echo esc_html( $item['stat_value'] ); ?></div>
								<div style="font-size: 14px; color: #AEB7C8; margin-top: 4px;"><?php echo esc_html( $item['stat_label'] ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
