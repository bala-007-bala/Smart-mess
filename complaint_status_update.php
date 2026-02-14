<?php


$conn = new mysqli("localhost", "root", "", "example");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id     = $_POST['id'];
$status = $_POST['status'];
$admin_remark = $_POST['admin_remark'];

$sql = "UPDATE complaint_requests SET status = ?, admin_remark = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $status, $admin_remark, $id);
$stmt->execute();

header("Location: admin_complaint_view.php");
exit();
?>
