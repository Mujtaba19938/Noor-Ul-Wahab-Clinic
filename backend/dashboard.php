<?php
/**
 * Admin Dashboard
 * View and manage appointments
 */

session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// Include database connection
require_once 'db_connect.php';

// Handle status update
$update_message = '';
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = intval($_GET['id']);

    if ($action === 'confirm' || $action === 'complete') {
        $new_status = ucfirst($action === 'confirm' ? 'Confirmed' : 'Completed');
        $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $id);
        
        if ($stmt->execute()) {
            $update_message = "Appointment #{$id} status updated to {$new_status}";
        }
        $stmt->close();
    }
}

// Show default credentials warning
$show_warning = isset($_GET['default']) && $_GET['default'] == '1';

// Fetch all appointments
$query = "SELECT * FROM appointments ORDER BY created_at DESC";
$result = $conn->query($query);

// Calculate statistics
$total_appointments = $result->num_rows;
$pending_count = 0;
$confirmed_count = 0;
$completed_count = 0;

// Reset result pointer and count statuses
$result->data_seek(0);
while ($row = $result->fetch_assoc()) {
    if ($row['status'] === 'Pending') $pending_count++;
    elseif ($row['status'] === 'Confirmed') $confirmed_count++;
    elseif ($row['status'] === 'Completed') $completed_count++;
}

// Reset pointer again for main display
$result->data_seek(0);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Dr. Noor ul Wahab Clinic</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Default Credentials Warning -->
    <?php if ($show_warning): ?>
    <div class="warning-banner" id="default-warning">
        <div class="warning-content">
            <strong>⚠️ Security Warning:</strong> You are using default admin credentials (admin/1234). 
            Please <a href="change_password.php" style="color: #856404; text-decoration: underline;">change your password</a> immediately for security.
            <button onclick="document.getElementById('default-warning').style.display='none'" class="close-warning">×</button>
        </div>
    </div>
    <?php endif; ?>

    <div class="dashboard-wrapper">
        <div class="dashboard-container">
            <header class="dashboard-header">
                <div class="header-content">
                    <h1 class="dashboard-title">Admin Dashboard</h1>
                    <p class="dashboard-subtitle">Dr. Noor ul Wahab Dental Clinic</p>
                </div>
                <div class="header-actions">
                    <div class="user-info">
                        <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?></div>
                        <div class="user-details">
                            <span class="admin-name"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                            <span class="user-role">Administrator</span>
                        </div>
                    </div>
                    <a href="logout.php" class="btn btn-logout">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        Logout
                    </a>
                </div>
            </header>

            <?php if ($update_message): ?>
                <div class="alert alert-success" id="success-alert">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <?php echo htmlspecialchars($update_message); ?>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card stat-card-primary">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value"><?php echo $total_appointments; ?></h3>
                        <p class="stat-label">Total Appointments</p>
                    </div>
                </div>

                <div class="stat-card stat-card-warning">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value"><?php echo $pending_count; ?></h3>
                        <p class="stat-label">Pending</p>
                    </div>
                </div>

                <div class="stat-card stat-card-info">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value"><?php echo $confirmed_count; ?></h3>
                        <p class="stat-label">Confirmed</p>
                    </div>
                </div>

                <div class="stat-card stat-card-success">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value"><?php echo $completed_count; ?></h3>
                        <p class="stat-label">Completed</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-header-left">
                        <h2 class="card-title">Appointments</h2>
                        <p class="card-subtitle">Manage all appointment bookings</p>
                    </div>
                    <div class="card-header-right">
                        <span class="badge badge-primary"><?php echo $total_appointments; ?> Total</span>
                    </div>
                </div>

                <?php if ($result->num_rows > 0): ?>
                <div class="table-wrapper">
                    <div class="table-container">
                        <table class="appointments-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Patient</th>
                                    <th>Contact</th>
                                    <th>Appointment</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                <tr class="appointment-row">
                                    <td class="appointment-id">
                                        <span class="id-badge">#<?php echo $row['id']; ?></span>
                                    </td>
                                    <td class="patient-info">
                                        <div class="patient-name"><?php echo htmlspecialchars($row['name']); ?></div>
                                        <?php if (!empty($row['message'])): ?>
                                            <div class="patient-message" title="<?php echo htmlspecialchars($row['message']); ?>">
                                                <?php 
                                                $message = htmlspecialchars($row['message']);
                                                echo strlen($message) > 60 ? substr($message, 0, 60) . '...' : $message;
                                                ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="contact-info">
                                        <div class="contact-item">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                                <polyline points="22,6 12,13 2,6"></polyline>
                                            </svg>
                                            <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>"><?php echo htmlspecialchars($row['email']); ?></a>
                                        </div>
                                        <div class="contact-item">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                            </svg>
                                            <a href="tel:<?php echo htmlspecialchars($row['phone']); ?>"><?php echo htmlspecialchars($row['phone']); ?></a>
                                        </div>
                                    </td>
                                    <td class="appointment-datetime">
                                        <div class="date-info">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            <strong><?php echo date('M d, Y', strtotime($row['date'])); ?></strong>
                                        </div>
                                        <div class="time-info">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <polyline points="12 6 12 12 16 14"></polyline>
                                            </svg>
                                            <?php echo date('h:i A', strtotime($row['time'])); ?>
                                        </div>
                                        <div class="created-info">
                                            <small>Created: <?php echo date('M d, Y', strtotime($row['created_at'])); ?></small>
                                        </div>
                                    </td>
                                    <td class="status-cell">
                                        <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                            <span class="status-dot"></span>
                                            <?php echo htmlspecialchars($row['status']); ?>
                                        </span>
                                    </td>
                                    <td class="actions-cell">
                                        <div class="action-buttons">
                                            <?php if ($row['status'] === 'Pending'): ?>
                                                <a href="?action=confirm&id=<?php echo $row['id']; ?>" 
                                                   class="btn-action btn-confirm" 
                                                   onclick="return confirm('Confirm this appointment?')"
                                                   title="Confirm Appointment">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                                    </svg>
                                                    Confirm
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if ($row['status'] === 'Confirmed'): ?>
                                                <a href="?action=complete&id=<?php echo $row['id']; ?>" 
                                                   class="btn-action btn-complete" 
                                                   onclick="return confirm('Mark this appointment as completed?')"
                                                   title="Mark as Completed">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <polyline points="20 6 9 17 4 12"></polyline>
                                                    </svg>
                                                    Complete
                                                </a>
                                            <?php endif; ?>
                                            
                                            <a href="delete.php?id=<?php echo $row['id']; ?>" 
                                               class="btn-action btn-delete" 
                                               onclick="return confirm('Are you sure you want to delete this appointment?')"
                                               title="Delete Appointment">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                    <h3 class="empty-state-title">No Appointments Yet</h3>
                    <p class="empty-state-text">When patients book appointments, they will appear here.</p>
                    <a href="../book-appointment.php" class="btn btn-primary empty-state-btn" target="_blank">
                        View Booking Form
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Auto-hide success alert
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                setTimeout(() => {
                    successAlert.style.display = 'none';
                }, 300);
            }, 5000);
        }
    </script>
</body>
</html>

