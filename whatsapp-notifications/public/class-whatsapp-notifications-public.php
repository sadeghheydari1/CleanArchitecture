<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://example.com/
 * @since      1.0.0
 *
 * @package    WhatsApp_Notifications
 * @subpackage WhatsApp_Notifications/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for the public-facing side of the site.
 *
 * @package    WhatsApp_Notifications
 * @subpackage WhatsApp_Notifications/public
 * @author     Your Name <email@example.com>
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

    public function new_comment_notification( $comment_id, $comment_object ) {
        if ( ! empty( $this->options['new_comment_admin_enable'] ) ) {
            $message = $this->replace_placeholders( $this->options['new_comment_admin_message'], array( 'comment' => $comment_object ) );
            $this->send_whatsapp_message( $this->options['admin_whatsapp_number'], $message );
        }
        if ( ! empty( $this->options['new_comment_customer_enable'] ) ) {
            // Check if the comment author is a registered user
            if ( $comment_object->user_id ) {
                $customer_number = get_user_meta( $comment_object->user_id, 'billing_phone', true );
                if ( $customer_number ) {
                    $message = $this->replace_placeholders( $this->options['new_comment_customer_message'], array( 'comment' => $comment_object ) );
                    $this->send_whatsapp_message( $customer_number, $message );
                }
            }
        }
    }

    public function user_registration_notification( $user_id ) {
        $user = get_userdata( $user_id );
        if ( ! empty( $this->options['user_registration_admin_enable'] ) ) {
            $message = $this->replace_placeholders( $this->options['user_registration_admin_message'], array( 'user' => $user ) );
            $this->send_whatsapp_message( $this->options['admin_whatsapp_number'], $message );
        }
        if ( ! empty( $this->options['user_registration_customer_enable'] ) ) {
            $customer_number = get_user_meta( $user_id, 'billing_phone', true );
            if ( $customer_number ) {
                $message = $this->replace_placeholders( $this->options['user_registration_customer_message'], array( 'user' => $user ) );
                $this->send_whatsapp_message( $customer_number, $message );
            }
        }
    }

    public function user_login_notification( $user_login, $user ) {
        if ( ! empty( $this->options['user_login_admin_enable'] ) ) {
            $message = $this->replace_placeholders( $this->options['user_login_admin_message'], array( 'user' => $user ) );
            $this->send_whatsapp_message( $this->options['admin_whatsapp_number'], $message );
        }
        if ( ! empty( $this->options['user_login_customer_enable'] ) ) {
            $customer_number = get_user_meta( $user->ID, 'billing_phone', true );
            if ( $customer_number ) {
                $message = $this->replace_placeholders( $this->options['user_login_customer_message'], array( 'user' => $user ) );
                $this->send_whatsapp_message( $customer_number, $message );
            }
        }
    }

    public function new_order_notification( $order_id ) {
        $order = wc_get_order( $order_id );
        if ( ! empty( $this->options['new_order_admin_enable'] ) ) {
            $message = $this->replace_placeholders( $this->options['new_order_admin_message'], array( 'order' => $order ) );
            $this->send_whatsapp_message( $this->options['admin_whatsapp_number'], $message );
        }
        if ( ! empty( $this->options['new_order_customer_enable'] ) ) {
            $customer_number = $order->get_billing_phone();
            if ( $customer_number ) {
                $message = $this->replace_placeholders( $this->options['new_order_customer_message'], array( 'order' => $order ) );
                $this->send_whatsapp_message( $customer_number, $message );
            }
        }
    }

    public function payment_complete_notification( $order_id ) {
        $order = wc_get_order( $order_id );
        if ( ! empty( $this->options['payment_complete_admin_enable'] ) ) {
            $message = $this->replace_placeholders( $this->options['payment_complete_admin_message'], array( 'order' => $order ) );
            $this->send_whatsapp_message( $this->options['admin_whatsapp_number'], $message );
        }
        if ( ! empty( $this->options['payment_complete_customer_enable'] ) ) {
            $customer_number = $order->get_billing_phone();
            if ( $customer_number ) {
                $message = $this->replace_placeholders( $this->options['payment_complete_customer_message'], array( 'order' => $order ) );
                $this->send_whatsapp_message( $customer_number, $message );
            }
        }
    }

    public function order_status_change_notification( $order_id, $old_status, $new_status, $order ) {
        if ( ! empty( $this->options['order_status_change_admin_enable'] ) ) {
            $message = $this->replace_placeholders( $this->options['order_status_change_admin_message'], array( 'order' => $order, 'old_status' => $old_status, 'new_status' => $new_status ) );
            $this->send_whatsapp_message( $this->options['admin_whatsapp_number'], $message );
        }
        if ( ! empty( $this->options['order_status_change_customer_enable'] ) ) {
            $customer_number = $order->get_billing_phone();
            if ( $customer_number ) {
                $message = $this->replace_placeholders( $this->options['order_status_change_customer_message'], array( 'order' => $order, 'old_status' => $old_status, 'new_status' => $new_status ) );
                $this->send_whatsapp_message( $customer_number, $message );
            }
        }
    }

    private function replace_placeholders( $message, $data ) {
        if ( isset( $data['comment'] ) ) {
            $message = str_replace( '[comment_author]', $data['comment']->comment_author, $message );
            $message = str_replace( '[comment_content]', $data['comment']->comment_content, $message );
        }
        if ( isset( $data['user'] ) ) {
            $message = str_replace( '[customer_name]', $data['user']->display_name, $message );
        }
        if ( isset( $data['order'] ) ) {
            $message = str_replace( '[customer_name]', $data['order']->get_billing_first_name(), $message );
            $message = str_replace( '[order_id]', $data['order']->get_id(), $message );
            $message = str_replace( '[order_total]', $data['order']->get_total(), $message );
            $message = str_replace( '[order_status]', $data['order']->get_status(), $message );
        }
        if ( isset( $data['old_status'] ) ) {
            $message = str_replace( '[old_status]', $data['old_status'], $message );
        }
        if ( isset( $data['new_status'] ) ) {
            $message = str_replace( '[new_status]', $data['new_status'], $message );
        }
        $message = str_replace( '[site_title]', get_bloginfo( 'name' ), $message );

        return $message;
    }

    private function send_whatsapp_message( $to, $message ) {
        if ( empty( $this->options['api_key'] ) || empty( $this->options['api_endpoint_url'] ) || empty( $to ) || empty( $message ) ) {
            return;
        }

        $api_key = $this->options['api_key'];
        $api_url = $this->options['api_endpoint_url'];

        $body = array(
            'to' => $to,
            'message' => $message,
        );

        $args = array(
            'body' => json_encode( $body ),
            'headers' => array(
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $api_key,
            ),
        );

        $response = wp_remote_post( $api_url, $args );

        if ( is_wp_error( $response ) ) {
            error_log( 'WhatsApp Notification Error: ' . $response->get_error_message() );
        }
    }
}
