<?php
/**
 * The catalogue query: reads the filters from the URL, loads published
 * products from the database and works out the counts for tabs and filters.
 *
 * URL parameters (all optional):
 *   type=colour                  category tab
 *   series[]=delicate-tone       filter (several values = any of them)
 *   condition[]=healthy-hair
 *   format[]=cream
 *   q=serum                      search words
 *   sort=category|name|newest
 *   show=all                     show every result instead of the first page
 *
 * The catalogue is small (tens of products), so all matching products are
 * loaded once and filtered, counted and sorted in PHP. If it ever grows to
 * thousands of products, move the filtering into WP_Query's tax_query.
 *
 * @package PolanCore
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

/**
 * Read and validate the catalogue parameters from the request.
 *
 * @param array<string,mixed> $source Usually $_GET.
 * @return array<string,mixed>
 */
function catalogue_request( array $source ): array {
	$request = array(
		'type'    => '',
		'filters' => array(),
		'q'       => '',
		'sort'    => 'category',
		'show'    => '',
	);

	if ( isset( $source['type'] ) && is_string( $source['type'] ) ) {
		$request['type'] = sanitize_title( wp_unslash( $source['type'] ) );
	}

	foreach ( array_keys( filter_taxonomies() ) as $key ) {
		$values = $source[ $key ] ?? array();
		$values = is_array( $values ) ? $values : array( $values );
		$values = array_filter( array_map( static fn( $v ) => is_string( $v ) ? sanitize_title( wp_unslash( $v ) ) : '', $values ) );
		if ( $values ) {
			$request['filters'][ $key ] = array_values( array_unique( $values ) );
		}
	}

	if ( isset( $source['q'] ) && is_string( $source['q'] ) ) {
		$request['q'] = mb_substr( sanitize_text_field( wp_unslash( $source['q'] ) ), 0, 80 );
	}

	if ( isset( $source['sort'] ) && in_array( $source['sort'], array( 'category', 'name', 'newest' ), true ) ) {
		$request['sort'] = $source['sort'];
	}

	if ( isset( $source['show'] ) && 'all' === $source['show'] ) {
		$request['show'] = 'all';
	}

	return $request;
}

/**
 * Sort options for the toolbar.
 *
 * @return array<string,string>
 */
function sort_options(): array {
	return array(
		'category' => __( 'Category', 'polan-thailand-core' ),
		'name'     => __( 'Name A–Z', 'polan-thailand-core' ),
		'newest'   => __( 'Newest', 'polan-thailand-core' ),
	);
}

/**
 * Run the catalogue query.
 *
 * @param array<string,mixed> $request From catalogue_request().
 * @return array<string,mixed> results, total, tab_counts, facet_counts, index.
 */
