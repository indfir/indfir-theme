<?php
/**
 * Homepage v2 Section B12: Fitur & Alat Interaktif (8 cols) + Paling Dibaca 24 Jam (4 cols).
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

// 1. 4 Real Interactive Tools & Hubs on indfir.com (balanced 2x2 grid)
$interactive_tools = array(
	array(
		'label'  => 'SIMULASI 3D',
		'badge'  => 'INTERAKTIF',
		'title'  => 'Tata Surya 3D Interaktif',
		'desc'   => 'Eksplorasi orbit, skala, dan rotasi planet Tata Surya secara real-time langsung di browser.',
		'source' => 'MODUL · BELAJAR ASTRONOMI',
		'cta'    => 'Buka Simulasi 3D →',
		'link'   => home_url( '/belajar-astronomi/tata-surya/' ),
	),
	array(
		'label'  => 'PETA GLOBAL',
		'badge'  => 'OBSERVATORIUM',
		'title'  => 'Peta Teleskop Dunia',
		'desc'   => 'Telusuri lokasi observatorium darat dan teleskop antariksa terpenting di seluruh dunia.',
		'source' => 'MODUL · BELAJAR ASTRONOMI',
		'cta'    => 'Jelajahi Peta →',
		'link'   => home_url( '/belajar-astronomi/teleskop/' ),
	),
	array(
		'label'  => 'ALMANAK',
		'badge'  => '2026–2027',
		'title'  => 'Kalender Indonesia 2026 & 2027',
		'desc'   => 'Jadwal hari libur nasional, cuti bersama, fase bulan, dan agenda penting sepanjang tahun.',
		'source' => 'ALAT · KALENDER INDFIR',
		'cta'    => 'Buka Kalender →',
		'link'   => home_url( '/calendar/' ),
	),
	array(
		'label'  => 'DATA SAINS',
		'badge'  => 'STATISTIK',
		'title'  => 'Statistik Penemuan Kosmos',
		'desc'   => 'Ringkasan data eksoplanet, misi antariksa, dan rekam jejak eksplorasi alam semesta.',
		'source' => 'MODUL · BELAJAR ASTRONOMI',
		'cta'    => 'Lihat Statistik →',
		'link'   => home_url( '/belajar-astronomi/statistik/' ),
	),
);

// 2. Query Paling Dibaca (5 Posts)
$popular_query = new WP_Query( array(
	'posts_per_page'      => 5,
	'orderby'             => 'comment_count',
	'order'               => 'DESC',
	'post_status'         => 'publish',
	'no_found_rows'       => true,
	'ignore_sticky_posts' => true,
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

<section class="if-home-b12" aria-label="<?php esc_attr_e( 'Alat Interaktif dan Paling Dibaca', 'indfir-2026' ); ?>">
	<div class="if-wrap if-home-b12__grid">

		<!-- Left: Fitur & Alat Interaktif (8 Cols, 2x2 Grid) -->
		<div class="if-home-b12__fact-col">
			<div class="if-home-b12__fact-head">
				<div class="if-home-b12__fact-titles">
					<span class="if-mono if-home-b12__kicker"><?php esc_html_e( 'ALAT & HUB INTERAKTIF', 'indfir-2026' ); ?></span>
					<h2 class="if-home-b12__title"><?php esc_html_e( 'Jelajahi Data & Sains', 'indfir-2026' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/belajar-astronomi/' ) ); ?>" class="if-home-b12__fact-method">
					<?php esc_html_e( 'Semua modul interaktif →', 'indfir-2026' ); ?>
				</a>
			</div>

			<div class="if-fact-cards-grid">
				<?php foreach ( $interactive_tools as $tool ) : ?>
					<div class="if-fact-card">
						<div class="if-fact-card__top">
							<span class="if-mono if-fact-card__label"><?php echo esc_html( $tool['label'] ); ?></span>
							<span class="if-mono if-fact-card__verdict"><?php echo esc_html( $tool['badge'] ); ?></span>
						</div>
						<blockquote class="if-fact-card__quote" style="font-style:normal;">
							<?php echo esc_html( $tool['title'] ); ?>
						</blockquote>
						<p style="margin:0 0 12px;font-size:13.5px;line-height:1.5;color:var(--if-muted);">
							<?php echo esc_html( $tool['desc'] ); ?>
						</p>
						<span class="if-mono if-fact-card__source">
							<?php echo esc_html( $tool['source'] ); ?>
						</span>
						<a href="<?php echo esc_url( $tool['link'] ); ?>" class="if-fact-card__article-link">
							<?php echo esc_html( $tool['cta'] ); ?>
						</a>
					</div>
				<?php endforeach; ?>
			</div>

			<!-- Bottom Feature Bar -->
			<div class="if-fact-scale">
				<span class="if-mono if-fact-scale__lbl"><?php esc_html_e( 'FITUR:', 'indfir-2026' ); ?></span>
				<span class="if-mono if-fact-scale__item"><?php esc_html_e( '3D INTERAKTIF', 'indfir-2026' ); ?></span>
				<span class="if-mono if-fact-scale__item"><?php esc_html_e( 'PETA GLOBAL', 'indfir-2026' ); ?></span>
				<span class="if-mono if-fact-scale__item"><?php esc_html_e( 'ALMANAK 2026–2027', 'indfir-2026' ); ?></span>
				<span class="if-mono if-fact-scale__item"><?php esc_html_e( 'AKSES GRATIS', 'indfir-2026' ); ?></span>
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
