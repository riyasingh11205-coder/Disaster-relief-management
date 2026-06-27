<?php
/**
 * Dashboard Router
 * Redirects to role-specific dashboard
 */

session_start();

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Redirect based on role
$role = $_SESSION['user_role'] ?? 'victim';

switch ($role) {
    case 'admin':
        header('Location: admin_dashboard.php');
        break;
    case 'volunteer':
        header('Location: volunteer_dashboard.php');
        break;
    case 'victim':
    default:
        header('Location: victim_dashboard.php');
        break;
}
exit;
?>
