<?php
/**
 * Aanur Testimonials & Reviews Widget (Light Homepage & Elementor Editable)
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
		// Header & Remote API Section
		$this->start_controls_section(
			'section_remote_api',
			array(
				'label' => esc_html__( 'Section Header & Live Review API', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'rating_label',
			array(
				'label'   => esc_html__( 'Rating Eyebrow', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '5.0 / 5.0 Rating',
			)
		);

		$this->add_control(
			'section_title',
			array(
				'label'   => esc_html__( 'Section Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'What clients say',
			)
		);

		$this->add_control(
			'section_subtitle',
			array(
				'label'   => esc_html__( 'Section Subtitle', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Real feedback from founder partnerships across the USA, UK, Canada, Australia, and worldwide.',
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

		$this->end_controls_section();

		// Manual Reviews List (Used when API disabled or as manual override)
		$this->start_controls_section(
			'section_secondary_quotes',
			array(
				'label' => esc_html__( 'Manual Reviews List', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'quote',
			array(
				'label'   => esc_html__( 'Review Quote', 'aanur' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Aanur designed our fintech app in Figma and delivered the Flutter codebase two weeks ahead of schedule.',
			)
		);

		$repeater->add_control(
			'name',
			array(
				'label'   => esc_html__( 'Client Name', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Marcus Vance',
			)
		);

		$repeater->add_control(
			'role',
			array(
				'label'   => esc_html__( 'Role & Company', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Founder & CEO, Ledgerly',
			)
		);

		$repeater->add_control(
			'avatar',
			array(
				'label'   => esc_html__( 'Client Avatar (Optional)', 'aanur' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);

		$repeater->add_control(
			'source_url',
			array(
				'label'   => esc_html__( 'Verification Link (Clutch / LinkedIn)', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => 'https://clutch.co/profile/aanur' ),
			)
		);

		$this->add_control(
			'secondary_quotes',
			array(
				'label'       => esc_html__( 'Custom Reviews', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'quote' => 'Aanur designed our fintech app in Figma and delivered the Flutter codebase two weeks ahead of schedule. Their team has zero translation loss between design and code.',
						'name'  => 'Marcus Vance',
						'role'  => 'Founder & CEO',
					),
					array(
						'quote' => 'Working with Aanur was a breath of fresh air. Instead of five layers of account managers, we communicated directly with senior designers and engineers.',
						'name'  => 'Elena Rostova',
						'role'  => 'VP Engineering, Nova Pay',
					),
					array(
						'quote' => 'Our Core Web Vitals improved from failing 48 to a consistent 99/100 across mobile and desktop. Organic traffic grew 180% within three months.',
						'name'  => 'Julian Thorne',
						'role'  => 'Head of Growth, Aurora Health',
					),
				),
				'title_field' => '{{{ name }}}',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$reviews = array();
		if ( 'yes' === $settings['use_remote_api'] && class_exists( 'Aanur_Review_Importer' ) ) {
			$api_url = ! empty( $settings['api_endpoint'] ) ? trim( $settings['api_endpoint'] ) : '';
			$limit   = ! empty( $settings['reviews_limit'] ) ? intval( $settings['reviews_limit'] ) : 6;
			$reviews = Aanur_Review_Importer::get_reviews( $api_url, $limit );
		}

		if ( empty( $reviews ) && ! empty( $settings['secondary_quotes'] ) ) {
			foreach ( $settings['secondary_quotes'] as $sq ) {
				$reviews[] = array(
					'name'       => $sq['name'],
					'role'       => $sq['role'],
					'quote'      => $sq['quote'],
					'rating'     => 5,
					'avatar'     => ! empty( $sq['avatar']['url'] ) ? $sq['avatar']['url'] : '',
					'source_url' => ! empty( $sq['source_url']['url'] ) ? $sq['source_url']['url'] : '',
				);
			}
		}

		$clutch_url   = get_theme_mod( 'aanur_social_clutch', 'https://clutch.co/profile/aanur' );
		$linkedin_url = get_theme_mod( 'aanur_social_linkedin', 'https://linkedin.com/company/aanur' );
		$reviews_cnt  = count( $reviews );
		?>
		<section id="reviews" class="wrap aanur-light-reviews-section" aria-label="<?php esc_attr_e( 'Testimonials', 'aanur' ); ?>">
			<div style="display: flex; justify-content: space-between; gap: 32px; flex-wrap: wrap; align-items: flex-end;">
				<div>
					<?php if ( ! empty( $settings['rating_label'] ) ) : ?>
					<div style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: #B8340A; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 8px;">
						<span style="color: #FFB703;">&#9733; &#9733; &#9733; &#9733; &#9733;</span>
						<span><?php echo esc_html( $settings['rating_label'] ); ?></span>
					</div>
					<?php endif; ?>
					<h2 class="d" style="margin: 0; font-size: clamp(40px, 5vw, 64px); font-weight: 700; line-height: 1; color: #0B0D12;">
						<?php echo esc_html( ! empty( $settings['section_title'] ) ? $settings['section_title'] : 'What clients say' ); ?>
					</h2>
				</div>
				<?php if ( ! empty( $settings['section_subtitle'] ) ) : ?>
				<p style="margin: 0; max-width: 420px; color: #4A4F5C; font-size: 16px; line-height: 1.6;">
					<?php echo esc_html( $settings['section_subtitle'] ); ?>
				</p>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $reviews ) ) : ?>
			<div class="aanur-light-reviews-grid">
				<?php
				foreach ( $reviews as $rev_idx => $rev ) :
					$stars       = isset( $rev['rating'] ) ? intval( $rev['rating'] ) : 5;
					$rev_content = ! empty( $rev['quote'] ) ? $rev['quote'] : ( ! empty( $rev['content'] ) ? $rev['content'] : '' );
					$rev_name    = ! empty( $rev['name'] ) ? $rev['name'] : __( 'Client', 'aanur' );
					$rev_role    = ! empty( $rev['role'] ) ? $rev['role'] : __( 'Client Partner', 'aanur' );
					$initials     = ! empty( $rev['initials'] ) ? $rev['initials'] : strtoupper( substr( $rev_name, 0, 2 ) );
					$portal_url   = get_theme_mod( 'aanur_portal_url', 'https://portal.aanur.com' );
					$verify_link  = ! empty( $rev['source_url'] ) ? $rev['source_url'] : ( $portal_url ? $portal_url : ( $clutch_url ? $clutch_url : $linkedin_url ) );
					$verify_label = ! empty( $rev['platform'] ) ? sprintf( '%s ↗', $rev['platform'] ) : __( 'Clutch ↗', 'aanur' );
					$extra_cls    = ( $rev_idx >= 3 ) ? ' is-mobile-hidden' : '';
					?>
					<div class="aanur-light-review-card<?php echo esc_attr( $extra_cls ); ?>">
						<div>
							<div style="color: #FFB703; font-size: 18px; letter-spacing: 2px; margin-bottom: 16px;">
								<?php echo esc_html( str_repeat( '★', max( 1, min( 5, $stars ) ) ) ); ?>
							</div>
							<p class="aanur-light-review-quote">
								&ldquo;<?php echo esc_html( wp_strip_all_tags( $rev_content ) ); ?>&rdquo;
							</p>
						</div>

						<div class="aanur-light-review-author">
							<div class="aanur-light-review-avatar">
								<?php if ( ! empty( $rev['avatar'] ) ) : ?>
									<img src="<?php echo esc_url( $rev['avatar'] ); ?>" alt="<?php echo esc_attr( $rev_name ); ?>" loading="lazy" width="44" height="44">
								<?php else : ?>
									<span><?php echo esc_html( $initials ); ?></span>
								<?php endif; ?>
							</div>
							<div style="flex: 1; min-width: 0;">
								<div style="font-weight: 700; font-size: 15px; color: #0B0D12; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
									<?php echo esc_html( $rev_name ); ?>
								</div>
								<div style="font-size: 14px; color: #4A4F5C; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
									<?php echo esc_html( $rev_role ); ?>
								</div>
							</div>
							<?php if ( ! empty( $verify_link ) ) : ?>
							<a href="<?php echo esc_url( $verify_link ); ?>" target="_blank" rel="noopener noreferrer" style="font-size: 14px; font-weight: 600; color: #00695C; background: #E6F4EA; padding: 6px 12px; min-height: 44px; display: inline-flex; align-items: center; border-radius: 999px; white-space: nowrap;">
								<?php echo esc_html( $verify_label ); ?>
							</a>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( $reviews_cnt > 3 ) : ?>
			<div class="aanur-reviews-more-wrap">
				<button type="button" class="aanur-reviews-more-btn" aria-expanded="false" data-show-text="<?php echo esc_attr( sprintf( __( 'Show all reviews (%d)', 'aanur' ), $reviews_cnt ) ); ?>" data-hide-text="<?php esc_attr_e( 'Show fewer reviews', 'aanur' ); ?>">
					<?php echo esc_html( sprintf( __( 'Show all reviews (%d)', 'aanur' ), $reviews_cnt ) ); ?>
				</button>
			</div>
			<?php endif; ?>
			<?php endif; ?>
		</section>
		<?php
	}
}
