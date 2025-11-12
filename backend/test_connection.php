<?php
/**
 * Test Database Connection
 * This file helps diagnose connection issues
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Connection Test</h1>";

// Database configuration
$db_host = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "clinic_db";

echo "<h2>Configuration:</h2>";
echo "Host: $db_host<br>";
echo "Username: $db_username<br>";
echo "Password: " . (empty($db_password) ? "(empty)" : "(set)") . "<br>";
echo "Database: $db_name<br><br>";

// Test connection
echo "<h2>Connection Test:</h2>";
$conn = new mysqli($db_host, $db_username, $db_password);

if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ Connection failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green;'>✅ Connected to MySQL server successfully!</p>";
    
    // Check if database exists
    echo "<h2>Database Check:</h2>";
    $result = $conn->query("SHOW DATABASES LIKE '$db_name'");
    if ($result->num_rows > 0) {
        echo "<p style='color: green;'>✅ Database '$db_name' exists!</p>";
        
        // Select database
        $conn->select_db($db_name);
        
        // Check tables
        echo "<h2>Tables Check:</h2>";
        $tables = $conn->query("SHOW TABLES");
        if ($tables->num_rows > 0) {
            echo "<p style='color: green;'>✅ Tables found:</p><ul>";
            while ($row = $tables->fetch_array()) {
                echo "<li>" . $row[0] . "</li>";
            }
            echo "</ul>";
            
            // Check admin_users table
            $admin_check = $conn->query("SELECT COUNT(*) as count FROM admin_users");
            if ($admin_check) {
                $admin_count = $admin_check->fetch_assoc();
                echo "<p>Admin users in database: " . $admin_count['count'] . "</p>";
            }
        } else {
            echo "<p style='color: orange;'>⚠️ No tables found. You may need to import clinic_db.sql</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Database '$db_name' does not exist!</p>";
        echo "<p>You need to create the database. Run the clinic_db.sql file in phpMyAdmin.</p>";
    }
    
    $conn->close();
}

echo "<hr>";
echo "<h2>PHP Info:</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "MySQLi Extension: " . (extension_loaded('mysqli') ? "✅ Enabled" : "❌ Disabled") . "<br>";

echo "<hr>";
echo "<p><a href='admin_login.php'>Try Admin Login</a></p>";
?>

