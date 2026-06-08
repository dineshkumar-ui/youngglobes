<?php
/**
 * Single template for the Resources custom post type.
 *
 * @package YoungGlobes
 */

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'title'    => get_the_title(),
			'subtitle' => has_excerpt() ? get_the_excerpt() : '',
		)
	);
	?>

	<section class="yg-section">
		<div class="container">
			<?php get_template_part( 'template-parts/content/content', 'resource' ); ?>
		</div>
	</section>

	<?php
	// Related resources sharing a Priority Topic.
	$yg_topics = wp_get_post_terms( get_the_ID(), 'priority_topic', array( 'fields' => 'ids' ) );
	$yg_args   = array(
		'post_type'           => 'resource',
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( ! empty( $yg_topics ) && ! is_wp_error( $yg_topics ) ) {
		$yg_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'priority_topic',
				'field'    => 'term_id',
				'terms'    => $yg_topics,
			),
		);
	}
	$yg_related = new WP_Query( $yg_args );
	if ( $yg_related->have_posts() ) :
		?>
		<section class="yg-section yg-section--cream">
			<div class="container">
				<h2 class="mb-4"><?php esc_html_e( 'Related resources', 'youngglobes' ); ?></h2>
				<div class="row g-4">
					<?php
					while ( $yg_related->have_posts() ) :
						$yg_related->the_post();
						?>
						<div class="col-md-6 col-lg-4">
							<?php get_template_part( 'template-parts/cards/card', 'resource' ); ?>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
		</section>
		<?php
	endif;
	wp_reset_postdata();

endwhile;

get_footer();
