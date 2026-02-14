<?php
session_start();
include("db_connection.php");

$name = $_POST['name'];
$roll = $_POST['roll_number'];
$dept = $_POST['department'];
$complaint = $_POST['complaint'];
$status = "Pending"; // Default status

$stmt = $conn->prepare("INSERT INTO complaint_requests (name, roll_number, department, complaint, status) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $roll, $dept, $complaint, $status);
$stmt->execute();
$stmt->close();

header("Location: complaint_success.php");
exit();
?>
