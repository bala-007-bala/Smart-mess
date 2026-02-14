<?php
session_start();
$conn = new mysqli("localhost", "root", "", "example");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$sql = "SELECT * FROM admins WHERE LOWER(TRIM(username)) = LOWER(?) AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    
    // Store details in session
    $_SESSION['admin_id'] = $row['id'];
    $_SESSION['admin_name'] = $row['username'];

    header("Location: admin_dashboard.php");
    exit();
} else {
    echo "<script>alert('Invalid login details'); window.location.href='admin_login.php';</script>";
}
?>
