<?php
/**
 * Migrate non-admin users from namazjlocal to namazjaura
 * 
 * Run this script by visiting: http://namazjaura.test/migrate_users.php
 * or http://localhost/namazjaura/migrate_users.php
 * 
 * DELETE THIS FILE AFTER USE!
 */

// Prevent timeout
set_time_limit(300);

// Source DB config (namazjlocal)
$src_db = 'namazjlocal';
$src_prefix = 'wp_';

// Target DB config (namazjaura) 
$dst_db = 'namazjaura';
$dst_prefix = 'wp_';

// Connect to MySQL
$mysqli = new mysqli('localhost', 'root', '', $src_db);
if ($mysqli->connect_error) {
    die('Source DB connection failed: ' . $mysqli->connect_error);
}

// Also connect to destination
$dst_mysqli = new mysqli('localhost', 'root', '', $dst_db);
if ($dst_mysqli->connect_error) {
    die('Destination DB connection failed: ' . $dst_mysqli->connect_error);
}

echo "<html><head><title>User Migration</title><style>
body { font-family: 'Segoe UI', sans-serif; max-width: 900px; margin: 40px auto; background: #f5f5f5; padding: 20px; }
h1 { color: #0A2472; }
.success { color: #28a745; }
.error { color: #dc3545; }
.skip { color: #ffc107; }
.info { color: #17a2b8; }
table { border-collapse: collapse; width: 100%; margin: 20px 0; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background: #0A2472; color: white; }
tr:nth-child(even) { background: #f9f9f9; }
</style></head><body>";

echo "<h1>🔄 User Migration: namazjlocal → namazjaura</h1>";

// Step 1: Get all non-admin users from source
$query = "
    SELECT u.* 
    FROM {$src_prefix}users u
    JOIN {$src_prefix}usermeta um ON u.ID = um.user_id
    WHERE um.meta_key = '{$src_prefix}capabilities'
    AND um.meta_value NOT LIKE '%administrator%'
    ORDER BY u.ID
";

$result = $mysqli->query($query);
if (!$result) {
    die('Query failed: ' . $mysqli->error);
}

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo "<h2>📊 Found " . count($users) . " non-admin users in namazjlocal</h2>";

if (count($users) === 0) {
    echo "<p class='info'>No non-admin users found to migrate.</p>";
    echo "</body></html>";
    exit;
}

// Show preview table
echo "<table><tr><th>ID</th><th>Login</th><th>Email</th><th>Display Name</th><th>Registered</th><th>Status</th></tr>";

$migrated = 0;
$skipped = 0;
$errors = 0;

foreach ($users as $user) {
    $old_id = $user['ID'];
    $login = $user['user_login'];
    $email = $user['user_email'];
    $display = $user['display_name'];
    $registered = $user['user_registered'];
    
    echo "<tr><td>{$old_id}</td><td>{$login}</td><td>{$email}</td><td>{$display}</td><td>{$registered}</td><td>";
    
    // Check if user already exists in destination (by email or login)
    $check = $dst_mysqli->prepare("SELECT ID FROM {$dst_prefix}users WHERE user_email = ? OR user_login = ?");
    $check->bind_param('ss', $email, $login);
    $check->execute();
    $check_result = $check->get_result();
    
    if ($check_result->num_rows > 0) {
        $existing = $check_result->fetch_assoc();
        echo "<span class='skip'>⏭️ SKIPPED (exists as ID #{$existing['ID']})</span>";
        $skipped++;
        $check->close();
        echo "</td></tr>";
        continue;
    }
    $check->close();
    
    // Insert user into destination
    $insert_user = $dst_mysqli->prepare("
        INSERT INTO {$dst_prefix}users 
        (user_login, user_pass, user_nicename, user_email, user_url, user_registered, user_activation_key, user_status, display_name)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $insert_user->bind_param('sssssssss',
        $user['user_login'],
        $user['user_pass'],
        $user['user_nicename'],
        $user['user_email'],
        $user['user_url'],
        $user['user_registered'],
        $user['user_activation_key'],
        $user['user_status'],
        $user['display_name']
    );
    
    if ($insert_user->execute()) {
        $new_id = $dst_mysqli->insert_id;
        
        // Now copy all usermeta for this user
        $meta_query = $mysqli->prepare("SELECT meta_key, meta_value FROM {$src_prefix}usermeta WHERE user_id = ?");
        $meta_query->bind_param('i', $old_id);
        $meta_query->execute();
        $meta_result = $meta_query->get_result();
        
        $meta_count = 0;
        while ($meta = $meta_result->fetch_assoc()) {
            $meta_key = $meta['meta_key'];
            $meta_value = $meta['meta_value'];
            
            // Adjust the prefix for capabilities and user_level meta keys
            // Source prefix -> destination prefix
            if ($src_prefix !== $dst_prefix) {
                if (strpos($meta_key, $src_prefix) === 0) {
                    $meta_key = $dst_prefix . substr($meta_key, strlen($src_prefix));
                }
            }
            
            $insert_meta = $dst_mysqli->prepare("INSERT INTO {$dst_prefix}usermeta (user_id, meta_key, meta_value) VALUES (?, ?, ?)");
            $insert_meta->bind_param('iss', $new_id, $meta_key, $meta_value);
            $insert_meta->execute();
            $insert_meta->close();
            $meta_count++;
        }
        $meta_query->close();
        
        echo "<span class='success'>✅ MIGRATED (new ID #{$new_id}, {$meta_count} meta rows)</span>";
        $migrated++;
    } else {
        echo "<span class='error'>❌ ERROR: " . $dst_mysqli->error . "</span>";
        $errors++;
    }
    
    $insert_user->close();
    echo "</td></tr>";
}

echo "</table>";

echo "<h2>📋 Summary</h2>";
echo "<ul>";
echo "<li class='success'>✅ Migrated: <strong>{$migrated}</strong></li>";
echo "<li class='skip'>⏭️ Skipped (already exist): <strong>{$skipped}</strong></li>";
echo "<li class='error'>❌ Errors: <strong>{$errors}</strong></li>";
echo "</ul>";

echo "<p><strong>⚠️ IMPORTANT:</strong> Delete this file (migrate_users.php) from your server after migration!</p>";

$mysqli->close();
$dst_mysqli->close();

echo "</body></html>";
