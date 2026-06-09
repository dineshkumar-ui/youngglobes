<?php
/**
 * Reusable template tags / helper functions.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output the Young Globes globe mark (brand logo glyph).
 *
 * @param int    $size  Pixel size.
 * @param string $color CSS colour.
 */
function youngglobes_globe_mark( $size = 26, $color = 'var(--yg-accent)' ) {
	$size = absint( $size );
	printf(
		'<svg class="yg-globe" width="%1$d" height="%1$d" viewBox="0 0 32 32" fill="none" aria-hidden="true" focusable="false">' .
		'<circle cx="16" cy="16" r="13" stroke="%2$s" stroke-width="2.4"/>' .
		'<ellipse cx="16" cy="16" rx="6" ry="13" stroke="%2$s" stroke-width="2.4"/>' .
		'<path d="M3.5 12.5h25M3.5 19.5h25" stroke="%2$s" stroke-width="2.4"/>' .
		'<circle cx="16" cy="16" r="3" fill="%2$s"/></svg>',
		$size,
		esc_attr( $color )
	);
}

/**
 * Return the inner SVG paths for a named line icon (service icons).
 *
 * Ported from the source site's data.jsx icon set.
 *
 * @param string $name Icon key.
 * @return string SVG inner markup.
 */
function youngglobes_icon_paths( $name ) {
	$paths = array(
		'web'           => '<rect x="2.5" y="4" width="19" height="14" rx="2"/><path d="M2.5 8h19M6 20h12"/>',
		'mobile'        => '<rect x="7" y="2.5" width="10" height="19" rx="2.4"/><path d="M11 18.5h2"/>',
		'cart'          => '<circle cx="9" cy="20" r="1.2"/><circle cx="17" cy="20" r="1.2"/><path d="M2.5 3h2l2 12h11l2-8H6.5"/>',
		'cloud'         => '<path d="M7 18a4 4 0 0 1-.5-7.97A5.5 5.5 0 0 1 17 9.5a3.5 3.5 0 0 1 0 8.5z"/><path d="M9.5 14l1.7 1.7 3-3.4"/>',
		'search'        => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
		'target'        => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="0.6" fill="currentColor"/>',
		'social'        => '<circle cx="6" cy="12" r="2.5"/><circle cx="17" cy="6" r="2.5"/><circle cx="17" cy="18" r="2.5"/><path d="M8.2 10.8l6.6-3.6M8.2 13.2l6.6 3.6"/>',
		'mail'          => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M3 6.5l9 6 9-6"/>',
		'brand'         => '<path d="M12 2.5l2.6 5.6 6.1.7-4.5 4.1 1.2 6L12 16l-5.4 3 1.2-6-4.5-4.1 6.1-.7z"/>',
		'video'         => '<rect x="2.5" y="5" width="14" height="14" rx="2.5"/><path d="M16.5 9.5l5-2.5v10l-5-2.5z"/>',
		'ai'            => '<rect x="5" y="5" width="14" height="14" rx="3"/><path d="M9 2.5v2.5M15 2.5v2.5M9 19v2.5M15 19v2.5M2.5 9H5M2.5 15H5M19 9h2.5M19 15h2.5"/><circle cx="10" cy="11" r="1"/><circle cx="14" cy="11" r="1"/><path d="M9.5 15h5"/>',
		'chart'         => '<path d="M3 3v18h18"/><path d="M7 14l3.5-4 3 2.5L21 7"/>',
		'health'        => '<path d="M9.5 3h5v6h6v5h-6v6h-5v-6h-6V9h6z"/>',
		'education'     => '<path d="M12 4 2 9l10 5 10-5z"/><path d="M6 11.5V17c0 1.1 2.7 2.5 6 2.5s6-1.4 6-2.5v-5.5"/>',
		'finance'       => '<path d="M3 9.5l9-5 9 5H3z"/><path d="M5 9.5v8M12 9.5v8M19 9.5v8"/><path d="M3 20.5h18"/>',
	);

	return isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['web'];
}

/**
 * Echo a service / feature line icon.
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size.
 */
function youngglobes_icon( $name, $size = 24 ) {
	$size = absint( $size );
	printf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		$size,
		youngglobes_icon_paths( $name ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static, trusted SVG markup.
	);
}

/**
 * Echo a small UI icon (arrows, check, star, etc.).
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size.
 */
