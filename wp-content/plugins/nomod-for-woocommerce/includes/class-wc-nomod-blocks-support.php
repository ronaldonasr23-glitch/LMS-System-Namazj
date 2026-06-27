<?php

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

final class WC_Gateway_Nomod_Blocks_Support extends AbstractPaymentMethodType
{
	private $gateway;
	protected $name = 'nomod';

	public function initialize()
	{
		$this->settings = get_option('woocommerce_nomod_settings', []);
		$gateways       = WC()->payment_gateways->payment_gateways();
		$this->gateway  = $gateways[$this->name];
	}

	public function is_active()
	{
		return $this->gateway->is_available();
	}

	public function get_payment_method_script_handles()
	{
		$script_path       = '/assets/js/frontend/blocks.js';
		$script_asset_path = WC_Nomod::plugin_abspath() . 'assets/js/frontend/blocks.asset.php';
		$script_asset      = file_exists($script_asset_path)
			? require($script_asset_path)
			: array(
				'dependencies' => array(),
				'version'      => '1.2.0'
			);
		$script_url        = WC_Nomod::plugin_url() . $script_path;

		wp_register_script(
			'wc-nomod-blocks-support',
			$script_url,
			$script_asset['dependencies'],
			$script_asset['version'],
			true
		);

		if (function_exists('wp_set_script_translations')) {
			wp_set_script_translations('wc-nomod-blocks-support', 'nomod-for-woocommerce', WC_Nomod::plugin_abspath() . 'languages/');
		}

		return ['wc-nomod-blocks-support'];
	}

	public function get_payment_method_data()
	{
		$settings = get_option('woocommerce_nomod_settings');
		$title = isset($settings['title']) ? $settings['title'] : __('Pay with cards, wallets, or pay-later options', 'nomod-for-woocommerce');

		// Get payment icons for blocks checkout
		$icons = $this->get_payment_icons();

		return [
			'title'       => $title,
			'supports'    => array_filter($this->gateway->supports, [$this->gateway, 'supports']),
			'icons'       => $icons,
		];
	}

	/**
	 * Get available payment icons for blocks checkout.
	 * Returns an array of icon URLs and metadata.
	 *
	 * @return array Array of icon data with 'url', 'name', and 'key' keys.
	 */
	private function get_payment_icons()
	{
		$icons_dir = WC_Nomod::plugin_abspath() . 'assets/images/icons/';
		$icons = array();
		$plugin_url = WC_Nomod::plugin_url();

		// Define available payment icons in order of preference
		$available_icons = array(
			'visa' => __('Visa', 'nomod-for-woocommerce'),
			'mastercard' => __('Mastercard', 'nomod-for-woocommerce'),
			'amex' => __('American Express', 'nomod-for-woocommerce'),
			'mada' => __('Mada', 'nomod-for-woocommerce'),
			'apple-pay' => __('Apple Pay', 'nomod-for-woocommerce'),
			'google-pay' => __('Google Pay', 'nomod-for-woocommerce'),
			'tabby' => __('Tabby', 'nomod-for-woocommerce'),
			'tamara' => __('Tamara', 'nomod-for-woocommerce'),
		);

		// Check which SVG icons exist in the directory
		foreach ($available_icons as $icon_key => $icon_name) {
			// Handle filename variations (e.g., "apple-pay" -> "Apple Pay.svg")
			$icon_key_title = ucwords(str_replace('-', ' ', $icon_key));
			$possible_filenames = array(
				$icon_key . '.svg',
				ucfirst($icon_key) . '.svg',
				$icon_key_title . '.svg',
			);

			foreach ($possible_filenames as $filename) {
				if (file_exists($icons_dir . $filename)) {
					$icons[] = array(
						'url' => $plugin_url . '/assets/images/icons/' . $filename,
						'name' => $icon_name,
						'key' => $icon_key,
					);
					break;
				}
			}
		}

		return $icons;
	}
}
