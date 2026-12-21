<?php
/**
 * Small helpers the section templates use to print fields safely.
 */

defined( 'ABSPATH' ) || exit;

/** Prints every section of a page. Returns false when the page has none. */
function dd_render_sections( $post_id = false ) {
	if ( ! function_exists( 'have_rows' ) || ! have_rows( 'page_sections', $post_id ) ) {
		return false;
	}
	while ( have_rows( 'page_sections', $post_id ) ) {
		the_row();
		get_template_part( 'template-parts/sections/' . str_replace( '_', '-', get_row_layout() ) );
	}
	return true;
}

/** Text that may hold simple formatting (bold, italics, links, line breaks). */
function dd_text( $name ) {
	echo wp_kses_post( (string) get_sub_field( $name ) );
}

function dd_attr( $name ) {
	echo esc_attr( (string) get_sub_field( $name ) );
}

function dd_url( $name ) {
	echo esc_url( (string) get_sub_field( $name ) );
}

function dd_link_url( $name ) {
	$link = get_sub_field( $name );
	echo esc_url( is_array( $link ) ? $link['url'] : '' );
}

function dd_link_title( $name ) {
	$link = get_sub_field( $name );
	echo esc_html( is_array( $link ) ? $link['title'] : '' );
}

function dd_image( $name ) {
	$id = (int) get_sub_field( $name );
	echo esc_url( $id ? (string) wp_get_attachment_url( $id ) : '' );
}

function dd_alt( $name ) {
	$id = (int) get_sub_field( $name );
	echo esc_attr( $id ? (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) : '' );
}

/** URL of a file in the theme's assets folder. */
function dd_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . str_replace( '%2F', '/', rawurlencode( $path ) );
}

/** URL of an imported page, found by the name of the static page it came from. */
function dd_page_url( $source ) {
	static $urls = array();
	if ( 'index' === $source ) {
		return home_url( '/' );
	}
	if ( ! isset( $urls[ $source ] ) ) {
		$id              = dd_imported_id( $source );
		$urls[ $source ] = $id ? get_permalink( $id ) : home_url( '/' . sanitize_title( $source ) . '/' );
	}
	return $urls[ $source ];
}

function dd_imported_id( $source ) {
	$found = get_posts( array(
		'post_type'   => array_merge( array( 'page', 'post' ), array_keys( dd_post_types() ) ),
		'post_status' => 'any',
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => '_dd_source', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'  => $source, // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	return $found ? (int) $found[0] : 0;
}

/** Whether the page being viewed leaves out the shared header or footer (Page Settings). */
function dd_hide( $part ) {
	return is_singular() && function_exists( 'get_field' ) && get_field( 'hide_' . $part, get_queried_object_id() );
}

/** Marks the menu item of the page being viewed. */
function dd_mark_current( $html ) {
	if ( ! is_singular() ) {
		return $html;
	}
	$url = is_front_page() ? home_url( '/' ) : get_permalink( get_queried_object_id() );
	return preg_replace_callback( '/<li(\s[^>]*)?>(?=\s*<a\b[^>]*href="' . preg_quote( esc_url( $url ), '/' ) . '")/', function ( $m ) {
		$attrs = isset( $m[1] ) ? $m[1] : '';
		return false !== strpos( $attrs, 'class="' ) ? '<li' . str_replace( 'class="', 'class="uk-active ', $attrs ) . '>' : '<li class="uk-active"' . $attrs . '>';
	}, $html );
}
