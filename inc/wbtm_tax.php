<?php
if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access pages directly.
function wbtm_bus_cpt_tax(){


	$labels = array(
		'name'                       => _x( 'Bus Category','mep' ),
		'singular_name'              => _x( 'Bus Category','mep' ),
		'menu_name'                  => __( 'Category', 'mep' ),
		'all_items'                  => __( 'All Bus Category', 'mep' ),
		'parent_item'                => __( 'Parent Category', 'mep' ),
		'parent_item_colon'          => __( 'Parent Category:', 'mep' ),
		'new_item_name'              => __( 'New Category Name', 'mep' ),
		'add_new_item'               => __( 'Add New Category', 'mep' ),
		'edit_item'                  => __( 'Edit Category', 'mep' ),
		'update_item'                => __( 'Update Category', 'mep' ),
		'view_item'                  => __( 'View Category', 'mep' ),
		'separate_items_with_commas' => __( 'Separate Category with commas', 'mep' ),
		'add_or_remove_items'        => __( 'Add or remove Category', 'mep' ),
		'choose_from_most_used'      => __( 'Choose from the most used', 'mep' ),
		'popular_items'              => __( 'Popular Category', 'mep' ),
		'search_items'               => __( 'Search Category', 'mep' ),
		'not_found'                  => __( 'Not Found', 'mep' ),
		'no_terms'                   => __( 'No Category', 'mep' ),
		'items_list'                 => __( 'Category list', 'mep' ),
		'items_list_navigation'      => __( 'Category list navigation', 'mep' ),
	);

	$args = array(
		'hierarchical'          => true,
		"public" 				=> true,
		'labels'                => $labels,
		'show_ui'               => true,
		'show_admin_column'     => true,
		'update_count_callback' => '_update_post_term_count',
		'query_var'             => true,
		'rewrite'               => array( 'slug' => 'bus-category' ),
	);
register_taxonomy('wbtm_bus_cat', 'wbtm_bus', $args);





	$seat_type_labels = array(
		'singular_name'              => _x( 'Seat Type','mep' ),
		'name'                       => _x( 'Seat Type','mep' ),
	);

	$seat_type_args = array(
		'hierarchical'          => true,
		"public" 				=> true,
		'labels'                => $seat_type_labels,
		'show_ui'               => true,
		'show_admin_column'     => true,
		'update_count_callback' => '_update_post_term_count',
		'query_var'             => true,
		'rewrite'               => array( 'slug' => 'seat-type' ),
	);
// register_taxonomy('wbtm_seat_type', 'wbtm_bus', $seat_type_args);






	$bus_stops_labels = array(
		'singular_name'              => _x( 'Bus Stops','mep' ),
		'name'                       => _x( 'Bus Stops','mep' ),
	);

	$bus_stops_args = array(
		'hierarchical'          => true,
		"public" 				=> true,
		'labels'                => $bus_stops_labels,
		'show_ui'               => true,
		'show_admin_column'     => true,
		'update_count_callback' => '_update_post_term_count',
		'query_var'             => true,
		'rewrite'               => array( 'slug' => 'bus-stops' ),
	);
register_taxonomy('wbtm_bus_stops', 'wbtm_bus', $bus_stops_args);




	$bus_route_labels = array(
		'singular_name'              => _x( 'Bus Route','mep' ),
		'name'                       => _x( 'Bus Route','mep' ),
	);

	$bus_route_args = array(
		'hierarchical'          => true,
		"public" 				=> true,
		'labels'                => $bus_route_labels,
		'show_ui'               => true,
		'show_admin_column'     => true,
		'update_count_callback' => '_update_post_term_count',
		'query_var'             => true,
		'rewrite'               => array( 'slug' => 'bus-route' ),
	);
// register_taxonomy('wbtm_bus_route', 'wbtm_bus', $bus_route_args);










}
add_action("init","wbtm_bus_cpt_tax",10);