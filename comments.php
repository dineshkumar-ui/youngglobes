<?php
/**
 * The template for displaying comments.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area yg-comments mt-5">

	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title h4 mb-4">
			<?php
			$yg_count = get_comments_number();
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s comment', '%s comments', $yg_count, 'youngglobes' ) ),
				esc_html( number_format_i18n( $yg_count ) )
			);
			?>
		</h2>

		<ol class="comment-list list-unstyled">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => esc_html__( '← Older', 'youngglobes' ),
				'next_text' => esc_html__( 'Newer →', 'youngglobes' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments text-muted"><?php esc_html_e( 'Comments are closed.', 'youngglobes' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_form'         => 'comment-form yg-form',
			'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title h4 mb-3">',
			'title_reply_after'  => '</h3>',
			'class_submit'       => 'btn btn-accent',
		)
	);
	?>
</div>
