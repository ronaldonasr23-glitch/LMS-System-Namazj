<?php
require('wp-load.php');
$opts = get_option('tutor_option');
$opts['course_archive_filter'] = 1;
update_option('tutor_option', $opts);
echo "Updated course_archive_filter to 1.\n";
