<?php
/**
 * Category Module: 03 Ekonomi - Per Meja.
 * 3 Columns: Makro, Pasar Modal, Trading & Kripto.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
$cat = isset( $args['cat'] ) ? $args['cat'] : get_queried_object();
if ( ! $cat ) {
	return;
}

$meja_configs = array(
	array(
		'title' => 'Makro',
		'tag'   => 'makro',
	),
	array(
		'title' => 'Pasar Modal',
		'tag'   => 'pasar-modal',
	),
	array(
		'title' => 'Trading & Kripto',
		'tag'   => 'trading',
	),
);

$meja_data = array();
$has_any   = false;

foreach ( $meja_configs as $cfg ) {
	$args = array(
		'cat'            => $cat->term_id,
		'posts_per_page' => 3,
		'post_status'    => 'publish',
		'post__not_in'   => ! empty( $indfir_shown_ids ) ? $indfir_shown_ids : array(),
	);

	// Try tag first
	$tag_obj = get_term_by( 'slug', $cfg['tag'], 'post_tag' );
	if ( $tag_obj ) {
		$args['tag_id'] = $tag_obj->term_id;
	}

	$q = new WP_Query( $args );

	// Fallback to general category posts if no tag matches
	if ( ! $q->have_posts() ) {
		unset( $args['tag_id'] );
		$q = new WP_Query( $args );
	}

	$items = array();
	while ( $q->have_posts() ) {
		$q->the_post();
		$p_id = get_the_ID();
		$indfir_shown_ids[] = $p_id;
		$items[] = array(
			'title' => get_the_title(),
			'link'  => get_permalink(),
		);
	}
	wp_reset_postdata();

	if ( ! empty( $items ) ) {
		$has_any = true;
	}

	$meja_data[] = array(
		'title' => $cfg['title'],
		'items' => $items,
	);
}

if ( ! $has_any ) {
	return;
}
?>

<section class="if-cat-module if-cat-module--ekonomi" aria-label="<?php esc_attr_e( 'Berita Per Meja Ekonomi', 'indfir-2026' ); ?>">
	<div class="if-wrap">
		<div class="if-section-header">
			<h2 class="if-section-header__title"><?php esc_html_e( 'Per meja', 'indfir-2026' ); ?></h2>
			<div class="if-section-header__line" aria-hidden="true"></div>
		</div>

		<div class="if-meja-grid">
			<?php foreach ( $meja_data as $column ) :
				if ( empty( $column['items'] ) ) {
					continue;
				}
			?>
				<div class="if-meja-col">
					<h3 class="if-meja-col__title"><?php echo esc_html( $column['title'] ); ?></h3>
					<div class="if-meja-col__list">
						<?php foreach ( $column['items'] as $item ) : ?>
							<a href="<?php echo esc_url( $item['link'] ); ?>" class="if-meja-item">
								<?php echo esc_html( $item['title'] ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
