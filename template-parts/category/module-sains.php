<?php
/**
 * Category Module: 05 Sains - Jelajah Per Topik & Seri Band.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
$cat = isset( $args['cat'] ) ? $args['cat'] : get_queried_object();
if ( ! $cat ) {
	return;
}

$topics = array(
	'antariksa'          => 'Antariksa',
	'bumi'               => 'Bumi',
	'biologi'            => 'Biologi',
	'otak-kesehatan'     => 'Otak & Kesehatan',
	'energi-material'    => 'Energi & Material',
	'fisika'             => 'Fisika',
);

$topic_cards = array();
foreach ( $topics as $slug => $label ) {
	$q = function_exists( 'indfir_query_topik_posts' )
		? indfir_query_topik_posts( $slug, $cat->term_id, 1, 1, ! empty( $indfir_shown_ids ) ? $indfir_shown_ids : array() )
		: new WP_Query( array( 'cat' => $cat->term_id, 'tag' => $slug, 'posts_per_page' => 1, 'post_status' => 'publish' ) );

	if ( $q->have_posts() ) {
		$q->the_post();
		$p_id = get_the_ID();
		$indfir_shown_ids[] = $p_id;
		$topic_cards[] = array(
			'label'      => $label,
			'post_title' => get_the_title(),
			'post_link'  => get_permalink(),
		);
	} else {
		$topic_cards[] = array(
			'label'      => $label,
			'post_title' => '',
			'post_link'  => add_query_arg( 'topik', $slug, get_category_link( $cat->term_id ) ),
		);
	}
	wp_reset_postdata();
}

// Query Seri Band (tag 'tanya-sains', or fallback to interactive Belajar Astronomi hub)
$seri_query = new WP_Query( array(
	'cat'            => $cat->term_id,
	'tag'            => 'tanya-sains',
	'posts_per_page' => 1,
	'post_status'    => 'publish',
	'no_found_rows'  => true,
) );
$seri_post = $seri_query->have_posts() ? $seri_query->posts[0] : null;
wp_reset_postdata();
?>

<div class="if-cat-module if-cat-module--sains">

	<!-- Jelajah Per Topik (6 Tiles) -->
	<section class="if-sains-topics" aria-label="<?php esc_attr_e( 'Jelajah Sains per Topik', 'indfir-2026' ); ?>">
		<div class="if-wrap">
			<div class="if-section-header">
				<h2 class="if-section-header__title"><?php esc_html_e( 'Jelajah per topik', 'indfir-2026' ); ?></h2>
				<div class="if-section-header__line" aria-hidden="true"></div>
			</div>

			<div class="if-topic-grid">
				<?php foreach ( $topic_cards as $card ) : ?>
					<a href="<?php echo esc_url( $card['post_link'] ); ?>" class="if-topic-tile">
						<span class="if-topic-tile__name"><?php echo esc_html( $card['label'] ); ?></span>
						<span class="if-topic-tile__bottom">
							<span class="if-mono if-topic-tile__tag"><?php esc_html_e( 'TERBARU', 'indfir-2026' ); ?></span>
							<span class="if-topic-tile__title">
								<?php echo ! empty( $card['post_title'] ) ? esc_html( $card['post_title'] ) : esc_html__( 'Telusuri arsip artikel →', 'indfir-2026' ); ?>
							</span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- Seri Band -->
	<section class="if-sains-seri" aria-label="<?php esc_attr_e( 'Seri Sains Khusus', 'indfir-2026' ); ?>">
		<div class="if-wrap">
			<div class="if-seri-box">
				<div class="if-seri-box__content">
					<span class="if-mono if-seri-box__kicker"><?php echo $seri_post ? esc_html__( 'SERI · TANYA SAINS', 'indfir-2026' ) : esc_html__( 'HUB INTERAKTIF · SAINS & ANTARIKSA', 'indfir-2026' ); ?></span>
					<h3 class="if-seri-box__title">
						<?php echo $seri_post ? esc_html( $seri_post->post_title ) : esc_html__( 'Belajar Astronomi: Tata Surya 3D & Peta Teleskop', 'indfir-2026' ); ?>
					</h3>
					<p class="if-seri-box__desc">
						<?php echo $seri_post && ! empty( $seri_post->post_excerpt ) ? esc_html( $seri_post->post_excerpt ) : esc_html__( 'Jelajahi simulasi Tata Surya 3D, peta observatorium teleskop dunia, dan statistik penemuan kosmos secara interaktif.', 'indfir-2026' ); ?>
					</p>
				</div>
				<a href="<?php echo $seri_post ? esc_url( get_permalink( $seri_post ) ) : esc_url( home_url( '/belajar-astronomi/' ) ); ?>" class="if-btn if-btn--ink if-seri-box__btn">
					<?php echo $seri_post ? esc_html__( 'Baca serinya →', 'indfir-2026' ) : esc_html__( 'Jelajahi sekarang →', 'indfir-2026' ); ?>
				</a>
			</div>
		</div>
	</section>

</div>
