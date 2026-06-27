<?php
if (! defined('ABSPATH')) {
    exit;
}

class WC_Nomod_Business
{
    public static function get_business()
    {
        return WC_Nomod_API::get('woocommerce/authenticate');
    }
}
