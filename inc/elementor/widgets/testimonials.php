<?php
/**
 * Aanur Testimonials & Reviews Widget
 *
 * Supports both manual client quotes and live automatic review import
 * from any external WordPress REST API endpoint.
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_Testimonials_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-testimonials';
	}

	public function get_title() {
		return esc_html__( 'Aanur Testimonials & Reviews', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-testimonial';
	}

	public function get_categories() {
		return array( 'aanur' );
	}

	protected function register_controls() {
		// Remote Reviews API Section
		$this->start_controls_section(
			'section_remote_api',
			array(
				'label' => esc_html__( 'Live WordPress Review API', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'use_remote_api',
			array(
				'label'        => esc_html__( 'Import from WordPress API', 'aanur' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'aanur' ),
				'label_off'    => esc_html__( 'No', 'aanur' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Automatically import and display reviews from any WordPress REST API.', 'aanur' ),
			)
		);

		$this->add_control(
			'api_endpoint',
			array(
				'label'       => esc_html__( 'Remote API Endpoint URL', 'aanur' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'https://example.com/wp-json/wp/v2/comments',
				'description' => esc_html__( 'Leave empty to use the global URL configured in Appearance > Customize > Aanur Studio Settings.', 'aanur' ),
				'condition'   => array(
					'use_remote_api' => 'yes',
				),
			)
		);

		$this->add_control(
			'reviews_limit',
			array(
				'label'     => esc_html__( 'Max Reviews to Show', 'aanur' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 30,
				'step'      => 1,
				'default'   => 6,
				'condition' => array(
					'use_remote_api' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_stars',
			array(
				'label'        => esc_html__( 'Show 5-Star Ratings', 'aanur' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'aanur' ),
				'label_off'    => esc_html__( 'No', 'aanur' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		// Main Quote Section
		$this->start_controls_section(
			'section_main_quote',
			array(
				'label' => esc_html__( 'Featured Client Quote (Fallback/Manual)', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'label_text',
			array(
				'label'   => esc_html__( 'Eyebrow Label', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Clients on working with us',
			)
		);

		$this->add_control(
			'main_quote',
			array(
				'label'   => esc_html__( 'Main Quote Text', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => '"Aanur designed our fintech app in Figma and delivered the Flutter codebase two weeks ahead of schedule. Their team has zero translation loss between design and code."',
			)
		);

		$this->add_control(
			'client_initials',
			array(
				'label'   => esc_html__( 'Client Initials (Avatar)', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'MV',
			)
		);

		$this->add_control(
			'client_name',
			array(
				'label'   => esc_html__( 'Client Name', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Marcus Vance',
			)
		);

		$this->add_control(
			'client_role',
			array(
				'label'   => esc_html__( 'Client Role & Company', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Founder & CEO, Ledgerly · United States',
			)
		);

		$this->end_controls_section();

		// Secondary Quotes
		$this->start_controls_section(
			'section_secondary_quotes',
			array(
				'label' => esc_html__( 'Secondary Quotes (Manual List)', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'quote',
			array(
				'label'   => esc_html__( 'Quote', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => '"Working with Aanur was a breath of fresh air. Instead of five layers of account managers, we communicated directly with senior designers and engineers."',
			)
		);

		$repeater->add_control(
			'name',
			array(
				'label'   => esc_html__( 'Client Name', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Elena Rostova',
			)
		);

		$repeater->add_control(
			'role',
			array(
				'label'   => esc_html__( 'Role & Company', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'VP Engineering, Nova Pay',
			)
		);

		$this->add_control(
			'secondary_quotes',
			array(
				'label'       => esc_html__( 'Short Quotes Grid', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'quote' => '"Working with Aanur was a breath of fresh air. Instead of five layers of account managers, we communicated directly with senior designers and engineers."',
						'name'  => 'Elena Rostova',
						'role'  => 'VP Engineering, Nova Pay',
					),
					array(
						'quote' => '"Our Core Web Vitals improved from failing 48 to a consistent 99/100 across mobile and desktop. Organic traffic grew 180% within three months."',
						'name'  => 'Julian Thorne',
						'role'  => 'Head of Growth, Aurora Health',
					),
					array(
						'quote' => '"The interactive UI components and design system tokens Aanur crafted allowed our dev team to scale features 3x faster without breaking brand consistency."',
						'name'  => 'David Chen',
						'role'  => 'Co-Founder, Kinetix AI',
					),
				),
				'title_field' => '{{{ name }}}',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		// Fetch remote reviews if enabled
		$remote_reviews = array();
		if ( 'yes' === $settings['use_remote_api'] && class_exists( 'Aanur_Review_Importer' ) ) {
			$api_url = ! empty( $settings['api_endpoint'] ) ? trim( $settings['api_endpoint'] ) : '';
			$limit   = ! empty( $settings['reviews_limit'] ) ? intval( $settings['reviews_limit'] ) : 6;
			$remote_reviews = Aanur_Review_Importer::get_reviews( $api_url, $limit );
		}

		$has_remote = ! empty( $remote_reviews );
		$show_stars = ( 'yes' === $settings['show_stars'] );
		?>
		<section aria-label="<?php esc_attr_e( 'Testimonials', 'aanur' ); ?>" class="aanur-testimonials-section">
			<div class="wrap aanur-testimonials-wrap">
				<div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 36px; flex-wrap: wrap; gap: 16px;">
					<?php if ( ! empty( $settings['label_text'] ) ) : ?>
					<p class="label aanur-testimonials-label" style="margin-bottom: 0;">
						<?php echo esc_html( $settings['label_text'] ); ?>
					</p>
					<?php endif; ?>

					<?php if ( $has_remote && $show_stars ) : ?>
					<div class="aanur-rating-pill" style="background: rgba(0,0,0,0.06); padding: 6px 14px; border-radius: 999px; display: inline-flex; align-items: center; gap: 8px;">
						<span style="color: #ffb703; font-size: 15px; letter-spacing: 2px;">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
						<strong style="color: var(--aanur-text-cream); font-size: 13px;">5.0 / 5.0</strong>
						<span style="color: var(--aanur-muted-cream); font-size: 12px;"><?php esc_html_e( '(Verified Client Reviews)', 'aanur' ); ?></span>
					</div>
					<?php endif; ?>
				</div>

				<?php if ( $has_remote ) : 
					// Feature the first remote review as the hero quote
					$featured = array_shift( $remote_reviews );
					?>
					<figure style="margin: 0">
						<?php if ( $show_stars ) : ?>
						<div style="margin-bottom: 18px; color: #ffb703; font-size: 18px; letter-spacing: 2px;">
							<?php echo str_repeat( '&#9733;', intval( $featured['rating'] ) ); ?>
						</div>
						<?php endif; ?>

						<blockquote class="aanur-testimonials-main-quote">
							&ldquo;<?php echo esc_html( $featured['quote'] ); ?>&rdquo;
						</blockquote>
						<figcaption class="aanur-testimonials-main-caption">
							<?php if ( ! empty( $featured['avatar'] ) ) : ?>
								<img src="<?php echo esc_url( $featured['avatar'] ); ?>" 
								     alt="<?php echo esc_attr( $featured['name'] ); ?>" 
								     class="aanur-client-avatar" style="object-fit: cover;">
							<?php else : ?>
								<span aria-hidden="true" class="aanur-client-avatar">
									<?php echo esc_html( $featured['initials'] ); ?>
								</span>
							<?php endif; ?>
							<span>
								<strong style="font-weight: 600"><?php echo esc_html( $featured['name'] ); ?></strong><br>
								<span style="color: var(--aanur-muted-cream)"><?php echo esc_html( $featured['role'] ); ?></span>
							</span>
						</figcaption>
					</figure>

					<?php if ( ! empty( $remote_reviews ) ) : ?>
					<div class="aanur-testimonials-grid">
						<?php foreach ( $remote_reviews as $rev ) : ?>
							<figure class="aanur-testimonial-short-card">
								<?php if ( $show_stars ) : ?>
								<div style="color: #ffb703; font-size: 14px; letter-spacing: 2px;">
									<?php echo str_repeat( '&#9733;', intval( $rev['rating'] ) ); ?>
								</div>
								<?php endif; ?>

								<blockquote class="aanur-testimonial-short-quote">
									&ldquo;<?php echo esc_html( $rev['quote'] ); ?>&rdquo;
								</blockquote>
								<figcaption class="aanur-testimonial-short-caption" style="display: flex; align-items: center; gap: 12px;">
									<?php if ( ! empty( $rev['avatar'] ) ) : ?>
										<img src="<?php echo esc_url( $rev['avatar'] ); ?>" alt="<?php echo esc_attr( $rev['name'] ); ?>" style="width: 36px; height: 36px; border-radius: 999px; object-fit: cover;">
									<?php else : ?>
										<span style="width: 36px; height: 36px; border-radius: 999px; background: var(--aanur-bg); color: var(--aanur-cream); display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; flex-shrink: 0;">
											<?php echo esc_html( $rev['initials'] ); ?>
										</span>
									<?php endif; ?>
									<div>
										<strong><?php echo esc_html( $rev['name'] ); ?></strong><br>
										<span style="font-size: 12px;"><?php echo esc_html( $rev['role'] ); ?></span>
									</div>
								</figcaption>
							</figure>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>

				<?php else : ?>
					<!-- Manual / Fallback Quote Rendering -->
					<figure style="margin: 0">
						<blockquote class="aanur-testimonials-main-quote">
							<?php echo esc_html( $settings['main_quote'] ); ?>
						</blockquote>
						<figcaption class="aanur-testimonials-main-caption">
							<span aria-hidden="true" class="aanur-client-avatar">
								<?php echo esc_html( $settings['client_initials'] ); ?>
							</span>
							<span>
								<strong style="font-weight: 600"><?php echo esc_html( $settings['client_name'] ); ?></strong><br>
								<span style="color: var(--aanur-muted-cream)"><?php echo esc_html( $settings['client_role'] ); ?></span>
							</span>
						</figcaption>
					</figure>

					<?php if ( ! empty( $settings['secondary_quotes'] ) ) : ?>
					<div class="aanur-testimonials-grid">
						<?php foreach ( $settings['secondary_quotes'] as $item ) : ?>
							<figure class="aanur-testimonial-short-card">
								<blockquote class="aanur-testimonial-short-quote">
									<?php echo esc_html( $item['quote'] ); ?>
								</blockquote>
								<figcaption class="aanur-testimonial-short-caption">
									<strong><?php echo esc_html( $item['name'] ); ?></strong> &middot; <?php echo esc_html( $item['role'] ); ?>
								</figcaption>
							</figure>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
