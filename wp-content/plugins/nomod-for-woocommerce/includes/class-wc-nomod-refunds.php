<?php
if (! defined('ABSPATH')) {
    exit;
}

class WC_Nomod_Refund_Sync
{
    /**
     * Store the successful API response temporarily between hooks.
     * @var array|null
     */
    private static $nomod_response_data = null;

    /**
     * A flag to prevent the API call from being made when a refund is created by a webhook.
     * @var bool
     */
    private static $is_processing_webhook_refund = false;

    public static function init()
    {
        add_action(
            'woocommerce_refund_created',
            [self::class, 'save_api_data_after_refund_creation'],
            10,
            2
        );
        add_action(
            'wp_ajax_woocommerce_delete_refund',
            [self::class, 'prevent_and_trigger_refresh'],
            1
        );
        add_action('admin_notices', [self::class, 'show_deletion_notice']);
        add_action(
            'admin_footer',
            [self::class, 'add_ajax_redirect_script']
        );
    }

    /**
     * Fired AFTER the refund has been successfully saved to the database.
     * We use this to add the Nomod transaction ID to the refund meta.
     *
     * @param int   $refund_id The ID of the newly created refund.
     * @param array $args      The arguments used to create the refund.
     */
    public static function save_api_data_after_refund_creation($refund_id, $args)
    {
        if (empty(self::$nomod_response_data) || self::$is_processing_webhook_refund) {
            return;
        }

        $order = wc_get_order($args['order_id']);
        if (!$order || $order->get_payment_method() !== 'nomod') {
            return;
        }

        $refund = wc_get_order($refund_id);
        $nomod_response_data = self::$nomod_response_data;
        $nomod_refund_id = $nomod_response_data['refund']['id'] ?? null;

        if ($refund && $nomod_refund_id) {
            $refund_meta_key = '_nomod_refund_processed_' . $nomod_refund_id;
            $order->add_meta_data($refund_meta_key, 'yes', true);
            $order->save();

            $refund->update_meta_data('_nomod_refund_id', $nomod_refund_id);
            $refund->save();

            $order->add_order_note(
                sprintf(
                    'Refund of %s has been successfully processed via Nomod. Refund ID: %s',
                    wc_price($refund->get_amount(), ['currency' => $order->get_currency()]),
                    $nomod_refund_id
                )
            );
            $order->save();
        }

        self::$nomod_response_data = null;
    }

    /**
     * Sends refund data to the Nomod API.
     *
     * @param array $refund_data The data to send.
     * @param int   $order_id    The ID of the WooCommerce order.
     * @return array The decoded JSON response from the API.
     */
    public static function notify_refund($refund_data, $order_id)
    {
        return WC_Nomod_API::post($refund_data, 'woocommerce/refund/' . $order_id);
    }

    public static function set_webhook_flag()
    {
        self::$is_processing_webhook_refund = true;
    }

    public static function reset_webhook_flag()
    {
        self::$is_processing_webhook_refund = false;
    }

    /**
     * This method is called directly by the main gateway class's process_refund() method.
     * It performs the API call and handles the success/failure logic.
     *
     * @param int    $order_id The ID of the order to refund.
     * @param float  $amount   The amount to refund.
     * @param string $reason   The reason for the refund.
     * @return bool|WP_Error True on success, WP_Error on failure.
     */
    public static function process_admin_refund($order_id, $amount, $reason)
    {
        $order = wc_get_order($order_id);
        $logger = wc_get_logger();

        if (!$order || $order->get_payment_method() !== 'nomod') {
            return new WP_Error('refund_error', 'Invalid order or payment method.');
        }

        if ($amount <= 0) {
            return new WP_Error('refund_error', 'Invalid refund amount.');
        }

        try {
            // Generate a unique idempotency key for this request.
            $idempotency_key = WC_Nomod_Utils::generate_uuid_v4();

            $refund_data = [
                'order_id'      => $order->get_id(),
                'order_key'     => $order->get_order_key(),
                'amount' => (float)$amount,
                'reason' => $reason ?: 'Refund from WooCommerce',
                'currency'      => $order->get_currency(),
                'idempotency_key' => $idempotency_key,
            ];

            $response = self::notify_refund($refund_data, $order->get_id());

            if ($response && isset($response['refund']) && isset($response['refund']['refund_status']) && $response['refund']['refund_status'] === 'completed') {
                self::$nomod_response_data = $response;
                return true;
            } else {
                $error_message = $response['message'] ?? WC_Nomod_Messages::get_message('refund_error');
                return new WP_Error('refund_api_error', sprintf(__('Nomod Refund Failed: %s', 'nomod-for-woocommerce'), $error_message));
            }
        } catch (Exception $e) {
            $user_message = sprintf(
                __('Nomod Refund Failed: %s', 'nomod-for-woocommerce'),
                $e->getMessage()
            );

            return new WP_Error('refund_api_error', $user_message);
        }
    }

