<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['roll_number'])) {
    echo "Login session expired. Please login again.";
    exit;
}

$roll_number = $_SESSION['roll_number'];

$sql = "SELECT * FROM gatepass_requests WHERE roll_number = ? ORDER BY submitted_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $roll_number);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Gate Pass Status</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #eef2f3, #ffffff);
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 40px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: auto;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
            padding: 20px 25px;
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-4px);
        }

        .card h3 {
            margin-top: 0;
            color: #007bff;
            font-size: 17px;
        }

        .card p {
            margin: 6px 0;
            color: #333;
            font-size: 14px;
        }

        .status {
            font-weight: bold;
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            margin-top: 10px;
            font-size: 13px;
        }

        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .remark {
            font-size: 13px;
            font-style: italic;
            color: #666;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<h2>📦 My Gate Pass History</h2>

<div class="grid">
<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $statusClass = "status-" . strtolower($row['status']);
        echo "<div class='card'>
                <h3>📅 {$row['from_date']} → {$row['to_date']}</h3>
                <p><strong>Reason:</strong> " . nl2br(htmlspecialchars($row['reason'])) . "</p>
                <span class='status {$statusClass}'>" . ucfirst($row['status']) . "</span>";
        if (!empty($row['admin_remark'])) {
            echo "<p class='remark'>💬 " . nl2br(htmlspecialchars($row['admin_remark'])) . "</p>";
        }
        echo "</div>";
    }
} else {
    echo "<p style='text-align:center; color: #888;'>No gate pass requests found.</p>";
}
?>
</div>

</body>
</html>
