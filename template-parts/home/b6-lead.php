<?php
/**
 * Homepage v2 Section B6: Lead (8 cols) + "5 hal hari ini" (4 cols).
 * Editorial Broadsheet Front Page with Full Light & Dark Theme Support.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

global $indfir_shown_ids;
if ( ! is_array( $indfir_shown_ids ) ) {
	$indfir_shown_ids = array();
}

// 1. Query Lead Article (Sticky or Latest)
$lead_query = new WP_Query( array(
	'posts_per_page'      => 1,
	'post_status'         => 'publish',
	'ignore_sticky_posts' => false,
	'post__not_in'        => $indfir_shown_ids,
) );

if ( ! $lead_query->have_posts() ) {
	$lead_query = new WP_Query( array(
		'posts_per_page' => 1,
		'post_status'    => 'publish',
	) );
}

if ( ! $lead_query->have_posts() ) {
	return; // No posts at all
}

$lead_post = null;
while ( $lead_query->have_posts() ) {
	$lead_query->the_post();
	$lead_id = get_the_ID();
	$indfir_shown_ids[] = $lead_id;
	$lead_post = array(
		'id'        => $lead_id,
		'title'     => get_the_title(),
		'link'      => get_permalink(),
		'excerpt'   => get_the_excerpt(),
		'date'      => strtoupper( wp_date( 'j M Y', get_the_time( 'U' ) ) ),
		'read_time' => indfir_get_reading_time( $lead_id ),
		'kicker'    => indfir_get_post_kicker( $lead_id ),
		'thumb_id'  => get_post_thumbnail_id(),
	);
}
wp_reset_postdata();

// 2. Query 4 Sub-Lead articles for "LAPORAN TERPILIH" (2x2 grid to eliminate empty space)
$sub_lead_query = new WP_Query( array(
	'posts_per_page'      => 4,
	'post_status'         => 'publish',
	'ignore_sticky_posts' => true,
	'post__not_in'        => $indfir_shown_ids,
) );

if ( $sub_lead_query->post_count < 4 ) {
	$sub_lead_query = new WP_Query( array(
		'posts_per_page'      => 4,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'post__not_in'        => array( $lead_post['id'] ),
	) );
}

$sub_lead_posts = array();
while ( $sub_lead_query->have_posts() ) {
	$sub_lead_query->the_post();
	$sid = get_the_ID();
	$indfir_shown_ids[] = $sid;
	$sub_lead_posts[] = array(
		'id'        => $sid,
		'title'     => get_the_title(),
		'link'      => get_permalink(),
		'excerpt'   => get_the_excerpt(),
		'date'      => indfir_human_time_id( get_the_time( 'U' ) ),
		'read_time' => indfir_get_reading_time( $sid ),
		'kicker'    => indfir_get_post_kicker( $sid ),
		'thumb_id'  => get_post_thumbnail_id(),
	);
}
wp_reset_postdata();

// 3. Data for "5 hal hari ini"
$daily_brief = get_option( 'if_daily_brief' );
$brief_data  = is_string( $daily_brief ) ? json_decode( $daily_brief, true ) : $daily_brief;

$brief_items = array();
$brief_audio = '';
if ( ! empty( $brief_data ) && ! empty( $brief_data['items'] ) ) {
	$brief_items = array_slice( $brief_data['items'], 0, 5 );
	if ( ! empty( $brief_data['audio_url'] ) ) {
		$brief_audio = $brief_data['audio_url'];
	}
} else {
	// Graceful fallback from latest posts
	$fallback_query = new WP_Query( array(
		'posts_per_page' => 5,
		'post_status'    => 'publish',
		'post__not_in'   => $indfir_shown_ids,
	) );
	while ( $fallback_query->have_posts() ) {
		$fallback_query->the_post();
		$fb_id = get_the_ID();
		$cats  = get_the_category();
		$cat_name = ! empty( $cats ) ? $cats[0]->name : 'BERITA';
		$cat_slug = ! empty( $cats ) ? $cats[0]->slug : 'berita';
		$rubrik_cfg = indfir_get_rubrik_config();
		$num = isset( $rubrik_cfg[ $cat_slug ]['number'] ) ? $rubrik_cfg[ $cat_slug ]['number'] : '01';

		$brief_items[] = array(
			'title'    => get_the_title(),
			'summary'  => wp_trim_words( get_the_excerpt(), 14, '...' ),
			'category' => $num . ' ' . strtoupper( $cat_name ),
			'link'     => get_permalink(),
		);
	}
	wp_reset_postdata();
}
?>

<section class="if-home-b6" aria-label="<?php esc_attr_e( 'Berita Utama dan Ringkasan Hari Ini', 'indfir-2026' ); ?>">
	<div class="if-wrap if-home-b6__grid">

		<!-- Lead Section (8 Columns) -->
		<article class="if-home-lead">
			<div class="if-home-lead__header">
				<span class="if-mono if-home-lead__kicker"><?php echo esc_html( $lead_post['kicker'] ); ?></span>
				<h1 class="if-home-lead__title">
					<a href="<?php echo esc_url( $lead_post['link'] ); ?>">
						<?php echo esc_html( $lead_post['title'] ); ?>
					</a>
				</h1>
			</div>

			<div class="if-home-lead__split">
				<!-- Photo (5 Cols) -->
				<div class="if-home-lead__media">
					<a href="<?php echo esc_url( $lead_post['link'] ); ?>" class="if-home-lead__img-wrap" tabindex="-1" aria-hidden="true">
						<?php if ( $lead_post['thumb_id'] ) : ?>
							<?php
							echo wp_get_attachment_image(
								$lead_post['thumb_id'],
								'medium_large',
								false,
								array(
									'class'         => 'if-home-lead__img',
									'fetchpriority' => 'high',
									'loading'       => false,
									'decoding'      => 'sync',
									'sizes'         => '(max-width: 768px) calc(100vw - 32px), (max-width: 1024px) 66vw, 640px',
								)
							);
							?>
						<?php else : ?>
							<div class="if-thumb-placeholder"><?php esc_html_e( '[FOTO UTAMA]', 'indfir-2026' ); ?></div>
						<?php endif; ?>
					</a>
				</div>

				<!-- Lead Context & Excerpt (3 Cols) -->
				<div class="if-home-lead__meta-col">
					<p class="if-home-lead__excerpt">
						<?php echo esc_html( wp_trim_words( $lead_post['excerpt'], 36, '...' ) ); ?>
					</p>
					<div class="if-home-lead__info-bar">
						<span class="if-mono if-home-lead__info"><?php echo esc_html( $lead_post['date'] ); ?></span>
						<span class="if-home-lead__info-sep">&middot;</span>
						<span class="if-mono if-home-lead__info"><?php echo esc_html( $lead_post['read_time'] ); ?></span>
					</div>
					<a href="<?php echo esc_url( $lead_post['link'] ); ?>" class="if-home-lead__read-link">
						<?php esc_html_e( 'Baca Selengkapnya →', 'indfir-2026' ); ?>
					</a>
				</div>
			</div>

			<!-- Sub-Lead: 4 Laporan Terpilih Meja Redaksi (2x2 Grid) -->
			<?php if ( ! empty( $sub_lead_posts ) ) : ?>
				<div class="if-home-lead__sub-strip">
					<div class="if-home-lead__sub-header">
						<span class="if-mono if-home-lead__sub-tag"><?php esc_html_e( 'LAPORAN TERPILIH MEJA REDAKSI', 'indfir-2026' ); ?></span>
						<span class="if-home-lead__sub-rule" aria-hidden="true"></span>
					</div>
					<div class="if-home-lead__sub-grid">
						<?php foreach ( $sub_lead_posts as $sub ) : ?>
							<a href="<?php echo esc_url( $sub['link'] ); ?>" class="if-home-subcard">
								<div class="if-home-subcard__thumb">
									<?php if ( $sub['thumb_id'] ) : ?>
										<?php
										echo wp_get_attachment_image(
											$sub['thumb_id'],
											'medium',
											false,
											array(
												'class'    => 'if-home-subcard__img',
												'loading'  => 'lazy',
												'decoding' => 'async',
											)
										);
										?>
									<?php else : ?>
										<div class="if-thumb-placeholder if-thumb-placeholder--sm"><?php esc_html_e( '[FOTO]', 'indfir-2026' ); ?></div>
									<?php endif; ?>
								</div>
								<div class="if-home-subcard__body">
									<span class="if-mono if-home-subcard__kicker"><?php echo esc_html( $sub['kicker'] ); ?></span>
									<h4 class="if-home-subcard__title"><?php echo esc_html( $sub['title'] ); ?></h4>
									<?php if ( ! empty( $sub['excerpt'] ) ) : ?>
										<p class="if-home-subcard__excerpt"><?php echo esc_html( wp_trim_words( $sub['excerpt'], 14, '...' ) ); ?></p>
									<?php endif; ?>
									<span class="if-mono if-home-subcard__meta"><?php echo esc_html( $sub['date'] . ' · ' . $sub['read_time'] ); ?></span>
								</div>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</article>

		<!-- 5 Hal Hari Ini (4 Columns, Editorial Card) -->
		<aside class="if-home-brief" aria-label="<?php esc_attr_e( '5 Hal Hari Ini', 'indfir-2026' ); ?>">
			<div class="if-home-brief__header">
				<div class="if-home-brief__title-wrap">
					<span class="if-mono if-home-brief__tag">
						<?php echo esc_html( 'RINGKASAN PAGI · ' . strtoupper( wp_date( 'j M' ) ) ); ?>
					</span>
					<h2 class="if-home-brief__heading"><?php esc_html_e( '5 hal hari ini', 'indfir-2026' ); ?></h2>
				</div>

				<?php if ( ! empty( $brief_audio ) ) : ?>
					<button type="button" class="if-home-brief__audio-btn" data-audio-src="<?php echo esc_url( $brief_audio ); ?>" aria-label="<?php esc_attr_e( 'Dengarkan ringkasan, 3 menit', 'indfir-2026' ); ?>">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 4v16l13-8z"/></svg>
						<span><?php esc_html_e( 'Dengar', 'indfir-2026' ); ?></span>
					</button>
				<?php endif; ?>
			</div>

			<div class="if-home-brief__list">
				<?php
				$b_idx = 1;
				foreach ( $brief_items as $b_item ) :
					$b_title = ! empty( $b_item['title'] ) ? $b_item['title'] : '';
					// Sanitize unintentional duplicated prefix words (e.g. "Kabar ResmiKabar Resmi!")
					$b_title = preg_replace( '/^([A-Za-z0-9\s]{3,20})\1/iu', '$1', $b_title );
					$b_desc  = ! empty( $b_item['summary'] ) ? $b_item['summary'] : '';
					$b_rubrik = ! empty( $b_item['category'] ) ? strtoupper( $b_item['category'] ) : 'BERITA';
					$b_url   = ! empty( $b_item['link'] ) ? $b_item['link'] : ( ! empty( $b_item['post_id'] ) ? get_permalink( $b_item['post_id'] ) : '#' );
					?>
					<a href="<?php echo esc_url( $b_url ); ?>" class="if-home-brief__item">
						<span class="if-home-brief__num"><?php echo esc_html( $b_idx ); ?></span>
						<span class="if-home-brief__content">
							<span class="if-home-brief__item-title"><?php echo esc_html( $b_title ); ?></span>
							<span class="if-home-brief__item-desc"><?php echo esc_html( $b_desc ); ?></span>
							<span class="if-mono if-home-brief__item-rubrik"><?php echo esc_html( $b_rubrik ); ?></span>
						</span>
					</a>
				<?php
					$b_idx++;
				endforeach;
				?>
			</div>

			<a href="#if-newsletter" class="if-home-brief__newsletter-link">
				<span><?php esc_html_e( 'Kirim ke email saya tiap pagi', 'indfir-2026' ); ?></span>
				<span aria-hidden="true">&rarr;</span>
			</a>
		</aside>

	</div>
</section>
