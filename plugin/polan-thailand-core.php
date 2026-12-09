<?php
/**
 * Plugin Name:       POLAN Thailand Core
 * Description:       Products, product categories and catalogue blocks for the POLAN Thailand website. Business data lives here so it survives a change of theme.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.0
 * Author:            POLAN Thailand internship team
 * Text Domain:       polan-thailand-core
 * Domain Path:       /languages
 * Update URI:        false
 * License:           Proprietary
 *
 * @package PolanCore
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

const VERSION     = '0.1.0';
const POST_TYPE   = 'polan_product';
const TEXT_DOMAIN = 'polan-thailand-core';

define( 'POLAN_CORE_FILE', __FILE__ );
define( 'POLAN_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'POLAN_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once POLAN_CORE_DIR . 'includes/taxonomies.php';
require_once POLAN_CORE_DIR . 'includes/post-type.php';
require_once POLAN_CORE_DIR . 'includes/meta.php';
require_once POLAN_CORE_DIR . 'includes/products.php';
require_once POLAN_CORE_DIR . 'includes/catalogue.php';
require_once POLAN_CORE_DIR . 'includes/pending-actions.php';
require_once POLAN_CORE_DIR . 'includes/blocks.php';
require_once POLAN_CORE_DIR . 'includes/settings.php';

if ( is_admin() ) {
	require_once POLAN_CORE_DIR . 'includes/admin.php';
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once POLAN_CORE_DIR . 'includes/cli.php';
}

/**
 * Translations: WordPress loads languages/polan-thailand-core-{locale}.mo
 * just in time; the explicit call keeps older versions working.
 */
add_action(
	'init',
	static function () {
		load_plugin_textdomain( TEXT_DOMAIN, false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	},
	0
);

/**
 * New rewrite rules for /products/<name>/ are written once, on activation.
 */
register_activation_hook(
	__FILE__,
	static function () {
		register_taxonomies();
		register_post_type_product();
		flush_rewrite_rules();
	}
);

register_deactivation_hook(
	__FILE__,
	static function () {
		flush_rewrite_rules();
	}
);
