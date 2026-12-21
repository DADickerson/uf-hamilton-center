<?php
	
function my_block_enqueue_editor_assets() {
	
  // Enqueue CSS file for block editor
  wp_enqueue_style( 'my-block-editor-css', get_template_directory_uri() . '/css/uikit.min.css', array(), '1.0.0', 'all' );
  wp_enqueue_style( 'my-block-editor-css2', get_template_directory_uri() . '/css/layout.css', array(), '1.0.0', 'all' );

  // Enqueue JS file for block editor
  wp_enqueue_script( 'my-block-editor-js', get_template_directory_uri() . '/js/uikit.min.js', array( 'wp-blocks', 'wp-element' ), '1.0.0', true );
  
}
add_action( 'enqueue_block_editor_assets', 'my_block_enqueue_editor_assets' );	
	
	
function my_acf_blocks_init() {

    // Check function exists.
    if( function_exists('acf_register_block_type') ) {

      // Register a hero block.
      acf_register_block_type(array(
          'name'              => 'hero',
          'title'             => __('Hero'),
          'description'       => __('A custom hero block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/hero.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array(
	      'align' => false,
	      'anchor' => true,
	      'customClassName' => true,
	      'jsx' => true,
	      'mode' => true,
	      'multiple' => true,
	      'reusable' => true
	    ),
      ));
        
      // Register a cta block.
      acf_register_block_type(array(
          'name'              => 'cta',
          'title'             => __('Call to Action'),
          'description'       => __('A custom cta block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/cta.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array(
	      'align' => false,
	      'anchor' => true,
	      'customClassName' => true,
	      'jsx' => true,
	      'mode' => true,
	      'multiple' => true,
	      'reusable' => true
	    ),
      ));
        
      // Register a content block.
      acf_register_block_type(array(
          'name'              => 'content',
          'title'             => __('Content'),
          'description'       => __('A custom content block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/content.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array(
	      'align' => false,
	      'anchor' => true,
	      'customClassName' => true,
	      'jsx' => true,
	      'mode' => true,
	      'multiple' => true,
	      'reusable' => true
	    ),
      ));
        
      // Register a courses block.
      acf_register_block_type(array(
          'name'              => 'courses',
          'title'             => __('Courses'),
          'description'       => __('A custom courses block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/courses.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array(
	      'align' => false,
	      'anchor' => true,
	      'customClassName' => true,
	      'jsx' => true,
	      'mode' => true,
	      'multiple' => true,
	      'reusable' => true
	    ),
      ));
        
      // Register a news block.
      acf_register_block_type(array(
          'name'              => 'news',
          'title'             => __('News'),
          'description'       => __('A custom news block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/news.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array(
	      'align' => false,
	      'anchor' => true,
	      'customClassName' => true,
	      'jsx' => true,
	      'mode' => true,
	      'multiple' => true,
	      'reusable' => true
	    ),
      ));
        
      // Register a events block.
      acf_register_block_type(array(
          'name'              => 'events',
          'title'             => __('Events'),
          'description'       => __('A custom events block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/events.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array(
	      'align' => false,
	      'anchor' => true,
	      'customClassName' => true,
	      'jsx' => true,
	      'mode' => true,
	      'multiple' => true,
	      'reusable' => true
	    ),
      ));
        
      // Register a featured events block.
      acf_register_block_type(array(
          'name'              => 'featured-events',
          'title'             => __('Featured Events'),
          'description'       => __('A custom featured events block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/featured-events.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array(
	      'align' => false,
	      'anchor' => true,
	      'customClassName' => true,
	      'jsx' => true,
	      'mode' => true,
	      'multiple' => true,
	      'reusable' => true
	    ),
      ));
        
      // Register a people block.
      acf_register_block_type(array(
          'name'              => 'people',
          'title'             => __('People'),
          'description'       => __('A custom people block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/people.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array(
	      'align' => false,
	      'anchor' => true,
	      'customClassName' => true,
	      'jsx' => true,
	      'mode' => true,
	      'multiple' => true,
	      'reusable' => true
	    ),
      ));
        
      // Register a faqs block.
      acf_register_block_type(array(
          'name'              => 'faqs',
          'title'             => __('Frequently Asked Questions'),
          'description'       => __('A custom faqs block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/faqs.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array(
	      'align' => false,
	      'anchor' => true,
	      'customClassName' => true,
	      'jsx' => true,
	      'mode' => true,
	      'multiple' => true,
	      'reusable' => true
	    ),
      ));
        
      // Register a Resource Library block.
      acf_register_block_type(array(
          'name'              => 'resource-library',
          'title'             => __('Resource Library'),
          'description'       => __('A custom resource library block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/resource-library.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array(
            'align' => false,
            'anchor' => true,
            'customClassName' => true,
            'jsx' => true,
            'mode' => true,
            'multiple' => true,
            'reusable' => true
          ),
      ));
      
      // Register a Cards block
      acf_register_block_type(array(
          'name'              => 'cards',
          'title'             => __('Cards'),
          'description'       => __('A custom cards block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/cards.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array(
            'align' => false,
            'anchor' => true,
            'customClassName' => true,
            'jsx' => true,
            'mode' => true,
            'multiple' => true,
            'reusable' => true
          ),
      ));
        
    }
    
}
add_action('acf/init', 'my_acf_blocks_init');