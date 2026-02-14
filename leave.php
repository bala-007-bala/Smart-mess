<?php
session_start();
if (!isset($_SESSION['student_name']) || !isset($_SESSION['roll_number']) || !isset($_SESSION['department'])) {
    echo "<script>alert('Please login first'); window.location.href='student_login.html';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leave Application</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f0f0f, #1a1a1a);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #fff;
        }

        .container {
            background: rgba(26, 26, 26, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 35px 45px;
            border-radius: 20px;
            box-shadow: 0 0 20px #00f0ff, 0 0 40px #ff00ff inset;
            width: 100%;
            max-width: 500px;
        }

        .container h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 25px;
            font-size: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #ccc;
            font-weight: 600;
            font-size: 14px;
            text-align: left;
        }

        input[type="text"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 16px;
            border: 2px solid #00f0ff;
            border-radius: 12px;
            font-size: 15px;
            background-color: #111;
            color: #fff;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        textarea:focus {
            border-color: #ff00ff;
            box-shadow: 0 0 12px #ff00ff80;
            outline: none;
        }

        input[readonly], textarea[readonly] {
            background-color: #222;
            color: #aaa;
            border-color: #444;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, #00f0ff, #ff00ff);
            border: none;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            border-radius: 12px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            margin-bottom: 10px;
        }

        button:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px #00f0ff;
        }

        button:active {
            transform: scale(1);
        }

        .back-btn {
            background: linear-gradient(90deg, #ff4b2b, #ff416c);
        }

        .back-btn:hover {
            box-shadow: 0 0 15px #ff4b2b;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>📝 Leave Application</h2>

        <form action="leave_backend.php" method="post">
            <label>Name</label>
            <input type="text" value="<?php echo $_SESSION['student_name']; ?>" readonly>

            <label>Roll Number</label>
            <input type="text" value="<?php echo $_SESSION['roll_number']; ?>" readonly>

            <label>Department</label>
            <input type="text" value="<?php echo $_SESSION['department']; ?>" readonly>

            <label>From Date</label>
            <input type="date" name="from_date" required>

            <label>To Date</label>
            <input type="date" name="to_date" required>

            <label>Reason</label>
            <textarea name="reason" rows="4" required></textarea>

            <button type="submit">Submit Leave Request</button>
        </form>

        <!-- Back Button -->
        <form action="dashboard.php" method="get">
            <button type="submit" class="back-btn">⬅ Back to Dashboard</button>
        </form>
    </div>

</body>
</html>
