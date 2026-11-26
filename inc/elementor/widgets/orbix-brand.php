<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Aanur_Orbix_Brand_Widget extends Widget_Base {
	public function get_name() { return 'aanur-orbix-brand'; }
	public function get_title() { return esc_html__( 'Orbix: Brand Stats & Quote', 'aanur' ); }
	public function get_icon() { return 'eicon-star'; }
	public function get_categories() { return array( 'aanur-orbix', 'aanur' ); }

	protected function register_controls() {
		$this->start_controls_section( 'sec_brand', array( 'label' => esc_html__( 'Brand Quote Settings', 'aanur' ) ) );
		$this->add_control( 'heading', array(
			'label' => esc_html__( 'Heading Quote', 'aanur' ),
			'type' => Controls_Manager::TEXTAREA,
			'default' => 'What SaaS Teams Say About Working with Orbix Studio',
		) );
		$this->add_control( 'metric', array(
			'label' => esc_html__( 'Metric Value', 'aanur' ),
			'type' => Controls_Manager::TEXT,
			'default' => '212%',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$h = ! empty( $s['heading'] ) ? esc_html( $s['heading'] ) : 'What SaaS Teams Say About Working with Orbix Studio';
		$m = ! empty( $s['metric'] ) ? esc_html( $s['metric'] ) : '212%';
		?>
		<section class="section-brand"><div class="container"><div class="brand-wrap"><div class="text-block-680 center"><h2 class="heading-h2 text-black">What SaaS Teams Say About Working <span class="gradient-sweep-light">with Orbix Studio</span></h2></div><div class="brand-grid"><div class="brand-card-1"><div class="card-tag"><div class="text-small-16 text-white">Creative Team</div></div><div class="card-1-content"><div class="brand-card-header"><div class="heading-h3">35+</div><div class="text-large-20 font-500">Team members Across the World</div></div><div class="team-avatars-row"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab90951e4d07cddbb6d3505_div.team-small-card.avif" loading="lazy" width="40" height="40" alt="" class="team-small-card"/><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab909517eb59be05cc0a80b_div.team-small-card.avif" loading="lazy" width="40" height="40" alt="" class="team-small-card _2"/><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab90951807f9120f4f916f8_div.team-small-card.avif" loading="lazy" width="40" height="40" alt="" class="team-small-card _3"/><div class="team-avatar-count-wrap _4"><div class="team-avatar-count-text">+32</div></div></div></div></div><div class="brand-card-2"><div class="card-2-content"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab90c9c3f3896cc580914db_recycle-03.svg" loading="lazy" width="52" height="52" alt="" data-w-id="445dc670-5d59-9267-c4ae-b9ce9bb96c9f" style="-webkit-transform:translate3d(0, 0, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0deg) skew(0, 0);-moz-transform:translate3d(0, 0, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0deg) skew(0, 0);-ms-transform:translate3d(0, 0, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0deg) skew(0, 0);transform:translate3d(0, 0, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0deg) skew(0, 0)" class="recycle-03"/><div class="text-wrap-col"><div class="heading-h5">Simple pricing.
No surprises.</div><div class="text-small-16">50+ Brands launched.</div></div></div><a data-wf--button-primary--variant="no-icon" data-w-id="7932a02e-4821-1831-3e2f-e77c0516daf5" href="/pricing" class="primary-button w-variant-a5fb095b-f76d-7239-e061-7237f111f05c w-inline-block"><div class="button-content is-primary w-variant-a5fb095b-f76d-7239-e061-7237f111f05c"><div class="button-text">See pricing</div><div class="button-icon-wrap w-variant-a5fb095b-f76d-7239-e061-7237f111f05c"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a74856e579efb49ca9e51f1_arrow-up-right-01-stroke-sharp%20(1)%201%201.svg" loading="lazy" alt="" class="button-icon"/></div></div></a></div><div id="w-node-_445dc670-5d59-9267-c4ae-b9ce9bb96ca7-36355be4" class="brand-card-3"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab90f5204b9aed0dc8ce73f_Frame%202147260180%20(1).avif" loading="lazy" sizes="100vw" srcset="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab90f5204b9aed0dc8ce73f_Frame%202147260180%20(1)-p-500.avif 500w, https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab90f5204b9aed0dc8ce73f_Frame%202147260180%20(1).avif 560w" alt="Dark teal world map illustration made of subtle grid dots." class="card-3-image"/><div class="brand-card-content"><div class="bc-top"><h3 class="heading-h3 text-white"><?php echo $m; ?></h3><div class="text-small-16 text-white">Average Year-over-Year Client Growth</div></div><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6ab911162d8a7853709541a6_Logo%20Container.svg" loading="lazy" alt="Orbix Studio brand mark and wordmark logo." class="cb-logo"/></div></div></div></div></div></section>
		<?php
	}
}
