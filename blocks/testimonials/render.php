<?php
/**
 * Block: youngglobes/testimonials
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
	: youngglobes_demo_data( 'testimonials' );

$yg_wrap = get_block_wrapper_attributes( array( 'class' => 'yg-section yg-testimonials-block' ) );
?>
<section <?php echo $yg_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="yg-testimonials">
			<div class="yg-testimonials__panel" data-yg-slider>
				<?php
				$i = 0;
				foreach ( $yg_items as $item ) :
					$quote = isset( $item['quote'] ) ? $item['quote'] : '';
					$name  = isset( $item['name'] ) ? $item['name'] : '';
					$role  = isset( $item['role'] ) ? $item['role'] : '';
					$img   = isset( $item['img'] ) ? $item['img'] : '';
					?>
					<div class="yg-testimonials__slide<?php echo 0 === $i ? ' is-active' : ''; ?>" data-slide="<?php echo esc_attr( $i ); ?>">
						<span class="yg-stars yg-testimonials__stars">
							<?php for ( $s = 0; $s < 5; $s++ ) {
								youngglobes_uicon( 'star', 18 );
							} ?>
						</span>
						<blockquote class="yg-testimonials__quote">&ldquo;<?php echo esc_html( $quote ); ?>&rdquo;</blockquote>
						<div class="yg-testimonials__person">
							<?php if ( $img ) : ?>
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy" />
							<?php endif; ?>
							<span>
								<strong><?php echo esc_html( $name ); ?></strong>
								<span><?php echo esc_html( $role ); ?></span>
							</span>
						</div>
					</div>
					<?php
					++$i;
				endforeach;
				?>

				<?php if ( count( $yg_items ) > 1 ) : ?>
					<div class="yg-testimonials__dots" role="tablist" aria-label="<?php esc_attr_e( 'Testimonials', 'youngglobes' ); ?>">
						<?php for ( $d = 0; $d < count( $yg_items ); $d++ ) : ?>
							<?php /* translators: %d: testimonial slide number. */ ?>
							<button type="button" class="<?php echo 0 === $d ? 'is-active' : ''; ?>" data-dot="<?php echo esc_attr( $d ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Show testimonial %d', 'youngglobes' ), $d + 1 ) ); ?>"></button>
						<?php endfor; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
