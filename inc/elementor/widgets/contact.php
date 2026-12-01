<?php
/**
 * Aanur Contact Form Section Widget (Light Homepage & Elementor Editable)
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
				'label'   => esc_html__( 'Email Address', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'hello@aanur.com',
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
				'label'     => esc_html__( 'Budget Options (One per line)', 'aanur' ),
				'type'      => Controls_Manager::TEXTAREA,
				'default'   => "Under $5k\n$5k – $15k\n$15k – $40k\n$40k+",
				'condition' => array(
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
				'default'   => 'Send enquiry →',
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

		$raw_title   = ! empty( $settings['title'] ) ? $settings['title'] : "Let's build what's next.";
		$clean_title = rtrim( $raw_title, '.' );
		$has_dot     = substr( trim( $raw_title ), -1 ) === '.';

		$budgets = array();
		if ( ! empty( $settings['budget_options'] ) ) {
			$budgets = array_filter( array_map( 'trim', explode( "\n", str_replace( "\r", '', $settings['budget_options'] ) ) ) );
		}
		if ( empty( $budgets ) ) {
			$budgets = array( 'Under $5k', '$5k – $15k', '$15k – $40k', '$40k+' );
		}
		$default_budget = isset( $budgets[1] ) ? $budgets[1] : $budgets[0];
		$email_addr     = trim( (string) $settings['email_address'], '[]' );
		?>
		<section id="<?php echo $section_id; ?>" class="wrap aanur-light-section" style="padding-bottom: clamp(64px, 8vw, 120px);">
			<div class="aanur-light-contact-box">
				<div style="flex: 1 1 320px;">
					<<?php echo $title_tag; ?> class="d" style="margin: 0; font-size: clamp(38px, 4.5vw, 60px); font-weight: 700; line-height: 1; color: #0B0D12;">
						<?php echo nl2br( esc_html( $clean_title ) ); ?><?php if ( $has_dot ) : ?><span style="color: var(--aanur-light-accent-text, #C2410C);">.</span><?php endif; ?>
					</<?php echo $title_tag; ?>>
					<p style="color: #4A4F5C; font-size: 16px; line-height: 1.6; margin-top: 20px;">
						<?php echo esc_html( $settings['subtitle'] ); ?>
					</p>
					<div style="margin-top: 32px; font-size: 14px; color: #4A4F5C; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
						<?php echo esc_html( $settings['email_label'] ); ?>
					</div>
					<a href="mailto:<?php echo esc_attr( $email_addr ); ?>" class="aanur-light-inline-link" style="font-size: 20px; font-weight: 700; color: #0B0D12; margin-top: 4px;">
						<?php echo esc_html( $email_addr ); ?>
					</a>
					<div style="margin-top: 24px;">
						<div style="font-size: 14px; color: #4A4F5C; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">
							<?php esc_html_e( 'Instant Chat', 'aanur' ); ?>
						</div>
						<?php
						if ( function_exists( 'aanur_whatsapp_quick_pill' ) ) {
							aanur_whatsapp_quick_pill( __( 'Quick Chat · WhatsApp', 'aanur' ), __( 'Hi Aanur Studio! I have a project inquiry.', 'aanur' ), 'light' );
						}
						?>
					</div>
				</div>

				<?php if ( 'shortcode' === $settings['form_mode'] && ! empty( $settings['form_shortcode'] ) ) : ?>
					<div style="flex: 1.4 1 420px;"><?php echo do_shortcode( $settings['form_shortcode'] ); ?></div>
				<?php else : ?>
					<form id="aanur-light-contact-form" style="flex: 1.4 1 420px; display: flex; flex-direction: column; gap: 20px;">
						<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
							<label class="lbl" for="inquiry-name">
								<?php esc_html_e( 'Name', 'aanur' ); ?>
								<input class="in" type="text" id="inquiry-name" name="name" required placeholder="<?php esc_attr_e( 'Your name', 'aanur' ); ?>">
							</label>
							<label class="lbl" for="inquiry-email">
								<?php esc_html_e( 'Work email', 'aanur' ); ?>
								<input class="in" type="email" id="inquiry-email" name="email" required placeholder="<?php esc_attr_e( 'you@company.com', 'aanur' ); ?>">
							</label>
						</div>

						<label class="lbl" for="inquiry-company">
							<?php esc_html_e( 'Company', 'aanur' ); ?>
							<input class="in" type="text" id="inquiry-company" name="company" placeholder="<?php esc_attr_e( 'Your company or project name', 'aanur' ); ?>">
						</label>

						<div class="lbl" role="group" aria-label="<?php esc_attr_e( 'Budget (USD)', 'aanur' ); ?>">
							<?php esc_html_e( 'Budget (USD)', 'aanur' ); ?>
							<input type="hidden" id="selected-budget" name="budget" value="<?php echo esc_attr( $default_budget ); ?>">
							<div style="display: flex; gap: 8px; flex-wrap: wrap;">
								<?php foreach ( $budgets as $b_idx => $b_opt ) : ?>
									<button type="button" class="chip aanur-budget-chip<?php echo ( $b_opt === $default_budget ) ? ' is-active' : ''; ?>" data-value="<?php echo esc_attr( $b_opt ); ?>"><?php echo esc_html( $b_opt ); ?></button>
								<?php endforeach; ?>
							</div>
						</div>

						<?php if ( ! empty( $settings['services_list'] ) ) : ?>
						<div class="lbl" role="group" aria-label="<?php esc_attr_e( 'What do you need?', 'aanur' ); ?>">
							<?php esc_html_e( 'What do you need?', 'aanur' ); ?>
							<div style="display: flex; gap: 8px; flex-wrap: wrap;">
								<?php foreach ( $settings['services_list'] as $s_item ) : ?>
									<button type="button" class="chip aanur-service-chip" data-value="<?php echo esc_attr( $s_item['service_name'] ); ?>"><?php echo esc_html( $s_item['service_name'] ); ?></button>
								<?php endforeach; ?>
							</div>
						</div>
						<?php endif; ?>

						<label class="lbl" for="inquiry-message">
							<?php esc_html_e( 'About the project', 'aanur' ); ?>
							<textarea class="in" id="inquiry-message" name="message" rows="4" placeholder="<?php esc_attr_e( 'Briefly describe your goals, timeline, and requirements...', 'aanur' ); ?>"></textarea>
						</label>

						<button type="submit" style="align-self: flex-start; background: #E8461A; color: #0B0D12; border: 0; font: inherit; font-weight: 600; font-size: 15px; padding: 14px 28px; border-radius: 999px; min-height: 48px; cursor: pointer; transition: transform 0.15s ease, opacity 0.15s ease;">
							<?php echo esc_html( $settings['submit_btn_text'] ); ?>
						</button>

						<div id="aanur-contact-response" role="status" aria-live="polite" style="margin-top: 10px; font-size: 14px; font-weight: 500; display: none;"></div>
					</form>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
