<?php
/**
 * Default content part — used as a generic fallback in The Loop.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'yg-list-entry' ); ?>>
	<header class="entry-header mb-3">
		<div class="entry-header__meta"><?php youngglobes_posted_meta(); ?></div>
		<h2 class="entry-title h3">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<a class="d-block entry-featured" href="<?php the_permalink(); ?>"><?php youngglobes_thumbnail( 'youngglobes-wide' ); ?></a>
	<?php endif; ?>

	<div class="entry-summary">
		<?php the_excerpt(); ?>
	</div>

	<a class="yg-arrow-link mt-2" href="<?php the_permalink(); ?>">
		<?php esc_html_e( 'Read more', 'youngglobes' ); ?> <?php youngglobes_uicon( 'arrow', 16 ); ?>
	</a>
</article>
