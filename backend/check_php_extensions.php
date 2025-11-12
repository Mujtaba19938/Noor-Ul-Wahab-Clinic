<?php
/**
 * Check PHP Extensions
 * This file helps diagnose PHP extension issues
 */
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Extensions Check</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .success { color: green; padding: 10px; background: #d4edda; border-radius: 4px; margin: 10px 0; }
        .error { color: red; padding: 10px; background: #f8d7da; border-radius: 4px; margin: 10px 0; }
        .info { color: #0c5460; padding: 10px; background: #d1ecf1; border-radius: 4px; margin: 10px 0; }
        code { background: #f5f5f5; padding: 2px 6px; border-radius: 3px; }
        ul { line-height: 1.8; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 PHP Extensions Check</h1>
        
        <h2>PHP Version</h2>
        <p class="info"><?php echo phpversion(); ?></p>
        
        <h2>Required Extensions</h2>
        
        <h3>mysqli Extension</h3>
        <?php if (extension_loaded('mysqli')): ?>
            <div class="success">
                ✅ <strong>mysqli extension is ENABLED</strong><br>
                Version: <?php echo mysqli_get_client_info(); ?>
            </div>
        <?php else: ?>
            <div class="error">
                ❌ <strong>mysqli extension is NOT ENABLED</strong><br>
                This is required for database connections.
            </div>
        <?php endif; ?>
        
        <h3>Other Extensions</h3>
        <ul>
            <li>PDO: <?php echo extension_loaded('pdo') ? '✅ Enabled' : '❌ Not Enabled'; ?></li>
            <li>PDO MySQL: <?php echo extension_loaded('pdo_mysql') ? '✅ Enabled' : '❌ Not Enabled'; ?></li>
            <li>JSON: <?php echo extension_loaded('json') ? '✅ Enabled' : '❌ Not Enabled'; ?></li>
            <li>Session: <?php echo extension_loaded('session') ? '✅ Enabled' : '❌ Not Enabled'; ?></li>
        </ul>
        
        <h2>PHP Configuration</h2>
        <p><strong>php.ini location:</strong> <code><?php echo php_ini_loaded_file() ?: 'None found'; ?></code></p>
        <p><strong>extension_dir:</strong> <code><?php echo ini_get('extension_dir') ?: 'Not set'; ?></code></p>
        <p><strong>PHP Version:</strong> <code><?php echo phpversion(); ?></code></p>
        
        <?php if (!extension_loaded('mysqli')): ?>
        <h2>Diagnostic Information</h2>
        <div class="info">
            <?php
            $extension_dir = ini_get('extension_dir');
            $php_dir = dirname(php_ini_loaded_file() ?: 'C:\\xampp\\php');
            
            // Check if extension file exists
            if ($extension_dir) {
                // Handle relative paths
                if (!preg_match('/^[a-zA-Z]:/', $extension_dir)) {
                    // Relative path, make it absolute
                    $extension_dir = $php_dir . '\\' . str_replace('/', '\\', $extension_dir);
                }
                $mysqli_file = $extension_dir . '\\php_mysqli.dll';
                $mysqli_file_exists = file_exists($mysqli_file);
            } else {
                // Default location
                $mysqli_file = $php_dir . '\\ext\\php_mysqli.dll';
                $mysqli_file_exists = file_exists($mysqli_file);
            }
            ?>
            <h3>Extension File Check:</h3>
            <p><strong>Expected location:</strong> <code><?php echo $mysqli_file; ?></code></p>
            <?php if ($mysqli_file_exists): ?>
                <p class="success">✅ Extension file exists</p>
            <?php else: ?>
                <p class="error">❌ Extension file NOT found at: <code><?php echo $mysqli_file; ?></code></p>
                <p>Try checking: <code><?php echo $php_dir; ?>\\ext\\php_mysqli.dll</code></p>
            <?php endif; ?>
            
            <h3>Common Issues:</h3>
            <ol>
                <li><strong>Apache not restarted:</strong> After editing php.ini, you MUST restart Apache in XAMPP Control Panel</li>
                <li><strong>Wrong php.ini edited:</strong> Make sure you edit the file shown above: <code><?php echo php_ini_loaded_file(); ?></code></li>
                <li><strong>extension_dir not set:</strong> Check php.ini for <code>extension_dir = "ext"</code> (should be uncommented)</li>
                <li><strong>Extension file missing:</strong> If the file doesn't exist, you may need to reinstall XAMPP</li>
            </ol>
        </div>
        
        <h2>Solution</h2>
        <div class="info">
            <h3>How to Enable mysqli Extension in XAMPP:</h3>
            <ol>
                <li><strong>Verify you're editing the correct php.ini:</strong>
                    <ul>
                        <li>The file being used is: <code><?php echo php_ini_loaded_file(); ?></code></li>
                        <li>Open this EXACT file (not a different one)</li>
                    </ul>
                </li>
                <li><strong>Check extension_dir setting:</strong>
                    <ul>
                        <li>Search for: <code>extension_dir</code></li>
                        <li>Make sure it's: <code>extension_dir = "ext"</code> (no semicolon)</li>
                        <li>If it's commented out (has semicolon), remove the semicolon</li>
                    </ul>
                </li>
                <li><strong>Enable mysqli extension:</strong>
                    <ul>
                        <li>Search for: <code>extension=mysqli</code></li>
                        <li>Change <code>;extension=mysqli</code> to <code>extension=mysqli</code> (remove semicolon)</li>
                    </ul>
                </li>
                <li><strong>Save the file</strong> (Ctrl + S)</li>
                <li><strong>RESTART Apache (IMPORTANT!):</strong>
                    <ul>
                        <li>In XAMPP Control Panel, click <strong>"Stop"</strong> for Apache</li>
                        <li>Wait 5 seconds</li>
                        <li>Click <strong>"Start"</strong> for Apache</li>
                        <li>Make sure it shows green "Running" status</li>
                    </ul>
                </li>
                <li><strong>Refresh this page</strong> to verify</li>
            </ol>
        </div>
        <?php else: ?>
        <div class="success">
            ✅ All required extensions are enabled! Your PHP configuration is correct.
        </div>
        <?php endif; ?>
        
        <h2>Quick Test</h2>
        <?php
        if (extension_loaded('mysqli')) {
            echo '<div class="success">';
            echo '✅ mysqli is available. Testing connection...<br>';
            $test_conn = @new mysqli('localhost', 'root', '', 'clinic_db');
            if ($test_conn->connect_error) {
                echo '❌ Connection failed: ' . $test_conn->connect_error;
            } else {
                echo '✅ Database connection successful!';
                $test_conn->close();
            }
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>

