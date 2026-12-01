<?php
/**
 * Aanur Capability Strip Widget (Light Homepage & Elementor Editable)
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

		$repeater->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Link URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '/services/' ),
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
						'link'        => array( 'url' => '/services/ui-ux-design/' ),
					),
					array(
						'title'       => 'Engineering',
						'description' => 'Flutter · WordPress · Webflow · APIs',
						'link'        => array( 'url' => '/services/wordpress-development/' ),
					),
					array(
						'title'       => 'Growth',
						'description' => 'Technical SEO · Core Web Vitals',
						'link'        => array( 'url' => '/services/technical-seo/' ),
					),
					array(
						'title'       => 'Standards',
						'description' => 'WCAG 2.2 AA · LCP under 1.8s',
						'link'        => array( 'url' => '/services/' ),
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
		<section aria-label="<?php esc_attr_e( 'Capabilities', 'aanur' ); ?>" class="wrap" style="padding-top: 40px;">
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px;">
				<?php foreach ( $settings['items'] as $item ) :
					$item_url = ! empty( $item['link']['url'] ) ? $item['link']['url'] : home_url( '/services/' );
					if ( str_starts_with( $item_url, '/' ) && ! str_starts_with( $item_url, '//' ) ) {
						$item_url = home_url( $item_url );
					}
					?>
					<a href="<?php echo esc_url( $item_url ); ?>" style="border-top: 1px solid #E4E3DE; padding-top: 16px; min-height: 44px; text-decoration: none; color: inherit; display: block; transition: opacity 0.15s ease;">
						<div style="font-weight: 600; font-size: 15px; color: #0B0D12;"><?php echo esc_html( $item['title'] ); ?></div>
						<div style="font-size: 14px; color: #4A4F5C; margin-top: 6px;"><?php echo esc_html( $item['description'] ); ?></div>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}
