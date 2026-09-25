<?php
/**
 * Category Module: 06 Data & AI - Tutorial Praktis.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
$cat = isset( $args['cat'] ) ? $args['cat'] : get_queried_object();
if ( ! $cat ) {
	return;
}

// Query tutorial posts
$tut_args = array(
	'cat'            => $cat->term_id,
	'tag'            => 'tutorial',
	'posts_per_page' => 6,
	'post_status'    => 'publish',
	'post__not_in'   => ! empty( $indfir_shown_ids ) ? $indfir_shown_ids : array(),
);
$tut_query = new WP_Query( $tut_args );

// Fallback if tag tutorial isn't used yet
if ( ! $tut_query->have_posts() ) {
	$tut_args = array(
		'cat'            => $cat->term_id,
		'posts_per_page' => 3,
		'post_status'    => 'publish',
		'post__not_in'   => ! empty( $indfir_shown_ids ) ? $indfir_shown_ids : array(),
	);
	$tut_query = new WP_Query( $tut_args );
}

if ( ! $tut_query->have_posts() ) {
	return;
}

$tutorials = array();
while ( $tut_query->have_posts() ) {
	$tut_query->the_post();
	$p_id = get_the_ID();
	$indfir_shown_ids[] = $p_id;

	$level = get_post_meta( $p_id, 'level', true );
	if ( ! $level ) {
		$level = 'Pemula';
	}
	$tools = get_post_meta( $p_id, 'tools', true );
	if ( ! $tools ) {
		$kicker = indfir_get_post_kicker( $p_id );
		$tools  = $kicker ? $kicker : 'PYTHON / AI';
	}

	$tutorials[] = array(
		'id'    => $p_id,
		'title' => get_the_title(),
		'link'  => get_permalink(),
		'level' => $level,
		'tools' => strtoupper( $tools ),
		'time'  => indfir_get_reading_time( $p_id ),
	);
}
wp_reset_postdata();
?>

<section class="if-cat-module if-cat-module--data-ai" aria-label="<?php esc_attr_e( 'Tutorial Praktis Data & AI', 'indfir-2026' ); ?>">
	<div class="if-wrap">
		<div class="if-tutorial-header">
			<div class="if-tutorial-header__titles">
				<span class="if-mono if-cat-module__kicker"><?php esc_html_e( 'MODUL RUBRIK', 'indfir-2026' ); ?></span>
				<h2 class="if-cat-module__title"><?php esc_html_e( 'Tutorial praktis', 'indfir-2026' ); ?></h2>
			</div>

			<!-- Filter Level Buttons -->
			<div class="if-level-filter" role="group" aria-label="<?php esc_attr_e( 'Saring level tutorial', 'indfir-2026' ); ?>">
				<button type="button" class="if-level-btn is-active" aria-pressed="true" data-level="all">
					<?php esc_html_e( 'Semua level', 'indfir-2026' ); ?>
				</button>
				<button type="button" class="if-level-btn" aria-pressed="false" data-level="pemula">
					<?php esc_html_e( 'Pemula', 'indfir-2026' ); ?>
				</button>
				<button type="button" class="if-level-btn" aria-pressed="false" data-level="menengah">
					<?php esc_html_e( 'Menengah', 'indfir-2026' ); ?>
				</button>
				<button type="button" class="if-level-btn" aria-pressed="false" data-level="lanjut">
					<?php esc_html_e( 'Lanjut', 'indfir-2026' ); ?>
				</button>
			</div>
		</div>

		<div class="if-tutorial-grid">
			<?php foreach ( $tutorials as $tut ) : ?>
				<a href="<?php echo esc_url( $tut['link'] ); ?>" class="if-tutorial-card" data-level="<?php echo esc_attr( strtolower( $tut['level'] ) ); ?>">
					<div class="if-tutorial-card__top">
						<span class="if-mono if-tutorial-card__tag"><?php esc_html_e( 'TUTORIAL', 'indfir-2026' ); ?></span>
						<span class="if-mono if-tutorial-card__badge"><?php echo esc_html( strtoupper( $tut['level'] ) ); ?></span>
					</div>
					<h3 class="if-tutorial-card__title"><?php echo esc_html( $tut['title'] ); ?></h3>
					<div class="if-tutorial-card__footer">
						<span class="if-mono if-tutorial-card__tools"><?php echo esc_html( $tut['tools'] ); ?></span>
						<span class="if-mono if-tutorial-card__time"><?php echo esc_html( $tut['time'] ); ?></span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
