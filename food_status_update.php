<?php
$conn = new mysqli("localhost", "root", "", "example");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $remark = $_POST['remark'];

    $stmt = $conn->prepare("UPDATE food_requests SET status = ?, remark = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status, $remark, $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: admin_food_view.php");
    exit();
}
?>
