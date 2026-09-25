<?php
/**
 * Homepage v2 Section B13: Kuis Mingguan (6 cols) + Ikuti Indfir (5 cols).
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

$quiz_option = get_option( 'if_weekly_quiz' );
$quiz_data   = is_string( $quiz_option ) ? json_decode( $quiz_option, true ) : $quiz_option;

// Default questions if not yet set by publishing agent
if ( empty( $quiz_data ) || empty( $quiz_data['questions'] ) ) {
	$quiz_data = array(
		'week'      => wp_date( 'Y-\WW' ),
		'questions' => array(
			array(
				'q'       => 'Berapa tahun waktu yang dibutuhkan tim badminton beregu putra RI untuk kembali meraih emas Asian Games?',
				'options' => array( '16 tahun', '24 tahun', '28 tahun' ),
				'answer'  => 2,
				'post_id' => 0,
			),
			array(
				'q'       => 'Aturan pajak baru untuk penjual di marketplace di Indonesia mulai berlaku pada bulan apa?',
				'options' => array( '1 Oktober 2026', '1 November 2026', '1 Januari 2027' ),
				'answer'  => 1,
				'post_id' => 0,
			),
			array(
				'q'       => 'Lembaga riset nasional apa yang memantau pertumbuhan kembali Gunung Anak Krakatau?',
				'options' => array( 'BMKG', 'BRIN', 'PVMBG' ),
				'answer'  => 1,
				'post_id' => 0,
			),
			array(
				'q'       => 'Fitur AI Copilot baru yang dibahas pekan ini mendukung kemampuan apa?',
				'options' => array( 'Multi-Agen', 'Speech Only', 'Auto Commit' ),
				'answer'  => 0,
				'post_id' => 0,
			),
			array(
				'q'       => 'Berapa jumlah total tanggal merah dan cuti bersama yang dirilis untuk tahun 2027?',
				'options' => array( '22 hari', '26 hari', '28 hari' ),
				'answer'  => 1,
				'post_id' => 0,
			),
		),
	);
}
?>

<section class="if-home-b13" aria-label="<?php esc_attr_e( 'Kuis Mingguan dan Saluran Indfir', 'indfir-2026' ); ?>">
	<div class="if-wrap if-home-b13__grid">

		<!-- Left: Kuis Mingguan (6 Cols) -->
		<div class="if-quiz-box" id="if-weekly-quiz-container" data-quiz='<?php echo esc_attr( wp_json_encode( $quiz_data ) ); ?>'>
			<div class="if-quiz-box__top">
				<span class="if-mono if-quiz-box__step-lbl" id="if-quiz-step-label">
					<?php esc_html_e( 'KUIS MINGGUAN · 1/5', 'indfir-2026' ); ?>
				</span>
				<span class="if-mono if-quiz-box__readers">
					<?php esc_html_e( 'EDISI MINGGU INI', 'indfir-2026' ); ?>
				</span>
			</div>

			<h2 class="if-quiz-box__heading"><?php esc_html_e( 'Seberapa ikut berita minggu ini?', 'indfir-2026' ); ?></h2>

			<div id="if-quiz-card-content">
				<p class="if-quiz-box__question" id="if-quiz-question-text">
					<?php echo esc_html( $quiz_data['questions'][0]['q'] ); ?>
				</p>

				<div class="if-quiz-options" id="if-quiz-options-group" role="radiogroup" aria-label="<?php esc_attr_e( 'Pilihan jawaban kuis', 'indfir-2026' ); ?>">
					<?php foreach ( $quiz_data['questions'][0]['options'] as $o_idx => $opt ) : ?>
						<label class="if-quiz-option">
							<input type="radio" name="if_quiz_radio" value="<?php echo esc_attr( $o_idx ); ?>" class="if-quiz-radio">
							<span><?php echo esc_html( $opt ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>

				<div class="if-quiz-box__footer">
					<!-- 5 Segment Progress Bar -->
					<div class="if-quiz-progress" aria-hidden="true" id="if-quiz-progress-bars">
						<span class="if-quiz-seg is-active"></span>
						<span class="if-quiz-seg"></span>
						<span class="if-quiz-seg"></span>
						<span class="if-quiz-seg"></span>
						<span class="if-quiz-seg"></span>
					</div>

					<button type="button" class="if-btn if-btn--ink if-quiz-submit-btn" id="if-quiz-action-btn">
						<?php esc_html_e( 'Jawab', 'indfir-2026' ); ?>
					</button>
				</div>
			</div>
		</div>

		<!-- Right: Ikuti Indfir (5 Cols) -->
		<div class="if-follow-box">
			<span class="if-mono if-follow-box__kicker"><?php esc_html_e( 'IKUTI INDFIR', 'indfir-2026' ); ?></span>
			<h2 class="if-follow-box__heading"><?php esc_html_e( 'Pilih cara Anda menerima berita', 'indfir-2026' ); ?></h2>

			<div class="if-follow-channel-list">
				<!-- Telegram -->
				<a href="https://t.me/indfir" target="_blank" rel="noopener noreferrer" class="if-follow-channel">
					<div class="if-follow-channel__icon">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M21 4L3 11l6 2 2 6 3-4 5 4z"/><path d="M9 13l12-9"/></svg>
					</div>
					<div class="if-follow-channel__text">
						<span class="if-follow-channel__name"><?php esc_html_e( 'Kanal Telegram', 'indfir-2026' ); ?></span>
						<span class="if-follow-channel__desc"><?php esc_html_e( 'Berita penting langsung ke ponsel', 'indfir-2026' ); ?></span>
					</div>
					<span class="if-follow-channel__action"><?php esc_html_e( 'Gabung →', 'indfir-2026' ); ?></span>
				</a>

				<!-- RSS per Rubrik -->
				<div class="if-follow-channel if-copy-link" data-url="<?php echo esc_url( home_url( '/feed/' ) ); ?>" role="button" tabindex="0" title="<?php esc_attr_e( 'Salin Feed RSS', 'indfir-2026' ); ?>">
					<div class="if-follow-channel__icon">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M5 11a8 8 0 0 1 8 8"/><path d="M5 5a14 14 0 0 1 14 14"/><circle cx="6" cy="18" r="1.5"/></svg>
					</div>
					<div class="if-follow-channel__text">
						<span class="if-follow-channel__name"><?php esc_html_e( 'RSS per rubrik', 'indfir-2026' ); ?></span>
						<span class="if-follow-channel__desc"><?php esc_html_e( 'Untuk pembaca feed', 'indfir-2026' ); ?></span>
					</div>
					<span class="if-follow-channel__action"><?php esc_html_e( 'Salin URL →', 'indfir-2026' ); ?></span>
				</div>

				<!-- Ringkasan Pagi -->
				<a href="#if-newsletter" class="if-follow-channel">
					<div class="if-follow-channel__icon">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="1"/><path d="M3 7l9 6 9-6"/></svg>
					</div>
					<div class="if-follow-channel__text">
						<span class="if-follow-channel__name"><?php esc_html_e( 'Ringkasan pagi', 'indfir-2026' ); ?></span>
						<span class="if-follow-channel__desc"><?php esc_html_e( 'Email 5 berita tiap pagi', 'indfir-2026' ); ?></span>
					</div>
					<span class="if-follow-channel__action"><?php esc_html_e( 'Daftar →', 'indfir-2026' ); ?></span>
				</a>
			</div>
		</div>

	</div>
</section>
