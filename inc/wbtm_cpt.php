<?php
if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access pages directly.

// Create MKB CPT
function wbtm_bus_cpt() {

    $labels = array(
        'name'                  => _x( 'Bus', 'wbtm' ),
        'singular_name'         => _x( 'Bus', 'wbtm' ),
        'menu_name'             => __( 'Bus', 'wbtm' ),
        'name_admin_bar'        => __( 'Bus', 'wbtm' ),
        'archives'              => __( 'Bus List', 'wbtm' ),
        'attributes'            => __( 'Bus List', 'wbtm' ),
        'parent_item_colon'     => __( 'Bus Item:', 'wbtm' ),
        'all_items'             => __( 'All Bus', 'wbtm' ),
        'add_new_item'          => __( 'Add New Bus', 'wbtm' ),
        'add_new'               => __( 'Add New Bus', 'wbtm' ),
        'new_item'              => __( 'New Bus', 'wbtm' ),
        'edit_item'             => __( 'Edit Bus', 'wbtm' ),
        'update_item'           => __( 'Update Bus', 'wbtm' ),
        'view_item'             => __( 'View Bus', 'wbtm' ),
        'view_items'            => __( 'View Bus', 'wbtm' ),
        'search_items'          => __( 'Search Bus', 'wbtm' ),
        'not_found'             => __( 'Bus Not found', 'wbtm' ),
        'not_found_in_trash'    => __( 'Bus Not found in Trash', 'wbtm' ),
        'featured_image'        => __( 'Bus Feature Image', 'wbtm' ),
        'set_featured_image'    => __( 'Set Bus featured image', 'wbtm' ),
        'remove_featured_image' => __( 'Remove Bus featured image', 'wbtm' ),
        'use_featured_image'    => __( 'Use as Bus featured image', 'wbtm' ),
        'insert_into_item'      => __( 'Insert into Bus', 'wbtm' ),
        'uploaded_to_this_item' => __( 'Uploaded to this Bus', 'wbtm' ),
        'items_list'            => __( 'Bus list', 'wbtm' ),
        'items_list_navigation' => __( 'Bus list navigation', 'wbtm' ),
        'filter_items_list'     => __( 'Filter Bus list', 'wbtm' ),
    );




    $args = array(
        'public'                => true,
        'labels'                => $labels,
        'menu_icon'             => 'dashicons-calendar-alt',
        'supports'              => array('title','editor','thumbnail'),
        'rewrite'               => array('slug' => 'bus')

    );
    register_post_type( 'wbtm_bus', $args );


}
add_action( 'init', 'wbtm_bus_cpt' );