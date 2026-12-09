<?php
/**
 * Product taxonomies: category, series, hair condition and format.
 *
 * They are hierarchical so the editor shows them as tick boxes from a fixed
 * list, which is easier for staff than free-typed tags. They have no public
 * archive pages of their own: the Products page filters by them instead.
 *
 * @package PolanCore
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

/**
 * Taxonomy slugs, keyed by the short name used in catalogue URLs
 * (for example /products/?series=delicate-tone).
 *
 * @return array<string,string>
 */
function taxonomies(): array {
	return array(
		'type'      => 'polan_product_category',
		'series'    => 'polan_product_series',
		'condition' => 'polan_hair_condition',
		'format'    => 'polan_product_format',
	);
}

/**
 * The taxonomies shown as filter groups (the category is shown as tabs).
 *
 * @return array<string,string>
 */
function filter_taxonomies(): array {
	$all = taxonomies();
	unset( $all['type'] );
	return $all;
}

/**
 * Register the four product taxonomies.
 */
function register_taxonomies(): void {
	$shared = array(
		'hierarchical'       => true,
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_nav_menus'  => false,
		'show_in_rest'       => true,
		'show_admin_column'  => true,
		'show_tagcloud'      => false,
		'query_var'          => false,
		'rewrite'            => false,
		'capabilities'       => array(
			'manage_terms' => 'manage_categories',
			'edit_terms'   => 'manage_categories',
			'delete_terms' => 'manage_categories',
			'assign_terms' => 'edit_posts',
		),
	);

	register_taxonomy(
		'polan_product_category',
		POST_TYPE,
		array_merge(
			$shared,
			array(
				'labels'    => array(
					'name'          => __( 'Product categories', 'polan-thailand-core' ),
					'singular_name' => __( 'Product category', 'polan-thailand-core' ),
					'menu_name'     => __( 'Categories', 'polan-thailand-core' ),
					'all_items'     => __( 'All categories', 'polan-thailand-core' ),
					'edit_item'     => __( 'Edit category', 'polan-thailand-core' ),
					'add_new_item'  => __( 'Add new category', 'polan-thailand-core' ),
					'search_items'  => __( 'Search categories', 'polan-thailand-core' ),
					'not_found'     => __( 'No categories found.', 'polan-thailand-core' ),
				),
				'rest_base' => 'product-categories',
			)
		)
	);

	register_taxonomy(
		'polan_product_series',
		POST_TYPE,
		array_merge(
			$shared,
			array(
				'labels'    => array(
					'name'          => __( 'Series', 'polan-thailand-core' ),
					'singular_name' => __( 'Series', 'polan-thailand-core' ),
					'menu_name'     => __( 'Series', 'polan-thailand-core' ),
					'all_items'     => __( 'All series', 'polan-thailand-core' ),
					'edit_item'     => __( 'Edit series', 'polan-thailand-core' ),
					'add_new_item'  => __( 'Add new series', 'polan-thailand-core' ),
					'search_items'  => __( 'Search series', 'polan-thailand-core' ),
					'not_found'     => __( 'No series found.', 'polan-thailand-core' ),
				),
				'rest_base' => 'product-series',
			)
		)
	);

	register_taxonomy(
		'polan_hair_condition',
		POST_TYPE,
		array_merge(
			$shared,
			array(
				'labels'    => array(
					'name'          => __( 'Hair conditions', 'polan-thailand-core' ),
					'singular_name' => __( 'Hair condition', 'polan-thailand-core' ),
					'menu_name'     => __( 'Hair conditions', 'polan-thailand-core' ),
					'all_items'     => __( 'All hair conditions', 'polan-thailand-core' ),
					'edit_item'     => __( 'Edit hair condition', 'polan-thailand-core' ),
					'add_new_item'  => __( 'Add new hair condition', 'polan-thailand-core' ),
					'search_items'  => __( 'Search hair conditions', 'polan-thailand-core' ),
					'not_found'     => __( 'No hair conditions found.', 'polan-thailand-core' ),
				),
				'rest_base' => 'hair-conditions',
			)
		)
	);

	register_taxonomy(
		'polan_product_format',
		POST_TYPE,
		array_merge(
			$shared,
			array(
				'labels'    => array(
					'name'          => __( 'Formats', 'polan-thailand-core' ),
					'singular_name' => __( 'Format', 'polan-thailand-core' ),
					'menu_name'     => __( 'Formats', 'polan-thailand-core' ),
					'all_items'     => __( 'All formats', 'polan-thailand-core' ),
					'edit_item'     => __( 'Edit format', 'polan-thailand-core' ),
					'add_new_item'  => __( 'Add new format', 'polan-thailand-core' ),
					'search_items'  => __( 'Search formats', 'polan-thailand-core' ),
					'not_found'     => __( 'No formats found.', 'polan-thailand-core' ),
				),
				'rest_base' => 'product-formats',
			)
		)
	);

	// Display order for tabs and filter options (lower numbers first).
	foreach ( taxonomies() as $taxonomy ) {
		register_term_meta(
			$taxonomy,
			'polan_order',
			array(
				'type'              => 'integer',
				'single'            => true,
				'default'           => 0,
				'show_in_rest'      => true,
				'sanitize_callback' => 'absint',
				'auth_callback'     => static fn() => current_user_can( 'manage_categories' ),
			)
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\register_taxonomies', 5 );

/**
 * Terms of one taxonomy in display order.
 *
 * @param string $taxonomy   Taxonomy slug.
 * @param bool   $hide_empty Leave out terms with no published products.
 * @return \WP_Term[]
 */
function ordered_terms( string $taxonomy, bool $hide_empty = true ): array {
	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => $hide_empty,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		static function ( \WP_Term $a, \WP_Term $b ) {
			$order = term_order( $a ) <=> term_order( $b );
			return 0 !== $order ? $order : strcasecmp( $a->name, $b->name );
		}
	);
	return $terms;
}

/**
 * A term's display order.
 *
 * @param \WP_Term $term Term.
 */
function term_order( \WP_Term $term ): int {
	return (int) get_term_meta( $term->term_id, 'polan_order', true );
}
