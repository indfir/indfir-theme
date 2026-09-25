<?php
/**
 * Front Page Template for Indfir 2026.
 * Editorial Homepage v2 with Sections B1–B15.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $indfir_shown_ids;
$indfir_shown_ids = array();

$paged = max( 1, (int) get_query_var( 'page' ), (int) get_query_var( 'paged' ) );
$is_first_page = ( 1 === $paged );
?>

<main id="if-content" class="if-home-v2">

	<?php if ( $is_first_page ) : ?>

		<!-- B6. Lead (8 cols) + 5 Hal Hari Ini (4 cols) -->
		<?php get_template_part( 'template-parts/home/b6-lead' ); ?>

		<!-- B7. Cerita Berlanjut (Timeline Tracker) -->
		<?php get_template_part( 'template-parts/home/b7-cerita' ); ?>

		<!-- B8. Sorotan Redaksi (4 Highlights) -->
		<?php get_template_part( 'template-parts/home/b8-sorotan' ); ?>

		<!-- Editorial Desks: 01 Berita & 02 Teknologi -->
		<?php get_template_part( 'template-parts/home/desk-berita-teknologi' ); ?>

		<!-- Editorial Desk: 03 Ekonomi (Financial & Market Desk) -->
		<?php get_template_part( 'template-parts/home/desk-ekonomi' ); ?>

		<!-- B9. Pasar, Jadwal & Data Widget -->
		<?php get_template_part( 'template-parts/home/b9-widgets' ); ?>

		<!-- B10. Editorial Desk: 06 Data & AI (Signature Navy Band) -->
		<?php get_template_part( 'template-parts/home/b10-desk-data-ai' ); ?>

		<!-- Editorial Desks: 05 Sains & 04 Olahraga -->
		<?php get_template_part( 'template-parts/home/desk-sains-olahraga' ); ?>

		<!-- Editorial Desk: 07 Gaya Hidup & Pop Culture -->
		<?php get_template_part( 'template-parts/home/desk-gaya-hidup' ); ?>

		<!-- B11. Filter Durasi Baca -->
		<?php get_template_part( 'template-parts/home/b11-durasi-baca' ); ?>

		<!-- B12. Cek Fakta & Populer 24 Jam -->
		<?php get_template_part( 'template-parts/home/b12-cek-fakta' ); ?>

		<!-- B13. Kuis Mingguan + Ikuti Indfir -->
		<?php get_template_part( 'template-parts/home/b13-kuis-ikuti' ); ?>

		<!-- B14. Transparansi & Pedoman AI -->
		<?php get_template_part( 'template-parts/home/b14-transparansi' ); ?>

	<?php endif; ?>

	<!-- Latest Posts Archive Loop (Pagination on Page 2+) -->
	<section class="if-home-archive if-wrap">
		<?php if ( ! $is_first_page ) : ?>
			<div class="if-section-header">
				<h2 class="if-section-header__title"><?php printf( esc_html__( 'Arsip Berita — Halaman %d', 'indfir-2026' ), (int) $paged ); ?></h2>
				<div class="if-section-header__line" aria-hidden="true"></div>
			</div>
			<?php
			global $wp_query;
			if ( have_posts() ) :
				echo '<div class="if-cat-archive__list">';
				while ( have_posts() ) :
					the_post();
					$p_id = get_the_ID();
					$kicker = indfir_get_post_kicker( $p_id );
					?>
					<article class="if-archive-row">
						<div class="if-archive-row__date">
							<span><?php echo esc_html( strtoupper( wp_date( 'j M Y', get_the_time( 'U' ) ) ) ); ?></span>
							<span class="if-archive-row__time"><?php echo esc_html( indfir_human_time_id_short( get_the_time( 'U' ) ) ); ?></span>
						</div>
						<div class="if-archive-row__body">
							<?php if ( $kicker ) : ?>
								<span class="if-archive-row__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h3 class="if-archive-row__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<p class="if-archive-row__excerpt">
								<?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '...' ) ); ?>
							</p>
						</div>
						<a href="<?php the_permalink(); ?>" class="if-archive-row__thumb" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<div class="if-thumb-placeholder"><?php esc_html_e( '[FOTO]', 'indfir-2026' ); ?></div>
							<?php endif; ?>
						</a>
					</article>
					<?php
				endwhile;
				echo '</div>';

				the_posts_pagination( array(
					'prev_text' => __( '← Sebelumnya', 'indfir-2026' ),
					'next_text' => __( 'Berikutnya →', 'indfir-2026' ),
				) );
			endif;
			?>
		<?php endif; ?>
	</section>

</main>

<?php
get_footer();
