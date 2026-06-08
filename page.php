<?php
/**
 * The template for displaying all single pages.
 *
 * @package YoungGlobes
 */

get_header();

while ( have_posts() ) :
	the_post();

	// Pages whose content starts with a theme/cover block render full-bleed
	// (no page hero); otherwise show the standard page-hero banner.
	$yg_content   = get_the_content();
	$yg_full_lead = ( false !== strpos( $yg_content, 'wp:youngglobes/hero' ) || false !== strpos( $yg_content, 'wp:cover' ) );

	if ( ! $yg_full_lead ) {
		get_template_part(
			'template-parts/sections/page-hero',
			null,
			array( 'title' => get_the_title() )
		);
	}
	?>

	<section class="yg-section">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10">
					<?php get_template_part( 'template-parts/content/content', 'page' ); ?>

					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>
			</div>
		</div>
	</section>

	<?php
endwhile;

get_footer();
