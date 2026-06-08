<?php
/**
 * Card: a single Resource in listings (archive, taxonomy, resource-grid block).
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_type  = youngglobes_first_term( 'resource_type' );
$yg_topic = youngglobes_first_term( 'priority_topic' );
$yg_read  = get_post_meta( get_the_ID(), '_yg_resource_read_time', true );
?>
<article <?php post_class( 'yg-resource-card yg-reveal' ); ?>>
	<a class="yg-resource-card__media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php youngglobes_thumbnail( 'youngglobes-card' ); ?>
		<?php if ( $yg_type ) : ?>
			<span class="yg-resource-card__type yg-tag"><?php echo esc_html( $yg_type->name ); ?></span>
		<?php endif; ?>
	</a>
	<div class="yg-resource-card__body">
		<h3 class="yg-resource-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<p class="yg-resource-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
		<div class="yg-resource-card__meta">
			<?php if ( $yg_topic ) : ?>
				<span class="yg-chip"><?php echo esc_html( $yg_topic->name ); ?></span>
			<?php endif; ?>
			<?php if ( $yg_read ) : ?>
				<span class="yg-chip"><?php echo esc_html( $yg_read ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</article>
