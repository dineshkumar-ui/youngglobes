<?php
/**
 * The template for displaying search results.
 *
 * @package YoungGlobes
 */

get_header();
?>

<?php
get_template_part(
	'template-parts/sections/page-hero',
	null,
	array(
		/* translators: %s: search query. */
		'title'    => sprintf( __( 'Search: %s', 'youngglobes' ), get_search_query() ),
		'subtitle' => sprintf(
			/* translators: %s: number of results. */
			_n( '%s result found', '%s results found', (int) $wp_query->found_posts, 'youngglobes' ),
			number_format_i18n( (int) $wp_query->found_posts )
		),
	)
);
?>

<section class="yg-section">
	<div class="container">
		<div class="row justify-content-center mb-4">
			<div class="col-lg-7">
				<?php get_search_form(); ?>
			</div>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="row g-4">
				<?php
				while ( have_posts() ) :
					the_post();

					$yg_card = ( 'resource' === get_post_type() ) ? 'resource' : 'post';
					?>
					<div class="col-md-6 col-lg-4">
						<?php get_template_part( 'template-parts/cards/card', $yg_card ); ?>
					</div>
				<?php endwhile; ?>
			</div>

			<?php youngglobes_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
