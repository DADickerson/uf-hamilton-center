<?php

/*------------------------------------*\
	Theme Support
\*------------------------------------*/
// Hook into the 'acf/load_field' filter
add_filter('acf/load_field', 'populate_select_field');

function populate_select_field($field) {
    // Check if the field is the select field you want to populate
    if ($field['key'] === 'field_65ce80bec128c') {
        // Get the values of the checkbox field from another field group
        $checkbox_values = get_field_object('field_65b81f1718861');

        // Initialize an empty array to store the select options
        $options = array();

        // Loop through the checkbox values and add them as options
        if ($checkbox_values && is_array($checkbox_values)) {
            foreach ($checkbox_values['choices'] as $value) {
                $options[$value] = $value; // Assuming the value is the same as the label
            }
        }

        // Set the select field options
        $field['choices'] = $options;
    }

    return $field;
}


add_action('wp_ajax_load_more_posts', 'load_more_posts');
add_action('wp_ajax_nopriv_load_more_posts', 'load_more_posts');

function load_more_posts() {
	$offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;
	$num_posts = 3;
	
    $args = array(
        'posts_per_page' => $num_posts,
        'post_status' => 'publish',
        'offset' => $offset,
    );
    $query = new WP_Query($args);
	
	$has_more_posts = $query->found_posts > ($offset + $num_posts);
    
    ob_start();
    if ($query->have_posts()) : ?>
    <div class="uk-grid-small" uk-grid>
        <?php while ($query->have_posts()) : $query->the_post();?>
        	<div class="post uk-width-1-3@m">
				<div class="uk-cover-container uk-background-primary">
					<canvas width="300" height="370"></canvas>
					
					<?php if(get_the_post_thumbnail_url(get_the_ID())): ?>
					<img src="<?php echo get_the_post_thumbnail_url(get_the_ID(),'full'); ?>" alt="" uk-cover />
					<?php endif; ?>
					
					<div class="uk-position-bottom overlay-card uk-padding">
						<div class="uk-width-1-1@m">
							<div class="date"><?php the_time('F j, Y'); ?></div>
							<div class="uk-text-large lh2"><?php the_title(); ?></div>
						</div>
					</div>
					
					<a href="<?php echo get_permalink(); ?>" class="uk-position-cover"></a>
				</div>
			</div>
        	
        <?php endwhile; ?>
    </div>
    <?php endif;
    $html = ob_get_clean();

    $response = array(
        'html' => $html,
        'hasMore' => $has_more_posts,
    );
    wp_send_json($response);
}

function upload_svg_files( $allowed ) {
    if ( !current_user_can( 'manage_options' ) )
        return $allowed;
    $allowed['svg'] = 'image/svg+xml';
    return $allowed;
}
add_filter( 'upload_mimes', 'upload_svg_files');

/*
* Callback function to filter the MCE settings
*/
function wpb_mce_buttons_2($buttons) {
	array_unshift($buttons, 'styleselect');
	return $buttons;
}
add_filter('mce_buttons_2', 'wpb_mce_buttons_2');

function my_mce_before_init_insert_formats( $init_array ) {  
    $style_formats = array(  
        array(  
            'title' => 'Primary Text', 
            'classes' => 'uk-text-primary',
            'block' => 'span',  
            'wrapper' => true,
             
        ),
        array(  
            'title' => 'Secondary Text', 
            'classes' => 'uk-text-secondary',
            'block' => 'span',  
            'wrapper' => true,
             
        ),
         array(  
            'title' => 'Primary Button', 
            'classes' => 'uk-button uk-button-primary',
            'block' => 'span',  
            'wrapper' => true,
             
        ),
        array(  
            'title' => 'Secondary Button', 
            'classes' => 'uk-button uk-button-secondary',
            'block' => 'span',  
            'wrapper' => true,
             
        ),
    );  
    // Insert the array, JSON ENCODED, into 'style_formats'
    $init_array['style_formats'] = json_encode( $style_formats );  
     
    return $init_array;  
   
} 
// Attach callback to 'tiny_mce_before_init' 
add_filter( 'tiny_mce_before_init', 'my_mce_before_init_insert_formats' ); 

if (!isset($content_width)) {
    $content_width = 1000;
}

// allow SVG uploads
function my_myme_types($mime_types){
    $mime_types['svg'] = 'image/svg+xml'; //Adding svg extension
    $mime_types['mobi'] = 'application/octet-stream'; //Adding ebook
    return $mime_types;
}
add_filter('upload_mimes', 'my_myme_types', 1, 1);


// allow admin styles
add_action('admin_enqueue_scripts', function(){
  if(is_admin()){
    add_editor_style(get_template_directory_uri().'/admin-style.css');
  }
});


if (function_exists('add_theme_support')) {
    // Add Menu Support
    add_theme_support('menus');

    // Add Thumbnail Theme Support
    add_theme_support('post-thumbnails');
    add_image_size('listing', 600, 400, true); // Listing Thumbnail
	add_image_size('hero', 1600, 860, true); // Page Title Hero

    update_option( 'thumbnail_size_w', 300 );
    update_option( 'thumbnail_size_h', 300 );

    update_option( 'medium_size_w', 600 );
    update_option( 'medium_size_h', 0 );

    update_option( 'large_size_w', 1024 );
    update_option( 'large_size_h', 0 );
	
	add_filter('intermediate_image_sizes', function($sizes) {
	    return array_diff($sizes, ['medium_large', '1536x1536', '2048x2048']);
	});

    // Enables post and comment RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Localisation Support
    load_theme_textdomain('custom', get_template_directory() . '/languages');
}


// If Dynamic Sidebar Exists
if (function_exists('register_sidebar')) {
    // Define Sidebar Widget Area 1
    register_sidebar(array(
        'name' => __('General Sidebar', 'custom'),
        'description' => __('Only shown on general content pages', 'custom'),
        'id' => 'widget-area-1',
        'before_widget' => '<div id="%1$s" class="%2$s uk-margin">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="uk-text-secondary">',
        'after_title' => '</h3>'
    ));

    register_sidebar(array(
        'name' => __('Blog Sidebar', 'custom'),
        'description' => __('Only shown on blog pages', 'custom'),
        'id' => 'widget-area-2',
        'before_widget' => '<div id="%1$s" class="%2$s uk-margin">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="uk-text-secondary">',
        'after_title' => '</h3>'
    ));
}



// Load scripts (header.php)
add_action('init', 'header_scripts'); // Add Custom Scripts to wp_head
function header_scripts() {
    if ($GLOBALS['pagenow'] != 'wp-login.php' && !is_admin()) {
        //wp_register_script('scripts', get_template_directory_uri() . '/js/scripts.js', array(), '1.0.0'); // Custom scripts
        //wp_enqueue_script('scripts'); // Enqueue it!
    }
}

// Load conditional scripts
add_action('wp_print_scripts', 'conditional_scripts'); // Add Conditional Page Scripts
function conditional_scripts() {
    if (is_page('pagenamehere')) {
        //wp_register_script('scriptname', get_template_directory_uri() . '/js/scriptname.js', array('jquery'), '1.0.0'); // Conditional script(s)
        //wp_enqueue_script('scriptname'); // Enqueue it!
    }
}

// Load styles
add_action('wp_enqueue_scripts', 'styles'); // Add Theme Stylesheet
function styles() {
    //wp_register_style('base', get_template_directory_uri() . '/stylesheets/base.css', array(), '1.0', 'all');
    //wp_enqueue_style('base'); // Enqueue it!

}

?>