<?php 
// ============================
// News Categories Taxonomy
// ============================
function mytheme_register_news_cpt() {

    // --------- CPT ---------
    $labels_cpt = [
        'name'               => __('News', 'mytheme'),
        'singular_name'      => __('News Item', 'mytheme'),
        'add_new'            => __('Add News', 'mytheme'),
        'add_new_item'       => __('Add New News Item', 'mytheme'),
        'edit_item'          => __('Edit News Item', 'mytheme'),
        'new_item'           => __('New News Item', 'mytheme'),
        'view_item'          => __('View News Item', 'mytheme'),
        'search_items'       => __('Search News', 'mytheme'),
        'not_found'          => __('No News found', 'mytheme'),
        'not_found_in_trash' => __('No News found in Trash', 'mytheme'),
        'all_items'          => __('All News', 'mytheme'),
        'menu_name'          => __('News', 'mytheme'),
    ];

    $args_cpt = [
        'labels'             => $labels_cpt,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => ['slug' => 'news'],
        'show_in_rest'       => true, 
        'supports'           => ['title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions'],
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-media-document',
    ];

    register_post_type('news', $args_cpt);

    // --------- Taxonomy ---------
    $labels_tax = [
        'name'              => _x('News Categories', 'taxonomy general name', 'mytheme'),
        'singular_name'     => _x('News Category', 'taxonomy singular name', 'mytheme'),
        'search_items'      => __('Search News Categories', 'mytheme'),
        'all_items'         => __('All News Categories', 'mytheme'),
        'parent_item'       => __('Parent Category', 'mytheme'),
        'parent_item_colon' => __('Parent Category:', 'mytheme'),
        'edit_item'         => __('Edit News Category', 'mytheme'),
        'update_item'       => __('Update News Category', 'mytheme'),
        'add_new_item'      => __('Add New News Category', 'mytheme'),
        'new_item_name'     => __('New News Category Name', 'mytheme'),
        'menu_name'         => __('News Categories', 'mytheme'),
    ];

    $args_tax = [
        'hierarchical'      => true,
        'labels'            => $labels_tax,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => ['slug' => 'news-category'],
        'show_in_rest'      => true,
    ];

    register_taxonomy('news_category', ['news'], $args_tax);

}
add_action('init', 'mytheme_register_news_cpt');





// ============================
// Team Categories Taxonomy
// ============================
function mytheme_register_team_cpt() {

    // --------- CPT ---------
    $labels_cpt = [
        'name'               => __('Team', 'mytheme'),
        'singular_name'      => __('Team Member', 'mytheme'),
        'add_new'            => __('Add Team Member', 'mytheme'),
        'add_new_item'       => __('Add New Team Member', 'mytheme'),
        'edit_item'          => __('Edit Team Member', 'mytheme'),
        'new_item'           => __('New Team Member', 'mytheme'),
        'view_item'          => __('View Team Member', 'mytheme'),
        'search_items'       => __('Search Team', 'mytheme'),
        'not_found'          => __('No Team Members found', 'mytheme'),
        'not_found_in_trash' => __('No Team Members found in Trash', 'mytheme'),
        'all_items'          => __('All Team Members', 'mytheme'),
        'menu_name'          => __('Team', 'mytheme'),
    ];

    $args_cpt = [
        'labels'             => $labels_cpt,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => ['slug' => 'team'],
        'show_in_rest'       => true, 
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
        'menu_position'      => 6,
        'menu_icon'          => 'dashicons-groups',
    ];

    register_post_type('team', $args_cpt);

    // --------- Taxonomy ---------
    $labels_tax = [
        'name'              => _x('Team Categories', 'taxonomy general name', 'mytheme'),
        'singular_name'     => _x('Team Category', 'taxonomy singular name', 'mytheme'),
        'search_items'      => __('Search Team Categories', 'mytheme'),
        'all_items'         => __('All Team Categories', 'mytheme'),
        'parent_item'       => __('Parent Category', 'mytheme'),
        'parent_item_colon' => __('Parent Category:', 'mytheme'),
        'edit_item'         => __('Edit Team Category', 'mytheme'),
        'update_item'       => __('Update Team Category', 'mytheme'),
        'add_new_item'      => __('Add New Team Category', 'mytheme'),
        'new_item_name'     => __('New Team Category Name', 'mytheme'),
        'menu_name'         => __('Team Categories', 'mytheme'),
    ];

    $args_tax = [
        'hierarchical'      => true, 
        'labels'            => $labels_tax,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => ['slug' => 'team-category'],
        'show_in_rest'      => true, 
    ];

    register_taxonomy('team_category', ['team'], $args_tax);

}
add_action('init', 'mytheme_register_team_cpt');



