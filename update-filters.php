<?php
require('wp-load.php');
$opts = get_option('tutor_option');
$opts['supported_course_filters'] = ['search', 'category', 'tag', 'difficulty', 'price'];
update_option('tutor_option', $opts);
echo "Updated supported_course_filters.\n";
