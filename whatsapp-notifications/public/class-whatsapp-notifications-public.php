<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @since      2.0.0
 * @package    WhatsApp_Notifications
 * @subpackage WhatsApp_Notifications/public
 * @author     Sadegh Heidari
 */
class WhatsApp_Notifications_Public {

    private $plugin_name;
    private $version;
    private $options;

    public function __construct( $plugin_name, $version ) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        $this->options = get_option( $this->plugin_name );
    }

    private function trigger_notification( $event, $data ) {
        // Trigger for admin
        if ( ! empty( $this->options[ $event . '_admin_enable' ] ) ) {
            $template_name = $this->options[ $event . '_admin_template_name' ];
            $template_params_raw = $this->options[ $event . '_admin_template_params' ];
            $params = $this->replace_placeholders( $template_params_raw, $data );
            $this->send_whatsapp_message( $this->options['admin_whatsapp_number'], $template_name, $params );
        }

        // Trigger for customer
        if ( ! empty( $this->options[ $event . '_customer_enable' ] ) ) {
            $customer_number = '';
            if ( isset( $data['order'] ) ) {
                $customer_number = $data['order']->get_billing_phone();
            } elseif ( isset( $data['user'] ) ) {
                $customer_number = get_user_meta( $data['user']->ID, 'billing_phone', true );
            } elseif ( isset( $data['comment'] ) && $data['comment']->user_id ) {
                $customer_number = get_user_meta( $data['comment']->user_id, 'billing_phone', true );
            }

            if ( $customer_number ) {
                $template_name = $this->options[ $event . '_customer_template_name' ];
                $template_params_raw = $this->options[ $event . '_customer_template_params' ];
                $params = $this->replace_placeholders( $template_params_raw, $data );
                $this->send_whatsapp_message( $customer_number, $template_name, $params );
            }
        }
    }

    public function new_comment_notification( $comment_id, $comment_object ) {
        $this->trigger_notification( 'new_comment', array( 'comment' => $comment_object ) );
    }

    public function user_registration_notification( $user_id ) {
        $this->trigger_notification( 'user_registration', array( 'user' => get_userdata( $user_id ) ) );
    }

    public function user_login_notification( $user_login, $user ) {
        $this->trigger_notification( 'user_login', array( 'user' => $user ) );
    }

    public function new_order_notification( $order_id ) {
        $this->trigger_notification( 'new_order', array( 'order' => wc_get_order( $order_id ) ) );
    }

    public function payment_complete_notification( $order_id ) {
        $this->trigger_notification( 'payment_complete', array( 'order' => wc_get_order( $order_id ) ) );
    }

    public function order_status_change_notification( $order_id, $old_status, $new_status, $order ) {
        $data = array( 'order' => $order, 'old_status' => $old_status, 'new_status' => $new_status );
        $this->trigger_notification( 'order_status_change', $data );
    }

    private function replace_placeholders( $params_string, $data ) {
        if ( isset( $data['comment'] ) ) {
            $params_string = str_replace( '[comment_author]', $data['comment']->comment_author, $params_string );
            $params_string = str_replace( '[comment_content]', $data['comment']->comment_content, $params_string );
        }
        if ( isset( $data['user'] ) ) {
            $params_string = str_replace( '[customer_name]', $data['user']->display_name, $params_string );
        }
        if ( isset( $data['order'] ) ) {
            $params_string = str_replace( '[customer_name]', $data['order']->get_billing_first_name(), $params_string );
            $params_string = str_replace( '[order_id]', $data['order']->get_id(), $params_string );
            $params_string = str_replace( '[order_total]', $data['order']->get_total(), $params_string );
            $params_string = str_replace( '[order_status]', wc_get_order_status_name($data['order']->get_status()), $params_string );
        }
        if ( isset( $data['old_status'] ) ) {
            $params_string = str_replace( '[old_status]', wc_get_order_status_name($data['old_status']), $params_string );
        }
        if ( isset( $data['new_status'] ) ) {
            $params_string = str_replace( '[new_status]', wc_get_order_status_name($data['new_status']), $params_string );
        }
        $params_string = str_replace( '[site_title]', get_bloginfo( 'name' ), $params_string );

        return explode( ',', $params_string );
    }

    private function send_whatsapp_message( $to, $template_name, $params ) {
        if ( empty( $this->options['whatsapp_phone_number_id'] ) || empty( $this->options['whatsapp_access_token'] ) || empty( $to ) || empty( $template_name ) ) {
            return;
        }

        $phone_number_id = $this->options['whatsapp_phone_number_id'];
        $access_token = $this->options['whatsapp_access_token'];
        $api_url = "https://graph.facebook.com/v18.0/{$phone_number_id}/messages";

        $components = array();
        if ( ! empty( $params ) ) {
            $parameters = array();
            foreach( $params as $param ) {
                $parameters[] = array( 'type' => 'text', 'text' => trim($param) );
            }
            $components[] = array(
                'type' => 'body',
                'parameters' => $parameters,
            );
        }

        $body = array(
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'template',
            'template' => array(
                'name' => $template_name,
                'language' => array(
                    'code' => 'fa' // Assuming Persian templates. Change if needed.
                ),
                'components' => $components,
            ),
        );

        $args = array(
            'body' => json_encode( $body ),
            'headers' => array(
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $access_token,
            ),
        );

        $response = wp_remote_post( $api_url, $args );

        if ( is_wp_error( $response ) ) {
            error_log( 'WhatsApp Notification Error: ' . $response->get_error_message() );
        } else {
            $response_body = wp_remote_retrieve_body( $response );
            // Log successful or failed API responses from Meta for debugging
            error_log( 'WhatsApp API Response: ' . $response_body );
        }
    }
}
