<?php
/**
 * Block: youngglobes/stats
 *
 * @package YoungGlobes
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_items = ! empty( $attributes['items'] ) && is_array( $attributes['items'] )
	? $attributes['items']
	: youngglobes_demo_data( 'stats' );

$yg_dark  = ! empty( $attributes['tone'] ) && 'dark' === $attributes['tone'];
$yg_class = 'yg-section yg-stats-block' . ( $yg_dark ? ' yg-section--dark' : '' );
$yg_wrap  = get_block_wrapper_attributes( array( 'class' => $yg_class ) );
?>
<section <?php echo $yg_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="yg-stats">
			<?php foreach ( $yg_items as $stat ) :
				$value  = isset( $stat['value'] ) ? $stat['value'] : '';
				$suffix = isset( $stat['suffix'] ) ? $stat['suffix'] : '';
				$label  = isset( $stat['label'] ) ? $stat['label'] : '';
				?>
				<div class="yg-stats__item yg-reveal">
					<div class="yg-stats__value" data-count="<?php echo esc_attr( preg_replace( '/[^0-9.]/', '', $value ) ); ?>">
						<span class="num"><?php echo esc_html( $value ); ?></span><span class="suffix"><?php echo esc_html( $suffix ); ?></span>
					</div>
					<div class="yg-stats__label"><?php echo esc_html( $label ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
