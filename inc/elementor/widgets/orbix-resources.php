<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Aanur_Orbix_Resources_Widget extends Widget_Base {
	public function get_name() { return 'aanur-orbix-resources'; }
	public function get_title() { return esc_html__( 'Orbix: Blog Insights', 'aanur' ); }
	public function get_icon() { return 'eicon-post-list'; }
	public function get_categories() { return array( 'aanur-orbix', 'aanur' ); }

	protected function register_controls() {
		$this->start_controls_section( 'sec_res', array( 'label' => esc_html__( 'Blog Settings', 'aanur' ) ) );
		$this->add_control( 'heading', array(
			'label' => esc_html__( 'Section Title', 'aanur' ),
			'type' => Controls_Manager::TEXT,
			'default' => 'Get deeper insights, tips, and real talk from the blog.',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$h = ! empty( $s['heading'] ) ? esc_html( $s['heading'] ) : 'Get deeper insights, tips, and real talk from the blog.';
		?>
		<section class="resources-section hide-on-mobile"><div class="w-layout-blockcontainer container w-container"><div class="resources-wrap"><div class="text-block-680 center"><h2 class="heading-h2 text-black">Get deeper insights, tips, and real talk <span class="gradient-sweep-light">from the blog.</span></h2></div><div class="w-dyn-list"><div role="list" class="resources-grid w-dyn-items"><div role="listitem" class="w-dyn-item"><a data-w-id="98b4f59a-178f-bb23-45a7-4de6d1902718" href="/blogs/most-popular-ai-tools-in-2026" class="merge-content-wrap w-inline-block"><div class="resources-image-wrap"><img src="https://cdn.prod.website-files.com/67606ff9d09849232cfa0232/6b03d87226d1b45d7cbb4363_Most%20Popular%20AI%20Tools%20411%20%C3%97%20308.avif" alt="Most Popular AI Tools in 2026: The Top 10 and What Each One Does" fetchpriority="high" class="story-image"/></div><div class="resources-card-info"><div class="meta-info-wrap"><div class="blog-category-meta"><div class="text-small-16 text-black">AI</div></div><div class="read-time"><div class="text-small-16 text-black">20 min</div></div></div></div><div class="resources-details"><h3 class="resources-title">Most Popular AI Tools in 2026: The Top 10 and What Each One Does</h3><div class="details-text">The most popular AI tools in 2026, ranked by real traffic. See what ChatGPT, Gemini, Claude, and 7 more do best, plus the fastest risers and free options.</div></div></a></div><div role="listitem" class="w-dyn-item"><a data-w-id="98b4f59a-178f-bb23-45a7-4de6d1902718" href="/blogs/what-is-rag" class="merge-content-wrap w-inline-block"><div class="resources-image-wrap"><img src="https://cdn.prod.website-files.com/67606ff9d09849232cfa0232/6afec104b6061d780e5799aa_Retrieval-Augmented%20Generation%20Explained%20411%20%C3%97%20307.avif" alt="Retrieval-Augmented Generation Explained 1" fetchpriority="high" class="story-image"/></div><div class="resources-card-info"><div class="meta-info-wrap"><div class="blog-category-meta"><div class="text-small-16 text-black">AI</div></div><div class="read-time"><div class="text-small-16 text-black">15 min</div></div></div></div><div class="resources-details"><h3 class="resources-title">What Is RAG? Retrieval-Augmented Generation Explained</h3><div class="details-text">What is RAG in AI? Learn how retrieval-augmented generation works, RAG vs fine-tuning, real examples, limits, and security risks, explained for beginners.</div></div></a></div><div role="listitem" class="w-dyn-item"><a data-w-id="98b4f59a-178f-bb23-45a7-4de6d1902718" href="/blogs/what-is-an-api" class="merge-content-wrap w-inline-block"><div class="resources-image-wrap"><img src="https://cdn.prod.website-files.com/67606ff9d09849232cfa0232/6afd81da3dacc56a0b5e1d86_What%20Is%20an%20API%20411%20%C3%97%20307.avif" alt="Glowing blue glass bridge connecting two dark sci-fi towers, with the title “What Is an API?”" fetchpriority="high" class="story-image"/></div><div class="resources-card-info"><div class="meta-info-wrap"><div class="blog-category-meta"><div class="text-small-16 text-black">AI</div></div><div class="read-time"><div class="text-small-16 text-black">17 min</div></div></div></div><div class="resources-details"><h3 class="resources-title">What Is an API? Understanding How APIs Work in Modern Applications</h3><div class="details-text">Learn what an API is, how it works, and how applications exchange data. Explore API types, real-world examples, requests, responses, and integrations.</div></div></a></div></div></div><a data-wf--button-primary--variant="no-icon" data-w-id="7932a02e-4821-1831-3e2f-e77c0516daf5" href="/blogs" class="primary-button w-variant-a5fb095b-f76d-7239-e061-7237f111f05c w-inline-block"><div class="button-content is-primary w-variant-a5fb095b-f76d-7239-e061-7237f111f05c"><div class="button-text">View All Blog</div><div class="button-icon-wrap w-variant-a5fb095b-f76d-7239-e061-7237f111f05c"><img src="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a74856e579efb49ca9e51f1_arrow-up-right-01-stroke-sharp%20(1)%201%201.svg" loading="lazy" alt="" class="button-icon"/></div></div></a></div></div></section>
		<?php
	}
}
