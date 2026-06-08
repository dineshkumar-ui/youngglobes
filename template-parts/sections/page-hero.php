<?php
/**
 * Reusable inner-page hero / title banner.
 *
 * Accepts args via get_template_part( ..., array( 'title' => '', 'subtitle' => '' ) ).
 *
 * @package YoungGlobes
 *
 * @var array $args Template args.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_title    = isset( $args['title'] ) ? $args['title'] : get_the_title();
$yg_subtitle = isset( $args['subtitle'] ) ? $args['subtitle'] : '';
$yg_crumbs   = isset( $args['breadcrumbs'] ) ? (bool) $args['breadcrumbs'] : true;
?>
<section class="page-hero">
	<div class="container">
		<?php if ( $yg_crumbs ) : ?>
			<div class="d-flex justify-content-center mb-3" style="--bs-link-color:#fff;">
				<?php youngglobes_breadcrumbs(); ?>
			</div>
		<?php endif; ?>
		<h1><?php echo esc_html( $yg_title ); ?></h1>
		<?php if ( $yg_subtitle ) : ?>
			<p><?php echo esc_html( $yg_subtitle ); ?></p>
		<?php endif; ?>
	</div>
</section>
