<?php
/**
 * Plugin Name:       Easy Maintenance Mode
 * Description:       Put your site in maintenance mode with a custom page built from blocks, patterns or plain HTML.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            laviku
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       easy-maintainance-mode
 * Domain Path:       /languages
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

define( 'EMM_VERSION', '1.0.0' );
define( 'EMM_FILE', __FILE__ );
define( 'EMM_PATH', plugin_dir_path( __FILE__ ) );
define( 'EMM_URL', plugin_dir_url( __FILE__ ) );

require_once EMM_PATH . 'includes/class-emm-plugin.php';
require_once EMM_PATH . 'includes/class-emm-post-type.php';
require_once EMM_PATH . 'includes/class-emm-maintenance.php';
require_once EMM_PATH . 'includes/class-emm-blocks.php';
require_once EMM_PATH . 'includes/class-emm-patterns.php';
require_once EMM_PATH . 'includes/class-emm-settings.php';

register_activation_hook( __FILE__, array( 'EMM_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'EMM_Plugin', 'deactivate' ) );

add_action( 'plugins_loaded', array( 'EMM_Plugin', 'init' ) );
