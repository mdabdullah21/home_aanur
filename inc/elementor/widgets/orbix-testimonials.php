<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Aanur_Orbix_Testimonials_Widget extends Widget_Base {
	public function get_name() { return 'aanur-orbix-testimonials'; }
	public function get_title() { return esc_html__( 'Orbix: Testimonials Grid', 'aanur' ); }
	public function get_icon() { return 'eicon-testimonial'; }
	public function get_categories() { return array( 'aanur-orbix', 'aanur' ); }

	protected function register_controls() {
		$this->start_controls_section( 'sec_test', array( 'label' => esc_html__( 'Testimonials Settings', 'aanur' ) ) );
		$this->add_control( 'heading', array(
			'label' => esc_html__( 'Heading', 'aanur' ),
			'type' => Controls_Manager::TEXT,
			'default' => 'What SaaS Teams Say About Working with Us',
		) );
		$this->add_control( 'use_remote_api', array(
			'label'        => esc_html__( 'Use Remote WordPress Review API', 'aanur' ),
			'type'         => Controls_Manager::SWITCHER,
			'label_on'     => esc_html__( 'Yes', 'aanur' ),
			'label_off'    => esc_html__( 'No', 'aanur' ),
			'return_value' => 'yes',
			'default'      => 'yes',
			'description'  => esc_html__( 'Automatically fetches reviews from the endpoint configured in Customizer or fallback.', 'aanur' ),
		) );
		$this->add_control( 'api_endpoint', array(
			'label'       => esc_html__( 'Custom API URL (Optional)', 'aanur' ),
			'type'        => Controls_Manager::TEXT,
			'placeholder' => 'https://example.com/wp-json/wp/v2/comments',
			'condition'   => array( 'use_remote_api' => 'yes' ),
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$h = ! empty( $s['heading'] ) ? esc_html( $s['heading'] ) : 'What SaaS Teams Say About Working with Us';

		$reviews = array();
		if ( 'yes' === $s['use_remote_api'] && class_exists( 'Aanur_Review_Importer' ) ) {
			$api_url = ! empty( $s['api_endpoint'] ) ? trim( $s['api_endpoint'] ) : '';
			$reviews = Aanur_Review_Importer::get_reviews( $api_url, 8 );
		}
		?>
		<section class="testimonials-section">
			<div class="w-layout-blockcontainer container w-container">
				<div class="testimonials-wrap">
					<div class="text-block-680 center">
						<h2 class="heading-h2 text-black"><?php echo esc_html( $h ); ?></h2>
					</div>
					<div class="badge">
						<div data-delay="4000" data-animation="slide" class="slider w-slider" data-autoplay="false" data-easing="ease" data-hide-arrows="false" data-disable-swipe="false" data-autoplay-limit="0" data-nav-spacing="3" data-duration="500" data-infinite="true">
							<div class="mask w-slider-mask">
								<?php if ( ! empty( $reviews ) ) : ?>
									<?php foreach ( $reviews as $idx => $rev ) : 
										$metrics = array(
											array( 'val' => '100%', 'lbl' => 'On-Time Delivery' ),
											array( 'val' => '< 24h', 'lbl' => 'Response Time' ),
											array( 'val' => '52%', 'lbl' => 'Higher Conversion' ),
											array( 'val' => '99/100', 'lbl' => 'Core Web Vitals' ),
										);
										$m1 = $metrics[ ( $idx * 2 ) % count( $metrics ) ];
										$m2 = $metrics[ ( $idx * 2 + 1 ) % count( $metrics ) ];
										$star_count = intval( $rev['rating'] ?: 5 );
									?>
									<div class="testimonials-card w-slide">
										<div class="testimonial-card-bottom">
											<div class="testimonial-project-content">
												<div class="testimonial-project-card">
													<div class="tc-image-wrap">
														<?php if ( ! empty( $rev['avatar'] ) ) : ?>
															<img loading="lazy" src="<?php echo esc_url( $rev['avatar'] ); ?>" alt="<?php echo esc_attr( $rev['name'] ); ?>" class="tc-image" style="object-fit:cover; border-radius:50%;" />
														<?php else : ?>
															<div class="tc-image" style="background:#ff5500; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; border-radius:50%; font-size:16px;">
																<?php echo esc_html( $rev['initials'] ); ?>
															</div>
														<?php endif; ?>
													</div>
													<div class="tc-project-details">
														<div class="tc-project-title"><?php echo esc_html( $rev['name'] ); ?></div>
														<div class="tc-project-text"><?php echo esc_html( $rev['role'] ); ?></div>
													</div>
												</div>
												<div class="rating-wrap">
													<div><?php echo esc_html( $star_count ); ?>/5</div>
													<div style="color: #ff5500; letter-spacing: 2px; font-size: 16px;">
														<?php echo str_repeat( '&#9733;', $star_count ); ?>
													</div>
												</div>
											</div>
											<div class="testimonials-content-wrap">
												<div class="testimonial-text">&ldquo;<?php echo esc_html( $rev['quote'] ); ?>&rdquo;</div>
												<div class="testimonial-result-wrap">
													<div class="testimonial-result-block">
														<div class="heading-h3 font-400"><?php echo esc_html( $m1['val'] ); ?></div>
														<div class="text-small-16 text-black"><?php echo esc_html( $m1['lbl'] ); ?></div>
													</div>
													<div class="border"></div>
													<div class="testimonial-result-block">
														<div class="heading-h3 font-400"><?php echo esc_html( $m2['val'] ); ?></div>
														<div class="text-small-16 text-black"><?php echo esc_html( $m2['lbl'] ); ?></div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<?php endforeach; ?>
								<?php else : ?>
									<!-- Fallback static slide -->
									<div class="testimonials-card w-slide">
										<div class="testimonial-card-bottom">
											<div class="testimonial-project-content">
												<div class="testimonial-project-card">
													<div class="tc-image-wrap"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a7ad1307e9b274f32b5f7f1_faa44b3d891bfe0ee1ff1d14d69966f5_Frame%202147244980.webp" alt="Jessica" class="tc-image"/></div>
													<div class="tc-project-details"><div class="tc-project-title">Jessica Epley</div><div class="tc-project-text">Finance Manager, TN HomeBuyers</div></div>
												</div>
												<div class="rating-wrap"><div>5/5</div><div style="color:#ff5500; font-size:16px;">&#9733;&#9733;&#9733;&#9733;&#9733;</div></div>
											</div>
											<div class="testimonials-content-wrap">
												<div class="testimonial-text">&quot;Attention to detail showed in every step of the project. The new website delivered stronger conversions, higher organic traffic, and a smooth development experience.&quot;</div>
												<div class="testimonial-result-wrap">
													<div class="testimonial-result-block"><div class="heading-h3 font-400">52%</div><div class="text-small-16 text-black">Higher online conversion rate</div></div>
													<div class="border"></div>
													<div class="testimonial-result-block"><div class="heading-h3 font-400">37%</div><div class="text-small-16 text-black">Increase in organic search traffic</div></div>
												</div>
											</div>
										</div>
									</div>
								<?php endif; ?>
							</div>
							<div class="slide-button prv w-slider-arrow-left"><div class="slide-button-content left"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab521bc1dae3ca6c0803684_arrow-right-02%20(1).svg" loading="lazy" alt="Left" class="slide-icon slide"/></div></div>
							<div class="slide-button nxt w-slider-arrow-right"><div class="slide-button-content"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab521d7f1b27f93c60a8a29_arrow-right-02%20(2).svg" loading="lazy" alt="Right" class="slide-icon slide"/></div></div>
							<div class="project-link hide w-slider-nav w-round w-num"></div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
