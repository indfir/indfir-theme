<?php
/**
 * Homepage Editorial Desks: 05 Sains & 04 Olahraga.
 * Discovery & Athletic Competition Desks.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
if ( ! is_array( $indfir_shown_ids ) ) {
	$indfir_shown_ids = array();
}

// 1. Query Rubrik 05 Sains
$sains_cat   = get_category_by_slug( 'sains' );
$sains_posts = array();
if ( $sains_cat ) {
	$sains_query = new WP_Query( array(
		'cat'            => $sains_cat->term_id,
		'posts_per_page' => 4,
		'post_status'    => 'publish',
		'post__not_in'   => $indfir_shown_ids,
	) );
	if ( ! $sains_query->have_posts() ) {
		$sains_query = new WP_Query( array(
			'cat'            => $sains_cat->term_id,
			'posts_per_page' => 4,
			'post_status'    => 'publish',
		) );
	}
	if ( $sains_query->have_posts() ) {
		$sains_posts = $sains_query->posts;
		foreach ( $sains_posts as $sp ) {
			$indfir_shown_ids[] = $sp->ID;
		}
	}
}

// 2. Query Rubrik 04 Olahraga
$olahraga_cat   = get_category_by_slug( 'olahraga' );
$olahraga_posts = array();
if ( $olahraga_cat ) {
	$olahraga_query = new WP_Query( array(
		'cat'            => $olahraga_cat->term_id,
		'posts_per_page' => 4,
		'post_status'    => 'publish',
		'post__not_in'   => $indfir_shown_ids,
	) );
	if ( ! $olahraga_query->have_posts() ) {
		$olahraga_query = new WP_Query( array(
			'cat'            => $olahraga_cat->term_id,
			'posts_per_page' => 4,
			'post_status'    => 'publish',
		) );
	}
	if ( $olahraga_query->have_posts() ) {
		$olahraga_posts = $olahraga_query->posts;
		foreach ( $olahraga_posts as $op ) {
			$indfir_shown_ids[] = $op->ID;
		}
	}
}

if ( empty( $sains_posts ) && empty( $olahraga_posts ) ) {
	return;
}
?>

<section class="if-home-desks if-wrap" aria-label="<?php esc_attr_e( 'Meja Redaksi Sains dan Olahraga', 'indfir-2026' ); ?>">
	<div class="if-desks-dual-grid">

		<!-- DESK 05: SAINS -->
		<?php if ( ! empty( $sains_posts ) ) :
			$s_lead        = $sains_posts[0];
			$s_side        = array_slice( $sains_posts, 1, 3 );
			$s_lead_kicker = indfir_get_post_kicker( $s_lead->ID );
			$s_url         = $sains_cat ? get_category_link( $sains_cat ) : home_url( '/category/sains/' );
		?>
			<div class="if-desk-col">
				<header class="if-desk-header">
					<div class="if-desk-header__main">
						<span class="if-mono if-desk-header__num">05</span>
						<h2 class="if-desk-header__title">
							<a href="<?php echo esc_url( $s_url ); ?>"><?php esc_html_e( 'Sains', 'indfir-2026' ); ?></a>
						</h2>
					</div>
					<div class="if-desk-header__subtopics">
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'antariksa', $s_url ) ); ?>"><?php esc_html_e( 'Antariksa', 'indfir-2026' ); ?></a>
						<span class="if-desk-header__sep">&middot;</span>
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'riset', $s_url ) ); ?>"><?php esc_html_e( 'Riset', 'indfir-2026' ); ?></a>
						<span class="if-desk-header__sep">&middot;</span>
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'lingkungan', $s_url ) ); ?>"><?php esc_html_e( 'Lingkungan', 'indfir-2026' ); ?></a>
					</div>
					<a href="<?php echo esc_url( $s_url ); ?>" class="if-desk-header__more">
						<?php esc_html_e( 'Semua Sains →', 'indfir-2026' ); ?>
					</a>
				</header>

				<!-- Lead Card -->
				<article class="if-desk-lead-card">
					<a href="<?php echo esc_url( get_permalink( $s_lead->ID ) ); ?>" class="if-desk-lead-card__thumb-wrap" tabindex="-1" aria-hidden="true">
						<?php if ( has_post_thumbnail( $s_lead->ID ) ) : ?>
							<?php echo get_the_post_thumbnail( $s_lead->ID, 'medium_large', array( 'loading' => 'lazy', 'class' => 'if-desk-lead-card__img' ) ); ?>
						<?php else : ?>
							<div class="if-thumb-placeholder"><?php esc_html_e( '[EKSPLORASI SAINS]', 'indfir-2026' ); ?></div>
						<?php endif; ?>
					</a>
					<div class="if-desk-lead-card__body">
						<?php if ( $s_lead_kicker ) : ?>
							<span class="if-mono if-desk-lead-card__kicker"><?php echo esc_html( $s_lead_kicker ); ?></span>
						<?php endif; ?>
						<h3 class="if-desk-lead-card__title">
							<a href="<?php echo esc_url( get_permalink( $s_lead->ID ) ); ?>">
								<?php echo esc_html( get_the_title( $s_lead->ID ) ); ?>
							</a>
						</h3>
						<p class="if-desk-lead-card__excerpt">
							<?php echo esc_html( wp_trim_words( get_the_excerpt( $s_lead->ID ), 20, '...' ) ); ?>
						</p>
						<div class="if-desk-lead-card__meta">
							<span class="if-mono if-desk-lead-card__date"><?php echo esc_html( indfir_human_time_id( get_the_time( 'U', $s_lead->ID ) ) ); ?></span>
							<span class="if-desk-lead-card__sep">&middot;</span>
							<span class="if-mono if-desk-lead-card__read"><?php echo esc_html( indfir_get_reading_time( $s_lead->ID ) ); ?></span>
						</div>
					</div>
				</article>

				<!-- Secondary Stories List with Compact Thumbs -->
				<div class="if-desk-stories-list">
					<?php foreach ( $s_side as $ss ) :
						$ss_kicker = indfir_get_post_kicker( $ss->ID );
					?>
						<article class="if-desk-story-row">
							<a href="<?php echo esc_url( get_permalink( $ss->ID ) ); ?>" class="if-desk-story-row__thumb" tabindex="-1" aria-hidden="true">
								<?php if ( has_post_thumbnail( $ss->ID ) ) : ?>
									<?php echo get_the_post_thumbnail( $ss->ID, 'thumbnail', array( 'loading' => 'lazy', 'class' => 'if-desk-story-row__img' ) ); ?>
								<?php else : ?>
									<div class="if-thumb-placeholder"><?php esc_html_e( '[SAINS]', 'indfir-2026' ); ?></div>
								<?php endif; ?>
							</a>
							<div class="if-desk-story-row__body">
								<div class="if-desk-story-row__meta">
									<?php if ( $ss_kicker ) : ?>
										<span class="if-mono if-desk-story-row__kicker"><?php echo esc_html( $ss_kicker ); ?></span>
										<span class="if-desk-story-row__sep">&middot;</span>
									<?php endif; ?>
									<span class="if-mono if-desk-story-row__date"><?php echo esc_html( indfir_human_time_id_short( get_the_time( 'U', $ss->ID ) ) ); ?></span>
								</div>
								<h4 class="if-desk-story-row__title">
									<a href="<?php echo esc_url( get_permalink( $ss->ID ) ); ?>">
										<?php echo esc_html( get_the_title( $ss->ID ) ); ?>
									</a>
								</h4>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<!-- DESK 04: OLAHRAGA -->
		<?php if ( ! empty( $olahraga_posts ) ) :
			$o_lead        = $olahraga_posts[0];
			$o_side        = array_slice( $olahraga_posts, 1, 3 );
			$o_lead_kicker = indfir_get_post_kicker( $o_lead->ID );
			$o_url         = $olahraga_cat ? get_category_link( $olahraga_cat ) : home_url( '/category/olahraga/' );
		?>
			<div class="if-desk-col">
				<header class="if-desk-header">
					<div class="if-desk-header__main">
						<span class="if-mono if-desk-header__num">04</span>
						<h2 class="if-desk-header__title">
							<a href="<?php echo esc_url( $o_url ); ?>"><?php esc_html_e( 'Olahraga', 'indfir-2026' ); ?></a>
						</h2>
					</div>
					<div class="if-desk-header__subtopics">
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'sepak-bola', $o_url ) ); ?>"><?php esc_html_e( 'Sepak Bola', 'indfir-2026' ); ?></a>
						<span class="if-desk-header__sep">&middot;</span>
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'bulu-tangkis', $o_url ) ); ?>"><?php esc_html_e( 'Bulu Tangkis', 'indfir-2026' ); ?></a>
						<span class="if-desk-header__sep">&middot;</span>
						<a href="<?php echo esc_url( add_query_arg( 'topik', 'f1', $o_url ) ); ?>"><?php esc_html_e( 'Balap', 'indfir-2026' ); ?></a>
					</div>
					<a href="<?php echo esc_url( $o_url ); ?>" class="if-desk-header__more">
						<?php esc_html_e( 'Semua Olahraga →', 'indfir-2026' ); ?>
					</a>
				</header>

				<!-- Lead Card -->
				<article class="if-desk-lead-card">
					<a href="<?php echo esc_url( get_permalink( $o_lead->ID ) ); ?>" class="if-desk-lead-card__thumb-wrap" tabindex="-1" aria-hidden="true">
						<?php if ( has_post_thumbnail( $o_lead->ID ) ) : ?>
							<?php echo get_the_post_thumbnail( $o_lead->ID, 'medium_large', array( 'loading' => 'lazy', 'class' => 'if-desk-lead-card__img' ) ); ?>
						<?php else : ?>
							<div class="if-thumb-placeholder"><?php esc_html_e( '[FOTO OLAHRAGA]', 'indfir-2026' ); ?></div>
						<?php endif; ?>
					</a>
					<div class="if-desk-lead-card__body">
						<?php if ( $o_lead_kicker ) : ?>
							<span class="if-mono if-desk-lead-card__kicker"><?php echo esc_html( $o_lead_kicker ); ?></span>
						<?php endif; ?>
						<h3 class="if-desk-lead-card__title">
							<a href="<?php echo esc_url( get_permalink( $o_lead->ID ) ); ?>">
								<?php echo esc_html( get_the_title( $o_lead->ID ) ); ?>
							</a>
						</h3>
						<p class="if-desk-lead-card__excerpt">
							<?php echo esc_html( wp_trim_words( get_the_excerpt( $o_lead->ID ), 20, '...' ) ); ?>
						</p>
						<div class="if-desk-lead-card__meta">
							<span class="if-mono if-desk-lead-card__date"><?php echo esc_html( indfir_human_time_id( get_the_time( 'U', $o_lead->ID ) ) ); ?></span>
							<span class="if-desk-lead-card__sep">&middot;</span>
							<span class="if-mono if-desk-lead-card__read"><?php echo esc_html( indfir_get_reading_time( $o_lead->ID ) ); ?></span>
						</div>
					</div>
				</article>

				<!-- Secondary Stories List with Compact Thumbs -->
				<div class="if-desk-stories-list">
					<?php foreach ( $o_side as $os ) :
						$os_kicker = indfir_get_post_kicker( $os->ID );
					?>
						<article class="if-desk-story-row">
							<a href="<?php echo esc_url( get_permalink( $os->ID ) ); ?>" class="if-desk-story-row__thumb" tabindex="-1" aria-hidden="true">
								<?php if ( has_post_thumbnail( $os->ID ) ) : ?>
									<?php echo get_the_post_thumbnail( $os->ID, 'thumbnail', array( 'loading' => 'lazy', 'class' => 'if-desk-story-row__img' ) ); ?>
								<?php else : ?>
									<div class="if-thumb-placeholder"><?php esc_html_e( '[SKOR]', 'indfir-2026' ); ?></div>
								<?php endif; ?>
							</a>
							<div class="if-desk-story-row__body">
								<div class="if-desk-story-row__meta">
									<?php if ( $os_kicker ) : ?>
										<span class="if-mono if-desk-story-row__kicker"><?php echo esc_html( $os_kicker ); ?></span>
										<span class="if-desk-story-row__sep">&middot;</span>
									<?php endif; ?>
									<span class="if-mono if-desk-story-row__date"><?php echo esc_html( indfir_human_time_id_short( get_the_time( 'U', $os->ID ) ) ); ?></span>
								</div>
								<h4 class="if-desk-story-row__title">
									<a href="<?php echo esc_url( get_permalink( $os->ID ) ); ?>">
										<?php echo esc_html( get_the_title( $os->ID ) ); ?>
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
