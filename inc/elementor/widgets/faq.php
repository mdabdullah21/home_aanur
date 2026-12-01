<?php
/**
 * Aanur FAQ Accordion Widget (Light Homepage & Elementor Editable)
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_FAQ_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-faq';
	}

	public function get_title() {
		return esc_html__( 'Aanur FAQ', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-help';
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
				'default' => 'faq',
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Questions',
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
				'type'    => Controls_Manager::TEXT,
				'default' => 'Something else?',
			)
		);

		$this->add_control(
			'contact_link_text',
			array(
				'label'   => esc_html__( 'Contact Link Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Ask us.',
			)
		);

		$this->add_control(
			'contact_link_url',
			array(
				'label'   => esc_html__( 'Contact Link URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#contact' ),
			)
		);

		$this->end_controls_section();

		// FAQ Repeater
		$this->start_controls_section(
			'section_faqs',
			array(
				'label' => esc_html__( 'Questions & Answers', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'question',
			array(
				'label'   => esc_html__( 'Question', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Do you work with clients outside Bangladesh?',
			)
		);

		$repeater->add_control(
			'answer',
			array(
				'label'   => esc_html__( 'Answer', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Yes. Most of our clients are in the USA, UK, Canada, Australia, New Zealand, Switzerland and South Korea, and we keep scheduled overlap hours for each time zone.',
			)
		);

		$repeater->add_control(
			'is_open',
			array(
				'label'        => esc_html__( 'Open by default', 'aanur' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'faqs',
			array(
				'label'       => esc_html__( 'FAQ Items', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'question' => 'Do you work with clients outside Bangladesh?',
						'answer'   => 'Yes. Most of our clients are in the USA, UK, Canada, Australia, New Zealand, Switzerland and South Korea, and we keep scheduled overlap hours for each time zone.',
						'is_open'  => '',
					),
					array(
						'question' => 'Can you handle design, development and SEO together?',
						'answer'   => 'Yes. That is the point of Aanur: one team owns the product end to end, so nothing is lost between agencies.',
						'is_open'  => '',
					),
					array(
						'question' => 'WordPress, Webflow or a custom build?',
						'answer'   => 'It depends on who edits the site, your integrations and how you plan to scale. We recommend a platform during discovery, before any build starts.',
						'is_open'  => '',
					),
					array(
						'question' => 'Why Flutter for mobile apps?',
						'answer'   => 'One codebase ships to iOS and Android with native performance, which cuts build time and long-term maintenance cost.',
						'is_open'  => '',
					),
					array(
						'question' => 'How long does a project take?',
						'answer'   => 'You get a fixed timeline after discovery. Typical ranges: 3–6 weeks for a website and 6–10 weeks for an MVP app.',
						'is_open'  => '',
					),
				),
				'title_field' => '{{{ question }}}',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings   = $this->get_settings_for_display();
		$section_id = ! empty( $settings['section_id'] ) ? esc_attr( $settings['section_id'] ) : 'faq';
		$title_tag  = ! empty( $settings['heading_tag'] ) ? esc_attr( $settings['heading_tag'] ) : 'h2';
		$link_url   = ! empty( $settings['contact_link_url']['url'] ) ? $settings['contact_link_url']['url'] : '#contact';
		if ( '#contact' === $link_url && function_exists( 'aanur_section_url' ) ) {
			$link_url = aanur_section_url( 'contact', '#contact' );
		}

		$schema_entities = array();
		?>
		<section id="<?php echo $section_id; ?>" class="wrap aanur-light-section">
			<div style="display: flex; gap: 48px; flex-wrap: wrap;">
				<div style="flex: 1 1 280px;">
					<<?php echo $title_tag; ?> class="d" style="margin: 0; font-size: clamp(40px, 5vw, 64px); font-weight: 700; line-height: 1; color: #0B0D12;">
						<?php echo esc_html( $settings['title'] ); ?>
					</<?php echo $title_tag; ?>>
					<p style="color: #4A4F5C; font-size: 15px; margin-top: 16px;">
						<?php echo esc_html( $settings['subtitle'] ); ?>
						<?php if ( ! empty( $settings['contact_link_text'] ) ) : ?>
							<a href="<?php echo esc_url( $link_url ); ?>" class="aanur-light-inline-link" style="color: #0B0D12; font-weight: 600; border-bottom: 2px solid #E8461A; text-decoration: none;">
								<?php echo esc_html( $settings['contact_link_text'] ); ?>
							</a>
						<?php endif; ?>
					</p>
				</div>

				<?php if ( ! empty( $settings['faqs'] ) ) : ?>
				<div style="flex: 2 1 600px;">
					<?php
					foreach ( $settings['faqs'] as $item ) :
						$open = ( 'yes' === $item['is_open'] );
						$schema_entities[] = array(
							'@type'          => 'Question',
							'name'           => $item['question'],
							'acceptedAnswer' => array(
								'@type' => 'Answer',
								'text'  => $item['answer'],
							),
						);
						?>
						<div class="aanur-light-faq-item">
							<button type="button" class="aanur-light-faq-btn" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>">
								<span><?php echo esc_html( $item['question'] ); ?></span>
								<span class="aanur-light-faq-icon"><?php echo $open ? '−' : '+'; ?></span>
							</button>
							<div class="aanur-light-faq-answer<?php echo $open ? ' is-open' : ''; ?>">
								<?php echo esc_html( $item['answer'] ); ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>
		</section>

		<?php
		$has_seo_plugin = function_exists( 'aanur_has_seo_plugin' ) ? aanur_has_seo_plugin() : ( defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath' ) || defined( 'WPSEO_VERSION' ) );
		if ( ! empty( $schema_entities ) && ! $has_seo_plugin && apply_filters( 'aanur_enable_faq_schema', true ) ) :
			$faq_schema = array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => $schema_entities,
			);
			?>
			<script type="application/ld+json">
			<?php echo wp_json_encode( $faq_schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ); ?>
			</script>
		<?php
		endif;
	}
}
