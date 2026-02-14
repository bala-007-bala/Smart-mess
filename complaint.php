<?php
session_start();
if (!isset($_SESSION['student_name'])) {
    header("Location: student_login.php");
    exit();
}
$name = $_SESSION['student_name'];
$roll = $_SESSION['roll_number'];
$dept = $_SESSION['department'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complaint Form</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #74ebd5, #acb6e5);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: #ffffff;
            padding: 35px 40px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
        }

        .card h2 {
            margin-top: 0;
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
            color: #444;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background: #f9f9f9;
            font-size: 14px;
            margin-bottom: 15px;
        }

        input[type="text"]:read-only {
            background-color: #eaeaea;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        input[type="submit"], .back-btn {
            width: 100%;
            background: #007bff;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 8px;
            display: block;
            text-align: center;
            text-decoration: none;
        }

        input[type="submit"]:hover, .back-btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>📝 Submit a Complaint</h2>
    <form action="complaint_backend.php" method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?= $name ?>" readonly>

        <label>Roll Number</label>
        <input type="text" name="roll_number" value="<?= $roll ?>" readonly>

        <label>Department</label>
        <input type="text" name="department" value="<?= $dept ?>" readonly>

        <label>Your Complaint</label>
        <textarea name="complaint" placeholder="Describe your issue..." required></textarea>

        <input type="submit" value="Submit Complaint">
    </form>

    <!-- Back Button -->
    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>
