<?php
/**
 * Category Module: 07 Gaya Hidup - Agenda & Mosaic.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
$cat = isset( $args['cat'] ) ? $args['cat'] : get_queried_object();
if ( ! $cat ) {
	return;
}

// 1. Query Agenda posts (tag 'agenda' or meta 'event_date')
$agenda_query = new WP_Query( array(
	'cat'            => $cat->term_id,
	'tag'            => 'agenda',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'post__not_in'   => ! empty( $indfir_shown_ids ) ? $indfir_shown_ids : array(),
) );

// Fallback if tag agenda not populated
if ( ! $agenda_query->have_posts() ) {
	$agenda_query = new WP_Query( array(
		'cat'            => $cat->term_id,
		'posts_per_page' => 3,
		'post_status'    => 'publish',
		'post__not_in'   => ! empty( $indfir_shown_ids ) ? $indfir_shown_ids : array(),
	) );
}

$events = array();
while ( $agenda_query->have_posts() ) {
	$agenda_query->the_post();
	$p_id = get_the_ID();
	$indfir_shown_ids[] = $p_id;

	$evt_date = get_post_meta( $p_id, 'event_date', true );
	$evt_type = get_post_meta( $p_id, 'event_type', true );

	if ( ! $evt_date ) {
		$time = get_the_time( 'U' );
		$day  = wp_date( 'd', $time );
		$mon  = strtoupper( wp_date( 'M', $time ) );
	} else {
		$time = strtotime( $evt_date );
		$day  = wp_date( 'd', $time );
		$mon  = strtoupper( wp_date( 'M', $time ) );
	}

	if ( ! $evt_type ) {
		$kicker = indfir_get_post_kicker( $p_id );
		$evt_type = $kicker ? $kicker : 'ACARA';
	}

	$events[] = array(
		'id'    => $p_id,
		'title' => get_the_title(),
		'link'  => get_permalink(),
		'day'   => $day,
		'month' => $mon,
		'type'  => $evt_type,
		'date'  => $evt_date ? $evt_date : wp_date( 'Y-m-d', get_the_time( 'U' ) ),
	);
}
wp_reset_postdata();

if ( empty( $events ) ) {
	return;
}
?>

<section class="if-cat-module if-cat-module--gaya-hidup" aria-label="<?php esc_attr_e( 'Agenda Gaya Hidup', 'indfir-2026' ); ?>">
	<div class="if-wrap if-cat-module__grid">
		<!-- Sidebar Info -->
		<div class="if-cat-module__sidebar">
			<span class="if-mono if-cat-module__kicker"><?php esc_html_e( 'MODUL RUBRIK', 'indfir-2026' ); ?></span>
			<h2 class="if-cat-module__title"><?php esc_html_e( 'Agenda', 'indfir-2026' ); ?></h2>
			<p class="if-cat-module__desc">
				<?php esc_html_e( 'Tanggal yang perlu dicatat: libur, konser, rilis film. Tiap item bisa ditambahkan ke kalender.', 'indfir-2026' ); ?>
			</p>
			<button type="button" class="if-btn if-btn--outline" id="if-export-all-ics-btn" aria-label="<?php esc_attr_e( 'Tambah semua agenda ke kalender', 'indfir-2026' ); ?>">
				<?php esc_html_e( 'Tambah ke kalender', 'indfir-2026' ); ?>
			</button>
		</div>

		<!-- Event Tiles -->
		<div class="if-agenda-list">
			<?php foreach ( $events as $evt ) : ?>
				<div class="if-agenda-item">
					<div class="if-agenda-calendar-badge">
						<span class="if-agenda-day"><?php echo esc_html( $evt['day'] ); ?></span>
						<span class="if-mono if-agenda-month"><?php echo esc_html( $evt['month'] ); ?></span>
					</div>
					<div class="if-agenda-content">
						<span class="if-mono if-agenda-type"><?php echo esc_html( $evt['type'] ); ?></span>
						<a href="<?php echo esc_url( $evt['link'] ); ?>" class="if-agenda-title">
							<?php echo esc_html( $evt['title'] ); ?>
						</a>
					</div>
					<button type="button" class="if-btn-icon-ics" data-title="<?php echo esc_attr( $evt['title'] ); ?>" data-date="<?php echo esc_attr( $evt['date'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Unduh kalender untuk %s', 'indfir-2026' ), $evt['title'] ) ); ?>" title="<?php esc_attr_e( 'Simpan ke kalender (.ics)', 'indfir-2026' ); ?>">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
					</button>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
