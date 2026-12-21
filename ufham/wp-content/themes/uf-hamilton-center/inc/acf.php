<?php 

/*ACF*/

// 1. customize ACF path
if(file_exists(get_template_directory() . '/inc/acf/acf.php') && !function_exists("my_acf_theme_settings_path")) {
	add_filter('acf/settings/path', 'my_acf_theme_settings_path');

 
	function my_acf_theme_settings_path( $path ) {
	 
		// update path
		$path = get_template_directory() . '/inc/acf/';
		
		// return
		return $path;
		
	}
}
	 

// 2. customize ACF dir
if(file_exists(get_template_directory() . '/inc/acf/acf.php') && !function_exists("my_acf_theme_settings_dir")) {
	add_filter('acf/settings/dir', 'my_acf_theme_settings_dir');
	 
	function my_acf_theme_settings_dir( $dir ) {
	 
		// update path
		$dir = get_template_directory_uri() . '/inc/acf/';
		
		// return
		return $dir;
		
	}
}
 

// 3. Hide ACF field group menu item
add_filter('acf/settings/show_admin', 'my_acf_show_admin');
function my_acf_show_admin($show) {
	// provide a list of usernames who can edit custom field definitions here
	$admins = array( 
		'master'
	);

	// get the current user
	$current_user = wp_get_current_user();

	return (in_array($current_user->user_login, $admins));
}


// 4. Include ACF
// ACF Pro is a paid plugin and is not included in this repository: install it as a normal plugin.
if ( file_exists( get_template_directory() . '/inc/acf/acf.php' ) ) {
	include_once( get_template_directory() . '/inc/acf/acf.php' );
}


// 5. Create options page
if( function_exists('acf_add_options_page') ) {
	$page = acf_add_options_page(array(
		'page_title' 	=> 'Global Elements',
		'menu_title' 	=> 'Global',
		'menu_slug' 	=> 'global-elements',
		'capability' 	=> 'edit_posts',
		'position' 		=> 40,
		'redirect' 		=> false
	));
}


// 6. Making dashboard icons
function add_menu_icons_styles2(){
?>

<style>
#adminmenu #menu-posts-events div.wp-menu-image:before { content: "\f145"; }
#adminmenu #menu-posts-people div.wp-menu-image:before { content: "\f336"; }
#adminmenu #menu-posts-courses div.wp-menu-image:before { content: "\f481"; }
#adminmenu #menu-posts-documents div.wp-menu-image:before { content: "\f497"; }
</style>

<?php
}
add_action( 'admin_head', 'add_menu_icons_styles2' );

?>