<?php
require('wp-load.php');
$opts = get_option('tutor_option');
$opts['display_course_instructors'] = 0;
update_option('tutor_option', $opts);
echo "Updated display_course_instructors to 0.\n";
