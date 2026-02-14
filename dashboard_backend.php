<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.html");
    exit();
}
include '../db.php';

// Count pending items
$leave_result = $conn->query("SELECT COUNT(*) AS total FROM leaves WHERE status = 'Pending'");
$leave_count = $leave_result->fetch_assoc()['total'];

$gatepass_result = $conn->query("SELECT COUNT(*) AS total FROM gate_passes WHERE status = 'Pending'");
$gatepass_count = $gatepass_result->fetch_assoc()['total'];

$food_result = $conn->query("SELECT COUNT(*) AS total FROM food_requests WHERE status = 'Pending'");
$food_count = $food_result->fetch_assoc()['total'];
?>


<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../../frontend/css/style.css">
</head>
<body>
  <h2>Welcome, Admin</h2>
  <ul>
    <li><a href="view_leaves.php">📄 Leave Requests (<?= $leave_count ?> Pending)</a></li>
    <li><a href="view_gatepasses.php">🚪 Gate Pass Requests (<?= $gatepass_count ?> Pending)</a></li>
    <li><a href="view_food_requests.php">🍽️ Food Change Requests (<?= $food_count ?> Pending)</a></li>
    <li><a href="view_complaints.php">📩 View Complaints</a></li>
    <li><a href="view_menu.php">🍱 View Food Menu</a></li>
    <li><a href="logout.php">🔓 Logout</a></li>
  </ul>
</body>
</html>