<?php
/**
 * Search Results Template.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;
$total_results = $wp_query->found_posts;
?>

<main id="if-content" class="if-search-results">
	<div class="if-wrap" style="padding-top: 48px; padding-bottom: 72px;">
		<?php indfir_breadcrumbs(); ?>
		<div class="if-section-header">
			<span class="if-mono if-cat-module__kicker"><?php esc_html_e( 'PENCARIAN', 'indfir-2026' ); ?></span>
			<h1 class="if-section-header__title" style="font-size: 44px; margin-top: 8px;">
				<?php printf( esc_html__( 'Hasil pencarian: “%s”', 'indfir-2026' ), esc_html( get_search_query() ) ); ?>
			</h1>
			<p class="if-mono" style="font-size: 11px; color: var(--if-muted); margin: 8px 0 24px;">
				<?php printf( esc_html__( '%d ARTIKEL DITEMUKAN', 'indfir-2026' ), (int) $total_results ); ?>
			</p>
			<div class="if-section-header__line" aria-hidden="true"></div>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="if-cat-archive__list">
				<?php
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
							<h2 class="if-archive-row__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<p class="if-archive-row__excerpt">
								<?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '...' ) ); ?>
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
				<?php endwhile; ?>
			</div>

			<div style="margin-top: 40px;">
				<?php
				the_posts_pagination( array(
					'prev_text' => __( '← Sebelumnya', 'indfir-2026' ),
					'next_text' => __( 'Berikutnya →', 'indfir-2026' ),
				) );
				?>
			</div>
		<?php else : ?>
			<div style="padding: 48px 0; max-width: 600px;">
				<p style="font-size: 18px; color: var(--if-body); line-height: 1.5; margin-bottom: 24px;">
					<?php esc_html_e( 'Tidak ada artikel yang cocok dengan kata kunci tersebut. Coba gunakan istilah pencarian yang lebih umum atau periksa ejaan.', 'indfir-2026' ); ?>
				</p>
				<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; gap: 8px;">
					<input type="search" name="s" placeholder="<?php esc_attr_e( 'Cari topik atau nama peristiwa...', 'indfir-2026' ); ?>" style="flex-grow: 1; height: 44px; padding: 0 16px; border: 1px solid var(--if-ink); background: var(--if-bg); color: var(--if-ink); font-family: var(--if-font-body); font-size: 15px;">
					<button type="submit" class="if-btn if-btn--ink"><?php esc_html_e( 'Cari', 'indfir-2026' ); ?></button>
				</form>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
