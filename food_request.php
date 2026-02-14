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
<html>
<head>
    <title>Food Change Request</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(to right, #83a4d4, #b6fbff);
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-box {
            width: 500px;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            padding: 35px 40px;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
            animation: slideIn 0.8s ease forwards;
            transform: translateY(50px);
            opacity: 0;
        }

        @keyframes slideIn {
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #003366;
        }

        label {
            font-weight: bold;
            margin-bottom: 6px;
            display: block;
            color: #333;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: none;
            background: rgba(255, 255, 255, 0.85);
            font-size: 15px;
            transition: box-shadow 0.3s;
        }

        input[readonly] {
            background-color: rgba(240, 240, 240, 0.8);
            font-weight: 500;
        }

        input:focus,
        textarea:focus {
            outline: none;
            box-shadow: 0 0 8px #4d90fe;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #006eff;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(0, 110, 255, 0.3);
            margin-bottom: 10px;
        }

        button:hover {
            background-color: #0051cc;
            box-shadow: 0 6px 18px rgba(0, 81, 204, 0.4);
            transform: scale(1.02);
        }

        .back-btn {
            display: block;
            text-align: center;
            background-color: #ff6b6b;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .back-btn:hover {
            background-color: #e63946;
        }

        .icon {
            text-align: center;
            font-size: 40px;
            margin-bottom: 15px;
        }

        @media (max-width: 540px) {
            .form-box {
                width: 90%;
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>

<div class="form-box">
    <div class="icon">🍽️</div>
    <h2>Food Change Request</h2>

    <form action="food_request_backend.php" method="POST">
        <label>Name:</label>
        <input type="text" name="student_name" value="<?= htmlspecialchars($name) ?>" readonly>

        <label>Roll Number:</label>
        <input type="text" name="roll_number" value="<?= htmlspecialchars($roll) ?>" readonly>

        <label>Department:</label>
        <input type="text" name="department" value="<?= htmlspecialchars($dept) ?>" readonly>

        <label>Reason:</label>
        <textarea name="reason" placeholder="Enter your reason..." required></textarea>

        <button type="submit">Submit Food Request</button>
    </form>

    <!-- Back to Dashboard button -->
    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>
