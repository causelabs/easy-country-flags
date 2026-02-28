<?php

/**
 * Plugin Name: Easy Country Flags
 * Plugin URI: https://github.com/CauseLabs/easy-country-flags
 * Description: Adds an easy to use shortcode [ecf_flag] to quickly display an SVG image of the specified country's flag. Purpose-built and bloat free, this plugin requires no configuration.
 * Version: 1.0.0
 * Requires at least: 5.9
 * Tested up to: 6.9
 * Requires PHP: 7.4
 * Author: CauseLabs
 * Author URI: https://causelabs.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: easy-country-flags
 * Domain Path: /languages
 *
 * @package Easy_Country_Flags
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ECF_VERSION', '1.0.0' );
define( 'ECF_PLUGIN_FILE', __FILE__ );
define( 'ECF_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ECF_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once ECF_PLUGIN_DIR . 'includes/class-ecf-shortcode.php';

add_action( 'init', 'ecf_register_shortcode' );

/**
 * Register the ecf_flag shortcode.
 */
function ecf_register_shortcode() {
	add_shortcode( 'ecf_flag', array( 'ECF_Shortcode', 'render' ) );
}
