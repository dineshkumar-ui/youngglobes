<?php
/**
 * Block: youngglobes/case-studies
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
	: youngglobes_demo_data( 'cases' );

$yg_cols = ! empty( $attributes['columns'] ) ? (int) $attributes['columns'] : 3;
$yg_cols = max( 2, min( 3, $yg_cols ) );
$yg_col  = (int) ( 12 / $yg_cols );
$yg_wrap = get_block_wrapper_attributes( array( 'class' => 'yg-section yg-cases-block' ) );
?>
<section <?php echo $yg_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="row g-4">
			<?php foreach ( $yg_items as $item ) :
				$client = isset( $item['client'] ) ? $item['client'] : '';
				$cat    = isset( $item['cat'] ) ? $item['cat'] : '';
				$desc   = isset( $item['desc'] ) ? $item['desc'] : '';
				$img    = isset( $item['img'] ) ? $item['img'] : '';
				$url    = isset( $item['url'] ) ? $item['url'] : '';
				?>
				<div class="col-md-6 col-lg-<?php echo esc_attr( $yg_col ); ?>">
					<article class="yg-media-card yg-reveal">
						<div class="yg-media-card__media">
							<?php if ( $img ) : ?>
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $client ); ?>" loading="lazy" />
							<?php endif; ?>
							<?php if ( $cat ) : ?>
								<span class="yg-tag" style="position:absolute;top:.85rem;left:.85rem;"><?php echo esc_html( $cat ); ?></span>
							<?php endif; ?>
						</div>
						<div class="yg-media-card__body">
							<h3 class="yg-media-card__title"><?php echo esc_html( $client ); ?></h3>
							<p class="yg-media-card__desc"><?php echo esc_html( $desc ); ?></p>
							<?php if ( $url ) : ?>
								<a class="yg-arrow-link" href="<?php echo esc_url( $url ); ?>">
									<?php esc_html_e( 'View case study', 'youngglobes' ); ?> <?php youngglobes_uicon( 'arrow', 16 ); ?>
								</a>
							<?php endif; ?>
						</div>
					</article>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
