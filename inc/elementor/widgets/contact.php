<?php
/**
 * Aanur Contact Form Section Widget
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_Contact_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-contact';
	}

	public function get_title() {
		return esc_html__( 'Aanur Contact Section', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function get_categories() {
		return array( 'aanur' );
	}

	protected function register_controls() {
		// Left Column: Info
		$this->start_controls_section(
			'section_info',
			array(
				'label' => esc_html__( 'Contact Info (Left Column)', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => esc_html__( 'Section ID (Anchor)', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'contact',
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Headline', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => "Let's build what's next.",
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
				'label'   => esc_html__( 'Intro Paragraph', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Tell us about your product. We reply within one business day with next steps and a call slot in your time zone.',
			)
		);

		$this->add_control(
			'email_label',
			array(
				'label'   => esc_html__( 'Email Label', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Email',
			)
		);

		$this->add_control(
			'email_address',
			array(
				'label'   => esc_html__( 'Email Address Display', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '[hello@aanur.com]',
			)
		);

		$this->end_controls_section();

		// Right Column: Form
		$this->start_controls_section(
			'section_form',
			array(
				'label' => esc_html__( 'Form Settings (Right Column)', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'form_mode',
			array(
				'label'   => esc_html__( 'Form Mode', 'aanur' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'builtin'   => esc_html__( 'Built-in AJAX Form (Default)', 'aanur' ),
					'shortcode' => esc_html__( 'Shortcode (CF7 / WPForms / Elementor Pro)', 'aanur' ),
				),
				'default' => 'builtin',
			)
		);

		$this->add_control(
			'form_shortcode',
			array(
				'label'       => esc_html__( 'Form Shortcode', 'aanur' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => '[contact-form-7 id="..."] or [wpforms id="..."]',
				'condition'   => array(
					'form_mode' => 'shortcode',
				),
			)
		);

		$this->add_control(
			'budget_options',
			array(
				'label'       => esc_html__( 'Budget Options (One per line)', 'aanur' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => "[Range 1]\n[Range 2]\n[Range 3]",
				'condition'   => array(
					'form_mode' => 'builtin',
				),
			)
		);

		$services_repeater = new Repeater();
		$services_repeater->add_control(
			'service_name',
			array(
				'label'   => esc_html__( 'Service Option', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'UI/UX design',
			)
		);

		$this->add_control(
			'services_list',
			array(
				'label'       => esc_html__( 'Services Checkboxes', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $services_repeater->get_controls(),
				'default'     => array(
					array( 'service_name' => 'UI/UX design' ),
					array( 'service_name' => 'Website' ),
					array( 'service_name' => 'Flutter app' ),
					array( 'service_name' => 'WordPress plugin' ),
					array( 'service_name' => 'Technical SEO' ),
				),
				'title_field' => '{{{ service_name }}}',
				'condition'   => array(
					'form_mode' => 'builtin',
				),
			)
		);

		$this->add_control(
			'submit_btn_text',
			array(
				'label'     => esc_html__( 'Submit Button Text', 'aanur' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Send enquiry',
				'condition' => array(
					'form_mode' => 'builtin',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings   = $this->get_settings_for_display();
		$section_id = ! empty( $settings['section_id'] ) ? esc_attr( $settings['section_id'] ) : 'contact';
		$title_tag  = ! empty( $settings['heading_tag'] ) ? esc_attr( $settings['heading_tag'] ) : 'h2';

		$budgets = array();
		if ( ! empty( $settings['budget_options'] ) ) {
			$budgets = array_filter( array_map( 'trim', explode( "\n", str_replace( "\r", '', $settings['budget_options'] ) ) ) );
		}
		?>
		<section id="<?php echo $section_id; ?>" class="aanur-contact-section">
			<div class="wrap aanur-contact-wrap">
				<div class="g12">
					<div class="c5 aanur-contact-info-col">
						<<?php echo $title_tag; ?> class="aanur-contact-title">
							<?php echo nl2br( esc_html( $settings['title'] ) ); ?>
						</<?php echo $title_tag; ?>>

						<p class="aanur-contact-desc">
							<?php echo esc_html( $settings['subtitle'] ); ?>
						</p>

						<div class="aanur-contact-email-box">
							<span><?php echo esc_html( $settings['email_label'] ); ?></span>
							<a href="mailto:<?php echo esc_attr( trim( $settings['email_address'], '[]' ) ); ?>">
								<?php echo esc_html( $settings['email_address'] ); ?>
							</a>
						</div>
					</div>

					<div class="c7">
						<?php if ( 'shortcode' === $settings['form_mode'] && ! empty( $settings['form_shortcode'] ) ) : ?>
							<?php echo do_shortcode( $settings['form_shortcode'] ); ?>
						<?php else : ?>
							<form class="aanur-contact-form aanur-ajax-contact-form" method="post" action="">
								<label for="home-contact-name" class="aanur-form-field">
									<span><?php esc_html_e( 'Name', 'aanur' ); ?></span>
									<input type="text" id="home-contact-name" name="name" placeholder="Jane Cooper" required>
								</label>

								<label for="home-contact-email" class="aanur-form-field">
									<span><?php esc_html_e( 'Work email', 'aanur' ); ?></span>
									<input type="email" id="home-contact-email" name="email" placeholder="jane@company.com" required>
								</label>

								<label for="home-contact-company" class="aanur-form-field">
									<span><?php esc_html_e( 'Company', 'aanur' ); ?></span>
									<input type="text" id="home-contact-company" name="company" placeholder="Company name">
								</label>

								<label for="home-contact-budget" class="aanur-form-field">
									<span><?php esc_html_e( 'Budget', 'aanur' ); ?></span>
									<select id="home-contact-budget" name="budget">
										<?php foreach ( $budgets as $b_opt ) : ?>
											<option value="<?php echo esc_attr( $b_opt ); ?>"><?php echo esc_html( $b_opt ); ?></option>
										<?php endforeach; ?>
									</select>
								</label>

								<?php if ( ! empty( $settings['services_list'] ) ) : ?>
								<fieldset class="aanur-form-fieldset">
									<legend class="aanur-form-legend"><?php esc_html_e( 'What do you need?', 'aanur' ); ?></legend>
									<div class="aanur-checkbox-group">
										<?php foreach ( $settings['services_list'] as $s_idx => $s_item ) :
											$s_id = 'home-svc-' . $s_idx;
										?>
											<label for="<?php echo esc_attr( $s_id ); ?>" class="aanur-checkbox-pill">
												<input type="checkbox" id="<?php echo esc_attr( $s_id ); ?>" name="services[]" value="<?php echo esc_attr( $s_item['service_name'] ); ?>">
												<span><?php echo esc_html( $s_item['service_name'] ); ?></span>
											</label>
										<?php endforeach; ?>
									</div>
								</fieldset>
								<?php endif; ?>

								<label for="home-contact-desc" class="aanur-form-field" style="grid-column: 1 / -1;">
									<span><?php esc_html_e( 'About the project', 'aanur' ); ?></span>
									<textarea id="home-contact-desc" name="description" rows="3" placeholder="Goals, timeline, links"></textarea>
								</label>

								<div class="aanur-form-submit-row">
									<button type="submit" class="btn" style="border: 0;">
										<?php echo esc_html( $settings['submit_btn_text'] ); ?> <span aria-hidden="true">&rarr;</span>
									</button>
								</div>
							</form>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
