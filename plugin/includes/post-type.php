<?php
/**
 * The product post type.
 *
 * Products are ordinary WordPress posts of type polan_product, so staff
 * publish, unpublish (switch to draft), schedule and delete them with the
 * normal editor and revisions. Single products live at /products/<slug>/.
 * There is no post type archive: the Products page holds the catalogue block.
 *
 * @package PolanCore
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

/**
 * Register polan_product.
 */
function register_post_type_product(): void {
	register_post_type(
		POST_TYPE,
		array(
			'labels'              => array(
				'name'                  => __( 'Products', 'polan-thailand-core' ),
				'singular_name'         => __( 'Product', 'polan-thailand-core' ),
				'menu_name'             => __( 'Products', 'polan-thailand-core' ),
				'all_items'             => __( 'All products', 'polan-thailand-core' ),
				'add_new'               => __( 'Add product', 'polan-thailand-core' ),
				'add_new_item'          => __( 'Add new product', 'polan-thailand-core' ),
				'edit_item'             => __( 'Edit product', 'polan-thailand-core' ),
				'new_item'              => __( 'New product', 'polan-thailand-core' ),
				'view_item'             => __( 'View product', 'polan-thailand-core' ),
				'view_items'            => __( 'View products', 'polan-thailand-core' ),
				'search_items'          => __( 'Search products', 'polan-thailand-core' ),
				'not_found'             => __( 'No products found.', 'polan-thailand-core' ),
				'not_found_in_trash'    => __( 'No products found in the bin.', 'polan-thailand-core' ),
				'featured_image'        => __( 'Product photo', 'polan-thailand-core' ),
				'set_featured_image'    => __( 'Set product photo', 'polan-thailand-core' ),
				'remove_featured_image' => __( 'Remove product photo', 'polan-thailand-core' ),
				'use_featured_image'    => __( 'Use as product photo', 'polan-thailand-core' ),
				'item_published'        => __( 'Product published.', 'polan-thailand-core' ),
				'item_reverted_to_draft' => __( 'Product reverted to draft. It is no longer on the website.', 'polan-thailand-core' ),
				'item_updated'          => __( 'Product updated.', 'polan-thailand-core' ),
				'item_scheduled'        => __( 'Product scheduled.', 'polan-thailand-core' ),
			),
			'description'         => __( 'POLAN products shown in the catalogue.', 'polan-thailand-core' ),
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'rest_base'           => 'products',
			'menu_position'       => 20,
			'menu_icon'           => 'dashicons-products',
			'has_archive'         => false,
			'hierarchical'        => false,
			'exclude_from_search' => false,
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes', 'custom-fields' ),
			'rewrite'             => array(
				'slug'       => 'products',
				'with_front' => false,
			),
			'template'            => array(
				array(
					'core/paragraph',
					array( 'placeholder' => __( 'Describe the product: what it is for, how salons use it, what is in the pack.', 'polan-thailand-core' ) ),
				),
			),
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_post_type_product', 6 );
