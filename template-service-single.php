<?php
/**
 * Template Name: Aanur Single Service (SEO & Reviews)
 * Template Post Type: page
 *
 * Senior Editorial Light design for individual service pages
 * with Schema.org JSON-LD, browser-framed case proof, verified reviews & FAQs.
 *
 * @package Aanur
 */

get_header();

if ( class_exists( '\Elementor\Plugin' ) && ( \Elementor\Plugin::$instance->preview->is_preview_mode() || \Elementor\Plugin::$instance->db->is_built_with_elementor( get_the_ID() ) ) ) {
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
} else {

global $post;
$slug = $post->post_name;

// Resolve service configuration based on slug or fallback to ui-ux-design
$service = aanur_get_service_config( $slug );
if ( empty( $service['title'] ) ) {
	$service = aanur_get_service_config( 'ui-ux-design' );
}

$reviews_data = aanur_get_service_reviews( get_the_ID(), $slug );

// Output Schema.org JSON-LD structured data for Google Search rich snippets
aanur_render_service_jsonld( $service, $reviews_data, get_permalink() );
?>

<main id="primary" class="aanur-light-main">

	<!-- 1. Senior Editorial Service Hero -->
	<header class="aanur-sub-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>

			<div class="aanur-sub-hero-top">
				<div style="flex: 2 1 480px;">
					<div style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap; margin-bottom: 16px;">
						<span class="aanur-sub-eyebrow" style="margin-bottom: 0;">
							<span class="aanur-sub-eyebrow-dot"></span>
							<?php echo wp_kses_post( $service['hero_badge'] ); ?>
						</span>
						<a href="#reviews" class="aanur-rating-pill" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 999px; background: #FFFFFF; border: 1px solid #E4E3DE; min-height: 44px; text-decoration: none; color: #0B0D12;">
							<span style="color: #D94312; font-size: 15px;" aria-hidden="true">&#9733;</span>
							<strong style="font-size: 14px;"><?php echo esc_html( $reviews_data['average'] ); ?></strong>
							<span style="font-size: 14px; color: #4A4F5C;">(<?php echo esc_html( $reviews_data['total'] ); ?> reviews)</span>
						</a>
					</div>

					<h1 class="aanur-sub-hero-title" style="max-width: 14ch;">
						<?php echo esc_html( rtrim( $service['title'], '.' ) ); ?><span style="color: #B8340A;">.</span>
					</h1>

					<p class="aanur-sub-lead" style="margin-top: 24px; max-width: 60ch;">
						<?php echo esc_html( $service['lead'] ); ?>
					</p>
				</div>

				<div class="aanur-sub-hero-rail">
					<div class="aanur-light-card">
						<span style="font-size: 14px; font-weight: 600; color: #B8340A; display: block; margin-bottom: 8px;">
							<?php esc_html_e( 'Fixed-Scope Sprint', 'aanur' ); ?>
						</span>
						<h2 class="d" style="margin: 0 0 10px; font-size: 22px; font-weight: 700; color: #0B0D12;">
							<?php esc_html_e( 'Direct senior maker access', 'aanur' ); ?>
						</h2>
						<p style="font-size: 15px; color: #4A4F5C; line-height: 1.6; margin: 0 0 20px;">
							<?php esc_html_e( 'Speak directly with our product lead. Receive a scoped timeline and architecture roadmap within 24 hours.', 'aanur' ); ?>
						</p>
						<div style="display: flex; flex-direction: column; gap: 10px;">
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="aanur-btn-primary-light" style="width: 100%;">
								<?php esc_html_e( 'Book a discovery call →', 'aanur' ); ?>
							</a>
							<?php
							if ( function_exists( 'aanur_whatsapp_quick_pill' ) ) {
								aanur_whatsapp_quick_pill(
									__( 'Quick Chat · WhatsApp', 'aanur' ),
									sprintf( __( 'Hi Aanur Studio! I would like to discuss %s.', 'aanur' ), $service['title'] ),
									'light'
								);
							}
							?>
							<a href="#reviews" class="aanur-btn-outline-light" style="width: 100%;">
								<?php esc_html_e( 'Read verified client reviews ↓', 'aanur' ); ?>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<!-- 2. Core Deliverables Grid -->
	<section class="wrap" style="margin-top: 80px;" aria-label="<?php esc_attr_e( 'Core Deliverables', 'aanur' ); ?>">
		<div class="aanur-section-head-split">
			<div>
				<span style="font-size: 14px; font-weight: 600; color: #B8340A;"><?php esc_html_e( 'Core Deliverables', 'aanur' ); ?></span>
				<h2 class="aanur-section-display" style="margin-top: 8px;">
					<?php esc_html_e( 'What we build &amp; ship', 'aanur' ); ?><span style="color: #B8340A;">.</span>
				</h2>
			</div>
			<p style="margin: 0; max-width: 48ch; font-size: 16px; color: #4A4F5C; line-height: 1.6;">
				<?php echo esc_html( $service['description'] ); ?>
			</p>
		</div>

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
			<?php foreach ( $service['deliverables'] as $idx => $deliv ) :
				$num = str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT );
			?>
			<div class="aanur-light-card" style="padding: 28px; display: flex; flex-direction: column; justify-content: space-between; gap: 14px;">
				<div style="display: flex; align-items: center; justify-content: space-between;">
					<span style="font-size: 14px; font-weight: 700; color: #B8340A;"><?php echo esc_html( $num ); ?></span>
					<span style="color: #166534; font-weight: 700; font-size: 16px;" aria-hidden="true">&#10003;</span>
				</div>
				<p style="margin: 0; font-size: 16px; font-weight: 600; color: #0B0D12; line-height: 1.5;">
					<?php echo esc_html( $deliv ); ?>
				</p>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 3. Signature Dark Contrast Methodology Band -->
	<section class="wrap" style="margin-top: 88px;" aria-label="<?php esc_attr_e( 'Execution Methodology', 'aanur' ); ?>">
		<div class="aanur-dark-band">
			<div class="aanur-section-head-split" style="margin-bottom: 40px;">
				<div>
					<span style="font-size: 14px; font-weight: 600; color: #D94312;"><?php esc_html_e( 'Methodology', 'aanur' ); ?></span>
					<h2 class="d" style="margin: 8px 0 0; font-size: clamp(32px, 4vw, 48px); font-weight: 700; line-height: 1.05; color: #F4F3EF;">
						<?php esc_html_e( 'How we execute this discipline', 'aanur' ); ?><span style="color: #D94312;">.</span>
					</h2>
				</div>
				<p style="margin: 0; max-width: 44ch; font-size: 15px; color: #AEB7C8; line-height: 1.6;">
					<?php esc_html_e( 'A four-phase cadence with weekly recorded demos, shared Notion milestones, and clean handoff.', 'aanur' ); ?>
				</p>
			</div>

			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">
				<?php foreach ( $service['process'] as $prc ) : ?>
				<div class="aanur-dark-band-surface">
					<span style="font-size: 14px; font-weight: 700; color: #D94312;"><?php echo esc_html( $prc['step'] ); ?></span>
					<h3 class="d" style="margin: 12px 0 10px; font-size: 20px; font-weight: 700; color: #F4F3EF;">
						<?php echo esc_html( $prc['title'] ); ?>
					</h3>
					<p style="margin: 0; font-size: 15px; color: #AEB7C8; line-height: 1.6;">
						<?php echo esc_html( $prc['desc'] ); ?>
					</p>
				</div>
				<?php endforeach; ?>
			</div>

			<div style="margin-top: 36px; padding-top: 28px; border-top: 1px solid #262A35; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
				<span style="font-size: 14px; font-weight: 600; color: #AEB7C8;"><?php esc_html_e( 'Core Stack &amp; Tooling:', 'aanur' ); ?></span>
				<div style="display: flex; gap: 10px; flex-wrap: wrap;">
					<?php foreach ( $service['tools'] as $tool ) : ?>
					<span style="font-size: 14px; padding: 6px 14px; border-radius: 999px; border: 1px solid #343946; color: #F4F3EF; background: #12151C;">
						<?php echo esc_html( $tool ); ?>
					</span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- 4. Proof of Craft (Browser Mockup Cards matching Homepage) -->
	<?php if ( ! empty( $service['case_studies'] ) ) : ?>
	<section class="wrap" style="margin-top: 88px;" aria-label="<?php esc_attr_e( 'Featured Client Work', 'aanur' ); ?>">
		<div class="aanur-section-head-split">
			<div>
				<span style="font-size: 14px; font-weight: 600; color: #B8340A;"><?php esc_html_e( 'Proof of Craft', 'aanur' ); ?></span>
				<h2 class="aanur-section-display" style="margin-top: 8px;">
					<?php esc_html_e( 'Live launches from this discipline', 'aanur' ); ?><span style="color: #B8340A;">.</span>
				</h2>
			</div>
			<a href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>" class="aanur-light-inline-link" style="font-size: 15px; font-weight: 600; border-bottom: 2px solid #D94312;">
				<?php esc_html_e( 'View all selected work →', 'aanur' ); ?>
			</a>
		</div>

		<div class="aanur-light-work-grid">
			<?php foreach ( $service['case_studies'] as $cs ) :
				$cs_url      = ! empty( $cs['url'] ) ? $cs['url'] : aanur_section_url( 'work', '#work' );
				$is_external = ! empty( $cs['external'] );
				$target_attr = $is_external ? ' target="_blank" rel="noopener noreferrer"' : '';
				$badge_host  = wp_parse_url( $cs_url, PHP_URL_HOST ) ?: 'aanur.com';
			?>
			<article class="aanur-light-work-card">
				<a href="<?php echo esc_url( $cs_url ); ?>"<?php echo $target_attr; ?> class="aanur-case-mockup-frame" aria-label="<?php echo esc_attr( $cs['title'] ); ?>">
					<div class="aanur-case-browser-bar">
						<span class="aanur-case-dot dot-red"></span>
						<span class="aanur-case-dot dot-yellow"></span>
						<span class="aanur-case-dot dot-green"></span>
						<span class="aanur-case-url-badge"><?php echo esc_html( $badge_host ); ?></span>
						<span class="aanur-case-external-icon">&#8599;</span>
					</div>
					<div class="aanur-case-scroll-viewport">
						<img src="<?php echo esc_url( AANUR_URI . '/assets/images/' . $cs['img'] ); ?>"
						     alt="<?php echo esc_attr( $cs['title'] . ' — ' . $cs['desc'] ); ?>"
						     class="aanur-case-scroll-img"
						     loading="lazy"
						     decoding="async"
						     width="1200"
						     height="3000">
						<div class="aanur-case-scroll-hint">
							<span><?php esc_html_e( 'Hover to scroll', 'aanur' ); ?></span> &darr;
						</div>
					</div>
				</a>
				<div class="aanur-case-meta">
					<div style="flex: 1; min-width: 240px;">
						<a href="<?php echo esc_url( $cs_url ); ?>"<?php echo $target_attr; ?> style="text-decoration: none; color: inherit;">
							<span class="d aanur-case-title"><?php echo esc_html( $cs['title'] ); ?></span>
						</a>
						<span class="aanur-case-desc"><?php echo esc_html( $cs['desc'] ); ?></span>
					</div>
					<div style="display: flex; gap: 8px; flex-wrap: wrap;">
						<span class="tag"><?php echo esc_html( $cs['tag'] ); ?></span>
					</div>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- 5. Verified Client Reviews Hub -->
	<section id="reviews" class="wrap aanur-reviews-hub-section" style="margin-top: 88px;" aria-label="<?php esc_attr_e( 'Client Reviews', 'aanur' ); ?>">
		<div class="aanur-section-head-split">
			<div>
				<span style="font-size: 14px; font-weight: 600; color: #B8340A;"><?php esc_html_e( 'Verified Client Feedback', 'aanur' ); ?></span>
				<h2 class="aanur-section-display" style="margin-top: 8px;">
					<?php printf( esc_html__( 'Reviews for %s', 'aanur' ), esc_html( $service['title'] ) ); ?><span style="color: #B8340A;">.</span>
				</h2>
			</div>
			<button type="button" class="aanur-btn-outline-light aanur-open-review-modal-btn" aria-haspopup="dialog" aria-controls="aanur-review-modal">
				<span style="color: #D94312;">&#9733;</span> <?php esc_html_e( 'Write a client review', 'aanur' ); ?>
			</button>
		</div>

		<!-- Aggregate Score & Rating Breakdown -->
		<div class="aanur-light-card" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 36px; align-items: center;">
			<div>
				<div style="display: flex; align-items: baseline; gap: 10px;">
					<span class="d" style="font-size: 56px; font-weight: 700; line-height: 1; color: #0B0D12;"><?php echo esc_html( $reviews_data['average'] ); ?></span>
					<span style="font-size: 18px; color: #4A4F5C; font-weight: 600;">/ 5.0</span>
				</div>
				<div style="color: #D94312; font-size: 20px; margin: 10px 0;" aria-label="<?php printf( esc_attr__( 'Rated %s out of 5 stars', 'aanur' ), esc_attr( $reviews_data['average'] ) ); ?>">
					&#9733;&#9733;&#9733;&#9733;&#9733;
				</div>
				<p style="margin: 0; font-size: 15px; color: #4A4F5C; line-height: 1.6;">
					<?php printf( esc_html__( 'Based on %s verified client engagements across the US, UK, Canada, Australia &amp; Europe.', 'aanur' ), '<strong style="color: #0B0D12;">' . esc_html( $reviews_data['total'] ) . '</strong>' ); ?>
				</p>
			</div>

			<div>
				<h3 style="font-size: 16px; font-weight: 600; color: #0B0D12; margin: 0 0 16px;">
					<?php esc_html_e( 'Rating Breakdown', 'aanur' ); ?>
				</h3>
				<div class="aanur-rating-bars-list">
					<?php for ( $star = 5; $star >= 1; $star-- ) :
						$pct = isset( $reviews_data['breakdown'][ $star ] ) ? $reviews_data['breakdown'][ $star ] : 0;
					?>
					<div class="aanur-rating-bar-row">
						<span class="aanur-bar-star-label" style="font-size: 14px; color: #0B0D12;"><?php echo esc_html( $star ); ?> <?php esc_html_e( 'Stars', 'aanur' ); ?></span>
						<div class="aanur-bar-track" style="background: #EDECE6;">
							<div class="aanur-bar-fill" style="width: <?php echo esc_attr( $pct ); ?>%; background: #D94312;"></div>
						</div>
						<span class="aanur-bar-percent" style="font-size: 14px; color: #4A4F5C;"><?php echo esc_html( $pct ); ?>%</span>
					</div>
					<?php endfor; ?>
				</div>
			</div>
		</div>

		<!-- Reviews Grid -->
		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 24px;">
			<?php foreach ( $reviews_data['reviews'] as $rev ) : ?>
			<article class="aanur-light-card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 16px;">
				<div>
					<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
						<span style="color: #D94312; font-size: 15px;">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
						<span style="font-size: 14px; color: #4A4F5C;"><?php echo esc_html( $rev['date'] ); ?></span>
					</div>
					<h4 class="d" style="margin: 0 0 10px; font-size: 19px; font-weight: 700; color: #0B0D12; line-height: 1.3;">
						&ldquo;<?php echo esc_html( $rev['title'] ); ?>&rdquo;
					</h4>
					<p style="margin: 0; font-size: 15px; line-height: 1.65; color: #3A3F4B;">
						<?php echo esc_html( $rev['content'] ); ?>
					</p>
				</div>

				<div style="padding-top: 16px; border-top: 1px solid #E4E3DE; display: flex; align-items: center; gap: 12px;">
					<div style="width: 40px; height: 40px; border-radius: 50%; background: #EDECE6; color: #0B0D12; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0;">
						<?php echo esc_html( $rev['initials'] ); ?>
					</div>
					<div>
						<strong style="display: block; font-size: 14px; color: #0B0D12;"><?php echo esc_html( $rev['name'] ); ?></strong>
						<span style="display: block; font-size: 14px; color: #4A4F5C;">
							<?php echo esc_html( $rev['role'] ); ?><?php if ( ! empty( $rev['company'] ) ) : ?> &middot; <?php echo esc_html( $rev['company'] ); ?><?php endif; ?>
						</span>
					</div>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- Review Submission Modal Popup -->
	<div id="aanur-review-modal" class="aanur-modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="aanur-modal-title">
		<div class="aanur-modal-overlay" data-close-modal></div>
		<div class="aanur-modal-dialog">
			<div class="aanur-modal-header">
				<div>
					<span class="label" style="color: #B8340A; font-size: 14px;"><?php esc_html_e( 'Share Your Experience', 'aanur' ); ?></span>
					<h3 id="aanur-modal-title" style="font-size: 22px; font-weight: 600; color: #0B0D12; margin: 4px 0 0; letter-spacing: -0.02em;">
						<?php esc_html_e( 'Submit a Verified Client Review', 'aanur' ); ?>
					</h3>
				</div>
				<button type="button" class="aanur-modal-close-btn" aria-label="<?php esc_attr_e( 'Close review dialog', 'aanur' ); ?>" data-close-modal>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
						<line x1="18" y1="6" x2="6" y2="18"></line>
						<line x1="6" y1="6" x2="18" y2="18"></line>
					</svg>
				</button>
			</div>

			<div class="aanur-modal-body">
				<div class="g12" style="gap: 28px;">
					<div class="c4 aanur-submit-review-info" style="border-right: 1px solid #E4E3DE; padding-right: 20px;">
						<p style="color: #4A4F5C; font-size: 14px; line-height: 1.6; margin: 0 0 18px;">
							<?php esc_html_e( 'Have you partnered with Aanur Studio for this service? We value your transparent feedback.', 'aanur' ); ?>
						</p>
						<div class="aanur-review-criteria-box" style="padding: 16px; background: #FFFFFF; border: 1px solid #E4E3DE; border-radius: 12px;">
							<p class="label" style="color: #0B0D12; margin-bottom: 8px; font-size: 14px;"><?php esc_html_e( 'Helpful Review Checklist:', 'aanur' ); ?></p>
							<ul class="aanur-check-list" style="margin-top: 6px; font-size: 14px; line-height: 1.6; color: #3A3F4B;">
								<li>Tangible business outcomes &amp; metrics</li>
								<li>Sprint demos &amp; asynchronous communication</li>
								<li>Code quality, design fidelity &amp; reliability</li>
							</ul>
						</div>
					</div>

					<div class="c8 aanur-submit-review-form-col">
						<form class="aanur-ajax-review-form" method="post" action="#">
							<input type="hidden" name="post_id" value="<?php echo esc_attr( get_the_ID() ); ?>">
							<div class="aanur-form-group">
								<label class="label" style="display: block; margin-bottom: 6px; color: #0B0D12; font-size: 14px;">
									<?php esc_html_e( 'Your Rating *', 'aanur' ); ?>
								</label>
								<div class="aanur-star-picker" role="radiogroup" aria-label="<?php esc_attr_e( 'Choose star rating', 'aanur' ); ?>">
									<button type="button" class="aanur-star-btn is-active" data-value="1" aria-label="1 star">&#9733;</button>
									<button type="button" class="aanur-star-btn is-active" data-value="2" aria-label="2 stars">&#9733;</button>
									<button type="button" class="aanur-star-btn is-active" data-value="3" aria-label="3 stars">&#9733;</button>
									<button type="button" class="aanur-star-btn is-active" data-value="4" aria-label="4 stars">&#9733;</button>
									<button type="button" class="aanur-star-btn is-active" data-value="5" aria-label="5 stars">&#9733;</button>
									<span class="aanur-star-rating-text">5.0 / 5.0 (Exceptional)</span>
								</div>
								<input type="hidden" name="rating" id="review-rating-input" value="5">
							</div>

							<div class="g12" style="margin-top: 14px;">
								<div class="c6 aanur-field-wrap">
									<label for="review-author" class="label" style="font-size: 14px;"><?php esc_html_e( 'Your Full Name *', 'aanur' ); ?></label>
									<input type="text" id="review-author" name="name" required placeholder="e.g. Sarah Connor" class="aanur-input">
								</div>
								<div class="c6 aanur-field-wrap">
									<label for="review-email" class="label" style="font-size: 14px;"><?php esc_html_e( 'Work Email * (Private)', 'aanur' ); ?></label>
									<input type="email" id="review-email" name="email" required placeholder="sarah@company.com" class="aanur-input">
								</div>
							</div>

							<div class="g12" style="margin-top: 12px;">
								<div class="c6 aanur-field-wrap">
									<label for="review-company" class="label" style="font-size: 14px;"><?php esc_html_e( 'Company / Startup', 'aanur' ); ?></label>
									<input type="text" id="review-company" name="company" placeholder="e.g. Golden Grove Co." class="aanur-input">
								</div>
								<div class="c6 aanur-field-wrap">
									<label for="review-role" class="label" style="font-size: 14px;"><?php esc_html_e( 'Role / Position', 'aanur' ); ?></label>
									<input type="text" id="review-role" name="role" placeholder="e.g. VP Product or Co-founder" class="aanur-input">
								</div>
							</div>

							<div class="aanur-field-wrap" style="margin-top: 12px;">
								<label for="review-project" class="label" style="font-size: 14px;"><?php esc_html_e( 'Project Name or Engagement Type', 'aanur' ); ?></label>
								<input type="text" id="review-project" name="project_name" placeholder="e.g. Mobile MVP Launch or Design System" class="aanur-input">
							</div>

							<div class="aanur-field-wrap" style="margin-top: 12px;">
								<label for="review-title" class="label" style="font-size: 14px;"><?php esc_html_e( 'Review Headline *', 'aanur' ); ?></label>
								<input type="text" id="review-title" name="title" required placeholder="<?php esc_attr_e( 'One sentence summarizing your experience...', 'aanur' ); ?>" class="aanur-input">
							</div>

							<div class="aanur-field-wrap" style="margin-top: 12px;">
								<label for="review-comment" class="label" style="font-size: 14px;"><?php esc_html_e( 'Detailed Review *', 'aanur' ); ?></label>
								<textarea id="review-comment" name="comment" rows="3" required placeholder="<?php esc_attr_e( 'How did Aanur Studio help your product? What were the standout results?', 'aanur' ); ?>" class="aanur-textarea"></textarea>
							</div>

							<div class="aanur-review-form-response" role="status" aria-live="polite" style="display: none;"></div>

							<div style="margin-top: 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
								<button type="submit" class="aanur-btn-primary-light">
									<?php esc_html_e( 'Publish Verified Review →', 'aanur' ); ?>
								</button>
								<span style="font-size: 14px; color: #4A4F5C;">
									<?php esc_html_e( 'Verified against client records · No spam', 'aanur' ); ?>
								</span>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- 6. Service FAQ Accordion (Collapsed by default per audit) -->
	<section class="wrap" style="margin-top: 88px;" aria-label="<?php esc_attr_e( 'Service FAQ', 'aanur' ); ?>">
		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 48px;">
			<div>
				<span style="font-size: 14px; font-weight: 600; color: #B8340A;"><?php esc_html_e( 'Common Questions', 'aanur' ); ?></span>
				<h2 class="aanur-section-display" style="margin-top: 8px; font-size: clamp(32px, 3.8vw, 44px);">
					<?php printf( esc_html__( 'Questions about %s', 'aanur' ), esc_html( $service['title'] ) ); ?><span style="color: #B8340A;">.</span>
				</h2>
				<p style="margin: 16px 0 0; font-size: 16px; color: #4A4F5C; line-height: 1.6; max-width: 40ch;">
					<?php esc_html_e( 'Need specifics on sprint timelines, handoff, or pricing? Ask our product lead directly.', 'aanur' ); ?>
				</p>
			</div>

			<div class="aanur-faq-accordion">
				<?php foreach ( $service['faqs'] as $fq ) : ?>
				<details>
					<summary><?php echo esc_html( $fq['q'] ); ?></summary>
					<p><?php echo esc_html( $fq['a'] ); ?></p>
				</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php aanur_render_related_disciplines( $slug ); ?>

	<?php aanur_render_bottom_cta(
		sprintf( __( 'Ready to ship with our %s team', 'aanur' ), $service['title'] ),
		__( 'Book a 30-minute technical discovery call. Receive an actionable sprint scope within 24 hours.', 'aanur' ),
		__( 'Kick off a sprint', 'aanur' )
	); ?>

</main>

<?php
}

get_footer();
