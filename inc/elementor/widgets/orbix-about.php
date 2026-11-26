<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Aanur_Orbix_About_Widget extends Widget_Base {
	public function get_name() { return 'aanur-orbix-about'; }
	public function get_title() { return esc_html__( 'Orbix: About Agency', 'aanur' ); }
	public function get_icon() { return 'eicon-info-box'; }
	public function get_categories() { return array( 'aanur-orbix', 'aanur' ); }

	protected function register_controls() {
		$this->start_controls_section( 'sec_about', array( 'label' => esc_html__( 'About Settings', 'aanur' ) ) );
		$this->add_control( 'heading', array(
			'label' => esc_html__( 'Headline Statement', 'aanur' ),
			'type' => Controls_Manager::TEXTAREA,
			'default' => 'As A Digital Product Design Agency, We Go Beyond Making Products Look Good. We Design And Develop Products That Solve Real Problems, Remove Barriers To Growth, And Create Long-Term Value For Businesses And Their Users.',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$h = ! empty( $s['heading'] ) ? esc_html( $s['heading'] ) : 'As A Digital Product Design Agency, We Go Beyond Making Products Look Good. We Design And Develop Products That Solve Real Problems, Remove Barriers To Growth, And Create Long-Term Value For Businesses And Their Users.';
		?>
		<section class="section-about"><div class="w-layout-blockcontainer container w-container"><div class="section-about-wrapper"><div class="about-pinned v2"><div class="case-award-top"><h3 id="aboutPara" role="heading" aria-level="2" data-wf-target="[[[&quot;69e5cedda2d64ff236355be4&quot;,&quot;f8529ee4-1fe6-e254-dadb-2df264f5d779&quot;],[]]]" class="heading-h1 center case"><?php echo $h; ?></h3><div id="pill1" data-wf-target="[[[&quot;69e5cedda2d64ff236355be4&quot;,&quot;8915309f-1939-f590-6098-d2b8b09fd4b0&quot;],[]]]" class="about-pill _01"><div class="text-small-16 text-white">Professional overthinkers</div></div><div id="pill2" data-wf-target="[[[&quot;69e5cedda2d64ff236355be4&quot;,&quot;a2805bd4-c90f-2716-fc69-26e01e43a4e8&quot;],[]]]" class="about-pill _02"><div class="text-small-16 text-white">Nerding out on design</div></div><div id="pill3" data-wf-target="[[[&quot;69e5cedda2d64ff236355be4&quot;,&quot;220d4cfc-6292-abe3-92ac-3bca72b88a7c&quot;],[]]]" class="about-pill _03"><div class="text-small-16 text-white">Allergic to generic</div></div></div><div class="case-award-bottom v2"><div class="case-award-card v2"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab821f6e73b95aeaf794cf0_Image.svg" alt="Clutch C logo framed by award laurel wreaths." class="award-icon"/><div class="heading-stack-sm"><div class="heading-h3">49+</div><div class="text-large-20 text-black">Client Reviews on Clutch.co</div></div></div><div class="case-award-card v2"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab821f6745a1945975b63a9_Image%20(1).svg" alt="Behance Be logo framed by award laurel wreaths." class="award-icon"/><div class="heading-stack-sm"><div class="heading-h3">50+</div><div class="text-large-20 text-black">Feature Project On Behance</div></div></div><div class="case-award-card v2"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab821f6c781c9813e95a1f6_Image%20(2).svg" alt="Fiverr fi logo framed by award laurel wreaths." class="award-icon"/><div class="heading-stack-sm"><div class="heading-h3">450+</div><div class="text-large-20 text-black">Client Reviews on Fiverr</div></div></div><div class="case-award-card last v2"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab821f610e9df803f9eb9d2_Image%20(3).svg" alt="Dribbble basketball icon framed by award laurel wreaths." class="award-icon"/><div class="heading-stack-sm"><div class="heading-h3">7M+</div><div class="text-large-20 text-black">Monthly View On Dribbble</div></div></div></div></div></div></div></section>
		<?php
	}
}
