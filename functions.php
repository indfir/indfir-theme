<?php
/**
 * Indfir 2026 Theme Functions.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

define( 'INDFIR_VERSION', '2.2.3' );
define( 'INDFIR_DIR', get_template_directory() );
define( 'INDFIR_URI', get_template_directory_uri() );

/**
 * 1. Category & Rubrik Configuration (01 - 07)
 */
function indfir_get_rubrik_config() {
	return array(
		'berita' => array(
			'number'      => '01',
			'name'        => 'Berita',
			'description' => 'Laporan investigasi, kebijakan publik, dan kabar terkini dari meja redaksi.',
			'subtopics'   => array( 'nasional', 'internasional', 'investigasi', 'hukum', 'politik' ),
			'dark_hero'   => false,
		),
		'teknologi' => array(
			'number'      => '02',
			'name'        => 'Teknologi',
			'description' => 'Kecerdasan buatan, gawai mutakhir, ekosistem startup, dan analisis mendalam industri teknologi.',
			'subtopics'   => array( 'gawai', 'software', 'startup', 'keamanan', 'panduan' ),
			'dark_hero'   => false,
		),
		'ekonomi' => array(
			'number'      => '03',
			'name'        => 'Ekonomi',
			'description' => 'Makroekonomi, pasar modal, kripto, perbankan, dan strategi finansial masa depan.',
			'subtopics'   => array( 'makro', 'pasar-modal', 'trading-kripto', 'keuangan-pribadi', 'bisnis' ),
			'dark_hero'   => false,
		),
		'olahraga' => array(
			'number'      => '04',
			'name'        => 'Olahraga',
			'description' => 'Sepak bola, bulu tangkis, motorsport, dan liputan ajang olahraga dunia.',
			'subtopics'   => array( 'sepak-bola', 'bulu-tangkis', 'f1', 'motogp', 'basket' ),
			'dark_hero'   => false,
		),
		'sains' => array(
			'number'      => '05',
			'name'        => 'Sains',
			'description' => 'Eksplorasi antariksa, fisika terapan, perubahan iklim, biologi, dan riset masa depan.',
			'subtopics'   => array( 'antariksa', 'lingkungan', 'fisika', 'kesehatan', 'arkeologi' ),
			'dark_hero'   => false,
		),
		'data-ai' => array(
			'number'      => '06',
			'name'        => 'Data & AI',
			'description' => 'Riset, industri, dan tutorial untuk orang yang bekerja dengan data dan model cerdas setiap hari.',
			'subtopics'   => array( 'keamanan-ai', 'riset', 'tutorial', 'model', 'data-science' ),
			'dark_hero'   => true, // signature navy hero
		),
		'gaya-hidup' => array(
			'number'      => '07',
			'name'        => 'Gaya Hidup',
			'description' => 'Budaya, seni, film, buku, kuliner, dan panduan hidup urban yang berkesadaran.',
			'subtopics'   => array( 'film', 'musik', 'buku', 'kuliner', 'wisata' ),
			'dark_hero'   => false,
		),
	);
}

/**
 * 00-07 Nav map for headers and footers.
 */
function indfir_get_rubrik_map() {
	$config = indfir_get_rubrik_config();
	$map = array(
		array(
			'num'  => '00',
			'name' => 'Beranda',
			'slug' => 'beranda',
			'url'  => home_url( '/' ),
		),
	);

	foreach ( $config as $slug => $data ) {
		$cat = get_category_by_slug( $slug );
		$map[] = array(
			'num'  => $data['number'],
			'name' => $data['name'],
			'slug' => $slug,
			'id'   => $cat ? $cat->term_id : 0,
			'url'  => $cat ? get_category_link( $cat->term_id ) : home_url( '/category/' . $slug . '/' ),
		);
	}

	return $map;
}

/**
 * 2. Theme Setup
 */
