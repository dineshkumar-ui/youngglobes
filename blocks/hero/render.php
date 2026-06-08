<?php
/**
 * Block: youngglobes/hero
 *
 * @package YoungGlobes
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_media = '';
if ( ! empty( $attributes['mediaId'] ) ) {
	$yg_media = wp_get_attachment_image_url( (int) $attributes['mediaId'], 'youngglobes-wide' );
}
if ( ! $yg_media && ! empty( $attributes['mediaUrl'] ) ) {
	$yg_media = $attributes['mediaUrl'];
}

$yg_show_media = ! empty( $attributes['showMedia'] );
$yg_wrap       = get_block_wrapper_attributes( array( 'class' => 'yg-hero is-split' ) );
?>
<section <?php echo $yg_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="row align-items-center g-5">
			<div class="<?php echo $yg_show_media ? 'col-lg-6' : 'col-lg-9 mx-auto text-center'; ?>">
				<?php if ( ! empty( $attributes['eyebrow'] ) ) : ?>
					<span class="yg-eyebrow yg-hero__eyebrow"><?php echo esc_html( $attributes['eyebrow'] ); ?></span>
				<?php endif; ?>

				<h1 class="yg-hero__title"><?php echo esc_html( $attributes['title'] ); ?></h1>

				<?php if ( ! empty( $attributes['subtitle'] ) ) : ?>
					<p class="yg-hero__sub"><?php echo esc_html( $attributes['subtitle'] ); ?></p>
				<?php endif; ?>

				<div class="yg-hero__actions <?php echo $yg_show_media ? '' : 'justify-content-center'; ?>">
					<?php if ( ! empty( $attributes['primaryLabel'] ) ) : ?>
						<a class="btn btn-accent" href="<?php echo esc_url( $attributes['primaryUrl'] ); ?>">
							<?php echo esc_html( $attributes['primaryLabel'] ); ?>
							<?php youngglobes_uicon( 'arrow', 18 ); ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $attributes['secondaryLabel'] ) ) : ?>
						<a class="btn btn-line" href="<?php echo esc_url( $attributes['secondaryUrl'] ); ?>">
							<?php echo esc_html( $attributes['secondaryLabel'] ); ?>
						</a>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $attributes['badgeValue'] ) ) : ?>
					<div class="yg-hero__rating">
						<span class="yg-stars">
							<?php for ( $i = 0; $i < 5; $i++ ) {
								youngglobes_uicon( 'star', 16 );
							} ?>
						</span>
						<span><strong><?php echo esc_html( $attributes['badgeValue'] ); ?></strong> <?php echo esc_html( $attributes['badgeLabel'] ); ?></span>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $yg_show_media ) : ?>
				<div class="col-lg-6">
					<div class="yg-hero__media">
						<?php if ( $yg_media ) : ?>
							<img src="<?php echo esc_url( $yg_media ); ?>" alt="<?php echo esc_attr( $attributes['title'] ); ?>" loading="eager" />
						<?php endif; ?>
						<div class="yg-hero__badge">
							<span class="yg-stat-badge">
								<strong><?php echo esc_html( $attributes['badgeValue'] ); ?></strong>
								<span><?php esc_html_e( 'Average rating', 'youngglobes' ); ?></span>
							</span>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
