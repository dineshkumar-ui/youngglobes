<?php
/**
 * Young Globes functions and definitions.
 *
 * Bootstraps the theme by loading the modular include files under /inc.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Theme version — used to bust asset caches. Pulled from style.css when possible.
 */
if ( ! defined( 'YOUNGGLOBES_VERSION' ) ) {
	$youngglobes_theme = wp_get_theme();
	define( 'YOUNGGLOBES_VERSION', $youngglobes_theme->get( 'Version' ) ? $youngglobes_theme->get( 'Version' ) : '1.0.0' );
}

define( 'YOUNGGLOBES_DIR', get_template_directory() );
define( 'YOUNGGLOBES_URI', get_template_directory_uri() );

/**
 * Load a file from the theme's /inc directory.
 *
 * @param string $file Relative path within /inc (without extension).
 */
function youngglobes_require( $file ) {
	$path = YOUNGGLOBES_DIR . '/inc/' . $file . '.php';
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}

youngglobes_require( 'setup' );             // Theme supports, menus, image sizes.
youngglobes_require( 'enqueue' );           // Styles & scripts.
youngglobes_require( 'template-tags' );     // Reusable template helpers.
youngglobes_require( 'class-bootstrap-nav-walker' ); // Bootstrap 5 nav walker.
youngglobes_require( 'mega-menu' );         // Dynamic mega-menu menu-item controls.
youngglobes_require( 'post-types' );        // Resources custom post type.
youngglobes_require( 'taxonomies' );        // Resource Type & Priority Topic.
youngglobes_require( 'blocks' );            // Gutenberg block registration.
youngglobes_require( 'customizer' );        // Contact info / footer / social settings.
youngglobes_require( 'contact' );           // Native contact form handler.
