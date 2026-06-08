<?php
/**
 * The template for displaying 404 (not found) pages.
 *
 * @package YoungGlobes
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<h1><?php esc_html_e( 'Page not found', 'youngglobes' ); ?></h1>
		<p><?php esc_html_e( 'The page you were looking for has moved or never existed. Let’s get you back on track.', 'youngglobes' ); ?></p>
	</div>
</section>

<section class="yg-section">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-7 text-center">
				<?php get_search_form(); ?>
				<div class="mt-4 d-flex flex-wrap gap-2 justify-content-center">
					<a class="btn btn-accent" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php esc_html_e( 'Back to home', 'youngglobes' ); ?> <?php youngglobes_uicon( 'arrow', 18 ); ?>
					</a>
					<?php if ( get_post_type_archive_link( 'resource' ) ) : ?>
						<a class="btn btn-line" href="<?php echo esc_url( get_post_type_archive_link( 'resource' ) ); ?>">
							<?php esc_html_e( 'Browse resources', 'youngglobes' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
