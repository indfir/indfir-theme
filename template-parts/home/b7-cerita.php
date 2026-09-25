<?php
/**
 * Homepage v2 Section B7: Cerita Berlanjut.
 * Shows an evolving timeline of a continuing story.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
if ( ! is_array( $indfir_shown_ids ) ) {
	$indfir_shown_ids = array();
}

// Find story tag with prefix 'cerita-'
$tags = get_terms( array(
	'taxonomy'   => 'post_tag',
	'hide_empty' => true,
	'name__like' => 'cerita-',
) );

$story_tag = null;
if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
	$story_tag = $tags[0];
} else {
	// Try tag named 'cerita'
	$story_tag = get_term_by( 'slug', 'cerita', 'post_tag' );
}

if ( ! $story_tag ) {
	// Fallback to checking if any post has tag 'investigasi' or 'peristiwa'
	$story_tag = get_term_by( 'slug', 'investigasi', 'post_tag' );
}

if ( ! $story_tag ) {
	return; // Cleanly hide if no story exists
}

$story_title = get_term_meta( $story_tag->term_id, 'story_title', true );
if ( ! $story_title ) {
	$story_title = str_replace( array( 'cerita-', '-' ), array( '', ' ' ), $story_tag->name );
	$story_title = ucwords( $story_title );
}
$story_desc = ! empty( $story_tag->description ) ? $story_tag->description : __( 'Semua perkembangan satu peristiwa dalam satu garis waktu. Ikuti ceritanya, kami kabari saat ada pembaruan.', 'indfir-2026' );

// Query timeline posts (oldest to newest)
$story_posts_q = new WP_Query( array(
	'tag_id'         => $story_tag->term_id,
	'posts_per_page' => 4,
	'order'          => 'ASC',
	'post_status'    => 'publish',
) );

if ( ! $story_posts_q->have_posts() ) {
	return;
}

$timeline_items = array();
while ( $story_posts_q->have_posts() ) {
	$story_posts_q->the_post();
	$p_id = get_the_ID();
	$indfir_shown_ids[] = $p_id;
	$timeline_items[] = array(
		'id'    => $p_id,
		'title' => get_the_title(),
		'link'  => get_permalink(),
		'date'  => strtoupper( wp_date( 'j M', get_the_time( 'U' ) ) ),
		'stage' => indfir_get_post_kicker( $p_id ),
	);
}
wp_reset_postdata();
?>

<section class="if-home-b7" aria-label="<?php esc_attr_e( 'Cerita Berlanjut', 'indfir-2026' ); ?>">
	<div class="if-wrap if-home-b7__box">
		<div class="if-home-b7__sidebar">
			<span class="if-mono if-home-b7__kicker"><?php esc_html_e( 'CERITA BERLANJUT', 'indfir-2026' ); ?></span>
			<h2 class="if-home-b7__title"><?php echo esc_html( $story_title ); ?></h2>
			<p class="if-home-b7__desc"><?php echo esc_html( $story_desc ); ?></p>
			<div class="if-home-b7__actions">
				<a href="<?php echo esc_url( get_term_link( $story_tag ) ); ?>" class="if-btn if-btn--ink">
					<?php esc_html_e( 'Ikuti cerita', 'indfir-2026' ); ?>
				</a>
				<a href="<?php echo esc_url( get_term_link( $story_tag ) ); ?>" class="if-btn if-btn--outline">
					<?php printf( esc_html__( 'Lihat semua (%d)', 'indfir-2026' ), count( $timeline_items ) ); ?>
				</a>
			</div>
		</div>

		<div class="if-home-b7__timeline">
			<?php
			$total_items = count( $timeline_items );
			foreach ( $timeline_items as $idx => $item ) :
				$is_latest = ( $idx === $total_items - 1 );
			?>
				<a href="<?php echo esc_url( $item['link'] ); ?>" class="if-home-b7__step">
					<div class="if-home-b7__node">
						<span class="if-home-b7__dot <?php echo $is_latest ? 'is-latest' : ''; ?>"></span>
						<span class="if-home-b7__bar"></span>
					</div>
					<div class="if-home-b7__step-content">
						<span class="if-mono if-home-b7__step-date">
							<?php echo esc_html( $item['date'] . ( $item['stage'] ? ' · ' . $item['stage'] : '' ) ); ?>
						</span>
						<h3 class="if-home-b7__step-title"><?php echo esc_html( $item['title'] ); ?></h3>
					</div>
				</a>
			<?php endforeach; ?>

			<!-- Next Step (Dashed) -->
			<div class="if-home-b7__step if-home-b7__step--next">
				<div class="if-home-b7__node">
					<span class="if-home-b7__dot is-dashed"></span>
				</div>
				<div class="if-home-b7__step-content">
					<span class="if-mono if-home-b7__step-date"><?php esc_html_e( 'PERKEMBANGAN BERIKUTNYA', 'indfir-2026' ); ?></span>
					<span class="if-home-b7__step-title if-home-b7__step-title--muted">
						<?php esc_html_e( 'Perkembangan berikutnya akan muncul di sini', 'indfir-2026' ); ?>
					</span>
				</div>
			</div>
		</div>
	</div>
</section>
