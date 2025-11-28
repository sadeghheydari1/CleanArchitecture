<?php
/**
 * Plugin Name: WhatsApp Notifications
 * Plugin URI: https://example.com/
 * Description: Sends notifications to admin and customers via WhatsApp for various events.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com/
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: whatsapp-notifications
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}

// Define plugin constants
define( 'WHATSAPP_NOTIFICATIONS_VERSION', '1.0.0' );
define( 'WHATSAPP_NOTIFICATIONS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WHATSAPP_NOTIFICATIONS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-whatsapp-notifications.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_whatsapp_notifications() {

    $plugin = new WhatsApp_Notifications();
    $plugin->run();

}
run_whatsapp_notifications();
