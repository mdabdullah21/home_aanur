<?php
/**
 * Aanur Pricing Table & Standards Widget (Light Homepage & Elementor Editable)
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
		return esc_html__( 'Aanur Pricing & Standards', 'aanur' );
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

		$this->add_control(
			'compare_text',
			array(
				'label'   => esc_html__( 'Compare Link Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Compare all pricing →',
			)
		);

		$this->add_control(
			'compare_url',
			array(
				'label'   => esc_html__( 'Compare Link URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#pricing' ),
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
				'default' => 'From $1,500',
			)
		);

		$repeater->add_control(
			'period',
			array(
				'label'   => esc_html__( 'Billing Cadence / Period', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '/ project',
			)
		);

		$repeater->add_control(
			'badge_text',
			array(
				'label'   => esc_html__( 'Highlighted Badge Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Most popular',
			)
		);

		$repeater->add_control(
			'features',
			array(
				'label'   => esc_html__( 'Features (One per line)', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => "UX or technical SEO audit\nPrioritised action plan\nOne round of revisions",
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
				'default' => array( 'url' => '/contact/?plan=sprint' ),
			)
		);

		$repeater->add_control(
			'is_highlighted',
			array(
				'label'        => esc_html__( 'Highlight Plan (Dark Featured Card)', 'aanur' ),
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
						'price'          => 'From $1,500',
						'period'         => '/ project',
						'features'       => "UX or technical SEO audit\nPrioritised action plan\nOne round of revisions",
						'btn_text'       => 'Book a sprint',
						'btn_url'        => array( 'url' => '/contact/?plan=sprint' ),
						'is_highlighted' => '',
					),
					array(
						'title'          => 'Product build',
						'subtitle'       => 'End-to-end design and engineering.',
						'price'          => 'From $4,500',
						'period'         => '/ project',
						'badge_text'     => 'Most popular',
						'features'       => "UI/UX and design system\nFlutter, WordPress or Webflow\nSEO-ready launch\n30 days of support",
						'btn_text'       => 'Start a project',
						'btn_url'        => array( 'url' => '/contact/?plan=product-build' ),
						'is_highlighted' => 'yes',
					),
					array(
						'title'          => 'Retainer',
						'subtitle'       => 'An embedded team for ongoing work.',
						'price'          => 'From $2,800',
						'period'         => '/ month',
						'features'       => "Monthly roadmap and sprints\nContinuous SEO and performance\nPriority support",
						'btn_text'       => 'Talk to us',
						'btn_url'        => array( 'url' => '/contact/?plan=retainer' ),
						'is_highlighted' => '',
					),
				),
				'title_field' => '{{{ title }}} — {{{ price }}}',
			)
		);

		$this->end_controls_section();

		// Standards Dark Band
		$this->start_controls_section(
			'section_standards',
			array(
				'label' => esc_html__( 'Standards Band (Every Project Ships With)', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_standards',
			array(
				'label'        => esc_html__( 'Show Standards Section Below Pricing', 'aanur' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'standards_title',
			array(
				'label'   => esc_html__( 'Standards Headline', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Every project ships with',
			)
		);

		$this->add_control(
			'standards_sub',
			array(
				'label'   => esc_html__( 'Standards Subtitle', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Measurable standards, written into the scope, not promised in a pitch.',
			)
		);

		$std_repeater = new Repeater();
		$std_repeater->add_control(
			'metric',
			array(
				'label'   => esc_html__( 'Metric Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'WCAG 2.2 AA',
			)
		);
		$std_repeater->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Description', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Accessible colour, focus states and real form controls.',
			)
		);

		$this->add_control(
			'standards_items',
			array(
				'label'       => esc_html__( 'Standards Cards', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $std_repeater->get_controls(),
				'default'     => array(
					array( 'metric' => 'WCAG 2.2 AA', 'description' => 'Accessible colour, focus states and real form controls.' ),
					array( 'metric' => 'LCP < 1.8s', 'description' => 'Core Web Vitals targets checked before launch.' ),
					array( 'metric' => 'Schema ready', 'description' => 'Clean markup, structured data and a submitted sitemap.' ),
					array( 'metric' => '30 days', 'description' => 'Of post-launch support on every product build.' ),
				),
				'title_field' => '{{{ metric }}}',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings   = $this->get_settings_for_display();
		$section_id = ! empty( $settings['section_id'] ) ? esc_attr( $settings['section_id'] ) : 'pricing';
		$title_tag  = ! empty( $settings['heading_tag'] ) ? esc_attr( $settings['heading_tag'] ) : 'h2';
		$cmp_url    = ! empty( $settings['compare_url']['url'] ) ? $settings['compare_url']['url'] : '#pricing';
		if ( '#pricing' === $cmp_url && function_exists( 'aanur_section_url' ) ) {
			$cmp_url = aanur_section_url( 'pricing', '#pricing' );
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
					<p style="margin: 0; max-width: 380px; color: #4A4F5C; font-size: 16px; line-height: 1.6;">
						<?php echo esc_html( $settings['subtitle'] ); ?>
					</p>
					<?php if ( ! empty( $settings['compare_text'] ) ) : ?>
					<a href="<?php echo esc_url( $cmp_url ); ?>" class="aanur-light-inline-link" style="font-size: 15px; font-weight: 600; border-bottom: 2px solid #D94312; color: #0B0D12; text-decoration: none;">
						<?php echo esc_html( $settings['compare_text'] ); ?>
					</a>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( ! empty( $settings['plans'] ) ) : ?>
			<div class="aanur-light-pricing-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(300px, 100%), 1fr)); gap: 16px; align-items: stretch;">
				<?php
				foreach ( $settings['plans'] as $plan ) :
					$is_highlight = ( 'yes' === $plan['is_highlighted'] );
					$btn_url      = ! empty( $plan['btn_url']['url'] ) ? $plan['btn_url']['url'] : '/contact/';
					if ( str_starts_with( $btn_url, '/' ) && ! str_starts_with( $btn_url, '//' ) ) {
						$btn_url = home_url( $btn_url );
					}
					$features = array();
					if ( ! empty( $plan['features'] ) ) {
						$features = array_filter( array_map( 'trim', explode( "\n", str_replace( "\r", '', $plan['features'] ) ) ) );
					}

					if ( $is_highlight ) :
					?>
						<div class="aanur-price-hover-card aanur-price-card is-featured" style="background: #0B0D12; color: #F4F3EF; border-radius: 24px; padding: 32px; display: flex; flex-direction: column; gap: 20px; position: relative;">
							<?php if ( ! empty( $plan['badge_text'] ) ) : ?>
							<div style="position: absolute; top: 24px; right: 24px; background: #D94312; color: #FFFFFF; font-size: 14px; font-weight: 700; padding: 6px 12px; border-radius: 999px; z-index: 2;">
								<?php echo esc_html( $plan['badge_text'] ); ?>
							</div>
							<?php endif; ?>
							<div>
								<h3 style="margin: 0; font-size: 22px; font-weight: 600; color: #FFFFFF;"><?php echo esc_html( $plan['title'] ); ?></h3>
								<div style="color: #AEB7C8; font-size: 14px; margin-top: 6px;"><?php echo esc_html( $plan['subtitle'] ); ?></div>
							</div>
							<div>
								<span class="d" style="font-size: 44px; font-weight: 700; color: #FFFFFF;"><?php echo esc_html( $plan['price'] ); ?></span>
								<span style="color: #AEB7C8; font-size: 14px;"> <?php echo esc_html( $plan['period'] ); ?></span>
							</div>
							<div class="aanur-price-features" style="display: flex; flex-direction: column; gap: 12px; font-size: 15px; border-top: 1px solid #262A35; padding-top: 20px; flex-grow: 1; color: #F4F3EF;">
								<?php foreach ( $features as $feat ) : ?>
									<div>&bull; <?php echo esc_html( $feat ); ?></div>
								<?php endforeach; ?>
							</div>
							<div class="aanur-price-static-action">
								<a href="<?php echo esc_url( $btn_url ); ?>" class="aanur-btn-primary-light" style="width: 100%; justify-content: center;">
									<?php echo esc_html( $plan['btn_text'] ); ?>
								</a>
							</div>
							<?php
							if ( function_exists( 'aanur_render_price_hover_overlay' ) ) {
								aanur_render_price_hover_overlay(
									__( 'Book a Free Call', 'aanur' ),
									$btn_url,
									__( 'No fluff. Fixed and flat pricing. Weekly demos, zero surprises.', 'aanur' ),
									$plan['title'],
									true
								);
							}
							?>
						</div>
					<?php else : ?>
						<div class="aanur-price-hover-card" style="background: #FFFFFF; border: 1px solid #E4E3DE; border-radius: 24px; padding: 32px; display: flex; flex-direction: column; gap: 20px;">
							<div>
								<h3 style="margin: 0; font-size: 22px; font-weight: 600; color: #0B0D12;"><?php echo esc_html( $plan['title'] ); ?></h3>
								<div style="color: #4A4F5C; font-size: 14px; margin-top: 6px;"><?php echo esc_html( $plan['subtitle'] ); ?></div>
							</div>
							<div>
								<span class="d" style="font-size: 44px; font-weight: 700; color: #0B0D12;"><?php echo esc_html( $plan['price'] ); ?></span>
								<span style="color: #4A4F5C; font-size: 14px;"> <?php echo esc_html( $plan['period'] ); ?></span>
							</div>
							<div class="aanur-price-features" style="display: flex; flex-direction: column; gap: 12px; font-size: 15px; border-top: 1px solid #E4E3DE; padding-top: 20px; flex-grow: 1; color: #0B0D12;">
								<?php foreach ( $features as $feat ) : ?>
									<div>&bull; <?php echo esc_html( $feat ); ?></div>
								<?php endforeach; ?>
							</div>
							<div class="aanur-price-static-action">
								<a href="<?php echo esc_url( $btn_url ); ?>" class="aanur-btn-outline-light" style="width: 100%; justify-content: center;">
									<?php echo esc_html( $plan['btn_text'] ); ?>
								</a>
							</div>
							<?php
							if ( function_exists( 'aanur_render_price_hover_overlay' ) ) {
								aanur_render_price_hover_overlay(
									__( 'Book a Free Call', 'aanur' ),
									$btn_url,
									__( 'No fluff. Fast, senior-led delivery. Unlimited clarity, fixed scope.', 'aanur' ),
									$plan['title'],
									false
								);
							}
							?>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</section>

		<?php if ( 'yes' === $settings['show_standards'] && ! empty( $settings['standards_items'] ) ) : ?>
		<section style="background: #0B0D12; color: #F4F3EF; margin-top: clamp(72px, 10vw, 140px); padding: clamp(64px, 8vw, 110px) 0;">
			<div class="wrap">
				<div style="display: flex; justify-content: space-between; gap: 24px; flex-wrap: wrap; align-items: flex-end;">
					<h2 class="d" style="margin: 0; font-size: clamp(38px, 4.5vw, 56px); font-weight: 700; line-height: 1; max-width: 620px; color: #FFFFFF;">
						<?php echo esc_html( $settings['standards_title'] ); ?>
					</h2>
					<p style="margin: 0; max-width: 380px; color: #AEB7C8; font-size: 16px; line-height: 1.6;">
						<?php echo esc_html( $settings['standards_sub'] ); ?>
					</p>
				</div>

				<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-top: 48px;">
					<?php foreach ( $settings['standards_items'] as $std ) : ?>
					<div style="background: #12151C; border: 1px solid #262A35; border-radius: 20px; padding: 28px;">
						<div class="d" style="font-size: 34px; font-weight: 700; color: #FFFFFF;"><?php echo esc_html( $std['metric'] ); ?></div>
						<p style="margin: 10px 0 0; color: #AEB7C8; font-size: 15px; line-height: 1.6;">
							<?php echo esc_html( $std['description'] ); ?>
						</p>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>
		<?php
	}
}
