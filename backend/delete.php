<?php
/**
 * Delete Appointment Handler
 * Deletes an appointment by ID
 */

session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// Include database connection
require_once 'db_connect.php';

// Get appointment ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Prepare DELETE statement
    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Success - redirect back to dashboard
        header('Location: dashboard.php?deleted=1');
    } else {
        // Error - redirect with error message
        header('Location: dashboard.php?error=delete_failed');
    }
    $stmt->close();
} else {
    // Invalid ID
    header('Location: dashboard.php?error=invalid_id');
}

$conn->close();
exit;

?>

