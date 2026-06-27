<?php
/**
 * Accept Request Handler
 * Assigns a request to the logged-in volunteer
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

// Check if request exists and is pending
$stmt = $pdo->prepare("SELECT * FROM requests WHERE request_id = ? AND status = 'pending'");
$stmt->execute([$request_id]);
$request = $stmt->fetch();

if (!$request) {
    // Request doesn't exist or already accepted
    $_SESSION['error'] = 'This request is no longer available.';
    header('Location: volunteer_dashboard.php');
    exit;
}

// Update the request
$stmt = $pdo->prepare("UPDATE requests SET status = 'accepted', volunteer_id = ?, updated_at = NOW() WHERE request_id = ?");

if ($stmt->execute([$volunteer_id, $request_id])) {
    $_SESSION['success'] = 'Request accepted successfully! Please help this person as soon as possible.';
} else {
    $_SESSION['error'] = 'Failed to accept request. Please try again.';
}

header('Location: volunteer_dashboard.php');
exit;
?>
