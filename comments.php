<?php
/**
 * Comments template.
 *
 * @package QuilomboLite
 */

if ( post_password_required() ) {
	return;
}

$count = get_comments_number();
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$formatted_count = number_format_i18n( $count );
			echo ndb_language_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				sprintf( 1 === (int) $count ? '%s comentario' : '%s comentarios', $formatted_count ),
				sprintf( 1 === (int) $count ? '%s comment' : '%s comments', $formatted_count )
			);
			?>
		</h2>
		<ol class="comment-list">
			<?php
			add_filter( 'gettext_default', 'ndb_comment_core_text', 10, 2 );
			add_filter( 'get_comment_date', 'ndb_comment_date_markup', 10, 3 );
			add_filter( 'comment_reply_link_args', 'ndb_comment_reply_text' );
			add_filter( 'comment_reply_link', 'ndb_comment_reply_attributes', 10, 3 );
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size' => 42,
				)
			);
			remove_filter( 'comment_reply_link', 'ndb_comment_reply_attributes', 10 );
			remove_filter( 'comment_reply_link_args', 'ndb_comment_reply_text' );
			remove_filter( 'get_comment_date', 'ndb_comment_date_markup', 10 );
			remove_filter( 'gettext_default', 'ndb_comment_core_text', 10 );
			?>
		</ol>
		<?php $comment_links = paginate_comments_links( array( 'echo' => false, 'prev_text' => '←', 'next_text' => '→' ) ); ?>
		<?php if ( $comment_links ) : ?>
			<nav class="navigation comment-navigation" <?php ndb_language_attribute( 'aria-label', 'Paginación de comentarios', 'Comment pagination' ); ?>><?php echo $comment_links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></nav>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p><?php echo ndb_language_markup( 'Los comentarios están cerrados.', 'Comments are closed.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
	<?php endif; ?>

	<?php
	$reply_title_es = 'Dejá un comentario';
	$reply_title_en = 'Leave a comment';
	add_filter( 'gettext_default', 'ndb_comment_core_text', 10, 2 );
	add_filter( 'gettext_with_context_default', 'ndb_comment_core_context', 10, 3 );
	comment_form(
		array(
			'title_reply'       => ndb_language_markup( $reply_title_es, $reply_title_en ),
			'title_reply_to'    => ndb_language_markup( 'Responder a %1$s', 'Reply to %1$s' ),
			'title_reply_before' => sprintf(
				'<h3 id="reply-title" class="comment-reply-title" data-es-default="%s" data-en-default="%s">',
				esc_attr( $reply_title_es ),
				esc_attr( $reply_title_en )
			),
			'cancel_reply_link' => ndb_language_markup( 'Cancelar respuesta', 'Cancel reply' ),
			'submit_button'     => '<button name="%1$s" type="submit" id="%2$s" class="%3$s">' . ndb_language_markup( 'Publicar comentario', 'Post comment' ) . '</button>',
			'format'            => 'html5',
		)
	);
	remove_filter( 'gettext_with_context_default', 'ndb_comment_core_context', 10 );
	remove_filter( 'gettext_default', 'ndb_comment_core_text', 10 );
	?>
</section>

