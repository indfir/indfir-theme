<?php
/**
 * XAU/USD and BTC/USD chart cards for the Ekonomi category, built from
 * Binance market data (24h ticker + klines). Yahoo Finance rate-limits the
 * Hostinger server, Binance does not.
 *
 * XAU/USD is tracked through PAXG (Pax Gold, one token = one troy ounce of
 * London Good Delivery gold), so its history only starts in 2020.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

/**
 * GET a Binance public endpoint and decode the JSON body.
 *
 * @param string $path  Endpoint path, e.g. /api/v3/klines.
 * @param array  $query Query arguments.
 * @return array|false
 */
function indfir_binance_get( $path, $query ) {
	$res = wp_remote_get( add_query_arg( $query, 'https://api.binance.com' . $path ), array( 'timeout' => 4 ) );
	if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
		return false;
	}
	$data = json_decode( wp_remote_retrieve_body( $res ), true );
	return is_array( $data ) ? $data : false;
}

/**
 * Turn Binance klines into chart points labelled in WIB.
 *
 * @param array  $klines Raw kline rows.
 * @param string $format Date format for the label.
 * @return array
 */
function indfir_binance_points( $klines, $format ) {
	$tz     = new DateTimeZone( 'Asia/Jakarta' );
	$points = array();
	foreach ( $klines as $k ) {
		$close = floatval( $k[4] );
		if ( $close > 0 ) {
			$points[] = array(
				't' => wp_date( $format, intval( $k[0] / 1000 ), $tz ),
				'v' => round( $close, 2 ),
			);
		}
	}
	return $points;
}

/**
 * Four evenly spaced x-axis labels.
 *
 * @param array $points Chart points.
 * @return array
 */
function indfir_binance_x_ticks( $points ) {
	$n = count( $points );
	if ( $n < 2 ) {
		return array();
	}
	return array(
		$points[0]['t'],
		$points[ intval( ( $n - 1 ) * 0.33 ) ]['t'],
		$points[ intval( ( $n - 1 ) * 0.66 ) ]['t'],
		$points[ $n - 1 ]['t'],
	);
}

/**
 * Format a number the Indonesian way (1.234,56).
 *
 * @param float $v        Value.
 * @param int   $decimals Decimals.
 * @return string
 */
function indfir_binance_num( $v, $decimals = 2 ) {
	return number_format( $v, $decimals, ',', '.' );
}

/**
 * Build one timeframe entry with its real change over the window.
 *
 * @param array  $points Chart points.
 * @param string $suffix Delta suffix, e.g. "past 5 days".
 * @param int    $decimals Decimals.
 * @return array
 */
function indfir_binance_timeframe( $points, $suffix, $decimals ) {
	$first = $points[0]['v'];
	$last  = $points[ count( $points ) - 1 ]['v'];
	$delta = $last - $first;
	$pct   = $first > 0 ? ( $delta / $first ) * 100 : 0;
	return array(
		'points'   => $points,
		'change'   => ( $pct >= 0 ? '+' : '' ) . indfir_binance_num( $pct, 2 ) . '%',
		'delta'    => ( $delta >= 0 ? '+' : '' ) . indfir_binance_num( $delta, $decimals ) . ' ' . $suffix,
		'up'       => $delta >= 0,
		'x_ticks'  => indfir_binance_x_ticks( $points ),
		'has_prev' => false,
		'index_x'  => true,
	);
}

/**
 * Card data (item + timeframes) for a Binance symbol, cached 10 minutes.
 *
 * @param string $symbol Binance pair, BTCUSDT or PAXGUSDT.
 * @return array|null Null when Binance is unreachable.
 */
