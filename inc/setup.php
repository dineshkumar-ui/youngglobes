<?php
/**
 * Theme setup: supports, menus, image sizes, editor settings.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and core integrations.
 */
function youngglobes_setup() {
	// Make theme available for translation.
	load_theme_textdomain( 'youngglobes', YOUNGGLOBES_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 40,
			'width'       => 160,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Load the compiled editor stylesheet inside Gutenberg.
	add_editor_style( 'assets/css/editor.css' );

	// Navigation menus mirrored from the source site IA.
	register_nav_menus(
		array(
			'primary'         => __( 'Primary Menu', 'youngglobes' ),
			'footer-services' => __( 'Footer — Services', 'youngglobes' ),
			'footer-company'  => __( 'Footer — Company', 'youngglobes' ),
			'legal'           => __( 'Legal Menu', 'youngglobes' ),
		)
	);

	// Image sizes used by cards across the theme.
	add_image_size( 'youngglobes-card', 800, 600, true );
	add_image_size( 'youngglobes-wide', 1200, 600, true );
	add_image_size( 'youngglobes-portrait', 600, 720, true );
	add_image_size( 'youngglobes-square', 400, 400, true );
}
add_action( 'after_setup_theme', 'youngglobes_setup' );

/**
 * Register an editor colour palette + font sizes matching the brand tokens.
 */
function youngglobes_editor_palette() {
	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => __( 'Accent Yellow', 'youngglobes' ),
				'slug'  => 'accent',
				'color' => '#f6c500',
			),
			array(
				'name'  => __( 'Ink', 'youngglobes' ),
				'slug'  => 'ink',
				'color' => '#141417',
			),
			array(
				'name'  => __( 'Cream', 'youngglobes' ),
				'slug'  => 'cream',
				'color' => '#faf7ef',
			),
			array(
				'name'  => __( 'Paper', 'youngglobes' ),
				'slug'  => 'paper',
				'color' => '#ffffff',
			),
			array(
				'name'  => __( 'Muted', 'youngglobes' ),
				'slug'  => 'muted',
				'color' => '#6b6b73',
			),
		)
	);
}
add_action( 'after_setup_theme', 'youngglobes_editor_palette' );

/**
 * Register sidebar / widget areas.
 */
function youngglobes_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'youngglobes' ),
			'id'            => 'sidebar-blog',
			'description'   => __( 'Appears on the blog and single posts.', 'youngglobes' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Footer CTA', 'youngglobes' ),
			'id'            => 'footer-cta',
			'description'   => __( 'Optional widget area shown above the footer.', 'youngglobes' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'youngglobes_widgets_init' );

/**
 * Set the content width in pixels.
 */
function youngglobes_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'youngglobes_content_width', 1140 );
}
add_action( 'after_setup_theme', 'youngglobes_content_width', 0 );
