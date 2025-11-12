<?php
/**
 * Database Connection File
 * Dr. Noor ul Wahab Dental Clinic
 * 
 * This file handles the database connection for the appointment booking system.
 * Update the credentials below to match your hosting environment.
 */

// Enable error reporting for development (comment out in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if mysqli extension is loaded
if (!extension_loaded('mysqli')) {
    // Return JSON error if called via AJAX/fetch (POST request from form)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' || 
        !empty($_SERVER['HTTP_X_REQUESTED_WITH']) ||
        (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)) {
        // Only set header if not already sent
        if (!headers_sent()) {
            header('Content-Type: application/json');
        }
        echo json_encode([
            'success' => false,
            'message' => 'PHP mysqli extension is not enabled. Please enable it in php.ini and restart Apache.',
            'error' => 'mysqli extension not found',
            'solution' => [
                '1. Open XAMPP Control Panel',
                '2. Click "Config" next to Apache → Select "PHP (php.ini)"',
                '3. Find: ;extension=mysqli',
                '4. Remove semicolon: extension=mysqli',
                '5. Save and restart Apache'
            ]
        ]);
        exit;
    }
    
    // Otherwise show HTML error page
    die("
    <!DOCTYPE html>
    <html>
    <head>
        <title>PHP Extension Error</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
            .error-box { background: white; padding: 30px; border-radius: 8px; max-width: 600px; margin: 0 auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            h1 { color: #d32f2f; }
            .error-details { background: #ffebee; padding: 15px; border-radius: 4px; margin: 20px 0; }
            .solution { background: #e3f2fd; padding: 15px; border-radius: 4px; margin: 20px 0; }
            code { background: #f5f5f5; padding: 2px 6px; border-radius: 3px; }
            ol { line-height: 1.8; }
        </style>
    </head>
    <body>
        <div class='error-box'>
            <h1>❌ PHP mysqli Extension Not Found</h1>
            <div class='error-details'>
                <strong>Error:</strong> The mysqli extension is not enabled in your PHP installation.
            </div>
            <div class='solution'>
                <h3>How to Fix:</h3>
                <ol>
                    <li><strong>Open php.ini file:</strong>
                        <ul>
                            <li>Open XAMPP Control Panel</li>
                            <li>Click <strong>&quot;Config&quot;</strong> button next to Apache</li>
                            <li>Select <strong>&quot;PHP (php.ini)&quot;</strong></li>
                            <li>Or manually open: <code>C:\\xampp\\php\\php.ini</code></li>
                        </ul>
                    </li>
                    <li><strong>Enable mysqli extension:</strong>
                        <ul>
                            <li>Press <strong>Ctrl + F</strong> to search</li>
                            <li>Search for: <code>extension=mysqli</code></li>
                            <li>You'll find: <code>;extension=mysqli</code> (with semicolon)</li>
                            <li><strong>Remove the semicolon</strong> to make it: <code>extension=mysqli</code></li>
                        </ul>
                    </li>
                    <li><strong>Save the file</strong> (Ctrl + S)</li>
                    <li><strong>Restart Apache:</strong>
                        <ul>
                            <li>In XAMPP Control Panel, click <strong>&quot;Stop&quot;</strong> for Apache</li>
                            <li>Wait 2-3 seconds</li>
                            <li>Click <strong>&quot;Start&quot;</strong> for Apache</li>
                        </ul>
                    </li>
                    <li><strong>Verify:</strong> Visit <a href='check_php_extensions.php'>check_php_extensions.php</a> to confirm mysqli is enabled</li>
                </ol>
            </div>
        </div>
    </body>
    </html>
    ");
}

// Database configuration
$db_host = "localhost";      // Database host (usually 'localhost' for shared hosting)
$db_username = "root";         // Database username (update for your hosting)
$db_password = "";            // Database password (update for your hosting)
$db_name = "clinic_db";       // Database name

// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    // More user-friendly error message
    die("
    <!DOCTYPE html>
    <html>
    <head>
        <title>Database Connection Error</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
            .error-box { background: white; padding: 30px; border-radius: 8px; max-width: 600px; margin: 0 auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            h1 { color: #d32f2f; }
            .error-details { background: #ffebee; padding: 15px; border-radius: 4px; margin: 20px 0; }
            .solution { background: #e3f2fd; padding: 15px; border-radius: 4px; margin: 20px 0; }
            code { background: #f5f5f5; padding: 2px 6px; border-radius: 3px; }
        </style>
    </head>
    <body>
        <div class='error-box'>
            <h1>❌ Database Connection Failed</h1>
            <div class='error-details'>
                <strong>Error:</strong> " . htmlspecialchars($conn->connect_error) . "
            </div>
            <div class='solution'>
                <h3>Possible Solutions:</h3>
                <ol>
                    <li><strong>Check if XAMPP MySQL is running:</strong>
                        <ul>
                            <li>Open XAMPP Control Panel</li>
                            <li>Make sure MySQL service is <strong>Running</strong> (green)</li>
                            <li>If not, click the <strong>Start</strong> button</li>
                        </ul>
                    </li>
                    <li><strong>Create the database:</strong>
                        <ul>
                            <li>Open phpMyAdmin (usually at <code>http://localhost/phpmyadmin</code>)</li>
                            <li>Import the <code>clinic_db.sql</code> file</li>
                            <li>Or manually create database named <code>clinic_db</code></li>
                        </ul>
                    </li>
                    <li><strong>Check database credentials:</strong>
                        <ul>
                            <li>Verify database name: <code>clinic_db</code></li>
                            <li>Verify username: <code>root</code></li>
                            <li>Verify password: (empty for default XAMPP)</li>
                        </ul>
                    </li>
                </ol>
            </div>
        </div>
    </body>
    </html>
    ");
}

// Set charset to utf8mb4 for proper character encoding
$conn->set_charset("utf8mb4");

?>

