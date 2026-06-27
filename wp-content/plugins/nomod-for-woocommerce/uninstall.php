<?php
// Ensure the uninstall is being called from WordPress
if (!defined('WP_UNINSTALL_PLUGIN')) {
    die;
}

// Delete plugin options from the WordPress options table
$nomod_settings_deleted = delete_option('woocommerce_nomod_settings');
