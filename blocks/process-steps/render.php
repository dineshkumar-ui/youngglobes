<?php
/**
 * Block: youngglobes/process-steps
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
	: youngglobes_demo_data( 'steps' );

$yg_dark  = ! empty( $attributes['tone'] ) && 'dark' === $attributes['tone'];
$yg_class = 'yg-section yg-process-block' . ( $yg_dark ? ' yg-section--dark' : '' );
$yg_wrap  = get_block_wrapper_attributes( array( 'class' => $yg_class ) );
?>
<section <?php echo $yg_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="yg-process">
			<?php
			$i = 0;
			foreach ( $yg_items as $step ) :
				++$i;
				$title = isset( $step['title'] ) ? $step['title'] : '';
				$desc  = isset( $step['desc'] ) ? $step['desc'] : '';
				?>
				<div class="yg-process__step yg-reveal">
					<div class="yg-process__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></div>
					<h3 class="yg-process__title"><?php echo esc_html( $title ); ?></h3>
					<p class="yg-process__desc"><?php echo esc_html( $desc ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
