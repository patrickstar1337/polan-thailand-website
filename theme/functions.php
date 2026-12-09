<?php
/**
 * POLAN Thailand block theme.
 *
 * The theme holds presentation only: design tokens (theme.json), templates,
 * template parts, block patterns and one stylesheet. Products and their
 * blocks live in the POLAN Thailand Core plugin.
 *
 * @package PolanThailand
 */

namespace PolanThailand;

defined( 'ABSPATH' ) || exit;

const VERSION = '0.2.0';

/**
 * Theme supports and the editor stylesheet.
 */
function setup(): void {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup' );

/**
 * Front-end stylesheet, loaded after WordPress's global styles so the
 * component rules below win over the generic layout rules.
 */
function enqueue_assets(): void {
	$css = get_theme_file_path( 'assets/css/theme.css' );
	wp_enqueue_style(
		'polan-thailand',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array( 'global-styles' ),
		VERSION . '.' . ( file_exists( $css ) ? filemtime( $css ) : '0' )
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets' );

/**
 * Preload the two fonts every page uses above the fold.
 */
function preload_fonts(): void {
	foreach ( array( 'funnel-display-latin.woff2', 'funnel-sans-latin.woff2' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
		);
	}
}
add_action( 'wp_head', __NAMESPACE__ . '\preload_fonts', 1 );

/**
 * Style choices staff can pick in the block sidebar ("Styles").
 */
function register_block_styles(): void {
	$styles = array(
		'core/button'    => array(
			'arrow'         => __( 'With arrow', 'polan-thailand' ),
			'outline-arrow' => __( 'Outline with arrow', 'polan-thailand' ),
			'light-arrow'   => __( 'Light with arrow', 'polan-thailand' ),
			'butter-arrow'  => __( 'Butter with arrow', 'polan-thailand' ),
		),
		'core/paragraph' => array(
			'to-confirm' => __( 'To confirm tag', 'polan-thailand' ),
			'arrow-link' => __( 'Link with arrow', 'polan-thailand' ),
			'intro'      => __( 'Intro text', 'polan-thailand' ),
			'small'      => __( 'Small muted text', 'polan-thailand' ),
		),
		'core/list'      => array(
			'pills'      => __( 'Pills', 'polan-thailand' ),
			'to-confirm' => __( 'To confirm tags', 'polan-thailand' ),
			'plain'      => __( 'Plain links', 'polan-thailand' ),
		),
		'core/heading'   => array(
			'step' => __( 'Small label', 'polan-thailand' ),
		),
	);
	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\register_block_styles' );

/**
 * Pattern categories shown in the block inserter.
 */
function register_pattern_categories(): void {
	register_block_pattern_category( 'polan-pages', array( 'label' => __( 'POLAN · Whole pages', 'polan-thailand' ) ) );
	register_block_pattern_category( 'polan-sections', array( 'label' => __( 'POLAN · Sections', 'polan-thailand' ) ) );
}
add_action( 'init', __NAMESPACE__ . '\register_pattern_categories', 9 );

/**
 * Mark the menu item for the section a visitor is in, so a product page
 * still highlights "Products". WordPress only marks exact matches.
 *
 * @param string               $html  Rendered link.
 * @param array<string,mixed>  $block Block.
 */
function mark_current_nav_item( string $html, array $block ): string {
	$url = $block['attrs']['url'] ?? '';
	if ( '' === $url || str_contains( $html, 'aria-current' ) ) {
		return $html;
	}
	$item_path = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	$request   = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$here      = trim( (string) wp_parse_url( $request, PHP_URL_PATH ), '/' );
	if ( '' === $item_path || ( $here !== $item_path && ! str_starts_with( $here . '/', $item_path . '/' ) ) ) {
		return $html;
	}
	$processor = new \WP_HTML_Tag_Processor( $html );
	if ( $processor->next_tag( 'li' ) ) {
		$processor->add_class( 'current-menu-item' );
		if ( $processor->next_tag( 'a' ) ) {
			$processor->set_attribute( 'aria-current', 'page' );
		}
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', __NAMESPACE__ . '\mark_current_nav_item', 10, 2 );

/**
 * Let the browser move focus to the main landmark via the core skip link.
 */
function focusable_main( string $html, array $block ): string {
	if ( 'main' !== ( $block['attrs']['tagName'] ?? '' ) ) {
		return $html;
	}

	$processor = new \WP_HTML_Tag_Processor( $html );
	if ( $processor->next_tag( array( 'tag_name' => 'MAIN', 'class_name' => 'polan-main' ) ) ) {
		$processor->set_attribute( 'tabindex', '-1' );
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\focusable_main', 10, 2 );

/**
 * A theme image's URL, for patterns.
 *
 * @param string $file File in assets/images.
 */
function image( string $file ): string {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * A site URL, for patterns.
 *
 * @param string $path Path, for example /products/.
 */
function url( string $path ): string {
	return esc_url( home_url( $path ) );
}
