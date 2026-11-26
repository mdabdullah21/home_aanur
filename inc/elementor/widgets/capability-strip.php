<?php
/**
 * Aanur Capability Strip Widget
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_Capability_Strip_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-capability-strip';
	}

	public function get_title() {
		return esc_html__( 'Aanur Capability Strip', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-bullet-list';
	}

	public function get_categories() {
		return array( 'aanur' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_capabilities',
			array(
				'label' => esc_html__( 'Capabilities', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Category Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Design',
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Details / Services', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'UI/UX · Design systems · Prototyping',
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Capability Items', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'title'       => 'Design',
						'description' => 'UI/UX · Design systems · Prototyping',
					),
					array(
						'title'       => 'Engineering',
						'description' => 'Flutter · WordPress · Webflow · APIs',
					),
					array(
						'title'       => 'Growth',
						'description' => 'Technical SEO · Core Web Vitals',
					),
					array(
						'title'       => 'Standards',
						'description' => 'WCAG 2.2 AA · LCP under 1.8s',
					),
				),
				'title_field' => '{{{ title }}}',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings['items'] ) ) {
			return;
		}
		?>
		<section aria-label="<?php esc_attr_e( 'Capabilities', 'aanur' ); ?>" class="wrap aanur-capability-section">
			<div class="aanur-capability-grid">
				<?php foreach ( $settings['items'] as $item ) : ?>
					<div class="aanur-capability-item">
						<p class="aanur-capability-title"><?php echo esc_html( $item['title'] ); ?></p>
						<p class="aanur-capability-text"><?php echo esc_html( $item['description'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}
