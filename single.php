<?php
/**
 * The template for displaying all single posts
 *
 * @package Aanur
 */

get_header();
?>

<div class="aanur-page-shell">
	<?php
	while ( have_posts() ) :
		the_post();
		$categories = get_the_category();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'aanur-single-post-article' ); ?>>
		
		<!-- Article Header -->
		<header class="aanur-article-header">
			<div class="wrap" style="max-width: 900px;">
				<?php aanur_breadcrumbs(); ?>

				<div class="aanur-article-meta-top" style="margin-top: 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
					<?php if ( ! empty( $categories ) ) : ?>
						<?php foreach ( $categories as $cat ) : ?>
							<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="tag" style="border-color: rgba(232, 70, 26, 0.35); color: #C2410C; background: rgba(232, 70, 26, 0.08); min-height: 44px;">
								<?php echo esc_html( $cat->name ); ?>
							</a>
						<?php endforeach; ?>
					<?php endif; ?>
					<span style="color: var(--aanur-muted); font-size: 13px;">&bull;</span>
					<span style="color: var(--aanur-muted); font-family: var(--aanur-font-body); font-size: 13px;">
						<?php echo esc_html( aanur_reading_time() ); ?>
					</span>
				</div>

				<h1 class="aanur-article-title">
					<?php the_title(); ?>
				</h1>

				<?php if ( has_excerpt() ) : ?>
				<p class="aanur-article-lead">
					<?php echo get_the_excerpt(); ?>
				</p>
				<?php endif; ?>

				<div class="aanur-article-author-strip">
					<div class="aanur-author-avatar-sm">
						<?php echo esc_html( substr( get_the_author(), 0, 2 ) ); ?>
					</div>
					<div>
						<span class="aanur-author-name"><?php the_author(); ?></span>
						<span class="aanur-article-date"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></span>
					</div>
				</div>
			</div>
		</header>

		<!-- Featured Image -->
		<?php if ( has_post_thumbnail() ) : ?>
		<div class="wrap" style="max-width: 1040px; margin-top: 48px;">
			<div class="aanur-article-featured-img">
				<?php the_post_thumbnail( 'full', array( 'loading' => 'eager' ) ); ?>
			</div>
		</div>
		<?php endif; ?>

		<!-- Article Content Body -->
		<div class="wrap" style="max-width: 860px; margin-top: 48px;">
			<div class="aanur-article-body">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="page-links"><span class="label">' . esc_html__( 'Pages:', 'aanur' ) . '</span>',
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<!-- Tags & Social Share Bar -->
			<div class="aanur-article-footer-meta" style="margin-top: 60px; padding-top: 32px; border-top: 1px solid var(--aanur-hairline);">
				<?php if ( has_tag() ) : ?>
				<div class="aanur-article-tags-wrap" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-bottom: 24px;">
					<span class="label"><?php esc_html_e( 'Topics:', 'aanur' ); ?></span>
					<?php the_tags( '', ' ', '' ); ?>
				</div>
				<?php endif; ?>

				<div class="aanur-article-share-strip">
					<span class="label"><?php esc_html_e( 'Share Insight:', 'aanur' ); ?></span>
					<div style="display: flex; gap: 16px;">
						<?php
						$current_url = urlencode( get_permalink() );
						$title_enc   = urlencode( get_the_title() );
						?>
						<a href="https://twitter.com/intent/tweet?text=<?php echo $title_enc; ?>&url=<?php echo $current_url; ?>" target="_blank" rel="noopener noreferrer" class="link">
							X / Twitter &rarr;
						</a>
						<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $current_url; ?>" target="_blank" rel="noopener noreferrer" class="link">
							LinkedIn &rarr;
						</a>
					</div>
				</div>
			</div>

			<!-- Author Card -->
			<div class="aanur-author-bio-card" style="margin-top: 48px;">
				<div class="aanur-author-avatar-lg">
					<?php echo esc_html( substr( get_the_author(), 0, 2 ) ); ?>
				</div>
				<div class="aanur-author-bio-info">
					<strong class="aanur-author-bio-name" style="display: block; font-size: 18px; font-weight: 600; color: var(--aanur-cream); margin-bottom: 6px;"><?php the_author(); ?></strong>
					<p class="aanur-author-bio-text">
						<?php
						$bio = get_the_author_meta( 'description' );
						echo $bio ? esc_html( $bio ) : esc_html__( 'Product leader & engineer at Aanur Studio, writing about modern UI/UX design systems, cross-platform Flutter development, and technical organic growth architectures.', 'aanur' );
						?>
					</p>
				</div>
			</div>

			<!-- Comments Section -->
			<?php
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
			?>
		</div>

		<!-- Related Posts Section -->
		<section class="wrap aanur-related-posts-section" style="margin-top: 96px; padding-top: 64px; border-top: 1px solid var(--aanur-hairline);">
			<div class="aanur-section-header-flex" style="margin-bottom: 36px;">
				<h2 class="aanur-section-heading" style="font-size: 32px;"><?php esc_html_e( 'More from the Studio', 'aanur' ); ?></h2>
				<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="link">
					<?php esc_html_e( 'All insights & articles', 'aanur' ); ?> &rarr;
				</a>
			</div>

			<div class="aanur-posts-grid" style="padding-top: 0; padding-bottom: 0;">
				<?php
				$related_args = array(
					'post_type'      => 'post',
					'posts_per_page' => 3,
					'post__not_in'   => array( get_the_ID() ),
					'no_found_rows'  => true,
				);
				$related_query = new WP_Query( $related_args );
				if ( $related_query->have_posts() ) :
					while ( $related_query->have_posts() ) :
						$related_query->the_post();
				?>
					<article class="aanur-post-card">
						<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="aanur-post-card-thumb">
							<?php the_post_thumbnail( 'medium_large' ); ?>
						</a>
						<?php else : ?>
						<a href="<?php the_permalink(); ?>" class="aanur-post-card-thumb" style="display: flex; align-items: center; justify-content: center; background: #EDECE6;">
							<span class="d" style="font-weight: 700; color: #E8461A; font-size: 24px;"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Aanur' ); ?></span>
						</a>
						<?php endif; ?>

						<div class="aanur-post-card-body">
							<div style="font-size: 13px; color: var(--aanur-muted); margin-bottom: 10px;">
								<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
								<span style="margin: 0 6px;">&bull;</span>
								<span><?php echo esc_html( aanur_reading_time() ); ?></span>
							</div>
							<h3 class="aanur-post-card-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<div class="aanur-post-card-excerpt">
								<?php echo wp_trim_words( get_the_excerpt(), 18 ); ?>
							</div>
							<a href="<?php the_permalink(); ?>" class="link" style="align-self: flex-start;">
								<?php esc_html_e( 'Read article', 'aanur' ); ?> &rarr;
							</a>
						</div>
					</article>
				<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</section>

		<!-- Bottom Discovery CTA -->
		<section class="wrap aanur-bottom-cta" style="margin-top: 100px;">
			<div class="aanur-bottom-cta-box">
				<div class="g12" style="align-items: center;">
					<div class="c8">
						<p class="label"><?php esc_html_e( 'Stay Informed', 'aanur' ); ?></p>
						<h2 class="aanur-bottom-cta-title">
							<?php esc_html_e( 'Building a product or scaling an engineering team?', 'aanur' ); ?>
						</h2>
						<p class="aanur-bottom-cta-text">
							<?php esc_html_e( 'Partner directly with Aanur for your next milestone. We offer fixed-scope sprints and embedded monthly retainers.', 'aanur' ); ?>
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

	</article>
	<?php endwhile; ?>
</div>

<?php
get_footer();
