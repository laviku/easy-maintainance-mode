<?php
/**
 * Uninstall: remove plugin settings. Maintenance pages are kept as regular content.
 *
 * @package EasyMaintenanceMode
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'emm_settings' );
