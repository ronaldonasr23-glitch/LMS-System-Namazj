<?php
$f = 'c:\laragon\www\namazjaura\wp-content\plugins\namazj-elementor-widgets\namazj-elementor-widgets.php';
$c = file_get_contents($f);

// We need to replace the inject_checkout_css method
$start = strpos($c, 'public function inject_checkout_css() {');
$end = strpos($c, 'public function enqueue_styles() {', $start);

$new_css = <<<CSS
/* Premium SaaS Checkout Layout */
form.checkout {
    display: grid !important;
    grid-template-columns: 1fr 1.2fr !important;
    gap: 0px !important;
    max-width: 1000px !important;
    margin: 60px auto !important;
    background: #eef2fb !important;
    border-radius: 20px !important;
    padding: 0 !important;
    position: relative;
    box-shadow: 0 20px 50px rgba(0,0,0,0.05) !important;
    overflow: hidden !important;
}

/* Info Box & Table (Left side) */
form.checkout #order_review_heading,
form.checkout #order_review {
    display: contents !important;
}

form.checkout #order_review_heading {
    display: none !important;
}

.namazj-checkout-sidebar-info {
    grid-column: 1 / 2 !important;
    grid-row: 1 / 2 !important;
    background: #c3d2f7 !important;
    padding: 50px 40px 10px 40px !important;
    border-radius: 20px 0 0 0 !important;
    color: #1e3a8a !important;
}

.namazj-checkout-sidebar-info h2 {
    font-size: 2rem !important;
    color: #1e3a8a !important;
    margin: 0 0 5px 0 !important;
    font-weight: 700 !important;
}

.namazj-checkout-sidebar-info .subtitle {
    font-size: 1.1rem !important;
    opacity: 0.8 !important;
    margin-bottom: 30px !important;
}

.namazj-checkout-sidebar-info .checkout-steps {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 0 40px 0 !important;
}

.namazj-checkout-sidebar-info .checkout-steps li {
    margin-bottom: 20px !important;
    font-size: 0.95rem !important;
    line-height: 1.5 !important;
}

.namazj-checkout-sidebar-info .checkout-steps strong {
    font-size: 1rem !important;
}

.namazj-checkout-sidebar-info .checkout-support {
    font-size: 0.95rem !important;
}

.namazj-checkout-sidebar-info a {
    color: #5b6af0 !important;
    text-decoration: underline !important;
}

form.checkout .woocommerce-checkout-review-order-table {
    grid-column: 1 / 2 !important;
    grid-row: 2 / 3 !important;
    background: #c3d2f7 !important;
    padding: 0 40px 50px 40px !important;
    border-radius: 0 0 0 20px !important;
    box-shadow: none !important;
    margin: 0 !important;
}

form.checkout .woocommerce-checkout-review-order-table th,
form.checkout .woocommerce-checkout-review-order-table td {
    border: none !important;
    background: transparent !important;
    color: #1e3a8a !important;
    padding: 10px 0 !important;
}

form.checkout .woocommerce-checkout-review-order-table thead th {
    border-bottom: 1px solid rgba(30,58,138,0.1) !important;
    padding-bottom: 15px !important;
    font-weight: 700 !important;
}

form.checkout .woocommerce-checkout-review-order-table tfoot th,
form.checkout .woocommerce-checkout-review-order-table tfoot td {
    border-top: 1px solid rgba(30,58,138,0.1) !important;
    padding-top: 15px !important;
    font-weight: 700 !important;
}

/* Right Column: Customer Details & Payment Box */
form.checkout #customer_details {
    grid-column: 2 / 3 !important;
    grid-row: 1 / 2 !important;
    background: #fdfdfe !important;
    padding: 50px 50px 20px 50px !important;
    border-radius: 0 20px 0 0 !important;
    width: 100% !important;
}

