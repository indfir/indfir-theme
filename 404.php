<?php
/**
 * 404 Error Template.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="if-content" class="if-404-page">
	<div class="if-wrap" style="padding: 72px 0 96px; max-width: 800px;">
		<?php indfir_breadcrumbs(); ?>
		<span class="if-mono" style="font-size: 11px; letter-spacing: 0.08em; color: var(--if-navy); font-weight: 600;">
			<?php esc_html_e( 'KESALAHAN 404', 'indfir-2026' ); ?>
		</span>
		<h1 style="font-family: var(--if-font-head); font-size: 108px; line-height: 0.9; margin: 12px 0 24px; letter-spacing: -0.04em;">
			404
		</h1>
		<p style="font-size: 22px; line-height: 1.5; color: var(--if-body); margin-bottom: 32px;">
			<?php esc_html_e( 'Halaman yang Anda tuju tidak ditemukan atau telah dipindahkan ke alamat baru.', 'indfir-2026' ); ?>
		</p>

		<!-- Search Form -->
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; gap: 8px; margin-bottom: 48px; max-width: 500px;">
			<input type="search" name="s" placeholder="<?php esc_attr_e( 'Cari topik atau peristiwa...', 'indfir-2026' ); ?>" style="flex-grow: 1; height: 44px; padding: 0 16px; border: 1px solid var(--if-ink); background: var(--if-bg); color: var(--if-ink); font-family: var(--if-font-body); font-size: 15px;">
			<button type="submit" class="if-btn if-btn--ink"><?php esc_html_e( 'Cari', 'indfir-2026' ); ?></button>
		</form>

		<div style="border-top: 1px solid var(--if-line); padding-top: 32px;">
			<span class="if-mono" style="font-size: 10.5px; color: var(--if-muted); display: block; margin-bottom: 16px;">
				<?php esc_html_e( 'JELAJAHI RUBRIK INDFIR:', 'indfir-2026' ); ?>
			</span>
			<div class="if-cat-chips">
				<?php
				$rubriks = indfir_get_rubrik_config();
				foreach ( $rubriks as $slug => $cfg ) :
					$cat_obj = get_category_by_slug( $slug );
					$url = $cat_obj ? get_category_link( $cat_obj ) : home_url( '/' . $slug . '/' );
					?>
					<a href="<?php echo esc_url( $url ); ?>" class="if-cat-chip">
						<?php echo esc_html( $cfg['number'] . ' ' . $cfg['name'] ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
