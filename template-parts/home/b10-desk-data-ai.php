<?php
/**
 * Homepage v2 Section B10: Desk Data & AI Band (Navy 12-col).
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
if ( ! is_array( $indfir_shown_ids ) ) {
	$indfir_shown_ids = array();
}

$data_cat = get_category_by_slug( 'data-ai' );
if ( ! $data_cat ) {
	return;
}

$data_query = new WP_Query( array(
	'cat'            => $data_cat->term_id,
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'post__not_in'   => $indfir_shown_ids,
) );

if ( ! $data_query->have_posts() ) {
	return;
}

$posts = $data_query->posts;
$lead_post = $posts[0];
$side_posts = array_slice( $posts, 1, 3 );

foreach ( $posts as $p ) {
	$indfir_shown_ids[] = $p->ID;
}
?>

<section class="if-home-b10" aria-label="<?php esc_attr_e( 'Desk Data dan Kecerdasan Buatan', 'indfir-2026' ); ?>">
	<div class="if-wrap if-home-b10__grid">

		<!-- Col 1: Intro (4 Cols) -->
		<div class="if-home-b10__intro">
			<span class="if-mono if-home-b10__kicker"><?php esc_html_e( '06 — DESK DATA & AI', 'indfir-2026' ); ?></span>
			<h2 class="if-home-b10__title"><?php esc_html_e( 'Data & AI', 'indfir-2026' ); ?></h2>
			<p class="if-home-b10__desc">
				<?php esc_html_e( 'Riset, industri, dan tutorial untuk orang yang bekerja dengan data setiap hari.', 'indfir-2026' ); ?>
			</p>
			<a href="<?php echo esc_url( get_category_link( $data_cat ) ); ?>" class="if-home-b10__cta">
				<?php esc_html_e( 'Masuk ke desk →', 'indfir-2026' ); ?>
			</a>
		</div>

		<!-- Col 2: Lead (4 Cols) -->
		<a href="<?php echo esc_url( get_permalink( $lead_post->ID ) ); ?>" class="if-home-b10__lead">
			<div class="if-home-b10__lead-thumb">
				<?php if ( has_post_thumbnail( $lead_post->ID ) ) : ?>
					<?php echo get_the_post_thumbnail( $lead_post->ID, 'medium', array( 'loading' => 'lazy' ) ); ?>
				<?php else : ?>
					<div class="if-thumb-placeholder-dark"><?php esc_html_e( '[ILUSTRASI]', 'indfir-2026' ); ?></div>
				<?php endif; ?>
			</div>
			<span class="if-mono if-home-b10__lead-kicker">
				<?php echo esc_html( indfir_get_post_kicker( $lead_post->ID ) ); ?>
			</span>
			<h3 class="if-home-b10__lead-title">
				<?php echo esc_html( get_the_title( $lead_post->ID ) ); ?>
			</h3>
		</a>

		<!-- Col 3: Side List (4 Cols) -->
		<div class="if-home-b10__list">
			<?php foreach ( $side_posts as $sp ) :
				$sp_kicker = indfir_get_post_kicker( $sp->ID );
			?>
				<a href="<?php echo esc_url( get_permalink( $sp->ID ) ); ?>" class="if-home-b10__item">
					<?php if ( $sp_kicker ) : ?>
						<span class="if-mono if-home-b10__item-kicker"><?php echo esc_html( $sp_kicker ); ?></span>
					<?php endif; ?>
					<h3 class="if-home-b10__item-title"><?php echo esc_html( get_the_title( $sp->ID ) ); ?></h3>
				</a>
			<?php endforeach; ?>
		</div>

	</div>
</section>
