<?php
/**
 * The template for displaying all single posts
 *
 * Senior Editorial Light reading layout with 72ch line length, E-E-A-T author card,
 * cross-discipline SEO internal links, and Discovery CTA band.
 *
 * @package Aanur
 */

get_header();
?>

<main id="primary" class="aanur-light-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$categories = get_the_category();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'aanur-single-post-article' ); ?>>

		<!-- 1. Editorial Article Hero -->
		<header class="aanur-sub-hero" style="padding-bottom: 40px;">
			<div class="wrap" style="max-width: 920px;">
				<?php aanur_breadcrumbs(); ?>

				<div style="margin-top: 24px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
					<?php if ( ! empty( $categories ) ) : ?>
						<?php foreach ( $categories as $cat ) : ?>
							<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="tag" style="border-color: rgba(232, 70, 26, 0.35); color: #C2410C; background: rgba(232, 70, 26, 0.08); min-height: 44px;">
								<?php echo esc_html( $cat->name ); ?>
							</a>
						<?php endforeach; ?>
					<?php endif; ?>
					<span style="color: #4A4F5C; font-size: 14px;">&bull;</span>
					<span style="color: #4A4F5C; font-size: 14px; font-weight: 500;">
						<?php echo esc_html( aanur_reading_time() ); ?>
					</span>
					<span style="color: #4A4F5C; font-size: 14px;">&bull;</span>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" style="color: #4A4F5C; font-size: 14px;">
						<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
					</time>
				</div>

				<h1 class="d" style="margin: 20px 0 0; font-size: clamp(36px, 5vw, 58px); font-weight: 700; line-height: 1.05; letter-spacing: -0.03em; color: #0B0D12;">
					<?php the_title(); ?>
				</h1>

				<?php if ( has_excerpt() ) : ?>
				<p style="margin: 20px 0 0; font-size: 20px; line-height: 1.55; color: #3A3F4B; max-width: 65ch;">
					<?php echo esc_html( get_the_excerpt() ); ?>
				</p>
				<?php endif; ?>
			</div>
		</header>

		<!-- 2. Featured Image -->
		<?php if ( has_post_thumbnail() ) : ?>
		<figure class="wrap" style="max-width: 1020px; margin-top: 40px; margin-bottom: 0;">
			<div style="border-radius: 20px; overflow: hidden; border: 1px solid #E4E3DE;">
				<?php the_post_thumbnail( 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'style' => 'width: 100%; height: auto; display: block;' ) ); ?>
			</div>
		</figure>
		<?php endif; ?>

		<!-- 3. Comfortable 72ch Editorial Reading Body -->
		<div class="wrap" style="max-width: 820px; margin-top: 48px;">
			<div class="aanur-article-body aanur-article-content" style="font-size: 17px; line-height: 1.75; color: #1E222B;">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="page-links"><span style="font-weight: 600;">' . esc_html__( 'Pages:', 'aanur' ) . '</span>',
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<!-- Tags & Share -->
			<div style="margin-top: 56px; padding-top: 28px; border-top: 1px solid #E4E3DE; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
				<?php if ( has_tag() ) : ?>
				<div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
					<span style="font-size: 14px; font-weight: 600; color: #4A4F5C;"><?php esc_html_e( 'Topics:', 'aanur' ); ?></span>
					<?php the_tags( '', ' ', '' ); ?>
				</div>
				<?php endif; ?>

				<div style="display: flex; gap: 16px; align-items: center;">
					<span style="font-size: 14px; font-weight: 600; color: #4A4F5C;"><?php esc_html_e( 'Share:', 'aanur' ); ?></span>
					<?php
					$current_url = urlencode( get_permalink() );
					$title_enc   = urlencode( get_the_title() );
					?>
					<a href="https://twitter.com/intent/tweet?text=<?php echo $title_enc; ?>&amp;url=<?php echo $current_url; ?>" target="_blank" rel="noopener noreferrer" style="font-size: 14px; font-weight: 600; color: #0B0D12; min-height: 44px; display: inline-flex; align-items: center;">
						X / Twitter &#8599;
					</a>
					<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $current_url; ?>" target="_blank" rel="noopener noreferrer" style="font-size: 14px; font-weight: 600; color: #0B0D12; min-height: 44px; display: inline-flex; align-items: center;">
						LinkedIn &#8599;
					</a>
				</div>
			</div>

			<!-- E-E-A-T Author Bio Card -->
			<div class="aanur-light-card" style="margin-top: 40px; display: flex; align-items: center; gap: 20px; flex-wrap: wrap; padding: 28px;">
				<div style="width: 56px; height: 56px; border-radius: 50%; background: #0B0D12; color: #F4F3EF; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 18px; flex-shrink: 0;">
					<?php echo esc_html( strtoupper( substr( get_the_author(), 0, 2 ) ) ); ?>
				</div>
				<div style="flex: 1; min-width: 240px;">
					<strong style="display: block; font-size: 18px; color: #0B0D12; margin-bottom: 4px;"><?php the_author(); ?></strong>
					<p style="margin: 0; font-size: 15px; color: #4A4F5C; line-height: 1.6;">
						<?php
						$bio = get_the_author_meta( 'description' );
						echo $bio ? esc_html( $bio ) : esc_html__( 'Product leader &amp; engineer at Aanur Studio, writing about Figma systems, WordPress speed, Flutter apps, and Technical SEO.', 'aanur' );
						?>
					</p>
				</div>
			</div>

			<?php
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
			?>
		</div>

		<!-- 4. Related Articles Grid -->
		<?php
		$related_query = new WP_Query(
			array(
				'post_type'      => 'post',
				'posts_per_page' => 3,
				'post__not_in'   => array( get_the_ID() ),
				'no_found_rows'  => true,
			)
		);
		if ( $related_query->have_posts() ) :
		?>
		<section class="wrap" style="margin-top: 88px; padding-top: 56px; border-top: 1px solid #E4E3DE;" aria-label="<?php esc_attr_e( 'Related Articles', 'aanur' ); ?>">
			<div class="aanur-section-head-split" style="margin-bottom: 28px;">
				<h2 class="aanur-section-display" style="font-size: clamp(28px, 3.6vw, 40px);">
					<?php esc_html_e( 'More from the studio', 'aanur' ); ?><span style="color: #C2410C;">.</span>
				</h2>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ?: home_url( '/' ) ); ?>" class="aanur-light-inline-link" style="font-size: 15px; font-weight: 600; border-bottom: 2px solid #E8461A;">
					<?php esc_html_e( 'All insights →', 'aanur' ); ?>
				</a>
			</div>

			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
				<?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
				<article class="aanur-light-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between; gap: 16px;">
					<div>
						<div style="font-size: 14px; color: #4A4F5C; margin-bottom: 10px;">
							<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
							<span> &bull; </span>
							<span><?php echo esc_html( aanur_reading_time() ); ?></span>
						</div>
						<h3 class="d" style="margin: 0 0 10px; font-size: 20px; font-weight: 700; color: #0B0D12; line-height: 1.3;">
							<a href="<?php the_permalink(); ?>" style="text-decoration: none; color: inherit;"><?php the_title(); ?></a>
						</h3>
						<p style="margin: 0; font-size: 15px; color: #4A4F5C; line-height: 1.6;">
							<?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?>
						</p>
					</div>
					<a href="<?php the_permalink(); ?>" class="aanur-light-inline-link" style="font-size: 14px; font-weight: 600; color: #0B0D12; border-bottom: 2px solid #E8461A; align-self: flex-start;">
						<?php esc_html_e( 'Read article →', 'aanur' ); ?>
					</a>
				</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</section>
		<?php endif; ?>

		<?php aanur_render_related_disciplines(); ?>

		<?php aanur_render_bottom_cta(); ?>

	</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
