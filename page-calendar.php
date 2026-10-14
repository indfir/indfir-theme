<?php
/**
 * Almanak: kalender 2026–2027 dengan hari libur nasional (SKB 3 Menteri),
 * fase bulan, dan fenomena langit yang teramati dari Indonesia.
 *
 * Two views share the same data: "ringkas" (12 months on one screen) and
 * "rinci" (one month per section with notes). Both are rendered server-side;
 * theme.js toggles between them and remembers the choice.
 *
 * Loaded automatically for the page with slug "calendar".
 *
 * @package Indfir
 */

defined( 'ABSPATH' ) || exit;

require_once get_template_directory() . '/inc/almanac-data.php';
require_once get_template_directory() . '/inc/almanac-moon.php';

$alm_years    = array( 2026, 2027 );
$alm_holidays = indfir_almanac_holidays();
$alm_moon     = indfir_almanac_moon();
$alm_sky      = indfir_almanac_sky();
$alm_skb      = indfir_almanac_skb();

$alm_months     = array( 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember' );
$alm_months_abr = array( 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des' );
$alm_days       = array( 'Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab' );
$alm_days_1     = array( 'M', 'S', 'S', 'R', 'K', 'J', 'S' );
$alm_moon_label = array(
	'new'  => 'Bulan baru',
	'fq'   => 'Kuartal pertama',
	'full' => 'Purnama',
	'lq'   => 'Kuartal akhir',
);
$alm_moon_short = array(
	'new'  => 'Bulan baru',
	'fq'   => 'Kuartal I',
	'full' => 'Purnama',
	'lq'   => 'Kuartal akhir',
);
$alm_phase_k = array( 'new' => 0, 'fq' => .5, 'full' => 1, 'lq' => .5 );
$alm_kind_label = array(
	'gerhana'   => 'Gerhana',
	'meteor'    => 'Hujan meteor',
	'planet'    => 'Planet',
	'bulan'     => 'Bulan',
	'konjungsi' => 'Konjungsi Bulan',
	'okultasi'  => 'Okultasi',
	'musim'     => 'Musim',
);

// Index sky events by date and by month.
$alm_sky_by_day   = array();
$alm_sky_by_month = array();
usort( $alm_sky, function ( $a, $b ) { return strcmp( $a[0], $b[0] ); } );
foreach ( $alm_sky as $ev ) {
	$alm_sky_by_day[ $ev[0] ][]                   = $ev;
	$alm_sky_by_month[ substr( $ev[0], 0, 7 ) ][] = $ev;
}

$alm_today   = wp_date( 'Y-m-d' );
$alm_cur_yr  = (int) substr( $alm_today, 0, 4 );
$alm_default = in_array( $alm_cur_yr, $alm_years, true ) ? $alm_cur_yr : $alm_years[0];

/**
 * Everything one month needs, computed once and rendered twice.
 */
function indfir_alm_month( $year, $m, $holidays, $moon, $sky_by_month ) {
	$ym        = sprintf( '%04d-%02d', $year, $m );
	$first_ts  = gmmktime( 12, 0, 0, $m, 1, $year );
	$days_in   = (int) gmdate( 't', $first_ts );
	$start_dow = (int) gmdate( 'w', $first_ts ); // 0 = Minggu.
	$cells     = array_fill( 0, $start_dow, null );
	for ( $d = 1; $d <= $days_in; $d++ ) {
		$cells[] = $d;
	}
	while ( count( $cells ) % 7 ) {
		$cells[] = null;
	}
	$m_hol = array();
	foreach ( $holidays as $date => $h ) {
		if ( 0 === strpos( $date, $ym ) ) {
			$m_hol[ $date ] = $h;
		}
	}
	$m_moon = array();
	foreach ( $moon as $date => $ph ) {
		if ( 0 === strpos( $date, $ym ) ) {
			$m_moon[ $date ] = $ph;
		}
	}
	$n_libur = count( array_filter( $m_hol, function ( $h ) { return 'libur' === $h[0]; } ) );
	$weeks   = array_chunk( $cells, 7 );
	// Compact cards always draw six rows so the lists below them line up across a row.
	$weeks6 = $weeks;
	while ( count( $weeks6 ) < 6 ) {
		$weeks6[] = array_fill( 0, 7, null );
	}
	return array(
		'ym'      => $ym,
		'weeks'   => $weeks,
		'weeks6'  => $weeks6,
		'hol'     => $m_hol,
		'moon'    => $m_moon,
		'sky'     => isset( $sky_by_month[ $ym ] ) ? $sky_by_month[ $ym ] : array(),
		'n_libur' => $n_libur,
		'n_cuti'  => count( $m_hol ) - $n_libur,
	);
}

/**
 * Cell classes + tooltip for a date, shared by both grids.
 */
function indfir_alm_cell( $date, $dow, $holidays, $moon, $sky_by_day, $moon_label, $today ) {
	$cls   = array();
	$title = array();
	if ( 0 === $dow ) {
		$cls[] = 'is-sun';
	}
	if ( isset( $holidays[ $date ] ) ) {
		$cls[]   = 'is-' . $holidays[ $date ][0];
		$title[] = $holidays[ $date ][1];
	}
	if ( isset( $sky_by_day[ $date ] ) ) {
		$cls[] = 'has-sky';
		foreach ( $sky_by_day[ $date ] as $ev ) {
			$title[] = $ev[2];
		}
	}
	if ( isset( $moon[ $date ] ) ) {
		$title[] = $moon_label[ $moon[ $date ][0] ] . ' ' . $moon[ $date ][1] . ' WIB';
	}
	if ( $date === $today ) {
		$cls[] = 'is-today';
	}
	return array( implode( ' ', $cls ), implode( ' — ', $title ) );
}

$alm_data = array();
foreach ( $alm_years as $year ) {
	for ( $m = 1; $m <= 12; $m++ ) {
		$alm_data[ $year ][ $m ] = indfir_alm_month( $year, $m, $alm_holidays, $alm_moon, $alm_sky_by_month );
	}
}

get_header();
?>

<main id="if-content" class="if-main alm alm--ringkas">
	<?php /* Wajah Bulan dipakai ulang oleh setiap gambar fase (inc/almanac-moon.php). */ ?>
	<svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute" aria-hidden="true">
	  <defs>
	    <radialGradient id="alm-luna-g" cx="38%" cy="34%" r="72%">
	      <stop offset="0" stop-color="#f4f2ea"/>
	      <stop offset=".55" stop-color="#dcd9cf"/>
	      <stop offset="1" stop-color="#a9a69c"/>
	    </radialGradient>
	    <clipPath id="alm-luna-clip"><circle cx="20" cy="20" r="19"/></clipPath>
	    <symbol id="alm-luna-face" viewBox="0 0 40 40">
	      <circle cx="20" cy="20" r="19" fill="url(#alm-luna-g)"/>
	      <g clip-path="url(#alm-luna-clip)" fill="#8f8d85" opacity=".6">
	        <!-- Oceanus Procellarum (W) -->
	        <path d="M5.5 13.5c-2 4-2.6 9.4-.3 13.3 1.6 2.7 4.4 3.4 6.6 1.6 2.5-2.1 2.2-6.3 1.6-9.6-.5-3-2-6.2-4.4-7.2-1.5-.6-2.8.3-3.5 1.9z"/>
	        <!-- Mare Imbrium (NW) -->
	        <ellipse cx="13.6" cy="11.8" rx="5" ry="4.2" transform="rotate(-12 13.6 11.8)"/>
	        <!-- Serenitatis (N centre) -->
	        <ellipse cx="22.3" cy="11.3" rx="3.6" ry="3.1"/>
	        <!-- Tranquillitatis (E centre) -->
	        <path d="M24.2 14.4c2.6-.9 6.1-.3 7.2 2 1 2.1-.6 4.6-3 5.3-2.6.8-5.7-.2-6.4-2.4-.6-2 .3-4.2 2.2-4.9z"/>
	        <!-- Crisium (far E) -->
	        <ellipse cx="33.2" cy="13.6" rx="2.4" ry="1.9" transform="rotate(-20 33.2 13.6)"/>
	        <!-- Fecunditatis (SE) -->
	        <ellipse cx="29.6" cy="22.6" rx="2.6" ry="3.2" transform="rotate(20 29.6 22.6)"/>
	        <!-- Nectaris -->
	        <circle cx="26.2" cy="23.6" r="1.6"/>
	        <!-- Nubium / Humorum (SW) -->
	        <ellipse cx="13.2" cy="24.4" rx="3.6" ry="2.6" transform="rotate(15 13.2 24.4)"/>
	        <ellipse cx="8.6" cy="27.2" rx="2" ry="1.7"/>
	        <!-- Frigoris (far N) -->
	        <path d="M11 6.2c4-1.6 9.6-1.8 14.6-.4 1.4.4 1.5 1.5.2 1.9-4.8 1.1-10 1-14.8.1-1.2-.3-1.2-1.2 0-1.6z"/>
	      </g>
	      <!-- Tycho and rays (S) -->
	      <g clip-path="url(#alm-luna-clip)" fill="#fbfaf5" opacity=".7">
	        <circle cx="19" cy="31.6" r="1.25"/>
	        <path d="M19 31.6L14 25.4M19 31.6l6.8-5.2M19 31.6l-8.4 1.6M19 31.6l9.2 2.4" stroke="#fbfaf5" stroke-width=".5" opacity=".45" fill="none"/>
	      </g>
	      <!-- Copernicus, Kepler -->
	      <g fill="#f8f7f1" opacity=".8"><circle cx="15.2" cy="17.4" r=".9"/><circle cx="9.4" cy="18.6" r=".6"/><circle cx="27.4" cy="30" r=".55"/></g>
	      <!-- limb shading -->
	      <circle cx="20" cy="20" r="19" fill="none" stroke="#6f6d66" stroke-opacity=".35" stroke-width=".6"/>
	    </symbol>
	  </defs>
	</svg>
	<div class="if-wrap">

		<header class="alm-head">
			<?php
			if ( function_exists( 'indfir_breadcrumbs' ) && get_theme_mod( 'indfir_show_crumbs', true ) ) {
				indfir_breadcrumbs();
			}
			?>
			<p class="alm-head__kicker">
				<a href="<?php echo esc_url( home_url( '/belajar-astronomi/' ) ); ?>" style="color:var(--if-accent);text-decoration:none;font-weight:700;display:inline-flex;align-items:center;gap:4px;">
					<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72 1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
					Belajar Astronomi
				</a>
				<span style="opacity:.4;margin:0 6px;">·</span>
				Almanak Indfir
			</p>
			<h1 class="alm-head__title">Kalender <span>2026</span> &amp; <span>2027</span></h1>
			<p class="alm-head__dek">Hari libur nasional dan cuti bersama menurut SKB 3 Menteri, fase Bulan dalam Waktu Indonesia Barat, serta gerhana, okultasi, planet, dan hujan meteor yang benar-benar bisa disaksikan dari langit Indonesia.</p>

			<div class="alm-bar">
				<nav class="alm-years" aria-label="Pilih tahun">
					<?php foreach ( $alm_years as $y ) : ?>
						<a href="#tahun-<?php echo (int) $y; ?>" class="alm-years__tab<?php echo $y === $alm_default ? ' is-active' : ''; ?>" data-year="<?php echo (int) $y; ?>">
							<span class="alm-years__num"><?php echo (int) $y; ?></span>
							<span class="alm-years__meta"><?php echo (int) $alm_skb[ $y ]['libur']; ?> libur · <?php echo (int) $alm_skb[ $y ]['cuti']; ?> cuti bersama</span>
						</a>
					<?php endforeach; ?>
				</nav>

				<div class="alm-view" role="group" aria-label="Tampilan">
					<button type="button" class="alm-view__btn is-active" data-view="ringkas" aria-pressed="true">
						<svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true"><path fill="currentColor" d="M1 1h6v6H1zM9 1h6v6H9zM1 9h6v6H1zM9 9h6v6H9z"/></svg>
						Ringkas
					</button>
					<button type="button" class="alm-view__btn" data-view="rinci" aria-pressed="false">
						<svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true"><path fill="currentColor" d="M1 1h14v3H1zM1 6h14v1.5H1zM1 9.5h10V11H1zM1 13h14v1.5H1z"/></svg>
						Rinci
					</button>
				</div>
			</div>

			<ul class="alm-legend" aria-label="Keterangan">
				<li><i class="alm-key alm-key--libur"></i>Libur nasional</li>
				<li><i class="alm-key alm-key--cuti"></i>Cuti bersama</li>
				<li><i class="alm-key alm-key--sky"></i>Fenomena langit</li>
				<li><i class="alm-moon alm-moon--new"></i>Bulan baru</li>
				<li><i class="alm-moon alm-moon--fq"></i>Kuartal I</li>
				<li><i class="alm-moon alm-moon--full"></i>Purnama</li>
				<li><i class="alm-moon alm-moon--lq"></i>Kuartal akhir</li>
			</ul>
		</header>

		<?php foreach ( $alm_years as $year ) : ?>
			<section class="alm-year<?php echo $year === $alm_default ? ' is-active' : ''; ?>" id="tahun-<?php echo (int) $year; ?>" data-year="<?php echo (int) $year; ?>">

				<div class="alm-skb">
					<p><strong>Dasar hukum <?php echo (int) $year; ?>.</strong> <?php echo esc_html( $alm_skb[ $year ]['nomor'] ); ?>, <?php echo esc_html( $alm_skb[ $year ]['tanggal'] ); ?>. <a href="<?php echo esc_url( $alm_skb[ $year ]['url'] ); ?>" target="_blank" rel="noopener">Rilis Sekretariat Negara ↗</a></p>
				</div>

				<?php /* ---------- Ringkas: 12 bulan sekali pandang ---------- */ ?>
				<p class="alm-compact__hint">Ketuk nama bulan untuk melihat rinciannya.</p>
				<div class="alm-compact">
					<?php foreach ( $alm_data[ $year ] as $m => $md ) : ?>
						<?php
						$slug = strtolower( $alm_months[ $m - 1 ] ) . '-' . $year;
						// Card list: holidays plus headline sky events. The many Moon–planet
						// pairings collapse into one "+N konjungsi" line that opens the month.
						$rows   = array();
						$n_konj = 0;
						foreach ( $md['hol'] as $date => $h ) {
							$rows[] = array( $date, $h[0], $h[1] );
						}
						foreach ( $md['sky'] as $ev ) {
							if ( 'konjungsi' === $ev[1] ) {
								$n_konj++;
								continue;
							}
							$rows[] = array( $ev[0], $ev[1], $ev[2] );
						}
						usort( $rows, function ( $a, $b ) { return strcmp( $a[0], $b[0] ); } );
						?>
						<article class="alm-mini" id="ringkas-<?php echo esc_attr( $slug ); ?>">
							<header class="alm-mini__head">
								<h2 class="alm-mini__name"><a href="#<?php echo esc_attr( $slug ); ?>" class="alm-goto" data-month="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $alm_months[ $m - 1 ] ); ?></a></h2>
								<span class="alm-mini__count">
									<?php
									if ( $md['n_libur'] || $md['n_cuti'] ) {
										$bits = array();
										if ( $md['n_libur'] ) { $bits[] = $md['n_libur'] . ' libur'; }
										if ( $md['n_cuti'] )  { $bits[] = $md['n_cuti'] . ' cuti'; }
										echo esc_html( implode( ' · ', $bits ) );
									} else {
										echo '&mdash;';
									}
									?>
								</span>
							</header>

							<table class="alm-minigrid">
								<thead>
									<tr>
										<?php foreach ( $alm_days_1 as $i => $dn ) : ?>
											<th scope="col"<?php echo 0 === $i ? ' class="is-sun"' : ''; ?> title="<?php echo esc_attr( $alm_days[ $i ] ); ?>"><?php echo esc_html( $dn ); ?></th>
										<?php endforeach; ?>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $md['weeks6'] as $week ) : ?>
										<tr>
											<?php foreach ( $week as $i => $d ) : ?>
												<?php
												if ( null === $d ) {
													echo '<td class="is-empty"></td>';
													continue;
												}
												$date = sprintf( '%s-%02d', $md['ym'], $d );
												list( $cls, $tip ) = indfir_alm_cell( $date, $i, $alm_holidays, $alm_moon, $alm_sky_by_day, $alm_moon_label, $alm_today );
												?>
												<td class="<?php echo esc_attr( $cls ); ?>"<?php echo $tip ? ' title="' . esc_attr( $tip ) . '"' : ''; ?>>
													<span class="alm-minigrid__num"><?php echo (int) $d; ?></span>
													<?php if ( isset( $alm_moon[ $date ] ) ) : ?>
														<?php echo indfir_moon_svg( $alm_phase_k[ $alm_moon[ $date ][0] ], 'lq' !== $alm_moon[ $date ][0], 'alm-luna--dot' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
													<?php endif; ?>
												</td>
											<?php endforeach; ?>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>

							<?php if ( $rows || $n_konj ) : ?>
								<ul class="alm-mini__list">
									<?php foreach ( $rows as $r ) : ?>
										<li class="is-<?php echo esc_attr( $r[1] ); ?>">
											<span class="alm-mini__date"><?php echo (int) substr( $r[0], 8, 2 ); ?></span>
											<span class="alm-mini__text"><?php echo esc_html( $r[2] ); ?></span>
										</li>
									<?php endforeach; ?>
									<?php if ( $n_konj ) : ?>
										<li class="is-more">
											<span class="alm-mini__date">+<?php echo (int) $n_konj; ?></span>
											<a href="#<?php echo esc_attr( $slug ); ?>" class="alm-goto alm-mini__text" data-month="<?php echo esc_attr( $slug ); ?>">konjungsi Bulan–planet/bintang &rarr;</a>
										</li>
									<?php endif; ?>
								</ul>
							<?php endif; ?>

							<footer class="alm-mini__moon" aria-label="Fase Bulan">
								<?php foreach ( $md['moon'] as $date => $ph ) : ?>
									<span title="<?php echo esc_attr( $alm_moon_label[ $ph[0] ] . ' ' . $ph[1] . ' WIB' ); ?>"><?php echo indfir_moon_svg( $alm_phase_k[ $ph[0] ], 'lq' !== $ph[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo (int) substr( $date, 8, 2 ); ?></span>
								<?php endforeach; ?>
							</footer>
						</article>
					<?php endforeach; ?>
				</div>

				<?php /* ---------- Rinci: satu bulan per bagian ---------- */ ?>
				<div class="alm-detail">
					<?php foreach ( $alm_data[ $year ] as $m => $md ) : ?>
						<article class="alm-month" id="<?php echo esc_attr( strtolower( $alm_months[ $m - 1 ] ) . '-' . $year ); ?>">
							<header class="alm-month__head">
								<h2 class="alm-month__name"><?php echo esc_html( $alm_months[ $m - 1 ] ); ?></h2>
								<span class="alm-month__year"><?php echo (int) $year; ?></span>
								<span class="alm-month__count">
									<?php
									$bits = array();
									if ( $md['n_libur'] ) { $bits[] = $md['n_libur'] . ' libur'; }
									if ( $md['n_cuti'] )  { $bits[] = $md['n_cuti'] . ' cuti bersama'; }
									if ( $md['sky'] )     { $bits[] = count( $md['sky'] ) . ' fenomena langit'; }
									echo $bits ? esc_html( implode( ' · ', $bits ) ) : 'Tidak ada libur nasional';
									?>
								</span>
							</header>

							<div class="alm-month__body">
								<table class="alm-grid">
									<thead>
										<tr>
											<?php foreach ( $alm_days as $i => $dn ) : ?>
												<th scope="col"<?php echo 0 === $i ? ' class="is-sun"' : ''; ?>><?php echo esc_html( $dn ); ?></th>
											<?php endforeach; ?>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $md['weeks'] as $week ) : ?>
											<tr>
												<?php foreach ( $week as $i => $d ) : ?>
													<?php
													if ( null === $d ) {
														echo '<td class="is-empty"></td>';
														continue;
													}
													$date = sprintf( '%s-%02d', $md['ym'], $d );
													list( $cls, $tip ) = indfir_alm_cell( $date, $i, $alm_holidays, $alm_moon, $alm_sky_by_day, $alm_moon_label, $alm_today );
													// Moon as seen in the evening (19.00 WIB).
													$luna  = indfir_moon_illumination( strtotime( $date . ' 12:00:00 UTC' ) );
													$key   = isset( $alm_moon[ $date ] ) ? $alm_moon[ $date ] : null;
													// One line under the Moon: holiday beats sky event beats phase time.
													$tag   = '';
													$tag_c = '';
													if ( isset( $alm_holidays[ $date ] ) ) {
														$tag   = $alm_holidays[ $date ][1];
														$tag_c = $alm_holidays[ $date ][0];
													} elseif ( isset( $alm_sky_by_day[ $date ] ) ) {
														// "Konjungsi Bulan–Jupiter (4,0°)" → "Bulan–Jupiter (4,0°)": the cell is narrow.
														$tag   = preg_replace( '/^Konjungsi /u', '', $alm_sky_by_day[ $date ][0][2] );
														$tag_c = 'sky';
													} elseif ( $key ) {
														$tag   = $key[1] . ' WIB';
														$tag_c = 'time';
													}
													?>
													<td class="<?php echo esc_attr( $cls ); ?>"<?php echo $tip ? ' title="' . esc_attr( $tip ) . '"' : ''; ?>>
														<div class="alm-cell">
															<div class="alm-cell__top">
																<span class="alm-grid__num"><?php echo (int) $d; ?></span>
																<?php if ( $key ) : ?>
																	<span class="alm-cell__phase is-key"><?php echo esc_html( $alm_moon_short[ $key[0] ] ); ?></span>
																<?php else : ?>
																	<span class="alm-cell__phase"><?php echo (int) round( $luna['k'] * 100 ); ?>%</span>
																<?php endif; ?>
															</div>
															<?php echo indfir_moon_svg( $luna['k'], $luna['waxing'], $key ? 'is-key' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
															<?php if ( $tag ) : ?>
																<span class="alm-cell__tag alm-cell__tag--<?php echo esc_attr( $tag_c ); ?>"><?php echo esc_html( $tag ); ?></span>
															<?php endif; ?>
														</div>
													</td>
												<?php endforeach; ?>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>

								<aside class="alm-month__aside">
									<div class="alm-notes">
										<?php if ( $md['hol'] ) : ?>
											<div class="alm-notes__block alm-notes__block--hol">
												<h3 class="alm-notes__h">Libur &amp; cuti bersama</h3>
												<ul class="alm-list">
													<?php foreach ( $md['hol'] as $date => $h ) : ?>
														<li class="alm-list__item is-<?php echo esc_attr( $h[0] ); ?>">
															<span class="alm-list__date"><?php echo esc_html( $alm_days[ (int) gmdate( 'w', strtotime( $date . ' 12:00:00 UTC' ) ) ] . ' ' . (int) substr( $date, 8, 2 ) ); ?></span>
															<span class="alm-list__text"><?php echo esc_html( $h[1] ); ?></span>
														</li>
													<?php endforeach; ?>
												</ul>
											</div>
										<?php endif; ?>

										<div class="alm-notes__block alm-notes__block--moon">
											<h3 class="alm-notes__h">Fase Bulan <small>WIB</small></h3>
											<ul class="alm-phases">
												<?php foreach ( $md['moon'] as $date => $ph ) : ?>
													<li>
														<?php echo indfir_moon_svg( $alm_phase_k[ $ph[0] ], 'lq' !== $ph[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
														<span class="alm-phases__name"><?php echo esc_html( $alm_moon_label[ $ph[0] ] ); ?></span>
														<span class="alm-phases__when"><?php echo esc_html( $alm_days[ (int) gmdate( 'w', strtotime( $date . ' 12:00:00 UTC' ) ) ] ); ?> <?php echo (int) substr( $date, 8, 2 ); ?> · <?php echo esc_html( $ph[1] ); ?></span>
													</li>
												<?php endforeach; ?>
											</ul>
										</div>

										<?php if ( $md['sky'] ) : ?>
											<div class="alm-notes__block alm-notes__block--sky">
												<h3 class="alm-notes__h">Langit <small><?php echo count( $md['sky'] ); ?> peristiwa</small></h3>
												<ul class="alm-sky">
													<?php foreach ( $md['sky'] as $ev ) : ?>
														<li class="alm-sky__item alm-sky__item--<?php echo esc_attr( $ev[1] ); ?>">
															<button type="button" class="alm-sky__btn" aria-expanded="false">
																<span class="alm-sky__date"><?php echo (int) substr( $ev[0], 8, 2 ); ?></span>
																<span class="alm-sky__body">
																	<span class="alm-sky__kind"><?php echo esc_html( $alm_kind_label[ $ev[1] ] ); ?></span>
																	<strong class="alm-sky__title"><?php echo esc_html( $ev[2] ); ?></strong>
																	<span class="alm-sky__note"><?php echo esc_html( $ev[3] ); ?></span>
																</span>
															</button>
														</li>
													<?php endforeach; ?>
												</ul>
											</div>
										<?php endif; ?>
									</div>
								</aside>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endforeach; ?>

		<footer class="alm-foot">
			<h2 class="alm-foot__h">Catatan &amp; sumber</h2>
			<ul>
				<li>Hari libur dan cuti bersama mengikuti Surat Keputusan Bersama Menteri Agama, Menteri Ketenagakerjaan, dan Menteri PANRB untuk masing-masing tahun. Tanggal 1 Ramadan, Idulfitri, dan Iduladha secara resmi tetap ditetapkan lewat sidang isbat Kementerian Agama; SKB memakai perhitungan hisab.</li>
				<li>Cuti bersama bagi pegawai swasta bersifat fakultatif, dirundingkan antara pengusaha dan pekerja; bagi ASN mengurangi hak cuti tahunan.</li>
				<li>Waktu fase Bulan adalah waktu geosentris yang dikonversi ke WIB (UTC+7). Untuk WITA tambah 1 jam, WIT tambah 2 jam. Simbol fase mengikuti konvensi almanak; dari Indonesia yang dekat khatulistiwa, Bulan sabit tampak "rebah".</li>
				<li>Laju hujan meteor adalah angka ZHR untuk kondisi ideal, radian di zenit, langit gelap tanpa Bulan. Dari kota besar Indonesia dengan polusi cahaya, ekspektasi realistis 10–30% dari angka itu.</li>
				<li>Jarak sudut Bulan–planet dan waktu okultasi dihitung toposentris (dari permukaan Bumi) untuk kota yang disebut; kota lain bisa berbeda beberapa menit. Okultasi = planet/bintang tertutup piringan Bulan; hanya terlihat dari wilayah tertentu.</li>
				<li>Gerhana yang tidak teramati dari Indonesia tetap dicantumkan agar tidak keliru mengharapkannya. Rujukan waktu gerhana: BMKG dan BRIN.</li>
			</ul>
		</footer>

	</div>
</main>

<?php
get_footer();
