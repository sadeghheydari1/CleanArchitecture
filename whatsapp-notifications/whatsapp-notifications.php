<?php
/**
 * Plugin Name: WhatsApp Notifications
 * Description: Sends notifications to admin and customers via WhatsApp for various events.
 * Version: 2.0.0
 * Author: Sadegh Heidari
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
define( 'WHATSAPP_NOTIFICATIONS_VERSION', '2.0.0' );

/**
 * The core plugin class.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-whatsapp-notifications.php';

/**
 * Begins execution of the plugin.
 */
function run_whatsapp_notifications() {
    $plugin = new WhatsApp_Notifications();
    $plugin->run();
}
run_whatsapp_notifications();