function indfir_setup() {
	load_theme_textdomain( 'indfir-2026', INDFIR_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 280,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Image sizes
	add_image_size( 'indfir-lead', 1200, 675, true );    // 16:9
	add_image_size( 'indfir-article', 1400, 600, true ); // 21:9 hero
	add_image_size( 'indfir-card', 600, 400, true );     // 3:2
	add_image_size( 'indfir-square', 400, 400, true );   // 1:1 gawai
}
add_action( 'after_setup_theme', 'indfir_setup' );

/**
 * 3. Enqueue Scripts & Styles
 */
function indfir_scripts() {
	// Google Fonts: Gloock, Martian Mono, Schibsted Grotesk
	wp_enqueue_style(
		'indfir-fonts',
		'https://fonts.googleapis.com/css2?family=Gloock&family=Martian+Mono:wght@400;500;600&family=Schibsted+Grotesk:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
		array(),
		null
	);

	// Main stylesheet with dynamic cache-buster
	$style_ver = INDFIR_VERSION . '.' . ( file_exists( INDFIR_DIR . '/style.css' ) ? filemtime( INDFIR_DIR . '/style.css' ) : time() );
	wp_enqueue_style(
		'indfir-style',
		get_stylesheet_uri(),
		array(),
		$style_ver
	);

	// Theme scripts (vanilla JS)
	wp_enqueue_script(
		'indfir-theme',
		INDFIR_URI . '/assets/js/theme.js',
		array(),
		$style_ver,
		true
	);

	// Pass REST API data for client enhancements (read progress, quiz, last-visit)
	wp_localize_script(
		'indfir-theme',
		'indfirData',
		array(
			'restUrl' => esc_url_raw( rest_url() ),
			'nonce'   => wp_create_nonce( 'wp_rest' ),
			'homeUrl' => esc_url( home_url( '/' ) ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'indfir_scripts' );

/**
 * 4. Post Meta & Reading Time Calculation
 */
function indfir_save_post_meta( $post_id, $post, $update ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( 'post' !== $post->post_type ) {
		return;
	}

	// Calculate reading time (words / 200)
	$words = str_word_count( wp_strip_all_tags( $post->post_content ) );
	$reading_time = max( 1, (int) ceil( $words / 200 ) );
	update_post_meta( $post_id, 'reading_time', $reading_time );
}
add_action( 'save_post', 'indfir_save_post_meta', 10, 3 );

/**
 * Register post meta & settings for WP REST API
 */
function indfir_register_post_meta() {
	register_post_meta(
		'post',
		'ai_assisted',
		array(
			'show_in_rest'  => true,
			'single'        => true,
			'type'          => 'boolean',
			'auth_callback' => function() {
				return current_user_can( 'edit_posts' );
			},
		)
	);

	register_post_meta(
		'post',
		'reading_time',
		array(
			'show_in_rest'  => true,
			'single'        => true,
			'type'          => 'integer',
			'auth_callback' => function() {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'indfir_register_post_meta' );

/**
 * Helper to get reading time
 */
function indfir_get_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$time = get_post_meta( $post_id, 'reading_time', true );
	if ( ! $time ) {
		$words = str_word_count( wp_strip_all_tags( get_the_content( null, false, $post_id ) ) );
		$time = max( 1, (int) ceil( $words / 200 ) );
	}
	return $time . ' MNT BACA';
}

/**
 * Helper to get editorial kicker (e.g., "02 TEKNOLOGI — ANALISIS")
 */
function indfir_get_post_kicker( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! $post_id ) {
		return '';
	}

	// 1. Check custom field 'kicker'
	$custom = get_post_meta( $post_id, 'kicker', true );
	if ( ! empty( $custom ) ) {
		return strtoupper( trim( $custom ) );
	}

	// 2. Primary Category
	$cat_id = 0;
	if ( class_exists( 'WPSEO_Primary_Term' ) ) {
		$wpseo = new WPSEO_Primary_Term( 'category', $post_id );
		$primary = $wpseo->get_primary_term();
		if ( $primary ) {
			$cat_id = (int) $primary;
		}
	}
	if ( ! $cat_id ) {
		$cats = get_the_category( $post_id );
		if ( ! empty( $cats ) ) {
			$cat_id = $cats[0]->term_id;
		}
	}

	$rubrik_cfg = indfir_get_rubrik_config();
	$prefix = '';
	if ( $cat_id ) {
		$cat = get_category( $cat_id );
		if ( $cat && ! is_wp_error( $cat ) ) {
			$slug = $cat->slug;
			if ( isset( $rubrik_cfg[ $slug ] ) ) {
				$prefix = $rubrik_cfg[ $slug ]['number'] . ' ' . strtoupper( $rubrik_cfg[ $slug ]['name'] );
			} else {
				$prefix = '01 ' . strtoupper( $cat->name );
			}
		}
	}

	if ( empty( $prefix ) ) {
		$prefix = '01 BERITA';
	}

	$tags = get_the_tags( $post_id );
	if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
		$first_tag = reset( $tags );
		if ( ! empty( $first_tag->name ) ) {
			return $prefix . ' — ' . strtoupper( $first_tag->name );
		}
	}

	return $prefix;
}

/**
 * 5. Indonesian Date & Relative Time Helpers
 */
function indfir_date_id( $timestamp = null ) {
	$timestamp = $timestamp ? $timestamp : current_time( 'timestamp' );
	$days = array(
		'Sunday'    => 'MINGGU',
		'Monday'    => 'SENIN',
		'Tuesday'   => 'SELASA',
		'Wednesday' => 'RABU',
		'Thursday'  => 'KAMIS',
		'Friday'    => 'JUMAT',
		'Saturday'  => 'SABTU',
	);
	$months = array(
		'January'   => 'JANUARI',
		'February'  => 'FEBRUARI',
		'March'     => 'MARET',
		'April'     => 'APRIL',
		'May'       => 'MEI',
		'June'      => 'JUNI',
		'July'      => 'JULI',
		'August'    => 'AGUSTUS',
		'September' => 'SEPTEMBER',
		'October'   => 'OKTOBER',
		'November'  => 'NOVEMBER',
		'December'  => 'DESEMBER',
	);
	$day_en   = gmdate( 'l', $timestamp );
	$month_en = gmdate( 'F', $timestamp );
	$day_id   = isset( $days[ $day_en ] ) ? $days[ $day_en ] : strtoupper( $day_en );
	$month_id = isset( $months[ $month_en ] ) ? $months[ $month_en ] : strtoupper( $month_en );
	$day_num  = gmdate( 'j', $timestamp );
	$year     = gmdate( 'Y', $timestamp );
	return "{$day_id}, {$day_num} {$month_id} {$year}";
}

function indfir_human_time_id( $from, $to = null ) {
	if ( ! $to ) {
		$to = current_time( 'timestamp' );
	}
	$diff = (int) abs( $to - $from );
	if ( $diff < 60 ) {
		return 'BARU SAJA';
	}
	$mins = (int) round( $diff / 60 );
	if ( $mins < 60 ) {
		return $mins . ' MENIT LALU';
	}
	$hours = (int) round( $diff / 3600 );
	if ( $hours < 24 ) {
		return $hours . ' JAM LALU';
	}
	$days = (int) round( $diff / 86400 );
	if ( 1 === $days ) {
		return 'KEMARIN';
	}
	if ( $days < 7 ) {
		return $days . ' HARI LALU';
	}
	return strtoupper( wp_date( 'j M Y', $from ) );
}

function indfir_human_time_id_short( $from, $to = null ) {
	if ( ! $to ) {
		$to = current_time( 'timestamp' );
	}
	$diff = (int) abs( $to - $from );
	if ( $diff < 60 ) {
		return 'BARU';
	}
	$mins = (int) round( $diff / 60 );
	if ( $mins < 60 ) {
		return $mins . 'M';
	}
	$hours = (int) round( $diff / 3600 );
	if ( $hours < 24 ) {
		return $hours . 'J';
	}
	$days = (int) round( $diff / 86400 );
	if ( 1 === $days ) {
		return 'KMRN';
	}
	return $days . 'H';
}

/**
 * 6. Market Data Transient Helper (IHSG, USD/IDR, BTC, Emas, Brent)
 */
function indfir_get_market_data() {
	$data = get_transient( 'indfir_market_data' );
	if ( false !== $data && ! empty( $data ) ) {
		return $data;
	}

	// Default fallback market snapshot (if external API not configured)
	$data = array(
		'timestamp' => current_time( 'timestamp' ),
		'items'     => array(
			array(
				'symbol' => 'IHSG',
				'value'  => '7.684,20',
				'change' => '+0,45%',
				'up'     => true,
			),
			array(
				'symbol' => 'USD/IDR',
				'value'  => '15.385',
				'change' => '-0,18%',
				'up'     => false,
			),
			array(
				'symbol' => 'BTC',
				'value'  => '$63.840',
				'change' => '+2,31%',
				'up'     => true,
			),
			array(
				'symbol' => 'EMAS',
				'value'  => 'Rp1.428.000',
				'change' => '+0,22%',
				'up'     => true,
			),
			array(
				'symbol' => 'BRENT',
				'value'  => '$74,80',
				'change' => '-0,65%',
				'up'     => false,
			),
		),
	);

	set_transient( 'indfir_market_data', $data, 15 * MINUTE_IN_SECONDS );
	return $data;
}

/**
 * 7. SVG Icons Helper
 */
function indfir_icon( $name, $class = '' ) {
	$icons = array(
		'search' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path></svg>',
		'moon'   => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>',
		'sun'    => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>',
		'rss'    => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true"><path d="M4 11a9 9 0 0 1 9 9"></path><path d="M4 4a16 16 0 0 1 16 16"></path><circle cx="5" cy="19" r="1"></circle></svg>',
		'menu'   => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>',
		'close'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>',
		'arrow-up' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true"><polyline points="18 15 12 9 6 15"></polyline></svg>',
		'copy'   => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>',
		'play'   => '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="' . esc_attr( $class ) . '" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * 8. REST API Endpoint for Daily Brief and Quiz
 */
function indfir_register_rest_routes() {
	register_rest_route(
		'indfir/v1',
		'/daily-brief',
		array(
			'methods'             => array( 'GET', 'POST' ),
			'callback'            => 'indfir_rest_daily_brief',
			'permission_callback' => function( $request ) {
				if ( 'POST' === $request->get_method() ) {
					return current_user_can( 'edit_posts' );
				}
				return true;
			},
		)
	);

	register_rest_route(
		'indfir/v1',
		'/weekly-quiz',
		array(
			'methods'             => array( 'GET', 'POST' ),
			'callback'            => 'indfir_rest_weekly_quiz',
			'permission_callback' => function( $request ) {
				if ( 'POST' === $request->get_method() ) {
					return current_user_can( 'edit_posts' );
				}
				return true;
			},
		)
	);
}
add_action( 'rest_api_init', 'indfir_register_rest_routes' );

function indfir_rest_daily_brief( $request ) {
	if ( 'POST' === $request->get_method() ) {
		$params = $request->get_json_params();
		if ( ! empty( $params ) ) {
			update_option( 'if_daily_brief', $params );
			return rest_ensure_response( array( 'success' => true, 'data' => $params ) );
		}
		return new WP_Error( 'invalid_data', 'Data tidak valid', array( 'status' => 400 ) );
	}

	$data = get_option( 'if_daily_brief', array() );
	return rest_ensure_response( $data );
}

function indfir_rest_weekly_quiz( $request ) {
	if ( 'POST' === $request->get_method() ) {
		$params = $request->get_json_params();
		if ( ! empty( $params ) ) {
			update_option( 'if_weekly_quiz', $params );
			return rest_ensure_response( array( 'success' => true, 'data' => $params ) );
		}
		return new WP_Error( 'invalid_data', 'Data tidak valid', array( 'status' => 400 ) );
	}

	$data = get_option( 'if_weekly_quiz', array() );
	return rest_ensure_response( $data );
}
