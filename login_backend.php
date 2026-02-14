<?php
session_start();
include 'db_connection.php';

$name = $_POST['name'];
$roll = $_POST['roll_number'];
$dept = $_POST['department'];
$dob = $_POST['dob'];


$sql = "SELECT * FROM students WHERE name='$name' AND roll_number='$roll' AND department='$dept' AND dob='$dob'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);

    
    $_SESSION['student_name'] = $row['name'];
    $_SESSION['department'] = $row['department'];
    $_SESSION['roll_number'] = $row['roll_number'];
    

    
    header("Location: dashboard.php"); 
    exit();
} else {
    echo "<script>alert('Invalid login details'); window.location.href='student_login.php';</script>";
}
?>
