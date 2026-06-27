<?php
$html = file_get_contents('http://namazjaura.test/checkout/');
if (strpos($html, 'namazj-checkout-inline-css') !== false) {
    echo "INLINE CSS FOUND!\n";
} else {
    echo "NOT FOUND\n";
}
?>
