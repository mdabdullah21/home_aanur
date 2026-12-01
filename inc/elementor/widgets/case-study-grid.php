<?php
/**
 * Aanur Case Study Grid Widget
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Aanur_Case_Study_Grid_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-case-study-grid';
	}

	public function get_title() {
		return esc_html__( 'Aanur Case Study Grid', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return array( 'aanur' );
	}

	protected function register_controls() {
		// Section Header
		$this->start_controls_section(
			'section_header',
			array(
				'label' => esc_html__( 'Section Header', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => esc_html__( 'Section ID (Anchor)', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'work',
			)
		);

		$this->add_control(
			'section_title',
			array(
				'label'   => esc_html__( 'Section Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Selected work',
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => esc_html__( 'Heading Tag', 'aanur' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'h2' => 'H2',
					'h3' => 'H3',
					'h1' => 'H1',
				),
				'default' => 'h2',
			)
		);

		$this->add_control(
			'all_link_text',
			array(
				'label'   => esc_html__( 'Archive Link Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'All case studies',
			)
		);

		$this->add_control(
			'all_link_url',
			array(
				'label'   => esc_html__( 'Archive Link URL', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#work' ),
			)
		);

		$this->add_control(
			'layout_style',
			array(
				'label'   => esc_html__( 'Card Layout Style', 'aanur' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'light_scroll' => esc_html__( 'Browser Mockup & Hover-Scroll (Light)', 'aanur' ),
					'classic'      => esc_html__( 'Classic Dark Grid', 'aanur' ),
				),
				'default' => 'light_scroll',
			)
		);

		$this->end_controls_section();

		// Case Studies Repeater
		$this->start_controls_section(
			'section_cases',
			array(
				'label' => esc_html__( 'Case Studies', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Project Title', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Ledgerly',
			)
		);

		$repeater->add_control(
			'subtitle',
			array(
				'label'   => esc_html__( 'Subtitle / Scope', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Finance dashboard for a fintech startup',
			)
		);

		$repeater->add_control(
			'tags',
			array(
				'label'       => esc_html__( 'Tags (Comma-separated)', 'aanur' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Product design, Design system',
				'description' => esc_html__( 'Separate multiple tags with a comma', 'aanur' ),
			)
		);

		$repeater->add_control(
			'domain_badge',
			array(
				'label'   => esc_html__( 'Domain / URL Badge', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'project.com',
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Featured Image / Screenshot', 'aanur' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);

		$repeater->add_control(
			'fallback_image_name',
			array(
				'label'       => esc_html__( 'Demo Image Filename', 'aanur' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'audit-shortcut.jpg',
				'description' => esc_html__( 'Used if no media image is selected.', 'aanur' ),
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Live Site / Project Link', 'aanur' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#work' ),
			)
		);

		$repeater->add_control(
			'col_span',
			array(
				'label'   => esc_html__( 'Grid Column Span (Classic Mode)', 'aanur' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'c5'  => 'Span 5 (approx 42%)',
					'c7'  => 'Span 7 (approx 58%)',
					'c12' => 'Span 12 (Full width)',
					'c6'  => 'Span 6 (Half width)',
				),
				'default' => 'c7',
			)
		);

		$repeater->add_control(
			'card_height',
			array(
				'label'   => esc_html__( 'Card Height', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '560px',
			)
		);

		$repeater->add_control(
			'bg_color',
			array(
				'label'   => esc_html__( 'Image Container Background', 'aanur' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#E8E3D9',
			)
		);

		$this->add_control(
			'case_studies',
			array(
				'label'       => esc_html__( 'Projects List', 'aanur' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'title'               => 'Audit Shortcut',
						'subtitle'            => 'Automated compliance & audit SaaS platform',
						'tags'                => 'SaaS Platform, Next.js & Cloud',
						'domain_badge'        => 'auditshortcut.com',
						'fallback_image_name' => 'audit-shortcut.jpg',
						'link'                => array( 'url' => 'https://auditshortcut.com' ),
						'col_span'            => 'c7',
						'card_height'         => '560px',
						'bg_color'            => '#E8E3D9',
					),
					array(
						'title'               => 'Golden Grove',
						'subtitle'            => 'Functional wellness beverage & e-commerce brand',
						'tags'                => 'E-commerce, Shopify & Branding',
						'domain_badge'        => 'goldengrove.co',
						'fallback_image_name' => 'golden-grove.jpg',
						'link'                => array( 'url' => 'https://goldengrove.co' ),
						'col_span'            => 'c5',
						'card_height'         => '560px',
						'bg_color'            => '#DCE4EE',
					),
					array(
						'title'               => 'Aura Beauty',
						'subtitle'            => 'Aesthetic skincare & salon booking platform',
						'tags'                => 'Booking System, UI/UX Design',
						'domain_badge'        => 'aurabeautyspa.com',
						'fallback_image_name' => 'beauty-skincare.jpg',
						'link'                => array( 'url' => 'https://aurabeautyspa.com' ),
						'col_span'            => 'c5',
						'card_height'         => '460px',
						'bg_color'            => '#0E2A23',
					),
					array(
						'title'               => 'Electric Pro',
						'subtitle'            => 'Commercial & residential electrical services portal',
						'tags'                => 'Service Portal, WordPress',
						'domain_badge'        => 'electricsolution.io',
						'fallback_image_name' => 'electrical-services.jpg',
						'link'                => array( 'url' => 'https://electricsolution.io' ),
						'col_span'            => 'c7',
						'card_height'         => '460px',
						'bg_color'            => '#1B1D22',
					),
					array(
						'title'               => 'Colorado Roofing',
						'subtitle'            => 'High-conversion roofing & exterior contractor site',
						'tags'                => 'Local SEO, High-Converting Web',
						'domain_badge'        => 'coloradoroofing.com',
						'fallback_image_name' => 'roofing-exterior.jpg',
						'link'                => array( 'url' => 'https://coloradoroofing.com' ),
						'col_span'            => 'c12',
						'card_height'         => '520px',
						'bg_color'            => '#E6E9EF',
					),
					array(
						'title'               => 'Magical Forest Resort',
						'subtitle'            => 'Eco-luxury cabin booking & retreat hospitality site',
						'tags'                => 'Hospitality, Custom Booking',
						'domain_badge'        => 'magicalforestresort.com',
						'fallback_image_name' => 'magical-resort.jpg',
						'link'                => array( 'url' => 'https://magicalforestresort.com' ),
						'col_span'            => 'c12',
						'card_height'         => '520px',
						'bg_color'            => '#E6E9EF',
					),
				),
				'title_field' => '{{{ title }}} ({{{ domain_badge }}})',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$section_id   = ! empty( $settings['section_id'] ) ? esc_attr( $settings['section_id'] ) : 'work';
		$title_tag    = ! empty( $settings['heading_tag'] ) ? esc_attr( $settings['heading_tag'] ) : 'h2';
		$all_url      = ! empty( $settings['all_link_url']['url'] ) ? esc_url( $settings['all_link_url']['url'] ) : '#work';
		$layout_style = ! empty( $settings['layout_style'] ) ? $settings['layout_style'] : 'light_scroll';

		if ( 'light_scroll' === $layout_style ) :
			if ( '#work' === $all_url && function_exists( 'aanur_section_url' ) ) {
				$all_url = aanur_section_url( 'work', '#work' );
			}
		?>
		<section id="<?php echo $section_id; ?>" class="wrap aanur-light-section">
			<div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 24px; flex-wrap: wrap; margin-bottom: 40px;">
				<<?php echo $title_tag; ?> class="d" style="margin: 0; font-size: clamp(40px, 5vw, 64px); font-weight: 700; line-height: 1; color: #0B0D12;">
					<?php echo esc_html( $settings['section_title'] ); ?>
				</<?php echo $title_tag; ?>>

				<?php if ( ! empty( $settings['all_link_text'] ) ) : ?>
				<a href="<?php echo esc_url( $all_url ); ?>" class="aanur-light-inline-link" style="font-size: 15px; font-weight: 600; border-bottom: 2px solid #D94312; color: #0B0D12; text-decoration: none;">
					<?php echo esc_html( $settings['all_link_text'] ); ?> &rarr;
				</a>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $settings['case_studies'] ) ) : ?>
			<div class="aanur-light-work-grid">
				<?php
				foreach ( $settings['case_studies'] as $item ) :
					$card_url = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '#work';
					$img_url  = '';
					if ( ! empty( $item['image']['url'] ) ) {
						$img_url = esc_url( $item['image']['url'] );
					} elseif ( ! empty( $item['fallback_image_name'] ) ) {
						$fn = $item['fallback_image_name'];
						if ( file_exists( AANUR_DIR . '/assets/images/case-studies/' . $fn ) ) {
							$img_url = AANUR_URI . '/assets/images/case-studies/' . esc_attr( $fn );
						} elseif ( file_exists( AANUR_DIR . '/assets/images/' . $fn ) ) {
							$img_url = AANUR_URI . '/assets/images/' . esc_attr( $fn );
						} else {
							$img_url = AANUR_URI . '/assets/images/case-studies/' . esc_attr( $fn );
						}
					}
					$url_badge = ! empty( $item['domain_badge'] ) ? $item['domain_badge'] : parse_url( $card_url, PHP_URL_HOST );
					if ( empty( $url_badge ) ) {
						$url_badge = 'project.com';
					}

					$tags = array();
					if ( ! empty( $item['tags'] ) ) {
						$tags = array_map( 'trim', explode( ',', $item['tags'] ) );
					}
					?>
					<article class="aanur-light-work-card">
						<a href="<?php echo $card_url; ?>" class="aanur-case-mockup-frame" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $item['title'] . ' - ' . $url_badge ); ?>">
							<div class="aanur-case-browser-bar">
								<span class="aanur-case-dot dot-red"></span>
								<span class="aanur-case-dot dot-yellow"></span>
								<span class="aanur-case-dot dot-green"></span>
								<span class="aanur-case-url-badge"><?php echo esc_html( $url_badge ); ?></span>
								<span class="aanur-case-external-icon">↗</span>
							</div>
							<div class="aanur-case-scroll-viewport">
								<img src="<?php echo esc_url( $img_url ); ?>" 
								     alt="<?php echo esc_attr( $item['title'] . ' - ' . $item['subtitle'] ); ?>" 
								     class="aanur-case-scroll-img" 
								     loading="lazy" 
								     decoding="async"
								     width="1200" 
								     height="3000">
								<div class="aanur-case-scroll-hint">
									<span>Hover to scroll</span> ↓
								</div>
							</div>
						</a>
						<div class="aanur-case-meta">
							<div style="flex: 1; min-width: 240px;">
								<a href="<?php echo $card_url; ?>" target="_blank" rel="noopener noreferrer" style="text-decoration: none; color: inherit;">
									<span class="d aanur-case-title"><?php echo esc_html( $item['title'] ); ?></span>
								</a>
								<span class="aanur-case-desc"><?php echo esc_html( $item['subtitle'] ); ?></span>
							</div>
							<?php if ( ! empty( $tags ) ) : ?>
							<div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
								<?php foreach ( $tags as $tag_item ) : ?>
									<span class="tag"><?php echo esc_html( $tag_item ); ?></span>
								<?php endforeach; ?>
							</div>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</section>
		<?php else : ?>
		<section id="<?php echo $section_id; ?>" class="wrap aanur-case-study-section">
			<div class="aanur-section-header-flex">
				<<?php echo $title_tag; ?> class="aanur-section-heading">
					<?php echo esc_html( $settings['section_title'] ); ?>
				</<?php echo $title_tag; ?>>

				<?php if ( ! empty( $settings['all_link_text'] ) ) : ?>
				<a href="<?php echo $all_url; ?>" class="link">
					<?php echo esc_html( $settings['all_link_text'] ); ?>
				</a>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $settings['case_studies'] ) ) : ?>
			<div class="g12 aanur-case-study-grid">
				<?php
				foreach ( $settings['case_studies'] as $item ) :
					$col_span = ! empty( $item['col_span'] ) ? esc_attr( $item['col_span'] ) : 'c7';
					$height   = ! empty( $item['card_height'] ) ? esc_attr( $item['card_height'] ) : '560px';
					$bg_color = ! empty( $item['bg_color'] ) ? esc_attr( $item['bg_color'] ) : '#E8E3D9';
					$card_url = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '#work';

					// Image resolution: media library upload or fallback
					$img_url = '';
					if ( ! empty( $item['image']['url'] ) ) {
						$img_url = esc_url( $item['image']['url'] );
					} elseif ( ! empty( $item['fallback_image_name'] ) ) {
						$fn = $item['fallback_image_name'];
						if ( file_exists( AANUR_DIR . '/assets/images/case-studies/' . $fn ) ) {
							$img_url = AANUR_URI . '/assets/images/case-studies/' . esc_attr( $fn );
						} elseif ( file_exists( AANUR_DIR . '/assets/images/' . $fn ) ) {
							$img_url = AANUR_URI . '/assets/images/' . esc_attr( $fn );
						} else {
							$img_url = AANUR_URI . '/assets/images/case-studies/' . esc_attr( $fn );
						}
					}

					$tags = array();
					if ( ! empty( $item['tags'] ) ) {
						$tags = array_map( 'trim', explode( ',', $item['tags'] ) );
					}
					?>
					<article class="<?php echo $col_span; ?> aanur-case-card">
						<a href="<?php echo $card_url; ?>" class="wimg aanur-case-thumb" style="height: <?php echo $height; ?>; background: <?php echo $bg_color; ?>">
							<img src="<?php echo $img_url; ?>" alt="<?php echo esc_attr( $item['title'] . ': ' . $item['subtitle'] ); ?>" loading="lazy" width="1200" height="800">
						</a>
						<div class="aanur-case-meta-row">
							<div class="aanur-case-titles">
								<h3 class="aanur-case-title"><?php echo esc_html( $item['title'] ); ?></h3>
								<p class="aanur-case-desc"><?php echo esc_html( $item['subtitle'] ); ?></p>
							</div>
							<?php if ( ! empty( $tags ) ) : ?>
							<div class="aanur-case-tags">
								<?php foreach ( $tags as $tag_item ) : ?>
									<span class="tag"><?php echo esc_html( $tag_item ); ?></span>
								<?php endforeach; ?>
							</div>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</section>
		<?php
		endif;
	}
}
