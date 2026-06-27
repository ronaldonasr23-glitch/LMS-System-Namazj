<?php
if (! defined('ABSPATH')) {
    exit;
}

class WC_Nomod_Currencies
{
    public static function get_supported_currencies()
    {
        return  WC_Nomod_API::get('currencies');
    }
}
