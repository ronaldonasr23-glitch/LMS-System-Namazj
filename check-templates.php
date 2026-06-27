<?php
require('wp-load.php');
$q = new WP_Query(['post_type' => 'elementor_library', 'posts_per_page' => -1]);
foreach ($q->posts as $p) {
    $type = get_post_meta($p->ID, '_elementor_template_type', true);
    echo $p->ID . ' : ' . $p->post_title . ' : ' . $type . "\n";
}
