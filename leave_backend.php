<?php
session_start();
$conn = new mysqli("localhost", "root", "", "example");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$student_name = $_SESSION['student_name'];
$roll_number = $_SESSION['roll_number'];
$department = $_SESSION['department'];


$from_date = $_POST['from_date'];
$to_date = $_POST['to_date'];
$reason = $_POST['reason'];

$status = "Pending";
$remark = "-";
$submitted_at = date("Y-m-d H:i:s");


$stmt = $conn->prepare("INSERT INTO leave_requests 
    (student_name, roll_number, department, from_date, to_date, reason, status, admin_remark, submitted_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sssssssss", $student_name, $roll_number, $department, $from_date, $to_date, $reason, $status, $remark, $submitted_at);

if ($stmt->execute()) {
    header("Location: leave_success.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>
