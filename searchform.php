<?php
/**
 * Custom search form.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_id = 'yg-search-' . wp_unique_id();
?>
<form role="search" method="get" class="yg-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $yg_id ); ?>"><?php esc_html_e( 'Search for:', 'youngglobes' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $yg_id ); ?>" class="form-control" placeholder="<?php esc_attr_e( 'Search…', 'youngglobes' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
	<button type="submit" class="btn btn-accent"><?php esc_html_e( 'Search', 'youngglobes' ); ?></button>
</form>
