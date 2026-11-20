<?php
/**
 * Market Charts Template Part (IHSG, USD/IDR, XAU/USD, BTC/USD).
 * Conforms to Indfir.com editorial design system with real-time market data.
 * Used in Category Ekonomi.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

$market_data = indfir_get_market_data();
if ( empty( $market_data ) || empty( $market_data['items'] ) ) {
	$market_data = array( 'items' => array() );
}

$last_updated = isset( $market_data['timestamp'] ) ? $market_data['timestamp'] : current_time( 'timestamp' );
$market_fresh = ( current_time( 'timestamp' ) - $last_updated ) <= 86400;

$ihsg_item   = null;
$usdidr_item = null;

foreach ( $market_data['items'] as $item ) {
	if ( 'IHSG' === $item['symbol'] ) {
		$ihsg_item = $item;
	}
	if ( 'USD/IDR' === $item['symbol'] ) {
		$usdidr_item = $item;
	}
}

$cards = array();
if ( $market_fresh && $ihsg_item && $usdidr_item ) {
	$cards['ihsg']   = array(
		'id'         => 'ihsg',
		'item'       => $ihsg_item,
		'title'      => 'IHSG',
		'subtitle'   => ! empty( $ihsg_item['ticker'] ) ? $ihsg_item['ticker'] : 'IDX: COMPOSITE',
		'timeframes' => indfir_get_chart_timeframes( $ihsg_item ),
		'decimals'   => 2,
	);
	$cards['usdidr'] = array(
		'id'         => 'usdidr',
		'item'       => $usdidr_item,
		'title'      => 'USD / IDR',
		'subtitle'   => ! empty( $usdidr_item['ticker'] ) ? $usdidr_item['ticker'] : 'CURRENCY: USDIDR',
		'timeframes' => indfir_get_chart_timeframes( $usdidr_item ),
		'decimals'   => 0,
	);
}

$binance_cards = array(
	'xauusd' => array( 'PAXGUSDT', 'XAU / USD', 'GOLD SPOT · VIA PAXG' ),
	'btcusd' => array( 'BTCUSDT', 'BTC / USD', 'CRYPTO: BTCUSDT' ),
);
foreach ( $binance_cards as $card_id => $bc ) {
	$bn = indfir_get_binance_card( $bc[0] );
	if ( $bn ) {
		$cards[ $card_id ] = array(
			'id'         => $card_id,
			'item'       => $bn['item'],
			'title'      => $bc[1],
			'subtitle'   => $bc[2],
			'timeframes' => $bn['timeframes'],
			'decimals'   => 2,
		);
	}
}

if ( empty( $cards ) ) {
	return;
}
?>

<section class="if-cat-charts" aria-label="<?php esc_attr_e( 'Market Charts', 'indfir-2026' ); ?>">
	<div class="if-wrap if-cat-charts__grid">
		<?php foreach ( $cards as $card_key => $card ) :
			$c_item       = $card['item'];
			$c_tf         = $card['timeframes'];
			$c_1d         = $c_tf['1D'];
			$is_up        = ! empty( $c_1d['up'] );
			$time_display = ! empty( $c_item['time_str'] ) ? $c_item['time_str'] : wp_date( 'j M, H.i', current_time( 'timestamp' ) ) . ' WIB';
			$svg_markup   = indfir_render_gf_chart_svg( $card['id'], $c_1d, 540, 200 );
		?>
		<article class="if-cat-chart-card js-cat-chart-card js-gf-card" data-symbol="<?php echo esc_attr( $card['id'] ); ?>" data-decimals="<?php echo esc_attr( $card['decimals'] ); ?>" data-price="<?php echo esc_attr( $c_item['value'] ); ?>" data-change="<?php echo esc_attr( $c_item['change'] ); ?>" data-up="<?php echo $is_up ? '1' : '0'; ?>">
			<!-- Header: Symbol + Subtitle on Left, Change Badge on Right -->
			<div class="if-cat-chart-card__top">
				<div class="if-cat-chart-card__title-group">
					<h2 class="if-cat-chart-card__title"><?php echo esc_html( $card['title'] ); ?></h2>
					<span class="if-mono if-cat-chart-card__subtitle"><?php echo esc_html( $card['subtitle'] ); ?></span>
				</div>
				<div class="if-mono if-cat-chart-card__badge js-gf-pill <?php echo $is_up ? 'is-up' : 'is-down'; ?>">
					<?php if ( $is_up ) : ?>
						<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="18 15 12 9 6 15"/></svg>
					<?php else : ?>
						<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
					<?php endif; ?>
					<span class="js-gf-pct"><?php echo esc_html( ltrim( $c_item['change'], '+-' ) ); ?></span>
				</div>
			</div>

			<!-- Price Row -->
			<div class="if-cat-chart-card__price-row">
				<div class="if-mono if-cat-chart-card__price js-gf-price"><?php echo esc_html( $c_item['value'] ); ?></div>
				<span class="if-mono if-cat-chart-card__delta js-gf-delta <?php echo $is_up ? 'is-up' : 'is-down'; ?>">
					<?php echo esc_html( ! empty( $c_item['delta_text'] ) ? $c_item['delta_text'] : $c_1d['delta'] ); ?>
				</span>
				<span class="if-mono if-cat-chart-card__time"><?php echo esc_html( $time_display ); ?></span>
			</div>

			<!-- Timeframe Tabs -->
			<div class="if-cat-chart-card__tabs if-gf-card__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Pilihan rentang waktu', 'indfir-2026' ); ?>">
				<?php
				$tabs = array( '1D', '5D', '1M', '6M', 'YTD', '1Y', '5Y', 'Max' );
				foreach ( $tabs as $tab_label ) :
					$active_cls = ( '1D' === $tab_label ) ? ' is-active' : '';
				?>
					<button type="button" role="tab" class="if-mono if-cat-chart-card__tab if-gf-card__tab<?php echo esc_attr( $active_cls ); ?>" data-range="<?php echo esc_attr( $tab_label ); ?>" aria-selected="<?php echo '1D' === $tab_label ? 'true' : 'false'; ?>">
						<?php echo esc_html( $tab_label ); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<!-- SVG Chart Canvas with Interactive Tooltip -->
			<div class="if-cat-chart-card__chart-wrap js-gf-chart-wrap">
				<?php echo $svg_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="if-cat-chart-card__tooltip js-gf-tooltip" aria-hidden="true">
					<div class="if-mono if-cat-chart-card__tooltip-val js-gf-tooltip-val"><?php echo esc_html( $c_item['value'] ); ?></div>
					<div class="if-mono if-cat-chart-card__tooltip-time js-gf-tooltip-time"><?php echo esc_html( $time_display ); ?></div>
				</div>
			</div>

			<!-- Market Statistics Grid -->
			<div class="if-cat-chart-card__stats">
				<div class="if-cat-chart-card__stat-item">
					<span class="if-mono if-cat-chart-card__stat-label"><?php esc_html_e( 'Open', 'indfir-2026' ); ?></span>
					<span class="if-mono if-cat-chart-card__stat-val"><?php echo esc_html( ! empty( $c_item['open'] ) ? $c_item['open'] : '-' ); ?></span>
				</div>
				<div class="if-cat-chart-card__stat-item">
					<span class="if-mono if-cat-chart-card__stat-label"><?php esc_html_e( 'Low', 'indfir-2026' ); ?></span>
					<span class="if-mono if-cat-chart-card__stat-val"><?php echo esc_html( ! empty( $c_item['low'] ) ? $c_item['low'] : '-' ); ?></span>
				</div>
				<div class="if-cat-chart-card__stat-item">
					<span class="if-mono if-cat-chart-card__stat-label"><?php esc_html_e( '52-wk high', 'indfir-2026' ); ?></span>
					<span class="if-mono if-cat-chart-card__stat-val"><?php echo esc_html( ! empty( $c_item['high_52w'] ) ? $c_item['high_52w'] : '-' ); ?></span>
				</div>
				<div class="if-cat-chart-card__stat-item">
					<span class="if-mono if-cat-chart-card__stat-label"><?php esc_html_e( 'High', 'indfir-2026' ); ?></span>
					<span class="if-mono if-cat-chart-card__stat-val"><?php echo esc_html( ! empty( $c_item['high'] ) ? $c_item['high'] : '-' ); ?></span>
				</div>
				<div class="if-cat-chart-card__stat-item">
					<span class="if-mono if-cat-chart-card__stat-label"><?php esc_html_e( 'Prev close', 'indfir-2026' ); ?></span>
					<span class="if-mono if-cat-chart-card__stat-val"><?php echo esc_html( ! empty( $c_item['prev_close'] ) ? $c_item['prev_close'] : '-' ); ?></span>
				</div>
				<div class="if-cat-chart-card__stat-item">
					<span class="if-mono if-cat-chart-card__stat-label"><?php esc_html_e( '52-wk low', 'indfir-2026' ); ?></span>
					<span class="if-mono if-cat-chart-card__stat-val"><?php echo esc_html( ! empty( $c_item['low_52w'] ) ? $c_item['low_52w'] : '-' ); ?></span>
				</div>
			</div>

			<!-- Embedded Timeframe JSON Data for Client-side Tab Switch & Tooltip -->
			<script type="application/json" class="js-gf-data">
				<?php echo wp_json_encode( $c_tf ); ?>
			</script>
		</article>
		<?php endforeach; ?>
	</div>
</section>
