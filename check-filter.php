<?php
require('wp-load.php');
$opts = get_option('tutor_option');
echo "course_archive_filter: " . ($opts['course_archive_filter'] ?? 'not set') . "\n";
echo "supported_video_sources: \n";
print_r(get_option('tutor_pro_addons'));