form.checkout #payment {
    grid-column: 2 / 3 !important;
    grid-row: 2 / 3 !important;
    background: #fdfdfe !important;
    padding: 0 50px 50px 50px !important;
    border-radius: 0 0 20px 0 !important;
    width: 100% !important;
}

/* Form Fields Fixes */
/* Remove grid from wrapper to allow Woo native floats to work properly for name */
form.checkout .woocommerce-billing-fields h3 {
    display: none !important; /* Hide "Billing Details" */
}

/* Fix inputs being tiny */
form.checkout .form-row {
    margin-bottom: 20px !important;
}

form.checkout .form-row-first,
form.checkout .form-row-last {
    width: 47% !important;
    float: left !important;
}
form.checkout .form-row-last {
    float: right !important;
}
form.checkout .form-row-wide {
    width: 100% !important;
    clear: both !important;
}

form.checkout input[type="text"],
form.checkout input[type="email"],
form.checkout input[type="tel"],
form.checkout input[type="password"] {
    border: 1px solid #d2d6dc !important;
    border-radius: 8px !important;
    padding: 12px 18px !important;
    font-size: 0.95rem !important;
    background: #f9fafb !important;
    color: #4a5568 !important;
    transition: all 0.2s !important;
    width: 100% !important;
    box-sizing: border-box !important;
    min-height: 48px !important;
}

form.checkout input:focus {
    background: #fff !important;
    border-color: #5b6af0 !important;
    box-shadow: 0 0 0 3px rgba(91,106,240,0.2) !important;
    outline: none !important;
}

form.checkout label {
    font-size: 0.85rem !important;
    font-weight: 600 !important;
    color: #4a5568 !important;
    margin-bottom: 8px !important;
    display: block !important;
}

form.checkout .woocommerce-additional-fields {
    display: none !important;
}

/* Place Order Button */
form.checkout #place_order {
    background: linear-gradient(135deg, #5b6af0 0%, #8a5ef0 100%) !important;
    color: white !important;
    border: none !important;
    border-radius: 8px !important;
    padding: 15px 30px !important;
    font-size: 1rem !important;
    font-weight: 600 !important;
    width: auto !important;
    float: left !important;
    box-shadow: 0 10px 20px rgba(91,106,240,0.3) !important;
    transition: all 0.3s ease !important;
}
form.checkout #place_order:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 15px 25px rgba(91,106,240,0.4) !important;
}

@media (max-width: 900px) {
    form.checkout {
        grid-template-columns: 1fr !important;
        background: transparent !important;
        box-shadow: none !important;
        padding: 0 20px !important;
    }
    .namazj-checkout-sidebar-info,
    form.checkout .woocommerce-checkout-review-order-table,
    form.checkout #customer_details,
    form.checkout #payment {
        grid-column: 1 / -1 !important;
        grid-row: auto !important;
        border-radius: 20px !important;
        margin-bottom: 0 !important;
    }
    .namazj-checkout-sidebar-info {
        border-radius: 20px 20px 0 0 !important;
        padding-bottom: 0 !important;
    }
    form.checkout .woocommerce-checkout-review-order-table {
        border-radius: 0 0 20px 20px !important;
        margin-bottom: 20px !important;
    }
    form.checkout #customer_details {
        border-radius: 20px 20px 0 0 !important;
        padding: 30px !important;
    }
    form.checkout #payment {
        border-radius: 0 0 20px 20px !important;
        padding: 0 30px 30px 30px !important;
    }
    form.checkout .form-row-first,
    form.checkout .form-row-last {
        width: 100% !important;
        float: none !important;
    }
}
CSS;

$new_method = "public function inject_checkout_css() {\n\t\techo '<style id=\"namazj-checkout-inline-css\">\\n" . str_replace("\n", "\\n", addslashes($new_css)) . "\\n</style>';\n\t}\n\n\t";

$c = substr($c, 0, $start) . $new_method . substr($c, $end);
file_put_contents($f, $c);
echo "Injected method updated successfully.";
?>
