<?php
/**
 * Aanur Process Steps Widget (Light Homepage & Elementor Editable)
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

		$this->add_control(
			'link_text',
			array(
				'label'   => esc_html__( 'Action Link Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Explore our process →',
			)
		);

		$this->add_control(
			'link_url',
			array(
				'label'   => esc_html__( 'Action Link URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#process' ),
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
		$proc_url   = ! empty( $settings['link_url']['url'] ) ? $settings['link_url']['url'] : '#process';
		if ( '#process' === $proc_url && function_exists( 'aanur_section_url' ) ) {
			$proc_url = aanur_section_url( 'process', '#process' );
		}
		?>
		<section id="<?php echo $section_id; ?>" class="wrap aanur-light-section">
			<div style="display: flex; justify-content: space-between; gap: 32px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 48px;">
				<div>
					<<?php echo $title_tag; ?> class="d" style="margin: 0; font-size: clamp(40px, 5vw, 64px); font-weight: 700; line-height: 1; color: #0B0D12;">
						<?php echo esc_html( $settings['title'] ); ?>
					</<?php echo $title_tag; ?>>
				</div>
				<div style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px;">
					<p style="margin: 0; max-width: 420px; color: #4A4F5C; font-size: 16px; line-height: 1.6;">
						<?php echo esc_html( $settings['subtitle'] ); ?>
					</p>
					<?php if ( ! empty( $settings['link_text'] ) ) : ?>
					<a href="<?php echo esc_url( $proc_url ); ?>" class="aanur-light-inline-link" style="font-size: 15px; font-weight: 600; border-bottom: 2px solid #D94312; color: #0B0D12; text-decoration: none;">
						<?php echo esc_html( $settings['link_text'] ); ?>
					</a>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( ! empty( $settings['steps'] ) ) : ?>
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
				<?php foreach ( $settings['steps'] as $step ) : ?>
					<a href="<?php echo esc_url( $proc_url ); ?>" style="text-decoration: none; color: inherit; display: block;">
						<div style="background: #FFFFFF; border: 1px solid #E4E3DE; border-radius: 20px; padding: 28px; min-height: 240px; display: flex; flex-direction: column; gap: 12px; transition: transform 0.2s ease, box-shadow 0.2s ease;">
							<div style="display: flex; justify-content: space-between; font-size: 14px; color: #4A4F5C; font-weight: 500;">
								<span><?php echo esc_html( $step['step_label'] ); ?></span>
								<span><?php echo esc_html( $step['duration'] ); ?></span>
							</div>
							<h3 class="d" style="margin: 24px 0 0; font-size: 30px; font-weight: 700; color: #0B0D12;">
								<?php echo esc_html( $step['title'] ); ?>
							</h3>
							<p style="margin: 0; color: #4A4F5C; font-size: 15px; line-height: 1.6;">
								<?php echo esc_html( $step['description'] ); ?>
							</p>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
