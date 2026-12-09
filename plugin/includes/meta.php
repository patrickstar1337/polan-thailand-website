<?php
/**
 * Product details stored as registered post meta.
 *
 * Registering the meta gives each field a type, a sanitiser and a
 * permission check, and exposes it to the REST API that the block editor
 * uses. Staff edit the fields in the "Product details" box (admin.php).
 *
 * @package PolanCore
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions. Labels are used by the admin box.
 *
 * @return array<string,array<string,mixed>>
 */
function meta_fields(): array {
	return array(
		'polan_size'        => array(
			'type'        => 'string',
			'label'       => __( 'Pack size', 'polan-thailand-core' ),
			'description' => __( 'For example 90 g, 1000 ml. Leave empty for tools.', 'polan-thailand-core' ),
		),
		'polan_summary'     => array(
			'type'        => 'string',
			'label'       => __( 'Card note', 'polan-thailand-core' ),
			'description' => __( 'A few words shown after the size on product cards, for example "for healthy hair" or "146 shades".', 'polan-thailand-core' ),
		),
		'polan_short_name'  => array(
			'type'        => 'string',
			'label'       => __( 'Short name', 'polan-thailand-core' ),
			'description' => __( 'Used in short lists on the home page, for example "Orange" or "Delicate Tone". Leave empty to use the product name.', 'polan-thailand-core' ),
		),
		'polan_shade_count' => array(
			'type'        => 'integer',
			'label'       => __( 'Number of shades', 'polan-thailand-core' ),
			'description' => __( 'For dye creams and swatch books. Leave empty if it does not apply.', 'polan-thailand-core' ),
		),
		'polan_options'     => array(
			'type'        => 'array',
			'label'       => __( 'Strengths or options', 'polan-thailand-core' ),
			'description' => __( 'Separate with commas, for example 1%, 3%, 6%, 9%, 12%.', 'polan-thailand-core' ),
		),
		'polan_shades'      => array(
			'type'        => 'array',
			'label'       => __( 'Named shades', 'polan-thailand-core' ),
			'description' => __( 'One row per shade: its name and a colour that represents it on screen.', 'polan-thailand-core' ),
		),
		'polan_accent'      => array(
			'type'        => 'string',
			'label'       => __( 'Product colour', 'polan-thailand-core' ),
			'description' => __( 'Optional. A small colour dot shown beside the product in lists, for example the colour of a bleaching powder.', 'polan-thailand-core' ),
		),
	);
}

/**
 * Register every field.
 */
function register_meta_fields(): void {
	$auth = static fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', $post_id );

	$string = array(
		'type'              => 'string',
		'single'            => true,
		'default'           => '',
		'show_in_rest'      => true,
		'sanitize_callback' => __NAMESPACE__ . '\sanitize_short_text',
		'auth_callback'     => $auth,
	);

	register_post_meta( POST_TYPE, 'polan_size', $string );
	register_post_meta( POST_TYPE, 'polan_summary', $string );
	register_post_meta( POST_TYPE, 'polan_short_name', $string );

	register_post_meta(
		POST_TYPE,
		'polan_accent',
		array_merge( $string, array( 'sanitize_callback' => __NAMESPACE__ . '\sanitize_colour' ) )
	);

	register_post_meta(
		POST_TYPE,
		'polan_shade_count',
		array(
			'type'              => 'integer',
			'single'            => true,
			'default'           => 0,
			'show_in_rest'      => true,
			'sanitize_callback' => 'absint',
			'auth_callback'     => $auth,
		)
	);

	register_post_meta(
		POST_TYPE,
		'polan_options',
		array(
			'type'              => 'array',
			'single'            => true,
			'default'           => array(),
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
			),
			'sanitize_callback' => __NAMESPACE__ . '\sanitize_options',
			'auth_callback'     => $auth,
		)
	);

	register_post_meta(
		POST_TYPE,
		'polan_shades',
		array(
			'type'              => 'array',
			'single'            => true,
			'default'           => array(),
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array(
						'type'                 => 'object',
						'additionalProperties' => false,
						'properties'           => array(
							'name'  => array( 'type' => 'string' ),
							'color' => array( 'type' => 'string' ),
						),
					),
				),
			),
			'sanitize_callback' => __NAMESPACE__ . '\sanitize_shades',
			'auth_callback'     => $auth,
		)
	);

	// Set by the seed command so re-running it never duplicates a record.
	register_post_meta(
		'',
		'_polan_seed_key',
		array(
			'type'          => 'string',
			'single'        => true,
			'show_in_rest'  => false,
			'auth_callback' => '__return_false',
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_meta_fields', 7 );

/**
 * One line of plain text, at most 120 characters.
 *
 * @param mixed $value Raw value.
 */
function sanitize_short_text( $value ): string {
	$value = sanitize_text_field( (string) $value );
	return function_exists( 'mb_substr' ) ? mb_substr( $value, 0, 120 ) : substr( $value, 0, 120 );
}

/**
 * A #rrggbb colour or an empty string.
 *
 * @param mixed $value Raw value.
 */
function sanitize_colour( $value ): string {
	$colour = sanitize_hex_color( (string) $value );
	return $colour ? strtoupper( $colour ) : '';
}

/**
 * A list of short options, from an array or a comma-separated string.
 *
 * @param mixed $value Raw value.
 * @return string[]
 */
function sanitize_options( $value ): array {
	if ( is_string( $value ) ) {
		$value = explode( ',', $value );
	}
	if ( ! is_array( $value ) ) {
		return array();
	}
	$clean = array_filter( array_map( __NAMESPACE__ . '\sanitize_short_text', $value ), 'strlen' );
	return array_slice( array_values( $clean ), 0, 20 );
}

/**
 * Named shades: rows of name and colour. Rows without a name are dropped.
 *
 * @param mixed $value Raw value.
 * @return array<int,array{name:string,color:string}>
 */
function sanitize_shades( $value ): array {
	if ( ! is_array( $value ) ) {
		return array();
	}
	$clean = array();
	foreach ( $value as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$name = sanitize_short_text( $row['name'] ?? '' );
		if ( '' === $name ) {
			continue;
		}
		$clean[] = array(
			'name'  => $name,
			'color' => sanitize_colour( $row['color'] ?? '' ),
		);
	}
	return array_slice( $clean, 0, 40 );
}
