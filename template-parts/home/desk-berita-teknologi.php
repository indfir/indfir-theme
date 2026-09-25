<?php
/**
 * Homepage Editorial Desks: 01 Berita & 02 Teknologi.
 * Broadsheet Dual-Desk Editorial Layout.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
if ( ! is_array( $indfir_shown_ids ) ) {
	$indfir_shown_ids = array();
}

// 1. Query Rubrik 01 Berita
$berita_cat   = get_category_by_slug( 'berita' );
$berita_posts = array();
if ( $berita_cat ) {
	$berita_query = new WP_Query( array(
		'cat'            => $berita_cat->term_id,
		'posts_per_page' => 4,
		'post_status'    => 'publish',
		'post__not_in'   => $indfir_shown_ids,
	) );
	if ( ! $berita_query->have_posts() ) {
		// Fallback without exclusion if not enough posts
		$berita_query = new WP_Query( array(
			'cat'            => $berita_cat->term_id,
			'posts_per_page' => 4,
			'post_status'    => 'publish',
		) );
	}
	if ( $berita_query->have_posts() ) {
		$berita_posts = $berita_query->posts;
		foreach ( $berita_posts as $bp ) {
			$indfir_shown_ids[] = $bp->ID;
		}
	}
}

// 2. Query Rubrik 02 Teknologi
$tekno_cat   = get_category_by_slug( 'teknologi' );
$tekno_posts = array();
if ( $tekno_cat ) {
	$tekno_query = new WP_Query( array(
		'cat'            => $tekno_cat->term_id,
		'posts_per_page' => 4,
		'post_status'    => 'publish',
		'post__not_in'   => $indfir_shown_ids,
	) );
	if ( ! $tekno_query->have_posts() ) {
		$tekno_query = new WP_Query( array(
			'cat'            => $tekno_cat->term_id,
			'posts_per_page' => 4,
			'post_status'    => 'publish',
		) );
	}
	if ( $tekno_query->have_posts() ) {
		$tekno_posts = $tekno_query->posts;
		foreach ( $tekno_posts as $tp ) {
			$indfir_shown_ids[] = $tp->ID;
		}
	}
}

if ( empty( $berita_posts ) && empty( $tekno_posts ) ) {
	return;
}
?>

<section class="if-home-desks if-wrap" aria-label="<?php esc_attr_e( 'Meja Redaksi Berita dan Teknologi', 'indfir-2026' ); ?>">
	<div class="if-desks-dual-grid">

		<!-- DESK 01: BERITA -->
		<?php if ( ! empty( $berita_posts ) ) :
			$b_lead        = $berita_posts[0];
			$b_side        = array_slice( $berita_posts, 1, 3 );
			$b_lead_kicker = indfir_get_post_kicker( $b_lead->ID );
			$b_url         = $berita_cat ? get_category_link( $berita_cat ) : home_url( '/category/berita/' );
		?>
			<div class="if-desk-col">
				<header class="if-desk-header">
					<div class="if-desk-header__main">
						<span class="if-mono if-desk-header__num">01</span>
						<h2 class="if-desk-header__title">
							<a href="<?php echo esc_url( $b_url ); ?>"><?php esc_html_e( 'Berita', 'indfir-2026' ); ?></a>
						</h2>
					</div>
					<div class="if-desk-header__subtopics">
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'nasional', $b_url ) ); ?>"><?php esc_html_e( 'Nasional', 'indfir-2026' ); ?></a>
						<span class="if-desk-header__sep">&middot;</span>
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'internasional', $b_url ) ); ?>"><?php esc_html_e( 'Internasional', 'indfir-2026' ); ?></a>
						<span class="if-desk-header__sep">&middot;</span>
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'investigasi', $b_url ) ); ?>"><?php esc_html_e( 'Investigasi', 'indfir-2026' ); ?></a>
					</div>
					<a href="<?php echo esc_url( $b_url ); ?>" class="if-desk-header__more">
						<?php esc_html_e( 'Semua Berita →', 'indfir-2026' ); ?>
					</a>
				</header>

				<!-- Lead Card -->
				<article class="if-desk-lead-card">
					<a href="<?php echo esc_url( get_permalink( $b_lead->ID ) ); ?>" class="if-desk-lead-card__thumb-wrap" tabindex="-1" aria-hidden="true">
						<?php if ( has_post_thumbnail( $b_lead->ID ) ) : ?>
							<?php echo get_the_post_thumbnail( $b_lead->ID, 'medium_large', array( 'loading' => 'lazy', 'class' => 'if-desk-lead-card__img' ) ); ?>
						<?php else : ?>
							<div class="if-thumb-placeholder"><?php esc_html_e( '[FOTO BERITA]', 'indfir-2026' ); ?></div>
						<?php endif; ?>
					</a>
					<div class="if-desk-lead-card__body">
						<?php if ( $b_lead_kicker ) : ?>
							<span class="if-mono if-desk-lead-card__kicker"><?php echo esc_html( $b_lead_kicker ); ?></span>
						<?php endif; ?>
						<h3 class="if-desk-lead-card__title">
							<a href="<?php echo esc_url( get_permalink( $b_lead->ID ) ); ?>">
								<?php echo esc_html( get_the_title( $b_lead->ID ) ); ?>
							</a>
						</h3>
						<p class="if-desk-lead-card__excerpt">
							<?php echo esc_html( wp_trim_words( get_the_excerpt( $b_lead->ID ), 20, '...' ) ); ?>
						</p>
						<div class="if-desk-lead-card__meta">
							<span class="if-mono if-desk-lead-card__date"><?php echo esc_html( indfir_human_time_id( get_the_time( 'U', $b_lead->ID ) ) ); ?></span>
							<span class="if-desk-lead-card__sep">&middot;</span>
							<span class="if-mono if-desk-lead-card__read"><?php echo esc_html( indfir_get_reading_time( $b_lead->ID ) ); ?></span>
						</div>
					</div>
				</article>

				<!-- Secondary Stories List with Compact Thumbs -->
				<div class="if-desk-stories-list">
					<?php foreach ( $b_side as $bs ) :
						$bs_kicker = indfir_get_post_kicker( $bs->ID );
					?>
						<article class="if-desk-story-row">
							<a href="<?php echo esc_url( get_permalink( $bs->ID ) ); ?>" class="if-desk-story-row__thumb" tabindex="-1" aria-hidden="true">
								<?php if ( has_post_thumbnail( $bs->ID ) ) : ?>
									<?php echo get_the_post_thumbnail( $bs->ID, 'thumbnail', array( 'loading' => 'lazy', 'class' => 'if-desk-story-row__img' ) ); ?>
								<?php else : ?>
									<div class="if-thumb-placeholder"><?php esc_html_e( '[BERITA]', 'indfir-2026' ); ?></div>
								<?php endif; ?>
							</a>
							<div class="if-desk-story-row__body">
								<div class="if-desk-story-row__meta">
									<?php if ( $bs_kicker ) : ?>
										<span class="if-mono if-desk-story-row__kicker"><?php echo esc_html( $bs_kicker ); ?></span>
										<span class="if-desk-story-row__sep">&middot;</span>
									<?php endif; ?>
									<span class="if-mono if-desk-story-row__date"><?php echo esc_html( indfir_human_time_id_short( get_the_time( 'U', $bs->ID ) ) ); ?></span>
								</div>
								<h4 class="if-desk-story-row__title">
									<a href="<?php echo esc_url( get_permalink( $bs->ID ) ); ?>">
										<?php echo esc_html( get_the_title( $bs->ID ) ); ?>
									</a>
								</h4>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<!-- DESK 02: TEKNOLOGI -->
		<?php if ( ! empty( $tekno_posts ) ) :
			$t_lead        = $tekno_posts[0];
			$t_side        = array_slice( $tekno_posts, 1, 3 );
			$t_lead_kicker = indfir_get_post_kicker( $t_lead->ID );
			$t_url         = $tekno_cat ? get_category_link( $tekno_cat ) : home_url( '/category/teknologi/' );
		?>
			<div class="if-desk-col">
				<header class="if-desk-header">
					<div class="if-desk-header__main">
						<span class="if-mono if-desk-header__num">02</span>
						<h2 class="if-desk-header__title">
							<a href="<?php echo esc_url( $t_url ); ?>"><?php esc_html_e( 'Teknologi', 'indfir-2026' ); ?></a>
						</h2>
					</div>
					<div class="if-desk-header__subtopics">
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'gawai', $t_url ) ); ?>"><?php esc_html_e( 'Gawai', 'indfir-2026' ); ?></a>
						<span class="if-desk-header__sep">&middot;</span>
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'startup', $t_url ) ); ?>"><?php esc_html_e( 'Startup', 'indfir-2026' ); ?></a>
						<span class="if-desk-header__sep">&middot;</span>
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'keamanan', $t_url ) ); ?>"><?php esc_html_e( 'Keamanan', 'indfir-2026' ); ?></a>
					</div>
					<a href="<?php echo esc_url( $t_url ); ?>" class="if-desk-header__more">
						<?php esc_html_e( 'Semua Teknologi →', 'indfir-2026' ); ?>
					</a>
				</header>

				<!-- Lead Card -->
				<article class="if-desk-lead-card">
					<a href="<?php echo esc_url( get_permalink( $t_lead->ID ) ); ?>" class="if-desk-lead-card__thumb-wrap" tabindex="-1" aria-hidden="true">
						<?php if ( has_post_thumbnail( $t_lead->ID ) ) : ?>
							<?php echo get_the_post_thumbnail( $t_lead->ID, 'medium_large', array( 'loading' => 'lazy', 'class' => 'if-desk-lead-card__img' ) ); ?>
						<?php else : ?>
							<div class="if-thumb-placeholder"><?php esc_html_e( '[FOTO TEKNO]', 'indfir-2026' ); ?></div>
						<?php endif; ?>
					</a>
					<div class="if-desk-lead-card__body">
						<?php if ( $t_lead_kicker ) : ?>
							<span class="if-mono if-desk-lead-card__kicker"><?php echo esc_html( $t_lead_kicker ); ?></span>
						<?php endif; ?>
						<h3 class="if-desk-lead-card__title">
							<a href="<?php echo esc_url( get_permalink( $t_lead->ID ) ); ?>">
								<?php echo esc_html( get_the_title( $t_lead->ID ) ); ?>
							</a>
						</h3>
						<p class="if-desk-lead-card__excerpt">
							<?php echo esc_html( wp_trim_words( get_the_excerpt( $t_lead->ID ), 20, '...' ) ); ?>
						</p>
						<div class="if-desk-lead-card__meta">
							<span class="if-mono if-desk-lead-card__date"><?php echo esc_html( indfir_human_time_id( get_the_time( 'U', $t_lead->ID ) ) ); ?></span>
							<span class="if-desk-lead-card__sep">&middot;</span>
							<span class="if-mono if-desk-lead-card__read"><?php echo esc_html( indfir_get_reading_time( $t_lead->ID ) ); ?></span>
						</div>
					</div>
				</article>

				<!-- Secondary Stories List with Compact Thumbs -->
				<div class="if-desk-stories-list">
					<?php foreach ( $t_side as $ts ) :
						$ts_kicker = indfir_get_post_kicker( $ts->ID );
					?>
						<article class="if-desk-story-row">
							<a href="<?php echo esc_url( get_permalink( $ts->ID ) ); ?>" class="if-desk-story-row__thumb" tabindex="-1" aria-hidden="true">
								<?php if ( has_post_thumbnail( $ts->ID ) ) : ?>
									<?php echo get_the_post_thumbnail( $ts->ID, 'thumbnail', array( 'loading' => 'lazy', 'class' => 'if-desk-story-row__img' ) ); ?>
								<?php else : ?>
									<div class="if-thumb-placeholder"><?php esc_html_e( '[TEKNO]', 'indfir-2026' ); ?></div>
								<?php endif; ?>
							</a>
							<div class="if-desk-story-row__body">
								<div class="if-desk-story-row__meta">
									<?php if ( $ts_kicker ) : ?>
										<span class="if-mono if-desk-story-row__kicker"><?php echo esc_html( $ts_kicker ); ?></span>
										<span class="if-desk-story-row__sep">&middot;</span>
									<?php endif; ?>
									<span class="if-mono if-desk-story-row__date"><?php echo esc_html( indfir_human_time_id_short( get_the_time( 'U', $ts->ID ) ) ); ?></span>
								</div>
								<h4 class="if-desk-story-row__title">
									<a href="<?php echo esc_url( get_permalink( $ts->ID ) ); ?>">
										<?php echo esc_html( get_the_title( $ts->ID ) ); ?>
									</a>
								</h4>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

	</div>
</section>
