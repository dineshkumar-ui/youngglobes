<?php
/**
 * Shown when no posts are found.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="no-results yg-block-placeholder">
	<h2 class="h4 mb-2"><?php esc_html_e( 'Nothing found', 'youngglobes' ); ?></h2>

	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'Sorry, nothing matched your search. Try different keywords.', 'youngglobes' ); ?></p>
		<?php get_search_form(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'It looks like nothing was found here yet.', 'youngglobes' ); ?></p>
	<?php endif; ?>
</section>
