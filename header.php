<?php
/**
 * Site Header for Indfir 2026.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script>
	(function(){
		try {
			var s = localStorage.getItem('indfir_theme');
			var p = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
			if (s === 'dark' || (!s && p)) {
				document.documentElement.setAttribute('data-theme', 'dark');
				document.documentElement.classList.add('dark-mode');
			}
		} catch (e) {}
	})();
	</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ( is_singular( 'post' ) ) : ?>
	<div class="if-read-progress" id="if-read-progress" aria-hidden="true">
		<div class="if-read-progress__bar" id="if-read-progress-bar"></div>
	</div>
<?php endif; ?>

<a class="skip-link screen-reader-text" href="#if-content"><?php esc_html_e( 'Lompat ke konten', 'indfir-2026' ); ?></a>

<!-- 1. Utility Bar + Mini Market -->
<div class="if-utilbar">
	<div class="if-wrap if-utilbar__wrap">
		<div class="if-utilbar__left">
			<span class="if-utilbar__date"><?php echo esc_html( indfir_date_id() ); ?></span>
			<?php
			$market = indfir_get_market_data();
			if ( ! empty( $market['items'] ) ) :
				?>
				<span class="if-utilbar__sep" aria-hidden="true"></span>
				<div class="if-mini-market" aria-label="<?php esc_attr_e( 'Ringkasan Pasar', 'indfir-2026' ); ?>">
					<?php foreach ( array_slice( $market['items'], 0, 3 ) as $m_item ) : ?>
						<span class="if-mini-market__item">
							<span class="if-mini-market__sym"><?php echo esc_html( $m_item['symbol'] ); ?></span>
							<span class="if-mini-market__val"><?php echo esc_html( $m_item['value'] ); ?></span>
							<span class="if-mini-market__chg <?php echo $m_item['up'] ? 'is-up' : 'is-down'; ?>"><?php echo esc_html( $m_item['change'] ); ?></span>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="if-utilbar__right">
			<nav class="if-utilbar__links" aria-label="<?php esc_attr_e( 'Menu Tambahan', 'indfir-2026' ); ?>">
				<a href="<?php echo esc_url( home_url( '/tentang/' ) ); ?>"><?php esc_html_e( 'Tentang', 'indfir-2026' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Kontak', 'indfir-2026' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/pedoman-media-siber/' ) ); ?>"><?php esc_html_e( 'Pedoman Media Siber', 'indfir-2026' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/kebijakan-privasi/' ) ); ?>"><?php esc_html_e( 'Kebijakan Privasi', 'indfir-2026' ); ?></a>
			</nav>
			<span class="if-utilbar__sep" aria-hidden="true"></span>
			<span class="if-utilbar__lang">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="is-active">ID</a>
				<a href="<?php echo esc_url( home_url( '/en/' ) ); ?>">EN</a>
			</span>
			<button type="button" class="if-theme-toggle" id="if-theme-toggle" aria-label="<?php esc_attr_e( 'Ganti tema gelap/terang', 'indfir-2026' ); ?>" title="<?php esc_attr_e( 'Ganti tema gelap/terang', 'indfir-2026' ); ?>">
				<span class="if-theme-toggle__icon if-theme-toggle__icon--moon"><?php echo indfir_icon( 'moon' ); // phpcs:ignore ?></span>
				<span class="if-theme-toggle__icon if-theme-toggle__icon--sun"><?php echo indfir_icon( 'sun' ); // phpcs:ignore ?></span>
			</button>
		</div>
	</div>
</div>

<?php if ( is_front_page() || is_home() ) : ?>
	<!-- Full Editorial Masthead (Homepage) -->
	<header class="if-masthead">
		<div class="if-wrap if-masthead__wrap">
			<div class="if-masthead__row">
				<div class="if-masthead__brand">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="if-wordmark" aria-label="indfir.com beranda">
							indfir<span class="if-wordmark__tld">.com</span>
						</a>
					<?php endif; ?>
				</div>
				<div class="if-masthead__meta">
					<p class="if-masthead__tagline">Elevating your future — berita, sains, dan data dalam satu meja.</p>
					<form class="if-masthead__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label for="if-masthead-q" class="if-masthead__search-lbl"><?php esc_html_e( 'CARI', 'indfir-2026' ); ?></label>
						<input id="if-masthead-q" type="search" name="s" placeholder="<?php esc_attr_e( 'Topik, tokoh, atau kata kunci (⌘K)', 'indfir-2026' ); ?>" value="<?php echo get_search_query(); ?>" autocomplete="off" />
						<button type="submit" class="if-masthead__search-btn" aria-label="<?php esc_attr_e( 'Cari', 'indfir-2026' ); ?>">
							<?php echo indfir_icon( 'search' ); // phpcs:ignore ?>
						</button>
					</form>
				</div>
			</div>
			<div class="if-masthead__rule-thick" aria-hidden="true"></div>
			<div class="if-masthead__rule-thin" aria-hidden="true"></div>
		</div>

		<!-- Mobile Header Bar (<= 768px) -->
		<div class="if-mobile-bar">
			<div class="if-wrap if-mobile-bar__wrap">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="if-mobile-wordmark" aria-label="indfir.com beranda">
					indfir<span class="if-mobile-wordmark__tld">.com</span>
				</a>
				<div class="if-mobile-bar__actions">
					<button type="button" class="if-search-toggle" id="if-search-toggle" aria-controls="if-mobile-searchbar" aria-expanded="false" aria-label="<?php esc_attr_e( 'Cari', 'indfir-2026' ); ?>">
						<?php echo indfir_icon( 'search' ); // phpcs:ignore ?>
					</button>
					<button type="button" class="if-nav-toggle" id="if-nav-toggle" aria-controls="if-section-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Buka menu', 'indfir-2026' ); ?>">
						<?php echo indfir_icon( 'menu' ); // phpcs:ignore ?>
					</button>
				</div>
			</div>
			<div class="if-mobile-searchbar" id="if-mobile-searchbar">
				<div class="if-wrap">
					<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="if-mobile-searchform">
						<input type="search" name="s" placeholder="<?php esc_attr_e( 'Cari berita, topik...', 'indfir-2026' ); ?>" value="<?php echo get_search_query(); ?>" />
						<button type="submit" aria-label="<?php esc_attr_e( 'Cari', 'indfir-2026' ); ?>"><?php echo indfir_icon( 'search' ); // phpcs:ignore ?></button>
					</form>
				</div>
			</div>
			<div class="if-mobile-date">
				<div class="if-wrap">
					<?php echo esc_html( indfir_date_id() ); ?>
				</div>
			</div>
		</div>

		<!-- Section Index Nav (00-07) -->
		<nav class="if-section-nav" id="if-section-nav" aria-label="<?php esc_attr_e( 'Rubrik', 'indfir-2026' ); ?>">
			<div class="if-wrap if-section-nav__wrap">
				<?php
				$rubrik_map = indfir_get_rubrik_map();
				foreach ( $rubrik_map as $r ) :
					$is_active = ( '00' === $r['num'] && ( is_front_page() || is_home() ) );
					?>
					<a href="<?php echo esc_url( $r['url'] ); ?>" class="if-section-nav__item <?php echo $is_active ? 'is-active' : ''; ?>">
						<span class="if-section-nav__num"><?php echo esc_html( $r['num'] ); ?></span>
						<span class="if-section-nav__name"><?php echo esc_html( $r['name'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</nav>

		<!-- Topik Hangat Strip (B3) -->
		<?php
		$hot_tags = get_transient( 'indfir_hot_tags' );
		if ( false === $hot_tags ) {
			$hot_tags = get_tags(
				array(
					'orderby' => 'count',
					'order'   => 'DESC',
					'number'  => 6,
				)
			);
			set_transient( 'indfir_hot_tags', $hot_tags, HOUR_IN_SECONDS );
		}
		if ( ! empty( $hot_tags ) ) :
			?>
			<div class="if-hot-topics">
				<div class="if-wrap if-hot-topics__wrap">
					<span class="if-hot-topics__label"><?php esc_html_e( 'TOPIK HANGAT', 'indfir-2026' ); ?></span>
					<div class="if-hot-topics__list">
						<?php foreach ( $hot_tags as $t ) : ?>
							<a href="<?php echo esc_url( get_tag_link( $t->term_id ) ); ?>" class="if-hot-topics__tag">#<?php echo esc_html( $t->name ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<!-- Lanjutkan Membaca Bar (B4 - Client enhanced) -->
		<div class="if-continue-reading" id="if-continue-reading" style="display:none;" aria-label="<?php esc_attr_e( 'Lanjutkan Membaca', 'indfir-2026' ); ?>">
			<div class="if-wrap if-continue-reading__wrap">
				<span class="if-continue-reading__kicker"><?php esc_html_e( 'LANJUTKAN MEMBACA', 'indfir-2026' ); ?></span>
				<span class="if-continue-reading__title"></span>
				<span class="if-continue-reading__pct"></span>
				<a href="#" class="if-continue-reading__link"><?php esc_html_e( 'Buka kembali →', 'indfir-2026' ); ?></a>
				<button type="button" class="if-continue-reading__close" aria-label="<?php esc_attr_e( 'Tutup pemberitahuan', 'indfir-2026' ); ?>"><?php echo indfir_icon( 'close' ); // phpcs:ignore ?></button>
			</div>
		</div>

		<!-- Static Terkini Bar (B5) -->
		<?php
		$ticker_query = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 4,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $ticker_query->have_posts() ) :
			$t_items = array();
			while ( $ticker_query->have_posts() ) :
				$ticker_query->the_post();
				$cats = get_the_category();
				$c_name = ! empty( $cats ) ? wp_specialchars_decode( $cats[0]->name, ENT_QUOTES ) : 'Berita';
				$t_items[] = array(
					'url'        => get_permalink(),
					'title'      => get_the_title(),
					'time'       => indfir_human_time_id( get_the_time( 'U' ) ),
					'time_short' => indfir_human_time_id_short( get_the_time( 'U' ) ),
					'cat'        => strtoupper( $c_name ),
				);
			endwhile;
			wp_reset_postdata();
			?>
			<section class="if-terkini" aria-label="<?php esc_attr_e( 'Berita Terkini', 'indfir-2026' ); ?>">
				<div class="if-wrap if-terkini__wrap">
					<div class="if-terkini__badge">
						<span class="if-terkini__dot"></span>
						<span class="if-terkini__label"><?php esc_html_e( 'TERKINI', 'indfir-2026' ); ?></span>
					</div>
					<div class="if-terkini__grid">
						<?php foreach ( $t_items as $item ) : ?>
							<a class="if-terkini__item" href="<?php echo esc_url( $item['url'] ); ?>">
								<span class="if-terkini__meta">
									<span class="if-terkini__time"><?php echo esc_html( $item['time'] ); ?></span>
									<span class="if-terkini__time-short"><?php echo esc_html( $item['time_short'] ); ?></span>
									<span class="if-terkini__sep">&middot;</span>
									<span class="if-terkini__cat"><?php echo esc_html( $item['cat'] ); ?></span>
								</span>
								<span class="if-terkini__title"><?php echo esc_html( $item['title'] ); ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</header>

<?php else : ?>
	<!-- Compact Sticky Header for Article & Category Pages -->
	<header class="if-compact-header">
		<div class="if-wrap if-compact-header__wrap">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="if-compact-wordmark" aria-label="indfir.com beranda">
				indfir<span class="if-wordmark__tld">.com</span>
			</a>
			<nav class="if-compact-nav" aria-label="<?php esc_attr_e( 'Rubrik', 'indfir-2026' ); ?>">
				<?php
				$compact_map = indfir_get_rubrik_map();
				foreach ( $compact_map as $r ) :
					if ( '00' === $r['num'] ) continue;
					$is_act = is_category( $r['slug'] ) || ( is_singular( 'post' ) && in_category( $r['slug'] ) );
					?>
					<a href="<?php echo esc_url( $r['url'] ); ?>" class="<?php echo $is_act ? 'is-active' : ''; ?>">
						<?php echo esc_html( $r['name'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
			<div class="if-compact-header__actions">
				<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="if-compact-search">
					<input type="search" name="s" placeholder="<?php esc_attr_e( 'Cari... (⌘K)', 'indfir-2026' ); ?>" value="<?php echo get_search_query(); ?>" aria-label="<?php esc_attr_e( 'Cari', 'indfir-2026' ); ?>" />
				</form>
				<button type="button" class="if-theme-toggle" id="if-compact-theme-toggle" aria-label="<?php esc_attr_e( 'Ganti tema gelap/terang', 'indfir-2026' ); ?>" title="<?php esc_attr_e( 'Ganti tema gelap/terang', 'indfir-2026' ); ?>">
					<span class="if-theme-toggle__icon if-theme-toggle__icon--moon"><?php echo indfir_icon( 'moon' ); // phpcs:ignore ?></span>
					<span class="if-theme-toggle__icon if-theme-toggle__icon--sun"><?php echo indfir_icon( 'sun' ); // phpcs:ignore ?></span>
				</button>
			</div>
		</div>
	</header>
<?php endif; ?>
