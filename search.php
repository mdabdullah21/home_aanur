<?php
/**
 * The template for displaying search results pages
 *
 * @package Aanur
 */

get_header();
?>

<div class="aanur-page-shell">
	<!-- Search Header -->
	<header class="aanur-page-hero">
		<div class="wrap">
			<?php aanur_breadcrumbs(); ?>
			<div class="g12" style="align-items: end; margin-top: 16px;">
				<div class="c8">
					<p class="label" style="margin-bottom: 14px;"><?php esc_html_e( 'Search Results', 'aanur' ); ?></p>
					<h1 class="aanur-page-hero-title">
						<?php
						/* translators: %s: search query */
						printf( esc_html__( 'Results for: &ldquo;%s&rdquo;', 'aanur' ), esc_html( get_search_query() ) );
						?>
					</h1>
				</div>
				<div class="c4">
					<form role="search" method="get" class="aanur-search-bar" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; gap: 8px;">
						<input type="search" class="aanur-input" placeholder="<?php esc_attr_e( 'Search again...', 'aanur' ); ?>" value="<?php echo get_search_query(); ?>" name="s" required style="padding: 12px 18px; font-size: 14px;">
						<button type="submit" class="btn" style="padding: 12px 20px;">
							<?php esc_html_e( 'Search', 'aanur' ); ?>
						</button>
					</form>
				</div>
			</div>
		</div>
	</header>

	<!-- Results Listing -->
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
							<div style="font-size: 12px; color: var(--aanur-muted); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">
								<span><?php echo esc_html( get_post_type() ); ?></span>
								<span style="margin: 0 4px;">&bull;</span>
								<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
							</div>

							<h2 class="aanur-post-card-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>

							<div class="aanur-post-card-excerpt">
								<?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
							</div>

							<div style="margin-top: auto; padding-top: 16px;">
								<a href="<?php the_permalink(); ?>" class="link">
									<?php esc_html_e( 'View entry', 'aanur' ); ?> &rarr;
								</a>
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
				<h2 style="font-size: 28px; color: var(--aanur-cream); margin-bottom: 12px; font-weight: 600;">
					<?php esc_html_e( 'No matching results found', 'aanur' ); ?>
				</h2>
				<p style="color: var(--aanur-muted); max-width: 520px; margin: 0 auto 32px; font-size: 16px;">
					<?php esc_html_e( 'Sorry, but nothing matched your search terms. Please check your spelling or explore the popular studio destinations below:', 'aanur' ); ?>
				</p>
				<div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
					<a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="btn btn-outline">
						<?php esc_html_e( 'Selected Work', 'aanur' ); ?> &rarr;
					</a>
					<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn btn-outline">
						<?php esc_html_e( 'Our Services', 'aanur' ); ?> &rarr;
					</a>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn">
						<?php esc_html_e( 'Contact Us', 'aanur' ); ?> &rarr;
					</a>
				</div>
			</div>
		<?php endif; ?>
	</section>
</div>

<?php
get_footer();
