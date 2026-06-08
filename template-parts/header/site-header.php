<?php
/**
 * Site header: brand, primary navigation, header CTA and mobile drawer.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yg_cta_label = youngglobes_option( 'yg_header_cta_label', __( 'Get a Quote', 'youngglobes' ) );
$yg_cta_url   = youngglobes_option( 'yg_header_cta_url', '/contact/' );
?>
<header class="site-header">
	<div class="container">
		<nav class="navbar navbar-expand-lg primary-nav site-header__inner p-0" aria-label="<?php esc_attr_e( 'Primary', 'youngglobes' ); ?>">

			<?php // Brand. ?>
			<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php
				if ( has_custom_logo() ) {
					the_custom_logo();
				} else {
					youngglobes_globe_mark( 26 );
					echo '<span>' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
				}
				?>
			</a>

			<?php // Desktop menu. ?>
			<div class="d-none d-lg-flex align-items-center gap-3">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'navbar-nav align-items-lg-center',
						'menu_id'        => 'primary-menu',
						'depth'          => 2,
						'fallback_cb'    => 'youngglobes_primary_menu_fallback',
						'walker'         => new Youngglobes_Bootstrap_Nav_Walker(),
					)
				);
				?>
				<a class="btn btn-accent" href="<?php echo esc_url( $yg_cta_url ); ?>"><?php echo esc_html( $yg_cta_label ); ?></a>
			</div>

			<?php // Mobile toggle. ?>
			<button class="nav-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#yg-drawer" aria-controls="yg-drawer" aria-label="<?php esc_attr_e( 'Open menu', 'youngglobes' ); ?>">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
			</button>
		</nav>
	</div>
</header>

<?php // Mobile drawer. ?>
<div class="offcanvas offcanvas-end nav-drawer" tabindex="-1" id="yg-drawer" aria-label="<?php esc_attr_e( 'Site menu', 'youngglobes' ); ?>">
	<div class="offcanvas-header">
		<span class="site-brand"><?php youngglobes_globe_mark( 24 ); ?><span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></span>
		<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="<?php esc_attr_e( 'Close', 'youngglobes' ); ?>"></button>
	</div>
	<div class="offcanvas-body d-flex flex-column">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'navbar-nav',
				'depth'          => 2,
				'fallback_cb'    => 'youngglobes_primary_menu_fallback',
			)
		);
		?>
		<a class="btn btn-accent mt-4" href="<?php echo esc_url( $yg_cta_url ); ?>"><?php echo esc_html( $yg_cta_label ); ?></a>
	</div>
</div>
