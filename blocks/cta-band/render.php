<?php
/**
 * Block: youngglobes/cta-band
 *
 * @package YoungGlobes
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_checks = ! empty( $attributes['checks'] ) && is_array( $attributes['checks'] )
	? $attributes['checks']
	: array(
		__( 'Free first consultation', 'youngglobes' ),
		__( 'Senior team, no hand-offs', 'youngglobes' ),
		__( 'Fixed, transparent scope', 'youngglobes' ),
	);

$yg_wrap = get_block_wrapper_attributes( array( 'class' => 'yg-section yg-cta-block' ) );
?>
<section <?php echo $yg_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="yg-cta">
			<?php if ( ! empty( $attributes['eyebrow'] ) ) : ?>
				<span class="yg-eyebrow yg-cta__eyebrow"><?php echo esc_html( $attributes['eyebrow'] ); ?></span>
			<?php endif; ?>
			<h2 class="yg-cta__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
			<?php if ( ! empty( $attributes['text'] ) ) : ?>
				<p class="yg-cta__sub"><?php echo esc_html( $attributes['text'] ); ?></p>
			<?php endif; ?>

			<div class="yg-cta__actions">
				<?php if ( ! empty( $attributes['primaryLabel'] ) ) : ?>
					<a class="btn btn-accent" href="<?php echo esc_url( $attributes['primaryUrl'] ); ?>">
						<?php echo esc_html( $attributes['primaryLabel'] ); ?> <?php youngglobes_uicon( 'arrow', 18 ); ?>
					</a>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['secondaryLabel'] ) ) : ?>
					<a class="btn btn-line-light" href="<?php echo esc_url( $attributes['secondaryUrl'] ); ?>">
						<?php echo esc_html( $attributes['secondaryLabel'] ); ?>
					</a>
				<?php endif; ?>
			</div>

			<?php if ( $yg_checks ) : ?>
				<div class="yg-cta__checks">
					<?php foreach ( $yg_checks as $check ) : ?>
						<span class="yg-check">
							<span class="yg-check__mark"><?php youngglobes_uicon( 'check', 14 ); ?></span>
							<span><?php echo esc_html( $check ); ?></span>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
