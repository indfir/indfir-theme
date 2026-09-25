<?php
/**
 * Homepage Editorial Desk: 07 Gaya Hidup & Pop Culture.
 * Cultural magazine mosaic featuring lifestyle, cinema, and urban trends.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
if ( ! is_array( $indfir_shown_ids ) ) {
	$indfir_shown_ids = array();
}

$lifestyle_cat = get_category_by_slug( 'gaya-hidup' );
$film_cat      = get_category_by_slug( 'film' );

// Collect category IDs
$cat_ids = array();
if ( $lifestyle_cat ) {
	$cat_ids[] = $lifestyle_cat->term_id;
}
if ( $film_cat ) {
	$cat_ids[] = $film_cat->term_id;
}

if ( empty( $cat_ids ) ) {
	return;
}

$lifestyle_query = new WP_Query( array(
	'category__in'   => $cat_ids,
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'post__not_in'   => $indfir_shown_ids,
) );

if ( ! $lifestyle_query->have_posts() ) {
	$lifestyle_query = new WP_Query( array(
		'category__in'   => $cat_ids,
		'posts_per_page' => 4,
		'post_status'    => 'publish',
	) );
}

if ( ! $lifestyle_query->have_posts() ) {
	return;
}

$lifestyle_posts = $lifestyle_query->posts;
foreach ( $lifestyle_posts as $lp ) {
	$indfir_shown_ids[] = $lp->ID;
}

$cat_url = $lifestyle_cat ? get_category_link( $lifestyle_cat ) : ( $film_cat ? get_category_link( $film_cat ) : '#' );
?>

<section class="if-home-gaya-hidup if-wrap" aria-label="<?php esc_attr_e( 'Meja Redaksi Gaya Hidup dan Pop Culture', 'indfir-2026' ); ?>">
	<header class="if-desk-header">
		<div class="if-desk-header__main">
			<span class="if-mono if-desk-header__num">07</span>
			<h2 class="if-desk-header__title">
				<a href="<?php echo esc_url( $cat_url ); ?>"><?php esc_html_e( 'Gaya Hidup & Budaya', 'indfir-2026' ); ?></a>
			</h2>
		</div>
		<div class="if-desk-header__subtopics">
			<a href="<?php echo esc_url( $film_cat ? get_category_link( $film_cat ) : add_query_arg( 'topik', 'film', $cat_url ) ); ?>"><?php esc_html_e( 'Film & Sinema', 'indfir-2026' ); ?></a>
			<span class="if-desk-header__sep">&middot;</span>
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'tren-urban', $cat_url ) ); ?>"><?php esc_html_e( 'Tren Urban', 'indfir-2026' ); ?></a>
			<span class="if-desk-header__sep">&middot;</span>
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'kesehatan', $cat_url ) ); ?>"><?php esc_html_e( 'Kesehatan & Wellness', 'indfir-2026' ); ?></a>
			<span class="if-desk-header__sep">&middot;</span>
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'desain', $cat_url ) ); ?>"><?php esc_html_e( 'Kreatif', 'indfir-2026' ); ?></a>
		</div>
		<a href="<?php echo esc_url( $cat_url ); ?>" class="if-desk-header__more">
			<?php esc_html_e( 'Semua Gaya Hidup →', 'indfir-2026' ); ?>
		</a>
	</header>

	<div class="if-gaya-hidup-grid">
		<?php
		$lead_lifestyle = $lifestyle_posts[0];
		$lead_kicker    = indfir_get_post_kicker( $lead_lifestyle->ID );
		$side_lifestyle = array_slice( $lifestyle_posts, 1, 3 );
		?>

		<!-- Lead Lifestyle Card (Visual Focus) -->
		<article class="if-lifestyle-lead">
			<a href="<?php echo esc_url( get_permalink( $lead_lifestyle->ID ) ); ?>" class="if-lifestyle-lead__thumb-wrap" tabindex="-1" aria-hidden="true">
				<?php if ( has_post_thumbnail( $lead_lifestyle->ID ) ) : ?>
					<?php echo get_the_post_thumbnail( $lead_lifestyle->ID, 'large', array( 'loading' => 'lazy', 'class' => 'if-lifestyle-lead__img' ) ); ?>
				<?php else : ?>
					<div class="if-thumb-placeholder"><?php esc_html_e( '[FOTO KULTUR]', 'indfir-2026' ); ?></div>
				<?php endif; ?>
				<span class="if-lifestyle-lead__badge if-mono"><?php esc_html_e( 'SOROTAN KULTUR', 'indfir-2026' ); ?></span>
			</a>
			<div class="if-lifestyle-lead__body">
				<?php if ( $lead_kicker ) : ?>
					<span class="if-mono if-lifestyle-lead__kicker"><?php echo esc_html( $lead_kicker ); ?></span>
				<?php endif; ?>
				<h3 class="if-lifestyle-lead__title">
					<a href="<?php echo esc_url( get_permalink( $lead_lifestyle->ID ) ); ?>">
						<?php echo esc_html( get_the_title( $lead_lifestyle->ID ) ); ?>
					</a>
				</h3>
				<p class="if-lifestyle-lead__excerpt">
					<?php echo esc_html( wp_trim_words( get_the_excerpt( $lead_lifestyle->ID ), 24, '...' ) ); ?>
				</p>
				<div class="if-lifestyle-lead__meta">
					<span class="if-mono if-lifestyle-lead__date"><?php echo esc_html( strtoupper( wp_date( 'j M Y', get_the_time( 'U', $lead_lifestyle->ID ) ) ) ); ?></span>
					<span class="if-desk-lead-card__sep">&middot;</span>
					<span class="if-mono if-lifestyle-lead__read"><?php echo esc_html( indfir_get_reading_time( $lead_lifestyle->ID ) ); ?></span>
				</div>
			</div>
		</article>

		<!-- 3 Secondary Lifestyle Cards -->
		<div class="if-lifestyle-side-col">
			<?php foreach ( $side_lifestyle as $idx => $post ) :
				$kicker = indfir_get_post_kicker( $post->ID );
			?>
				<article class="if-lifestyle-side-card">
					<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" class="if-lifestyle-side-card__thumb" tabindex="-1" aria-hidden="true">
						<?php if ( has_post_thumbnail( $post->ID ) ) : ?>
							<?php echo get_the_post_thumbnail( $post->ID, 'medium', array( 'loading' => 'lazy', 'class' => 'if-lifestyle-side-card__img' ) ); ?>
						<?php else : ?>
							<div class="if-thumb-placeholder"><?php esc_html_e( '[KULTUR]', 'indfir-2026' ); ?></div>
						<?php endif; ?>
					</a>
					<div class="if-lifestyle-side-card__body">
						<?php if ( $kicker ) : ?>
							<span class="if-mono if-lifestyle-side-card__kicker"><?php echo esc_html( $kicker ); ?></span>
						<?php endif; ?>
						<h4 class="if-lifestyle-side-card__title">
							<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>">
								<?php echo esc_html( get_the_title( $post->ID ) ); ?>
							</a>
						</h4>
						<div class="if-lifestyle-side-card__meta">
							<span class="if-mono if-lifestyle-side-card__date"><?php echo esc_html( strtoupper( wp_date( 'j M Y', get_the_time( 'U', $post->ID ) ) ) ); ?></span>
							<span class="if-desk-lead-card__sep">&middot;</span>
							<span class="if-mono if-lifestyle-side-card__read"><?php echo esc_html( indfir_get_reading_time( $post->ID ) ); ?></span>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

	</div>
</section>
