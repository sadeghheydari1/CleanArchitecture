<?php
/**
 * The core plugin class.
 *
 * @since      2.0.0
 * @package    WhatsApp_Notifications
 * @subpackage WhatsApp_Notifications/includes
 * @author     Sadegh Heidari
 */
class WhatsApp_Notifications {

    protected $loader;
    protected $plugin_name;
    protected $version;

    public function __construct() {
        if ( defined( 'WHATSAPP_NOTIFICATIONS_VERSION' ) ) {
            $this->version = WHATSAPP_NOTIFICATIONS_VERSION;
        } else {
            $this->version = '2.0.0';
        }
        $this->plugin_name = 'whatsapp-notifications';

        $this->load_dependencies();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    private function load_dependencies() {
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-whatsapp-notifications-loader.php';
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-whatsapp-notifications-admin.php';
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-whatsapp-notifications-public.php';
        $this->loader = new WhatsApp_Notifications_Loader();
    }

    private function define_admin_hooks() {
        $plugin_admin = new WhatsApp_Notifications_Admin( $this->get_plugin_name(), $this->get_version() );
        $this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
        $this->loader->add_action( 'admin_menu', $plugin_admin, 'add_plugin_admin_menu' );
        $this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );
    }

    private function define_public_hooks() {
        $plugin_public = new WhatsApp_Notifications_Public( $this->get_plugin_name(), $this->get_version() );
        $this->loader->add_action( 'wp_insert_comment', $plugin_public, 'new_comment_notification', 10, 2 );
        $this->loader->add_action( 'user_register', $plugin_public, 'user_registration_notification', 10, 1 );
        $this->loader->add_action( 'wp_login', $plugin_public, 'user_login_notification', 10, 2 );
        $this->loader->add_action( 'woocommerce_new_order', $plugin_public, 'new_order_notification', 10, 1 );
        $this->loader->add_action( 'woocommerce_payment_complete', $plugin_public, 'payment_complete_notification', 10, 1 );
        $this->loader->add_action( 'woocommerce_order_status_changed', $plugin_public, 'order_status_change_notification', 10, 4 );
    }

    public function run() {
        $this->loader->run();
    }

    public function get_plugin_name() {
        return $this->plugin_name;
    }

    public function get_loader() {
        return $this->loader;
    }

    public function get_version() {
        return $this->version;
    }
}
