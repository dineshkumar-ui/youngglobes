<?php
/**
 * Content part for a single blog post.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'single-post' ); ?>>
	<header class="entry-header">
		<div class="entry-header__meta">
			<?php
			$yg_cats = get_the_category();
			if ( ! empty( $yg_cats ) ) {
				echo '<a class="yg-tag" href="' . esc_url( get_category_link( $yg_cats[0]->term_id ) ) . '">' . esc_html( $yg_cats[0]->name ) . '</a>';
			}
			?>
			<span><?php echo esc_html( get_the_date() ); ?></span>
			<span aria-hidden="true">·</span>
			<span><?php echo esc_html( youngglobes_reading_time() ); ?></span>
		</div>
		<h1 class="entry-header__title"><?php the_title(); ?></h1>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="entry-featured"><?php youngglobes_thumbnail( 'youngglobes-wide', array( 'loading' => 'eager' ) ); ?></figure>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'youngglobes' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<footer class="entry-footer">
		<div class="yg-terms">
			<?php the_tags( '', '' ); ?>
		</div>
		<div class="entry-author">
			<?php
			printf(
				/* translators: %s: author name. */
				esc_html__( 'Written by %s', 'youngglobes' ),
				'<strong>' . esc_html( get_the_author() ) . '</strong>'
			);
			?>
		</div>
	</footer>
</article>
