<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://example.com/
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
 * @author     Your Name <email@example.com>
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

    public function add_plugin_admin_menu() {
        add_options_page(
            'WhatsApp Notifications Settings',
            'WhatsApp Notifications',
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
            'API Settings',
            array( $this, 'print_section_info' ),
            $this->plugin_name
        );

        add_settings_field(
            'api_key',
            'API Key',
            array( $this, 'api_key_callback' ),
            $this->plugin_name,
            'api_settings_section'
        );

        add_settings_field(
            'api_endpoint_url',
            'API Endpoint URL',
            array( $this, 'api_endpoint_url_callback' ),
            $this->plugin_name,
            'api_settings_section'
        );

        add_settings_field(
            'admin_whatsapp_number',
            'Admin WhatsApp Number',
            array( $this, 'admin_whatsapp_number_callback' ),
            $this->plugin_name,
            'api_settings_section'
        );

        $notifications = array(
            'new_comment' => 'New Comment Notification',
            'user_registration' => 'User Registration Notification',
            'user_login' => 'User Login Notification',
            'new_order' => 'New Order Notification',
            'payment_complete' => 'Payment Complete Notification',
            'order_status_change' => 'Order Status Change Notification'
        );

        foreach ( $notifications as $key => $title ) {
            add_settings_section(
                $key . '_section',
                $title,
                array( $this, 'print_section_info' ),
                $this->plugin_name
            );

            add_settings_field(
                $key . '_admin_enable',
                'Enable for Admin',
                array( $this, 'checkbox_callback' ),
                $this->plugin_name,
                $key . '_section',
                array( 'id' => $key . '_admin_enable' )
            );

            add_settings_field(
                $key . '_admin_message',
                'Admin Message',
                array( $this, 'textarea_callback' ),
                $this->plugin_name,
                $key . '_section',
                array( 'id' => $key . '_admin_message' )
            );

            add_settings_field(
                $key . '_customer_enable',
                'Enable for Customer',
                array( $this, 'checkbox_callback' ),
                $this->plugin_name,
                $key . '_section',
                array( 'id' => $key . '_customer_enable' )
            );

            add_settings_field(
                $key . '_customer_message',
                'Customer Message',
                array( $this, 'textarea_callback' ),
                $this->plugin_name,
                $key . '_section',
                array( 'id' => $key . '_customer_message' )
            );
        }
    }

    public function sanitize( $input ) {
        $sanitized_input = array();
        if ( isset( $input['api_key'] ) ) {
            $sanitized_input['api_key'] = sanitize_text_field( $input['api_key'] );
        }
        if ( isset( $input['api_endpoint_url'] ) ) {
            $sanitized_input['api_endpoint_url'] = esc_url_raw( $input['api_endpoint_url'] );
        }
        if ( isset( $input['admin_whatsapp_number'] ) ) {
            $sanitized_input['admin_whatsapp_number'] = sanitize_text_field( $input['admin_whatsapp_number'] );
        }

        $notifications = array( 'new_comment', 'user_registration', 'user_login', 'new_order', 'payment_complete', 'order_status_change' );
        foreach ( $notifications as $key ) {
            if ( isset( $input[ $key . '_admin_enable' ] ) ) {
                $sanitized_input[ $key . '_admin_enable' ] = '1';
            }
            if ( isset( $input[ $key . '_admin_message' ] ) ) {
                $sanitized_input[ $key . '_admin_message' ] = sanitize_textarea_field( $input[ $key . '_admin_message' ] );
            }
            if ( isset( $input[ $key . '_customer_enable' ] ) ) {
                $sanitized_input[ $key . '_customer_enable' ] = '1';
            }
            if ( isset( $input[ $key . '_customer_message' ] ) ) {
                $sanitized_input[ $key . '_customer_message' ] = sanitize_textarea_field( $input[ $key . '_customer_message' ] );
            }
        }

        return $sanitized_input;
    }

    public function print_section_info() {
        // print 'Enter your settings below:';
    }

    public function api_key_callback() {
        printf(
            '<input type="text" id="api_key" name="%s[api_key]" value="%s" size="50" />',
            $this->plugin_name,
            isset( $this->options['api_key'] ) ? esc_attr( $this->options['api_key'] ) : ''
        );
    }

    public function api_endpoint_url_callback() {
        printf(
            '<input type="text" id="api_endpoint_url" name="%s[api_endpoint_url]" value="%s" size="50" />',
            $this->plugin_name,
            isset( $this->options['api_endpoint_url'] ) ? esc_attr( $this->options['api_endpoint_url'] ) : ''
        );
    }

    public function admin_whatsapp_number_callback() {
        printf(
            '<input type="text" id="admin_whatsapp_number" name="%s[admin_whatsapp_number]" value="%s" size="50" />',
            $this->plugin_name,
            isset( $this->options['admin_whatsapp_number'] ) ? esc_attr( $this->options['admin_whatsapp_number'] ) : ''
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
            '<textarea id="%s" name="%s[%s]" rows="5" cols="50">%s</textarea>',
            $id,
            $this->plugin_name,
            $id,
            isset( $this->options[$id] ) ? esc_attr( $this->options[$id] ) : ''
        );
        echo '<p class="description">You can use placeholders like [customer_name], [order_id], [order_total], [site_title], etc.</p>';
    }
}
