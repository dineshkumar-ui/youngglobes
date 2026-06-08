<?php
/**
 * Content part for a single Resource.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_read      = get_post_meta( get_the_ID(), '_yg_resource_read_time', true );
$yg_cta_url   = get_post_meta( get_the_ID(), '_yg_resource_cta_url', true );
$yg_cta_label = get_post_meta( get_the_ID(), '_yg_resource_cta_label', true );
$yg_types     = get_the_terms( get_the_ID(), 'resource_type' );
$yg_topics    = get_the_terms( get_the_ID(), 'priority_topic' );
?>
<article <?php post_class( 'single-resource' ); ?>>
	<div class="row g-5">
		<div class="col-lg-8">
			<header class="entry-header">
				<div class="entry-header__meta">
					<?php
					if ( $yg_types && ! is_wp_error( $yg_types ) ) {
						echo '<a class="yg-tag" href="' . esc_url( get_term_link( $yg_types[0] ) ) . '">' . esc_html( $yg_types[0]->name ) . '</a>';
					}
					if ( $yg_read ) {
						echo '<span>' . esc_html( $yg_read ) . '</span>';
					}
					?>
				</div>
				<h1 class="entry-header__title"><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-featured"><?php youngglobes_thumbnail( 'youngglobes-wide', array( 'loading' => 'eager' ) ); ?></figure>
			<?php endif; ?>

			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'youngglobes' ),
						'after'  => '</div>',
					)
				);
				?>
			</div>
		</div>

		<aside class="col-lg-4">
			<div class="resource-aside">
				<h4><?php esc_html_e( 'About this resource', 'youngglobes' ); ?></h4>
				<dl>
					<?php if ( $yg_types && ! is_wp_error( $yg_types ) ) : ?>
						<dt><?php esc_html_e( 'Type', 'youngglobes' ); ?></dt>
						<dd>
							<?php
							$yg_links = array();
							foreach ( $yg_types as $yg_t ) {
								$yg_links[] = '<a href="' . esc_url( get_term_link( $yg_t ) ) . '">' . esc_html( $yg_t->name ) . '</a>';
							}
							echo wp_kses_post( implode( ', ', $yg_links ) );
							?>
						</dd>
					<?php endif; ?>

					<?php if ( $yg_topics && ! is_wp_error( $yg_topics ) ) : ?>
						<dt><?php esc_html_e( 'Priority Topic', 'youngglobes' ); ?></dt>
						<dd>
							<?php
							$yg_links = array();
							foreach ( $yg_topics as $yg_topic ) {
								$yg_links[] = '<a href="' . esc_url( get_term_link( $yg_topic ) ) . '">' . esc_html( $yg_topic->name ) . '</a>';
							}
							echo wp_kses_post( implode( ', ', $yg_links ) );
							?>
						</dd>
					<?php endif; ?>

					<dt><?php esc_html_e( 'Published', 'youngglobes' ); ?></dt>
					<dd><?php echo esc_html( get_the_date() ); ?></dd>
				</dl>

				<?php if ( $yg_cta_url ) : ?>
					<a class="btn btn-accent w-100 mt-4 justify-content-center" href="<?php echo esc_url( $yg_cta_url ); ?>">
						<?php echo esc_html( $yg_cta_label ? $yg_cta_label : __( 'Download', 'youngglobes' ) ); ?>
						<?php youngglobes_uicon( 'arrow', 18 ); ?>
					</a>
				<?php endif; ?>
			</div>
		</aside>
	</div>
</article>
