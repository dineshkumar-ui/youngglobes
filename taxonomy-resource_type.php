<?php
/**
 * Taxonomy template: Resource Type.
 *
 * @package YoungGlobes
 */

get_header();

$yg_term = get_queried_object();
?>

<?php
get_template_part(
	'template-parts/sections/page-hero',
	null,
	array(
		'title'    => single_term_title( '', false ),
		'subtitle' => $yg_term && ! empty( $yg_term->description ) ? $yg_term->description : __( 'Resources of this type.', 'youngglobes' ),
	)
);
?>

<section class="yg-section">
	<div class="container">
		<div class="yg-resource-toolbar">
			<div class="yg-filter">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'resource' ) ); ?>"><?php esc_html_e( 'All', 'youngglobes' ); ?></a>
				<?php
				$yg_types = get_terms(
					array(
						'taxonomy'   => 'resource_type',
						'hide_empty' => true,
					)
				);
				if ( $yg_types && ! is_wp_error( $yg_types ) ) {
					foreach ( $yg_types as $yg_type ) {
						$yg_active = ( $yg_term && $yg_type->term_id === $yg_term->term_id ) ? ' is-active' : '';
						echo '<a class="' . esc_attr( trim( $yg_active ) ) . '" href="' . esc_url( get_term_link( $yg_type ) ) . '">' . esc_html( $yg_type->name ) . '</a>';
					}
				}
				?>
			</div>
		</div>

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

<?php
get_footer();
