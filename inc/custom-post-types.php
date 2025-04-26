<?php
/**
 * Sample implementation of the Custom Post types
 *
 *
 *
 * @package livi
 */

/**
 * Set up the WordPress core custom post type feature.
 *
 */

 // Register Custom Post Type for Showcase
 function create_showcase_cpt() {
    $labels = array(
        'name' => _x('Showcases', 'POst Type General Name', 'livi'),
        'singular_name' => _x('Showcase', 'Post Type Singular Name', 'livi'),
        'menu_name' => __('Showcases', 'livi'),
        'all_items' => __('All Showcases', 'livi'),
        'add_new_item' => __('Add New Showcase', 'livi'),
        'add_new' => __('Add New', 'livi'),
        'edit_item' => __('Edit Showcase', 'livi'),
        'update_item' => __('Update Showcase', 'livi'),
        'search_items' => __('Search Showcases', 'livi'),
    );

    $args = array(
        'label' => __('Showcase', 'livi'),
        'labels' => $labels,
        'supports' => array('title', 'editor', 'thumbnail'),
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 5,
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => true,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
    );
    register_post_type('showcase', $args);
 }
 add_action('init', 'create_showcase_cpt', 0);

 // Register Custom Post Type for Features
 function create_features_cpt() {
    $labels = array(
        'name' => _x('Features', 'Post Type General Name', 'livi'),
        'singular_name' => _x('Feature', 'Post Type Singular Name', 'livi'),
        'menu_name' => __('Features', 'livi'),
        'all_items' => __('All Features', 'livi'),
        'add_new_item' => __('Add New Feature', 'livi'),
        'add_new' => __('Add New', 'livi'),
        'edit_item' => __('Edit Feature', 'livi'),
        'update_item' => __('Update Feature', 'livi'),
        'search_items' => __('Search Features', 'livi'),
    );

    $args = array(
        'label' => __('Feature', 'livi'),
        'labels' => $labels,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 5,
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => true,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
    );
    register_post_type('feature', $args);
 }
 add_action('init', 'create_features_cpt', 0);

 function custom_theme_register_video_post_type() {
    $labels = array(
        'name'               => _x('Videos', 'post type general name', 'custom_theme'),
        'singular_name'      => _x('Video', 'post type singular name', 'custom_theme'),
        'menu_name'          => _x('Videos', 'admin menu', 'custom_theme'),
        'name_admin_bar'     => _x('Video', 'add new on admin bar', 'custom_theme'),
        'add_new'            => _x('Add New', 'video', 'custom_theme'),
        'add_new_item'       => __('Add New Video', 'custom_theme'),
        'new_item'           => __('New Video', 'custom_theme'),
        'edit_item'          => __('Edit Video', 'custom_theme'),
        'view_item'          => __('View Video', 'custom_theme'),
        'all_items'          => __('All Videos', 'custom_theme'),
        'search_items'       => __('Search Videos', 'custom_theme'),
        'parent_item_colon'  => __('Parent Videos:', 'custom_theme'),
        'not_found'          => __('No videos found.', 'custom_theme'),
        'not_found_in_trash' => __('No videos found in Trash.', 'custom_theme')
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'video'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array('title', 'editor', 'thumbnail')
    );

    register_post_type('video', $args);
}

add_action('init', 'custom_theme_register_video_post_type', 0);