    /**
     * 1. PREVENT the deletion.
     * 2. PREPARE the server-side messages.
     * 3. SEND the refresh command back to the browser.
     */
    public static function prevent_and_trigger_refresh()
    {
        if (
            !isset($_POST['refund_id']) ||
            !isset($_POST['security']) ||
            !wp_verify_nonce(wp_unslash($_POST['security']), 'order-item')
        ) {
            return;
        }

        $refund_id = absint($_POST['refund_id']);
        $refund = wc_get_order($refund_id);

        if (!$refund || $refund->get_type() !== 'shop_order_refund') {
            return;
        }

        $order = wc_get_order($refund->get_parent_id());

        // If it's not a Nomod order or is a manual refund, do nothing.
        if (!$order || $order->get_payment_method() !== 'nomod' || !$refund->get_meta('_nomod_refund_id', true)) {
            return;
        }

        // Add the permanent order note.
        $order->add_order_note(
            sprintf(
                __(
                    'Refund cannot be deleted: Refund #%d was not removed because Nomod does not support refund cancellations.',
                    'nomod-for-woocommerce'
                ),
                $refund_id,
                wp_get_current_user()->display_name
            )
        );

        // Set a transient to show an admin notice on the next page load.
        set_transient(
            'nomod_refund_blocked_' . get_current_user_id(),
            [
                'refund_id' => $refund_id,
                'order_id' => $order->get_id(),
            ],
            60
        );

        // Send a SUCCESS response containing the redirect URL.
        // The JavaScript will catch this and perform the refresh.
        wp_send_json_success(['reload' => true]);
    }

    /**
     * Display the admin notice that was stored in the transient.
     */
    public static function show_deletion_notice()
    {
        $user_id = get_current_user_id();
        $blocked_data = get_transient('nomod_refund_blocked_' . $user_id);

        if (!$blocked_data) {
            return;
        }

        delete_transient('nomod_refund_blocked_' . $user_id); // Show only once
?>
        <div class="notice notice-error is-dismissible">
            <p>
                <strong><?php _e(
                            'Refund cannot be deleted:',
                            'nomod-for-woocommerce'
                        ); ?></strong>
                <?php printf(
                    __(
                        'Refund #%1$d was not removed because Nomod does not support refund cancellations.',
                        'nomod-for-woocommerce'
                    ),
                    $blocked_data['refund_id'],
                ); ?>
            </p>
        </div>
    <?php
    }

    /**
     * Inject the tiny JavaScript listener into the admin page footer.
     */
    public static function add_ajax_redirect_script()
    {
        // Only run this script on the order edit page to be efficient
        $screen = get_current_screen();
        if (!$screen || !in_array($screen->id, ['shop_order', 'woocommerce_page_wc-orders'])) {
            return;
        }
    ?>
        <script type="text/javascript">
            jQuery(document).ready(function($) {
                // Listen for the completion of ANY AJAX request on this page
                $(document).ajaxComplete(function(event, xhr, settings) {
                    // Check if it was the refund deletion request
                    if (settings.data && settings.data.includes('action=woocommerce_delete_refund')) {
                        try {
                            var response = JSON.parse(xhr.responseText);
                            // Check if our server response includes the 'reload' command
                            if (response.success && response.data && response.data.reload) {
                                // If yes, simply reload the current page
                                window.location.reload();
                            }
                        } catch (e) {
                            // The response wasn't the JSON we expected, do nothing.
                        }
                    }
                });
            });
        </script>
<?php
    }
}
