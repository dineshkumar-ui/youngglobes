<?php
/**
 * Archive template for the Resources custom post type.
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
		'title'    => __( 'Resources', 'youngglobes' ),
		'subtitle' => __( 'Guides, reports, templates and playbooks to help you build, grow and ship.', 'youngglobes' ),
	)
);
?>

<section class="yg-section">
	<div class="container">

		<?php
		// Filter toolbar — Resource Type pills.
		$yg_types = get_terms(
			array(
				'taxonomy'   => 'resource_type',
				'hide_empty' => true,
			)
		);
		if ( $yg_types && ! is_wp_error( $yg_types ) ) :
			?>
			<div class="yg-resource-toolbar">
				<div class="yg-filter">
					<a class="<?php echo is_post_type_archive( 'resource' ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'resource' ) ); ?>">
						<?php esc_html_e( 'All', 'youngglobes' ); ?>
					</a>
					<?php foreach ( $yg_types as $yg_type ) : ?>
						<a href="<?php echo esc_url( get_term_link( $yg_type ) ); ?>"><?php echo esc_html( $yg_type->name ); ?></a>
					<?php endforeach; ?>
				</div>
				<span class="text-muted small">
					<?php
					/* translators: %s: number of resources. */
					echo esc_html( sprintf( _n( '%s resource', '%s resources', $wp_query->found_posts, 'youngglobes' ), number_format_i18n( $wp_query->found_posts ) ) );
					?>
				</span>
			</div>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="row g-4">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<div class="col-md-6 col-lg-4">
						<?php get_template_part( 'template-parts/cards/card', 'resource' ); ?>
					</div>
				<?php endwhile; ?>
			</div>

			<?php youngglobes_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php echo do_blocks( '<!-- wp:youngglobes/cta-band /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<?php
get_footer();
