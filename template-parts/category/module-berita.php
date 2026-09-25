<?php
/**
 * Category Module: 01 Berita - Kronologi.
 * Grouped by day, timestamp, unread marker via localStorage.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
$cat = isset( $args['cat'] ) ? $args['cat'] : get_queried_object();
if ( ! $cat ) {
	return;
}

// Query recent posts in category, excluding already shown lead posts
$query_args = array(
	'cat'            => $cat->term_id,
	'posts_per_page' => 12,
	'post_status'    => 'publish',
	'post__not_in'   => ! empty( $indfir_shown_ids ) ? $indfir_shown_ids : array(),
);

$kronologi_query = new WP_Query( $query_args );

if ( ! $kronologi_query->have_posts() ) {
	return; // Cleanly hide if no posts
}

// Group posts by date
$posts_by_date = array();
while ( $kronologi_query->have_posts() ) {
	$kronologi_query->the_post();
	$p_id   = get_the_ID();
	$indfir_shown_ids[] = $p_id;
	$date_key = strtoupper( wp_date( 'l, j M', get_the_time( 'U' ) ) );
	// Translate day to Indonesian
	$days_map = array(
		'Sunday'    => 'MINGGU',
		'Monday'    => 'SENIN',
		'Tuesday'   => 'SELASA',
		'Wednesday' => 'RABU',
		'Thursday'  => 'KAMIS',
		'Friday'    => 'JUMAT',
		'Saturday'  => 'SABTU',
	);
	$day_en = wp_date( 'l', get_the_time( 'U' ) );
	if ( isset( $days_map[ $day_en ] ) ) {
		$date_key = str_replace( strtoupper( $day_en ), $days_map[ $day_en ], $date_key );
	}

	$posts_by_date[ $date_key ][] = array(
		'id'        => $p_id,
		'title'     => get_the_title(),
		'link'      => get_permalink(),
		'time'      => get_the_time( 'H:i' ),
		'timestamp' => get_the_time( 'U' ),
		'kicker'    => indfir_get_post_kicker( $p_id ),
	);
}
wp_reset_postdata();

if ( empty( $posts_by_date ) ) {
	return;
}
?>

<section class="if-cat-module if-cat-module--kronologi" aria-label="<?php esc_attr_e( 'Kronologi Berita', 'indfir-2026' ); ?>">
	<div class="if-wrap if-cat-module__grid">
		<!-- Sidebar Info -->
		<div class="if-cat-module__sidebar">
			<span class="if-mono if-cat-module__kicker"><?php esc_html_e( 'MODUL RUBRIK', 'indfir-2026' ); ?></span>
			<h2 class="if-cat-module__title"><?php esc_html_e( 'Kronologi', 'indfir-2026' ); ?></h2>
			<p class="if-cat-module__desc">
				<?php esc_html_e( 'Semua berita rubrik ini dalam urutan waktu. Cocok untuk mengejar yang terlewat sejak kunjungan terakhir.', 'indfir-2026' ); ?>
			</p>
			<label class="if-kronologi-toggle">
				<input type="checkbox" id="if-kronologi-unread-filter" checked class="if-checkbox">
				<span><?php esc_html_e( 'Tandai yang belum dibaca', 'indfir-2026' ); ?></span>
			</label>
		</div>

		<!-- Timeline content -->
		<div class="if-kronologi-list" id="if-kronologi-container">
			<?php foreach ( $posts_by_date as $date_label => $items ) : ?>
				<div class="if-kronologi-group">
					<div class="if-kronologi-date-header">
						<span class="if-mono if-kronologi-date"><?php echo esc_html( $date_label ); ?></span>
						<span class="if-kronologi-line" aria-hidden="true"></span>
					</div>
					<div class="if-kronologi-items">
						<?php foreach ( $items as $item ) : ?>
							<a href="<?php echo esc_url( $item['link'] ); ?>" class="if-kronologi-row" data-post-id="<?php echo esc_attr( $item['id'] ); ?>" data-timestamp="<?php echo esc_attr( $item['timestamp'] ); ?>">
								<span class="if-mono if-kronologi-time"><?php echo esc_html( $item['time'] ); ?></span>
								<span class="if-kronologi-dot-wrap">
									<span class="if-kronologi-dot"></span>
								</span>
								<span class="if-kronologi-meta">
									<?php if ( ! empty( $item['kicker'] ) ) : ?>
										<span class="if-mono if-kronologi-kicker"><?php echo esc_html( $item['kicker'] ); ?></span>
									<?php endif; ?>
									<span class="if-kronologi-item-title"><?php echo esc_html( $item['title'] ); ?></span>
								</span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
