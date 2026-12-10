<?php
/**
 * Homepage v2 Section B14: Transparansi Strip.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="if-home-b14" aria-label="<?php esc_attr_e( 'Standar Redaksi dan Koreksi', 'indfir-2026' ); ?>">
	<div class="if-wrap if-home-b14__inner">
		<span class="if-mono if-home-b14__tag"><?php esc_html_e( 'STANDAR REDAKSI', 'indfir-2026' ); ?></span>
		<p class="if-home-b14__statement">
			<?php esc_html_e( 'Setiap artikel di indfir.com disusun melalui kurasi sumber terpercaya, verifikasi fakta, dan pembaruan berkala. Menemukan kekeliruan data atau informasi? Laporkan kepada tim redaksi agar kami koreksi secara terbuka.', 'indfir-2026' ); ?>
		</p>
		<div class="if-home-b14__actions">
			<a href="<?php echo esc_url( home_url( '/editorial-policy/' ) ); ?>" class="if-btn if-btn--outline">
				<?php esc_html_e( 'Pedoman Redaksi', 'indfir-2026' ); ?>
			</a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="if-btn if-btn--ink">
				<?php esc_html_e( 'Laporkan koreksi', 'indfir-2026' ); ?>
			</a>
		</div>
	</div>
</section>
