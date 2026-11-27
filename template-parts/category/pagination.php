<?php
/**
 * Category Pagination Template Part.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;
$total_pages = isset( $GLOBALS['indfir_archive_max_pages'] ) ? (int) $GLOBALS['indfir_archive_max_pages'] : ( $wp_query->max_num_pages ? (int) $wp_query->max_num_pages : 1 );
$is_topik    = ! empty( $GLOBALS['indfir_archive_is_topik'] );
$paged       = max( 1, (int) get_query_var( 'paged' ) );
$cat         = isset( $args['cat'] ) ? $args['cat'] : get_queried_object();
$cat_id      = $cat ? $cat->term_id : 0;

if ( $total_pages <= 1 ) {
	return;
}
?>

<div class="if-cat-pagination">
	<div class="if-wrap if-cat-pagination__wrap">
		<?php if ( ! $is_topik && $total_pages > $paged ) : ?>
			<button type="button" class="if-btn if-btn--loadmore" id="if-loadmore-btn" data-cat="<?php echo esc_attr( $cat_id ); ?>" data-page="<?php echo esc_attr( $paged ); ?>" data-total="<?php echo esc_attr( $total_pages ); ?>">
				<?php esc_html_e( 'Muat 10 artikel lagi ↓', 'indfir-2026' ); ?>
			</button>
		<?php endif; ?>

		<nav class="if-pagination-fallback" aria-label="<?php esc_attr_e( 'Navigasi Halaman', 'indfir-2026' ); ?>">
			<?php
			echo paginate_links( // phpcs:ignore
				array(
					'total'     => $total_pages,
					'current'   => $paged,
					'prev_text' => '← Sebelumnya',
					'next_text' => 'Selanjutnya →',
				)
			);
			?>
		</nav>
	</div>
</div>
