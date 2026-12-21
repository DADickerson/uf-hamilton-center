<?php 

/************************
*   Custom Post Types   *
************************/

add_action('init', 'create_post_type_courses'); // Add our Courses Custom Post Type
add_action('init', 'create_post_type_people'); // Add our People Custom Post Type
add_action('init', 'create_post_type_events'); // Add our Events Custom Post Type
//add_action('init', 'create_post_type_documents'); // Add our Documents Custom Post Type

// Create Custom Post type for Courses
function create_post_type_courses() {
    register_post_type('courses', // Register Custom Post Type
        array(
        'labels' => array(
            'name' => __('Courses', 'courses'), // Rename these to suit
            'singular_name' => __('Course', 'courses'),
            'add_new' => __('Add New', 'courses'),
            'add_new_item' => __('Add New Course', 'courses'),
            'edit' => __('Edit', 'courses'),
            'edit_item' => __('Edit Course', 'courses'),
            'new_item' => __('New Course', 'courses'),
            'view' => __('View Courses', 'courses'),
            'view_item' => __('View Course', 'courses'),
            'search_items' => __('Search Courses', 'courses'),
            'not_found' => __('No Courses found', 'courses'),
            'not_found_in_trash' => __('No Courses found in Trash', 'courses')
        ),
        'rewrite' => array('slug' => 'course'),
        'public' => true,
        'hierarchical' => true, // Allows your posts to behave like Hierarchy Pages
        'has_archive' => false,
        'supports' => array( 'title', 'page-attributes' ), // Go to Dashboard Custom post for supports
        'can_export' => true, // Allows export in Tools > Export
        'taxonomies' => array(

        ) // Add Category and Post Tags support
    ));
}

// Create Custom Post type for People
function create_post_type_people() {
    register_post_type('people', // Register Custom Post Type
        array(
        'labels' => array(
            'name' => __('People', 'people'), // Rename these to suit
            'singular_name' => __('Person', 'people'),
            'add_new' => __('Add New', 'people'),
            'add_new_item' => __('Add New Person', 'people'),
            'edit' => __('Edit', 'people'),
            'edit_item' => __('Edit Person', 'people'),
            'new_item' => __('New Person', 'people'),
            'view' => __('View People', 'people'),
            'view_item' => __('View Person', 'people'),
            'search_items' => __('Search People', 'people'),
            'not_found' => __('No People found', 'people'),
            'not_found_in_trash' => __('No People found in Trash', 'people')
        ),
        'rewrite' => array('slug' => 'people'),
        'public' => true,
        'hierarchical' => true, // Allows your posts to behave like Hierarchy Pages
        'has_archive' => false,
        'supports' => array( 'title', 'page-attributes' ), // Go to Dashboard Custom post for supports
        'can_export' => true, // Allows export in Tools > Export
        'taxonomies' => array(

        ) // Add Category and Post Tags support
    ));
}


// Create Custom Post type for Events
function create_post_type_events() {
    register_post_type('events', // Register Custom Post Type
        array(
        'labels' => array(
            'name' => __('Events', 'events'), // Rename these to suit
            'singular_name' => __('Event', 'events'),
            'add_new' => __('Add New', 'events'),
            'add_new_item' => __('Add New Event', 'events'),
            'edit' => __('Edit', 'events'),
            'edit_item' => __('Edit Event', 'events'),
            'new_item' => __('New Event', 'events'),
            'view' => __('View Events', 'events'),
            'view_item' => __('View Event', 'events'),
            'search_items' => __('Search Events', 'events'),
            'not_found' => __('No Event found', 'events'),
            'not_found_in_trash' => __('No Event found in Trash', 'events')
        ),
        'rewrite' => array('slug' => 'events'),
        'public' => true,
        'hierarchical' => true, // Allows your posts to behave like Hierarchy Pages
        'has_archive' => false,
        'supports' => array( 'title', 'page-attributes' ), // Go to Dashboard Custom post for supports
        'can_export' => true, // Allows export in Tools > Export
        'taxonomies' => array(

        ) // Add Category and Post Tags support
    ));
}


// Create Custom Post type for Documents
function create_post_type_documents() {
    register_post_type('documents', // Register Custom Post Type
        array(
        'labels' => array(
            'name' => __('Documents', 'documents'), // Rename these to suit
            'singular_name' => __('Document', 'documents'),
            'add_new' => __('Add New', 'documents'),
            'add_new_item' => __('Add New Document', 'documents'),
            'edit' => __('Edit', 'documents'),
            'edit_item' => __('Edit Document', 'documents'),
            'new_item' => __('New Document', 'documents'),
            'view' => __('View Documents', 'documents'),
            'view_item' => __('View Document', 'documents'),
            'search_items' => __('Search Documents', 'documents'),
            'not_found' => __('No Document found', 'documents'),
            'not_found_in_trash' => __('No Document found in Trash', 'documents')
        ),
        'rewrite' => array('slug' => 'documents'),
        'public' => true,
        'hierarchical' => true, // Allows your posts to behave like Hierarchy Pages
        'has_archive' => false,
        'supports' => array( 'title', 'page-attributes' ), // Go to Dashboard Custom post for supports
        'can_export' => false, // Allows export in Tools > Export
        'taxonomies' => array(

        ) // Add Category and Post Tags support
    ));
}

?>