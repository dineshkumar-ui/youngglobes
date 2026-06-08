<?php
/**
 * Enqueue styles and scripts.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front-end assets.
 */
function youngglobes_enqueue_assets() {
	$theme_css = YOUNGGLOBES_DIR . '/assets/css/theme.css';
	$theme_ver = file_exists( $theme_css ) ? filemtime( $theme_css ) : YOUNGGLOBES_VERSION;

	// Google Fonts — Bricolage Grotesque (display) + DM Sans (body).
	wp_enqueue_style(
		'youngglobes-fonts',
		'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..700&family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..500&display=swap',
		array(),
		null
	);

	// Compiled theme stylesheet (Bootstrap 5 + brand SCSS, all in one file).
	wp_enqueue_style( 'youngglobes-theme', YOUNGGLOBES_URI . '/assets/css/theme.css', array( 'youngglobes-fonts' ), $theme_ver );

	// WordPress requires the root style.css to carry the theme header; load it last.
	wp_enqueue_style( 'youngglobes-style', get_stylesheet_uri(), array( 'youngglobes-theme' ), YOUNGGLOBES_VERSION );

	// Bootstrap interactive components (dropdowns, offcanvas, accordion, modal).
	wp_enqueue_script(
		'bootstrap-bundle',
		YOUNGGLOBES_URI . '/assets/vendor/bootstrap/bootstrap.bundle.min.js',
		array(),
		'5.3.8',
		true
	);

	// Theme behaviours (nav scroll state, marquee, counters, sliders, reveal).
	$theme_js  = YOUNGGLOBES_DIR . '/assets/js/theme.js';
	$theme_jsv = file_exists( $theme_js ) ? filemtime( $theme_js ) : YOUNGGLOBES_VERSION;
	wp_enqueue_script( 'youngglobes-theme', YOUNGGLOBES_URI . '/assets/js/theme.js', array( 'bootstrap-bundle' ), $theme_jsv, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'youngglobes_enqueue_assets' );

/**
 * Editor-only assets (brand styles inside the block editor canvas).
 */
function youngglobes_block_editor_assets() {
	$editor_css = YOUNGGLOBES_DIR . '/assets/css/editor.css';
	$editor_ver = file_exists( $editor_css ) ? filemtime( $editor_css ) : YOUNGGLOBES_VERSION;

	wp_enqueue_style(
		'youngglobes-fonts',
		'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..700&family=DM+Sans:opsz,wght@9..40,400..700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'youngglobes-editor', YOUNGGLOBES_URI . '/assets/css/editor.css', array(), $editor_ver );
}
add_action( 'enqueue_block_editor_assets', 'youngglobes_block_editor_assets' );

/**
 * Add a preconnect for Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type Relation type.
 * @return array
 */
function youngglobes_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type && wp_style_is( 'youngglobes-fonts', 'enqueued' ) ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'youngglobes_resource_hints', 10, 2 );

/**
 * Add helpful classes to the body element.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function youngglobes_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'has-listing';
	}
	if ( is_page_template( 'page-templates/page-contact.php' ) ) {
		$classes[] = 'is-contact';
	}
	return $classes;
}
add_filter( 'body_class', 'youngglobes_body_classes' );
