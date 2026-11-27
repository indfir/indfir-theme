<?php
/**
 * Category Archive List Template Part.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
if ( ! is_array( $indfir_shown_ids ) ) {
	$indfir_shown_ids = array();
}

$cat     = isset( $args['cat'] ) ? $args['cat'] : get_queried_object();
$cat_id  = $cat ? $cat->term_id : 0;
$paged   = isset( $args['paged'] ) ? max( 1, (int) $args['paged'] ) : max( 1, get_query_var( 'paged' ) );
$topik   = isset( $_GET['topik'] ) ? sanitize_text_field( wp_unslash( $_GET['topik'] ) ) : '';

if ( ! empty( $topik ) && function_exists( 'indfir_query_topik_posts' ) ) {
	$archive_query = indfir_query_topik_posts( $topik, $cat_id, $paged, 10 );
} else {
	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 10,
		'paged'               => $paged,
		'ignore_sticky_posts' => true,
		'cat'                 => $cat_id,
	);
	if ( ! empty( $indfir_shown_ids ) && $paged < 2 ) {
		$query_args['post__not_in'] = $indfir_shown_ids;
	}
	$archive_query = new WP_Query( $query_args );
}

$GLOBALS['indfir_archive_max_pages'] = (int) $archive_query->max_num_pages;
$GLOBALS['indfir_archive_is_topik']  = ! empty( $topik );
?>

<section class="if-cat-archive-section" aria-label="<?php esc_attr_e( 'Daftar Arsip Rubrik', 'indfir-2026' ); ?>">
	<div class="if-wrap">
		<div class="if-cat-archive__head">
			<h2 class="if-cat-archive__heading"><?php esc_html_e( 'Arsip Artikel', 'indfir-2026' ); ?></h2>
			<div class="if-cat-archive__rule" aria-hidden="true"></div>
		</div>

		<?php if ( $archive_query->have_posts() ) : ?>
			<div class="if-cat-archive__list" id="if-cat-archive-list">
				<?php
				while ( $archive_query->have_posts() ) :
					$archive_query->the_post();
					$cats = get_the_category();
					$c_name = ! empty( $cats ) ? wp_specialchars_decode( $cats[0]->name, ENT_QUOTES ) : 'Berita';
					$deck = has_excerpt() ? get_the_excerpt() : wp_trim_words( get_the_content(), 18, '&hellip;' );
					?>
					<article class="if-archive-row">
						<div class="if-archive-row__date">
							<span><?php echo esc_html( strtoupper( get_the_date( 'j M Y' ) ) ); ?></span>
							<span class="if-archive-row__time"><?php echo esc_html( indfir_get_reading_time() ); ?></span>
						</div>

						<div class="if-archive-row__body">
							<span class="if-archive-row__kicker"><?php echo esc_html( strtoupper( $c_name ) ); ?></span>
							<h3 class="if-archive-row__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<p class="if-archive-row__excerpt"><?php echo esc_html( $deck ); ?></p>
						</div>

						<a href="<?php the_permalink(); ?>" class="if-archive-row__thumb" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'indfir-card' ); ?>
							<?php else : ?>
								<div class="if-placeholder">FOTO</div>
							<?php endif; ?>
						</a>
					</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<p class="if-no-posts"><?php esc_html_e( 'Belum ada artikel dalam topik ini.', 'indfir-2026' ); ?></p>
		<?php endif; ?>
	</div>
</section>