function indfir_get_binance_card( $symbol ) {
	$key = 'indfir_bn_card_' . strtolower( $symbol );
	if ( ! isset( $_GET['refresh_market'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$cached = get_transient( $key );
		if ( false !== $cached ) {
			return $cached ? $cached : null;
		}
	}

	$decimals = 2;
	$ticker   = indfir_binance_get( '/api/v3/ticker/24hr', array( 'symbol' => $symbol ) );
	$k15m     = indfir_binance_get( '/api/v3/klines', array( 'symbol' => $symbol, 'interval' => '15m', 'limit' => 96 ) );
	$k1h      = indfir_binance_get( '/api/v3/klines', array( 'symbol' => $symbol, 'interval' => '1h', 'limit' => 120 ) );
	$k1d      = indfir_binance_get( '/api/v3/klines', array( 'symbol' => $symbol, 'interval' => '1d', 'limit' => 365 ) );
	$k1w      = indfir_binance_get( '/api/v3/klines', array( 'symbol' => $symbol, 'interval' => '1w', 'limit' => 261 ) );
	$k1mo     = indfir_binance_get( '/api/v3/klines', array( 'symbol' => $symbol, 'interval' => '1M', 'limit' => 1000 ) );

	if ( ! $ticker || ! isset( $ticker['lastPrice'] ) || ! $k15m || ! $k1h || ! $k1d || ! $k1w || ! $k1mo ) {
		// Remember the failure briefly so a Binance outage does not slow every page view.
		set_transient( $key, 0, 5 * MINUTE_IN_SECONDS );
		return null;
	}

	$last  = floatval( $ticker['lastPrice'] );
	$open  = floatval( $ticker['openPrice'] );
	$delta = floatval( $ticker['priceChange'] );
	$pct   = floatval( $ticker['priceChangePercent'] );
	$up    = $pct >= 0;

	// 52-week range from the daily candles' highs and lows.
	$highs = array_map( 'floatval', array_column( $k1d, 2 ) );
	$lows  = array_map( 'floatval', array_column( $k1d, 3 ) );

	$delta_text = ( $delta >= 0 ? '+' : '' ) . indfir_binance_num( $delta, $decimals ) . ' 24h';
	$time_str   = wp_date( 'j M, H.i', time(), new DateTimeZone( 'Asia/Jakarta' ) ) . ' WIB';

	$item = array(
		'symbol'     => $symbol,
		'value'      => indfir_binance_num( $last, $decimals ),
		'change'     => ( $up ? '+' : '' ) . indfir_binance_num( $pct, 2 ) . '%',
		'delta_text' => $delta_text,
		'open'       => indfir_binance_num( $open, $decimals ),
		'high'       => indfir_binance_num( floatval( $ticker['highPrice'] ), $decimals ),
		'low'        => indfir_binance_num( floatval( $ticker['lowPrice'] ), $decimals ),
		'prev_close' => indfir_binance_num( $open, $decimals ),
		'high_52w'   => indfir_binance_num( max( $highs ), $decimals ),
		'low_52w'    => indfir_binance_num( min( $lows ), $decimals ),
		'time_str'   => $time_str,
	);

	// 24h window: Binance trades around the clock, so 1D is the last 24 hours.
	$pts_1d = indfir_binance_points( $k15m, 'H.i' );
	$pts_1d[ count( $pts_1d ) - 1 ]['v'] = round( $last, 2 );
	$tf_1d               = indfir_binance_timeframe( $pts_1d, '24h', $decimals );
	$tf_1d['change']     = $item['change'];
	$tf_1d['delta']      = $delta_text;
	$tf_1d['up']         = $up;
	$tf_1d['has_prev']   = true;
	$tf_1d['prev_close'] = round( $open, 2 );

	$pts_daily = indfir_binance_points( $k1d, 'j M' );
	$ytd_start = strtotime( wp_date( 'Y', time(), new DateTimeZone( 'Asia/Jakarta' ) ) . '-01-01 00:00:00 +0700' );
	$k_ytd     = array_values(
		array_filter(
			$k1d,
			function ( $k ) use ( $ytd_start ) {
				return ( $k[0] / 1000 ) >= $ytd_start;
			}
		)
	);

	$timeframes = array(
		'1D'  => $tf_1d,
		'5D'  => indfir_binance_timeframe( indfir_binance_points( $k1h, 'j M' ), 'past 5 days', $decimals ),
		'1M'  => indfir_binance_timeframe( array_slice( $pts_daily, -30 ), 'past month', $decimals ),
		'6M'  => indfir_binance_timeframe( array_slice( indfir_binance_points( $k1d, 'M Y' ), -182 ), 'past 6 months', $decimals ),
		'YTD' => indfir_binance_timeframe( count( $k_ytd ) >= 2 ? indfir_binance_points( $k_ytd, 'j M' ) : array_slice( $pts_daily, -2 ), 'year to date', $decimals ),
		'1Y'  => indfir_binance_timeframe( indfir_binance_points( $k1d, 'M Y' ), '1 year', $decimals ),
		'5Y'  => indfir_binance_timeframe( indfir_binance_points( $k1w, 'M Y' ), '5 years', $decimals ),
		'Max' => indfir_binance_timeframe( indfir_binance_points( $k1mo, 'Y' ), 'all time', $decimals ),
	);

	$card = array(
		'item'       => $item,
		'timeframes' => $timeframes,
	);
	set_transient( $key, $card, 10 * MINUTE_IN_SECONDS );
	return $card;
}
