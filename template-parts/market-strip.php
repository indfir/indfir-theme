<?php
/**
 * Market Strip Template Part (Pasar Hari Ini).
 * Used in Category Ekonomi and Homepage v2.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

$market_data = indfir_get_market_data();
if ( empty( $market_data ) || empty( $market_data['items'] ) ) {
	return;
}

$last_updated = isset( $market_data['timestamp'] ) ? $market_data['timestamp'] : current_time( 'timestamp' );
// Hide if stale for more than 24 hours
if ( ( current_time( 'timestamp' ) - $last_updated ) > 86400 ) {
	return;
}
?>

<section class="if-market-strip" aria-label="<?php esc_attr_e( 'Pasar Hari Ini', 'indfir-2026' ); ?>">
	<div class="if-wrap if-market-strip__inner">
		<div class="if-market-strip__label">
			<span class="if-mono if-market-strip__tag"><?php esc_html_e( 'PASAR HARI INI', 'indfir-2026' ); ?></span>
			<span class="if-mono if-market-strip__time"><?php echo esc_html( 'PENUTUPAN ' . wp_date( 'j M', $last_updated ) ); ?></span>
		</div>
		<div class="if-market-strip__items">
			<?php foreach ( $market_data['items'] as $item ) :
				$is_up = ! empty( $item['up'] );
			?>
				<div class="if-market-strip__item">
					<div class="if-market-strip__item-header">
						<span class="if-mono if-market-strip__sym"><?php echo esc_html( $item['symbol'] ); ?></span>
						<span class="if-mono if-market-strip__change <?php echo $is_up ? 'is-up' : 'is-down'; ?>">
							<?php echo esc_html( $item['change'] ); ?>
						</span>
					</div>
					<div class="if-market-strip__item-val-row">
						<span class="if-mono if-market-strip__val"><?php echo esc_html( $item['value'] ); ?></span>
						<svg class="if-market-strip__spark" width="56" height="18" viewBox="0 0 56 18" aria-hidden="true">
							<?php if ( $is_up ) : ?>
								<polyline points="0,14 14,12 28,15 42,7 56,3" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
							<?php else : ?>
								<polyline points="0,4 14,7 28,5 42,12 56,16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
							<?php endif; ?>
						</svg>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
