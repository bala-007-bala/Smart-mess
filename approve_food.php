<?php
include '../db.php';

$id = $_POST['request_id'];
$action = $_POST['action'];
$status = ($action == 'approve') ? 'Approved' : 'Rejected';

$conn->query("UPDATE food_requests SET status='$status' WHERE id=$id");

header("Location: view_food_requests.php");
exit();
?>