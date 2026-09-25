<?php
/**
 * Homepage v2 Section B12: Cek Fakta (8 cols) + Paling Dibaca 24 Jam (4 cols).
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

// 1. Query Cek Fakta posts
$fact_cat = get_category_by_slug( 'cek-fakta' );
$fact_tag = get_term_by( 'slug', 'cek-fakta', 'post_tag' );

$fact_args = array(
	'posts_per_page' => 2,
	'post_status'    => 'publish',
);

if ( $fact_cat ) {
	$fact_args['cat'] = $fact_cat->term_id;
} elseif ( $fact_tag ) {
	$fact_args['tag_id'] = $fact_tag->term_id;
} else {
	// Search posts with custom meta 'verdict'
	$fact_args['meta_key'] = 'verdict';
}

$fact_query = new WP_Query( $fact_args );

// Fallback if no specific cek-fakta posts
if ( ! $fact_query->have_posts() ) {
	$fact_query = new WP_Query( array(
		'posts_per_page' => 2,
		'post_status'    => 'publish',
	) );
}

$fact_posts = array();
while ( $fact_query->have_posts() ) {
	$fact_query->the_post();
	$p_id = get_the_ID();
	$claim   = get_post_meta( $p_id, 'claim', true );
	$source  = get_post_meta( $p_id, 'claim_source', true );
	$verdict = get_post_meta( $p_id, 'verdict', true );

	if ( ! $claim ) {
		$claim = get_the_title();
	}
	if ( ! $source ) {
		$source = 'MEDIA SOSIAL / VIRAL';
	}
	if ( ! $verdict ) {
		$verdict = 'MENYESATKAN';
	}

	$fact_posts[] = array(
		'id'      => $p_id,
		'title'   => get_the_title(),
		'link'    => get_permalink(),
		'claim'   => $claim,
		'source'  => $source,
		'verdict' => strtoupper( $verdict ),
	);
}
wp_reset_postdata();

// 2. Query Paling Dibaca (5 Posts)
$popular_query = new WP_Query( array(
	'posts_per_page' => 5,
	'orderby'        => 'comment_count',
	'order'          => 'DESC',
	'post_status'    => 'publish',
) );

$popular_posts = array();
if ( $popular_query->have_posts() ) {
	while ( $popular_query->have_posts() ) {
		$popular_query->the_post();
		$pop_id = get_the_ID();
		$popular_posts[] = array(
			'id'     => $pop_id,
			'title'  => get_the_title(),
			'link'   => get_permalink(),
			'kicker' => indfir_get_post_kicker( $pop_id ),
		);
	}
	wp_reset_postdata();
}
?>

<section class="if-home-b12" aria-label="<?php esc_attr_e( 'Cek Fakta dan Paling Dibaca', 'indfir-2026' ); ?>">
	<div class="if-wrap if-home-b12__grid">

		<!-- Left: Cek Fakta (8 Cols) -->
		<div class="if-home-b12__fact-col">
			<div class="if-home-b12__fact-head">
				<div class="if-home-b12__fact-titles">
					<span class="if-mono if-home-b12__kicker"><?php esc_html_e( 'CEK FAKTA', 'indfir-2026' ); ?></span>
					<h2 class="if-home-b12__title"><?php esc_html_e( 'Benar atau keliru?', 'indfir-2026' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/metodologi-cek-fakta/' ) ); ?>" class="if-home-b12__fact-method">
					<?php esc_html_e( 'Metodologi cek fakta →', 'indfir-2026' ); ?>
				</a>
			</div>

			<div class="if-fact-cards-grid">
				<?php foreach ( $fact_posts as $f ) : ?>
					<div class="if-fact-card">
						<div class="if-fact-card__top">
							<span class="if-mono if-fact-card__label"><?php esc_html_e( 'KLAIM', 'indfir-2026' ); ?></span>
							<span class="if-mono if-fact-card__verdict"><?php echo esc_html( $f['verdict'] ); ?></span>
						</div>
						<blockquote class="if-fact-card__quote">
							“<?php echo esc_html( $f['claim'] ); ?>”
						</blockquote>
						<span class="if-mono if-fact-card__source">
							<?php echo esc_html( 'SUMBER KLAIM: ' . $f['source'] ); ?>
						</span>
						<a href="<?php echo esc_url( $f['link'] ); ?>" class="if-fact-card__article-link">
							<?php echo esc_html( $f['title'] ); ?> →
						</a>
					</div>
				<?php endforeach; ?>
			</div>

			<!-- Scale Legend -->
			<div class="if-fact-scale">
				<span class="if-mono if-fact-scale__lbl"><?php esc_html_e( 'SKALA:', 'indfir-2026' ); ?></span>
				<span class="if-mono if-fact-scale__item"><?php esc_html_e( 'BENAR', 'indfir-2026' ); ?></span>
				<span class="if-mono if-fact-scale__item"><?php esc_html_e( 'SEBAGIAN BENAR', 'indfir-2026' ); ?></span>
				<span class="if-mono if-fact-scale__item"><?php esc_html_e( 'MENYESATKAN', 'indfir-2026' ); ?></span>
				<span class="if-mono if-fact-scale__item"><?php esc_html_e( 'KELIRU', 'indfir-2026' ); ?></span>
				<span class="if-mono if-fact-scale__item"><?php esc_html_e( 'BELUM TERBUKTI', 'indfir-2026' ); ?></span>
			</div>
		</div>

		<!-- Right: Paling Dibaca 24 Jam (4 Cols) -->
		<aside class="if-home-b12__popular-col" aria-label="<?php esc_attr_e( 'Paling Dibaca 24 Jam', 'indfir-2026' ); ?>">
			<div class="if-popular-head">
				<h2 class="if-popular-title"><?php esc_html_e( 'Paling dibaca', 'indfir-2026' ); ?></h2>
				<span class="if-mono if-popular-badge"><?php esc_html_e( '24 JAM', 'indfir-2026' ); ?></span>
			</div>

			<div class="if-popular-list">
				<?php
				$p_num = 1;
				foreach ( $popular_posts as $pop ) :
				?>
					<a href="<?php echo esc_url( $pop['link'] ); ?>" class="if-popular-item">
						<span class="if-popular-num"><?php echo esc_html( $p_num ); ?></span>
						<div class="if-popular-content">
							<?php if ( $pop['kicker'] ) : ?>
								<span class="if-mono if-popular-kicker"><?php echo esc_html( $pop['kicker'] ); ?></span>
							<?php endif; ?>
							<h3 class="if-popular-item-title"><?php echo esc_html( $pop['title'] ); ?></h3>
						</div>
					</a>
				<?php
					$p_num++;
				endforeach;
				?>
			</div>
		</aside>

	</div>
</section>
