<?php
/**
 * Homepage Editorial Desk: 03 Ekonomi.
 * 3-Column Financial & Market Intelligence Layout.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
if ( ! is_array( $indfir_shown_ids ) ) {
	$indfir_shown_ids = array();
}

$ekonomi_cat = get_category_by_slug( 'ekonomi' );
if ( ! $ekonomi_cat ) {
	return;
}

$ekonomi_query = new WP_Query( array(
	'cat'            => $ekonomi_cat->term_id,
	'posts_per_page' => 3,
	'post_status'    => 'publish',
	'post__not_in'   => $indfir_shown_ids,
) );

if ( ! $ekonomi_query->have_posts() ) {
	$ekonomi_query = new WP_Query( array(
		'cat'            => $ekonomi_cat->term_id,
		'posts_per_page' => 3,
		'post_status'    => 'publish',
	) );
}

if ( ! $ekonomi_query->have_posts() ) {
	return;
}

$ekonomi_posts = $ekonomi_query->posts;
foreach ( $ekonomi_posts as $ep ) {
	$indfir_shown_ids[] = $ep->ID;
}

$cat_url = get_category_link( $ekonomi_cat );
$desks = array(
	array( 'label' => 'MAKRO & KEBIJAKAN', 'slug' => 'makro' ),
	array( 'label' => 'PASAR MODAL', 'slug' => 'pasar-modal' ),
	array( 'label' => 'TRADING & KRIPTO', 'slug' => 'trading-kripto' ),
);
?>

<section class="if-home-ekonomi if-wrap" aria-label="<?php esc_attr_e( 'Meja Redaksi Ekonomi dan Keuangan', 'indfir-2026' ); ?>">
	<header class="if-desk-header">
		<div class="if-desk-header__main">
			<span class="if-mono if-desk-header__num">03</span>
			<h2 class="if-desk-header__title">
				<a href="<?php echo esc_url( $cat_url ); ?>"><?php esc_html_e( 'Ekonomi', 'indfir-2026' ); ?></a>
			</h2>
		</div>
		<div class="if-desk-header__subtopics">
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'makro', $cat_url ) ); ?>"><?php esc_html_e( 'Makro', 'indfir-2026' ); ?></a>
			<span class="if-desk-header__sep">&middot;</span>
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'pasar-modal', $cat_url ) ); ?>"><?php esc_html_e( 'Pasar Modal', 'indfir-2026' ); ?></a>
			<span class="if-desk-header__sep">&middot;</span>
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'trading-kripto', $cat_url ) ); ?>"><?php esc_html_e( 'Trading & Kripto', 'indfir-2026' ); ?></a>
			<span class="if-desk-header__sep">&middot;</span>
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'bisnis', $cat_url ) ); ?>"><?php esc_html_e( 'Bisnis', 'indfir-2026' ); ?></a>
		</div>
		<a href="<?php echo esc_url( $cat_url ); ?>" class="if-desk-header__more">
			<?php esc_html_e( 'Semua Ekonomi →', 'indfir-2026' ); ?>
		</a>
	</header>

	<div class="if-ekonomi-grid">
		<?php foreach ( $ekonomi_posts as $idx => $post ) :
			$desk_info = isset( $desks[ $idx ] ) ? $desks[ $idx ] : $desks[0];
			$kicker    = indfir_get_post_kicker( $post->ID );
		?>
			<article class="if-ekonomi-card">
				<div class="if-ekonomi-card__desk-bar">
					<span class="if-mono if-ekonomi-card__pillar"><?php echo esc_html( $desk_info['label'] ); ?></span>
				</div>
				<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" class="if-ekonomi-card__thumb-wrap" tabindex="-1" aria-hidden="true">
					<?php if ( has_post_thumbnail( $post->ID ) ) : ?>
						<?php echo get_the_post_thumbnail( $post->ID, 'medium_large', array( 'loading' => 'lazy', 'class' => 'if-ekonomi-card__img' ) ); ?>
					<?php else : ?>
						<div class="if-thumb-placeholder"><?php esc_html_e( '[DATA PASAR]', 'indfir-2026' ); ?></div>
					<?php endif; ?>
				</a>
				<div class="if-ekonomi-card__body">
					<?php if ( $kicker ) : ?>
						<span class="if-mono if-ekonomi-card__kicker"><?php echo esc_html( $kicker ); ?></span>
					<?php endif; ?>
					<h3 class="if-ekonomi-card__title">
						<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>">
							<?php echo esc_html( get_the_title( $post->ID ) ); ?>
						</a>
					</h3>
					<p class="if-ekonomi-card__excerpt">
						<?php echo esc_html( wp_trim_words( get_the_excerpt( $post->ID ), 18, '...' ) ); ?>
					</p>
					<div class="if-ekonomi-card__footer">
						<span class="if-mono if-ekonomi-card__date"><?php echo esc_html( indfir_human_time_id( get_the_time( 'U', $post->ID ) ) ); ?></span>
						<span class="if-mono if-ekonomi-card__read"><?php echo esc_html( indfir_get_reading_time( $post->ID ) ); ?></span>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
