<?php
/**
 * Registers the ACF Pro fields listed in inc/fields.php.
 *
 * Keys come from names: field_dd_{group}_{parent}_{name}. Renaming a field in
 * inc/fields.php therefore disconnects the content already saved in it.
 */

defined( 'ABSPATH' ) || exit;

/**
 * One field. $extra depends on the type: the sub fields of a repeater, the default of a
 * design setting, or a sample of the original text shown as a hint.
 */
function dd_f( $type, $name, $label, $extra = null ) {
	$field = array( 'type' => $type, 'name' => $name, 'label' => $label );
	switch ( $type ) {
		case 'repeater':
			$field += array( 'layout' => 'block', 'button_label' => 'Add row', 'sub_fields' => $extra );
			foreach ( $extra as $sub ) {
				if ( in_array( $sub['type'], array( 'text', 'textarea', 'link' ), true ) ) {
					$field['collapsed'] = $sub['name']; // Turned into a key by dd_keyify().
					break;
				}
			}
			break;
		case 'image':
			$field += array( 'return_format' => 'id', 'preview_size' => 'medium' );
			break;
		case 'link':
			$field += array( 'return_format' => 'array' );
			break;
		case 'textarea':
			$field += array( 'rows' => 3, 'new_lines' => '' );
			break;
		case 'wysiwyg':
			$field += array( 'media_upload' => 0, 'toolbar' => 'full' );
			break;
		case 'attr':
			$field['type'] = 'text';
			$field += array( 'default_value' => (string) $extra, 'instructions' => 'Design setting. New rows start with the usual value.', 'wrapper' => array( 'width' => 50 ) );
			$extra = null;
			break;
	}
	if ( is_string( $extra ) && '' !== $extra ) {
		$field['instructions'] = 'Originally: ' . esc_html( $extra );
	}
	return $field;
}

function dd_keyify( array $fields, $prefix ) {
	foreach ( $fields as $i => $field ) {
		$key                 = $prefix . '_' . $field['name'];
		$fields[ $i ]['key'] = 'field_' . $key;
		if ( ! empty( $field['sub_fields'] ) ) {
			$fields[ $i ]['sub_fields'] = dd_keyify( $field['sub_fields'], $key );
		}
		if ( ! empty( $field['collapsed'] ) ) {
			$fields[ $i ]['collapsed'] = 'field_' . $key . '_' . $field['collapsed'];
		}
	}
	return $fields;
}

add_action( 'acf/init', function () {
	$layouts = array();
	foreach ( dd_section_layouts() as $name => $layout ) {
		$layouts[ 'layout_dd_' . $name ] = array(
			'key'        => 'layout_dd_' . $name,
			'name'       => $name,
			'label'      => $layout['label'],
			'display'    => 'block',
			'sub_fields' => dd_keyify( $layout['fields'], 'dd_section_' . $name ),
		);
	}
	$where = array();
	foreach ( array_merge( array( 'page', 'post' ), array_keys( dd_post_types() ) ) as $type ) {
		$where[] = array( array( 'param' => 'post_type', 'operator' => '==', 'value' => $type ) );
	}

	acf_add_local_field_group( array(
		'key'            => 'group_dd_page',
		'title'          => 'Page Sections',
		'location'       => $where,
		'hide_on_screen' => array( 'the_content' ),
		'fields'         => array(
			array(
				'key'          => 'field_dd_page_sections',
				'name'         => 'page_sections',
				'label'        => 'Sections',
				'type'         => 'flexible_content',
				'instructions' => 'Add, remove, duplicate or drag sections into any order.',
				'button_label' => 'Add section',
				'layouts'      => $layouts,
			),
		),
	) );

	acf_add_local_field_group( array(
		'key'      => 'group_dd_settings',
		'title'    => 'Page Settings',
		'location' => $where,
		'position' => 'side',
		'fields'   => array(
			array( 'key' => 'field_dd_meta_description', 'name' => 'meta_description', 'label' => 'Search description', 'type' => 'textarea', 'rows' => 4, 'instructions' => 'One or two sentences shown in search results.' ),
			array( 'key' => 'field_dd_hide_header', 'name' => 'hide_header', 'label' => 'Hide the site header', 'type' => 'true_false', 'ui' => 1 ),
			array( 'key' => 'field_dd_hide_footer', 'name' => 'hide_footer', 'label' => 'Hide the site footer', 'type' => 'true_false', 'ui' => 1 ),
		),
	) );

	acf_add_options_page( array( 'page_title' => 'Site Settings', 'menu_slug' => 'dd-settings', 'icon_url' => 'dashicons-admin-customizer', 'capability' => 'edit_theme_options' ) );

	$groups = array();
	foreach ( array( 'header' => dd_header_fields(), 'footer' => dd_footer_fields() ) as $name => $fields ) {
		if ( $fields ) {
			$groups[] = array( 'key' => "field_dd_{$name}_tab", 'name' => '', 'label' => ucfirst( $name ), 'type' => 'tab' );
			$groups[] = array( 'key' => "field_dd_$name", 'name' => $name, 'label' => ucfirst( $name ), 'type' => 'group', 'layout' => 'block', 'sub_fields' => dd_keyify( $fields, "dd_$name" ) );
		}
	}
	$groups[] = array( 'key' => 'field_dd_forms_tab', 'name' => '', 'label' => 'Forms', 'type' => 'tab' );
	$groups[] = array( 'key' => 'field_dd_form_email', 'name' => 'form_email', 'label' => 'Send form entries to', 'type' => 'email', 'instructions' => 'Leave empty to use the site administrator’s address. Every entry is also saved under Form Entries.' );
	acf_add_local_field_group( array(
		'key'      => 'group_dd_options',
		'title'    => 'Site Settings',
		'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'dd-settings' ) ) ),
		'fields'   => $groups,
	) );
} );

/** Sections are edited in the classic screen, where ACF has the full width. */
add_filter( 'use_block_editor_for_post_type', function ( $use, $type ) {
	return in_array( $type, array_merge( array( 'page', 'post' ), array_keys( dd_post_types() ) ), true ) ? false : $use;
}, 10, 2 );

/** The collapsed row and "Add section" lists show the section's own heading. */
add_filter( 'acf/fields/flexible_content/layout_title/name=page_sections', function ( $title ) {
	$heading = get_sub_field( 'heading' );
	return $heading && is_string( $heading ) ? $title . ' <span style="opacity:.6">&ndash; ' . esc_html( wp_trim_words( wp_strip_all_tags( $heading ), 8 ) ) . '</span>' : $title;
} );

add_action( 'admin_notices', function () {
	if ( ! function_exists( 'acf_add_options_page' ) && current_user_can( 'activate_plugins' ) ) {
		echo '<div class="notice notice-error"><p>This theme needs the <strong>Advanced Custom Fields PRO</strong> plugin. Install and activate it to see and edit the page sections.</p></div>';
	}
} );
