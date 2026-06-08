<?php
/**
 * Custom post type: Resources.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the "Resource" custom post type.
 *
 * Block-editor enabled (show_in_rest) so it works with Gutenberg and the
 * theme's custom blocks. Archive + single templates live in the theme root.
 */
function youngglobes_register_resource_cpt() {
	$labels = array(
		'name'                  => _x( 'Resources', 'Post type general name', 'youngglobes' ),
		'singular_name'         => _x( 'Resource', 'Post type singular name', 'youngglobes' ),
		'menu_name'             => _x( 'Resources', 'Admin Menu text', 'youngglobes' ),
		'name_admin_bar'        => _x( 'Resource', 'Add New on Toolbar', 'youngglobes' ),
		'add_new'               => __( 'Add New', 'youngglobes' ),
		'add_new_item'          => __( 'Add New Resource', 'youngglobes' ),
		'new_item'              => __( 'New Resource', 'youngglobes' ),
		'edit_item'             => __( 'Edit Resource', 'youngglobes' ),
		'view_item'             => __( 'View Resource', 'youngglobes' ),
		'all_items'             => __( 'All Resources', 'youngglobes' ),
		'search_items'          => __( 'Search Resources', 'youngglobes' ),
		'parent_item_colon'     => __( 'Parent Resources:', 'youngglobes' ),
		'not_found'             => __( 'No resources found.', 'youngglobes' ),
		'not_found_in_trash'    => __( 'No resources found in Trash.', 'youngglobes' ),
		'featured_image'        => __( 'Resource Cover', 'youngglobes' ),
		'set_featured_image'    => __( 'Set resource cover', 'youngglobes' ),
		'remove_featured_image' => __( 'Remove resource cover', 'youngglobes' ),
		'use_featured_image'    => __( 'Use as resource cover', 'youngglobes' ),
		'archives'              => __( 'Resource Archives', 'youngglobes' ),
		'item_published'        => __( 'Resource published.', 'youngglobes' ),
		'item_updated'          => __( 'Resource updated.', 'youngglobes' ),
	);

	$args = array(
		'labels'             => $labels,
		'description'        => __( 'Guides, reports, templates and other downloadable knowledge.', 'youngglobes' ),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_nav_menus'  => true,
		'show_in_rest'       => true, // Enables Gutenberg.
		'rest_base'          => 'resources',
		'query_var'          => true,
		'rewrite'            => array(
			'slug'       => 'resources',
			'with_front' => false,
		),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 22,
		'menu_icon'          => 'dashicons-portfolio',
		'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions', 'custom-fields' ),
		'taxonomies'         => array( 'resource_type', 'priority_topic' ),
	);

	register_post_type( 'resource', $args );
}
add_action( 'init', 'youngglobes_register_resource_cpt' );

/**
 * Register a couple of lightweight meta fields for resources (REST-exposed so
 * they're editable in Gutenberg's document sidebar via custom fields / blocks).
 */
function youngglobes_register_resource_meta() {
	$meta = array(
		'_yg_resource_read_time' => __( 'Read / watch time', 'youngglobes' ),
		'_yg_resource_cta_url'   => __( 'Download / CTA URL', 'youngglobes' ),
		'_yg_resource_cta_label' => __( 'Download / CTA label', 'youngglobes' ),
	);

	foreach ( $meta as $key => $label ) {
		register_post_meta(
			'resource',
			$key,
			array(
				'type'              => 'string',
				'description'       => $label,
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'youngglobes_register_resource_meta' );

/**
 * Flush rewrite rules on theme activation so /resources/ works immediately.
 */
function youngglobes_rewrite_flush() {
	youngglobes_register_resource_cpt();
	youngglobes_register_resource_taxonomies();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'youngglobes_rewrite_flush' );
