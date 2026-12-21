<?php
/**
 * UF Hamilton Center theme.
 */

defined( 'ABSPATH' ) || exit;

/** Stylesheets and scripts, in the order the design needs them. Local files live in assets/. */
function dd_theme_files() {
	return array(
		'styles' => array(
			'css/uikit.min.css',
			'css/layout.css',
		),
		'head_scripts' => array(
			'js/jquery.js',
			'js/uikit.min.js',
			'js/uikit-icons.min.js',
		),
		'footer_scripts' => array(
			'js/scripts.js',
			'js/site.js',
		),
	);
}

/** Extra content types, all built from the same sections as pages. */
function dd_post_types() {
	return array( 'person' => 'People',  'event' => 'Events' );
}

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/fields.php';
require get_template_directory() . '/inc/acf.php';
require get_template_directory() . '/inc/forms.php';
require get_template_directory() . '/inc/import.php';
require get_template_directory() . '/inc/meta-description.php';
