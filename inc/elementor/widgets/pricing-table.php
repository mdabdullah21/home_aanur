<?php
/**
 * Aanur Pricing Table Widget
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_Pricing_Table_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-pricing-table';
	}

	public function get_title() {
		return esc_html__( 'Aanur Pricing Table', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-price-table';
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
				'default' => 'pricing',
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Section Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Engagement models',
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
				'default' => 'Fixed scope for projects, a monthly retainer for ongoing work. Prices in USD.',
			)
		);

		$this->end_controls_section();

		// Plans Repeater
		$this->start_controls_section(
			'section_plans',
			array(
				'label' => esc_html__( 'Pricing Plans', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Plan Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Sprint',
			)
		);

		$repeater->add_control(
			'subtitle',
			array(
				'label'   => esc_html__( 'Plan Subtitle', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'A focused 2–4 week engagement.',
			)
		);

		$repeater->add_control(
			'price',
			array(
				'label'   => esc_html__( 'Price', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '[$0,000]',
			)
		);

		$repeater->add_control(
			'period',
			array(
				'label'   => esc_html__( 'Billing Cadence / Period', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'per project',
			)
		);

		$repeater->add_control(
			'features',
			array(
				'label'       => esc_html__( 'Features (One per line)', 'aanur' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => "UX or technical SEO audit\nPrioritised action plan\nOne round of revisions",
			)
		);

		$repeater->add_control(
			'btn_text',
			array(
				'label'   => esc_html__( 'Button Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Book a sprint',
			)
		);

		$repeater->add_control(
			'btn_url',
			array(
				'label'   => esc_html__( 'Button Link', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#contact' ),
			)
		);

		$repeater->add_control(
			'is_highlighted',
			array(
				'label'        => esc_html__( 'Highlight Plan (Cream Card)', 'aanur' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'plans',
			array(
				'label'       => esc_html__( 'Plans', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'title'          => 'Sprint',
						'subtitle'       => 'A focused 2–4 week engagement.',
						'price'          => '[$0,000]',
						'period'         => 'per project',
						'features'       => "UX or technical SEO audit\nPrioritised action plan\nOne round of revisions",
						'btn_text'       => 'Book a sprint',
						'btn_url'        => array( 'url' => '#contact' ),
						'is_highlighted' => '',
					),
					array(
						'title'          => 'Product build',
						'subtitle'       => 'End-to-end design and engineering.',
						'price'          => '[$0,000]',
						'period'         => 'per project',
						'features'       => "UI/UX and design system\nFlutter, WordPress or Webflow\nSEO-ready launch\n30 days of support",
						'btn_text'       => 'Start a project',
						'btn_url'        => array( 'url' => '#contact' ),
						'is_highlighted' => 'yes',
					),
					array(
						'title'          => 'Retainer',
						'subtitle'       => 'An embedded team for ongoing work.',
						'price'          => '[$0,000]',
						'period'         => 'per month',
						'features'       => "Monthly roadmap and sprints\nContinuous SEO and performance\nPriority support",
						'btn_text'       => 'Talk to us',
						'btn_url'        => array( 'url' => '#contact' ),
						'is_highlighted' => '',
					),
				),
				'title_field' => '{{{ title }}} — {{{ price }}}',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings   = $this->get_settings_for_display();
		$section_id = ! empty( $settings['section_id'] ) ? esc_attr( $settings['section_id'] ) : 'pricing';
		$title_tag  = ! empty( $settings['heading_tag'] ) ? esc_attr( $settings['heading_tag'] ) : 'h2';
		?>
		<section id="<?php echo $section_id; ?>" class="aanur-pricing-section">
			<div class="wrap aanur-pricing-wrap">
				<div class="g12 aanur-pricing-header-grid">
					<<?php echo $title_tag; ?> class="c7 aanur-section-heading">
						<?php echo esc_html( $settings['title'] ); ?>
					</<?php echo $title_tag; ?>>
					<p class="c5 aanur-pricing-subtext">
						<?php echo esc_html( $settings['subtitle'] ); ?>
					</p>
				</div>

				<?php if ( ! empty( $settings['plans'] ) ) : ?>
				<div class="aanur-pricing-cards-grid">
					<?php
					foreach ( $settings['plans'] as $plan ) :
						$is_highlight = ( 'yes' === $plan['is_highlighted'] );
						$card_class   = $is_highlight ? 'is-cream' : 'is-dark';
						$btn_url      = ! empty( $plan['btn_url']['url'] ) ? esc_url( $plan['btn_url']['url'] ) : '#contact';

						$features = array();
						if ( ! empty( $plan['features'] ) ) {
							$features = array_filter( array_map( 'trim', explode( "\n", str_replace( "\r", '', $plan['features'] ) ) ) );
						}
						?>
						<div class="aanur-pricing-card <?php echo $card_class; ?>">
							<div>
								<h3 class="aanur-pricing-card-title"><?php echo esc_html( $plan['title'] ); ?></h3>
								<p class="aanur-pricing-card-sub"><?php echo esc_html( $plan['subtitle'] ); ?></p>
							</div>

							<p class="aanur-pricing-card-price">
								<?php echo esc_html( $plan['price'] ); ?>
								<span class="aanur-pricing-card-period"><?php echo esc_html( $plan['period'] ); ?></span>
							</p>

							<?php if ( ! empty( $features ) ) : ?>
							<ul class="aanur-pricing-features-list">
								<?php foreach ( $features as $feat ) : ?>
									<li><?php echo esc_html( $feat ); ?></li>
								<?php endforeach; ?>
							</ul>
							<?php endif; ?>

							<div class="aanur-pricing-card-action">
								<?php if ( $is_highlight ) : ?>
								<a href="<?php echo $btn_url; ?>" style="display: block; text-align: center; background: #0B0D12; color: #F4F3EF; text-decoration: none; font-family: var(--aanur-font-body); font-weight: 600; font-size: 15px; border-radius: 999px; padding: 14px;">
									<?php echo esc_html( $plan['btn_text'] ); ?>
								</a>
								<?php else : ?>
								<a href="<?php echo $btn_url; ?>" style="display: block; text-align: center; border: 1px solid #343946; color: #F4F3EF; text-decoration: none; font-family: var(--aanur-font-body); font-weight: 600; font-size: 15px; border-radius: 999px; padding: 13px;">
									<?php echo esc_html( $plan['btn_text'] ); ?>
								</a>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
