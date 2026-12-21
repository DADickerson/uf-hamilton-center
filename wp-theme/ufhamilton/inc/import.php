<?php
/**
 * Tools > Import Site Content: one click loads inc/content.json into WordPress
 * (images, pages with their sections, header and footer).
 *
 * Safe to run again: pages that were already imported are left alone.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_management_page( 'Import Site Content', 'Import Site Content', 'manage_options', 'dd-import', 'dd_import_screen' );
} );

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( get_option( 'dd_imported_' . get_template() ) || ! current_user_can( 'manage_options' ) || ( $screen && 'tools_page_dd-import' === $screen->id ) ) {
		return;
	}
	printf( '<div class="notice notice-info"><p>The theme is active. <a href="%s">Import the site content</a></p></div>', esc_url( admin_url( 'tools.php?page=dd-import' ) ) );
} );

function dd_import_screen() {
	echo '<div class="wrap"><h1>Import Site Content</h1>';
	$report = get_transient( 'dd_import_report' );
	if ( $report ) {
		delete_transient( 'dd_import_report' );
		echo '<div class="notice notice-success"><ul>';
		foreach ( $report as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul></div>';
	}
	echo '<p>This adds the pages, sections, images, header and footer of the original build, and sets the home page. The WordPress sample post and sample page go to the trash.</p>';
	echo '<p>Pages that were imported before are left alone, so your edits are safe.</p>';
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		echo '<div class="notice notice-error inline"><p>Activate Advanced Custom Fields PRO first.</p></div>';
	} else {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="dd_import">';
		wp_nonce_field( 'dd_import' );
		submit_button( 'Import content' );
		echo '</form>';
	}
	echo '</div>';
}

add_action( 'admin_post_dd_import', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You are not allowed to do that.', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'dd_import' );
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		wp_die( 'Activate Advanced Custom Fields PRO first.' );
	}
	set_transient( 'dd_import_report', dd_import(), 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'tools.php?page=dd-import' ) );
	exit;
} );

/** Adds assets/{path} to the Media Library once and returns its ID. */
function dd_import_image( $path, $alt ) {
	static $done = array();
	$key = $path . '|' . $alt;
	if ( isset( $done[ $key ] ) ) {
		return $done[ $key ];
	}
	$found = get_posts( array(
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => '_dd_file', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'  => get_template() . '|' . $key, // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	if ( $found ) {
		return $done[ $key ] = (int) $found[0];
	}
	$source = get_template_directory() . '/assets/' . $path;
	if ( ! is_file( $source ) ) {
		return $done[ $key ] = 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( basename( $path ) );
	if ( ! $tmp || ! copy( $source, $tmp ) ) {
		return $done[ $key ] = 0;
	}
	$id = media_handle_sideload( array( 'name' => basename( $path ), 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return $done[ $key ] = 0;
	}
	update_post_meta( $id, '_dd_file', wp_slash( get_template() . '|' . $key ) );
	update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $alt ) );
	return $done[ $key ] = (int) $id;
}

/** Turns the page and file placeholders of content.json into real addresses. */
function dd_import_urls( $text ) {
	return preg_replace_callback( '/\{\{(page|asset):([^}]+)\}\}/', function ( $m ) {
		return 'page' === $m[1] ? dd_page_url( $m[2] ) : dd_asset( rawurldecode( $m[2] ) );
	}, $text );
}

function dd_import_value( $value, &$missing ) {
	if ( is_string( $value ) ) {
		return dd_import_urls( $value );
	}
	if ( ! is_array( $value ) ) {
		return $value;
	}
	if ( isset( $value['$img'] ) ) {
		$id = dd_import_image( $value['$img'], $value['alt'] );
		if ( ! $id ) {
			$missing[ $value['$img'] ] = 1;
		}
		return $id ? $id : '';
	}
	if ( isset( $value['$link'] ) ) {
		return array( 'title' => $value['$link']['title'], 'url' => dd_import_urls( $value['$link']['url'] ), 'target' => '' );
	}
	foreach ( $value as $key => $item ) {
		$value[ $key ] = dd_import_value( $item, $missing );
	}
	return $value;
}

function dd_import() {
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 900 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	$data    = json_decode( file_get_contents( get_template_directory() . '/inc/content.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$report  = array();
	$missing = array();

	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
		$report[] = 'Permalinks set to "Post name".';
	}
	foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $slug => $type ) {
		$sample = get_page_by_path( $slug, OBJECT, $type );
		if ( $sample && 'publish' === $sample->post_status ) {
			wp_trash_post( $sample->ID );
		}
	}

	// All pages first, so that links between them can be resolved.
	$new = array();
	foreach ( $data['pages'] as $source => $page ) {
		$source = (string) $source;
		$id     = dd_imported_id( $source );
		if ( $id ) {
			// An import that was cut off halfway picks up where it stopped.
			if ( ! get_post_meta( $id, '_dd_done', true ) ) {
				$new[ $source ] = $id;
			}
			continue;
		}
		$id = wp_insert_post( wp_slash( array(
			'post_type'   => $page['type'],
			'post_status' => 'publish',
			'post_title'  => $page['title'],
			'post_name'   => $page['slug'],
			'meta_input'  => array( '_dd_source' => $source ),
		) ), true );
		if ( is_wp_error( $id ) ) {
			$report[] = $page['title'] . ': ' . $id->get_error_message();
			continue;
		}
		$new[ $source ] = $id;
	}
	foreach ( $new as $source => $id ) {
		$page = $data['pages'][ $source ];
		update_field( 'field_dd_page_sections', dd_import_value( $page['sections'], $missing ), $id );
		update_field( 'field_dd_meta_description', $page['excerpt'], $id );
		update_field( 'field_dd_hide_header', $page['hide_header'] ? 1 : 0, $id );
		update_field( 'field_dd_hide_footer', $page['hide_footer'] ? 1 : 0, $id );
		update_post_meta( $id, '_dd_done', 1 );
	}
	$report[] = count( $new ) . ' pages and posts added.';

	if ( ! get_option( 'dd_imported_' . get_template() ) ) {
		foreach ( $data['options'] as $name => $value ) {
			if ( $value ) {
				update_field( 'field_dd_' . $name, dd_import_value( $value, $missing ), 'option' );
			}
		}
		$home = dd_imported_id( $data['front'] );
		if ( $home ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home );
		}
		$report[] = 'Header, footer and home page set.';
	}
	foreach ( array_keys( $missing ) as $file ) {
		$report[] = 'Image not found: ' . $file;
	}
	update_option( 'dd_imported_' . get_template(), time(), false );
	flush_rewrite_rules();
	return $report;
}
