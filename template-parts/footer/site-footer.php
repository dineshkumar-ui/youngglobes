<?php
/**
 * Site footer: brand blurb, menu columns, contact details and legal row.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_phone   = youngglobes_option( 'yg_phone', '+1 (213) 987-6543' );
$yg_email   = youngglobes_option( 'yg_email', 'hello@youngglobes.com' );
$yg_address = youngglobes_option( 'yg_address', '5 Rockaway St, New Rochelle, New York, 10801' );
$yg_blurb   = youngglobes_option( 'yg_footer_blurb', __( 'A digital product studio moving brands from strategy to launch — design, engineering and growth under one roof.', 'youngglobes' ) );
$yg_socials = youngglobes_get_socials();
?>
<footer class="site-footer">
	<div class="container">
		<div class="site-footer__top">

			<div class="footer-brand">
				<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php youngglobes_globe_mark( 26 ); ?>
					<span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
				</a>
				<p><?php echo esc_html( $yg_blurb ); ?></p>

				<?php if ( $yg_socials ) : ?>
					<div class="footer-social">
						<?php foreach ( $yg_socials as $label => $url ) : ?>
							<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $label ); ?>"><?php echo esc_html( $label ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Services', 'youngglobes' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer-services' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer-services',
							'container'      => false,
							'menu_class'     => 'list-unstyled',
							'depth'          => 1,
						)
					);
				} else {
					echo '<ul>';
					$yg_services = array( 'Web Design & Development', 'Mobile App Development', 'E-commerce', 'Cloud & DevOps', 'SEO & Content Marketing', 'Digital Advertising (PPC)' );
					foreach ( $yg_services as $yg_service ) {
						echo '<li><a href="#services">' . esc_html( $yg_service ) . '</a></li>';
					}
					echo '</ul>';
				}
				?>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Company', 'youngglobes' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer-company' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer-company',
							'container'      => false,
							'menu_class'     => 'list-unstyled',
							'depth'          => 1,
						)
					);
				} else {
					$yg_archive = get_post_type_archive_link( 'resource' );
					echo '<ul>';
					echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About us', 'youngglobes' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/careers/' ) ) . '">' . esc_html__( 'Careers', 'youngglobes' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/blog/' ) ) . '">' . esc_html__( 'Insights', 'youngglobes' ) . '</a></li>';
					if ( $yg_archive ) {
						echo '<li><a href="' . esc_url( $yg_archive ) . '">' . esc_html__( 'Resources', 'youngglobes' ) . '</a></li>';
					}
					echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'youngglobes' ) . '</a></li>';
					echo '</ul>';
				}
				?>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Get in touch', 'youngglobes' ); ?></h4>
				<a class="footer-contact-line" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $yg_phone ) ); ?>">
					<span><?php esc_html_e( 'Helpline', 'youngglobes' ); ?></span><?php echo esc_html( $yg_phone ); ?>
				</a>
				<a class="footer-contact-line mt-3" href="mailto:<?php echo esc_attr( $yg_email ); ?>">
					<span><?php esc_html_e( 'Email', 'youngglobes' ); ?></span><?php echo esc_html( $yg_email ); ?>
				</a>
				<span class="footer-contact-line mt-3">
					<span><?php esc_html_e( 'Head office', 'youngglobes' ); ?></span><?php echo esc_html( $yg_address ); ?>
				</span>
			</div>
		</div>

		<div class="site-footer__bottom">
			<p class="m-0"><?php echo esc_html( youngglobes_option( 'yg_copyright', __( '© 2026 Young Globes Technology Private Limited. All rights reserved.', 'youngglobes' ) ) ); ?></p>
			<?php
			if ( has_nav_menu( 'legal' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'legal',
						'container'      => false,
						'menu_class'     => 'footer-legal list-unstyled d-flex',
						'depth'          => 1,
					)
				);
			} else {
				echo '<div class="footer-legal"><a href="#">' . esc_html__( 'Privacy Policy', 'youngglobes' ) . '</a><a href="#">' . esc_html__( 'Terms & conditions', 'youngglobes' ) . '</a></div>';
			}
			?>
		</div>
	</div>
</footer>
