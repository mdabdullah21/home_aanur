<?php
/**
 * The template for displaying all standard WordPress pages (Privacy Policy, Terms, etc.)
 *
 * Senior Editorial Light document layout with 72ch reading measure.
 *
 * @package Aanur
 */

get_header();
?>

<main id="primary" class="aanur-light-main">
	<?php
	while ( have_posts() ) :
		the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'aanur-default-page-article' ); ?>>

		<!-- Editorial Document Header -->
		<header class="aanur-sub-hero" style="padding-bottom: 40px;">
			<div class="wrap" style="max-width: 920px;">
				<?php aanur_breadcrumbs(); ?>

				<div style="margin-top: 24px;">
					<span style="font-size: 14px; font-weight: 600; color: #4A4F5C; display: block; margin-bottom: 12px;">
						<?php printf( esc_html__( 'Last updated: %s', 'aanur' ), esc_html( get_the_modified_date( 'F j, Y' ) ) ); ?>
					</span>
					<h1 class="d" style="margin: 0; font-size: clamp(38px, 5vw, 60px); font-weight: 700; line-height: 1.04; letter-spacing: -0.03em; color: #0B0D12;">
						<?php the_title(); ?><span style="color: #B8340A;">.</span>
					</h1>
					<?php if ( has_excerpt() ) : ?>
					<p style="margin: 18px 0 0; font-size: 19px; line-height: 1.6; color: #3A3F4B; max-width: 65ch;">
						<?php echo esc_html( get_the_excerpt() ); ?>
					</p>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<!-- Document Content Card -->
		<section class="wrap" style="max-width: 920px; margin-top: 48px; margin-bottom: 48px;">
			<div class="aanur-light-card" style="padding: clamp(24px, 4vw, 48px);">
				<div class="aanur-article-body aanur-article-content" style="font-size: 17px; line-height: 1.75; color: #1E222B; max-width: 72ch;">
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
			</div>
		</section>

		<?php aanur_render_bottom_cta(); ?>

	</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
