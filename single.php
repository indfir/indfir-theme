<?php
/**
 * Single post template for Indfir 2026.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$categories = get_the_category();
	$primary_cat = ! empty( $categories ) ? $categories[0] : null;
	$cat_slug    = $primary_cat ? $primary_cat->slug : 'berita';
	$rubrik_cfg  = indfir_get_rubrik_config();
	$rubrik_num  = isset( $rubrik_cfg[ $cat_slug ] ) ? $rubrik_cfg[ $cat_slug ]['number'] : '01';
	$cat_name    = $primary_cat ? wp_specialchars_decode( $primary_cat->name, ENT_QUOTES ) : 'Berita';

	$post_id       = get_the_ID();
	$reading_time  = indfir_get_reading_time( $post_id );
	$ai_assisted   = get_post_meta( $post_id, 'ai_assisted', true );
	$thumb_id      = get_post_thumbnail_id();
	$thumb_caption = $thumb_id ? wp_get_attachment_caption( $thumb_id ) : '';
	$thumb_credit  = get_post_meta( $thumb_id, '_media_credit', true );
	$excerpt       = has_excerpt() ? get_the_excerpt() : '';
	?>

	<main id="if-content" class="if-article">
		<div class="if-wrap if-crumbs-wrap">
			<?php indfir_breadcrumbs(); ?>
		</div>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'if-article__entry' ); ?>>

			<!-- 1. Article Header Block (Cols 3–10) -->
			<header class="if-article__header">
				<div class="if-wrap if-article__header-wrap">
					<div class="if-article__kicker-row">
						<span class="if-article__rubrik"><?php echo esc_html( $rubrik_num . ' ' . strtoupper( $cat_name ) ); ?></span>
						<span class="if-article__kicker-sep">/</span>
						<span class="if-article__kicker-type"><?php esc_html_e( 'ANALISIS & LAPORAN', 'indfir-2026' ); ?></span>
					</div>

					<h1 class="if-article__title"><?php the_title(); ?></h1>

					<?php if ( $excerpt ) : ?>
						<p class="if-article__deck"><?php echo esc_html( $excerpt ); ?></p>
					<?php endif; ?>

					<div class="if-article__author-row">
						<div class="if-article__author-meta">
							<div class="if-article__avatar">
								<?php echo get_avatar( get_the_author_meta( 'ID' ), 44 ); ?>
							</div>
							<div class="if-article__byline">
								<span class="if-article__author-name"><?php echo esc_html( get_the_author() ); ?></span>
								<div class="if-article__meta-line">
									<span><?php echo esc_html( strtoupper( $cat_name ) ); ?></span>
									<span class="if-article__meta-sep">&middot;</span>
									<span><?php echo esc_html( strtoupper( get_the_date( 'j M Y' ) ) ); ?></span>
									<span class="if-article__meta-sep">&middot;</span>
									<span class="if-article__meta-time"><?php echo esc_html( $reading_time ); ?></span>
								</div>
							</div>
						</div>

						<div class="if-article__actions">
							<button type="button" class="if-article-btn if-copy-link" data-url="<?php the_permalink(); ?>" aria-label="<?php esc_attr_e( 'Salin tautan artikel', 'indfir-2026' ); ?>" title="<?php esc_attr_e( 'Salin tautan', 'indfir-2026' ); ?>">
								<?php echo indfir_icon( 'copy' ); // phpcs:ignore ?>
								<span class="if-tooltip"><?php esc_html_e( 'Tautan disalin!', 'indfir-2026' ); ?></span>
							</button>

							<a href="https://api.whatsapp.com/send?text=<?php echo rawurlencode( get_the_title() . ' ' . get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" class="if-article-btn if-share-wa" aria-label="<?php esc_attr_e( 'Bagikan ke WhatsApp', 'indfir-2026' ); ?>" title="<?php esc_attr_e( 'WhatsApp', 'indfir-2026' ); ?>">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.87 9.87 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm5.8 14.14c-.24.68-1.42 1.31-1.96 1.36-.5.05-1.14.07-1.83-.11a16.6 16.6 0 0 1-1.66-.61c-2.92-1.26-4.83-4.2-4.98-4.4-.14-.2-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.27-.29.58-.37.78-.37h.56c.18 0 .42-.07.66.5.24.59.83 2.02.9 2.17.07.15.12.32.02.51-.29.59-.6.77-.31 1.26.44.75 1.06 1.55 1.83 2.24.98.87 1.81 1.14 2.07 1.27.26.13.41.11.56-.07.15-.18.65-.76.82-1.02.17-.26.34-.22.58-.13.24.09 1.53.72 1.79.85.26.13.44.2.5.31.07.11.07.63-.17 1.31z"/></svg>
							</a>

							<a href="https://t.me/share/url?url=<?php echo rawurlencode( get_permalink() ); ?>&text=<?php echo rawurlencode( get_the_title() ); ?>" target="_blank" rel="noopener noreferrer" class="if-article-btn if-share-tg" aria-label="<?php esc_attr_e( 'Bagikan ke Telegram', 'indfir-2026' ); ?>" title="<?php esc_attr_e( 'Telegram', 'indfir-2026' ); ?>">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.78 18.65l.28-4.23 7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42z"/></svg>
							</a>

							<a href="https://twitter.com/intent/tweet?text=<?php echo rawurlencode( get_the_title() ); ?>&url=<?php echo rawurlencode( get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" class="if-article-btn if-share-x" aria-label="<?php esc_attr_e( 'Bagikan ke X', 'indfir-2026' ); ?>" title="<?php esc_attr_e( 'X', 'indfir-2026' ); ?>">
								<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.24 2.25h3.31l-7.23 8.26 8.5 11.24h-6.65l-5.22-6.82-5.97 6.82H1.66l7.73-8.84L1.25 2.25h6.83l4.71 6.23 5.45-6.23zm-1.16 17.52h1.83L7.02 4.13H5.06l12.02 15.64z"/></svg>
							</a>
						</div>
					</div>

					<!-- Transparency Badge (B14) -->
					<div class="if-transparency-badge">
						<span class="if-transparency-badge__dot"></span>
						<span class="if-transparency-badge__text">
							<?php
							if ( $ai_assisted ) {
								esc_html_e( 'Dibantu AI, diperiksa dan disunting redaksi.', 'indfir-2026' );
							} else {
								esc_html_e( 'Ditulis sepenuhnya oleh redaksi indfir.com.', 'indfir-2026' );
							}
							?>
						</span>
						<span class="if-transparency-badge__sep">&middot;</span>
						<span class="if-transparency-badge__updated">
							<?php printf( esc_html__( 'Diperbarui %s', 'indfir-2026' ), esc_html( get_the_modified_date( 'j M Y, H:i' ) . ' WIB' ) ); ?>
						</span>
					</div>
				</div>
			</header>

			<!-- 2. Hero Image Block (Cols 2–11, 21:9) -->
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="if-article__hero">
					<div class="if-wrap if-article__hero-wrap">
						<div class="if-article__hero-media">
							<?php
							the_post_thumbnail(
								'indfir-article',
								array(
									'fetchpriority' => 'high',
									'loading'       => false,
									'decoding'      => 'sync',
								)
							);
							?>
						</div>
						<?php if ( $thumb_caption || $thumb_credit ) : ?>
							<figcaption class="if-article__hero-caption">
								<?php if ( $thumb_caption ) : ?>
									<span class="if-article__caption-text"><?php echo esc_html( $thumb_caption ); ?></span>
								<?php endif; ?>
								<?php if ( $thumb_credit ) : ?>
									<span class="if-article__caption-credit"><?php echo esc_html( '[Foto: ' . $thumb_credit . ']' ); ?></span>
								<?php endif; ?>
							</figcaption>
						<?php endif; ?>
					</div>
				</figure>
			<?php endif; ?>

			<!-- 3. Article Body Grid (12 Columns) -->
			<div class="if-wrap if-article__body-wrap">
				<div class="if-article__body-grid">

					<!-- Left Sticky Sidebar (Cols 1–2) -->
					<aside class="if-article__left-col" aria-label="<?php esc_attr_e( 'Navigasi Artikel', 'indfir-2026' ); ?>">
						<div class="if-article__sticky-box">
							<div class="if-article__toc" id="if-article-toc">
								<span class="if-article__sidebar-lbl"><?php esc_html_e( 'DI ARTIKEL INI', 'indfir-2026' ); ?></span>
								<nav class="if-article__toc-list" id="if-toc-list" aria-label="<?php esc_attr_e( 'Daftar Isi', 'indfir-2026' ); ?>">
									<!-- Populated by JS from H2 tags -->
								</nav>
							</div>

							<div class="if-article__font-ctrl">
								<span class="if-article__sidebar-lbl"><?php esc_html_e( 'UKURAN TEKS', 'indfir-2026' ); ?></span>
								<div class="if-article__font-btns" role="group" aria-label="<?php esc_attr_e( 'Ukuran font', 'indfir-2026' ); ?>">
									<button type="button" data-font-size="small" aria-label="<?php esc_attr_e( 'Ukuran teks kecil', 'indfir-2026' ); ?>" aria-pressed="false">A-</button>
									<button type="button" data-font-size="normal" aria-label="<?php esc_attr_e( 'Ukuran teks normal', 'indfir-2026' ); ?>" aria-pressed="true">A</button>
									<button type="button" data-font-size="large" aria-label="<?php esc_attr_e( 'Ukuran teks besar', 'indfir-2026' ); ?>" aria-pressed="false">A+</button>
								</div>
							</div>
						</div>
					</aside>

					<!-- Main Article Content (Cols 4–9) -->
					<div class="if-article__center-col">

						<?php
						$quick_summary = get_post_meta( $post_id, 'quick_summary', true );
						if ( $quick_summary ) :
							?>
							<div class="if-quick-summary">
								<span class="if-quick-summary__label"><?php esc_html_e( 'RINGKASAN CEPAT', 'indfir-2026' ); ?></span>
								<p class="if-quick-summary__text"><?php echo esc_html( $quick_summary ); ?></p>
							</div>
						<?php endif; ?>

						<div class="if-article-content">
							<?php the_content(); ?>
						</div>

						<!-- Tags Outlined Chips -->
						<?php
						$tags = get_the_tags();
						if ( ! empty( $tags ) ) :
							?>
							<div class="if-article__tags" aria-label="<?php esc_attr_e( 'Tag Artikel', 'indfir-2026' ); ?>">
								<span class="if-article__tags-lbl"><?php esc_html_e( 'TOPIK TERKAIT:', 'indfir-2026' ); ?></span>
								<?php foreach ( $tags as $t ) : ?>
									<a href="<?php echo esc_url( get_tag_link( $t->term_id ) ); ?>" class="if-tag-chip">#<?php echo esc_html( $t->name ); ?></a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<!-- Comments Section -->
						<?php
						if ( comments_open() || get_comments_number() ) :
							comments_template();
						endif;
						?>

					</div>

					<!-- Right Sticky Sidebar: Terkait (Cols 11–12) -->
					<aside class="if-article__right-col" aria-label="<?php esc_attr_e( 'Artikel Terkait', 'indfir-2026' ); ?>">
						<div class="if-article__sticky-box">
							<span class="if-article__sidebar-lbl"><?php esc_html_e( 'TERKAIT', 'indfir-2026' ); ?></span>
							<?php
							$related_query = new WP_Query(
								array(
									'post_type'           => 'post',
									'post_status'         => 'publish',
									'category_name'       => $cat_slug,
									'post__not_in'        => array( $post_id ),
									'posts_per_page'      => 3,
									'ignore_sticky_posts' => true,
								)
							);
							if ( $related_query->have_posts() ) :
								while ( $related_query->have_posts() ) :
									$related_query->the_post();
									?>
									<a href="<?php the_permalink(); ?>" class="if-related-card">
										<div class="if-related-card__thumb">
											<?php if ( has_post_thumbnail() ) : ?>
												<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
											<?php else : ?>
												<div class="if-placeholder">FOTO</div>
											<?php endif; ?>
										</div>
										<h4 class="if-related-card__title"><?php the_title(); ?></h4>
										<span class="if-related-card__date"><?php echo esc_html( strtoupper( get_the_date( 'j M Y' ) ) ); ?></span>
									</a>
									<?php
								endwhile;
								wp_reset_postdata();
							endif;
							?>
						</div>
					</aside>

				</div>
			</div>

			<!-- 4. "Baca berikutnya" Band (--if-bg-soft) -->
			<section class="if-next-band" aria-label="<?php esc_attr_e( 'Baca Berikutnya', 'indfir-2026' ); ?>">
				<div class="if-wrap">
					<div class="if-next-band__head">
						<h2 class="if-next-band__title"><?php esc_html_e( 'Baca berikutnya', 'indfir-2026' ); ?></h2>
						<div class="if-next-band__rule" aria-hidden="true"></div>
					</div>
					<div class="if-next-band__grid">
						<?php
						$next_query = new WP_Query(
							array(
								'post_type'           => 'post',
								'post_status'         => 'publish',
								'post__not_in'        => array( $post_id ),
								'posts_per_page'      => 3,
								'ignore_sticky_posts' => true,
							)
						);
						if ( $next_query->have_posts() ) :
							while ( $next_query->have_posts() ) :
								$next_query->the_post();
								$n_cats = get_the_category();
								$n_cat_name = ! empty( $n_cats ) ? wp_specialchars_decode( $n_cats[0]->name, ENT_QUOTES ) : 'Berita';
								?>
								<a href="<?php the_permalink(); ?>" class="if-next-card">
									<div class="if-next-card__thumb">
										<?php if ( has_post_thumbnail() ) : ?>
											<?php the_post_thumbnail( 'indfir-lead', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
										<?php else : ?>
											<div class="if-placeholder">FOTO</div>
										<?php endif; ?>
									</div>
									<span class="if-next-card__tag"><?php echo esc_html( strtoupper( $n_cat_name ) ); ?></span>
									<h3 class="if-next-card__title"><?php the_title(); ?></h3>
								</a>
								<?php
							endwhile;
							wp_reset_postdata();
						endif;
						?>
					</div>
				</div>
			</section>

		</article>
	</main>

	<?php
endwhile;

get_footer();
