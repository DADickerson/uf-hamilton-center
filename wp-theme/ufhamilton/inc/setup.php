<?php
/**
 * Theme setup: supports, content types, stylesheets and scripts.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
} );

add_action( 'init', function () {
	foreach ( dd_post_types() as $type => $plural ) {
		register_post_type( $type, array(
			'label'        => ucfirst( $plural ),
			'labels'       => array( 'name' => ucfirst( $plural ), 'singular_name' => ucfirst( $type ) ),
			'public'       => true,
			'show_in_rest' => true,
			'has_archive'  => false,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'revisions' ),
			'menu_icon'    => 'person' === $type ? 'dashicons-groups' : 'dashicons-calendar-alt',
		) );
	}
} );

add_action( 'after_switch_theme', 'flush_rewrite_rules' );

add_action( 'wp_enqueue_scripts', function () {
	// Pages are built from sections, so the block editor styles are not needed.
	foreach ( array( 'wp-block-library', 'global-styles', 'classic-theme-styles' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
	$files = dd_theme_files();
	$prev  = array();
	foreach ( $files['styles'] as $i => $file ) {
		wp_enqueue_style( "dd-style-$i", dd_file_url( $file ), $prev, dd_file_version( $file ) );
		$prev = array( "dd-style-$i" );
	}
	foreach ( array( 'head_scripts', 'footer_scripts' ) as $where ) {
		$prev = array();
		foreach ( $files[ $where ] as $i => $file ) {
			wp_enqueue_script( "dd-$where-$i", dd_file_url( $file ), $prev, dd_file_version( $file ), 'footer_scripts' === $where );
			$prev = array( "dd-$where-$i" );
		}
	}
}, 20 );

function dd_file_url( $file ) {
	return preg_match( '#^https?://#', $file ) ? $file : dd_asset( $file );
}

/** Uses the file's own date, so browsers fetch a new copy after each change. */
function dd_file_version( $file ) {
	$path = get_template_directory() . '/assets/' . $file;
	return is_file( $path ) ? (string) filemtime( $path ) : null;
}

/** The front page keeps only the "home" class, as in the original build. */
add_filter( 'body_class', function ( $classes ) {
	return is_front_page() ? array_values( array_diff( $classes, array( 'page' ) ) ) : $classes;
} );

/** Administrators may upload SVG logos and icons. */
add_filter( 'upload_mimes', function ( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
} );
