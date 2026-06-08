<?php
/**
 * Custom taxonomies for the Resources post type:
 *   - Resource Type   (hierarchical, e.g. Guide, Report, Template, Webinar)
 *   - Priority Topic  (non-hierarchical, e.g. SEO, AI, E-commerce)
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register both Resource taxonomies.
 */
function youngglobes_register_resource_taxonomies() {

	// --- Resource Type (hierarchical / category-like) -----------------------
	$type_labels = array(
		'name'              => _x( 'Resource Types', 'taxonomy general name', 'youngglobes' ),
		'singular_name'     => _x( 'Resource Type', 'taxonomy singular name', 'youngglobes' ),
		'search_items'      => __( 'Search Resource Types', 'youngglobes' ),
		'all_items'         => __( 'All Resource Types', 'youngglobes' ),
		'parent_item'       => __( 'Parent Resource Type', 'youngglobes' ),
		'parent_item_colon' => __( 'Parent Resource Type:', 'youngglobes' ),
		'edit_item'         => __( 'Edit Resource Type', 'youngglobes' ),
		'update_item'       => __( 'Update Resource Type', 'youngglobes' ),
		'add_new_item'      => __( 'Add New Resource Type', 'youngglobes' ),
		'new_item_name'     => __( 'New Resource Type Name', 'youngglobes' ),
		'menu_name'         => __( 'Resource Types', 'youngglobes' ),
		'back_to_items'     => __( '← Back to Resource Types', 'youngglobes' ),
	);

	register_taxonomy(
		'resource_type',
		array( 'resource' ),
		array(
			'labels'            => $type_labels,
			'description'       => __( 'The format of a resource — guide, report, template, webinar, etc.', 'youngglobes' ),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array(
				'slug'       => 'resource-type',
				'with_front' => false,
			),
		)
	);

	// --- Priority Topic (non-hierarchical / tag-like) -----------------------
	$topic_labels = array(
		'name'                       => _x( 'Priority Topics', 'taxonomy general name', 'youngglobes' ),
		'singular_name'              => _x( 'Priority Topic', 'taxonomy singular name', 'youngglobes' ),
		'search_items'               => __( 'Search Priority Topics', 'youngglobes' ),
		'popular_items'              => __( 'Popular Priority Topics', 'youngglobes' ),
		'all_items'                  => __( 'All Priority Topics', 'youngglobes' ),
		'edit_item'                  => __( 'Edit Priority Topic', 'youngglobes' ),
		'update_item'                => __( 'Update Priority Topic', 'youngglobes' ),
		'add_new_item'               => __( 'Add New Priority Topic', 'youngglobes' ),
		'new_item_name'              => __( 'New Priority Topic Name', 'youngglobes' ),
		'separate_items_with_commas' => __( 'Separate topics with commas', 'youngglobes' ),
		'add_or_remove_items'        => __( 'Add or remove topics', 'youngglobes' ),
		'choose_from_most_used'      => __( 'Choose from the most used topics', 'youngglobes' ),
		'not_found'                  => __( 'No priority topics found.', 'youngglobes' ),
		'menu_name'                  => __( 'Priority Topics', 'youngglobes' ),
	);

	register_taxonomy(
		'priority_topic',
		array( 'resource' ),
		array(
			'labels'            => $topic_labels,
			'description'       => __( 'The strategic theme a resource speaks to — SEO, AI, e-commerce, etc.', 'youngglobes' ),
			'hierarchical'      => false,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array(
				'slug'       => 'priority-topic',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'youngglobes_register_resource_taxonomies' );

/**
 * Seed default Resource Type terms on activation (idempotent).
 */
function youngglobes_seed_resource_terms() {
	$types = array( 'Guide', 'Report', 'Template', 'Webinar', 'Case Study', 'Checklist' );
	foreach ( $types as $type ) {
		if ( ! term_exists( $type, 'resource_type' ) ) {
			wp_insert_term( $type, 'resource_type' );
		}
	}
}
add_action( 'after_switch_theme', 'youngglobes_seed_resource_terms' );
