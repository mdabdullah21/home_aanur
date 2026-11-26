<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Aanur_Orbix_Pricing_Widget extends Widget_Base {
	public function get_name() { return 'aanur-orbix-pricing'; }
	public function get_title() { return esc_html__( 'Orbix: Retainer Pricing', 'aanur' ); }
	public function get_icon() { return 'eicon-price-table'; }
	public function get_categories() { return array( 'aanur-orbix', 'aanur' ); }

	protected function register_controls() {
		$this->start_controls_section( 'sec_price', array( 'label' => esc_html__( 'Pricing Settings', 'aanur' ) ) );
		$this->add_control( 'heading', array(
			'label' => esc_html__( 'Heading', 'aanur' ),
			'type' => Controls_Manager::TEXT,
			'default' => 'Monthly Product Support as You Grow, Seamlessly',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$h = ! empty( $s['heading'] ) ? esc_html( $s['heading'] ) : 'Monthly Product Support as You Grow, Seamlessly';
		?>
		<section class="membership-section"><div class="w-layout-blockcontainer container w-container"><div class="benefits-wrap"><div class="text-block-680 center"><h2 class="heading-h2 text-black"><span class="gradient-sweep-light"><?php echo $h; ?></span></h2><div class="text-large-20 text-black">We plug into your team with ongoing design support that helps you move faster, handle new priorities, and improve the product as you grow.</div></div><div class="support-grid"><div class="support-card"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab51bc1745eb26b0896aaf1_credit-card.svg" loading="lazy" alt="Credit card payment icon." class="support-icon"/><div class="support-text-wrap"><div class="text-lead-24 font-500">Fixed Monthly Rate</div><div class="text-small-16 text-black">Pay one predictable flat fee every month without hidden extra costs.</div></div></div><div class="support-card"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab51e0d0bb8b667f515fae8_clock-arrow-up.svg" loading="lazy" alt="Clock with upward arrow icon representing fast turnaround." class="support-icon"/><div class="support-text-wrap"><div class="text-lead-24 font-500">Fast Delivery</div><div class="text-small-16 text-black">Get fast design delivery for every product request you submit, without delays.</div></div></div><div class="support-card"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab51e28ebe8796290aecc7c_crown-03.svg" loading="lazy" alt="Crown icon representing premium quality." class="support-icon"/><div class="support-text-wrap"><div class="text-lead-24 font-500">Premium Quality</div><div class="text-small-16 text-black">Receive senior-level design with strategic thinking, polished execution every time.</div></div></div><div class="support-card"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab51dd31c8067acbf3aeab8_bubble-chat-question.svg" loading="lazy" alt="Speech bubble with question mark icon for support and FAQ." class="support-icon"/><div class="support-text-wrap"><div class="text-lead-24 font-500">Flexible Product Support</div><div class="text-small-16 text-black">Scale support around your roadmap as priorities evolve and grow.</div></div></div></div></div></div></section>
		<?php
	}
}
