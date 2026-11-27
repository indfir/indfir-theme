<?php
/**
 * Homepage v2 Section B9: Widgets Row (Pasar, Pertandingan, Grafik Hari Ini).
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

// 1. Widget Pasar Data
$market_data = indfir_get_market_data();
$has_market  = ! empty( $market_data ) && ! empty( $market_data['items'] );

// 2. Widget Sorotan Olahraga / Jadwal Pertandingan
$sports_cat = get_category_by_slug( 'olahraga' );
$matches_q  = new WP_Query( array(
	'cat'                 => $sports_cat ? $sports_cat->term_id : 0,
	'posts_per_page'      => 3,
	'post_status'         => 'publish',
	'no_found_rows'       => true,
	'ignore_sticky_posts' => true,
) );
$has_matches = $matches_q->have_posts();

// 3. Widget Grafik Hari Ini: Real live IHSG 30-day trend from Yahoo Finance (^JKSE)
$ihsg_chart  = function_exists( 'indfir_fetch_yf_chart_data' ) ? indfir_fetch_yf_chart_data( '^JKSE', '1mo', '1d' ) : false;
$ihsg_points = ( ! empty( $ihsg_chart['points'] ) && count( $ihsg_chart['points'] ) >= 2 ) ? $ihsg_chart['points'] : array();
$ihsg_item   = ! empty( $market_data['items'][0] ) ? $market_data['items'][0] : null;
$has_chart   = ! empty( $ihsg_points ) || ! empty( $ihsg_item );

if ( ! $has_market && ! $has_matches && ! $has_chart ) {
	return;
}
?>

<section class="if-home-b9" aria-label="<?php esc_attr_e( 'Widget Pasar, Jadwal dan Grafik Hari Ini', 'indfir-2026' ); ?>">
	<div class="if-wrap if-widgets-grid">

		<!-- Widget 1: Pasar Hari Ini -->
		<?php if ( $has_market ) : ?>
			<div class="if-widget-col">
				<div class="if-widget-header">
					<h2 class="if-widget-title"><?php esc_html_e( 'Pasar hari ini', 'indfir-2026' ); ?></h2>
					<span class="if-mono if-widget-meta"><?php echo esc_html( 'PENUTUPAN ' . wp_date( 'j M' ) ); ?></span>
				</div>
				<div class="if-widget-market-table">
					<?php foreach ( array_slice( $market_data['items'], 0, 5 ) as $item ) :
						$is_up = ! empty( $item['up'] );
					?>
						<div class="if-widget-market-row">
							<span class="if-widget-market-name"><?php echo esc_html( $item['symbol'] ); ?></span>
							<span class="if-mono if-widget-market-val"><?php echo esc_html( $item['value'] ); ?></span>
							<span class="if-mono if-widget-market-chg <?php echo $is_up ? 'is-up' : 'is-down'; ?>">
								<?php echo esc_html( $item['change'] ); ?>
							</span>
						</div>
					<?php endforeach; ?>
				</div>
				<a href="<?php echo esc_url( home_url( '/category/ekonomi/' ) ); ?>" class="if-widget-footer-link">
					<?php esc_html_e( 'Ke rubrik Ekonomi →', 'indfir-2026' ); ?>
				</a>
			</div>
		<?php endif; ?>

		<!-- Widget 2: Sorotan Olahraga (clean editorial briefs, zero fake "Lawan" placeholders) -->
		<?php if ( $has_matches ) : ?>
			<div class="if-widget-col">
				<div class="if-widget-header">
					<h2 class="if-widget-title"><?php esc_html_e( 'Sorotan olahraga', 'indfir-2026' ); ?></h2>
					<span class="if-mono if-widget-meta"><?php esc_html_e( '04 OLAHRAGA', 'indfir-2026' ); ?></span>
				</div>
				<div class="if-widget-match-list">
					<?php while ( $matches_q->have_posts() ) : $matches_q->the_post();
						$m_id   = get_the_ID();
						$kicker = indfir_get_post_kicker( $m_id );
						$comp   = get_post_meta( $m_id, 'competition', true );
						$badge  = $comp ? $comp : ( $kicker ? $kicker : '04 OLAHRAGA' );
						$home   = get_post_meta( $m_id, 'home', true );
						$away   = get_post_meta( $m_id, 'away', true );
						$h_sc   = get_post_meta( $m_id, 'home_score', true );
						$a_sc   = get_post_meta( $m_id, 'away_score', true );
					?>
						<a href="<?php the_permalink(); ?>" class="if-widget-match-item">
							<span class="if-mono if-widget-match-comp"><?php echo esc_html( $badge ); ?></span>
							<?php if ( $home && $away ) : ?>
								<div class="if-widget-match-team-row">
									<span><?php echo esc_html( $home ); ?></span>
									<?php if ( '' !== $h_sc ) : ?><span class="if-mono"><?php echo esc_html( $h_sc ); ?></span><?php endif; ?>
								</div>
								<div class="if-widget-match-team-row">
									<span><?php echo esc_html( $away ); ?></span>
									<?php if ( '' !== $a_sc ) : ?><span class="if-mono"><?php echo esc_html( $a_sc ); ?></span><?php endif; ?>
								</div>
							<?php else : ?>
								<div class="if-widget-match-team-row">
									<span><?php echo esc_html( get_the_title() ); ?></span>
								</div>
							<?php endif; ?>
							<span class="if-mono if-widget-match-time">
								<?php echo esc_html( strtoupper( wp_date( 'D, H:i', get_the_time( 'U' ) ) ) . ' WIB' ); ?>
							</span>
						</a>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
				<a href="<?php echo esc_url( home_url( '/category/olahraga/' ) ); ?>" class="if-widget-footer-link">
					<?php esc_html_e( 'Semua berita Olahraga →', 'indfir-2026' ); ?>
				</a>
			</div>
		<?php endif; ?>

		<!-- Widget 3: Grafik Hari Ini (Real live IHSG 30-day SVG chart) -->
		<?php if ( $has_chart ) :
			$svg_w = 360;
			$svg_h = 180;
			$pad_t = 22;
			$pad_b = 26;
			$vals  = array();
			foreach ( $ihsg_points as $pt ) {
				$vals[] = floatval( $pt['v'] );
			}
			$min_v  = ! empty( $vals ) ? min( $vals ) : 0;
			$max_v  = ! empty( $vals ) ? max( $vals ) : 1;
			$span   = ( $max_v - $min_v ) > 0 ? ( $max_v - $min_v ) : 1;
			$coords = array();
			$cnt    = count( $vals );
			for ( $i = 0; $i < $cnt; $i++ ) {
				$x = ( $cnt > 1 ) ? round( ( $i / ( $cnt - 1 ) ) * ( $svg_w - 8 ) + 4, 1 ) : 4;
				$y = round( ( $svg_h - $pad_b ) - ( ( $vals[ $i ] - $min_v ) / $span ) * ( $svg_h - $pad_t - $pad_b ), 1 );
				$coords[] = array( $x, $y );
			}
			$curve_d = ( count( $coords ) >= 2 && function_exists( 'indfir_get_smooth_bezier_path' ) )
				? indfir_get_smooth_bezier_path( $coords )
				: '';
			$last_pt = ! empty( $coords ) ? end( $coords ) : array( 356, 90 );

			$ihsg_val_str = ! empty( $ihsg_item['value'] ) ? $ihsg_item['value'] : ( ! empty( $ihsg_chart['price'] ) ? number_format( $ihsg_chart['price'], 2, ',', '.' ) : '' );
			$ihsg_chg_str = ! empty( $ihsg_item['change'] ) ? $ihsg_item['change'] : '';
			$ihsg_is_up   = ! empty( $ihsg_item['up'] );
			$c_title      = $ihsg_val_str ? sprintf( 'IHSG 30 Hari: %s', $ihsg_val_str ) : 'Pergerakan IHSG 30 Hari';
			$first_lbl    = ! empty( $ihsg_points[0]['t'] ) ? $ihsg_points[0]['t'] : '';
			$last_lbl     = ! empty( $ihsg_points ) ? $ihsg_points[ count( $ihsg_points ) - 1 ]['t'] : '';
		?>
			<div class="if-widget-col">
				<div class="if-widget-header">
					<h2 class="if-widget-title"><?php esc_html_e( 'Grafik hari ini', 'indfir-2026' ); ?></h2>
					<?php if ( $ihsg_chg_str ) : ?>
						<span class="if-mono if-widget-meta <?php echo $ihsg_is_up ? 'is-up' : 'is-down'; ?>"><?php echo esc_html( $ihsg_chg_str ); ?></span>
					<?php else : ?>
						<span class="if-mono if-widget-meta if-widget-meta--navy"><?php esc_html_e( 'IHSG 1B', 'indfir-2026' ); ?></span>
					<?php endif; ?>
				</div>
				<h3 class="if-widget-chart-title">
					<a href="<?php echo esc_url( home_url( '/category/ekonomi/' ) ); ?>"><?php echo esc_html( $c_title ); ?></a>
				</h3>
				<div class="if-widget-chart-svg-wrap">
					<svg width="100%" height="180" viewBox="0 0 360 180" preserveAspectRatio="none" role="img" aria-label="<?php echo esc_attr( $c_title ); ?>">
						<line x1="0" y1="30" x2="360" y2="30" stroke="#D9D1BF" stroke-width="1" />
						<line x1="0" y1="75" x2="360" y2="75" stroke="#D9D1BF" stroke-width="1" />
						<line x1="0" y1="120" x2="360" y2="120" stroke="#D9D1BF" stroke-width="1" />
						<line x1="0" y1="160" x2="360" y2="160" stroke="#16181F" stroke-width="1.5" />
						<?php if ( $curve_d ) : ?>
							<path d="<?php echo esc_attr( $curve_d ); ?>" fill="none" stroke="#141E6E" stroke-width="2.5" stroke-linecap="round" />
							<circle cx="<?php echo esc_attr( $last_pt[0] ); ?>" cy="<?php echo esc_attr( $last_pt[1] ); ?>" r="4" fill="#E3A21C" stroke="#141E6E" stroke-width="1.5" />
						<?php endif; ?>
					</svg>
				</div>
				<div class="if-widget-chart-footer">
					<span class="if-mono if-widget-chart-source">
						<?php
						$src_txt = 'SUMBER: YAHOO FINANCE (^JKSE)';
						if ( $first_lbl && $last_lbl ) {
							$src_txt .= ' · ' . strtoupper( $first_lbl . '–' . $last_lbl );
						}
						echo esc_html( $src_txt );
						?>
					</span>
					<a href="<?php echo esc_url( home_url( '/category/ekonomi/' ) ); ?>" class="if-widget-csv-link">
						<?php esc_html_e( 'Lihat Grafik →', 'indfir-2026' ); ?>
					</a>
				</div>
			</div>
		<?php endif; ?>

	</div>
</section>
