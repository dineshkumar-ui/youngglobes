<?php
/**
 * The template for displaying single blog posts.
 *
 * @package YoungGlobes
 */

get_header();
?>

<section class="yg-section">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8">
				<?php
				while ( have_posts() ) :
					the_post();

					get_template_part( 'template-parts/content/content', 'single' );

					the_post_navigation(
						array(
							'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous', 'youngglobes' ) . '</span> <span class="nav-title">%title</span>',
							'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next', 'youngglobes' ) . '</span> <span class="nav-title">%title</span>',
							'class'     => 'yg-post-nav my-5',
						)
					);

					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}

				endwhile;
				?>
			</div>
		</div>
	</div>
</section>

<?php
// Related posts.
$yg_related = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'rand',
	)
);
if ( $yg_related->have_posts() ) :
	?>
	<section class="yg-section yg-section--cream">
		<div class="container">
			<h2 class="mb-4"><?php esc_html_e( 'More from the blog', 'youngglobes' ); ?></h2>
			<div class="row g-4">
				<?php
				while ( $yg_related->have_posts() ) :
					$yg_related->the_post();
					?>
					<div class="col-md-6 col-lg-4">
						<?php get_template_part( 'template-parts/cards/card', 'post' ); ?>
					</div>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php
endif;
wp_reset_postdata();

get_footer();
