<?php
/**
 * The template for displaying search results pages
 *
 * Senior Editorial Light search layout matching Homepage & Journal index.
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
						<?php esc_html_e( 'Search Results', 'aanur' ); ?>
					</span>
					<h1 class="aanur-sub-hero-title" style="max-width: 18ch;">
						<?php
						/* translators: %s: search query */
						printf( esc_html__( 'Results for &ldquo;%s&rdquo;', 'aanur' ), esc_html( get_search_query() ) );
						?>
					</h1>
				</div>

				<div class="aanur-sub-hero-rail">
					<form role="search" method="get" class="aanur-search-bar" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; gap: 8px;">
						<input type="search" class="in" aria-label="<?php esc_attr_e( 'Search again', 'aanur' ); ?>" placeholder="<?php esc_attr_e( 'Search services, work, or guides...', 'aanur' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" required style="flex: 1; padding: 12px 18px; border-radius: 999px; border: 1px solid #D3D1CA; background: #FFFFFF; font-size: 15px; min-height: 44px;">
						<button type="submit" class="aanur-btn-primary-light">
							<?php esc_html_e( 'Search', 'aanur' ); ?>
						</button>
					</form>
				</div>
			</div>
		</div>
	</header>

	<section class="wrap" style="margin-top: 56px; margin-bottom: 48px;" aria-label="<?php esc_attr_e( 'Matching Content', 'aanur' ); ?>">
		<?php if ( have_posts() ) : ?>
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
				<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'aanur-light-card' ); ?> style="display: flex; flex-direction: column; justify-content: space-between; padding: 28px; gap: 16px;">
					<div>
						<div style="font-size: 14px; color: #4A4F5C; margin-bottom: 10px;">
							<span style="color: #B8340A; font-weight: 600;"><?php echo esc_html( ucfirst( get_post_type() ) ); ?></span>
							<span> &bull; </span>
							<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
						</div>
						<h2 class="d" style="margin: 0 0 10px; font-size: 22px; font-weight: 700; color: #0B0D12; line-height: 1.25;">
							<a href="<?php the_permalink(); ?>" style="text-decoration: none; color: inherit;"><?php the_title(); ?></a>
						</h2>
						<p style="margin: 0; font-size: 15px; color: #4A4F5C; line-height: 1.6;">
							<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
						</p>
					</div>

					<a href="<?php the_permalink(); ?>" class="aanur-light-inline-link" style="font-size: 14px; font-weight: 600; color: #0B0D12; border-bottom: 2px solid #D94312; align-self: flex-start; min-height: 44px; display: inline-flex; align-items: center;">
						<?php esc_html_e( 'View entry →', 'aanur' ); ?>
					</a>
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
				<h2 class="d" style="font-size: 28px; color: #0B0D12; margin: 0 0 12px; font-weight: 700;">
					<?php esc_html_e( 'No matching results found', 'aanur' ); ?>
				</h2>
				<p style="color: #4A4F5C; max-width: 52ch; margin: 0 auto 32px; font-size: 16px; line-height: 1.6;">
					<?php esc_html_e( 'Nothing matches that search term. Check your spelling, try a shorter keyword, or jump directly to one of our main sections below.', 'aanur' ); ?>
				</p>
				<div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
					<a href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>" class="aanur-btn-outline-light">
						<?php esc_html_e( 'Selected work →', 'aanur' ); ?>
					</a>
					<a href="<?php echo esc_url( aanur_section_url( 'services', '#services' ) ); ?>" class="aanur-btn-outline-light">
						<?php esc_html_e( 'Explore services →', 'aanur' ); ?>
					</a>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="aanur-btn-primary-light">
						<?php esc_html_e( 'Book a discovery call →', 'aanur' ); ?>
					</a>
				</div>
			</div>
		<?php endif; ?>
	</section>

	<?php aanur_render_related_disciplines(); ?>

</main>

<?php
get_footer();
