<?php
/**
 * Block: youngglobes/services-grid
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
	: youngglobes_demo_data( 'services' );

$yg_cols  = ! empty( $attributes['columns'] ) ? (int) $attributes['columns'] : 3;
$yg_cols  = max( 2, min( 4, $yg_cols ) );
$yg_col   = (int) ( 12 / $yg_cols );
$yg_dark  = ! empty( $attributes['tone'] ) && 'dark' === $attributes['tone'];
$yg_cream = ! empty( $attributes['tone'] ) && 'cream' === $attributes['tone'];

$yg_class = 'yg-section yg-services-block';
$yg_class .= $yg_dark ? ' yg-section--dark' : ( $yg_cream ? ' yg-section--cream' : '' );
$yg_wrap   = get_block_wrapper_attributes( array( 'class' => $yg_class ) );
?>
<section <?php echo $yg_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="row g-4">
			<?php foreach ( $yg_items as $service ) :
				$icon  = isset( $service['icon'] ) ? $service['icon'] : 'web';
				$cat   = isset( $service['cat'] ) ? $service['cat'] : '';
				$title = isset( $service['title'] ) ? $service['title'] : '';
				$desc  = isset( $service['desc'] ) ? $service['desc'] : '';
				$chips = isset( $service['chips'] ) && is_array( $service['chips'] ) ? $service['chips'] : array();
				$link  = isset( $service['url'] ) ? $service['url'] : '';
				?>
				<div class="col-md-6 col-lg-<?php echo esc_attr( $yg_col ); ?>">
					<div class="yg-card yg-reveal">
						<span class="yg-card__icon"><?php youngglobes_icon( $icon, 24 ); ?></span>
						<?php if ( $cat ) : ?>
							<span class="yg-card__cat"><?php echo esc_html( $cat ); ?></span>
						<?php endif; ?>
						<h3 class="yg-card__title"><?php echo esc_html( $title ); ?></h3>
						<p class="yg-card__desc"><?php echo esc_html( $desc ); ?></p>
						<?php if ( $chips ) : ?>
							<div class="yg-card__chips">
								<?php foreach ( $chips as $chip ) : ?>
									<span class="yg-chip"><?php echo esc_html( $chip ); ?></span>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<?php if ( $link ) : ?>
							<a class="yg-arrow-link mt-3" href="<?php echo esc_url( $link ); ?>">
								<?php esc_html_e( 'Learn more', 'youngglobes' ); ?> <?php youngglobes_uicon( 'arrow', 16 ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
