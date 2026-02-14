<?php
session_start();
if (!isset($_SESSION['roll_number'])) {
    echo "Please login first.";
    exit();
}

$roll_number = $_SESSION['roll_number'];
$conn = new mysqli("localhost", "root", "", "example");

$sql = "SELECT reason, status, admin_remark, submitted_at FROM food_requests WHERE roll_number='$roll_number' ORDER BY submitted_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Food Request Cards</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #e0f7fa, #ffffff);
            margin: 0;
            padding: 40px;
        }

        h2 {
            text-align: center;
            margin-bottom: 40px;
            color: #007bff;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        .card {
            width: 300px;
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-6px);
        }

        .status {
            font-weight: bold;
            padding: 8px 14px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .Approved {
            background: #d4edda;
            color: #155724;
            box-shadow: 0 0 8px rgba(40, 167, 69, 0.4);
        }

        .Rejected {
            background: #f8d7da;
            color: #721c24;
            box-shadow: 0 0 8px rgba(220, 53, 69, 0.4);
        }

        .Pending {
            background: #fff3cd;
            color: #856404;
            box-shadow: 0 0 8px rgba(255, 193, 7, 0.4);
        }

        .card h4 {
            color: #007bff;
            margin: 10px 0 6px;
        }

        .card p {
            margin: 6px 0;
            color: #333;
        }

        .no-data {
            text-align: center;
            color: #777;
            font-size: 18px;
        }
    </style>
</head>
<body>

<h2>🍽️ My Food Change Requests</h2>

<div class="card-container">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <div class="status <?= $row['status'] ?>"><?= htmlspecialchars($row['status']) ?></div>
                <h4>Reason</h4>
                <p><?= htmlspecialchars($row['reason']) ?></p>

                <h4>Admin Remark</h4>
                <p><?= htmlspecialchars($row['admin_remark']) ?: "No remark yet." ?></p>

                <h4>Submitted At</h4>
                <p><?= htmlspecialchars($row['submitted_at']) ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="no-data">No food requests submitted yet.</p>
    <?php endif; ?>
</div>

</body>
</html>
