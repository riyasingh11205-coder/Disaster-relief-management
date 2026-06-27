<?php
/**
 * Complete Request Handler
 * Marks a request as completed by the volunteer
 */

session_start();
require_once 'db.php';

// Check if logged in and is volunteer
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'volunteer') {
    header('Location: login.php');
    exit;
}

$request_id = intval($_GET['id'] ?? 0);
$volunteer_id = $_SESSION['user_id'];

if ($request_id <= 0) {
    header('Location: volunteer_dashboard.php');
    exit;
}

// Check if request exists and belongs to this volunteer
$stmt = $pdo->prepare("SELECT * FROM requests WHERE request_id = ? AND volunteer_id = ? AND status = 'accepted'");
$stmt->execute([$request_id, $volunteer_id]);
$request = $stmt->fetch();

if (!$request) {
    $_SESSION['error'] = 'Invalid request or you do not have permission to complete it.';
    header('Location: volunteer_dashboard.php');
    exit;
}

// Mark as completed
$stmt = $pdo->prepare("UPDATE requests SET status = 'completed', updated_at = NOW() WHERE request_id = ?");

if ($stmt->execute([$request_id])) {
    $_SESSION['success'] = 'Great job! Request marked as completed. Thank you for helping!';
} else {
    $_SESSION['error'] = 'Failed to update request. Please try again.';
}

header('Location: volunteer_dashboard.php');
exit;
?>
