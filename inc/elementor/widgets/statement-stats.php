<?php
/**
 * Aanur Studio Statement & Stats Widget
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
				'default' => 'about',
			)
		);

		$this->add_control(
			'label_text',
			array(
				'label'   => esc_html__( 'Top Eyebrow Label', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'The studio',
			)
		);

		$this->add_control(
			'statement_text',
			array(
				'label'   => esc_html__( 'Main Statement', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Most growing companies juggle a designer, a dev shop and an SEO agency, and lose time at every handoff. Aanur owns the whole product, so what we design is what we ship, and what we ship gets found.',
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
			'founder_initials',
			array(
				'label'   => esc_html__( 'Initials Avatar', 'aanur' ),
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
				'default' => 'Founder & Product Lead',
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
				'default' => '[Year]',
			)
		);

		$repeater->add_control(
			'stat_label',
			array(
				'label'   => esc_html__( 'Stat Label', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Founded',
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
						'stat_value' => '[Year]',
						'stat_label' => 'Founded',
					),
					array(
						'stat_value' => '[00+]',
						'stat_label' => 'Products shipped',
					),
					array(
						'stat_value' => '3',
						'stat_label' => 'Disciplines, one team',
					),
					array(
						'stat_value' => '7',
						'stat_label' => 'Markets served',
					),
				),
				'title_field' => '{{{ stat_value }}} — {{{ stat_label }}}',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$section_id = ! empty( $settings['section_id'] ) ? esc_attr( $settings['section_id'] ) : 'about';
		?>
		<section id="<?php echo $section_id; ?>" class="aanur-statement-section">
			<div class="wrap aanur-statement-wrap">
				<?php if ( ! empty( $settings['label_text'] ) ) : ?>
				<p class="label aanur-statement-label">
					<?php echo esc_html( $settings['label_text'] ); ?>
				</p>
				<?php endif; ?>

				<p class="aanur-statement-quote">
					<?php echo esc_html( $settings['statement_text'] ); ?>
				</p>

				<div class="g12 aanur-statement-founder-row">
					<div class="c4 aanur-founder-badge-col">
						<span aria-hidden="true" class="aanur-avatar-initials">
							<?php echo esc_html( $settings['founder_initials'] ); ?>
						</span>
						<p class="aanur-founder-info">
							<strong><?php echo esc_html( $settings['founder_name'] ); ?></strong><br>
							<span><?php echo esc_html( $settings['founder_title'] ); ?></span>
						</p>
					</div>

					<?php if ( ! empty( $settings['stats'] ) ) : ?>
					<div class="c8 aanur-stats-grid">
						<?php foreach ( $settings['stats'] as $item ) : ?>
							<div>
								<p class="aanur-stat-item-num"><?php echo esc_html( $item['stat_value'] ); ?></p>
								<p class="aanur-stat-item-label"><?php echo esc_html( $item['stat_label'] ); ?></p>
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
