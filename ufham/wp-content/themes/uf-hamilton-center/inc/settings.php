<?php

/*------------------------------------*\
	Functions
\*------------------------------------*/

// Remove the <div> surrounding the dynamic navigation to cleanup markup
function my_wp_nav_menu_args($args = '') {
    $args['container'] = false;
    return $args;
}

// Remove Injected classes, ID's and Page ID's from Navigation <li> items
function my_css_attributes_filter($var) {
    return is_array($var) ? array() : '';
}

// Remove invalid rel attribute values in the categorylist
function remove_category_rel_from_category_list($thelist) {
    return str_replace('rel="category tag"', 'rel="tag"', $thelist);
}

// Add page slug to body class, love this - Credit: Starkers Wordpress Theme
function add_slug_to_body_class($classes) {
    global $post;
    if (is_home()) {
        $key = array_search('blog', $classes);
        if ($key > -1) { unset($classes[$key]); }
    } elseif (is_page()) {
        $classes[] = sanitize_html_class($post->post_name);
    } elseif (is_singular()) {
        $classes[] = sanitize_html_class($post->post_name);
    }

    return $classes;
}


// Remove wp_head() injected Recent Comment styles
function my_remove_recent_comments_style() {
    global $wp_widget_factory;
    remove_action('wp_head', array(
        $wp_widget_factory->widgets['WP_Widget_Recent_Comments'],
        'recent_comments_style'
    ));
}

// Pagination for paged posts, Page 1, Page 2, Page 3, with Next and Previous Links, No plugin
function alt_wp_pagination() {
    global $wp_query;
    $big = 999999999;
    echo paginate_links(array(
        'base' => str_replace($big, '%#%', get_pagenum_link($big)),
        'format' => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total' => $wp_query->max_num_pages
    ));
}

// Custom Excerpts
// Create 20 Word Callback for Index page Excerpts, call using alt_wp_excerpt('short_excerpt');
function short_excerpt($length) {
    return 22;
}

// Create 40 Word Callback for Custom Post Excerpts, call using alt_wp_excerpt('long_excerpt');
function long_excerpt($length) {
    return 40;
}

// Create the Custom Excerpts callback
function alt_wp_excerpt($length_callback = '', $more_callback = '') {
    global $post;
    if (function_exists($length_callback)) {
        add_filter('excerpt_length', $length_callback);
    }
    if (function_exists($more_callback)) {
        add_filter('excerpt_more', $more_callback);
    }
    $output = get_the_excerpt();
    $output = apply_filters('wptexturize', $output);
    $output = apply_filters('convert_chars', $output);
    $output = '<p>' . $output . '</p>';
    echo $output;
}

// Custom View Article link to Post
function blank_view_article($more) {
    global $post;
    return '... </p><p><a class="uk-button uk-button-primary" href="' . get_permalink($post->ID) . '">' . __('Read More', 'custom') . '</a>';
}

// Remove Admin bar
function remove_admin_bar() {
    return false;
}

// Remove 'text/css' from our enqueued stylesheet
function style_remove($tag) {
    return preg_replace('~\s+type=["\'][^"\']++["\']~', '', $tag);
}

// Remove thumbnail width and height dimensions that prevent fluid images in the_thumbnail
function remove_thumbnail_dimensions( $html ) {
    $html = preg_replace('/(width|height)=\"\d*\"\s/', "", $html);
    return $html;
}

// Custom Gravatar in Settings > Discussion
function custom_gravatar ($avatar_defaults) {
    $myavatar = get_template_directory_uri() . '/img/gravatar.jpg';
    $avatar_defaults[$myavatar] = "Custom Gravatar";
    return $avatar_defaults;
}

// Threaded Comments
function enable_threaded_comments() {
    if (!is_admin()) {
        if (is_singular() AND comments_open() AND (get_option('thread_comments') == 1)) {
            wp_enqueue_script('comment-reply');
        }
    }
}


/*------------------------------------*\
	Actions + Filters + ShortCodes
\*------------------------------------*/

// Add Actions
add_action('get_header', 'enable_threaded_comments'); // Enable Threaded Comments
add_action('widgets_init', 'my_remove_recent_comments_style'); // Remove inline Recent Comment Styles from wp_head()
add_action('init', 'alt_wp_pagination'); // Add our Custom Pagination

