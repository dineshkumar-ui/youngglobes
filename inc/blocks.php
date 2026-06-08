<?php
/**
 * Gutenberg block registration.
 *
 * The theme ships a set of reusable, server-rendered native blocks under the
 * "Young Globes" category. Each block lives in /blocks/<name>/ with a
 * block.json + render.php. A single shared editor script registers all of them
 * in the editor using ServerSideRender previews (no JSX build step required).
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register a custom block category.
 *
 * @param array $categories Existing categories.
 * @return array
 */
function youngglobes_block_category( $categories ) {
	return array_merge(
		array(
			array(
				'slug'  => 'youngglobes',
				'title' => __( 'Young Globes', 'youngglobes' ),
				'icon'  => 'screenoptions',
			),
		),
		$categories
	);
}
add_filter( 'block_categories_all', 'youngglobes_block_category', 10, 1 );

/**
 * List of bundled blocks (folder names under /blocks).
 *
 * @return array
 */
function youngglobes_block_list() {
	return array(
		'section-heading',
		'hero',
		'stats',
		'logos',
		'services-grid',
		'case-studies',
		'feature-split',
		'process-steps',
		'cta-band',
		'testimonials',
		'resource-grid',
	);
}

/**
 * Register the shared editor script used by every block.
 */
function youngglobes_register_block_editor_script() {
	$path = YOUNGGLOBES_DIR . '/assets/js/blocks-editor.js';
	$ver  = file_exists( $path ) ? filemtime( $path ) : YOUNGGLOBES_VERSION;

	wp_register_script(
		'youngglobes-blocks',
		YOUNGGLOBES_URI . '/assets/js/blocks-editor.js',
		array(
			'wp-blocks',
			'wp-element',
			'wp-block-editor',
			'wp-components',
			'wp-i18n',
			'wp-server-side-render',
		),
		$ver,
		true
	);

	wp_set_script_translations( 'youngglobes-blocks', 'youngglobes' );
}
add_action( 'init', 'youngglobes_register_block_editor_script', 5 );

/**
 * Register all blocks from their block.json metadata.
 */
function youngglobes_register_blocks() {
	foreach ( youngglobes_block_list() as $block ) {
		$dir = YOUNGGLOBES_DIR . '/blocks/' . $block;
		if ( file_exists( $dir . '/block.json' ) ) {
			register_block_type( $dir );
		}
	}
}
add_action( 'init', 'youngglobes_register_blocks', 20 );

/**
 * Load a render partial for a block, exposing $attributes / $content / $block.
 *
 * Helper used inside each block's render.php to keep markup tidy.
 *
 * @param string $name       Partial file (within /template-parts).
 * @param array  $attributes Block attributes.
 * @return string
 */
function youngglobes_get_block_markup( $callback ) {
	ob_start();
	$callback();
	return ob_get_clean();
}

/**
 * Default demo content used by blocks when the editor hasn't supplied items.
 * Mirrors the source Young Globes site so blocks look complete out of the box.
 *
 * @param string $key Dataset key.
 * @return array
 */
