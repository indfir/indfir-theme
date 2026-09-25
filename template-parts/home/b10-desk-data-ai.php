<?php
/**
 * Homepage Editorial Desk: 06 Data & AI.
 * Intelligence & Research Desk with Full Light/Dark Theme Support.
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
	$data_query = new WP_Query( array(
		'cat'            => $data_cat->term_id,
		'posts_per_page' => 4,
		'post_status'    => 'publish',
	) );
}

if ( ! $data_query->have_posts() ) {
	return;
}

$posts = $data_query->posts;
$lead_post = $posts[0];
$side_posts = array_slice( $posts, 1, 3 );

foreach ( $posts as $p ) {
	$indfir_shown_ids[] = $p->ID;
}

$cat_url     = get_category_link( $data_cat );
$lead_kicker = indfir_get_post_kicker( $lead_post->ID );
?>

<section class="if-home-data-ai if-wrap" aria-label="<?php esc_attr_e( 'Meja Redaksi Data dan Kecerdasan Buatan', 'indfir-2026' ); ?>">

	<!-- Desk 06 Standard Header -->
	<header class="if-desk-header">
		<div class="if-desk-header__main">
			<span class="if-mono if-desk-header__num">06</span>
			<h2 class="if-desk-header__title">
				<a href="<?php echo esc_url( $cat_url ); ?>"><?php esc_html_e( 'Data & AI', 'indfir-2026' ); ?></a>
			</h2>
		</div>
		<div class="if-desk-header__subtopics">
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'model-llm', $cat_url ) ); ?>"><?php esc_html_e( 'Model & LLM', 'indfir-2026' ); ?></a>
			<span class="if-desk-header__sep">&middot;</span>
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'riset-data', $cat_url ) ); ?>"><?php esc_html_e( 'Riset Data', 'indfir-2026' ); ?></a>
			<span class="if-desk-header__sep">&middot;</span>
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'machine-learning', $cat_url ) ); ?>"><?php esc_html_e( 'Machine Learning', 'indfir-2026' ); ?></a>
			<span class="if-desk-header__sep">&middot;</span>
			<a href="<?php echo esc_url( add_query_arg( 'topik', 'algoritma', $cat_url ) ); ?>"><?php esc_html_e( 'Algoritma', 'indfir-2026' ); ?></a>
		</div>
		<a href="<?php echo esc_url( $cat_url ); ?>" class="if-desk-header__more">
			<?php esc_html_e( 'Semua Data & AI →', 'indfir-2026' ); ?>
		</a>
	</header>

	<!-- Data & AI Grid: 7 cols Lead + 5 cols Side Feed -->
	<div class="if-data-ai-grid">

		<!-- Lead Story (7 Cols) -->
		<article class="if-data-lead">
			<a href="<?php echo esc_url( get_permalink( $lead_post->ID ) ); ?>" class="if-data-lead__thumb-wrap" tabindex="-1" aria-hidden="true">
				<?php if ( has_post_thumbnail( $lead_post->ID ) ) : ?>
					<?php echo get_the_post_thumbnail( $lead_post->ID, 'large', array( 'loading' => 'lazy', 'class' => 'if-data-lead__img' ) ); ?>
				<?php else : ?>
					<div class="if-thumb-placeholder"><?php esc_html_e( '[DATA & AI]', 'indfir-2026' ); ?></div>
				<?php endif; ?>
				<span class="if-data-lead__badge if-mono"><?php esc_html_e( 'RISET UTAMA', 'indfir-2026' ); ?></span>
			</a>
			<div class="if-data-lead__body">
				<?php if ( $lead_kicker ) : ?>
					<span class="if-mono if-data-lead__kicker"><?php echo esc_html( $lead_kicker ); ?></span>
				<?php endif; ?>
				<h3 class="if-data-lead__title">
					<a href="<?php echo esc_url( get_permalink( $lead_post->ID ) ); ?>">
						<?php echo esc_html( get_the_title( $lead_post->ID ) ); ?>
					</a>
				</h3>
				<p class="if-data-lead__excerpt">
					<?php echo esc_html( wp_trim_words( get_the_excerpt( $lead_post->ID ), 26, '...' ) ); ?>
				</p>
				<div class="if-data-lead__meta">
					<span class="if-mono if-data-lead__date"><?php echo esc_html( indfir_human_time_id( get_the_time( 'U', $lead_post->ID ) ) ); ?></span>
					<span class="if-desk-lead-card__sep">&middot;</span>
					<span class="if-mono if-data-lead__read"><?php echo esc_html( indfir_get_reading_time( $lead_post->ID ) ); ?></span>
				</div>
			</div>
		</article>

		<!-- Side Intelligence Stream (5 Cols) -->
		<div class="if-data-side">
			<div class="if-data-side__header">
				<span class="if-mono if-data-side__label"><?php esc_html_e( 'LAPORAN & ANALISIS TERKINI', 'indfir-2026' ); ?></span>
			</div>

			<div class="if-data-side__list">
				<?php foreach ( $side_posts as $sp ) :
					$sp_kicker = indfir_get_post_kicker( $sp->ID );
				?>
					<article class="if-data-side__item">
						<div class="if-data-side__content">
							<div class="if-data-side__meta">
								<?php if ( $sp_kicker ) : ?>
									<span class="if-mono if-data-side__kicker"><?php echo esc_html( $sp_kicker ); ?></span>
								<?php endif; ?>
								<span class="if-mono if-data-side__read"><?php echo esc_html( indfir_get_reading_time( $sp->ID ) ); ?></span>
							</div>
							<h4 class="if-data-side__title">
								<a href="<?php echo esc_url( get_permalink( $sp->ID ) ); ?>">
									<?php echo esc_html( get_the_title( $sp->ID ) ); ?>
								</a>
							</h4>
							<p class="if-data-side__excerpt">
								<?php echo esc_html( wp_trim_words( get_the_excerpt( $sp->ID ), 14, '...' ) ); ?>
							</p>
						</div>
						<?php if ( has_post_thumbnail( $sp->ID ) ) : ?>
							<a href="<?php echo esc_url( get_permalink( $sp->ID ) ); ?>" class="if-data-side__thumb" tabindex="-1" aria-hidden="true">
								<?php echo get_the_post_thumbnail( $sp->ID, 'thumbnail', array( 'loading' => 'lazy', 'class' => 'if-data-side__img' ) ); ?>
							</a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>

			<!-- Editorial Desk Note / Callout -->
			<div class="if-data-side__callout">
				<div class="if-data-side__callout-header">
					<span class="if-mono if-data-side__callout-tag"><?php esc_html_e( 'CATATAN DESK 06', 'indfir-2026' ); ?></span>
				</div>
				<p class="if-data-side__callout-text">
					<?php esc_html_e( 'Riset, industri, dan tutorial untuk profesional yang bekerja dengan data setiap hari.', 'indfir-2026' ); ?>
				</p>
				<a href="<?php echo esc_url( $cat_url ); ?>" class="if-data-side__callout-link">
					<?php esc_html_e( 'Masuk ke desk Data & AI →', 'indfir-2026' ); ?>
				</a>
			</div>
		</div>

	</div>
</section>
