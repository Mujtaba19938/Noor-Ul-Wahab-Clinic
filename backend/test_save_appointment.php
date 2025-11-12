<?php
/**
 * Test Backend Endpoint
 * This file helps test if the backend is reachable
 */

header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'message' => 'Backend is reachable!',
    'server_info' => [
        'php_version' => phpversion(),
        'request_method' => $_SERVER['REQUEST_METHOD'],
        'post_data' => $_POST,
        'timestamp' => date('Y-m-d H:i:s')
    ]
]);

?>

