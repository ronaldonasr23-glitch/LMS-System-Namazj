<?php
/**
 * Check enrollment data in both namazjlocal and namazjaura
 * to understand the structure and plan migration
 */
set_time_limit(300);
header('Content-Type: text/html; charset=utf-8');

$src = new mysqli('localhost', 'root', '', 'namazjlocal');
$dst = new mysqli('localhost', 'root', '', 'namazjaura');

if ($src->connect_error) die('Source DB error: ' . $src->connect_error);
if ($dst->connect_error) die('Dest DB error: ' . $dst->connect_error);

echo "<html><head><title>Enrollment Check</title><style>
body { font-family: 'Segoe UI', sans-serif; max-width: 1200px; margin: 40px auto; background: #f5f5f5; padding: 20px; }
h1,h2,h3 { color: #0A2472; }
table { border-collapse: collapse; width: 100%; margin: 10px 0 30px 0; }
th, td { border: 1px solid #ddd; padding: 6px 10px; text-align: left; font-size: 13px; }
th { background: #0A2472; color: white; }
tr:nth-child(even) { background: #f9f9f9; }
.section { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
pre { background: #eee; padding: 10px; overflow-x: auto; font-size: 12px; }
</style></head><body>";

echo "<h1>🔍 Enrollment & Course Analysis</h1>";

// ============================================================
// SECTION 1: Check what LMS-related post types exist in source
// ============================================================
echo "<div class='section'><h2>1. LMS-related post types in namazjlocal</h2>";
$r = $src->query("SELECT post_type, post_status, COUNT(*) as cnt FROM wp_posts WHERE post_type LIKE '%tutor%' OR post_type LIKE '%course%' OR post_type LIKE '%enrol%' OR post_type LIKE '%lesson%' OR post_type LIKE '%quiz%' OR post_type LIKE '%topic%' OR post_type LIKE '%lp_%' OR post_type LIKE '%llms_%' OR post_type LIKE '%sfwd%' OR post_type LIKE '%member%' GROUP BY post_type, post_status ORDER BY post_type, post_status");
if ($r && $r->num_rows > 0) {
    echo "<table><tr><th>Post Type</th><th>Status</th><th>Count</th></tr>";
    while ($row = $r->fetch_assoc()) {
        echo "<tr><td>{$row['post_type']}</td><td>{$row['post_status']}</td><td>{$row['cnt']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>No LMS post types found with standard patterns.</p>";
    // Try broader search
    $r2 = $src->query("SELECT post_type, COUNT(*) as cnt FROM wp_posts GROUP BY post_type ORDER BY cnt DESC");
    echo "<h3>All post types in source DB:</h3><table><tr><th>Post Type</th><th>Count</th></tr>";
    while ($row = $r2->fetch_assoc()) {
        echo "<tr><td>{$row['post_type']}</td><td>{$row['cnt']}</td></tr>";
    }
    echo "</table>";
}
echo "</div>";

// ============================================================
// SECTION 2: Check enrollment records specifically
// ============================================================
echo "<div class='section'><h2>2. Tutor LMS Enrollments in namazjlocal</h2>";
$r = $src->query("SELECT p.ID, p.post_author, p.post_parent, p.post_status, p.post_date, u.user_login, u.user_email, 
    parent.post_title as course_title
    FROM wp_posts p 
    LEFT JOIN wp_users u ON p.post_author = u.ID
    LEFT JOIN wp_posts parent ON p.post_parent = parent.ID
    WHERE p.post_type = 'tutor_enrolled'
    ORDER BY p.ID
    LIMIT 100");
if ($r && $r->num_rows > 0) {
    echo "<p>Found enrollment records:</p>";
    echo "<table><tr><th>Enroll ID</th><th>User (Author)</th><th>Email</th><th>Course ID</th><th>Course Title</th><th>Status</th><th>Date</th></tr>";
    while ($row = $r->fetch_assoc()) {
        echo "<tr><td>{$row['ID']}</td><td>{$row['user_login']}</td><td>{$row['user_email']}</td><td>{$row['post_parent']}</td><td>{$row['course_title']}</td><td>{$row['post_status']}</td><td>{$row['post_date']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>No tutor_enrolled posts found.</p>";
}
echo "</div>";

// ============================================================
// SECTION 3: Check courses in both databases
// ============================================================
echo "<div class='section'><h2>3. Courses comparison</h2>";
echo "<h3>Courses in namazjlocal:</h3>";
$r = $src->query("SELECT ID, post_title, post_name, post_status FROM wp_posts WHERE post_type = 'courses' ORDER BY ID");
if ($r && $r->num_rows > 0) {
    echo "<table><tr><th>ID</th><th>Title</th><th>Slug</th><th>Status</th></tr>";
    while ($row = $r->fetch_assoc()) {
        echo "<tr><td>{$row['ID']}</td><td>{$row['post_title']}</td><td>{$row['post_name']}</td><td>{$row['post_status']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>No 'courses' post type found.</p>";
}

echo "<h3>Courses in namazjaura:</h3>";
$r = $dst->query("SELECT ID, post_title, post_name, post_status FROM wp_posts WHERE post_type = 'courses' ORDER BY ID");
if ($r && $r->num_rows > 0) {
    echo "<table><tr><th>ID</th><th>Title</th><th>Slug</th><th>Status</th></tr>";
    while ($row = $r->fetch_assoc()) {
        echo "<tr><td>{$row['ID']}</td><td>{$row['post_title']}</td><td>{$row['post_name']}</td><td>{$row['post_status']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>No 'courses' post type found.</p>";
}
echo "</div>";

// ============================================================
// SECTION 4: Check users in both DBs for mapping
// ============================================================
echo "<div class='section'><h2>4. User mapping (non-admin)</h2>";
echo "<table><tr><th>Source ID</th><th>Login</th><th>Email</th><th>Dest ID</th><th>Dest Login</th><th>Match?</th></tr>";

$src_users = $src->query("SELECT u.ID, u.user_login, u.user_email FROM wp_users u JOIN wp_usermeta um ON u.ID = um.user_id WHERE um.meta_key = 'wp_capabilities' AND um.meta_value NOT LIKE '%administrator%' ORDER BY u.ID");
while ($su = $src_users->fetch_assoc()) {
    $email_esc = $dst->real_escape_string($su['user_email']);
    $login_esc = $dst->real_escape_string($su['user_login']);
    $du = $dst->query("SELECT ID, user_login FROM wp_users WHERE user_email = '{$email_esc}' OR user_login = '{$login_esc}' LIMIT 1");
    $dest = $du ? $du->fetch_assoc() : null;
    $match = $dest ? '✅' : '❌';
    $dest_id = $dest ? $dest['ID'] : '-';
    $dest_login = $dest ? $dest['user_login'] : '-';
    echo "<tr><td>{$su['ID']}</td><td>{$su['user_login']}</td><td>{$su['user_email']}</td><td>{$dest_id}</td><td>{$dest_login}</td><td>{$match}</td></tr>";
}
echo "</table></div>";

// ============================================================
// SECTION 5: Check enrollment-related meta
// ============================================================
echo "<div class='section'><h2>5. Enrollment meta keys (sample)</h2>";
$r = $src->query("SELECT pm.meta_key, pm.meta_value, p.post_type FROM wp_postmeta pm JOIN wp_posts p ON pm.post_id = p.ID WHERE p.post_type = 'tutor_enrolled' LIMIT 50");
if ($r && $r->num_rows > 0) {
    echo "<table><tr><th>Meta Key</th><th>Meta Value (truncated)</th></tr>";
    while ($row = $r->fetch_assoc()) {
        $val = mb_substr($row['meta_value'], 0, 100);
        echo "<tr><td>{$row['meta_key']}</td><td>{$val}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>No enrollment meta found.</p>";
}
echo "</div>";

// ============================================================
// SECTION 6: Check existing enrollments in destination
// ============================================================
echo "<div class='section'><h2>6. Existing enrollments in namazjaura</h2>";
$r = $dst->query("SELECT COUNT(*) as cnt FROM wp_posts WHERE post_type = 'tutor_enrolled'");
$row = $r->fetch_assoc();
echo "<p>Total tutor_enrolled records in namazjaura: <strong>{$row['cnt']}</strong></p>";
echo "</div>";

// ============================================================
// SECTION 7: Check WooCommerce orders related to enrollments
// ============================================================
echo "<div class='section'><h2>7. Tutor-related usermeta in source</h2>";
$r = $src->query("SELECT DISTINCT meta_key FROM wp_usermeta WHERE meta_key LIKE '%tutor%' OR meta_key LIKE '%course%' OR meta_key LIKE '%enrol%' ORDER BY meta_key");
if ($r && $r->num_rows > 0) {
    echo "<table><tr><th>Meta Key</th></tr>";
    while ($row = $r->fetch_assoc()) {
        echo "<tr><td>{$row['meta_key']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>No tutor/course related usermeta found.</p>";
}
echo "</div>";

$src->close();
$dst->close();
echo "</body></html>";
