<?php
/**
 * Prints the search description from Page Settings, unless an SEO plugin already does.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || ! is_singular() || ! function_exists( 'get_field' ) ) {
		return;
	}
	$text = get_field( 'meta_description', get_queried_object_id() );
	if ( $text ) {
		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $text ) ) . '">' . "\n";
	}
}, 2 );
