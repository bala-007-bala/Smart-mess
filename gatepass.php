<?php
session_start();

if (!isset($_SESSION['student_name']) || !isset($_SESSION['roll_number']) || !isset($_SESSION['department'])) {
    echo "<script>alert('Please login to access Gate Pass'); window.location.href='student_login.php';</script>";
    exit();
}

$name = $_SESSION['student_name'];
$roll_no = $_SESSION['roll_number'];
$department = $_SESSION['department'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gate Pass Application</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f0f0f;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #fff;
        }

        .container {
            width: 100%;
            max-width: 600px;
            background-color: #1a1a1a;
            border-radius: 20px;
            box-shadow: 0 0 25px #00ffffa8, 0 0 50px #ff00ffa8;
            padding: 40px 45px;
            box-sizing: border-box;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h2 {
            font-size: 26px;
            color: #fff;
            margin-bottom: 8px;
        }

        .header p {
            color: #aaa;
            font-size: 14px;
        }

        form label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #ccc;
            text-align: left;
        }

        form input[type="text"],
        form input[type="date"],
        form textarea {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            background-color: #222;
            color: #fff;
            border: 2px solid #00ffff;
            margin-bottom: 20px;
            font-size: 15px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        form input[type="text"]:read-only {
            background-color: #333;
            border-color: #555;
        }

        form input[type="text"]:focus,
        form input[type="date"]:focus,
        form textarea:focus {
            outline: none;
            border-color: #ff00ff;
            box-shadow: 0 0 12px #ff00ff80;
        }

        form textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, #00ffff, #ff00ff);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 5px;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Back button style */
        .back-btn {
            background: #444;
            color: #fff;
            text-align: center;
            display: block;
            padding: 12px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 15px;
            transition: background 0.3s;
        }

        .back-btn:hover {
            background: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>🎫 Gate Pass Application</h2>
    </div>
    <form action="gatepass_backend.php" method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" readonly>

        <label>Roll Number</label>
        <input type="text" name="roll_no" value="<?php echo htmlspecialchars($roll_no); ?>" readonly>

        <label>Department</label>
        <input type="text" name="department" value="<?php echo htmlspecialchars($department); ?>" readonly>

        <label>From Date</label>
        <input type="date" name="from_date" required>

        <label>To Date</label>
        <input type="date" name="to_date" required>

        <label>Reason</label>
        <textarea name="reason" required></textarea>

        <button type="submit" class="btn">Submit Gate Pass Request</button>
    </form>

    <!-- Back to Dashboard Button -->
    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>