// ============================
// Services & Categories Taxonomy
// ============================
function mytheme_register_service_cpt() {

    // --------- CPT (Services) ---------
    $labels_cpt = [
        'name'               => __('Services', 'mytheme'),
        'singular_name'      => __('Service', 'mytheme'),
        'add_new'            => __('Add New Service', 'mytheme'),
        'add_new_item'       => __('Add New Service', 'mytheme'),
        'edit_item'          => __('Edit Service', 'mytheme'),
        'new_item'           => __('New Service', 'mytheme'),
        'view_item'          => __('View Service', 'mytheme'),
        'search_items'       => __('Search Services', 'mytheme'),
        'not_found'          => __('No Services found', 'mytheme'),
        'not_found_in_trash' => __('No Services found in Trash', 'mytheme'),
        'all_items'          => __('All Services', 'mytheme'),
        'menu_name'          => __('Services', 'mytheme'),
    ];

    $args_cpt = [
        'labels'             => $labels_cpt,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => ['slug' => 'service'], 
        'show_in_rest'       => true,
        'supports'           => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes'], 
        'menu_position'      => 7,
        'menu_icon'          => 'dashicons-portfolio', 
    ];

    register_post_type('service', $args_cpt);

    // --------- Taxonomy (Service Categories) ---------
    $labels_tax = [
        'name'              => _x('Service Categories', 'taxonomy general name', 'mytheme'),
        'singular_name'     => _x('Service Category', 'taxonomy singular name', 'mytheme'),
        'search_items'      => __('Search Service Categories', 'mytheme'),
        'all_items'         => __('All Service Categories', 'mytheme'),
        'parent_item'       => __('Parent Category', 'mytheme'),
        'parent_item_colon' => __('Parent Category:', 'mytheme'),
        'edit_item'         => __('Edit Service Category', 'mytheme'),
        'update_item'       => __('Update Service Category', 'mytheme'),
        'add_new_item'      => __('Add New Service Category', 'mytheme'),
        'new_item_name'     => __('New Service Category Name', 'mytheme'),
        'menu_name'         => __('Service Categories', 'mytheme'),
    ];

    $args_tax = [
        'hierarchical'      => true,
        'labels'            => $labels_tax,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => ['slug' => 'service-category'],
        'show_in_rest'      => true,
    ];

    register_taxonomy('service_category', ['service'], $args_tax);

}
add_action('init', 'mytheme_register_service_cpt');



// ============================
// Gallery & Categories Taxonomy
// ============================
function mytheme_register_gallery_cpt() {

    // --------- CPT (Gallery) ---------
    $labels_cpt = [
        'name'               => __('Galleries', 'mytheme'),
        'singular_name'      => __('Gallery', 'mytheme'),
        'add_new'            => __('Add New Gallery', 'mytheme'),
        'add_new_item'       => __('Add New Gallery', 'mytheme'),
        'edit_item'          => __('Edit Gallery', 'mytheme'),
        'new_item'           => __('New Gallery', 'mytheme'),
        'view_item'          => __('View Gallery', 'mytheme'),
        'search_items'       => __('Search Galleries', 'mytheme'),
        'not_found'          => __('No Galleries found', 'mytheme'),
        'not_found_in_trash' => __('No Galleries found in Trash', 'mytheme'),
        'all_items'          => __('All Galleries', 'mytheme'),
        'menu_name'          => __('Galleries', 'mytheme'),
    ];

    $args_cpt = [
        'labels'             => $labels_cpt,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => ['slug' => 'gallery'], 
        'show_in_rest'       => true, 
        'supports'           => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes'],
        'menu_position'      => 8,
        'menu_icon'          => 'dashicons-format-gallery',
    ];

    register_post_type('gallery', $args_cpt);

    // --------- Taxonomy (Gallery Categories) ---------
    $labels_tax = [
        'name'              => _x('Gallery Categories', 'taxonomy general name', 'mytheme'),
        'singular_name'     => _x('Gallery Category', 'taxonomy singular name', 'mytheme'),
        'search_items'      => __('Search Gallery Categories', 'mytheme'),
        'all_items'         => __('All Gallery Categories', 'mytheme'),
        'parent_item'       => __('Parent Category', 'mytheme'),
        'parent_item_colon' => __('Parent Category:', 'mytheme'),
        'edit_item'         => __('Edit Gallery Category', 'mytheme'),
        'update_item'       => __('Update Gallery Category', 'mytheme'),
        'add_new_item'      => __('Add New Gallery Category', 'mytheme'),
        'new_item_name'     => __('New Gallery Category Name', 'mytheme'),
        'menu_name'         => __('Gallery Categories', 'mytheme'),
    ];

    $args_tax = [
        'hierarchical'      => true,
        'labels'            => $labels_tax,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => ['slug' => 'gallery-category'],
        'show_in_rest'      => true,
    ];

    register_taxonomy('gallery_category', ['gallery'], $args_tax);

}
add_action('init', 'mytheme_register_gallery_cpt');