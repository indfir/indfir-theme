<?php
/**
 * Homepage v2 Section B8: Sorotan (4 Cards).
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
if ( ! is_array( $indfir_shown_ids ) ) {
	$indfir_shown_ids = array();
}

// 1. Try querying posts tagged 'sorotan'
$sorotan_q = new WP_Query( array(
	'tag'            => 'sorotan',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'post__not_in'   => $indfir_shown_ids,
) );

// Fallback to recent posts if tag doesn't have 4
if ( $sorotan_q->post_count < 4 ) {
	$needed = 4 - $sorotan_q->post_count;
	$current_sorotan_ids = wp_list_pluck( $sorotan_q->posts, 'ID' );
	$exclude = array_merge( $indfir_shown_ids, $current_sorotan_ids );

	$fallback_q = new WP_Query( array(
		'posts_per_page' => $needed,
		'post_status'    => 'publish',
		'post__not_in'   => $exclude,
	) );
	$all_posts = array_merge( $sorotan_q->posts, $fallback_q->posts );
} else {
	$all_posts = $sorotan_q->posts;
}

if ( empty( $all_posts ) ) {
	return;
}
?>

<section class="if-home-b8" aria-label="<?php esc_attr_e( 'Sorotan Berita', 'indfir-2026' ); ?>">
	<div class="if-wrap">
		<div class="if-section-header">
			<h2 class="if-section-header__title"><?php esc_html_e( 'Sorotan', 'indfir-2026' ); ?></h2>
			<div class="if-section-header__line" aria-hidden="true"></div>
			<a href="<?php echo esc_url( home_url( '/category/berita/' ) ); ?>" class="if-section-header__link">
				<?php esc_html_e( 'Semua berita →', 'indfir-2026' ); ?>
			</a>
		</div>

		<div class="if-sorotan-grid">
			<?php
			foreach ( $all_posts as $post_obj ) :
				$p_id = $post_obj->ID;
				$indfir_shown_ids[] = $p_id;
				$kicker = indfir_get_post_kicker( $p_id );
				?>
				<a href="<?php echo esc_url( get_permalink( $p_id ) ); ?>" class="if-sorotan-card">
					<div class="if-sorotan-card__thumb">
						<?php if ( has_post_thumbnail( $p_id ) ) : ?>
							<?php echo get_the_post_thumbnail( $p_id, 'medium', array( 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<div class="if-thumb-placeholder"><?php esc_html_e( '[FOTO]', 'indfir-2026' ); ?></div>
						<?php endif; ?>
					</div>
					<?php if ( $kicker ) : ?>
						<span class="if-mono if-sorotan-card__kicker"><?php echo esc_html( $kicker ); ?></span>
					<?php endif; ?>
					<h3 class="if-sorotan-card__title"><?php echo esc_html( get_the_title( $p_id ) ); ?></h3>
					<span class="if-mono if-sorotan-card__date">
						<?php echo esc_html( strtoupper( wp_date( 'j M Y', get_the_time( 'U', $p_id ) ) ) ); ?>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
