<?php
session_start();
require_once 'db.php';

// ✅ Check if user logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Only volunteers should access (you can change if needed)
if ($_SESSION['user_role'] !== 'volunteer') {
    echo "Access denied!";
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch tasks assigned to this volunteer
$stmt = $pdo->prepare("
    SELECT r.*, u.name AS victim_name
    FROM requests r
    JOIN users u ON r.user_id = u.user_id
    WHERE r.volunteer_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll();

include 'header.php';
?>

<h2>My Tasks</h2>

<?php if (count($tasks) > 0): ?>
    <?php foreach ($tasks as $task): ?>
        <div style="border:1px solid #ccc; padding:10px; margin:10px;">
            <p><b>Victim:</b> <?= $task['victim_name'] ?></p>
            <p><b>Type:</b> <?= $task['request_type'] ?></p>
            <p><b>Urgency:</b> <?= $task['urgency'] ?></p>
            <p><b>Status:</b> <?= $task['status'] ?></p>
            <p><b>Location:</b> <?= $task['location'] ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No tasks assigned to you.</p>
<?php endif; ?>