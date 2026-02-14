<!DOCTYPE html>
<html>
<head>
    <title>Status Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            color: white;
            margin-top: 30px;
            font-size: 28px;
            letter-spacing: 1px;
        }

        .nav-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 40px auto;
            flex-wrap: wrap;
            max-width: 900px;
        }

        .nav-buttons a {
            background: white;
            padding: 18px 25px;
            text-decoration: none;
            border-radius: 12px;
            font-size: 18px;
            color: #333;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s ease-in-out;
            font-weight: bold;
            min-width: 220px;
            justify-content: center;
        }

        .nav-buttons a:hover {
            background: #1976d2;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0px 6px 18px rgba(0,0,0,0.2);
        }

        .nav-buttons i {
            font-size: 20px;
        }

        /* Back button style */
        .back-btn {
            display: inline-block;
            margin: 20px auto;
            padding: 12px 25px;
            background: #444;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
            text-align: center;
            display: block;
            width: fit-content;
        }

        .back-btn:hover {
            background: #222;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <h2>Status Dashboard</h2>

    <div class="nav-buttons">
        <a href="student_status.php"><i class="fas fa-calendar-check"></i> Leave Status</a>
        <a href="student_complaint_status.php"><i class="fas fa-comment-dots"></i> Complaint Status</a>
        <a href="student_food_status.php"><i class="fas fa-utensils"></i> Food Request Status</a>
        <a href="student_gatepass_status.php"><i class="fas fa-door-open"></i> Gatepass Status</a>
        <a href="status_payment.php"><i class="fas fa-credit-card"></i> Payment Status</a>
    </div>

    <!-- Back to Dashboard button -->
    <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

</body>
</html>
