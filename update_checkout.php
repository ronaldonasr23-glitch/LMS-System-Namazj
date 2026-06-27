<?php
require('wp-load.php');
$checkout_page_id = wc_get_page_id('checkout');
$page = get_post($checkout_page_id);
if ($page) {
    $page->post_content = "[woocommerce_checkout]";
    wp_update_post($page);
    echo "Checkout page updated to classic shortcode.\n";
} else {
    echo "Checkout page not found.\n";
}
?>
