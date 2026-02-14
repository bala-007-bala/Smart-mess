<?php
session_start();  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-box {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width: 350px;
        }

        .logout-box i {
            font-size: 60px;
            color: #e74c3c;
            margin-bottom: 20px;
        }

        .logout-box h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }

        .logout-box p {
            color: #666;
            margin-bottom: 25px;
        }

        .logout-box a {
            text-decoration: none;
            background: #e74c3c;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
            display: inline-block;
            margin: 5px;
        }

        .logout-box a:hover {
            background: #c0392b;
        }

        /* Back button style */
        .back-btn {
            background: #3498db;
        }

        .back-btn:hover {
            background: #217dbb;
        }
    </style>
</head>
<body>

    <div class="logout-box">
        <i class="fas fa-sign-out-alt"></i>
        <h2>Are you sure you want to logout?</h2>
        <p>Click below to safely logout from your session.</p>
        
        <!-- Logout button -->
        <a href="student_logout.php">Logout</a>

        <!-- Back to Dashboard button -->
        <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
    </div>

</body>
</html>
