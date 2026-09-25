<?php
/**
 * Homepage v2 Section B11: "Punya waktu berapa lama?" (Reading time tabs).
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

// Query recent posts to partition by reading time
$all_recent = get_posts( array(
	'numberposts' => 16,
	'post_status' => 'publish',
) );

$buckets = array(
	'short'  => array(), // <= 3 mins
	'medium' => array(), // 4 - 7 mins
	'long'   => array(), // >= 8 mins
);

foreach ( $all_recent as $p ) {
	$mins = get_post_meta( $p->ID, 'reading_time', true );
	if ( ! $mins ) {
		$words = str_word_count( wp_strip_all_tags( $p->post_content ) );
		$mins  = max( 1, (int) ceil( $words / 200 ) );
	} else {
		$mins = (int) $mins;
	}

	$item = array(
		'id'        => $p->ID,
		'title'     => get_the_title( $p->ID ),
		'link'      => get_permalink( $p->ID ),
		'time_str'  => $mins . ' MNT',
		'kicker'    => indfir_get_post_kicker( $p->ID ),
	);

	if ( $mins <= 3 && count( $buckets['short'] ) < 4 ) {
		$buckets['short'][] = $item;
	} elseif ( $mins >= 4 && $mins <= 7 && count( $buckets['medium'] ) < 4 ) {
		$buckets['medium'][] = $item;
	} elseif ( $mins >= 8 && count( $buckets['long'] ) < 4 ) {
		$buckets['long'][] = $item;
	}
}

// Fallback if any bucket is sparse: fill from other posts
foreach ( array( 'short', 'medium', 'long' ) as $key ) {
	if ( count( $buckets[ $key ] ) < 4 ) {
		foreach ( $all_recent as $p ) {
			if ( count( $buckets[ $key ] ) >= 4 ) {
				break;
			}
			$found = false;
			foreach ( $buckets[ $key ] as $existing ) {
				if ( $existing['id'] === $p->ID ) {
					$found = true;
					break;
				}
			}
			if ( ! $found ) {
				$mins = get_post_meta( $p->ID, 'reading_time', true );
				if ( ! $mins ) {
					$words = str_word_count( wp_strip_all_tags( $p->post_content ) );
					$mins  = max( 1, (int) ceil( $words / 200 ) );
				}
				$buckets[ $key ][] = array(
					'id'       => $p->ID,
					'title'    => get_the_title( $p->ID ),
					'link'     => get_permalink( $p->ID ),
					'time_str' => $mins . ' MNT',
					'kicker'   => indfir_get_post_kicker( $p->ID ),
				);
			}
		}
	}
}

if ( empty( $buckets['medium'] ) && empty( $buckets['short'] ) && empty( $buckets['long'] ) ) {
	return;
}
?>

<section class="if-home-b11" aria-label="<?php esc_attr_e( 'Sesuai Waktu Anda', 'indfir-2026' ); ?>">
	<div class="if-wrap">
		<div class="if-durasi-header">
			<div class="if-durasi-header__titles">
				<span class="if-mono if-durasi-kicker"><?php esc_html_e( 'SESUAI WAKTU ANDA', 'indfir-2026' ); ?></span>
				<h2 class="if-durasi-title"><?php esc_html_e( 'Punya waktu berapa lama?', 'indfir-2026' ); ?></h2>
			</div>

			<!-- Tabs -->
			<div class="if-durasi-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Pilih durasi baca', 'indfir-2026' ); ?>">
				<button type="button" role="tab" class="if-durasi-tab" aria-selected="false" data-duration="short">
					<?php esc_html_e( '≤ 3 menit', 'indfir-2026' ); ?>
				</button>
				<button type="button" role="tab" class="if-durasi-tab is-active" aria-selected="true" data-duration="medium">
					<?php esc_html_e( '5–7 menit', 'indfir-2026' ); ?>
				</button>
				<button type="button" role="tab" class="if-durasi-tab" aria-selected="false" data-duration="long">
					<?php esc_html_e( 'Bacaan panjang', 'indfir-2026' ); ?>
				</button>
			</div>
		</div>

		<!-- Grids for each duration -->
		<?php foreach ( array( 'short', 'medium', 'long' ) as $d_key ) :
			$is_default = ( 'medium' === $d_key );
		?>
			<div class="if-durasi-grid <?php echo $is_default ? 'is-active' : ''; ?>" data-duration-panel="<?php echo esc_attr( $d_key ); ?>" style="<?php echo $is_default ? '' : 'display: none;'; ?>">
				<?php foreach ( $buckets[ $d_key ] as $item ) : ?>
					<a href="<?php echo esc_url( $item['link'] ); ?>" class="if-durasi-card">
						<span class="if-mono if-durasi-card__meta">
							<?php echo esc_html( ( $item['kicker'] ? $item['kicker'] . ' · ' : '' ) . $item['time_str'] ); ?>
						</span>
						<h3 class="if-durasi-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>

	</div>
</section>
