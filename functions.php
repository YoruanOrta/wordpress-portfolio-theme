<?php
function my_theme_setup() {
    // Support for dynamic title
    add_theme_support('title-tag');
    
    // Support for featured images
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'my_theme_setup');

// Load styles
function my_theme_styles() {
    wp_enqueue_style('my-theme-style', get_stylesheet_uri());
    wp_enqueue_script('my-theme-js', get_template_directory_uri() . '/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'my_theme_styles');

// Register Custom Post Type for "Projects"
function my_theme_custom_post_type() {
    $labels = array(
        'name'                  => _x('Projects', 'Post Type General Name', 'textdomain'),
        'singular_name'         => _x('Project', 'Post Type Singular Name', 'textdomain'),
        'menu_name'             => __('Projects', 'textdomain'),
        'name_admin_bar'        => __('Project', 'textdomain'),
        'archives'              => __('Project Archives', 'textdomain'),
        'attributes'            => __('Project Attributes', 'textdomain'),
        'parent_item_colon'     => __('Parent Project:', 'textdomain'),
        'all_items'             => __('All Projects', 'textdomain'),
        'add_new_item'          => __('Add New Project', 'textdomain'),
        'add_new'               => __('Add New', 'textdomain'),
        'new_item'              => __('New Project', 'textdomain'),
        'edit_item'             => __('Edit Project', 'textdomain'),
        'update_item'           => __('Update Project', 'textdomain'),
        'view_item'             => __('View Project', 'textdomain'),
        'view_items'            => __('View Projects', 'textdomain'),
        'search_items'          => __('Search Project', 'textdomain'),
        'not_found'             => __('Not found', 'textdomain'),
        'not_found_in_trash'    => __('Not found in Trash', 'textdomain'),
        'featured_image'        => __('Featured Image', 'textdomain'),
        'set_featured_image'    => __('Set featured image', 'textdomain'),
        'remove_featured_image' => __('Remove featured image', 'textdomain'),
        'use_featured_image'    => __('Use as featured image', 'textdomain'),
        'insert_into_item'      => __('Insert into project', 'textdomain'),
        'uploaded_to_this_item' => __('Uploaded to this project', 'textdomain'),
        'items_list'            => __('Projects list', 'textdomain'),
        'items_list_navigation' => __('Projects list navigation', 'textdomain'),
        'filter_items_list'     => __('Filter projects list', 'textdomain'),
    );
    
    $args = array(
        'label'                 => __('Project', 'textdomain'),
        'description'           => __('Custom post type for Projects', 'textdomain'),
        'labels'                => $labels,
        'supports'              => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'taxonomies'            => array('category', 'post_tag'),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-portfolio',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true, // Esto habilita Gutenberg
    );
    
    register_post_type('project', $args);
}
add_action('init', 'my_theme_custom_post_type');
// Add custom meta box for project URL
function my_theme_add_meta_boxes() {
    add_meta_box(
        'project_url_meta_box', // ID
        'Project URL', // Title
        'my_theme_project_url_meta_box_callback', // Callback
        'project', // Post type
        'normal', // Context
        'high' // Priority
    );
}