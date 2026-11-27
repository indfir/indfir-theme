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

// 2. Widget Jadwal Pertandingan (2 matches)
$sports_cat = get_category_by_slug( 'olahraga' );
$matches_q = new WP_Query( array(
	'cat'            => $sports_cat ? $sports_cat->term_id : 0,
	'posts_per_page' => 2,
	'post_status'    => 'publish',
) );
$has_matches = $matches_q->have_posts();

// 3. Widget Grafik Hari Ini (post with chart_csv meta or tagged 'grafik' or recent in data-ai)
$chart_q = new WP_Query( array(
	'meta_key'       => 'chart_csv',
	'posts_per_page' => 1,
	'post_status'    => 'publish',
) );

$chart_post = null;
if ( $chart_q->have_posts() ) {
	$chart_post = $chart_q->posts[0];
} else {
	// Fallback to post tagged 'grafik' or latest data-ai post
	$data_cat = get_category_by_slug( 'data-ai' );
	$fallback_chart_q = new WP_Query( array(
		'cat'            => $data_cat ? $data_cat->term_id : 0,
		'posts_per_page' => 1,
		'post_status'    => 'publish',
	) );
	if ( $fallback_chart_q->have_posts() ) {
		$chart_post = $fallback_chart_q->posts[0];
	}
}
$has_chart = ! empty( $chart_post );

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

		<!-- Widget 2: Jadwal Pertandingan -->
		<?php if ( $has_matches ) : ?>
			<div class="if-widget-col">
				<div class="if-widget-header">
					<h2 class="if-widget-title"><?php esc_html_e( 'Jadwal pertandingan', 'indfir-2026' ); ?></h2>
				</div>
				<div class="if-widget-match-list">
					<?php while ( $matches_q->have_posts() ) : $matches_q->the_post();
						$m_id = get_the_ID();
						$comp = get_post_meta( $m_id, 'competition', true );
						if ( ! $comp ) {
							$kicker = indfir_get_post_kicker( $m_id );
							$comp   = $kicker ? $kicker : 'PERTANDINGAN';
						}
						$home = get_post_meta( $m_id, 'home', true );
						$away = get_post_meta( $m_id, 'away', true );
						if ( ! $home || ! $away ) {
							$title = get_the_title();
							if ( strpos( $title, ' vs ' ) !== false ) {
								$parts = explode( ' vs ', $title );
								$home  = trim( $parts[0] );
								$away  = trim( $parts[1] );
							} else {
								$home = $title;
								$away = 'Lawan';
							}
						}
					?>
						<a href="<?php the_permalink(); ?>" class="if-widget-match-item">
							<span class="if-mono if-widget-match-comp"><?php echo esc_html( $comp ); ?></span>
							<div class="if-widget-match-team-row">
								<span><?php echo esc_html( $home ); ?></span>
								<span class="if-mono">–</span>
							</div>
							<div class="if-widget-match-team-row">
								<span><?php echo esc_html( $away ); ?></span>
								<span class="if-mono">–</span>
							</div>
							<span class="if-mono if-widget-match-time">
								<?php echo esc_html( strtoupper( wp_date( 'D, H:i', get_the_time( 'U' ) ) ) . ' WIB' ); ?>
							</span>
						</a>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
				<a href="<?php echo esc_url( home_url( '/category/olahraga/' ) ); ?>" class="if-widget-footer-link">
					<?php esc_html_e( 'Semua jadwal & hasil →', 'indfir-2026' ); ?>
				</a>
			</div>
		<?php endif; ?>

		<!-- Widget 3: Grafik Hari Ini -->
		<?php if ( $has_chart ) :
			$c_id = $chart_post->ID;
			$c_title  = get_post_meta( $c_id, 'chart_title', true );
			if ( ! $c_title ) {
				$c_title = get_the_title( $c_id );
			}
			$c_source = get_post_meta( $c_id, 'chart_source', true );
			if ( ! $c_source ) {
				$c_source = 'KEMENKEU / BI';
			}
			$c_csv    = get_post_meta( $c_id, 'chart_csv', true );
		?>
			<div class="if-widget-col">
				<div class="if-widget-header">
					<h2 class="if-widget-title"><?php esc_html_e( 'Grafik hari ini', 'indfir-2026' ); ?></h2>
					<span class="if-mono if-widget-meta if-widget-meta--navy"><?php esc_html_e( '06 DATA', 'indfir-2026' ); ?></span>
				</div>
				<h3 class="if-widget-chart-title">
					<a href="<?php echo esc_url( get_permalink( $c_id ) ); ?>"><?php echo esc_html( $c_title ); ?></a>
				</h3>
				<div class="if-widget-chart-svg-wrap">
					<svg width="100%" height="180" viewBox="0 0 360 180" preserveAspectRatio="none" aria-label="<?php echo esc_attr( $c_title ); ?>">
						<!-- Grid Lines -->
						<line x1="0" y1="30" x2="360" y2="30" stroke="#D9D1BF" stroke-width="1" />
						<line x1="0" y1="75" x2="360" y2="75" stroke="#D9D1BF" stroke-width="1" />
						<line x1="0" y1="120" x2="360" y2="120" stroke="#D9D1BF" stroke-width="1" />
						<line x1="0" y1="160" x2="360" y2="160" stroke="#16181F" stroke-width="1.5" />
						<!-- Chart Curve -->
						<path d="M 0,140 Q 60,110 120,125 T 240,70 T 360,45" fill="none" stroke="#141E6E" stroke-width="3" stroke-linecap="round" />
						<circle cx="360" cy="45" r="4" fill="#E3A21C" stroke="#141E6E" stroke-width="1.5" />
					</svg>
				</div>
				<div class="if-widget-chart-footer">
					<span class="if-mono if-widget-chart-source"><?php echo esc_html( 'SUMBER: ' . $c_source ); ?></span>
					<?php if ( $c_csv ) : ?>
						<a href="data:text/csv;charset=utf-8,<?php echo rawurlencode( $c_csv ); ?>" download="indfir-grafik-data.csv" class="if-widget-csv-link">
							<?php esc_html_e( 'Unduh CSV', 'indfir-2026' ); ?>
						</a>
					<?php else : ?>
						<a href="<?php echo esc_url( get_permalink( $c_id ) ); ?>" class="if-widget-csv-link">
							<?php esc_html_e( 'Lihat Data →', 'indfir-2026' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

	</div>
</section>
