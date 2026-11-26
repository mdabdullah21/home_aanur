<?php
/**
 * Template Name: Aanur Single Service (SEO & Reviews)
 * Template Post Type: page
 *
 * Designed for dedicated, SEO-optimized individual service pages
 * featuring Schema.org JSON-LD, aggregate rating displays, and interactive review submissions.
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

<div class="aanur-page-shell aanur-single-service-shell">

	<!-- Hero Header -->
	<header class="aanur-page-hero aanur-service-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>

			<div class="g12" style="align-items: end; margin-top: 20px;">
				<div class="c8">
					<div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap; margin-bottom: 16px;">
						<span class="label" style="color: var(--aanur-gradient-end);"><?php echo wp_kses_post( $service['hero_badge'] ); ?></span>
						<span style="color: var(--aanur-hairline);">&bull;</span>
						<!-- Aggregate Star Badge -->
						<a href="#reviews" class="aanur-rating-pill">
							<span class="aanur-stars-gold">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
							<strong style="color: var(--aanur-cream); font-size: 13px;"><?php echo esc_html( $reviews_data['average'] ); ?></strong>
							<span style="color: var(--aanur-muted); font-size: 12px;">(<?php echo esc_html( $reviews_data['total'] ); ?> verified reviews)</span>
						</a>
					</div>

					<h1 class="aanur-page-hero-title">
						<?php echo esc_html( $service['title'] ); ?>
					</h1>

					<p class="aanur-page-hero-desc" style="font-size: 19px; max-width: 760px; margin-top: 18px; color: #D1D5DB;">
						<?php echo esc_html( $service['lead'] ); ?>
					</p>
				</div>

				<div class="c4 aanur-service-hero-actions">
					<div class="aanur-service-cta-card">
						<span class="label" style="margin-bottom: 8px; display: block;"><?php esc_html_e( 'Have a project?', 'aanur' ); ?></span>
						<p style="font-size: 14px; color: var(--aanur-muted); line-height: 1.5; margin: 0 0 18px;">
							<?php esc_html_e( 'Speak directly with our product lead. We provide fixed-scope sprint roadmaps within 24 hours.', 'aanur' ); ?>
						</p>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn" style="width: 100%; text-align: center;">
							<?php esc_html_e( 'Book a discovery call', 'aanur' ); ?> &rarr;
						</a>
						<div style="margin-top: 12px; text-align: center;">
							<a href="#reviews" class="link" style="font-size: 13px;">
								<?php esc_html_e( 'View client reviews', 'aanur' ); ?> &darr;
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<!-- Deliverables Breakdown -->
	<section class="wrap aanur-service-deliverables-section" style="margin-top: 72px;">
		<div class="g12" style="align-items: end; margin-bottom: 40px;">
			<div class="c8">
				<p class="label"><?php esc_html_e( 'Core Deliverables', 'aanur' ); ?></p>
				<h2 class="aanur-section-heading"><?php esc_html_e( 'What we build &amp; ship.', 'aanur' ); ?></h2>
			</div>
			<div class="c4">
				<p style="color: var(--aanur-muted); font-size: 15px; margin: 0;">
					<?php echo esc_html( $service['description'] ); ?>
				</p>
			</div>
		</div>

		<div class="g12 aanur-deliverables-grid">
			<?php foreach ( $service['deliverables'] as $idx => $deliv ) : ?>
			<div class="c4 aanur-deliverable-item-card">
				<span class="aanur-deliverable-check">&#10003;</span>
				<p class="aanur-deliverable-text"><?php echo esc_html( $deliv ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- Step-by-Step Delivery Process -->
	<section class="wrap aanur-service-methodology-section" style="margin-top: 96px;">
		<div class="aanur-tech-box">
			<div class="g12" style="align-items: center; margin-bottom: 40px;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Methodology', 'aanur' ); ?></p>
					<h2 class="aanur-section-heading"><?php esc_html_e( 'How we execute this discipline.', 'aanur' ); ?></h2>
				</div>
				<div class="c4">
					<p style="color: var(--aanur-muted); font-size: 15px; margin: 0;">
						<?php esc_html_e( 'A disciplined, 4-step framework with weekly demos and transparent Notion roadmaps.', 'aanur' ); ?>
					</p>
				</div>
			</div>

			<div class="g12 aanur-service-process-grid">
				<?php foreach ( $service['process'] as $prc ) : ?>
				<div class="c3 aanur-service-process-card">
					<span class="aanur-process-step-num"><?php echo esc_html( $prc['step'] ); ?></span>
					<h3 class="aanur-process-step-title"><?php echo esc_html( $prc['title'] ); ?></h3>
					<p class="aanur-process-step-desc"><?php echo esc_html( $prc['desc'] ); ?></p>
				</div>
				<?php endforeach; ?>
			</div>

			<!-- Tech Tools Strip -->
			<div style="margin-top: 48px; padding-top: 28px; border-top: 1px solid var(--aanur-hairline); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
				<span class="label"><?php esc_html_e( 'Specialized Tooling:', 'aanur' ); ?></span>
				<div style="display: flex; gap: 10px; flex-wrap: wrap;">
					<?php foreach ( $service['tools'] as $tool ) : ?>
					<span class="tag" style="background: #0B0D12; border-color: var(--aanur-hairline); color: var(--aanur-cream);"><?php echo esc_html( $tool ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- Relevant Case Studies -->
	<?php if ( ! empty( $service['case_studies'] ) ) : ?>
	<section class="wrap aanur-service-cases-section" style="margin-top: 96px;">
		<div class="aanur-section-header-flex" style="margin-bottom: 36px;">
			<div>
				<p class="label"><?php esc_html_e( 'Proof of Craft', 'aanur' ); ?></p>
				<h2 class="aanur-section-heading"><?php esc_html_e( 'Case studies featuring this service.', 'aanur' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="link">
				<?php esc_html_e( 'View all work', 'aanur' ); ?> &rarr;
			</a>
		</div>

		<div class="g12 aanur-service-cases-grid">
			<?php foreach ( $service['case_studies'] as $cs ) : ?>
			<div class="c6 aanur-work-card aanur-work-card-compact">
				<div class="aanur-work-media-wrap" style="height: 340px; background: #151822;">
					<img src="<?php echo esc_url( AANUR_URI . '/assets/images/' . $cs['img'] ); ?>" 
					     alt="<?php echo esc_attr( $cs['title'] ); ?>" 
					     loading="lazy" width="800" height="500">
					<span class="aanur-work-badge"><?php echo esc_html( $cs['tag'] ); ?></span>
				</div>
				<div class="aanur-work-content-col" style="padding: 24px 0 0;">
					<h3 class="aanur-work-title" style="font-size: 26px;">
						<a href="<?php echo esc_url( home_url( $cs['url'] ) ); ?>"><?php echo esc_html( $cs['title'] ); ?></a>
					</h3>
					<p class="aanur-work-tagline" style="margin-bottom: 16px;">
						<?php echo esc_html( $cs['desc'] ); ?>
					</p>
					<a href="<?php echo esc_url( home_url( $cs['url'] ) ); ?>" class="link">
						<?php esc_html_e( 'Read full case study', 'aanur' ); ?> &rarr;
					</a>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- =====================================================================
	     REVIEWS & RATINGS HUB (Schema.org / Review Display / Review Submit)
	     ===================================================================== -->
	<section id="reviews" class="wrap aanur-reviews-hub-section" style="margin-top: 120px;">
		<div class="aanur-reviews-container">

			<!-- Section Header -->
			<div class="g12" style="align-items: end; margin-bottom: 48px;">
				<div class="c8">
					<p class="label" style="color: var(--aanur-gradient-end);"><?php esc_html_e( 'Verified Client Feedback', 'aanur' ); ?></p>
					<h2 class="aanur-section-heading">
						<?php printf( esc_html__( 'Client reviews for %s', 'aanur' ), esc_html( $service['title'] ) ); ?>
					</h2>
				</div>
				<div class="c4" style="text-align: right;">
					<button type="button" class="btn aanur-open-review-modal-btn" aria-haspopup="dialog" aria-controls="aanur-review-modal">
						<span style="color: #FBBF24; margin-right: 4px;">&#9733;</span> <?php esc_html_e( 'Write a Client Review', 'aanur' ); ?>
					</button>
				</div>
			</div>

			<!-- Aggregate Score & Star Breakdown Card -->
			<div class="aanur-aggregate-rating-card g12">
				<div class="c4 aanur-score-column">
					<div class="aanur-big-rating-number">
						<?php echo esc_html( $reviews_data['average'] ); ?>
						<span class="aanur-score-scale">/ 5.0</span>
					</div>
					<div class="aanur-stars-row" aria-label="<?php printf( esc_attr__( 'Rated %s out of 5 stars', 'aanur' ), esc_attr( $reviews_data['average'] ) ); ?>">
						<span class="aanur-stars-gold-lg">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
					</div>
					<p class="aanur-verified-summary-note">
						<?php printf( esc_html__( 'Based on %s verified client engagements across the US, UK, Canada, Australia & Europe.', 'aanur' ), '<strong>' . esc_html( $reviews_data['total'] ) . '</strong>' ); ?>
					</p>
					<div class="aanur-verified-badge-row">
						<span class="aanur-shield-icon">&#10003;</span>
						<span><?php esc_html_e( '100% Verified Founder & Leadership Reviews', 'aanur' ); ?></span>
					</div>
				</div>

				<div class="c8 aanur-breakdown-column">
					<h3 style="font-size: 16px; font-weight: 600; color: var(--aanur-cream); margin: 0 0 16px;">
						<?php esc_html_e( 'Rating Breakdown', 'aanur' ); ?>
					</h3>

					<div class="aanur-rating-bars-list">
						<?php for ( $star = 5; $star >= 1; $star-- ) : 
							$pct = isset( $reviews_data['breakdown'][ $star ] ) ? $reviews_data['breakdown'][ $star ] : 0;
						?>
						<div class="aanur-rating-bar-row">
							<span class="aanur-bar-star-label"><?php echo esc_html( $star ); ?> <?php esc_html_e( 'Stars', 'aanur' ); ?></span>
							<div class="aanur-bar-track">
								<div class="aanur-bar-fill" style="width: <?php echo esc_attr( $pct ); ?>%;"></div>
							</div>
							<span class="aanur-bar-percent"><?php echo esc_html( $pct ); ?>%</span>
						</div>
						<?php endfor; ?>
					</div>
				</div>
			</div>

			<!-- Reviews Listing Grid -->
			<div class="aanur-reviews-listing-grid g12" style="margin-top: 48px;">
				<?php foreach ( $reviews_data['reviews'] as $rev ) : ?>
				<article class="c6 aanur-review-item-card">
					<div class="aanur-review-card-top">
						<div class="aanur-reviewer-avatar">
							<?php echo esc_html( $rev['initials'] ); ?>
						</div>
						<div class="aanur-reviewer-meta">
							<div style="display: flex; align-items: center; gap: 8px;">
								<strong class="aanur-reviewer-name"><?php echo esc_html( $rev['name'] ); ?></strong>
								<span class="aanur-verified-pill">&#10003; <?php esc_html_e( 'Verified Client', 'aanur' ); ?></span>
							</div>
							<span class="aanur-reviewer-role">
								<?php echo esc_html( $rev['role'] ); ?><?php if ( ! empty( $rev['company'] ) ) : ?> &middot; <?php echo esc_html( $rev['company'] ); ?><?php endif; ?>
							</span>
						</div>
					</div>

					<div class="aanur-review-stars-row" style="margin: 16px 0 10px;">
						<span class="aanur-stars-gold">
							<?php
							$rating_num = (int) $rev['rating'];
							for ( $s = 0; $s < 5; $s++ ) {
								echo ( $s < $rating_num ) ? '&#9733;' : '&#9734;';
							}
							?>
						</span>
						<span class="aanur-review-date"><?php echo esc_html( $rev['date'] ); ?></span>
					</div>

					<h4 class="aanur-review-title">
						&ldquo;<?php echo esc_html( $rev['title'] ); ?>&rdquo;
					</h4>

					<p class="aanur-review-content">
						<?php echo esc_html( $rev['content'] ); ?>
					</p>

					<?php if ( ! empty( $rev['project'] ) ) : ?>
					<div class="aanur-review-project-badge">
						<span class="label" style="font-size: 11px;"><?php esc_html_e( 'Project:', 'aanur' ); ?></span>
						<span><?php echo esc_html( $rev['project'] ); ?></span>
					</div>
					<?php endif; ?>
				</article>
				<?php endforeach; ?>
			</div>

			<!-- Compact Review Submission Callout Strip -->
			<div class="aanur-reviews-cta-strip" style="margin-top: 48px;">
				<div class="aanur-reviews-cta-content">
					<div class="aanur-reviews-cta-icon">&#10022;</div>
					<div>
						<h4 style="margin: 0 0 4px; font-size: 16px; font-weight: 600; color: var(--aanur-cream);">
							<?php esc_html_e( 'Have you partnered with Aanur Studio for this service?', 'aanur' ); ?>
						</h4>
						<p style="margin: 0; font-size: 13px; color: var(--aanur-muted); line-height: 1.5;">
							<?php esc_html_e( 'Share your candid project outcomes and sprint experience. All reviews are cross-referenced with client engagement logs.', 'aanur' ); ?>
						</p>
					</div>
				</div>
				<button type="button" class="btn aanur-open-review-modal-btn" aria-haspopup="dialog" aria-controls="aanur-review-modal">
					<span style="color: #FBBF24; margin-right: 4px;">&#9733;</span> <?php esc_html_e( 'Submit Verified Review', 'aanur' ); ?>
				</button>
			</div>

		</div>
	</section>

	<!-- Review Submission Modal Popup (Hidden by default, triggered via popup) -->
	<div id="aanur-review-modal" class="aanur-modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="aanur-modal-title">
		<div class="aanur-modal-overlay" data-close-modal></div>
		<div class="aanur-modal-dialog">
			
			<!-- Modal Header -->
			<div class="aanur-modal-header">
				<div>
					<span class="label" style="color: var(--aanur-gradient-end); font-size: 11px;"><?php esc_html_e( 'Share Your Experience', 'aanur' ); ?></span>
					<h3 id="aanur-modal-title" style="font-size: 22px; font-weight: 600; color: var(--aanur-cream); margin: 4px 0 0; letter-spacing: -0.02em;">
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

			<!-- Modal Content -->
			<div class="aanur-modal-body">
				<div class="g12" style="gap: 28px;">
					<!-- Left Info Sidebar -->
					<div class="c4 aanur-submit-review-info" style="border-right: 1px solid var(--aanur-hairline); padding-right: 20px;">
						<p style="color: var(--aanur-muted); font-size: 13px; line-height: 1.6; margin: 0 0 18px;">
							<?php esc_html_e( 'Have you partnered with Aanur Studio for this service? We value your transparent feedback.', 'aanur' ); ?>
						</p>

						<div class="aanur-review-criteria-box" style="padding: 16px;">
							<p class="label" style="color: var(--aanur-cream); margin-bottom: 8px; font-size: 11px;"><?php esc_html_e( 'Helpful Review Checklist:', 'aanur' ); ?></p>
							<ul class="aanur-check-list" style="margin-top: 6px; font-size: 12px; line-height: 1.6;">
								<li>Tangible business outcomes &amp; metrics</li>
								<li>Sprint demos &amp; asynchronous communication</li>
								<li>Code quality, design fidelity &amp; reliability</li>
							</ul>
						</div>

						<div style="margin-top: 18px; padding: 12px 14px; background: rgba(34, 211, 238, 0.05); border: 1px solid rgba(34, 211, 238, 0.2); border-radius: 12px;">
							<div style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--aanur-cream);">
								<span style="color: #22D3EE;">&#10003;</span>
								<strong><?php esc_html_e( '100% Privacy Respected', 'aanur' ); ?></strong>
							</div>
							<p style="margin: 4px 0 0; font-size: 11px; color: var(--aanur-muted); line-height: 1.5;">
								<?php esc_html_e( 'Your email is private and only used to match our client engagement roster.', 'aanur' ); ?>
							</p>
						</div>
					</div>

					<!-- Right Form Inputs -->
					<div class="c8 aanur-submit-review-form-col">
						<form class="aanur-ajax-review-form" method="post" action="#">
							<input type="hidden" name="post_id" value="<?php echo esc_attr( get_the_ID() ); ?>">
							
							<!-- Interactive Star Rating Picker -->
							<div class="aanur-form-group">
								<label class="label" style="display: block; margin-bottom: 6px; color: var(--aanur-cream); font-size: 12px;">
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

							<!-- Author & Email -->
							<div class="g12" style="margin-top: 14px;">
								<div class="c6 aanur-field-wrap">
									<label for="review-author" class="label" style="font-size: 11px;"><?php esc_html_e( 'Your Full Name *', 'aanur' ); ?></label>
									<input type="text" id="review-author" name="name" required placeholder="e.g. Sarah Connor" class="aanur-input">
								</div>
								<div class="c6 aanur-field-wrap">
									<label for="review-email" class="label" style="font-size: 11px;"><?php esc_html_e( 'Work Email * (Private)', 'aanur' ); ?></label>
									<input type="email" id="review-email" name="email" required placeholder="sarah@company.com" class="aanur-input">
								</div>
							</div>

							<!-- Company & Role -->
							<div class="g12" style="margin-top: 12px;">
								<div class="c6 aanur-field-wrap">
									<label for="review-company" class="label" style="font-size: 11px;"><?php esc_html_e( 'Company / Startup', 'aanur' ); ?></label>
									<input type="text" id="review-company" name="company" placeholder="e.g. Ledgerly Inc." class="aanur-input">
								</div>
								<div class="c6 aanur-field-wrap">
									<label for="review-role" class="label" style="font-size: 11px;"><?php esc_html_e( 'Role / Position', 'aanur' ); ?></label>
									<input type="text" id="review-role" name="role" placeholder="e.g. VP Product or Co-founder" class="aanur-input">
								</div>
							</div>

							<!-- Project Engagement -->
							<div class="aanur-field-wrap" style="margin-top: 12px;">
								<label for="review-project" class="label" style="font-size: 11px;"><?php esc_html_e( 'Project Name or Engagement Type', 'aanur' ); ?></label>
								<input type="text" id="review-project" name="project_name" placeholder="e.g. Mobile MVP Launch or Design System" class="aanur-input">
							</div>

							<!-- Review Title -->
							<div class="aanur-field-wrap" style="margin-top: 12px;">
								<label for="review-title" class="label" style="font-size: 11px;"><?php esc_html_e( 'Review Headline *', 'aanur' ); ?></label>
								<input type="text" id="review-title" name="title" required placeholder="<?php esc_attr_e( 'One sentence summarizing your experience...', 'aanur' ); ?>" class="aanur-input">
							</div>

							<!-- Review Body -->
							<div class="aanur-field-wrap" style="margin-top: 12px;">
								<label for="review-comment" class="label" style="font-size: 11px;"><?php esc_html_e( 'Detailed Review *', 'aanur' ); ?></label>
								<textarea id="review-comment" name="comment" rows="3" required 
								          placeholder="<?php esc_attr_e( 'How did Aanur Studio help your product? What were the standout results or communication strengths?', 'aanur' ); ?>" 
								          class="aanur-textarea"></textarea>
							</div>

							<div class="aanur-review-form-response" style="display: none;"></div>

							<div style="margin-top: 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
								<button type="submit" class="btn">
									<?php esc_html_e( 'Publish Verified Review', 'aanur' ); ?> &rarr;
								</button>
								<span style="font-size: 11px; color: var(--aanur-muted);">
									<?php esc_html_e( 'Verified against client records &middot; No spam', 'aanur' ); ?>
								</span>
							</div>

						</form>
					</div>
				</div>
			</div>

		</div>
	</div>

	<!-- Service Specific FAQ -->
	<section class="wrap aanur-services-faq-section" style="margin-top: 100px;">
		<div class="g12">
			<div class="c5">
				<p class="label"><?php esc_html_e( 'Common Questions', 'aanur' ); ?></p>
				<h2 class="aanur-section-heading">
					<?php printf( esc_html__( 'Questions about %s', 'aanur' ), esc_html( $service['title'] ) ); ?>
				</h2>
				<p style="color: var(--aanur-muted); font-size: 15px; margin-top: 16px;">
					<?php esc_html_e( 'Need clarification on roadmap timing or contract scoping? Talk to our lead maker.', 'aanur' ); ?>
				</p>
			</div>

			<div class="c7 aanur-faq-accordion">
				<?php foreach ( $service['faqs'] as $fidx => $fq ) : ?>
				<details <?php echo ( $fidx === 0 ) ? 'open' : ''; ?>>
					<summary><?php echo esc_html( $fq['q'] ); ?></summary>
					<p><?php echo esc_html( $fq['a'] ); ?></p>
				</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- Bottom Discovery CTA -->
	<section class="wrap aanur-bottom-cta" style="margin-top: 120px;">
		<div class="aanur-bottom-cta-box">
			<div class="g12" style="align-items: center;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Kick Off Your Project', 'aanur' ); ?></p>
					<h2 class="aanur-bottom-cta-title">
						<?php printf( esc_html__( 'Ready to build with our %s team?', 'aanur' ), esc_html( $service['title'] ) ); ?>
					</h2>
					<p class="aanur-bottom-cta-text">
						<?php esc_html_e( 'Book a discovery session with our senior product and engineering leads. We provide fixed-scope sprint roadmaps within 24 hours.', 'aanur' ); ?>
					</p>
				</div>
				<div class="c4 aanur-bottom-cta-action">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn">
						<?php esc_html_e( 'Book a discovery call', 'aanur' ); ?> &rarr;
					</a>
				</div>
			</div>
		</div>
	</section>

</div>

<?php
}

get_footer();
