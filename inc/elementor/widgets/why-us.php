<?php
/**
 * Aanur Why-Us Grid Widget (Light Homepage & Elementor Editable)
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_Why_Us_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-why-us';
	}

	public function get_title() {
		return esc_html__( 'Aanur Why-Us Grid', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	public function get_categories() {
		return array( 'aanur' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Content', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Section Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Why teams choose us',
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
				'label'   => esc_html__( 'Card Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'One accountable team',
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Description', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Design, engineering and SEO under one roof. No handoffs between agencies, no finger-pointing.',
			)
		);

		$this->add_control(
			'cards',
			array(
				'label'       => esc_html__( 'Cards', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'number'      => '01',
						'title'       => 'One accountable team',
						'description' => 'Design, engineering and SEO under one roof. No handoffs between agencies, no finger-pointing.',
					),
					array(
						'number'      => '02',
						'title'       => 'Built to be found',
						'description' => 'Every build ships with clean markup, schema and Core Web Vitals targets, so growth starts on launch day.',
					),
					array(
						'number'      => '03',
						'title'       => 'Senior attention',
						'description' => 'You work directly with the product lead and the people building your product, every week.',
					),
					array(
						'number'      => '04',
						'title'       => 'Made to scale',
						'description' => 'Maintainable code and design systems your own team can extend long after launch.',
					),
				),
				'title_field' => '{{{ number }}} — {{{ title }}}',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings  = $this->get_settings_for_display();
		$title_tag = ! empty( $settings['heading_tag'] ) ? esc_attr( $settings['heading_tag'] ) : 'h2';
		?>
		<section class="wrap aanur-light-section">
			<div style="display: flex; gap: 48px; flex-wrap: wrap;">
				<<?php echo $title_tag; ?> class="d" style="margin: 0; font-size: clamp(38px, 4.5vw, 56px); font-weight: 700; line-height: 1; flex: 1 1 300px; color: #0B0D12;">
					<?php echo esc_html( $settings['title'] ); ?>
				</<?php echo $title_tag; ?>>

				<?php if ( ! empty( $settings['cards'] ) ) : ?>
				<div style="flex: 2 1 600px; display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 40px 32px;">
					<?php foreach ( $settings['cards'] as $card ) : ?>
						<div style="border-top: 1px solid #E4E3DE; padding-top: 20px;">
							<div style="font-size: 14px; color: var(--aanur-light-accent-text, #C2410C); font-weight: 700;">
								<?php echo esc_html( $card['number'] ); ?>
							</div>
							<h3 style="margin: 10px 0 8px; font-size: 20px; font-weight: 600; color: #0B0D12;">
								<?php echo esc_html( $card['title'] ); ?>
							</h3>
							<p style="margin: 0; color: #4A4F5C; font-size: 15px; line-height: 1.6;">
								<?php echo esc_html( $card['description'] ); ?>
							</p>
						</div>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
