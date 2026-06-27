<?php
/**
 * Migrate Tutor LMS enrollments from namazjlocal to namazjaura
 * 
 * This script:
 * 1. Maps users by email between source and destination
 * 2. Copies tutor_enrolled posts (remapping post_author to dest user IDs)
 * 3. Copies related postmeta for each enrollment
 * 4. Copies tutor-related usermeta (completed lessons, course progress, etc.)
 * 
 * Course IDs are identical between both databases so no course mapping needed.
 * 
 * DELETE THIS FILE AFTER USE!
 */

set_time_limit(600);
header('Content-Type: text/html; charset=utf-8');

$src = new mysqli('localhost', 'root', '', 'namazjlocal');
$dst = new mysqli('localhost', 'root', '', 'namazjaura');

if ($src->connect_error) die('Source DB error: ' . $src->connect_error);
if ($dst->connect_error) die('Dest DB error: ' . $dst->connect_error);

$src->set_charset('utf8mb4');
$dst->set_charset('utf8mb4');

echo "<html><head><title>Enrollment Migration</title><style>
body { font-family: 'Segoe UI', sans-serif; max-width: 1200px; margin: 40px auto; background: #f5f5f5; padding: 20px; }
h1,h2,h3 { color: #0A2472; }
.success { color: #28a745; }
.error { color: #dc3545; }
.skip { color: #856404; background: #fff3cd; padding: 2px 6px; border-radius: 3px; }
.info { color: #17a2b8; }
table { border-collapse: collapse; width: 100%; margin: 10px 0 30px 0; }
th, td { border: 1px solid #ddd; padding: 6px 10px; text-align: left; font-size: 13px; }
th { background: #0A2472; color: white; }
tr:nth-child(even) { background: #f9f9f9; }
.section { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.summary-box { background: linear-gradient(135deg, #0A2472, #2992D7); color: white; padding: 25px; border-radius: 12px; margin: 20px 0; }
.summary-box h2 { color: white; margin-top: 0; }
.summary-box li { margin: 8px 0; }
</style></head><body>";

echo "<h1>🎓 Enrollment Migration: namazjlocal → namazjaura</h1>";
flush();

// ============================================================
// STEP 1: Build user mapping (source ID -> dest ID) by email
// ============================================================
echo "<div class='section'><h2>Step 1: Building User Map</h2>";

$user_map = []; // source_user_id => dest_user_id

$src_users = $src->query("
    SELECT u.ID, u.user_login, u.user_email 
    FROM wp_users u 
    JOIN wp_usermeta um ON u.ID = um.user_id 
    WHERE um.meta_key = 'wp_capabilities' 
    AND um.meta_value NOT LIKE '%administrator%'
    ORDER BY u.ID
");

$mapped = 0;
$unmapped = 0;
$unmapped_list = [];

while ($su = $src_users->fetch_assoc()) {
    $email_esc = $dst->real_escape_string($su['user_email']);
    $login_esc = $dst->real_escape_string($su['user_login']);
    $du = $dst->query("SELECT ID FROM wp_users WHERE user_email = '{$email_esc}' OR user_login = '{$login_esc}' LIMIT 1");
    
    if ($du && $dest = $du->fetch_assoc()) {
        $user_map[(int)$su['ID']] = (int)$dest['ID'];
        $mapped++;
    } else {
        $unmapped++;
        $unmapped_list[] = "{$su['user_login']} ({$su['user_email']})";
    }
}

echo "<p class='success'>✅ Mapped users: <strong>{$mapped}</strong></p>";
if ($unmapped > 0) {
    echo "<p class='error'>❌ Unmapped users (skipping their enrollments): <strong>{$unmapped}</strong></p>";
    echo "<ul>";
    foreach ($unmapped_list as $u) echo "<li>{$u}</li>";
    echo "</ul>";
}
echo "</div>";
flush();

// ============================================================
// STEP 2: Migrate tutor_enrolled posts
// ============================================================
echo "<div class='section'><h2>Step 2: Migrating Enrollments</h2>";

// Get all tutor_enrolled posts from source
$enrollments = $src->query("
    SELECT p.*, parent.post_title as course_title 
    FROM wp_posts p 
    LEFT JOIN wp_posts parent ON p.post_parent = parent.ID
    WHERE p.post_type = 'tutor_enrolled'
    ORDER BY p.ID
");

$enroll_migrated = 0;
$enroll_skipped = 0;
$enroll_errors = 0;
$old_to_new_enroll = []; // old enrollment post ID => new enrollment post ID

echo "<table><tr><th>#</th><th>User</th><th>Course</th><th>Status</th><th>Date</th><th>Result</th></tr>";

$counter = 0;
while ($enr = $enrollments->fetch_assoc()) {
    $counter++;
    $old_enroll_id = (int)$enr['ID'];
    $old_user_id = (int)$enr['post_author'];
    $course_id = (int)$enr['post_parent'];
    $course_title = $enr['course_title'] ?: "Course #{$course_id}";
    
    // Get destination user ID
    if (!isset($user_map[$old_user_id])) {
        // Try admin user mapping too — some enrollments might be by admin
        $admin_check = $dst->query("SELECT ID FROM wp_users WHERE ID = {$old_user_id} LIMIT 1");
        if ($admin_check && $admin_row = $admin_check->fetch_assoc()) {
            $new_user_id = (int)$admin_row['ID'];
        } else {
            echo "<tr><td>{$counter}</td><td>User #{$old_user_id}</td><td>{$course_title}</td><td>{$enr['post_status']}</td><td>{$enr['post_date']}</td><td><span class='skip'>SKIP - user not mapped</span></td></tr>";
            $enroll_skipped++;
            continue;
        }
    } else {
        $new_user_id = $user_map[$old_user_id];
    }
    
    // Check if enrollment already exists in destination (same user + same course + same type)
    $check = $dst->query("
        SELECT ID FROM wp_posts 
        WHERE post_type = 'tutor_enrolled' 
        AND post_author = {$new_user_id} 
        AND post_parent = {$course_id}
        AND post_status = '" . $dst->real_escape_string($enr['post_status']) . "'
        LIMIT 1
    ");
    
    if ($check && $check->num_rows > 0) {
        $existing = $check->fetch_assoc();
        $old_to_new_enroll[$old_enroll_id] = (int)$existing['ID'];
        echo "<tr><td>{$counter}</td><td>User #{$new_user_id}</td><td>{$course_title}</td><td>{$enr['post_status']}</td><td>{$enr['post_date']}</td><td><span class='skip'>EXISTS (#{$existing['ID']})</span></td></tr>";
        $enroll_skipped++;
        continue;
    }
    
    // Insert enrollment post into destination
    $stmt = $dst->prepare("
        INSERT INTO wp_posts 
        (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, 
         post_status, comment_status, ping_status, post_password, post_name, to_ping, 
         pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, 
         guid, menu_order, post_type, post_mime_type, comment_count)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->bind_param('isssssssssssssssisissi',
        $new_user_id,
        $enr['post_date'],
        $enr['post_date_gmt'],
        $enr['post_content'],
        $enr['post_title'],
        $enr['post_excerpt'],
        $enr['post_status'],
        $enr['comment_status'],
        $enr['ping_status'],
        $enr['post_password'],
        $enr['post_name'],
        $enr['to_ping'],
        $enr['pinged'],
        $enr['post_modified'],
        $enr['post_modified_gmt'],
        $enr['post_content_filtered'],
        $course_id,
        $enr['guid'],
        $enr['menu_order'],
        $enr['post_type'],
        $enr['post_mime_type'],
        $enr['comment_count']
    );
    
    if ($stmt->execute()) {
        $new_enroll_id = $dst->insert_id;
        $old_to_new_enroll[$old_enroll_id] = $new_enroll_id;
        
        // Copy postmeta for this enrollment
        $meta_r = $src->query("SELECT meta_key, meta_value FROM wp_postmeta WHERE post_id = {$old_enroll_id}");
        $meta_count = 0;
        while ($meta = $meta_r->fetch_assoc()) {
            $ins_meta = $dst->prepare("INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (?, ?, ?)");
            $ins_meta->bind_param('iss', $new_enroll_id, $meta['meta_key'], $meta['meta_value']);
            $ins_meta->execute();
            $ins_meta->close();
            $meta_count++;
        }
        
        echo "<tr><td>{$counter}</td><td>User #{$new_user_id}</td><td>{$course_title}</td><td>{$enr['post_status']}</td><td>{$enr['post_date']}</td><td><span class='success'>✅ OK (#{$new_enroll_id}, {$meta_count} meta)</span></td></tr>";
        $enroll_migrated++;
    } else {
        echo "<tr><td>{$counter}</td><td>User #{$new_user_id}</td><td>{$course_title}</td><td>{$enr['post_status']}</td><td>{$enr['post_date']}</td><td><span class='error'>❌ " . $dst->error . "</span></td></tr>";
        $enroll_errors++;
    }
    
    $stmt->close();
    
    // Flush every 50 rows
    if ($counter % 50 === 0) flush();
}

echo "</table></div>";
flush();

// ============================================================
// STEP 3: Migrate tutor-related usermeta
// ============================================================
echo "<div class='section'><h2>Step 3: Migrating Tutor Usermeta (lesson progress, course data)</h2>";

$tutor_meta_migrated = 0;
$tutor_meta_skipped = 0;

// Tutor-related usermeta patterns to migrate
$meta_patterns = [
    "_tutor_completed_lesson_id_%",
    "_tutor_completed_course_id_%",
    "_tutor_course_wishlist",
    "_tutor_instructor_approved",
    "_tutor_instructor_course_id",
    "_tutor_instructor_status",
    "_tutor_profile_bio",
    "_tutor_profile_job_title",
    "_tutor_profile_photo",
    "_tutor_cover_photo",
    "_tutor_timezone",
    "tutor_last_login",
    "tutor_pn_subscriptions",
    "tutor_review_course_popup_%",
    "course_%_access_from",
    "learndash_course_%_enrolled_at"
];

// Build WHERE clause
$where_parts = [];
foreach ($meta_patterns as $pattern) {
    $where_parts[] = "um.meta_key LIKE '{$pattern}'";
}
$where_clause = implode(' OR ', $where_parts);

// Get all tutor usermeta for non-admin users
$meta_query = $src->query("
    SELECT um.user_id, um.meta_key, um.meta_value
    FROM wp_usermeta um
    JOIN wp_usermeta cap ON um.user_id = cap.user_id AND cap.meta_key = 'wp_capabilities' AND cap.meta_value NOT LIKE '%administrator%'
    WHERE ({$where_clause})
    ORDER BY um.user_id, um.meta_key
");

if ($meta_query && $meta_query->num_rows > 0) {
    echo "<p>Found <strong>{$meta_query->num_rows}</strong> tutor-related usermeta records to migrate.</p>";
    
    while ($meta = $meta_query->fetch_assoc()) {
        $old_uid = (int)$meta['user_id'];
        if (!isset($user_map[$old_uid])) {
            $tutor_meta_skipped++;
            continue;
        }
        
        $new_uid = $user_map[$old_uid];
        $meta_key = $meta['meta_key'];
        $meta_value = $meta['meta_value'];
        
        // Check if this meta already exists for the user in destination
        $check_meta = $dst->prepare("SELECT umeta_id FROM wp_usermeta WHERE user_id = ? AND meta_key = ? LIMIT 1");
        $check_meta->bind_param('is', $new_uid, $meta_key);
        $check_meta->execute();
        $check_result = $check_meta->get_result();
        
        if ($check_result->num_rows > 0) {
            $tutor_meta_skipped++;
            $check_meta->close();
            continue;
        }
        $check_meta->close();
        
        // Insert
        $ins = $dst->prepare("INSERT INTO wp_usermeta (user_id, meta_key, meta_value) VALUES (?, ?, ?)");
        $ins->bind_param('iss', $new_uid, $meta_key, $meta_value);
        $ins->execute();
        $ins->close();
        $tutor_meta_migrated++;
    }
    
    echo "<p class='success'>✅ Migrated: <strong>{$tutor_meta_migrated}</strong> usermeta records</p>";
    echo "<p class='skip'>⏭️ Skipped (already exist): <strong>{$tutor_meta_skipped}</strong></p>";
} else {
    echo "<p class='info'>No tutor-related usermeta found to migrate.</p>";
}

echo "</div>";
flush();

// ============================================================
// SUMMARY
// ============================================================
echo "<div class='summary-box'>";
echo "<h2>📋 Migration Summary</h2>";
echo "<ul>";
echo "<li>👤 Users mapped: <strong>{$mapped}</strong>" . ($unmapped > 0 ? " | Unmapped: <strong>{$unmapped}</strong>" : "") . "</li>";
echo "<li>🎓 Enrollments migrated: <strong>{$enroll_migrated}</strong></li>";
echo "<li>⏭️ Enrollments skipped: <strong>{$enroll_skipped}</strong></li>";
echo "<li>❌ Enrollment errors: <strong>{$enroll_errors}</strong></li>";
echo "<li>📝 Usermeta migrated: <strong>{$tutor_meta_migrated}</strong></li>";
echo "<li>📝 Usermeta skipped: <strong>{$tutor_meta_skipped}</strong></li>";
echo "</ul>";
echo "</div>";

echo "<p><strong>⚠️ IMPORTANT:</strong> Delete this file and check_enrollments.php from your server after migration!</p>";

$src->close();
$dst->close();

echo "</body></html>";
