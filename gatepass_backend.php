<?php
session_start();
include 'db_connection.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $roll_no = $_POST['roll_no'];
    $department = $_POST['department'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $reason = $_POST['reason'];
    $status = 'Pending';
    $admin_remark = NULL;
    $submitted_at = date("Y-m-d H:i:s");

    
    $sql = "INSERT INTO gatepass_requests (name, roll_number, department, from_date, to_date, reason, status, admin_remark, submitted_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss", $name, $roll_no, $department, $from_date, $to_date, $reason, $status, $admin_remark, $submitted_at);

    if ($stmt->execute()) {
        echo "<script>alert('Gate pass request submitted successfully!'); window.location.href='gatepass_success.php';</script>";
    } else {
        echo "<script>alert('Error submitting gate pass request: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Invalid request method'); window.location.href='gatepass.php';</script>";
}
?>
