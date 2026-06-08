<?php
/**
 * The front page template.
 *
 * If a static front page is assigned and has content, its blocks render here so
 * editors can compose the homepage with the theme's custom blocks. When empty,
 * a complete default homepage is assembled from those same blocks via do_blocks
 * so the site looks finished immediately after activation.
 *
 * @package YoungGlobes
 */

get_header();

// Only treat the front page as editable block content when a static page is
// assigned as the front page (Settings → Reading) and it actually has content.
// On a "latest posts" homepage we render the default block composition instead.
$yg_has_content = false;
if ( is_page() && have_posts() ) {
	the_post();
	$yg_has_content = (bool) trim( get_the_content() );
	rewind_posts();
}

if ( $yg_has_content ) :
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
else :
	// Default homepage composed from the theme's reusable blocks.
	$yg_home = '';
	$yg_home .= '<!-- wp:youngglobes/hero /-->';
	$yg_home .= '<!-- wp:youngglobes/logos /-->';
	$yg_home .= '<!-- wp:youngglobes/section-heading {"eyebrow":"What we offer","title":"Digital solutions that meet your business needs","text":"Twelve disciplines under one roof — strategy, design, engineering and growth, delivered by one accountable team."} /-->';
	$yg_home .= '<!-- wp:youngglobes/services-grid {"tone":"cream"} /-->';
	$yg_home .= '<!-- wp:youngglobes/section-heading {"eyebrow":"Selected work","title":"Case studies"} /-->';
	$yg_home .= '<!-- wp:youngglobes/case-studies /-->';
	$yg_home .= '<!-- wp:youngglobes/feature-split /-->';
	$yg_home .= '<!-- wp:youngglobes/section-heading {"eyebrow":"How we work","title":"A simple, low-risk path to production"} /-->';
	$yg_home .= '<!-- wp:youngglobes/process-steps /-->';
	$yg_home .= '<!-- wp:youngglobes/stats {"tone":"light"} /-->';
	$yg_home .= '<!-- wp:youngglobes/section-heading {"eyebrow":"Proof","title":"The results speak for themselves"} /-->';
	$yg_home .= '<!-- wp:youngglobes/testimonials /-->';
	$yg_home .= '<!-- wp:youngglobes/cta-band /-->';

	// Show the latest resources if any exist.
	if ( post_type_exists( 'resource' ) ) {
		$yg_home .= '<!-- wp:youngglobes/resource-grid {"heading":"Check out our latest resources"} /-->';
	}

	echo do_blocks( $yg_home ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block output is escaped within each block render.
endif;

get_footer();
