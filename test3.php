<?php
require('wp-load.php');
echo "WC AJAX: " . get_option('woocommerce_enable_ajax_add_to_cart') . "\n";
echo "Tutor AJAX: " . (get_option('tutor_option')['enable_course_ajax_add_to_cart'] ? 'yes' : 'no') . "\n";
echo "Tutor Redirect: " . (get_option('tutor_option')['redirect_to_checkout_after_add_to_cart'] ? 'yes' : 'no') . "\n";
?>
