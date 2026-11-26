<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Aanur_Orbix_Hero_Widget extends Widget_Base {
	public function get_name() { return 'aanur-orbix-hero'; }
	public function get_title() { return esc_html__( 'Orbix: Hero Banner', 'aanur' ); }
	public function get_icon() { return 'eicon-banner'; }
	public function get_categories() { return array( 'aanur-orbix', 'aanur' ); }

	protected function register_controls() {
		$this->start_controls_section( 'sec_hero', array( 'label' => esc_html__( 'Hero Content', 'aanur' ) ) );
		$this->add_control( 'heading', array(
			'label' => esc_html__( 'Heading (H1)', 'aanur' ),
			'type' => Controls_Manager::TEXTAREA,
			'default' => "Product Design & Dev Agency for <br/>B2B SaaS Companies",
		) );
		$this->add_control( 'mobile_heading', array(
			'label' => esc_html__( 'Mobile Heading', 'aanur' ),
			'type' => Controls_Manager::TEXT,
			'default' => 'Product Design & Development Agency for SaaS Companies',
		) );
		$this->add_control( 'intro_text', array(
			'label' => esc_html__( 'Description', 'aanur' ),
			'type' => Controls_Manager::TEXTAREA,
			'default' => 'We help SaaS companies turn ideas into modern digital products through fast product design and development processes completed in as little as 2–4 weeks.',
		) );
		$this->add_control( 'badge1', array( 'label' => esc_html__( 'Badge 1 Text', 'aanur' ), 'type' => Controls_Manager::TEXT, 'default' => 'Teams Across USA, UAE & KSA' ) );
		$this->add_control( 'badge2', array( 'label' => esc_html__( 'Badge 2 Text', 'aanur' ), 'type' => Controls_Manager::TEXT, 'default' => 'Top Featured on Behance' ) );
		$this->add_control( 'badge3', array( 'label' => esc_html__( 'Badge 3 Text', 'aanur' ), 'type' => Controls_Manager::TEXT, 'default' => '140+ SaaS Projects Delivered' ) );
		$this->add_control( 'clutch_text', array( 'label' => esc_html__( 'Clutch Text', 'aanur' ), 'type' => Controls_Manager::TEXT, 'default' => '49+ Reviews' ) );
		$this->add_control( 'clutch_url', array( 'label' => esc_html__( 'Clutch URL', 'aanur' ), 'type' => Controls_Manager::URL, 'default' => array( 'url' => 'https://clutch.co/profile/orbix-studio', 'is_external' => true ) ) );
		$this->add_control( 'btn1_text', array( 'label' => esc_html__( 'Button 1 Text', 'aanur' ), 'type' => Controls_Manager::TEXT, 'default' => 'Book a Free 30-Min Call' ) );
		$this->add_control( 'btn1_url', array( 'label' => esc_html__( 'Button 1 URL', 'aanur' ), 'type' => Controls_Manager::URL, 'default' => array( 'url' => 'https://cal.com/orbixstudiollc/free-ux-strategy-book-now-call', 'is_external' => true ) ) );
		$this->add_control( 'btn2_text', array( 'label' => esc_html__( 'Button 2 Text', 'aanur' ), 'type' => Controls_Manager::TEXT, 'default' => 'Chat on WhatsApp' ) );
		$this->add_control( 'btn2_url', array( 'label' => esc_html__( 'Button 2 URL', 'aanur' ), 'type' => Controls_Manager::URL, 'default' => array( 'url' => 'https://api.whatsapp.com/send/?phone=16465987983&text&type=phone_number&app_absent=0', 'is_external' => true ) ) );
		$this->add_control( 'poster_image', array( 'label' => esc_html__( 'Poster Image', 'aanur' ), 'type' => Controls_Manager::MEDIA ) );
		$this->add_control( 'video_url', array( 'label' => esc_html__( 'Video Showreel MP4 URL', 'aanur' ), 'type' => Controls_Manager::TEXT, 'default' => 'https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6afbf77dd329f3314cbbceaa_orbix-hero-showreel.mp4' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$btn1_url = ! empty( $s['btn1_url']['url'] ) ? esc_url( $s['btn1_url']['url'] ) : 'https://cal.com/orbixstudiollc/free-ux-strategy-book-now-call';
		$btn1_ext = ! empty( $s['btn1_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$btn2_url = ! empty( $s['btn2_url']['url'] ) ? esc_url( $s['btn2_url']['url'] ) : 'https://api.whatsapp.com/send/?phone=16465987983&text&type=phone_number&app_absent=0';
		$btn2_ext = ! empty( $s['btn2_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$clutch_url = ! empty( $s['clutch_url']['url'] ) ? esc_url( $s['clutch_url']['url'] ) : 'https://clutch.co/profile/orbix-studio';
		$clutch_ext = ! empty( $s['clutch_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$poster = ! empty( $s['poster_image']['url'] ) ? esc_url( $s['poster_image']['url'] ) : 'https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6afc0b80e7f3e3e0b9fc12c1_orbix-hero-poster.avif';
		$video = ! empty( $s['video_url'] ) ? esc_url( $s['video_url'] ) : 'https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6afbf77dd329f3314cbbceaa_orbix-hero-showreel.mp4';
		?>
		<section class="home-hero-section v2"><div class="w-layout-blockcontainer main-container hero w-container"><div class="home-banner-content"><div class="banner-top-content"><div data-delay="4000" data-animation="outin" class="banner-slider w-slider" data-autoplay="true" data-easing="ease" data-hide-arrows="true" data-disable-swipe="true" data-autoplay-limit="0" data-nav-spacing="3" data-duration="500" data-infinite="true"><div class="w-slider-mask"><div class="text-slide w-slide"><div class="hero-slide-wrap"><div class="banner-text-slide"><div class="slide-icon-wrap"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a02f305ffadcfde93cd5a3f_de304b50cb3e0048e3c0e8f55cea78b4_location-icon.svg" alt="" class="slide-icon"/></div><div class="text-body-18 text-black"><?php echo esc_html( $s['badge1'] ); ?></div></div></div></div><div class="text-slide w-slide"><div class="hero-slide-wrap"><div class="banner-text-slide"><div class="slide-icon-wrap"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a02f2a36e51440522dad1ef_70090ee7a41f0dff630120663ba3936d_behance-icon.svg" alt="" class="slide-icon"/></div><div class="text-body-18 text-black"><?php echo esc_html( $s['badge2'] ); ?></div></div></div></div><div class="text-slide w-slide"><div class="hero-slide-wrap"><div class="banner-text-slide"><div class="slide-icon-wrap"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a02f3a21f1ea0a16e91f375_038649b74c77089822327a0783fa3482_earth-icon.svg" alt="" class="slide-icon"/></div><div class="text-body-18 text-black"><?php echo esc_html( $s['badge3'] ); ?></div></div></div></div></div><div class="project-link hide w-slider-arrow-left"><div class="project-link hide w-icon-slider-left"></div></div><div class="project-link hide w-slider-arrow-right"><div class="project-link hide w-icon-slider-right"></div></div><div class="project-link hide w-slider-nav w-round"></div></div><h1 class="home-banner-heading"><?php echo wp_kses_post( $s['heading'] ); ?></h1><div class="mobile-banner-heading"><?php echo esc_html( $s['mobile_heading'] ); ?></div></div><div class="banner-bottom-content"><div id="w-node-_4a050f62-feae-c62a-ad26-aea6b3102c25-36355be4" class="hero-button-wrapper"><div class="hero-text"><?php echo esc_html( $s['intro_text'] ); ?></div><a rel="preload" href="<?php echo $clutch_url; ?>" <?php echo $clutch_ext; ?> class="glass-button w-inline-block"><img width="90" height="40" alt="Clutch" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/689ae6aa8be7a3ad64dbaa7b_clutch-icon.svg" loading="eager" fetchpriority="high" class="icon-hero"/><div class="review-details"><img width="100" height="21" alt="Stars" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/689ae6aad18898956f9bcfdd_clutch-reveiw.svg" fetchpriority="high" class="ap-image-wrap"/><div class="clutch-title"><?php echo esc_html( $s['clutch_text'] ); ?></div></div></a><div class="banner-button-group"><a data-w-id="4a050f62-feae-c62a-ad26-aea6b3102c2f" href="<?php echo $btn1_url; ?>" <?php echo $btn1_ext; ?> class="primary-button w-inline-block"><div class="button-content v2"><div class="button-text text-white"><?php echo esc_html( $s['btn1_text'] ); ?></div></div></a><a data-w-id="4a050f62-feae-c62a-ad26-aea6b3102c33" href="<?php echo $btn2_url; ?>" <?php echo $btn2_ext; ?> class="primary-button white w-inline-block"><div class="button-content v2"><div class="button-text"><?php echo esc_html( $s['btn2_text'] ); ?></div></div></a></div></div></div></div></div><div class="hero-bottom-gradient"></div><img src="<?php echo $poster; ?>" alt="" width="1234" height="720" loading="eager" fetchpriority="high" decoding="sync" class="hero-poster-img"/><video id="hero-bg-video" autoplay="autoplay" loop="" muted="" playsinline="playsinline" aria-hidden="true" preload="none" class="hero-video"><source type="video/mp4" data-src="<?php echo $video; ?>"/></video></section>
		<?php
	}
}
