<?php
/**
 * Card: a blog post in listings (blog, search, archives).
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_cat = get_the_category();
?>
<article <?php post_class( 'yg-media-card h-100 yg-reveal' ); ?>>
	<a class="yg-media-card__media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php youngglobes_thumbnail( 'youngglobes-card' ); ?>
		<?php if ( ! empty( $yg_cat ) ) : ?>
			<span class="yg-tag" style="position:absolute;top:.85rem;left:.85rem;"><?php echo esc_html( $yg_cat[0]->name ); ?></span>
		<?php endif; ?>
	</a>
	<div class="yg-media-card__body">
		<h3 class="yg-media-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<p class="yg-media-card__desc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
		<div class="yg-media-card__meta">
			<span><?php echo esc_html( get_the_date() ); ?></span>
			<span aria-hidden="true">·</span>
			<span><?php echo esc_html( youngglobes_reading_time() ); ?></span>
		</div>
	</div>
</article>
