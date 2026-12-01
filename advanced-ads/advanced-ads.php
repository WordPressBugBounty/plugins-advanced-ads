<?php
/**
 * Advanced Ads.
 *
 * @package   Advanced_Ads
 * @author    Advanced Ads <support@wpadvancedads.com>
 * @license   GPL-2.0-or-later
 * @link      https://wpadvancedads.com
 * @copyright since 2013 Advanced Ads GmbH
 *
 * @wordpress-plugin
 * Plugin Name:       Advanced Ads
 * Version:           2.0.34
 * Description:       Manage and optimize your ads in WordPress
 * Plugin URI:        https://wpadvancedads.com
 * Author:            Advanced Ads
 * Author URI:        https://wpadvancedads.com
 * Developer:         Advanced Ads
 * Developer URI:     https://wpadvancedads.com
 * Text Domain:       advanced-ads
 * Domain Path:       /languages
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.txt
 *
 * @requires
 * Requires at least: 6.9
 * Requires PHP:      7.4
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'ADVADS_FILE' ) ) {
	return;
}

define( 'ADVADS_FILE', __FILE__ );
define( 'ADVADS_VERSION', '2.0.34' );

// Load the autoloader.
require_once __DIR__ . '/includes/class-autoloader.php';
\AdvancedAds\Autoloader::get()->initialize();

// Without an autoloader stop here; the autoloader shows an admin notice.
if ( ! \AdvancedAds\Autoloader::get()->get_autoloader() ) {
	return;
}

// Load Action Scheduler if not already loaded.
$advads_action_scheduler = __DIR__ . '/vendor-prefixed/woocommerce/action-scheduler/action-scheduler.php';
if ( ! class_exists( 'ActionScheduler' ) && file_exists( $advads_action_scheduler ) ) {
	require_once $advads_action_scheduler;
}

/**
 * Returns the main instance of Advanced Ads.
 *
 * @since 1.46.0
 * @return \AdvancedAds\Plugin
 */
function wp_advads() {
	return \AdvancedAds\Plugin::get();
}

// Start it.
wp_advads();