function youngglobes_uicon( $name, $size = 20 ) {
	$paths = array(
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrowUR' => '<path d="M7 17L17 7M9 7h8v8"/>',
		'check'   => '<path d="M4 12l5 5L20 6"/>',
		'star'    => '<path d="M12 2.5l2.9 6 6.6.8-4.9 4.5 1.3 6.5L12 17.8 6.1 20.3l1.3-6.5L2.5 9.3l6.6-.8z" fill="currentColor" stroke="none"/>',
		'bolt'    => '<path d="M13 2L4 14h7l-1 8 9-12h-7z"/>',
		'phone'   => '<path d="M5 3.5h3l1.4 4-2 1.4a12 12 0 0 0 5.3 5.3l1.4-2 4 1.4v3a1.8 1.8 0 0 1-2 1.8A16.5 16.5 0 0 1 3.2 5.5 1.8 1.8 0 0 1 5 3.5z"/>',
		'mail'    => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M3 6.5l9 6 9-6"/>',
		'pin'     => '<path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
	);
	$markup = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['arrow'];
	$size   = absint( $size );
	printf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		$size,
		$markup // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static, trusted SVG markup.
	);
}

/**
 * Return a service / feature line icon as a string (non-echoing variant).
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size.
 * @return string SVG markup.
 */
function youngglobes_get_icon( $name, $size = 24 ) {
	ob_start();
	youngglobes_icon( $name, $size );
	return ob_get_clean();
}

/**
 * Print the post meta line (date + author + read time).
 */
function youngglobes_posted_meta() {
	$read = youngglobes_reading_time( get_the_ID() );
	echo '<span class="posted-on">' . esc_html( get_the_date() ) . '</span>';
	echo '<span class="byline">' . esc_html__( 'by', 'youngglobes' ) . ' ' . esc_html( get_the_author() ) . '</span>';
	if ( $read ) {
		echo '<span class="read-time">' . esc_html( $read ) . '</span>';
	}
}

/**
 * Estimate reading time for a post.
 *
 * @param int $post_id Post ID.
 * @return string e.g. "6 min read".
 */
function youngglobes_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( $content ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	/* translators: %d: number of minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'youngglobes' ), $minutes );
}

/**
 * Output a responsive post thumbnail with a graceful gradient fallback.
 *
 * @param string $size  Image size.
 * @param array  $attr  Image attributes.
 */
function youngglobes_thumbnail( $size = 'youngglobes-card', $attr = array() ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail(
			$size,
			wp_parse_args(
				$attr,
				array(
					'loading' => 'lazy',
					'alt'     => the_title_attribute( array( 'echo' => false ) ),
				)
			)
		);
	} else {
		echo '<span class="yg-thumb-fallback" aria-hidden="true"></span>';
	}
}

/**
 * Output theme pagination using WordPress core markup, brand-styled.
 */
function youngglobes_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( '← Prev', 'youngglobes' ),
			'next_text'          => __( 'Next →', 'youngglobes' ),
			'screen_reader_text' => __( 'Posts navigation', 'youngglobes' ),
			'class'              => 'yg-pagination',
		)
	);
}

/**
 * Print breadcrumbs.
 */
function youngglobes_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	echo '<nav class="yg-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'youngglobes' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'youngglobes' ) . '</a>';

	if ( is_singular( 'resource' ) ) {
		$archive = get_post_type_archive_link( 'resource' );
		echo '<span class="sep">/</span><a href="' . esc_url( $archive ) . '">' . esc_html__( 'Resources', 'youngglobes' ) . '</a>';
		echo '<span class="sep">/</span><span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_singular() ) {
		echo '<span class="sep">/</span><span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_post_type_archive() || is_tax() || is_archive() ) {
		echo '<span class="sep">/</span><span class="current">' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</span>';
	} elseif ( is_search() ) {
		echo '<span class="sep">/</span><span class="current">' . esc_html__( 'Search', 'youngglobes' ) . '</span>';
	}
	echo '</nav>';
}

/**
 * Get a theme option (Customizer) with a sensible default.
 *
 * @param string $key     Setting key.
 * @param string $default Fallback value.
 * @return string
 */
function youngglobes_option( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * Output the first term name for a post in a given taxonomy.
 *
 * @param string $taxonomy Taxonomy slug.
 * @param int    $post_id  Post ID.
 * @return string|null
 */
function youngglobes_first_term( $taxonomy, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, $taxonomy );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0];
	}
	return null;
}
