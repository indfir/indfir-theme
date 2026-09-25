<?php
/**
 * Category Lead Template Part.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
if ( ! is_array( $indfir_shown_ids ) ) {
	$indfir_shown_ids = array();
}

$cat = isset( $args['cat'] ) ? $args['cat'] : get_queried_object();
$cat_id = $cat ? $cat->term_id : 0;

$lead_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'cat'                 => $cat_id,
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => false,
	)
);

if ( ! $lead_query->have_posts() ) {
	return;
}

$lead_post = null;
$side_posts = array();
$idx = 0;

while ( $lead_query->have_posts() ) {
	$lead_query->the_post();
	$indfir_shown_ids[] = get_the_ID();
	if ( 0 === $idx ) {
		$lead_post = array(
			'id'      => get_the_ID(),
			'url'     => get_permalink(),
			'title'   => get_the_title(),
			'deck'    => has_excerpt() ? get_the_excerpt() : wp_trim_words( get_the_content(), 24, '&hellip;' ),
			'date'    => strtoupper( get_the_date( 'j M Y' ) ),
			'author'  => get_the_author(),
			'time'    => indfir_get_reading_time( get_the_ID() ),
			'thumb'   => get_the_post_thumbnail( get_the_ID(), 'indfir-lead' ),
		);
	} else {
		$side_posts[] = array(
			'id'    => get_the_ID(),
			'url'   => get_permalink(),
			'title' => get_the_title(),
			'date'  => strtoupper( get_the_date( 'j M Y' ) ),
			'thumb' => get_the_post_thumbnail( get_the_ID(), 'indfir-card' ),
		);
	}
	$idx++;
}
wp_reset_postdata();
?>

<section class="if-cat-lead-section" aria-label="<?php esc_attr_e( 'Berita Utama Rubrik', 'indfir-2026' ); ?>">
	<div class="if-wrap">
		<div class="if-cat-lead-grid">

			<!-- Main Lead (8 cols) -->
			<?php if ( $lead_post ) : ?>
				<article class="if-cat-lead-main">
					<a href="<?php echo esc_url( $lead_post['url'] ); ?>" class="if-cat-lead-main__thumb">
						<?php echo ! empty( $lead_post['thumb'] ) ? $lead_post['thumb'] : '<div class="if-placeholder">FOTO UTAMA</div>'; // phpcs:ignore ?>
					</a>
					<span class="if-cat-lead-main__kicker"><?php esc_html_e( 'LAPORAN KHUSUS', 'indfir-2026' ); ?></span>
					<h2 class="if-cat-lead-main__title">
						<a href="<?php echo esc_url( $lead_post['url'] ); ?>"><?php echo esc_html( $lead_post['title'] ); ?></a>
					</h2>
					<p class="if-cat-lead-main__deck"><?php echo esc_html( $lead_post['deck'] ); ?></p>
					<div class="if-cat-lead-main__meta">
						<span><?php printf( esc_html__( 'OLEH %s', 'indfir-2026' ), esc_html( strtoupper( $lead_post['author'] ) ) ); ?></span>
						<span class="if-cat-lead-main__sep">&middot;</span>
						<span><?php echo esc_html( $lead_post['date'] ); ?></span>
						<span class="if-cat-lead-main__sep">&middot;</span>
						<span><?php echo esc_html( $lead_post['time'] ); ?></span>
					</div>
				</article>
			<?php endif; ?>

			<!-- Side 2 Posts (4 cols) -->
			<?php if ( ! empty( $side_posts ) ) : ?>
				<aside class="if-cat-lead-side" aria-label="<?php esc_attr_e( 'Artikel Pilihan', 'indfir-2026' ); ?>">
					<?php foreach ( $side_posts as $sp ) : ?>
						<a href="<?php echo esc_url( $sp['url'] ); ?>" class="if-cat-side-card">
							<div class="if-cat-side-card__thumb">
								<?php echo ! empty( $sp['thumb'] ) ? $sp['thumb'] : '<div class="if-placeholder">FOTO</div>'; // phpcs:ignore ?>
							</div>
							<h3 class="if-cat-side-card__title"><?php echo esc_html( $sp['title'] ); ?></h3>
							<span class="if-cat-side-card__date"><?php echo esc_html( $sp['date'] ); ?></span>
						</a>
					<?php endforeach; ?>
				</aside>
			<?php endif; ?>

		</div>
	</div>
</section>
