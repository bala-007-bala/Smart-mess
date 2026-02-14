<?php
$servername = "localhost";
$username = "root";   // default XAMPP user
$password = "";       // default XAMPP password
$dbname = "example";  // 🔑 change DB name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

// Data from form
$student_name = $_POST['student_name'];
$roll_number  = $_POST['roll_number'];
$amount       = $_POST['amount'];

// Insert into DB
$sql = "INSERT INTO payments (student_name, roll_number, amount, status, paid_at) 
        VALUES ('$student_name', '$roll_number', '$amount', 'PAID', NOW())";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ Payment Stored Successfully!</h2>";
    echo "<a href='payment.php'>Back</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
