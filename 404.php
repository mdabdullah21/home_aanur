<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Aanur
 */

get_header( 'light' );
?>

<div class="wrap" style="padding: 120px 0 140px; min-height: 70vh; display: flex; align-items: center; justify-content: center;">
	<div style="text-align: center; max-width: 680px; width: 100%;">
		<p style="font-size: 14px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: #B8340A; margin-bottom: 12px;">
			<?php esc_html_e( 'Error 404', 'aanur' ); ?>
		</p>
		<h1 class="d" style="font-size: clamp(64px, 10vw, 120px); font-weight: 800; line-height: 0.95; margin: 0 0 16px; color: #0B0D12; letter-spacing: -0.04em;">
			404
		</h1>
		<h2 class="d" style="font-size: clamp(24px, 3.5vw, 36px); font-weight: 700; margin: 0 0 16px; color: #0B0D12;">
			<?php esc_html_e( 'Page not found', 'aanur' ); ?>
		</h2>
		<p style="font-size: 16px; color: #4A4F5C; max-width: 520px; margin: 0 auto 36px; line-height: 1.6;">
			<?php esc_html_e( 'This URL is unavailable or has moved. Search for what you need below, or go straight to one of our main sections.', 'aanur' ); ?>
		</p>

		<!-- Embedded Search Bar -->
		<div style="max-width: 480px; margin: 0 auto 40px;">
			<form role="search" method="get" class="aanur-search-bar" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; gap: 8px;">
				<input type="search" class="in" aria-label="<?php esc_attr_e( 'Search the site', 'aanur' ); ?>" placeholder="<?php esc_attr_e( 'Search services, work, or guides...', 'aanur' ); ?>" name="s" required style="flex: 1; padding: 14px 20px; border-radius: 999px; border: 1px solid #D3D1CA; background: #FFFFFF; font-size: 15px; min-height: 48px;">
				<button type="submit" class="btn" style="padding: 14px 28px; border-radius: 999px; background: #0B0D12; color: #F4F3EF; font-weight: 600; font-size: 15px; min-height: 48px; cursor: pointer;">
					<?php esc_html_e( 'Search', 'aanur' ); ?>
				</button>
			</form>
		</div>

		<!-- Quick Destination Links -->
		<div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn" style="background: #D94312; color: #FFFFFF; font-weight: 600; padding: 14px 24px; border-radius: 999px; text-decoration: none; min-height: 44px; display: inline-flex; align-items: center;">
				<?php esc_html_e( 'Return home', 'aanur' ); ?> &rarr;
			</a>
			<a href="<?php echo esc_url( aanur_section_url( 'work', '#work' ) ); ?>" class="btn btn-outline" style="border: 1px solid #D3D1CA; color: #0B0D12; font-weight: 600; padding: 14px 24px; border-radius: 999px; text-decoration: none; min-height: 44px; display: inline-flex; align-items: center;">
				<?php esc_html_e( 'Selected Work', 'aanur' ); ?>
			</a>
			<a href="<?php echo esc_url( aanur_section_url( 'services', '#services' ) ); ?>" class="btn btn-outline" style="border: 1px solid #D3D1CA; color: #0B0D12; font-weight: 600; padding: 14px 24px; border-radius: 999px; text-decoration: none; min-height: 44px; display: inline-flex; align-items: center;">
				<?php esc_html_e( 'Our Services', 'aanur' ); ?>
			</a>
			<a href="<?php echo esc_url( aanur_section_url( 'pricing', '#pricing' ) ); ?>" class="btn btn-outline" style="border: 1px solid #D3D1CA; color: #0B0D12; font-weight: 600; padding: 14px 24px; border-radius: 999px; text-decoration: none; min-height: 44px; display: inline-flex; align-items: center;">
				<?php esc_html_e( 'Pricing', 'aanur' ); ?>
			</a>
			<a href="<?php echo esc_url( aanur_section_url( 'contact', '#contact' ) ); ?>" class="btn btn-outline" style="border: 1px solid #D3D1CA; color: #0B0D12; font-weight: 600; padding: 14px 24px; border-radius: 999px; text-decoration: none; min-height: 44px; display: inline-flex; align-items: center;">
				<?php esc_html_e( 'Contact', 'aanur' ); ?>
			</a>
		</div>
	</div>
</div>

<?php
get_footer( 'light' );
