<?php
require('wp-load.php');
$opt = get_option('tutor_option');
if (!is_array($opt)) {
    $opt = [];
}
// Disable Tutor's AJAX add to cart
$opt['enable_course_ajax_add_to_cart'] = false;
$opt['course_ajax_add_to_cart'] = 'off';

// In Tutor LMS Pro, there might be 'redirect_to_checkout_after_add_to_cart'
$opt['redirect_to_checkout_after_add_to_cart'] = true;

// Turn off the standard WooCommerce AJAX add to cart just in case
update_option('woocommerce_enable_ajax_add_to_cart', 'no');

update_option('tutor_option', $opt);

echo "Tutor LMS AJAX Add to Cart successfully disabled!";
?>
