<?php
if (! defined('ABSPATH')) {
    exit;
}

class WC_Nomod_Payment_Webhook
{
    const WEBHOOK_NAMESPACE = 'nomod/v1';
    const WEBHOOK_ROUTE = 'webhook';

    public static function init()
    {
        add_action('rest_api_init', [self::class, 'register_webhook_endpoint']);
    }

    public static function register_webhook_endpoint()
    {
        register_rest_route(self::WEBHOOK_NAMESPACE, '/' . self::WEBHOOK_ROUTE, [
            'methods' => 'POST',
            'callback' => [self::class, 'handle_nomod_payment_webhook'],
            'permission_callback' => '__return_true',
            'args' => [
                'order_id' => [
                    'required' => true,
                    'type' => 'integer',
                    'sanitize_callback' => 'absint',
                ],
                'id' => [
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ],
                'idempotency_key' => [
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ],
                'payment_status' => [
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ],
                'refund' => [
                    'required' => false,
                    'type' => 'object',
                    'description' => 'Details about the refund, if applicable.',
                    'properties' => [
                        'id' => [
                            'type' => 'string',
                            'sanitize_callback' => 'sanitize_text_field',
                            'required' => false,
                        ],
                        'refund_amount' => [
                            'type' => 'string',
                            'sanitize_callback' => 'sanitize_text_field',
                            'required' => false,
                        ],
                        'refund_status' => [
                            'type' => 'string',
                            'sanitize_callback' => 'sanitize_text_field',
                            'required' => false,
                        ],
                        'refund_reason' => [
                            'type' => 'string',
                            'sanitize_callback' => 'sanitize_text_field',
                            'required' => false,
                        ],
                    ],
                ],
                'order_key' => [
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ],
            ],
        ]);
    }

    public static function create_webhook()
    {
        $base_url = get_rest_url(null, self::WEBHOOK_NAMESPACE . '/' . self::WEBHOOK_ROUTE);
        $payload = [
            'webhook_url' => $base_url
        ];

        return WC_Nomod_API::post($payload, 'woocommerce/create-webhook');
    }

    public static function handle_nomod_payment_webhook(WP_REST_Request $request)
    {
        // Get the full payload from the request body
        $payload = $request->get_json_params();

        $is_valid = self::validate_webhook_request($request);
        if (!$is_valid) {
            return new WP_REST_Response([
                'success' => false,
                'message' => 'Invalid signature'
            ], 403);
        }

        $validation_result = self::validate_webhook_body($payload);
        if ($validation_result !== true) {
            return $validation_result;
        }

        $order_id = absint($payload['order_id']);
        $idempotency_key = $payload['idempotency_key'];
        $payment_status = $payload['payment_status'];
        $refund_data = isset($payload['refund']) ? $payload['refund'] : null;

        $order = wc_get_order($order_id);
        if (!$order) {
            return new WP_REST_Response([
                'success' => false,
                'message' => 'Order not found with id: ' . $order_id
            ], 404);
        }

        $webhook_meta_key = '_nomod_webhook_processed_' . $idempotency_key;
        if ($order->get_meta($webhook_meta_key, true)) {
            return new WP_REST_Response([
                'success' => true,
                'message' => 'Request already processed. Ignoring duplicate request'
            ], 200);
        }

        // Fallback check for orders handled by the previous plugin version.
        $old_idempotency_keys = $order->get_meta('_nomod_idempotency_keys', true) ?: [];
        if (is_array($old_idempotency_keys) && in_array($idempotency_key, $old_idempotency_keys, true)) {
            // Migrate this specific webhook ID to the new format for future webhooks.
            $order->add_meta_data($webhook_meta_key, 'yes', true);
            $order->save();

            return new WP_REST_Response([
                'success' => true,
                'message' => 'Request already processed (old format). Ignoring duplicate request'
            ], 200);
        }

        // This is a genuinely new request. Mark it as processed in the new format.
        $order->add_meta_data($webhook_meta_key, 'yes', true);
        $order->save();

        switch ($payment_status) {
            case 'paid':
                return self::process_payment_success($order);
            case 'failed':
                return self::process_payment_failure($order, $order_id);
            case 'refunded':
            case 'partially_refunded':
                return self::process_refund(
                    $order,
                    floatval($refund_data['refund_amount']),
                    $refund_data['refund_reason'] ?? 'Refund from Nomod',
                    $refund_data['id']
                );
            default:
                return new WP_REST_Response([
                    'success' => false,
                    'message' => 'Unhandled payment status: ' . $payment_status
                ], 400);
        }
    }

    private static function validate_webhook_request(WP_REST_Request $request)
    {
        // Get headers
        $svix_id = $request->get_header('svix-id');
        $svix_timestamp = $request->get_header('svix-timestamp');
        $svix_signature = $request->get_header('svix-signature');

        if (empty($svix_id) || empty($svix_timestamp) || empty($svix_signature)) {
            return false;
        }

        // Get the raw body
        $body = $request->get_body();

        // Get webhook secret from settings
        $settings = get_option('woocommerce_nomod_settings');
        $secret = isset($settings['webhook_secret']) ? $settings['webhook_secret'] : '';

        if (empty($secret)) {
            return false;
        }

        // Construct the signed content
        $signed_content = $svix_id . "." . $svix_timestamp . "." . $body;

        // Extract and decode the secret key
        $secret_key = base64_decode(explode('_', $secret)[1]);

        // Generate the HMAC SHA256 signature and encode it in base64
        $calculated_signature = base64_encode(hash_hmac('sha256', $signed_content, $secret_key, true));

        // Extract the signature from the header (remove "v1," prefix if present)
        $signature_parts = explode(',', $svix_signature);
        $provided_signature = end($signature_parts);

        // Compare signatures
        return hash_equals($calculated_signature, $provided_signature);
    }