function catalogue_query( array $request ): array {
	$args = array(
		'post_type'              => POST_TYPE,
		'post_status'            => 'publish', // Drafts, pending and private products never reach the public catalogue.
		'posts_per_page'         => 500,
		'no_found_rows'          => true,
		'update_post_term_cache' => true,
		'update_post_meta_cache' => true,
		'ignore_sticky_posts'    => true,
	);
	if ( '' !== $request['q'] ) {
		$args['s'] = $request['q'];
	}

	$products = array_values( array_filter( array_map( __NAMESPACE__ . '\product_data', get_posts( $args ) ) ) );

	// Tab counts: everything that matches the search.
	$tab_counts = array( '' => count( $products ) );
	foreach ( $products as $product ) {
		foreach ( $product['terms']['type'] as $term ) {
			$tab_counts[ $term->slug ] = ( $tab_counts[ $term->slug ] ?? 0 ) + 1;
		}
	}

	// The products in the selected tab.
	$in_tab = '' === $request['type']
		? $products
		: array_values( array_filter( $products, static fn( $p ) => has_term_slug( $p, 'type', array( $request['type'] ) ) ) );

	// Filter counts: how many products in the tab carry each option.
	$facet_counts = array();
	foreach ( array_keys( filter_taxonomies() ) as $key ) {
		$facet_counts[ $key ] = array();
		foreach ( $in_tab as $product ) {
			foreach ( $product['terms'][ $key ] as $term ) {
				$facet_counts[ $key ][ $term->slug ] = ( $facet_counts[ $key ][ $term->slug ] ?? 0 ) + 1;
			}
		}
	}

	// Apply the filters: any option within a group, every group that has a selection.
	$results = array_values(
		array_filter(
			$in_tab,
			static function ( $product ) use ( $request ) {
				foreach ( $request['filters'] as $key => $slugs ) {
					if ( ! has_term_slug( $product, $key, $slugs ) ) {
						return false;
					}
				}
				return true;
			}
		)
	);

	usort( $results, sort_callback( $request['sort'] ) );

	// A compact index of the tab's products and their filter options, so the
	// mobile filter sheet can show "Show 3 products" before it reloads.
	$index = array_map(
		static function ( $product ) {
			$row = array();
			foreach ( array_keys( filter_taxonomies() ) as $key ) {
				$row[ $key ] = wp_list_pluck( $product['terms'][ $key ], 'slug' );
			}
			return $row;
		},
		$in_tab
	);

	return array(
		'results'      => $results,
		'total'        => count( $results ),
		'tab_counts'   => $tab_counts,
		'facet_counts' => $facet_counts,
		'index'        => $index,
	);
}

/**
 * Whether a product has any of the given term slugs in a taxonomy key.
 *
 * @param array<string,mixed> $product Product data.
 * @param string              $key     Taxonomy key.
 * @param string[]            $slugs   Slugs.
 */
function has_term_slug( array $product, string $key, array $slugs ): bool {
	foreach ( $product['terms'][ $key ] ?? array() as $term ) {
		if ( in_array( $term->slug, $slugs, true ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Comparison function for a sort option.
 *
 * @param string $sort category, name or newest.
 */
function sort_callback( string $sort ): callable {
	if ( 'name' === $sort ) {
		return static fn( $a, $b ) => strnatcasecmp( $a['title'], $b['title'] );
	}
	if ( 'newest' === $sort ) {
		return static fn( $a, $b ) => strcmp( $b['date'], $a['date'] );
	}
	// Category order, then the product's own Order field, then name.
	return static function ( $a, $b ) {
		$ta  = first_term( $a, 'type' );
		$tb  = first_term( $b, 'type' );
		$cmp = ( $ta ? term_order( $ta ) : PHP_INT_MAX ) <=> ( $tb ? term_order( $tb ) : PHP_INT_MAX );
		if ( 0 !== $cmp ) {
			return $cmp;
		}
		$cmp = $a['menu_order'] <=> $b['menu_order'];
		return 0 !== $cmp ? $cmp : strnatcasecmp( $a['title'], $b['title'] );
	};
}

/**
 * The current catalogue URL with some parameters changed.
 *
 * @param array<string,mixed> $request Current request.
 * @param array<string,mixed> $changes Parameters to set; null removes one.
 */
function catalogue_link( array $request, array $changes ): string {
	$params = array();
	if ( '' !== $request['type'] ) {
		$params['type'] = $request['type'];
	}
	foreach ( $request['filters'] as $key => $slugs ) {
		$params[ $key ] = $slugs;
	}
	if ( '' !== $request['q'] ) {
		$params['q'] = $request['q'];
	}
	if ( 'category' !== $request['sort'] ) {
		$params['sort'] = $request['sort'];
	}
	foreach ( $changes as $key => $value ) {
		if ( null === $value || '' === $value ) {
			unset( $params[ $key ] );
		} else {
			$params[ $key ] = $value;
		}
	}
	$base = $request['base'] ?? catalogue_url();
	return $params ? $base . '?' . http_build_query( $params, '', '&', PHP_QUERY_RFC3986 ) : $base;
}
