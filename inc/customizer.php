<?php
/**
 * Theme Customizer settings — contact details, social links and footer text.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer panels, sections and settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function youngglobes_customize_register( $wp_customize ) {

	$wp_customize->add_section(
		'youngglobes_contact',
		array(
			'title'    => __( 'Young Globes — Contact', 'youngglobes' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'yg_phone'        => array(
			'label'   => __( 'Helpline phone', 'youngglobes' ),
			'default' => '+1 (213) 987-6543',
		),
		'yg_email'        => array(
			'label'   => __( 'Email', 'youngglobes' ),
			'default' => 'hello@youngglobes.com',
		),
		'yg_address'      => array(
			'label'   => __( 'Head office address', 'youngglobes' ),
			'default' => '5 Rockaway St, New Rochelle, New York, 10801',
		),
		'yg_footer_blurb' => array(
			'label'   => __( 'Footer blurb', 'youngglobes' ),
			'default' => __( 'A digital product studio moving brands from strategy to launch — design, engineering and growth under one roof.', 'youngglobes' ),
		),
		'yg_copyright'    => array(
			'label'   => __( 'Copyright line', 'youngglobes' ),
			'default' => __( '© 2026 Young Globes Technology Private Limited. All rights reserved.', 'youngglobes' ),
		),
	);

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => 'wp_kses_post',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $field['label'],
				'section' => 'youngglobes_contact',
				'type'    => 'text',
			)
		);
	}

	// --- Social links -------------------------------------------------------
	$wp_customize->add_section(
		'youngglobes_social',
		array(
			'title'    => __( 'Young Globes — Social', 'youngglobes' ),
			'priority' => 31,
		)
	);

	$socials = array(
		'yg_social_linkedin' => __( 'LinkedIn URL', 'youngglobes' ),
		'yg_social_x'        => __( 'X / Twitter URL', 'youngglobes' ),
		'yg_social_facebook' => __( 'Facebook URL', 'youngglobes' ),
		'yg_social_behance'  => __( 'Behance URL', 'youngglobes' ),
	);

	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $label,
				'section' => 'youngglobes_social',
				'type'    => 'url',
			)
		);
	}

	// --- Header CTA ---------------------------------------------------------
	$wp_customize->add_section(
		'youngglobes_header',
		array(
			'title'    => __( 'Young Globes — Header CTA', 'youngglobes' ),
			'priority' => 29,
		)
	);
	$wp_customize->add_setting(
		'yg_header_cta_label',
		array(
			'default'           => __( 'Get a Quote', 'youngglobes' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'yg_header_cta_label',
		array(
			'label'   => __( 'CTA button label', 'youngglobes' ),
			'section' => 'youngglobes_header',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'yg_header_cta_url',
		array(
			'default'           => '/contact/',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'yg_header_cta_url',
		array(
			'label'   => __( 'CTA button URL', 'youngglobes' ),
			'section' => 'youngglobes_header',
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 'youngglobes_customize_register' );

/**
 * Return an array of configured social links (key => url) that are non-empty.
 *
 * @return array
 */
function youngglobes_get_socials() {
	$map = array(
		'yg_social_linkedin' => 'in',
		'yg_social_x'        => 'X',
		'yg_social_facebook' => 'f',
		'yg_social_behance'  => 'be',
	);
	$out = array();
	foreach ( $map as $key => $label ) {
		$url = get_theme_mod( $key, '' );
		if ( $url ) {
			$out[ $label ] = $url;
		}
	}
	return $out;
}
