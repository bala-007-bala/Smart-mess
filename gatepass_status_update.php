<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Please login as admin'); window.location.href = 'admin_login.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $status = $_POST['action'];  
    $remark = $_POST['admin_remark'];

    // Connect to DB
    $conn = new mysqli("localhost", "root", "", "example");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Update gatepass status and remark
    $stmt = $conn->prepare("UPDATE gatepass_requests SET status = ?, admin_remark = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status, $remark, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Gatepass status updated successfully!'); window.location.href='admin_gatepass_view.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
