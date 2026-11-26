<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Aanur_Orbix_CTA_Widget extends Widget_Base {
	public function get_name() { return 'aanur-orbix-cta'; }
	public function get_title() { return esc_html__( 'Orbix: Bottom CTA', 'aanur' ); }
	public function get_icon() { return 'eicon-call-to-action'; }
	public function get_categories() { return array( 'aanur-orbix', 'aanur' ); }

	protected function register_controls() {
		$this->start_controls_section( 'sec_cta', array( 'label' => esc_html__( 'CTA Settings', 'aanur' ) ) );
		$this->add_control( 'heading', array(
			'label' => esc_html__( 'Headline', 'aanur' ),
			'type' => Controls_Manager::TEXT,
			'default' => 'Present on Top Creative Platforms',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$h = ! empty( $s['heading'] ) ? esc_html( $s['heading'] ) : 'Present on Top Creative Platforms';
		?>
		<section class="why-orbix"><div class="main-container"><div class="platforms-wrap"><h2 class="heading-h2 text-white"><span class="gradient-sweep"><?php echo $h; ?></span></h2><div class="platforms-list-wrap"><a href="https://webflow.com/templates/designers/orbix-studio" target="_blank" class="platforms-card w-inline-block"><div class="platform-box"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6960c61e81e2e7fffd78d425_Webflow%20logo.svg" loading="lazy" alt="Blue and white Webflow wordmark logo." class="platforms-logo"/><div class="platforms-content"><div class="text-body-18 text-black">10+ Projects Live</div></div></div><div class="light-border"></div></a><a href="https://www.framer.com/@orbixstudio/" target="_blank" class="platforms-card w-inline-block"><div class="platform-box"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6960c61e81e2e7fffd78d42a_Frame%20(17).svg" loading="lazy" alt="White Framer geometric icon and wordmark logo." class="platforms-logo"/><div class="platforms-content"><div class="text-body-18 text-black">5+ Projects Live</div></div></div><div class="light-border"></div></a><a href="https://dribbble.com/OrbixstudioLLC" target="_blank" class="platforms-card w-inline-block"><div class="platform-box"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6960c61e81e2e7fffd78d429_dribbble.svg" loading="lazy" alt="White Dribbble script wordmark logo." class="platforms-logo"/><div class="platforms-content"><div class="text-body-18 text-black">Top Worldwide</div></div></div><div class="light-border"></div></a><a href="https://www.behance.net/orbixstudiollc" target="_blank" class="platforms-card w-inline-block"><div class="platform-box"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6960c61e81e2e7fffd78d426_Behance.svg" loading="lazy" alt="White Behance wordmark logo." class="platforms-logo"/><div class="platforms-content"><div class="text-body-18 text-black">50+ Badges</div></div></div><div class="light-border"></div></a><a href="https://www.fiverr.com/aparicitshohan" target="_blank" class="platforms-card w-inline-block"><div class="platform-box"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/69eb10b91012bae5601f692d_svgviewer-output%20(2).svg" loading="lazy" alt="Fiverr wordmark logo with green period dot." class="platforms-logo"/><div class="platforms-content"><div class="text-body-18 text-black">450+ Reviews</div></div></div><div class="light-border"></div></a><a href="https://clutch.co/profile/orbix-studio" target="_blank" class="platforms-card w-inline-block"><div class="platform-box"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6960c61e81e2e7fffd78d428_download%202.svg" loading="lazy" alt="White Clutch wordmark logo with red dot."/><div class="platforms-content"><div class="text-body-18 text-black">49+ Reviews</div></div></div><div class="light-border"></div></a><a href="https://www.goodfirms.co/company/orbix-studio-llc" target="_blank" class="platforms-card w-inline-block"><div class="platform-box"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6960c61e81e2e7fffd78d427_Frame%20(18).svg" loading="lazy" alt="GoodFirms gold star badge and white wordmark logo." class="platforms-logo"/><div class="platforms-content"><div class="text-body-18 text-black">52+ Reviews</div></div></div><div class="light-border"></div></a><a href="https://www.designrush.com/agency/profile/orbix-studio" target="_blank" class="platforms-card w-inline-block"><div class="platform-box"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/69915a06f18cc4d01b9f21ba_image%206346447.svg" loading="lazy" alt="DesignRush cyan shield and wordmark logo." class="platforms-logo"/><div class="platforms-content"><div class="text-body-18 text-black">5+ Projects Live</div></div></div><div class="light-border"></div></a></div></div></div></section>
		<?php
	}
}