// Remove Actions
remove_action('wp_head', 'feed_links_extra', 3); // Display the links to the extra feeds such as category feeds
remove_action('wp_head', 'feed_links', 2); // Display the links to the general feeds: Post and Comment Feed
remove_action('wp_head', 'rsd_link'); // Display the link to the Really Simple Discovery service endpoint, EditURI link
remove_action('wp_head', 'wlwmanifest_link'); // Display the link to the Windows Live Writer manifest file.
remove_action('wp_head', 'index_rel_link'); // Index link
remove_action('wp_head', 'parent_post_rel_link', 10, 0); // Prev link
remove_action('wp_head', 'start_post_rel_link', 10, 0); // Start link
remove_action('wp_head', 'adjacent_posts_rel_link', 10, 0); // Display relational links for the posts adjacent to the current post.
remove_action('wp_head', 'wp_generator'); // Display the XHTML generator that is generated on the wp_head hook, WP version
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
remove_action('wp_head', 'rel_canonical');
remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);

// Add Filters
add_filter('avatar_defaults', 'custom_gravatar'); // Custom Gravatar in Settings > Discussion
add_filter('body_class', 'add_slug_to_body_class'); // Add slug to body class (Starkers build)
add_filter('widget_text', 'do_shortcode'); // Allow shortcodes in Dynamic Sidebar
add_filter('widget_text', 'shortcode_unautop'); // Remove <p> tags in Dynamic Sidebars (better!)
add_filter('wp_nav_menu_args', 'my_wp_nav_menu_args'); // Remove surrounding <div> from WP Navigation
// add_filter('nav_menu_css_class', 'my_css_attributes_filter', 100, 1); // Remove Navigation <li> injected classes (Commented out by default)
// add_filter('nav_menu_item_id', 'my_css_attributes_filter', 100, 1); // Remove Navigation <li> injected ID (Commented out by default)
// add_filter('page_css_class', 'my_css_attributes_filter', 100, 1); // Remove Navigation <li> Page ID's (Commented out by default)
add_filter('the_category', 'remove_category_rel_from_category_list'); // Remove invalid rel attribute
add_filter('the_excerpt', 'shortcode_unautop'); // Remove auto <p> tags in Excerpt (Manual Excerpts only)
add_filter('the_excerpt', 'do_shortcode'); // Allows Shortcodes to be executed in Excerpt (Manual Excerpts only)
add_filter('excerpt_more', 'blank_view_article'); // Add 'View Article' button instead of [...] for Excerpts
//add_filter('show_admin_bar', 'remove_admin_bar'); // Remove Admin bar
add_filter('style_loader_tag', 'style_remove'); // Remove 'text/css' from enqueued stylesheet
add_filter('post_thumbnail_html', 'remove_thumbnail_dimensions', 10); // Remove width and height dynamic attributes to thumbnails
add_filter('image_send_to_editor', 'remove_thumbnail_dimensions', 10); // Remove width and height dynamic attributes to post images

// Remove Filters
remove_filter('the_excerpt', 'wpautop'); // Remove <p> tags from Excerpt altogether

// Shortcodes
add_shortcode('shortcode_demo', 'shortcode_demo'); // You can place [shortcode_demo] in Pages, Posts now.
add_shortcode('shortcode_demo_2', 'shortcode_demo_2'); // Place [shortcode_demo_2] in Pages, Posts now.

// Shortcodes above would be nested like this -
// [shortcode_demo] [shortcode_demo_2] Here's the page title! [/shortcode_demo_2] [/shortcode_demo]


/*------------------------------------*\
	ShortCode Functions
\*------------------------------------*/

// Shortcode Demo with Nested Capability
function shortcode_demo($atts, $content = null) {
    return '<div class="shortcode-demo">' . do_shortcode($content) . '</div>'; // do_shortcode allows for nested Shortcodes
}

// Shortcode Demo with simple <h2> tag
function shortcode_demo_2($atts, $content = null) {
    return '<h2>' . $content . '</h2>';
}


