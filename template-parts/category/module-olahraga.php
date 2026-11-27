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

	if ( ! $comp ) {
		$kicker = indfir_get_post_kicker( $p_id );
		$comp   = $kicker ? $kicker : '04 OLAHRAGA';
	}
	if ( ! $kickoff ) {
		$kickoff = strtoupper( wp_date( 'D, H:i', get_the_time( 'U' ) ) ) . ' WIB';
	}

	$is_fixture = ( ! empty( $home ) && ! empty( $away ) );

	$matches[] = array(
		'id'         => $p_id,
		'comp'       => $comp,
		'is_fixture' => $is_fixture,
		'title'      => get_the_title(),
		'excerpt'    => wp_trim_words( has_excerpt() ? get_the_excerpt() : get_the_content(), 14, '…' ),
		'home'       => $home,
		'away'       => $away,
		'score_home' => ( '' !== $score_home && false !== $score_home ) ? $score_home : '–',
		'score_away' => ( '' !== $score_away && false !== $score_away ) ? $score_away : '–',
		'kickoff'    => $kickoff,
		'link'       => get_permalink(),
	);
}
wp_reset_postdata();

if ( empty( $matches ) ) {
	return;
}
$has_any_fixture = false;
foreach ( $matches as $m_chk ) {
	if ( $m_chk['is_fixture'] ) {
		$has_any_fixture = true;
		break;
	}
}
?>

<section class="if-cat-module if-cat-module--olahraga" aria-label="<?php esc_attr_e( 'Sorotan Olahraga', 'indfir-2026' ); ?>">
	<div class="if-wrap">
		<div class="if-olahraga-header">
			<div class="if-olahraga-header__title-wrap">
				<h2 class="if-olahraga-header__title">
					<?php echo $has_any_fixture ? esc_html__( 'Jadwal & hasil', 'indfir-2026' ) : esc_html__( 'Sorotan olahraga', 'indfir-2026' ); ?>
				</h2>
			</div>
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'sepak-bola', get_category_link( $cat->term_id ) ) ); ?>" class="if-section-header__link">
				<?php esc_html_e( 'Liputan Sepak Bola →', 'indfir-2026' ); ?>
			</a>
		</div>

		<div class="if-match-grid">
			<?php foreach ( $matches as $m ) : ?>
				<a href="<?php echo esc_url( $m['link'] ); ?>" class="if-match-card">
					<span class="if-mono if-match-card__comp"><?php echo esc_html( $m['comp'] ); ?></span>
					<?php if ( $m['is_fixture'] ) : ?>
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
					<?php else : ?>
						<div class="if-match-card__teams">
							<span class="if-match-card__team-name"><?php echo esc_html( $m['title'] ); ?></span>
							<?php if ( ! empty( $m['excerpt'] ) ) : ?>
								<p style="margin:6px 0 0;font-size:13px;line-height:1.45;color:var(--if-muted);"><?php echo esc_html( $m['excerpt'] ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<div class="if-match-card__footer">
						<span class="if-mono if-match-card__time"><?php echo esc_html( $m['kickoff'] ); ?></span>
						<span class="if-match-card__action"><?php echo $m['is_fixture'] ? esc_html__( 'Prediksi →', 'indfir-2026' ) : esc_html__( 'Baca →', 'indfir-2026' ); ?></span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
