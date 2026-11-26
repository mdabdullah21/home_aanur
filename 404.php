<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Aanur
 */

get_header();
?>

<div class="aanur-page-shell">
	<div class="wrap">
		<div class="aanur-404-wrap">
			<p class="label" style="color: var(--aanur-gradient-end); margin-bottom: 8px;"><?php esc_html_e( 'Error 404', 'aanur' ); ?></p>
			<h1 class="aanur-404-code">404</h1>
			<h2 style="font-size: clamp(28px, 4.5vw, 48px); font-weight: 600; margin: 0 0 16px; letter-spacing: -0.03em; color: var(--aanur-cream);">
				<?php esc_html_e( 'Page not found', 'aanur' ); ?>
			</h2>
			<p style="font-family: var(--aanur-font-body); font-size: 16px; color: var(--aanur-muted); max-width: 540px; margin: 0 auto 36px; line-height: 1.6;">
				<?php esc_html_e( 'The page you are looking for might have been moved, renamed, or no longer exists. Use the search bar below or explore our core studio pages.', 'aanur' ); ?>
			</p>

			<!-- Embedded Search Bar -->
			<div style="max-width: 480px; margin: 0 auto 40px;">
				<form role="search" method="get" class="aanur-search-bar" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; gap: 8px;">
					<input type="search" class="aanur-input" placeholder="<?php esc_attr_e( 'Search the site...', 'aanur' ); ?>" name="s" required style="padding: 14px 20px;">
					<button type="submit" class="btn" style="padding: 14px 24px;">
						<?php esc_html_e( 'Search', 'aanur' ); ?>
					</button>
				</form>
			</div>

			<!-- Quick Destination Links -->
			<div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn">
					<?php esc_html_e( 'Return home', 'aanur' ); ?> &rarr;
				</a>
				<a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="btn btn-outline">
					<?php esc_html_e( 'Selected Work', 'aanur' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn btn-outline">
					<?php esc_html_e( 'Our Services', 'aanur' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="btn btn-outline">
					<?php esc_html_e( 'Pricing', 'aanur' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline">
					<?php esc_html_e( 'Contact', 'aanur' ); ?>
				</a>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
