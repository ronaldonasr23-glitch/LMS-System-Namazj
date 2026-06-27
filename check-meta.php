<?php
require('wp-load.php');
$terms = get_terms(['taxonomy' => 'course-category', 'hide_empty' => false]);
if (!empty($terms)) {
    foreach ($terms as $term) {
        echo "Term: " . $term->name . "\n";
        print_r(get_term_meta($term->term_id));
        echo "\n";
    }
}
