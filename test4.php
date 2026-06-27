<?php
require('wp-load.php');
$course = get_page_by_path('forensic-medicine', OBJECT, 'courses');
if($course) {
    echo "Product ID: " . tutor_utils()->get_course_product_id($course->ID);
} else {
    echo 'Course not found';
}
?>
