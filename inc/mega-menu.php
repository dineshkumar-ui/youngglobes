<?php
/**
 * Dynamic mega-menu support.
 *
 * Adds two per-item controls to Appearance → Menus so any top-level menu item
 * can be turned into a multi-column mega panel, and each child item can carry an
 * icon + (via the native Description field) a short blurb. The data is stored as
 * menu-item meta and exposed on the nav-menu item object so the Bootstrap walker
 * can render the panel. Nothing here is hard-coded — the editor controls it.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icon choices offered for menu items. Keys map to youngglobes_icon().
 *
 * @return array<string,string> key => human label.
 */
function youngglobes_menu_icon_choices() {
	return array(
		''          => __( '— None —', 'youngglobes' ),
		'ai'        => __( 'AI / Automation', 'youngglobes' ),
		'cloud'     => __( 'Software / Platform', 'youngglobes' ),
		'web'       => __( 'Web / CMS', 'youngglobes' ),
		'mobile'    => __( 'Mobile App', 'youngglobes' ),
		'cart'      => __( 'E-commerce', 'youngglobes' ),
		'target'    => __( 'Marketing', 'youngglobes' ),
		'chart'     => __( 'Analytics', 'youngglobes' ),
		'search'    => __( 'SEO / Search', 'youngglobes' ),
		'social'    => __( 'Social', 'youngglobes' ),
		'mail'      => __( 'Email', 'youngglobes' ),
		'brand'     => __( 'Brand', 'youngglobes' ),
		'video'     => __( 'Video', 'youngglobes' ),
		'health'    => __( 'Health', 'youngglobes' ),
		'education' => __( 'Education', 'youngglobes' ),
		'finance'   => __( 'Finance', 'youngglobes' ),
	);
}

/**
 * Attach mega-menu meta to nav-menu item objects so the walker can read them.
 *
 * @param WP_Post $item Nav-menu item.
 * @return WP_Post
 */
function youngglobes_setup_menu_item( $item ) {
	if ( isset( $item->ID ) ) {
		$item->yg_icon = get_post_meta( $item->ID, '_yg_menu_icon', true );
		$item->yg_mega = (bool) get_post_meta( $item->ID, '_yg_menu_mega', true );
	}
	return $item;
}
add_filter( 'wp_setup_nav_menu_item', 'youngglobes_setup_menu_item' );

/**
 * Render the custom controls inside each menu item in the Menus admin screen.
 *
 * @param int    $item_id Menu item ID.
 * @param object $item    Menu item data object.
 * @param int    $depth   Depth of the item.
 * @param object $args    Menu args.
 */
function youngglobes_menu_item_fields( $item_id, $item, $depth, $args ) {
	$mega = get_post_meta( $item_id, '_yg_menu_mega', true );
	$icon = get_post_meta( $item_id, '_yg_menu_icon', true );
	?>
	<p class="field-yg-mega description description-wide">
		<label for="edit-menu-item-yg-mega-<?php echo esc_attr( $item_id ); ?>">
			<input type="checkbox" id="edit-menu-item-yg-mega-<?php echo esc_attr( $item_id ); ?>"
				name="yg-menu-mega[<?php echo esc_attr( $item_id ); ?>]" value="1" <?php checked( $mega, '1' ); ?> />
			<?php esc_html_e( 'Display children as a mega menu (top-level items only)', 'youngglobes' ); ?>
		</label>
	</p>
	<p class="field-yg-icon description description-wide">
		<label for="edit-menu-item-yg-icon-<?php echo esc_attr( $item_id ); ?>">
			<?php esc_html_e( 'Mega-menu icon', 'youngglobes' ); ?><br />
			<select id="edit-menu-item-yg-icon-<?php echo esc_attr( $item_id ); ?>"
				name="yg-menu-icon[<?php echo esc_attr( $item_id ); ?>]" class="widefat">
				<?php foreach ( youngglobes_menu_icon_choices() as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $icon, $key ); ?>>
						<?php echo esc_html( $label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<span class="description"><?php esc_html_e( 'Shown beside this item when its parent is a mega menu. Use the item’s Description field for the blurb.', 'youngglobes' ); ?></span>
		</label>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'youngglobes_menu_item_fields', 10, 4 );

/**
 * Persist the custom controls when a menu is saved.
 *
 * Runs inside the core Menus save flow, which has already verified the
 * `update-nav_menu` nonce before this hook fires.
 *
 * @param int $menu_id         Menu ID.
 * @param int $menu_item_db_id Menu item ID.
 */
function youngglobes_save_menu_item_fields( $menu_id, $menu_item_db_id ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Core verifies the update-nav_menu nonce upstream.
	$mega = isset( $_POST['yg-menu-mega'][ $menu_item_db_id ] ) ? '1' : '';
	if ( '1' === $mega ) {
		update_post_meta( $menu_item_db_id, '_yg_menu_mega', '1' );
	} else {
		delete_post_meta( $menu_item_db_id, '_yg_menu_mega' );
	}

	$icon = isset( $_POST['yg-menu-icon'][ $menu_item_db_id ] )
		? sanitize_key( wp_unslash( $_POST['yg-menu-icon'][ $menu_item_db_id ] ) )
		: '';
	if ( '' !== $icon && array_key_exists( $icon, youngglobes_menu_icon_choices() ) ) {
		update_post_meta( $menu_item_db_id, '_yg_menu_icon', $icon );
	} else {
		delete_post_meta( $menu_item_db_id, '_yg_menu_icon' );
	}
	// phpcs:enable WordPress.Security.NonceVerification.Missing
}
add_action( 'wp_update_nav_menu_item', 'youngglobes_save_menu_item_fields', 10, 2 );
