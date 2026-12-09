<?php
/**
 * Reading products for display, and the shared product card markup.
 *
 * Every public view (catalogue, home page features, product page, related
 * products) reads products through these functions, so the rules about
 * what is public live in one place: only published products are shown.
 *
 * @package PolanCore
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

/**
 * Display data for one product.
 *
 * @param \WP_Post|int $post Product.
 * @return array<string,mixed>|null Null when the post is not a product. Callers
 *                                  choose which statuses to load.
 */
function product_data( $post ): ?array {
	$post = get_post( $post );
	if ( ! $post || POST_TYPE !== $post->post_type ) {
		return null;
	}

	$terms = array();
	foreach ( taxonomies() as $key => $taxonomy ) {
		$found = get_the_terms( $post, $taxonomy );
		$terms[ $key ] = ( $found && ! is_wp_error( $found ) ) ? array_values( $found ) : array();
		usort( $terms[ $key ], static fn( $a, $b ) => term_order( $a ) <=> term_order( $b ) );
	}

	$size    = (string) get_post_meta( $post->ID, 'polan_size', true );
	$summary = (string) get_post_meta( $post->ID, 'polan_summary', true );
	$short   = (string) get_post_meta( $post->ID, 'polan_short_name', true );
	$options = get_post_meta( $post->ID, 'polan_options', true );
	$shades  = get_post_meta( $post->ID, 'polan_shades', true );

	return array(
		'id'          => $post->ID,
		'slug'        => $post->post_name,
		'title'       => get_the_title( $post ),
		'short_name'  => '' !== $short ? $short : get_the_title( $post ),
		'url'         => get_permalink( $post ),
		'excerpt'     => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
		'size'        => $size,
		'summary'     => $summary,
		'spec'        => implode( ' · ', array_filter( array( $size, $summary ), 'strlen' ) ),
		'shade_count' => (int) get_post_meta( $post->ID, 'polan_shade_count', true ),
		'options'     => is_array( $options ) ? $options : array(),
		'shades'      => is_array( $shades ) ? $shades : array(),
		'accent'      => (string) get_post_meta( $post->ID, 'polan_accent', true ),
		'image_id'    => (int) get_post_thumbnail_id( $post ),
		'terms'       => $terms,
		'menu_order'  => (int) $post->menu_order,
		'date'        => $post->post_date_gmt,
	);
}

/**
 * Published products by slug, in the order given. Unknown or unpublished
 * slugs are skipped, so a feature block never shows a draft.
 *
 * @param string[] $slugs Product slugs.
 * @return array<int,array<string,mixed>>
 */
function products_by_slug( array $slugs ): array {
	$slugs = array_values( array_filter( array_map( 'sanitize_title', $slugs ) ) );
	if ( ! $slugs ) {
		return array();
	}
	$posts = get_posts(
		array(
			'post_type'      => POST_TYPE,
			'post_status'    => 'publish',
			'post_name__in'  => $slugs,
			'posts_per_page' => count( $slugs ),
			'orderby'        => 'post_name__in',
			'no_found_rows'  => true,
		)
	);
	return array_values( array_filter( array_map( __NAMESPACE__ . '\product_data', $posts ) ) );
}

/**
 * The first term of a product in a taxonomy key, or null.
 *
 * @param array<string,mixed> $product Product data.
 * @param string              $key     Taxonomy key (type, series, condition, format).
 */
function first_term( array $product, string $key ): ?\WP_Term {
	return $product['terms'][ $key ][0] ?? null;
}

/**
 * URL of the Products page, optionally filtered.
 *
 * @param array<string,string|string[]> $args Query arguments, for example array( 'type' => 'colour' ).
 */
function catalogue_url( array $args = array() ): string {
	$page_id = (int) get_option( 'polan_catalogue_page', 0 );
	$base    = $page_id && 'publish' === get_post_status( $page_id ) ? get_permalink( $page_id ) : home_url( '/products/' );
	return $args ? add_query_arg( $args, $base ) : $base;
}

/**
 * Product image markup, or a neutral placeholder when there is no photo.
 *
 * @param array<string,mixed> $product Product data.
 * @param string              $size    Image size.
 * @param array<string,mixed> $attr    Extra attributes.
 */
function product_image( array $product, string $size = 'medium_large', array $attr = array() ): string {
	if ( $product['image_id'] ) {
		$attr = array_merge(
			array(
				'class'   => 'polan-product-image',
				'loading' => 'lazy',
				'alt'     => '',
			),
			$attr
		);
		$html = wp_get_attachment_image( $product['image_id'], $size, false, $attr );
		if ( $html ) {
			return $html;
		}
	}
	return '<span class="polan-product-image polan-product-image--empty" aria-hidden="true"></span>';
}

/**
 * Small swatch dots for a product with named shades.
 *
 * @param array<string,mixed> $product Product data.
 */
function shade_dots( array $product ): string {
	if ( ! $product['shades'] ) {
		return '';
	}
	$names = wp_list_pluck( $product['shades'], 'name' );
	$html  = '<ul class="polan-dots" aria-label="' . esc_attr(
		/* translators: %s: list of shade names. */
		sprintf( __( 'Shades: %s', 'polan-thailand-core' ), implode( ', ', $names ) )
	) . '">';
	foreach ( $product['shades'] as $shade ) {
		$html .= '<li class="polan-dots__dot" style="--polan-dot:' . esc_attr( $shade['color'] ?: '#D8D4CD' ) . '"></li>';
	}
	return $html . '</ul>';
}

/**
 * A product card, as used in the catalogue and related products.
 *
 * @param array<string,mixed> $product Product data.
 * @param array<string,mixed> $args    heading_level (int), order (int|null), show_tags (bool).
 */
function product_card( array $product, array $args = array() ): string {
	$args  = wp_parse_args(
		$args,
		array(
			'heading_level' => 3,
			'order'         => null,
			'show_tags'     => true,
		)
	);
	$level = max( 2, min( 4, (int) $args['heading_level'] ) );

	$category = first_term( $product, 'type' );
	$detail   = first_term( $product, 'series' ) ?? first_term( $product, 'condition' );
	$eyebrow  = $detail ?? $category;

	$style = null !== $args['order'] ? ' style="--polan-order:' . (int) $args['order'] . '"' : '';

	$html  = '<article class="polan-card"' . $style . '>';
	$html .= '<a class="polan-card__link" href="' . esc_url( $product['url'] ) . '">';
	$html .= '<span class="polan-card__media">' . product_image( $product ) . '</span>';
	$html .= '<span class="polan-card__text">';
	if ( $eyebrow ) {
		$html .= '<span class="polan-card__context">' . esc_html( $eyebrow->name ) . '</span>';
	}
	$html .= sprintf( '<h%1$d class="polan-card__title">%2$s</h%1$d>', $level, esc_html( $product['title'] ) );
	if ( $product['spec'] ) {
		$html .= '<span class="polan-card__spec">' . esc_html( $product['spec'] ) . '</span>';
	}
	$html .= '</span></a>';

	if ( $product['shades'] ) {
		$html .= shade_dots( $product );
	} elseif ( $args['show_tags'] ) {
		$tags = array_filter( array( $category, $detail ) );
		if ( $tags ) {
			$html .= '<ul class="polan-tags" aria-label="' . esc_attr__( 'Tags', 'polan-thailand-core' ) . '">';
			foreach ( $tags as $tag ) {
				$html .= '<li class="polan-tag">' . esc_html( $tag->name ) . '</li>';
			}
			$html .= '</ul>';
		}
	}

	return $html . '</article>';
}
