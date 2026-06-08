<?php
/**
 * The main template file — the blog index / ultimate fallback.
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
		'title'       => is_home() && ! is_front_page() ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Insights & ideas', 'youngglobes' ),
		'subtitle'    => __( 'Field notes on building, growing and shipping on the modern web.', 'youngglobes' ),
		'breadcrumbs' => true,
	)
);
?>

<section class="yg-section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="row g-4">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<div class="col-md-6 col-lg-4">
						<?php get_template_part( 'template-parts/cards/card', 'post' ); ?>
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
