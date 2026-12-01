<?php
/**
 * The template for displaying category, tag, and date archive pages
 *
 * Senior Editorial Light archive listing matching the Blog Index.
 *
 * @package Aanur
 */

get_header();
?>

<main id="primary" class="aanur-light-main">

	<header class="aanur-sub-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>

			<div class="aanur-sub-hero-top">
				<div style="flex: 2 1 480px;">
					<span class="aanur-sub-eyebrow">
						<span class="aanur-sub-eyebrow-dot"></span>
						<?php esc_html_e( 'Insights Archive', 'aanur' ); ?>
					</span>
					<h1 class="aanur-sub-hero-title" style="max-width: 18ch;">
						<?php the_archive_title(); ?><span style="color: #B8340A;">.</span>
					</h1>
				</div>

				<div class="aanur-sub-hero-rail">
					<?php if ( get_the_archive_description() ) : ?>
					<div class="aanur-sub-lead">
						<?php the_archive_description(); ?>
					</div>
					<?php else : ?>
					<p class="aanur-sub-lead">
						<?php esc_html_e( 'Engineering guides, Figma token strategies, and technical SEO notes curated by our senior studio leads.', 'aanur' ); ?>
					</p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</header>

	<section class="wrap" style="margin-top: 56px; margin-bottom: 48px;" aria-label="<?php esc_attr_e( 'Archived Articles', 'aanur' ); ?>">
		<?php if ( have_posts() ) : ?>
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
				<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'aanur-light-card' ); ?> style="display: flex; flex-direction: column; justify-content: space-between; padding: 0; overflow: hidden;">
					<div>
						<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" style="display: block; border-bottom: 1px solid #E4E3DE;">
							<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy', 'decoding' => 'async', 'style' => 'width: 100%; height: auto; display: block; aspect-ratio: 16 / 10; object-fit: cover;' ) ); ?>
						</a>
						<?php else : ?>
						<a href="<?php the_permalink(); ?>" style="display: flex; align-items: center; justify-content: center; background: #EDECE6; aspect-ratio: 16 / 10; border-bottom: 1px solid #E4E3DE; text-decoration: none;">
							<span class="d" style="font-weight: 700; color: #0B0D12; font-size: 24px;"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Aanur' ); ?><span style="color: #D94312;">.</span></span>
						</a>
						<?php endif; ?>

						<div style="padding: 24px 28px 16px;">
							<div style="font-size: 14px; color: #4A4F5C; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
								<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
								<span>&bull;</span>
								<span><?php echo esc_html( aanur_reading_time() ); ?></span>
							</div>
							<h2 class="d" style="margin: 0 0 10px; font-size: 22px; font-weight: 700; line-height: 1.25; color: #0B0D12;">
								<a href="<?php the_permalink(); ?>" style="text-decoration: none; color: inherit;"><?php the_title(); ?></a>
							</h2>
							<p style="margin: 0; font-size: 15px; color: #4A4F5C; line-height: 1.6;">
								<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
							</p>
						</div>
					</div>

					<div style="padding: 16px 28px 24px; display: flex; align-items: center; justify-content: space-between;">
						<a href="<?php the_permalink(); ?>" class="aanur-light-inline-link" style="font-size: 14px; font-weight: 600; color: #0B0D12; border-bottom: 2px solid #D94312; min-height: 44px; display: inline-flex; align-items: center;">
							<?php esc_html_e( 'Read article →', 'aanur' ); ?>
						</a>
						<span style="font-size: 14px; color: #4A4F5C;"><?php the_author(); ?></span>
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
			<div class="aanur-light-card" style="text-align: center; padding: 64px 24px;">
				<h2 class="d" style="font-size: 28px; color: #0B0D12; margin: 0 0 12px;">
					<?php esc_html_e( 'No entries in this archive yet', 'aanur' ); ?>
				</h2>
				<p style="color: #4A4F5C; max-width: 48ch; margin: 0 auto 24px; font-size: 16px;">
					<?php esc_html_e( 'Return to the homepage or browse our core studio disciplines below.', 'aanur' ); ?>
				</p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aanur-btn-primary-light">
					<?php esc_html_e( 'Return home →', 'aanur' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</section>

	<?php aanur_render_related_disciplines(); ?>

	<?php aanur_render_bottom_cta(); ?>

</main>

<?php
get_footer();
