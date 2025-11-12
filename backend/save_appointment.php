<?php
/**
 * Save Appointment Handler
 * Processes appointment booking form submissions
 */

// Start session (for potential future use)
session_start();

// Set content type to JSON for AJAX responses (before including db_connect)
header('Content-Type: application/json');

// Include database connection
require_once 'db_connect.php';

// Enable error logging for debugging
error_log("=== Appointment Submission Debug ===");
error_log("Request Method: " . $_SERVER['REQUEST_METHOD']);
error_log("POST Data: " . print_r($_POST, true));

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    error_log("❌ Invalid request method: " . $_SERVER['REQUEST_METHOD']);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get and sanitize form data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$date = isset($_POST['date']) ? trim($_POST['date']) : '';
$time = isset($_POST['time']) ? trim($_POST['time']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validation
$errors = [];

if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Name is required and must be at least 2 characters';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid email is required';
}

if (empty($phone) || strlen($phone) < 10) {
    $errors[] = 'Valid phone number is required';
}

if (empty($date)) {
    $errors[] = 'Date is required';
} else {
    // Validate date format and ensure it's not in the past
    $dateObj = DateTime::createFromFormat('Y-m-d', $date);
    if (!$dateObj || $dateObj->format('Y-m-d') !== $date) {
        $errors[] = 'Invalid date format';
    } else {
        $today = new DateTime();
        $today->setTime(0, 0, 0);
        if ($dateObj < $today) {
            $errors[] = 'Date cannot be in the past';
        }
    }
}

if (empty($time)) {
    $errors[] = 'Time is required';
} else {
    // Validate time format
    if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $time)) {
        $errors[] = 'Invalid time format';
    }
}

// If there are validation errors, return them
if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode('. ', $errors)]);
    exit;
}

// Sanitize inputs for database
$name = $conn->real_escape_string($name);
$email = $conn->real_escape_string($email);
$phone = $conn->real_escape_string($phone);
$message = $conn->real_escape_string($message);

// Prepare and execute INSERT statement using prepared statement
$stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, date, time, message, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}

$stmt->bind_param("ssssss", $name, $email, $phone, $date, $time, $message);

if ($stmt->execute()) {
    // Success
    $appointment_id = $conn->insert_id;
    error_log("✅ Appointment inserted successfully. ID: " . $appointment_id);
    echo json_encode([
        'success' => true, 
        'message' => 'Appointment booked successfully! You\'ll be contacted soon.',
        'appointment_id' => $appointment_id
    ]);
} else {
    // Error
    $error_msg = 'Failed to save appointment: ' . $stmt->error;
    error_log("❌ Database error: " . $stmt->error);
    error_log("❌ Connection error: " . $conn->error);
    echo json_encode([
        'success' => false, 
        'message' => 'Failed to save appointment. Please try again.',
        'error' => $stmt->error
    ]);
}

$stmt->close();
$conn->close();

?>

