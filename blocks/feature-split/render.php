<?php
/**
 * Block: youngglobes/feature-split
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
		__( 'Pipeline-driven strategy', 'youngglobes' ),
		__( 'Compounding content', 'youngglobes' ),
		__( 'Channel risk that pays', 'youngglobes' ),
		__( 'Clear, honest reporting', 'youngglobes' ),
	);

$yg_media = '';
if ( ! empty( $attributes['mediaId'] ) ) {
	$yg_media = wp_get_attachment_image_url( (int) $attributes['mediaId'], 'youngglobes-card' );
}
if ( ! $yg_media && ! empty( $attributes['mediaUrl'] ) ) {
	$yg_media = $attributes['mediaUrl'];
}

$yg_media_left = ! empty( $attributes['mediaSide'] ) && 'left' === $attributes['mediaSide'];
$yg_wrap       = get_block_wrapper_attributes( array( 'class' => 'yg-section yg-feature-block' ) );

ob_start();
?>
<div class="col-lg-6">
	<div class="yg-feature__media">
		<?php if ( $yg_media ) : ?>
			<img src="<?php echo esc_url( $yg_media ); ?>" alt="<?php echo esc_attr( $attributes['title'] ); ?>" loading="lazy" />
		<?php endif; ?>
		<?php if ( ! empty( $attributes['badgeValue'] ) ) : ?>
			<div class="yg-feature__badge">
				<span class="yg-stat-badge">
					<strong><?php echo esc_html( $attributes['badgeValue'] ); ?></strong>
					<span><?php echo esc_html( $attributes['badgeLabel'] ); ?></span>
				</span>
			</div>
		<?php endif; ?>
	</div>
</div>
<?php
$yg_media_col = ob_get_clean();

ob_start();
?>
<div class="col-lg-6">
	<span class="yg-eyebrow"><?php echo esc_html( $attributes['eyebrow'] ); ?></span>
	<h2 class="mt-3"><?php echo esc_html( $attributes['title'] ); ?></h2>
	<p class="mt-3 text-muted"><?php echo esc_html( $attributes['text'] ); ?></p>
	<ul class="yg-feature__list">
		<?php foreach ( $yg_checks as $check ) : ?>
			<li class="yg-check">
				<span class="yg-check__mark"><?php youngglobes_uicon( 'check', 14 ); ?></span>
				<span><?php echo esc_html( $check ); ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
<?php
$yg_text_col = ob_get_clean();
?>
<section <?php echo $yg_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="row g-5 yg-feature align-items-center">
			<?php
			// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- pre-escaped buffers.
			if ( $yg_media_left ) {
				echo $yg_media_col . $yg_text_col;
			} else {
				echo $yg_text_col . $yg_media_col;
			}
			// phpcs:enable
			?>
		</div>
	</div>
</section>
