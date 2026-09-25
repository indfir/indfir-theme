<?php
/**
 * Category Module: 02 Teknologi - Rilis Gawai & Panduan.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
$cat = isset( $args['cat'] ) ? $args['cat'] : get_queried_object();
if ( ! $cat ) {
	return;
}

// 1. Query Rilis Gawai (tag 'gawai' or posts with custom meta 'product_name')
$gawai_args = array(
	'cat'            => $cat->term_id,
	'tag'            => 'gawai',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'post__not_in'   => ! empty( $indfir_shown_ids ) ? $indfir_shown_ids : array(),
);
$gawai_query = new WP_Query( $gawai_args );

// If no posts tagged 'gawai', try finding posts with 'product_name' meta
if ( ! $gawai_query->have_posts() ) {
	$gawai_args = array(
		'cat'            => $cat->term_id,
		'meta_key'       => 'product_name',
		'posts_per_page' => 4,
		'post_status'    => 'publish',
		'post__not_in'   => ! empty( $indfir_shown_ids ) ? $indfir_shown_ids : array(),
	);
	$gawai_query = new WP_Query( $gawai_args );
}

// 2. Query Panduan & Perbandingan (tag 'panduan')
$panduan_args = array(
	'cat'            => $cat->term_id,
	'tag'            => 'panduan',
	'posts_per_page' => 5,
	'post_status'    => 'publish',
	'post__not_in'   => ! empty( $indfir_shown_ids ) ? $indfir_shown_ids : array(),
);
$panduan_query = new WP_Query( $panduan_args );

$has_gawai   = $gawai_query->have_posts();
$has_panduan = $panduan_query->have_posts();

if ( ! $has_gawai && ! $has_panduan ) {
	return; // Cleanly hide if no data
}
?>

<div class="if-cat-module if-cat-module--tek">

	<?php if ( $has_gawai ) : ?>
		<!-- Rilis Gawai Band -->
		<section class="if-tek-gawai-band" aria-label="<?php esc_attr_e( 'Rilis Gawai Terbaru', 'indfir-2026' ); ?>">
			<div class="if-wrap">
				<div class="if-section-header">
					<h2 class="if-section-header__title"><?php esc_html_e( 'Rilis gawai', 'indfir-2026' ); ?></h2>
					<div class="if-section-header__line" aria-hidden="true"></div>
					<a href="<?php echo esc_url( add_query_arg( 'topik', 'gawai', get_category_link( $cat->term_id ) ) ); ?>" class="if-section-header__link">
						<?php esc_html_e( 'Semua rilis →', 'indfir-2026' ); ?>
					</a>
				</div>

				<div class="if-gawai-grid">
					<?php
					while ( $gawai_query->have_posts() ) :
						$gawai_query->the_post();
						$p_id = get_the_ID();
						$indfir_shown_ids[] = $p_id;
						$prod_name = get_post_meta( $p_id, 'product_name', true );
						if ( ! $prod_name ) {
							$prod_name = get_the_title();
						}
						$key_spec  = get_post_meta( $p_id, 'key_spec', true );
						?>
						<a href="<?php the_permalink(); ?>" class="if-gawai-card">
							<div class="if-gawai-card__thumb-wrap">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium', array( 'class' => 'if-gawai-card__img', 'alt' => esc_attr( $prod_name ) ) ); ?>
								<?php else : ?>
									<div class="if-thumb-placeholder"><?php esc_html_e( '[FOTO PRODUK]', 'indfir-2026' ); ?></div>
								<?php endif; ?>
							</div>
							<span class="if-mono if-gawai-card__date">
								<?php echo esc_html( 'RILIS · ' . strtoupper( wp_date( 'j M', get_the_time( 'U' ) ) ) ); ?>
							</span>
							<h3 class="if-gawai-card__name"><?php echo esc_html( $prod_name ); ?></h3>
							<?php if ( $key_spec ) : ?>
								<div class="if-gawai-card__spec-row">
									<span class="if-mono if-gawai-card__spec-label"><?php esc_html_e( 'SOROTAN', 'indfir-2026' ); ?></span>
									<span class="if-gawai-card__spec-val"><?php echo esc_html( $key_spec ); ?></span>
								</div>
							<?php endif; ?>
						</a>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $has_panduan ) : ?>
		<!-- Panduan & Perbandingan List -->
		<section class="if-tek-panduan" aria-label="<?php esc_attr_e( 'Panduan dan Perbandingan', 'indfir-2026' ); ?>">
			<div class="if-wrap if-cat-module__grid">
				<div class="if-cat-module__sidebar">
					<span class="if-mono if-cat-module__kicker"><?php esc_html_e( 'MODUL RUBRIK', 'indfir-2026' ); ?></span>
					<h2 class="if-cat-module__title"><?php esc_html_e( 'Panduan & perbandingan', 'indfir-2026' ); ?></h2>
					<p class="if-cat-module__desc">
						<?php esc_html_e( 'Artikel yang menjawab “pilih yang mana” dan “bagaimana caranya”, dipisah dari berita harian.', 'indfir-2026' ); ?>
					</p>
				</div>

				<div class="if-panduan-list">
					<?php
					$p_idx = 1;
					while ( $panduan_query->have_posts() ) :
						$panduan_query->the_post();
						$p_id = get_the_ID();
						$indfir_shown_ids[] = $p_id;
						$num_str = str_pad( (string) $p_idx, 2, '0', STR_PAD_LEFT );
						$p_idx++;
						?>
						<a href="<?php the_permalink(); ?>" class="if-panduan-item">
							<span class="if-panduan-num"><?php echo esc_html( $num_str ); ?></span>
							<span class="if-panduan-title"><?php the_title(); ?></span>
							<span class="if-mono if-panduan-time"><?php echo esc_html( indfir_get_reading_time( $p_id ) ); ?></span>
						</a>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

</div>
