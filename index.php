<?php
/**
 * Main Index Template (WordPress Fallback).
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="if-content" class="if-archive-page">
	<div class="if-wrap" style="padding-top: 48px; padding-bottom: 72px;">
		<?php indfir_breadcrumbs(); ?>
		<div class="if-section-header">
			<h1 class="if-section-header__title"><?php esc_html_e( 'Arsip Berita', 'indfir-2026' ); ?></h1>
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
			<p style="font-size: 18px; color: var(--if-muted); padding: 48px 0;">
				<?php esc_html_e( 'Belum ada artikel yang dipublikasikan.', 'indfir-2026' ); ?>
			</p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
