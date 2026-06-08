<?php
/**
 * Content part for a static page.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'page-entry' ); ?>>
	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'youngglobes' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<?php if ( get_edit_post_link() ) : ?>
		<footer class="entry-footer">
			<?php
			edit_post_link(
				__( 'Edit page', 'youngglobes' ),
				'<span class="edit-link yg-arrow-link">',
				'</span>'
			);
			?>
		</footer>
	<?php endif; ?>
</article>
