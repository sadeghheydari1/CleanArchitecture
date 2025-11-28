<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    WhatsApp_Notifications
 * @subpackage WhatsApp_Notifications/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    WhatsApp_Notifications
 * @subpackage WhatsApp_Notifications/admin
 * @author     Sadegh Heidari
 */
class WhatsApp_Notifications_Admin {

    private $plugin_name;
    private $version;
    private $options;

    public function __construct( $plugin_name, $version ) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        $this->options = get_option( $this->plugin_name );
    }

    public function enqueue_styles() {
        wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/whatsapp-notifications-admin.css', array(), $this->version, 'all' );
    }

    public function add_plugin_admin_menu() {
        add_options_page(
            'تنظیمات اعلان‌های واتساپ',
            'اعلان‌های واتساپ',
            'manage_options',
            $this->plugin_name,
            array( $this, 'display_plugin_setup_page' )
        );
    }

    public function display_plugin_setup_page() {
        include_once( 'partials/' . $this->plugin_name . '-admin-display.php' );
    }

    public function register_settings() {
        register_setting(
            $this->plugin_name,
            $this->plugin_name,
            array( $this, 'sanitize' )
        );

        // API Settings Section
        add_settings_section(
            'api_settings_section',
            'تنظیمات UltraMsg',
            null,
            $this->plugin_name
        );

        add_settings_field( 'ultramsg_instance_id', 'Instance ID', array( $this, 'text_callback' ), $this->plugin_name, 'api_settings_section', array( 'id' => 'ultramsg_instance_id' ) );
        add_settings_field( 'ultramsg_token', 'Token', array( $this, 'text_callback' ), $this->plugin_name, 'api_settings_section', array( 'id' => 'ultramsg_token' ) );
        add_settings_field( 'admin_whatsapp_number', 'شماره واتساپ مدیر', array( $this, 'text_callback' ), $this->plugin_name, 'api_settings_section', array( 'id' => 'admin_whatsapp_number' ) );

        $notifications = array(
            'new_comment' => 'اعلان نظر جدید',
            'user_registration' => 'اعلان ثبت‌نام کاربر',
            'user_login' => 'اعلان ورود کاربر',
            'new_order' => 'اعلان سفارش جدید',
            'payment_complete' => 'اعلان پرداخت موفق',
            'order_status_change' => 'اعلان تغییر وضعیت سفارش'
        );

        foreach ( $notifications as $key => $title ) {
            add_settings_section(
                $key . '_section',
                $title,
                null,
                $this->plugin_name
            );

            add_settings_field( $key . '_admin_enable', 'ارسال برای مدیر', array( $this, 'checkbox_callback' ), $this->plugin_name, $key . '_section', array( 'id' => $key . '_admin_enable' ) );
            add_settings_field( $key . '_admin_message', 'پیام مدیر', array( $this, 'textarea_callback' ), $this->plugin_name, $key . '_section', array( 'id' => $key . '_admin_message' ) );
            add_settings_field( $key . '_customer_enable', 'ارسال برای مشتری', array( $this, 'checkbox_callback' ), $this->plugin_name, $key . '_section', array( 'id' => $key . '_customer_enable' ) );
            add_settings_field( $key . '_customer_message', 'پیام مشتری', array( $this, 'textarea_callback' ), $this->plugin_name, $key . '_section', array( 'id' => $key . '_customer_message' ) );
        }
    }

    public function sanitize( $input ) {
        $sanitized_input = array();
        if ( isset( $input['ultramsg_instance_id'] ) ) $sanitized_input['ultramsg_instance_id'] = sanitize_text_field( $input['ultramsg_instance_id'] );
        if ( isset( $input['ultramsg_token'] ) ) $sanitized_input['ultramsg_token'] = sanitize_text_field( $input['ultramsg_token'] );
        if ( isset( $input['admin_whatsapp_number'] ) ) $sanitized_input['admin_whatsapp_number'] = sanitize_text_field( $input['admin_whatsapp_number'] );

        $notifications = array( 'new_comment', 'user_registration', 'user_login', 'new_order', 'payment_complete', 'order_status_change' );
        foreach ( $notifications as $key ) {
            if ( isset( $input[ $key . '_admin_enable' ] ) ) $sanitized_input[ $key . '_admin_enable' ] = '1';
            if ( isset( $input[ $key . '_admin_message' ] ) ) $sanitized_input[ $key . '_admin_message' ] = sanitize_textarea_field( $input[ $key . '_admin_message' ] );
            if ( isset( $input[ $key . '_customer_enable' ] ) ) $sanitized_input[ $key . '_customer_enable' ] = '1';
            if ( isset( $input[ $key . '_customer_message' ] ) ) $sanitized_input[ $key . '_customer_message' ] = sanitize_textarea_field( $input[ $key . '_customer_message' ] );
        }

        return $sanitized_input;
    }

    public function text_callback( $args ) {
        $id = $args['id'];
        printf(
            '<input type="text" id="%s" name="%s[%s]" value="%s" size="50" />',
            $id,
            $this->plugin_name,
            $id,
            isset( $this->options[$id] ) ? esc_attr( $this->options[$id] ) : ''
        );
    }

    public function checkbox_callback( $args ) {
        $id = $args['id'];
        printf(
            '<input type="checkbox" id="%s" name="%s[%s]" value="1" %s />',
            $id,
            $this->plugin_name,
            $id,
            isset( $this->options[$id] ) ? 'checked' : ''
        );
    }

    public function textarea_callback( $args ) {
        $id = $args['id'];
        printf(
            '<textarea id="%s" name="%s[%s]" rows="5" cols="50" style="direction: rtl;">%s</textarea>',
            $id,
            $this->plugin_name,
            $id,
            isset( $this->options[$id] ) ? esc_attr( $this->options[$id] ) : ''
        );
        echo '<p class="description">می‌توانید از متغیرهایی مانند [customer_name], [order_id], [order_total], [site_title] و غیره استفاده کنید.</p>';
    }
}
