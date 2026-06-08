<?php
/**
 * Block: youngglobes/section-heading
 *
 * @package YoungGlobes
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_align = ! empty( $attributes['align'] ) && 'center' === $attributes['align'] ? ' is-center' : '';
$yg_wrap  = get_block_wrapper_attributes( array( 'class' => 'yg-section-head' . $yg_align ) );
?>
<div <?php echo $yg_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-escaped. ?>>
	<?php if ( ! empty( $attributes['eyebrow'] ) ) : ?>
		<span class="yg-eyebrow<?php echo esc_attr( $yg_align ? ' is-center' : '' ); ?>"><?php echo esc_html( $attributes['eyebrow'] ); ?></span>
	<?php endif; ?>

	<?php if ( ! empty( $attributes['title'] ) ) : ?>
		<h2 class="mt-3"><?php echo esc_html( $attributes['title'] ); ?></h2>
	<?php endif; ?>

	<?php if ( ! empty( $attributes['text'] ) ) : ?>
		<p><?php echo esc_html( $attributes['text'] ); ?></p>
	<?php endif; ?>
</div>
