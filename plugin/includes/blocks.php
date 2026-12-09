<?php
/**
 * Product blocks. Each block has a folder in blocks/ with a block.json and
 * a render.php that builds its HTML on the server from the database, so the
 * blocks always show current product data.
 *
 * The editor side is one plain JavaScript file (assets/js/editor.js) that
 * uses WordPress's own script packages. There is no build step.
 *
 * @package PolanCore
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

/**
 * Register the editor script, then every block.
 */
function register_blocks(): void {
	wp_register_script(
		'polan-core-editor',
		POLAN_CORE_URL . 'assets/js/editor.js',
		array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-core-data', 'wp-data', 'wp-element', 'wp-i18n', 'wp-server-side-render' ),
		VERSION,
		true
	);
	wp_set_script_translations( 'polan-core-editor', 'polan-thailand-core', POLAN_CORE_DIR . 'languages' );

	wp_register_script(
		'polan-catalogue',
		POLAN_CORE_URL . 'assets/js/catalogue.js',
		array(),
		VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	foreach ( glob( POLAN_CORE_DIR . 'blocks/*/block.json' ) as $file ) {
		register_block_type( dirname( $file ) );
	}
}
add_action( 'init', __NAMESPACE__ . '\register_blocks' );

/**
 * A "POLAN" group in the block inserter.
 *
 * @param array<int,array<string,string>> $categories Block categories.
 * @return array<int,array<string,string>>
 */
function block_category( array $categories ): array {
	array_unshift(
		$categories,
		array(
			'slug'  => 'polan',
			'title' => __( 'POLAN', 'polan-thailand-core' ),
		)
	);
	return $categories;
}
add_filter( 'block_categories_all', __NAMESPACE__ . '\block_category' );

/**
 * The product a block is showing: the block context's post, else the
 * current post. Returns null outside a product.
 *
 * @param \WP_Block|null $block Block instance.
 * @return array<string,mixed>|null
 */
function context_product( $block ): ?array {
	$post_id = ( $block instanceof \WP_Block && ! empty( $block->context['postId'] ) ) ? (int) $block->context['postId'] : (int) get_the_ID();
	if ( ! $post_id || POST_TYPE !== get_post_type( $post_id ) ) {
		return null;
	}
	return product_data( $post_id );
}

/**
 * A short note shown in the editor when a product block has nothing to show.
 *
 * @param string $message Message.
 */
function editor_placeholder( string $message ): string {
	if ( ! wp_is_serving_rest_request() ) {
		return '';
	}
	return '<p class="polan-block-placeholder">' . esc_html( $message ) . '</p>';
}
