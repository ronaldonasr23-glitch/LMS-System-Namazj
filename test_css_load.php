<?php
$html = file_get_contents('http://namazjaura.test/checkout/');
if (strpos($html, 'namazj-widgets.css') !== false) {
    echo "CSS is loaded";
} else {
    echo "CSS IS NOT LOADED";
}
?>
