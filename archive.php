<?php
/**
 * The template for displaying archive pages (categories, tags, authors, dates).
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
		'title'    => wp_strip_all_tags( get_the_archive_title() ),
		'subtitle' => wp_strip_all_tags( get_the_archive_description() ),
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
