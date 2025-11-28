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

    public function add_floating_button() {
        if ( empty( $this->options['floating_button_enable'] ) || empty( $this->options['floating_button_number'] ) ) {
            return;
        }

        $number = esc_attr( $this->options['floating_button_number'] );
        $message = urlencode( esc_attr( $this->options['floating_button_message'] ) );
        $whatsapp_url = "https://wa.me/{$number}?text={$message}";
        ?>
        <style>
            .whatsapp-floating-button {
                position: fixed;
                bottom: 20px;
                left: 20px;
                z-index: 1000;
            }
            .whatsapp-floating-button a {
                display: block;
                width: 60px;
                height: 60px;
                background-color: #25D366;
                color: #FFF;
                border-radius: 50%;
                text-align: center;
                font-size: 30px;
                line-height: 60px;
                box-shadow: 2px 2px 3px #999;
                transition: transform 0.2s;
            }
            .whatsapp-floating-button a:hover {
                transform: scale(1.1);
            }
            .whatsapp-floating-button svg {
                width: 36px;
                height: 36px;
                vertical-align: middle;
            }
        </style>
        <div class="whatsapp-floating-button">
            <a href="<?php echo $whatsapp_url; ?>" target="_blank" rel="noopener noreferrer">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M16.75 13.96c.27.13.42.2.5.28.18.17.2.33.22.42.02.13.02.6-.08 1.18-.1.58-.68 1.1-1.15 1.25-.47.15-1.03.2-1.58.1-1.1-.2-2.13-.53-3.08-1.15-.95-.6-1.75-1.37-2.4-2.23-.63-.85-1.1-1.8-1.38-2.83-.28-1.04-.15-1.9.3-2.6.45-.7 1.03-1.13 1.68-1.13.13 0 .25.02.38.03.18.02.3.02.4.02.13 0 .23 0 .3.02.3.05.45.4.53.56.08.16.2.45.28.62.08.17.13.3.17.38.1.2.13.3.1.45-.02.15-.08.3-.17.42-.1.13-.2.22-.28.3-.1.1-.18.18-.28.28-.1.1-.13.14-.08.28.05.14.3.5.78 1.1.48.6.93.97 1.13 1.1.2.13.33.17.48.1.15-.05.4-.18.55-.38.15-.2.28-.42.4-.62.13-.2.28-.3.45-.22.17.08.95.45 1.1.53.15.08.25.13.3.17.05.04.1.1.1.13zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"/></svg>
            </a>
        </div>
        <?php
    }

    public function new_comment_notification( $comment_id, $comment_object ) {
        if ( ! empty( $this->options['new_comment_admin_enable'] ) ) {
            $message = $this->replace_placeholders( $this->options['new_comment_admin_message'], array( 'comment' => $comment_object ) );
            $this->send_whatsapp_message( $this->options['admin_whatsapp_number'], $message );
        }
        if ( ! empty( $this->options['new_comment_customer_enable'] ) ) {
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
