<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Aanur_Orbix_Logos_Widget extends Widget_Base {
	public function get_name() { return 'aanur-orbix-logos'; }
	public function get_title() { return esc_html__( 'Orbix: Client Logos', 'aanur' ); }
	public function get_icon() { return 'eicon-logo'; }
	public function get_categories() { return array( 'aanur-orbix', 'aanur' ); }

	protected function register_controls() {
		$this->start_controls_section( 'sec_logos', array( 'label' => esc_html__( 'Logos Settings', 'aanur' ) ) );
		$this->add_control( 'heading', array(
			'label' => esc_html__( 'Heading Text', 'aanur' ),
			'type' => Controls_Manager::TEXT,
			'default' => 'Chosen by 105+ SaaS Startups and Product Teams',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$h = ! empty( $s['heading'] ) ? esc_html( $s['heading'] ) : 'Chosen by 105+ SaaS Startups and Product Teams';
		?>
		<section class="logo-section v2"><div class="logo-marquee-embed w-embed"><svg xmlns="http://www.w3.org/2000/svg" width="100%" viewBox="0 0 1920 840" fill="none" style="height: auto;">
  <g filter="url(#filter0_f_587_2185)">
    <path d="M-4 172C-4 172 579.869 345.623 955.979 345.755C1335.61 345.889 1925 172 1925 172V487.338C1925 487.338 1340.09 672 960.5 672C580.908 672 -4 487.338 -4 487.338V172Z" fill="url(#paint0_linear_587_2185)"/>
  </g>
  <defs>
    <filter id="filter0_f_587_2185" x="-204" y="-28" width="2329" height="900" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
      <feFlood flood-opacity="0" result="BackgroundImageFix"/>
      <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
      <feGaussianBlur stdDeviation="100" result="effect1_foregroundBlur_587_2185"/>
    </filter>
    <linearGradient id="paint0_linear_587_2185" x1="960.5" y1="172" x2="960.5" y2="672" gradientUnits="userSpaceOnUse">
      <stop stop-color="#DED5AD"/>
      <stop offset="0.293289" stop-color="#E5BFB3"/>
      <stop offset="0.547091" stop-color="#DED5AD"/>
      <stop offset="1" stop-color="#FAFAFA"/>
    </linearGradient>
  </defs>
</svg></div><div class="w-layout-blockcontainer container w-container"><div class="clients-wrap"><div data-wf--partner-grid--variant="base" data-w-id="18be12e3-7e08-d49e-3edc-2aa402e26fd4" class="partner-grid"><div class="partner-card"><div class="card-container"><div class="card-wrapper _01"><div class="card-side"><div class="front-logo"><img width="156" height="70" alt="" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a575278aead0714c07cb548_allverse.svg" loading="lazy" class="partner-logo"/></div></div><div class="card-side is-back"><div class="back-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a575b083cde8979b6a4d0ba_archly.svg" alt="" class="partner-logo back"/></div></div></div></div></div><div class="partner-card"><div class="card-container"><div class="card-wrapper _02"><div class="card-side"><div class="front-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a575278a90d08dc8ba2ccbb_bytes.svg" alt="" class="partner-logo"/></div></div><div class="card-side is-back"><div class="back-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a57575bb5c06736ca302f1c_dafi.svg" alt="" class="partner-logo back"/></div></div></div></div></div><div class="partner-card"><div class="card-container"><div class="card-wrapper _03"><div class="card-side"><div class="front-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a57527902a3920d751a53d0_746b319da916b94971c02876aa91bcc3_sightsync.svg" alt="" class="partner-logo"/></div></div><div class="card-side is-back"><div class="back-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a576824b9e14cae40b39b19_pablo%20(1).webp" alt="" class="partner-logo back"/></div></div></div></div></div><div class="partner-card"><div class="card-container"><div class="card-wrapper _04"><div class="card-side"><div class="front-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a57527886e0de85715fe505_loop.svg" alt="" class="partner-logo"/></div></div><div class="card-side is-back"><div class="back-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a575850c027b01278033902_zone%20(1).webp" alt="" class="partner-logo back"/></div></div></div></div></div><div class="partner-card"><div class="card-container"><div class="card-wrapper _05"><div class="card-side"><div class="front-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a575279c027b01278ff07c0_walla.webp" alt="" class="partner-logo"/></div></div><div class="card-side is-back"><div class="back-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a576615102d75f5c38cad7a_blaze.webp" alt="" class="partner-logo back"/></div></div></div></div></div><div class="partner-card"><div class="card-container"><div class="card-wrapper _06"><div class="card-side"><div class="front-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a575279102d75f5c37d2c31_tivly.webp" alt="" class="partner-logo"/></div></div><div class="card-side is-back"><div class="back-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a576890b9e14cae40b41201_nova%20(1).webp" alt="" class="partner-logo back"/></div></div></div></div></div><div class="partner-card"><div class="card-container"><div class="card-wrapper _07"><div class="card-side"><div class="front-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a575278393688179a7e061d_beinkm.svg" alt="" class="partner-logo"/></div></div><div class="card-side is-back"><div class="back-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a5757a9c8f9bd83b0b57c13_gharmishg.webp" alt="" class="partner-logo back"/></div></div></div></div></div><div class="partner-card"><div class="card-container"><div class="card-wrapper _08"><div class="card-side"><div class="front-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a575278aae630206a0fd4ae_autoreach.webp" alt="" class="partner-logo"/></div></div><div class="card-side is-back"><div class="back-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a575cab83866cd533aa3ac0_mental.svg" alt="" class="partner-logo back"/></div></div></div></div></div><div class="partner-card"><div class="card-container"><div class="card-wrapper _09"><div class="card-side"><div class="front-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a575278102d75f5c37d2b68_taplo.svg" alt="" class="partner-logo"/></div></div><div class="card-side is-back"><div class="back-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a5767cc1684762c4d32df9d_f9dd898f01ad50f85ff8ec00873644cb_century.svg" alt="" class="partner-logo back"/></div></div></div></div></div><div class="partner-card"><div class="card-container"><div class="card-wrapper _10"><div class="card-side"><div class="front-logo"><img width="Auto" height="Auto" alt="" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a5752780e19a2c4a09884aa_48d05ea0569e8c3e3a7ab5d00baedfeb_advance-work.webp" loading="lazy" class="partner-logo"/></div></div><div class="card-side is-back"><div class="back-logo"><img loading="lazy" src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a57666e56c09a7510b51023_c284af8af4184d66e0cca25c773a25c5_casa%20carigar%20%281%29.webp" alt="" class="partner-logo back"/></div></div></div></div></div></div><div class="text-large-20 text-black"><?php echo $h; ?></div></div></div></section>
		<?php
	}
}
