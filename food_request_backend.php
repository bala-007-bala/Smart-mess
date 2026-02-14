<?php
session_start();
include("db_connection.php");

$name = $_POST['student_name'];
$roll = $_POST['roll_number'];
$dept = $_POST['department'];
$reason = $_POST['reason'];

$stmt = $conn->prepare("INSERT INTO food_requests (name, roll_number, department, reason) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $roll, $dept, $reason);
$stmt->execute();
$stmt->close();

header("Location: food_request_success.php");
exit();
?>