function youngglobes_demo_data( $key ) {
	$data = array(
		'services'     => array(
			array(
				'icon'  => 'web',
				'cat'   => 'Build',
				'title' => __( 'Web Design & Development', 'youngglobes' ),
				'desc'  => __( 'UI/UX design and engineering for fast, accessible sites and custom web apps.', 'youngglobes' ),
				'chips' => array( 'UI/UX', 'WordPress', 'Drupal', 'Web apps' ),
			),
			array(
				'icon'  => 'mobile',
				'cat'   => 'Build',
				'title' => __( 'Mobile App Development', 'youngglobes' ),
				'desc'  => __( 'Native and cross-platform apps that feel effortless on every device.', 'youngglobes' ),
				'chips' => array( 'iOS', 'Android', 'React Native', 'Flutter' ),
			),
			array(
				'icon'  => 'cart',
				'cat'   => 'Build',
				'title' => __( 'E-commerce', 'youngglobes' ),
				'desc'  => __( 'Storefronts engineered to convert, from catalog to checkout.', 'youngglobes' ),
				'chips' => array( 'Shopify', 'WooCommerce', 'Payments', 'CRO' ),
			),
			array(
				'icon'  => 'search',
				'cat'   => 'Grow',
				'title' => __( 'SEO & Content Marketing', 'youngglobes' ),
				'desc'  => __( 'Technical and on-page SEO plus a content engine that compounds.', 'youngglobes' ),
				'chips' => array( 'Technical SEO', 'On-page', 'Content', 'Links' ),
			),
			array(
				'icon'  => 'target',
				'cat'   => 'Grow',
				'title' => __( 'Digital Advertising (PPC)', 'youngglobes' ),
				'desc'  => __( 'Performance campaigns across search, social and programmatic.', 'youngglobes' ),
				'chips' => array( 'Google Ads', 'Meta', 'LinkedIn', 'Retargeting' ),
			),
			array(
				'icon'  => 'ai',
				'cat'   => 'Intelligence',
				'title' => __( 'AI & Automation', 'youngglobes' ),
				'desc'  => __( 'Chatbots, AI content tooling and workflow automation wired into your stack.', 'youngglobes' ),
				'chips' => array( 'Chatbots', 'AI tools', 'Workflows', 'CRM' ),
			),
		),
		'stats'        => array(
			array(
				'value'  => '12',
				'suffix' => '+',
				'label'  => __( 'Years in business', 'youngglobes' ),
			),
			array(
				'value'  => '480',
				'suffix' => '+',
				'label'  => __( 'Products shipped', 'youngglobes' ),
			),
			array(
				'value'  => '98',
				'suffix' => '%',
				'label'  => __( 'Client retention', 'youngglobes' ),
			),
			array(
				'value'  => '40',
				'suffix' => '+',
				'label'  => __( 'Specialists on the team', 'youngglobes' ),
			),
		),
		'logos'        => array( 'Santander', 'Boxim', 'Sensor Systems', 'MET', 'Quartstone', 'EverMedia', 'Asurion', 'Northwind' ),
		'cases'        => array(
			array(
				'client' => __( 'Northwind Commerce', 'youngglobes' ),
				'cat'    => 'E-commerce',
				'desc'   => __( 'A ground-up storefront rebuild that lifted conversion 38%.', 'youngglobes' ),
			),
			array(
				'client' => __( 'TechTrendz Ops Cloud', 'youngglobes' ),
				'cat'    => 'Software',
				'desc'   => __( 'Real-time 360° operations dashboard for downstream teams.', 'youngglobes' ),
			),
			array(
				'client' => __( 'Sensor Systems Revamp', 'youngglobes' ),
				'cat'    => 'Web',
				'desc'   => __( 'A legacy platform modernised, accessible and fast.', 'youngglobes' ),
			),
		),
		'steps'        => array(
			array(
				'title' => __( 'Discover', 'youngglobes' ),
				'desc'  => __( 'We map your goals and constraints, and find where we add the most value.', 'youngglobes' ),
			),
			array(
				'title' => __( 'Prototype', 'youngglobes' ),
				'desc'  => __( 'A working proof on real inputs within weeks, so you can judge value early.', 'youngglobes' ),
			),
			array(
				'title' => __( 'Build & Integrate', 'youngglobes' ),
				'desc'  => __( 'Production-grade implementation wired into your stack, with monitoring.', 'youngglobes' ),
			),
			array(
				'title' => __( 'Optimise', 'youngglobes' ),
				'desc'  => __( 'We measure outcomes, refine and expand to the next opportunity.', 'youngglobes' ),
			),
		),
		'testimonials' => array(
			array(
				'quote' => __( 'They rebuilt our storefront from the ground up and conversion climbed 38% in the first quarter. The team felt like an extension of ours, not an agency on the clock.', 'youngglobes' ),
				'name'  => __( 'Marcus Hale', 'youngglobes' ),
				'role'  => __( 'VP Digital, Northwind Retail', 'youngglobes' ),
			),
			array(
				'quote' => __( 'They brought our platform back from the dead, modernised it at a fair price, and it just works now. We finally stopped firefighting and started shipping.', 'youngglobes' ),
				'name'  => __( 'Priya Anand', 'youngglobes' ),
				'role'  => __( 'Founder, Sensor Systems', 'youngglobes' ),
			),
			array(
				'quote' => __( 'We needed AI automation wired into a CRM nobody wanted to touch. Young Globes scoped it, shipped it, and our support load dropped by half.', 'youngglobes' ),
				'name'  => __( 'David Okafor', 'youngglobes' ),
				'role'  => __( 'COO, Quartstone', 'youngglobes' ),
			),
		),
	);

	return isset( $data[ $key ] ) ? $data[ $key ] : array();
}