    /**
     * Validates the incoming webhook payload.
     *
     * @param array $payload The decoded JSON payload from the webhook request.
     * @return true|WP_REST_Response Returns true on success, or a WP_REST_Response on failure.
     */
    private static function validate_webhook_body($payload)
    {
        $missing_fields = [];

        // Check top-level required fields
        if (empty($payload['order_id']) || !is_numeric($payload['order_id'])) {
            $missing_fields[] = 'order_id';
        }

        if (empty($payload['payment_status'])) {
            $missing_fields[] = 'payment_status';
        }

        if (empty($payload['idempotency_key'])) {
            $missing_fields[] = 'idempotency_key';
        }

        // Validate the nested 'refund' object only if it exists and the status is related to a refund.
        if (isset($payload['payment_status']) && in_array($payload['payment_status'], ['refunded', 'partially_refunded'], true)) {

            // Ensure the 'refund' object exists and is an array
            if (!isset($payload['refund']) || !is_array($payload['refund'])) {
                $missing_fields[] = 'refund object';
            } else {
                // Validate required fields within the 'refund' object
                if (empty($payload['refund']['id'])) {
                    $missing_fields[] = 'refund.id';
                }

                if (empty($payload['refund']['refund_status'])) {
                    $missing_fields[] = 'refund.refund_status';
                }

                if (!isset($payload['refund']['refund_amount']) || !is_numeric($payload['refund']['refund_amount'])) {
                    $missing_fields[] = 'refund.refund_amount';
                }
            }
        }

        // If any required fields are missing, return an error response.
        if (!empty($missing_fields)) {
            return new WP_REST_Response([
                'success' => false,
                'message' => 'Invalid data provided. Missing or invalid required fields: ' . implode(', ', $missing_fields) . '.'
            ], 400);
        }

        return true;
    }


    private static function process_payment_success($order)
    {
        $order->payment_complete();

        return new WP_REST_Response([
            'success' => true,
            'message' => 'Order completed successfully'
        ], 200);
    }

    private static function process_payment_failure($order, $order_id)
    {
        $order->update_status('failed', __('Payment failed via webhook.', 'nomod-for-woocommerce'));

        return new WP_REST_Response([
            'success' => true,
            'message' => 'Payment failed for order_id: ' . $order_id
        ], 200);
    }

    private static function process_refund($order, $refund_amount, $refund_reason, $refund_id)
    {
        $logger = wc_get_logger();

        // Check for duplicates
        $refund_meta_key = '_nomod_refund_processed_' . $refund_id;

        if ($order->get_meta($refund_meta_key, true)) {
            $logger->info('Duplicate refund detected via new method.', ['current refund_id' => $refund_id]);
            return new WP_REST_Response([
                'success' => true,
                'message' => 'Refund already processed'
            ], 200);
        }

        try {
            // Set a flag to prevent the WC_Nomod_Refund_Sync class from making an API call.
            WC_Nomod_Refund_Sync::set_webhook_flag();

            // Create the refund
            $refund = wc_create_refund([
                'order_id' => $order->get_id(),
                'amount' => $refund_amount,
                'reason' => $refund_reason,
                'refund_payment' => false, // We're handling payment refund externally
            ]);

            if (is_wp_error($refund)) {
                return new WP_REST_Response([
                    'success' => false,
                    'message' => 'Failed to create refund: ' . $refund->get_error_message()
                ], 500);
            }

            // Mark the refund as processed in the new format.
            $order->add_meta_data($refund_meta_key, 'yes', true);
            $order->save();

            // Also store it on the refund object for easy lookup
            $refund->update_meta_data('_nomod_refund_id', $refund_id);
            $refund->save();

            // Add order note
            $order->add_order_note(
                sprintf(
                    'Refund of %s has been successfully processed via Nomod. Refund ID: %s',
                    wc_price($refund->get_amount(), ['currency' => $order->get_currency()]),
                    $refund_id
                )
            );
            $order->save();

            return new WP_REST_Response([
                'success' => true,
                'message' => 'Refund processed successfully',
                'data' => [
                    'refund_id' => $refund->get_id(),
                    'refund_amount' => $refund_amount,
                    'external_refund_id' => $refund_id
                ]
            ], 200);
        } catch (Exception $e) {
            return new WP_REST_Response([
                'success' => false,
                'message' => 'Error processing refund: ' . $e->getMessage()
            ], 500);
        } finally {
            // ALWAYS RESET THE FLAG, even if an exception occurs
            WC_Nomod_Refund_Sync::reset_webhook_flag();
        }
    }
}

// Initialize the webhook handler
WC_Nomod_Payment_Webhook::init();
