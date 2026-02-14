<?php
session_start();


if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}


$conn = new mysqli("localhost", "root", "", "example");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_POST['id'], $_POST['status'], $_POST['admin_remark'])) {
    $id = intval($_POST['id']);
    $status = $_POST['status'];
    $admin_remark = $_POST['admin_remark'];

    $stmt = $conn->prepare("UPDATE food_requests SET status = ?, admin_remark = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status, $admin_remark, $id);

    if ($stmt->execute()) {
        header("Location: admin_food_view.php");
        exit();
    } else {
        echo "❌ Error: Could not update request.";
    }

    $stmt->close();
} else {
    echo "❌ Invalid request. Please fill all fields.";
}

$conn->close();
?>