//Hide Author Names
add_action('template_redirect', 'bwp_template_redirect');
function bwp_template_redirect() {
	if (is_author()) {
		wp_redirect( home_url() ); exit;
	}
}


/*------------------------------------*\
	CF7 hooks
\*------------------------------------*/

add_action( 'wpcf7_before_send_mail', 'wpcf7_before_send_mail_function'); 
function wpcf7_before_send_mail_function($contact_form) {
		
	// form id
	$form_id = $contact_form->id();

	// Not my desired form? bail
    if ( $form_id !== 649 && $form_id !== 685 && $form_id !== 4801) { /// 649 = contact us; 685 = email signup;4801 = referral program
        return;	
	}
	
	$submission = WPCF7_Submission::get_instance();
	$posted_data = $submission->get_posted_data();
	
	// get submitted fields values
	$first = $posted_data['FirstName']; 
    $last = $posted_data['LastName'];
    $email = $posted_data['Emails-Primary'];
		
	if ( $form_id == 649 ) { 
		$phone = $posted_data['Phones-Home']; 	
		$community = $posted_data['community-interested'][0];		
	}
	if ( $form_id == 685) { 
		$phone = ''; 	
		$community = ''; 	
	}	
	if ( $form_id == 4801 ) { 
		$phone = $posted_data['Phones-Home']; 	
		$community = $posted_data['Questions-42663'][0];		
	}	
	
	$street = 'Not Provided';
	$city = 'Not Provided';
	$state = 'Not Provided';
	$zip = 'Not Provided';
	
	// correct community entry
	if ( $community == "Harper’s Mill" ) {
		 $community == 'Harpers Mill';
	}
		
	// file path to output files
	$filePath = $_SERVER["DOCUMENT_ROOT"].'/eleads-xml-files/LifeStyle-' . time() . '.xml';
	
	// file name for sending to eLeads
	$destinationFile = 'LifeStyle-' . time() . '.xml';

	ob_start();
	
echo '<'.'?xml version="1.0" encoding="utf-8"'.'?'.">\n";
?>
<RootNode>
 <Lead>
  <Contact FirstName="<?php echo $first;?>" LastName="<?php echo $last;?>" Email="<?php echo $email;?>" Phone="<?php echo $phone;?>" StreetAddress="<?php echo $street;?>" City="<?php echo $city;?>" State="<?php echo $state;?>" PostalCode="<?php echo $zip;?>" /> 
  <PropertyInterest BuilderName="Lifestyle" CommunityName="<?php echo $community;?>" /> 
  </Lead>
</RootNode>
<?php

	$contents = ob_get_contents();  // put the buffer into a variable
	ob_end_clean(); // end capture

	// write output to file
	$feedOutput = $contents;
	$fp = fopen($filePath, 'w');
	fwrite($fp, $feedOutput);
	fclose($fp);

	// server login credentials
	$ftp_server = 'ftp.ssazure.net';
	$ftp_user_name = 'Lifestyle';
	$ftp_user_pass = 'Lifestyle618';

	// connect to server
	$conn_id = ftp_connect($ftp_server); 
	$login_result = ftp_login($conn_id, $ftp_user_name, $ftp_user_pass); 
	
	// change directories at server
	ftp_chdir($conn_id, "/Eleads");
	
	if ((!$conn_id) || (!$login_result)) { 

		//echo "FTP connection has failed to " . $ftp_server . "<br />";
		//echo "Attempted to connect to $ftp_server for user $ftp_user_name<br />"; 
		exit; 

	} else {

		//echo "Connected to $ftp_server, for user $ftp_user_name<br />";
		ftp_pasv($conn_id, true);	
		
		// upload output file to server via ftp
		$upload = ftp_put($conn_id, $destinationFile, $filePath, FTP_BINARY);

		if (!$upload) {
			//echo "FTP upload has failed!";
		} else {
			//echo "Uploaded feed to $ftp_server as $destinationFile";
		}
	}
	
	// close connection
	ftp_close($conn_id);
	
	//ob_start();
	//echo '$posted_data<pre>';
	//print_r($posted_data);
	//echo '$posted_data</pre>';	
		
    //ob_end_clean(); // end capture
	//$output = ob_get_contents();
	//error_log($output);	

	return;
}
