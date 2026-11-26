<?php
/**
 * Aanur Process Steps Widget
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_Process_Steps_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-process-steps';
	}

	public function get_title() {
		return esc_html__( 'Aanur Process Steps', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-time-line';
	}

	public function get_categories() {
		return array( 'aanur' );
	}

	protected function register_controls() {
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
				'default' => 'process',
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'How we work',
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
			'subtitle',
			array(
				'label'   => esc_html__( 'Subtext', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Weekly demos, a shared roadmap and one product lead you talk to directly.',
			)
		);

		$this->end_controls_section();

		// Steps Repeater
		$this->start_controls_section(
			'section_steps',
			array(
				'label' => esc_html__( 'Steps', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'step_label',
			array(
				'label'   => esc_html__( 'Step Label', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Step 1',
			)
		);

		$repeater->add_control(
			'duration',
			array(
				'label'   => esc_html__( 'Estimated Duration', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '1–2 weeks',
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Stage Name', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Discover',
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Description', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Workshops, research and a technical audit. You get a scoped roadmap with clear success metrics.',
			)
		);

		$this->add_control(
			'steps',
			array(
				'label'       => esc_html__( 'Process Steps', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'step_label'  => 'Step 1',
						'duration'    => '1–2 weeks',
						'title'       => 'Discover',
						'description' => 'Workshops, research and a technical audit. You get a scoped roadmap with clear success metrics.',
					),
					array(
						'step_label'  => 'Step 2',
						'duration'    => '2–4 weeks',
						'title'       => 'Design',
						'description' => 'Wireframes, a design system and clickable prototypes, tested before development starts.',
					),
					array(
						'step_label'  => 'Step 3',
						'duration'    => 'Sprints',
						'title'       => 'Build',
						'description' => 'Flutter, WordPress or Webflow builds with weekly demos, QA and performance checks.',
					),
					array(
						'step_label'  => 'Step 4',
						'duration'    => 'Ongoing',
						'title'       => 'Grow',
						'description' => 'Technical SEO, analytics and iteration, with a monthly report tied to revenue.',
					),
				),
				'title_field' => '{{{ step_label }}} — {{{ title }}}',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings   = $this->get_settings_for_display();
		$section_id = ! empty( $settings['section_id'] ) ? esc_attr( $settings['section_id'] ) : 'process';
		$title_tag  = ! empty( $settings['heading_tag'] ) ? esc_attr( $settings['heading_tag'] ) : 'h2';
		?>
		<section id="<?php echo $section_id; ?>" class="aanur-process-section">
			<div class="wrap aanur-process-wrap">
				<div class="g12 aanur-process-header-grid">
					<<?php echo $title_tag; ?> class="c7 aanur-section-heading">
						<?php echo esc_html( $settings['title'] ); ?>
					</<?php echo $title_tag; ?>>
					<p class="c5 aanur-process-subtext">
						<?php echo esc_html( $settings['subtitle'] ); ?>
					</p>
				</div>

				<?php if ( ! empty( $settings['steps'] ) ) : ?>
				<ol class="aanur-process-steps-list">
					<?php foreach ( $settings['steps'] as $step ) : ?>
						<li class="aanur-process-step-item">
							<div class="aanur-process-step-meta">
								<span><?php echo esc_html( $step['step_label'] ); ?></span>
								<span><?php echo esc_html( $step['duration'] ); ?></span>
							</div>
							<h3 class="aanur-process-step-title"><?php echo esc_html( $step['title'] ); ?></h3>
							<p class="aanur-process-step-desc"><?php echo esc_html( $step['description'] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
