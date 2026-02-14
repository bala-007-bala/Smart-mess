<?php
session_start();
if (!isset($_SESSION['student_name'])) {
    header("Location: login.php");
    exit();
}
$name = $_SESSION['student_name'];
$roll = $_SESSION['roll_number'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mess Payment</title>
    <style>
        body {
            font-family: Arial;
            background: #f0f0f0;
            padding: 40px;
        }
        .container {
            background: #fff;
            padding: 20px;
            width: 400px;
            margin: auto;
            box-shadow: 0 0 10px #ccc;
        }
        .upi-box, .amount-box {
            margin-bottom: 15px;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
        }
        button {
            background: green;
            color: #fff;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
        }
        #gpay-sim {
            display: none;
            background: #e8f5e9;
            padding: 20px;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Mess Payment</h2>
    <p><strong>Name:</strong> <?= $name ?></p>
    <p><strong>Roll No:</strong> <?= $roll ?></p>

    <form method="POST" action="payment_backend.php">
        <div class="upi-box">
            <label>Enter UPI ID:</label><br>
            <input type="text" name="upi" required>
        </div>
        <div class="amount-box">
            <label>Amount: ₹5300</label>
            <input type="hidden" name="amount" value="5300">
        </div>
        <button type="submit" name="pay">Pay Now</button>
    </form>

    <!-- Fake GPay Confirmation -->
    <?php if (isset($_GET['paid']) && $_GET['paid'] == 'true'): ?>
    <div id="gpay-sim">
        <h3>Payment Request Sent</h3>
        <p>Amount: ₹5300</p>
        <p>To: Hostel Mess Account</p>
        <p>Status: ✅ Success</p>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
