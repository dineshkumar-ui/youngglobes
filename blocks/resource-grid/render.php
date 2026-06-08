<?php
/**
 * Block: youngglobes/resource-grid (dynamic — queries the Resources CPT).
 *
 * @package YoungGlobes
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_count = ! empty( $attributes['count'] ) ? (int) $attributes['count'] : 3;
$yg_cols  = ! empty( $attributes['columns'] ) ? (int) $attributes['columns'] : 3;
$yg_cols  = max( 2, min( 4, $yg_cols ) );
$yg_col   = (int) ( 12 / $yg_cols );

$yg_args = array(
	'post_type'           => 'resource',
	'posts_per_page'      => $yg_count,
	'post_status'         => 'publish',
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

$yg_tax = array();
if ( ! empty( $attributes['resourceType'] ) ) {
	$yg_tax[] = array(
		'taxonomy' => 'resource_type',
		'field'    => 'slug',
		'terms'    => sanitize_title( $attributes['resourceType'] ),
	);
}
if ( ! empty( $attributes['priorityTopic'] ) ) {
	$yg_tax[] = array(
		'taxonomy' => 'priority_topic',
		'field'    => 'slug',
		'terms'    => sanitize_title( $attributes['priorityTopic'] ),
	);
}
if ( $yg_tax ) {
	$yg_args['tax_query'] = $yg_tax; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
}

$yg_query = new WP_Query( $yg_args );
$yg_wrap  = get_block_wrapper_attributes( array( 'class' => 'yg-section yg-resource-grid-block' ) );
?>
<section <?php echo $yg_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<?php if ( ! empty( $attributes['heading'] ) ) : ?>
			<div class="yg-resource-toolbar">
				<h2 class="m-0"><?php echo esc_html( $attributes['heading'] ); ?></h2>
				<a class="yg-arrow-link" href="<?php echo esc_url( get_post_type_archive_link( 'resource' ) ); ?>">
					<?php esc_html_e( 'Browse all', 'youngglobes' ); ?> <?php youngglobes_uicon( 'arrow', 16 ); ?>
				</a>
			</div>
		<?php endif; ?>

		<?php if ( $yg_query->have_posts() ) : ?>
			<div class="row g-4">
				<?php
				while ( $yg_query->have_posts() ) :
					$yg_query->the_post();
					?>
					<div class="col-md-6 col-lg-<?php echo esc_attr( $yg_col ); ?>">
						<?php get_template_part( 'template-parts/cards/card', 'resource' ); ?>
					</div>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<div class="yg-block-placeholder">
				<?php esc_html_e( 'No resources published yet. Add some under Resources → Add New.', 'youngglobes' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
wp_reset_postdata();
