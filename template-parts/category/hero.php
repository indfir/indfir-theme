<?php
/**
 * Category Hero Template Part.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

$cat        = isset( $args['cat'] ) ? $args['cat'] : get_queried_object();
$config     = isset( $args['config'] ) ? $args['config'] : array();
$number     = ! empty( $config['number'] ) ? $config['number'] : '01';
$name       = ! empty( $config['name'] ) ? $config['name'] : ( $cat ? $cat->name : '' );
$desc       = ! empty( $config['description'] ) ? $config['description'] : ( $cat ? $cat->description : '' );
$dark_hero  = ! empty( $config['dark_hero'] );
$subtopics  = ! empty( $config['subtopics'] ) ? $config['subtopics'] : array();
$active_topik = isset( $_GET['topik'] ) ? sanitize_text_field( wp_unslash( $_GET['topik'] ) ) : '';

global $wp_query;
$total_pages = $wp_query->max_num_pages ? $wp_query->max_num_pages : 1;
?>

<section class="if-cat-hero <?php echo $dark_hero ? 'if-cat-hero--dark' : ''; ?>" aria-label="<?php esc_attr_e( 'Rubrik Hero', 'indfir-2026' ); ?>">
	<div class="if-wrap">
		<!-- Breadcrumb -->
		<div class="if-cat-hero__breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">00 BERANDA</a>
			<span class="if-cat-hero__sep">/</span>
			<span><?php echo esc_html( $number . ' ' . strtoupper( $name ) ); ?></span>
		</div>

		<!-- Main Hero Display -->
		<div class="if-cat-hero__main">
			<span class="if-cat-hero__number"><?php echo esc_html( $number ); ?></span>
			<div class="if-cat-hero__content">
				<h1 class="if-cat-hero__title"><?php echo esc_html( $name ); ?></h1>
				<?php if ( $desc ) : ?>
					<p class="if-cat-hero__desc"><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>

				<div class="if-cat-hero__meta-row">
					<div class="if-cat-hero__actions">
						<button type="button" class="if-btn if-btn--amber" aria-label="<?php esc_attr_e( 'Ikuti rubrik ini', 'indfir-2026' ); ?>">
							<?php esc_html_e( '+ Ikuti Rubrik', 'indfir-2026' ); ?>
						</button>
						<a href="<?php echo esc_url( get_category_feed_link( $cat->term_id ) ); ?>" class="if-cat-hero__rss-btn" aria-label="<?php esc_attr_e( 'Langganan RSS rubrik ini', 'indfir-2026' ); ?>" title="<?php esc_attr_e( 'RSS Feed', 'indfir-2026' ); ?>">
							<?php echo indfir_icon( 'rss' ); // phpcs:ignore ?>
						</a>
					</div>
					<span class="if-cat-hero__archive-info">
						<?php printf( esc_html__( '%d HALAMAN ARSIP', 'indfir-2026' ), (int) $total_pages ); ?>
					</span>
				</div>
			</div>
		</div>

		<!-- Subtopic Filter Chips -->
		<?php if ( ! empty( $subtopics ) ) : ?>
			<div class="if-cat-chips" aria-label="<?php esc_attr_e( 'Filter Subtopik', 'indfir-2026' ); ?>">
				<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="if-cat-chip <?php echo empty( $active_topik ) ? 'is-active' : ''; ?>">
					<?php esc_html_e( 'Semua', 'indfir-2026' ); ?>
				</a>
				<?php
				foreach ( $subtopics as $slug ) :
					$term_obj = get_category_by_slug( $slug );
					if ( ! $term_obj ) {
						$term_obj = get_term_by( 'slug', $slug, 'post_tag' );
					}
					$label = $term_obj ? $term_obj->name : ucwords( str_replace( '-', ' ', $slug ) );
					$is_act = ( $active_topik === $slug );
					$chip_url = add_query_arg( 'topik', $slug, get_category_link( $cat->term_id ) );
					?>
					<a href="<?php echo esc_url( $chip_url ); ?>" class="if-cat-chip <?php echo $is_act ? 'is-active' : ''; ?>">
						<?php echo esc_html( $label ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="if-cat-hero__rule-thick" aria-hidden="true"></div>
		<div class="if-cat-hero__rule-thin" aria-hidden="true"></div>
	</div>
</section>
