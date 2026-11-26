<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Aanur_Orbix_Awards_Widget extends Widget_Base {
	public function get_name() { return 'aanur-orbix-awards'; }
	public function get_title() { return esc_html__( 'Orbix: Awards & Honors', 'aanur' ); }
	public function get_icon() { return 'eicon-trophy'; }
	public function get_categories() { return array( 'aanur-orbix', 'aanur' ); }

	protected function register_controls() {
		$this->start_controls_section( 'sec_aw', array( 'label' => esc_html__( 'Awards Settings', 'aanur' ) ) );
		$this->add_control( 'heading', array(
			'label' => esc_html__( 'Heading', 'aanur' ),
			'type' => Controls_Manager::TEXT,
			'default' => 'Awards & Honors',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$h = ! empty( $s['heading'] ) ? esc_html( $s['heading'] ) : 'Awards & Honors';
		?>
		<section class="awards-section"><div class="w-layout-blockcontainer container w-container"><div class="awards-section-wrap"><div class="text-block-680 center"><div class="price-top-wrap"><h2 class="heading-h2 text-white"><span class="gradient-sweep"><?php echo $h; ?></span></h2></div><div class="text-large-20 text-gray">Our work has been recognized by leading platforms for creating clear user experiences and high-performing digital products.</div></div><div class="awards-grid"><div class="merge-image-wrap"><img width="Auto" height="Auto" alt="Behance badge achievement certificate for 2025 awarded to Orbix Studio for 37 Behance badges in Digital Product Design with category icons for Behance, UI, Illustrator, Adobe XD, and Style." src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/69b7831c85860b9ac52d38ae_cae8ec14328c79f0e760f0eed66c5a0e_Behance%20card.avif" loading="lazy" class="awards-image"/></div><div class="merge-image-wrap"><img width="Auto" height="Auto" alt="Certificate for i.design Winner 2025 awarded to Orbix Studio for the project GiveHub in the Digital Product Design category, signed by the Founder &amp; Award Director." src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/69b7831c069714d6903bfb01_7825a569b44c634a0f708637718989ce_i-Design%20Winner%202025%20GiveHub%20Award%20Certificate.avif" loading="lazy" class="awards-image"/></div><div class="merge-image-wrap"><img width="Auto" height="Auto" alt="M design award badge for Muzli Dashboard Showcase 2025 awarded to Orbix Studio for multiple features in Digital Product Design." src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/69b7831c3d72e36c5da98527_bb20d38e86889498a7ab56b580f1e818_fluent_cursor-16-filled.avif" loading="lazy" class="awards-image"/></div></div></div></div></section>
		<?php
	}
}
