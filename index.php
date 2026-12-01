<?php
/**
 * The main template file (Blog / Insights Index)
 *
 * Senior Editorial Light journal index with featured lead card & category filters.
 *
 * @package Aanur
 */

get_header();
?>

<main id="primary" class="aanur-light-main">

	<!-- 1. Editorial Journal Hero -->
	<header class="aanur-sub-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>

			<div class="aanur-sub-hero-top">
				<div style="flex: 2 1 480px;">
					<span class="aanur-sub-eyebrow">
						<span class="aanur-sub-eyebrow-dot"></span>
						<?php esc_html_e( 'Studio Notes &amp; Insights', 'aanur' ); ?>
					</span>
					<h1 class="aanur-sub-hero-title">
						<?php esc_html_e( 'Field notes on design, code &amp; search', 'aanur' ); ?><span style="color: #B8340A;">.</span>
					</h1>
				</div>

				<div class="aanur-sub-hero-rail">
					<p class="aanur-sub-lead">
						<?php esc_html_e( 'Deep architectural breakdowns, Core Web Vitals benchmarks, and practical findings directly from our makers.', 'aanur' ); ?>
					</p>
				</div>
			</div>

			<!-- Active Non-Empty Categories Bar -->
			<?php
			$categories = get_categories( array( 'hide_empty' => true ) );
			if ( ! empty( $categories ) ) :
			?>
			<div style="margin-top: 32px; display: flex; gap: 10px; flex-wrap: wrap;">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ?: home_url( '/' ) ); ?>" class="chip is-active" style="text-decoration: none; font-size: 14px;">
					<?php esc_html_e( 'All Insights', 'aanur' ); ?>
				</a>
				<?php foreach ( $categories as $cat ) : ?>
				<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="chip" style="text-decoration: none; font-size: 14px;">
					<?php echo esc_html( $cat->name ); ?> (<?php echo esc_html( $cat->count ); ?>)
				</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>
	</header>

	<!-- 2. Articles Listing -->
	<section class="wrap" style="margin-top: 56px; margin-bottom: 48px;" aria-label="<?php esc_attr_e( 'Published Insights', 'aanur' ); ?>">
		<?php if ( have_posts() ) :
			$post_idx = 0;
			$is_first_page = ! is_paged();
		?>
			<?php if ( $is_first_page ) :
				the_post();
				$post_idx++;
			?>
			<!-- Featured Lead Article -->
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'aanur-featured-post-card' ); ?>>
				<div>
					<?php if ( has_post_thumbnail() ) : ?>
					<a href="<?php the_permalink(); ?>" style="display: block; border-radius: 16px; overflow: hidden; border: 1px solid #E4E3DE;">
						<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'style' => 'width: 100%; height: auto; display: block; aspect-ratio: 16 / 10; object-fit: cover;' ) ); ?>
					</a>
					<?php else : ?>
					<a href="<?php the_permalink(); ?>" style="display: flex; align-items: center; justify-content: center; background: #0B0D12; border-radius: 16px; aspect-ratio: 16 / 10; text-decoration: none;">
						<span class="d" style="font-weight: 700; color: #F4F3EF; font-size: 32px;"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Aanur' ); ?><span style="color: #D94312;">.</span></span>
					</a>
					<?php endif; ?>
				</div>

				<div>
					<div style="display: flex; align-items: center; gap: 10px; font-size: 14px; color: #4A4F5C; margin-bottom: 14px;">
						<span class="tag" style="color: #B8340A; border-color: rgba(232, 70, 26, 0.35); background: rgba(232, 70, 26, 0.08);"><?php esc_html_e( 'Featured Note', 'aanur' ); ?></span>
						<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
						<span>&bull;</span>
						<span><?php echo esc_html( aanur_reading_time() ); ?></span>
					</div>
					<h2 class="d" style="margin: 0 0 14px; font-size: clamp(26px, 3vw, 36px); font-weight: 700; line-height: 1.1; color: #0B0D12;">
						<a href="<?php the_permalink(); ?>" style="text-decoration: none; color: inherit;"><?php the_title(); ?></a>
					</h2>
					<p style="margin: 0 0 24px; font-size: 16px; line-height: 1.65; color: #3A3F4B;">
						<?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?>
					</p>
					<a href="<?php the_permalink(); ?>" class="aanur-btn-primary-light">
						<?php esc_html_e( 'Read article →', 'aanur' ); ?>
					</a>
				</div>
			</article>
			<?php endif; ?>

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
			<?php endif; ?>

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
					<?php esc_html_e( 'No published articles yet', 'aanur' ); ?>
				</h2>
				<p style="color: #4A4F5C; max-width: 48ch; margin: 0 auto 24px; font-size: 16px;">
					<?php esc_html_e( 'New architectural case breakdowns and technical guides are on the way. Explore our core studio services in the meantime.', 'aanur' ); ?>
				</p>
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="aanur-btn-primary-light">
					<?php esc_html_e( 'Explore services →', 'aanur' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</section>

	<?php aanur_render_related_disciplines(); ?>

	<?php aanur_render_bottom_cta(); ?>

</main>

<?php
get_footer();
