<?php
/**
 * Category Module: 04 Olahraga - Jadwal & Hasil Pertandingan.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
$cat = isset( $args['cat'] ) ? $args['cat'] : get_queried_object();
if ( ! $cat ) {
	return;
}

// Query match-related posts or posts with competition meta
$match_query = new WP_Query( array(
	'cat'            => $cat->term_id,
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'post__not_in'   => ! empty( $indfir_shown_ids ) ? $indfir_shown_ids : array(),
) );

if ( ! $match_query->have_posts() ) {
	return;
}

$matches = array();
while ( $match_query->have_posts() ) {
	$match_query->the_post();
	$p_id = get_the_ID();
	$indfir_shown_ids[] = $p_id;

	$comp       = get_post_meta( $p_id, 'competition', true );
	$home       = get_post_meta( $p_id, 'home', true );
	$away       = get_post_meta( $p_id, 'away', true );
	$score_home = get_post_meta( $p_id, 'score_home', true );
	$score_away = get_post_meta( $p_id, 'score_away', true );
	$kickoff    = get_post_meta( $p_id, 'kickoff', true );

	// Smart fallbacks if custom fields not populated yet
	if ( ! $comp ) {
		$kicker = indfir_get_post_kicker( $p_id );
		$comp   = $kicker ? $kicker : 'PERTANDINGAN';
	}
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
	if ( '' === $score_home || false === $score_home ) {
		$score_home = '–';
	}
	if ( '' === $score_away || false === $score_away ) {
		$score_away = '–';
	}
	if ( ! $kickoff ) {
		$kickoff = strtoupper( wp_date( 'D, H:i', get_the_time( 'U' ) ) ) . ' WIB';
	}

	$matches[] = array(
		'id'         => $p_id,
		'comp'       => $comp,
		'home'       => $home,
		'away'       => $away,
		'score_home' => $score_home,
		'score_away' => $score_away,
		'kickoff'    => $kickoff,
		'link'       => get_permalink(),
	);
}
wp_reset_postdata();

if ( empty( $matches ) ) {
	return;
}
?>

<section class="if-cat-module if-cat-module--olahraga" aria-label="<?php esc_attr_e( 'Jadwal dan Hasil Pertandingan', 'indfir-2026' ); ?>">
	<div class="if-wrap">
		<div class="if-olahraga-header">
			<div class="if-olahraga-header__title-wrap">
				<h2 class="if-olahraga-header__title"><?php esc_html_e( 'Jadwal & hasil', 'indfir-2026' ); ?></h2>
				<div class="if-tab-group" role="tablist" aria-label="<?php esc_attr_e( 'Jadwal atau hasil', 'indfir-2026' ); ?>">
					<button type="button" role="tab" class="if-tab-btn is-active" aria-selected="true" data-tab="jadwal">
						<?php esc_html_e( 'Jadwal', 'indfir-2026' ); ?>
					</button>
					<button type="button" role="tab" class="if-tab-btn" aria-selected="false" data-tab="hasil">
						<?php esc_html_e( 'Hasil', 'indfir-2026' ); ?>
					</button>
				</div>
			</div>
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'pertandingan', get_category_link( $cat->term_id ) ) ); ?>" class="if-section-header__link">
				<?php esc_html_e( 'Semua pertandingan →', 'indfir-2026' ); ?>
			</a>
		</div>

		<div class="if-match-grid">
			<?php foreach ( $matches as $m ) : ?>
				<a href="<?php echo esc_url( $m['link'] ); ?>" class="if-match-card">
					<span class="if-mono if-match-card__comp"><?php echo esc_html( $m['comp'] ); ?></span>
					<div class="if-match-card__teams">
						<div class="if-match-card__row">
							<span class="if-match-card__team">
								<span class="if-match-card__crest" aria-hidden="true"></span>
								<span class="if-match-card__team-name"><?php echo esc_html( $m['home'] ); ?></span>
							</span>
							<span class="if-mono if-match-card__score"><?php echo esc_html( $m['score_home'] ); ?></span>
						</div>
						<div class="if-match-card__row">
							<span class="if-match-card__team">
								<span class="if-match-card__crest" aria-hidden="true"></span>
								<span class="if-match-card__team-name"><?php echo esc_html( $m['away'] ); ?></span>
							</span>
							<span class="if-mono if-match-card__score"><?php echo esc_html( $m['score_away'] ); ?></span>
						</div>
					</div>
					<div class="if-match-card__footer">
						<span class="if-mono if-match-card__time"><?php echo esc_html( $m['kickoff'] ); ?></span>
						<span class="if-match-card__action"><?php esc_html_e( 'Prediksi →', 'indfir-2026' ); ?></span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
