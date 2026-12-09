<?php
/**
 * One setting: which page shows the product catalogue. It appears under
 * Settings → Reading, next to the home page setting. Breadcrumbs and
 * "View all" links use it.
 *
 * @package PolanCore
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

/**
 * Register the setting and its field.
 */
function register_settings(): void {
	register_setting(
		'reading',
		'polan_catalogue_page',
		array(
			'type'              => 'integer',
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'show_in_rest'      => true,
		)
	);

	add_settings_field(
		'polan_catalogue_page',
		__( 'Products catalogue page', 'polan-thailand-core' ),
		static function () {
			wp_dropdown_pages(
				array(
					'name'              => 'polan_catalogue_page',
					'id'                => 'polan_catalogue_page',
					'selected'          => (int) get_option( 'polan_catalogue_page', 0 ),
					'show_option_none'  => esc_html__( '— Select —', 'polan-thailand-core' ),
					'option_none_value' => '0',
				)
			);
			echo '<p class="description">' . esc_html__( 'The page that contains the Product catalogue block. Product pages link back to it.', 'polan-thailand-core' ) . '</p>';
		},
		'reading',
		'default',
		array( 'label_for' => 'polan_catalogue_page' )
	);
}
add_action( 'admin_init', __NAMESPACE__ . '\register_settings' );
