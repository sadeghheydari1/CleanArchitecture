<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      2.0.0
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

        add_settings_section(
            'api_settings_section',
            'تنظیمات API رسمی واتساپ (Meta)',
            null,
            $this->plugin_name
        );

        add_settings_field( 'whatsapp_phone_number_id', 'Phone Number ID', array( $this, 'text_callback' ), $this->plugin_name, 'api_settings_section', array( 'id' => 'whatsapp_phone_number_id' ) );
        add_settings_field( 'whatsapp_access_token', 'Access Token', array( $this, 'text_callback' ), $this->plugin_name, 'api_settings_section', array( 'id' => 'whatsapp_access_token' ) );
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

            // Admin settings
            add_settings_field( $key . '_admin_enable', 'ارسال برای مدیر', array( $this, 'checkbox_callback' ), $this->plugin_name, $key . '_section', array( 'id' => $key . '_admin_enable' ) );
            add_settings_field( $key . '_admin_template_name', 'نام قالب مدیر', array( $this, 'text_callback' ), $this->plugin_name, $key . '_section', array( 'id' => $key . '_admin_template_name' ) );
            add_settings_field( $key . '_admin_template_params', 'پارامترهای قالب مدیر', array( $this, 'textarea_callback' ), $this->plugin_name, $key . '_section', array( 'id' => $key . '_admin_template_params' ) );

            // Customer settings
            add_settings_field( $key . '_customer_enable', 'ارسال برای مشتری', array( $this, 'checkbox_callback' ), $this->plugin_name, $key . '_section', array( 'id' => $key . '_customer_enable' ) );
            add_settings_field( $key . '_customer_template_name', 'نام قالب مشتری', array( $this, 'text_callback' ), $this->plugin_name, $key . '_section', array( 'id' => $key . '_customer_template_name' ) );
            add_settings_field( $key . '_customer_template_params', 'پارامترهای قالب مشتری', array( $this, 'textarea_callback' ), $this->plugin_name, $key . '_section', array( 'id' => $key . '_customer_template_params' ) );
        }
    }

    public function sanitize( $input ) {
        $sanitized_input = array();

        if ( isset( $input['whatsapp_phone_number_id'] ) ) $sanitized_input['whatsapp_phone_number_id'] = sanitize_text_field( $input['whatsapp_phone_number_id'] );
        if ( isset( $input['whatsapp_access_token'] ) ) $sanitized_input['whatsapp_access_token'] = sanitize_text_field( $input['whatsapp_access_token'] );
        if ( isset( $input['admin_whatsapp_number'] ) ) $sanitized_input['admin_whatsapp_number'] = sanitize_text_field( $input['admin_whatsapp_number'] );

        $notifications = array( 'new_comment', 'user_registration', 'user_login', 'new_order', 'payment_complete', 'order_status_change' );
        foreach ( $notifications as $key ) {
            if ( isset( $input[ $key . '_admin_enable' ] ) ) $sanitized_input[ $key . '_admin_enable' ] = '1';
            if ( isset( $input[ $key . '_admin_template_name' ] ) ) $sanitized_input[ $key . '_admin_template_name' ] = sanitize_text_field( $input[ $key . '_admin_template_name' ] );
            if ( isset( $input[ $key . '_admin_template_params' ] ) ) $sanitized_input[ $key . '_admin_template_params' ] = sanitize_textarea_field( $input[ $key . '_admin_template_params' ] );

            if ( isset( $input[ $key . '_customer_enable' ] ) ) $sanitized_input[ $key . '_customer_enable' ] = '1';
            if ( isset( $input[ $key . '_customer_template_name' ] ) ) $sanitized_input[ $key . '_customer_template_name' ] = sanitize_text_field( $input[ $key . '_customer_template_name' ] );
            if ( isset( $input[ $key . '_customer_template_params' ] ) ) $sanitized_input[ $key . '_customer_template_params' ] = sanitize_textarea_field( $input[ $key . '_customer_template_params' ] );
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
            '<textarea id="%s" name="%s[%s]" rows="3" cols="50" style="direction: ltr;">%s</textarea>',
            $id,
            $this->plugin_name,
            $id,
            isset( $this->options[$id] ) ? esc_attr( $this->options[$id] ) : ''
        );
        echo '<p class="description">متغیرهای قالب را به ترتیب و با کاما (,) از هم جدا کنید. مثال: [customer_name],[order_id],[order_total]</p>';
    }
}
