<?php
$f = 'c:\laragon\www\namazjaura\wp-content\plugins\namazj-elementor-widgets\assets\css\namazj-widgets.css';
$c = file_get_contents($f);
$c = preg_replace('/\/\* Premium SaaS Checkout Layout \*\/.*/s', '', $c);

$new_css = <<<CSS
/* Premium SaaS Checkout Layout */

/* Wrap the entire checkout form */
form.checkout {
    display: grid !important;
    grid-template-columns: 1fr 1.2fr !important;
    gap: 0px !important;
    max-width: 1100px !important;
    margin: 60px auto !important;
    background: #eef2fb !important;
    border-radius: 20px !important;
    padding: 0 !important;
    position: relative;
    box-shadow: 0 20px 50px rgba(0,0,0,0.05) !important;
    overflow: hidden !important;
}

/* Left Column: Info Box (We use order review for this) */
form.checkout #order_review_heading,
form.checkout #order_review {
    display: contents !important;
}

form.checkout .woocommerce-checkout-review-order-table {
    grid-column: 1 / 2 !important;
    grid-row: 1 / 3 !important;
    background: #c3d2f7 !important;
    padding: 50px 40px !important;
    border-radius: 20px 0 0 20px !important;
    box-shadow: none !important;
    margin: 0 !important;
    height: 100%;
}

form.checkout #order_review_heading {
    display: none !important; /* Hide standard heading */
}

/* Right Column: Customer Details & Payment Box */
form.checkout #customer_details {
    grid-column: 2 / 3 !important;
    grid-row: 1 / 2 !important;
    background: #fdfdfe !important;
    padding: 50px 50px 20px 50px !important;
    border-radius: 0 20px 0 0 !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

form.checkout #payment {
    grid-column: 2 / 3 !important;
    grid-row: 2 / 3 !important;
    background: #fdfdfe !important;
    padding: 0 50px 50px 50px !important;
    border-radius: 0 0 20px 0 !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

/* Form Fields Styling */
form.checkout .woocommerce-billing-fields__field-wrapper {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 0 20px !important;
}
form.checkout #billing_email_field,
form.checkout #billing_phone_field,
form.checkout .create-account {
    grid-column: 1 / -1 !important;
}

form.checkout .woocommerce-billing-fields h3 {
    font-size: 1.2rem !important;
    color: #4a5568 !important;
    margin-bottom: 25px !important;
    border: none !important;
    padding: 0 !important;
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
}

form.checkout input[type="text"]:focus,
form.checkout input[type="email"]:focus,
form.checkout input[type="tel"]:focus,
form.checkout input[type="password"]:focus {
    background: #fff !important;
    border-color: #5b6af0 !important;
    box-shadow: 0 0 0 3px rgba(91,106,240,0.2) !important;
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

/* Order Review Table Styling (Left Box) */
form.checkout .woocommerce-checkout-review-order-table th,
form.checkout .woocommerce-checkout-review-order-table td {
    border: none !important;
    background: transparent !important;
    color: #1e3a8a !important;
}
form.checkout .woocommerce-checkout-review-order-table thead th {
    font-size: 1.2rem !important;
    font-weight: 700 !important;
    padding-bottom: 20px !important;
}

@media (max-width: 900px) {
    form.checkout {
        grid-template-columns: 1fr !important;
        background: transparent !important;
        box-shadow: none !important;
        padding: 0 20px !important;
    }
    form.checkout .woocommerce-checkout-review-order-table,
    form.checkout #customer_details,
    form.checkout #payment {
        grid-column: 1 / -1 !important;
        grid-row: auto !important;
        border-radius: 20px !important;
        margin-bottom: 20px !important;
    }
    form.checkout .woocommerce-checkout-review-order-table {
        padding: 30px !important;
    }
    form.checkout #customer_details,
    form.checkout #payment {
        padding: 30px !important;
    }
}
CSS;

file_put_contents($f, $c . "\n" . $new_css);
echo "CSS Updated to target form.checkout directly.\n";
?>
