<?php
session_start();
if (!isset($_SESSION['roll_number'])) {
    header("Location: login.php");
    exit();
}

$roll = $_SESSION['roll_number'];
$name = $_SESSION['student_name'];

$conn = new mysqli("localhost", "root", "", "example");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$amount = 10; // fixed mess fee

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $txn_id = $_POST['txn_id'];

    $sql = "INSERT INTO payments (roll_number, name, amount, txn_id, status, created_at) 
            VALUES (?, ?, ?, ?, 'Pending', NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $roll, $name, $amount, $txn_id);
    $stmt->execute();

    echo "<script>alert('Payment submitted! Waiting for admin approval.'); 
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mess Payment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            text-align: center;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
            display: inline-block;
            max-width: 400px;
        }
        input[type=text], input[type=submit] {
            padding: 10px;
            margin: 10px 0;
            width: 90%;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        input[type=submit] {
            background: #1976d2;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }
        input[type=submit]:hover {
            background: #135ba1;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Mess Payment</h2>
        <p><b>Name:</b> <?php echo htmlspecialchars($name); ?> (<?php echo htmlspecialchars($roll); ?>)</p>
        <p><b>Amount:</b> ₹<?php echo $amount; ?></p>

        <p>Scan the QR code below to pay:</p>
        <?php 
        $upi_id = "dhoni070488@okaxis";
        $upi_url = "upi://pay?pa=$upi_id&pn=Mess%20Payment&am=$amount&cu=INR";
        ?>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=<?php echo urlencode($upi_url); ?>" width="250" alt="QR Code">

        <p><b>Note:</b> In <b>Google Pay / PhonePe</b>, enter ₹<?php echo $amount; ?> manually.</p>

        <form method="POST">
            <input type="text" name="txn_id" placeholder="Enter UPI Transaction ID" required>
            <input type="submit" value="Submit Payment">
        </form>
    </div>

</body>
</html>
