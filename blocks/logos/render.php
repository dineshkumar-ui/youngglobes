<?php
/**
 * Block: youngglobes/logos
 *
 * @package YoungGlobes
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_names = ! empty( $attributes['names'] ) && is_array( $attributes['names'] )
	? $attributes['names']
	: youngglobes_demo_data( 'logos' );

// Duplicate the list so the marquee loops seamlessly.
$yg_loop = array_merge( $yg_names, $yg_names );
$yg_wrap = get_block_wrapper_attributes( array( 'class' => 'yg-section yg-section--tight yg-logos-block' ) );
?>
<section <?php echo $yg_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<?php if ( ! empty( $attributes['heading'] ) ) : ?>
			<p class="text-center text-muted mb-4"><?php echo esc_html( $attributes['heading'] ); ?></p>
		<?php endif; ?>
		<div class="yg-marquee" role="list" aria-label="<?php esc_attr_e( 'Client logos', 'youngglobes' ); ?>">
			<div class="yg-marquee__track">
				<?php foreach ( $yg_loop as $name ) : ?>
					<span class="yg-logo" role="listitem"><?php echo esc_html( $name ); ?></span>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
