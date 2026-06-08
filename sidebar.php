<?php
/**
 * The sidebar containing the blog widget area.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'sidebar-blog' ) ) {
	return;
}
?>
<aside class="widget-area yg-sidebar" aria-label="<?php esc_attr_e( 'Blog sidebar', 'youngglobes' ); ?>">
	<?php dynamic_sidebar( 'sidebar-blog' ); ?>
</aside>
