<?php
session_start();
include("db_connection.php");

$roll = $_SESSION['roll_number'];
$result = $conn->query("SELECT * FROM complaint_requests WHERE roll_number = '$roll' ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Complaint Status</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 40px 20px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: #ffffff;
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.06);
            position: relative;
            border-left: 6px solid #007bff;
        }

        .card h3 {
            margin-top: 0;
            font-size: 18px;
            color: #333;
        }

        .status {
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            margin-top: 10px;
        }

        .Pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .Accepted {
            background-color: #d4edda;
            color: #155724;
        }

        .Rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .remark, .submitted {
            margin-top: 12px;
            font-size: 14px;
            color: #555;
        }

        .icon {
            font-size: 30px;
            position: absolute;
            top: 20px;
            right: 25px;
            color: #007bff;
            opacity: 0.2;
        }
    </style>
</head>
<body>

<h2>📋 My Complaint Status</h2>

<div class="grid">
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $status = htmlspecialchars($row['status']);
        $statusClass = $status; // Pending / Accepted / Rejected
        echo "<div class='card'>
                <div class='icon'>💬</div>
                <h3>" . htmlspecialchars($row['complaint']) . "</h3>
                <span class='status $statusClass'>$status</span>
                <div class='remark'><strong>Admin Remark:</strong> " . htmlspecialchars($row['admin_remark']) . "</div>
                <div class='submitted'>🕒 " . htmlspecialchars($row['submitted_at']) . "</div>
            </div>";
    }
} else {
    echo "<div class='card'><h3>No complaints submitted.</h3></div>";
}
?>
</div>

</body>
</html>
