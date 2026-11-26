<?php
/**
 * The main template file (Blog / Insights Index)
 *
 * @package Aanur
 */

get_header();
?>

<div class="aanur-page-shell">
	<!-- Hero Header -->
	<header class="aanur-page-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>
			<div class="g12" style="align-items: end; margin-top: 16px;">
				<div class="c8">
					<p class="label" style="margin-bottom: 14px;"><?php esc_html_e( 'Studio Notes &amp; Insights', 'aanur' ); ?></p>
					<h1 class="aanur-page-hero-title">
						<?php esc_html_e( 'Field notes on design, code &amp; search.', 'aanur' ); ?>
					</h1>
				</div>
				<div class="c4">
					<p class="aanur-page-hero-desc">
						<?php esc_html_e( 'Deep dives, architectural benchmarks, and real-world findings from our product and engineering team.', 'aanur' ); ?>
					</p>
				</div>
			</div>

			<!-- Categories Bar -->
			<?php
			$categories = get_categories( array( 'hide_empty' => false ) );
			if ( ! empty( $categories ) ) :
			?>
			<div class="aanur-filter-bar" style="margin-top: 40px;">
				<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="aanur-filter-btn is-active">
					<?php esc_html_e( 'All Insights', 'aanur' ); ?>
				</a>
				<?php foreach ( $categories as $cat ) : ?>
				<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="aanur-filter-btn">
					<?php echo esc_html( $cat->name ); ?>
					<span class="aanur-filter-count"><?php echo esc_html( $cat->count ); ?></span>
				</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>
	</header>

	<!-- Posts Grid Section -->
	<section class="wrap" style="margin-top: 48px; padding-bottom: 80px;">
		<?php if ( have_posts() ) : ?>
			<div class="aanur-posts-grid" style="padding-top: 0;">
				<?php
				while ( have_posts() ) :
					the_post();
				?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'aanur-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="aanur-post-card-thumb">
							<?php the_post_thumbnail( 'medium_large' ); ?>
						</a>
						<?php else : ?>
						<a href="<?php the_permalink(); ?>" class="aanur-post-card-thumb" style="display: flex; align-items: center; justify-content: center; background: #131722; position: relative; overflow: hidden;">
							<div style="position: absolute; inset: 0; background: radial-gradient(circle at 30% 30%, rgba(99, 91, 255, 0.2), transparent 70%);"></div>
							<span style="font-weight: 700; color: #22D3EE; font-size: 24px; font-family: var(--aanur-font-heading); position: relative;"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
						</a>
						<?php endif; ?>

						<div class="aanur-post-card-body">
							<div style="font-size: 13px; color: var(--aanur-muted); margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
								<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
								<span>&bull;</span>
								<span><?php echo esc_html( aanur_reading_time() ); ?></span>
							</div>

							<h2 class="aanur-post-card-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>

							<div class="aanur-post-card-excerpt">
								<?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
							</div>

							<div style="margin-top: auto; padding-top: 16px; display: flex; align-items: center; justify-content: space-between;">
								<a href="<?php the_permalink(); ?>" class="link">
									<?php esc_html_e( 'Read article', 'aanur' ); ?> &rarr;
								</a>
								<span style="font-size: 12px; color: var(--aanur-muted);">
									<?php the_author(); ?>
								</span>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="aanur-pagination-wrap" style="margin-top: 48px; text-align: center;">
				<?php
				the_posts_pagination(
					array(
						'prev_text' => '&larr; ' . esc_html__( 'Previous', 'aanur' ),
						'next_text' => esc_html__( 'Next', 'aanur' ) . ' &rarr;',
					)
				);
				?>
			</div>
		<?php else : ?>
			<div class="aanur-empty-state-box" style="text-align: center; padding: 80px 20px; background: var(--aanur-card-dark); border: 1px solid var(--aanur-hairline); border-radius: 16px;">
				<h3 style="font-size: 24px; color: var(--aanur-cream); margin-bottom: 12px;"><?php esc_html_e( 'No articles found', 'aanur' ); ?></h3>
				<p style="color: var(--aanur-muted); max-width: 480px; margin: 0 auto 24px;">
					<?php esc_html_e( 'We have not published any posts in this section yet. Check back soon for fresh architectural teardowns and design notes.', 'aanur' ); ?>
				</p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn">
					<?php esc_html_e( 'Return to homepage', 'aanur' ); ?> &rarr;
				</a>
			</div>
		<?php endif; ?>
	</section>

	<!-- Studio Newsletter Strip -->
	<section class="wrap" style="margin-top: 40px;">
		<div class="aanur-newsletter-box">
			<div class="g12" style="align-items: center;">
				<div class="c7">
					<span class="label" style="color: var(--aanur-gradient-end);"><?php esc_html_e( 'Monthly Dispatch', 'aanur' ); ?></span>
					<h3 style="font-size: 28px; font-weight: 600; color: var(--aanur-cream); margin: 10px 0 8px; letter-spacing: -0.02em;">
						<?php esc_html_e( 'Engineering benchmarks &amp; UX tear-downs.', 'aanur' ); ?>
					</h3>
					<p style="color: var(--aanur-muted); font-size: 15px; margin: 0;">
						<?php esc_html_e( 'Join 2,500+ tech founders and engineers. No marketing fluff, only actionable architectural deep-dives.', 'aanur' ); ?>
					</p>
				</div>
				<div class="c5">
					<form class="aanur-newsletter-form" onsubmit="event.preventDefault(); alert('Thank you for subscribing to Aanur Field Notes!'); this.reset();" style="display: flex; gap: 10px; flex-wrap: wrap;">
						<input type="email" placeholder="<?php esc_attr_e( 'Enter your work email...', 'aanur' ); ?>" required class="aanur-input" style="flex: 1; min-width: 200px;">
						<button type="submit" class="btn" style="padding: 12px 24px;">
							<?php esc_html_e( 'Subscribe', 'aanur' ); ?>
						</button>
					</form>
				</div>
			</div>
		</div>
	</section>

	<!-- Bottom Discovery CTA -->
	<section class="wrap aanur-bottom-cta" style="margin-top: 100px;">
		<div class="aanur-bottom-cta-box">
			<div class="g12" style="align-items: center;">
				<div class="c8">
					<p class="label"><?php esc_html_e( 'Work With Us', 'aanur' ); ?></p>
					<h2 class="aanur-bottom-cta-title">
						<?php esc_html_e( 'Ready to build something transformative?', 'aanur' ); ?>
					</h2>
					<p class="aanur-bottom-cta-text">
						<?php esc_html_e( 'Partner directly with our senior product and engineering team for your next digital build.', 'aanur' ); ?>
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
get_footer();
