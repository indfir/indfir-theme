<?php
/**
 * Site Footer for Indfir 2026.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;
?>

<footer class="if-footer" aria-label="<?php esc_attr_e( 'Footer', 'indfir-2026' ); ?>">
	<div class="if-wrap">
		<div class="if-footer__grid">
			<div class="if-footer__brand">
				<span class="if-footer__wordmark">indfir</span>
				<span class="if-footer__tagline">Elevating your future.</span>
			</div>

			<nav class="if-footer__col if-footer__col--rubrik" aria-label="<?php esc_attr_e( 'Rubrik Footer', 'indfir-2026' ); ?>">
				<span class="if-footer__label"><?php esc_html_e( 'RUBRIK', 'indfir-2026' ); ?></span>
				<?php
				$rubrik_map = indfir_get_rubrik_map();
				foreach ( $rubrik_map as $r ) :
					if ( '00' === $r['num'] ) continue;
					?>
					<a href="<?php echo esc_url( $r['url'] ); ?>"><?php echo esc_html( $r['name'] ); ?></a>
				<?php endforeach; ?>
			</nav>

			<nav class="if-footer__col if-footer__col--about" aria-label="<?php esc_attr_e( 'Tentang indfir', 'indfir-2026' ); ?>">
				<span class="if-footer__label"><?php esc_html_e( 'TENTANG', 'indfir-2026' ); ?></span>
				<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Tentang kami', 'indfir-2026' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Kontak', 'indfir-2026' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/pedoman-media-siber/' ) ); ?>"><?php esc_html_e( 'Pedoman Media Siber', 'indfir-2026' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/editorial-policy/' ) ); ?>"><?php esc_html_e( 'Pedoman Redaksi', 'indfir-2026' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/disclaimer/' ) ); ?>"><?php esc_html_e( 'Disclaimer', 'indfir-2026' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Kebijakan Privasi', 'indfir-2026' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/terms-of-service/' ) ); ?>"><?php esc_html_e( 'Syarat & Ketentuan', 'indfir-2026' ); ?></a>
			</nav>
		</div>

		<div class="if-footer__bottom">
			<span class="if-footer__copy">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> INDFIR.COM</span>
			<span class="if-footer__lang">Bahasa Indonesia</span>
		</div>
	</div>
</footer>

<button type="button" class="if-top" id="if-top" aria-label="<?php esc_attr_e( 'Kembali ke atas', 'indfir-2026' ); ?>">
	<?php echo indfir_icon( 'arrow-up' ); // phpcs:ignore ?>
</button>

<?php wp_footer(); ?>
</body>
</html>
