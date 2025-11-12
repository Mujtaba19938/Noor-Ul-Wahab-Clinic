<?php
/**
 * Change Admin Password Script
 * Run this once to change the default admin password
 * 
 * Usage: Visit http://localhost:8000/backend/change_password.php?new_password=YOUR_NEW_PASSWORD
 * Then DELETE this file for security!
 */

require_once 'db_connect.php';

// Get new password from URL parameter (for one-time use)
$new_password = isset($_GET['new_password']) ? $_GET['new_password'] : '';

if (!empty($new_password)) {
    // Hash the new password
    $password_hash = MD5($new_password);
    
    // Update admin password
    $stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE username = 'admin'");
    $stmt->bind_param("s", $password_hash);
    
    if ($stmt->execute()) {
        echo "<h2>✅ Password Changed Successfully!</h2>";
        echo "<p>New password for 'admin' user has been set.</p>";
        echo "<p><strong>IMPORTANT: Delete this file (change_password.php) now for security!</strong></p>";
        echo "<p><a href='admin_login.php'>Go to Admin Login</a></p>";
    } else {
        echo "<h2>❌ Error changing password</h2>";
        echo "<p>" . $conn->error . "</p>";
    }
    $stmt->close();
} else {
    echo "<h2>Change Admin Password</h2>";
    echo "<p>To change the admin password, visit this URL:</p>";
    echo "<p><code>http://localhost:8000/backend/change_password.php?new_password=YOUR_NEW_PASSWORD</code></p>";
    echo "<p><strong>Example:</strong></p>";
    echo "<p><code>http://localhost:8000/backend/change_password.php?new_password=MySecurePassword123</code></p>";
    echo "<p><strong>⚠️ After changing the password, DELETE this file for security!</strong></p>";
}

$conn->close();
?>

