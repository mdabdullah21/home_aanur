<?php
/**
 * The template for displaying all default pages
 *
 * @package Aanur
 */

get_header();
?>

<div class="aanur-page-shell">
	<?php
	while ( have_posts() ) :
		the_post();
	?>
		<header class="aanur-page-hero">
			<div class="wrap">
				<?php aanur_breadcrumbs(); ?>
				<div style="margin-top: 16px;">
					<h1 class="aanur-page-hero-title">
						<?php the_title(); ?>
					</h1>
					<?php if ( has_excerpt() ) : ?>
					<p class="aanur-page-hero-desc" style="margin-top: 16px;">
						<?php echo get_the_excerpt(); ?>
					</p>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<div class="wrap" style="padding-top: 48px; padding-bottom: 96px;">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'aanur-default-page-article' ); ?>>
				<div class="aanur-article-body" style="max-width: 860px;">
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
			</article>
		</div>
	<?php endwhile; ?>
</div>

<?php
get_footer();
