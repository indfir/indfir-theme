<?php
/**
 * The template for displaying comments
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="if-comments-area">

	<?php if ( have_comments() ) : ?>
		<div class="if-comments-header">
			<span class="if-mono if-comments-header__label"><?php esc_html_e( 'DISKUSI & TANGGAPAN', 'indfir-2026' ); ?></span>
			<h2 class="if-comments-header__title">
				<?php
				$comment_count = get_comments_number();
				if ( '1' === $comment_count ) {
					printf(
						/* translators: 1: title. */
						esc_html__( '1 Komentar pada &ldquo;%1$s&rdquo;', 'indfir-2026' ),
						'<span>' . wp_kses_post( get_the_title() ) . '</span>'
					);
				} else {
					printf(
						/* translators: 1: comment count number, 2: title. */
						esc_html( _nx( '%1$s Komentar', '%1$s Komentar', $comment_count, 'comments title', 'indfir-2026' ) ),
						number_format_i18n( $comment_count )
					);
				}
				?>
			</h2>
		</div>

		<ol class="if-comment-list commentlist">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => '<span class="if-mono">&larr; ' . esc_html__( 'Komentar Lama', 'indfir-2026' ) . '</span>',
				'next_text' => '<span class="if-mono">' . esc_html__( 'Komentar Baru', 'indfir-2026' ) . ' &rarr;</span>',
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="if-comments-closed if-mono"><?php esc_html_e( 'Kolom komentar untuk artikel ini telah ditutup.', 'indfir-2026' ); ?></p>
		<?php endif; ?>

	<?php endif; ?>

	<?php
	$commenter     = wp_get_current_commenter();
	$req           = get_option( 'require_name_email' );
	$html_req      = ( $req ? " required='required'" : '' );
	$consent_check = empty( $commenter['comment_author_email'] ) ? '' : ' checked="checked"';

	$fields = array(
		'author'  => '<div class="if-comment-fields-grid">' .
					'<div class="if-comment-field comment-form-author">' .
					'<label for="author" class="if-comment-field__label">' . esc_html__( 'Nama', 'indfir-2026' ) . ( $req ? ' <span class="required">*</span>' : '' ) . '</label>' .
					'<input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30" maxlength="245" autocomplete="name"' . $html_req . ' placeholder="' . esc_attr__( 'Nama lengkap Anda', 'indfir-2026' ) . '" class="if-comment-input" />' .
					'</div>',
		'email'   => '<div class="if-comment-field comment-form-email">' .
					'<label for="email" class="if-comment-field__label">' . esc_html__( 'Email', 'indfir-2026' ) . ( $req ? ' <span class="required">*</span>' : '' ) . '</label>' .
					'<input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30" maxlength="100" autocomplete="email" aria-describedby="email-notes"' . $html_req . ' placeholder="' . esc_attr__( 'alamat@email.com', 'indfir-2026' ) . '" class="if-comment-input" />' .
					'</div>',
		'url'     => '<div class="if-comment-field comment-form-url">' .
					'<label for="url" class="if-comment-field__label">' . esc_html__( 'Situs Web', 'indfir-2026' ) . '</label>' .
					'<input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" size="30" maxlength="200" autocomplete="url" placeholder="' . esc_attr__( 'https://situsanda.com (opsional)', 'indfir-2026' ) . '" class="if-comment-input" />' .
					'</div>' .
					'</div>',
		'cookies' => '<div class="if-comment-field if-comment-field--checkbox comment-form-cookies-consent">' .
					'<input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . $consent_check . ' class="if-comment-checkbox" />' .
					'<label for="wp-comment-cookies-consent" class="if-comment-checkbox-label">' . esc_html__( 'Simpan nama, email, dan situs web saya pada peramban ini untuk komentar berikutnya.', 'indfir-2026' ) . '</label>' .
					'</div>',
	);

	$comment_field = '<div class="if-comment-field comment-form-comment">' .
					'<label for="comment" class="if-comment-field__label">' . esc_html__( 'Komentar', 'indfir-2026' ) . ' <span class="required">*</span></label>' .
					'<textarea id="comment" name="comment" cols="45" rows="5" maxlength="65525" required="required" placeholder="' . esc_attr__( 'Tuliskan pandangan, tanggapan, atau argumen Anda secara objektif...', 'indfir-2026' ) . '" class="if-comment-textarea"></textarea>' .
					'</div>';

	comment_form(
		array(
			'fields'               => $fields,
			'comment_field'        => $comment_field,
			'class_container'      => 'if-comment-respond comment-respond',
			'class_form'           => 'if-comment-form comment-form',
			'title_reply_before'   => '<div class="if-comment-respond__header"><span class="if-mono if-comment-respond__kicker">' . esc_html__( 'KOLOM TANGGAPAN', 'indfir-2026' ) . '</span><h3 id="reply-title" class="if-comment-reply-title comment-reply-title">',
			'title_reply_after'    => '</h3></div>',
			'title_reply'          => esc_html__( 'Tinggalkan Balasan', 'indfir-2026' ),
			'title_reply_to'       => esc_html__( 'Balas kepada %s', 'indfir-2026' ),
			'cancel_reply_before'  => ' <span class="if-comment-cancel-wrap">',
			'cancel_reply_after'   => '</span>',
			'cancel_reply_link'    => esc_html__( 'Batal Balas', 'indfir-2026' ),
			'comment_notes_before' => '<p class="if-comment-notes comment-notes">' . esc_html__( 'Alamat email Anda tidak akan dipublikasikan. Ruas yang wajib ditandai', 'indfir-2026' ) . ' <span class="required">*</span></p>',
			'submit_button'        => '<div class="if-comment-submit-wrap"><button name="%1$s" type="submit" id="%2$s" class="%3$s"><span>%4$s</span> <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg></button></div>',
			'class_submit'         => 'if-btn if-btn--ink if-comment-submit',
			'label_submit'         => esc_html__( 'Kirim Komentar', 'indfir-2026' ),
		)
	);
	?>

</div><!-- #comments -->
