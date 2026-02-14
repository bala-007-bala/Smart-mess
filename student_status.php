<?php
session_start();
$roll_number = $_SESSION['roll_number']; 
$conn = new mysqli("localhost", "root", "", "example");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT from_date, to_date, reason, status, admin_remark FROM leave_requests WHERE roll_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $roll_number);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Leave Status</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f7f9fc;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 85%;
            margin: 50px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        h2 {
            text-align: center;
            padding: 20px;
            font-size: 24px;
            background: #fff;
            margin: 0;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            font-size: 16px;
        }
        th {
            background: #007bff;
            color: white;
            padding: 15px;
            text-transform: uppercase;
        }
        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .status-pending {
            color: orange;
            font-weight: bold;
        }
        .status-approved {
            color: green;
            font-weight: bold;
        }
        .status-rejected {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📌 My Leave Status</h2>
        <table>
            <tr>
                <th>From</th>
                <th>To</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Admin Remark</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['from_date']; ?></td>
                <td><?= $row['to_date']; ?></td>
                <td><?= htmlspecialchars($row['reason']); ?></td>
                <td class="<?php 
                    if ($row['status'] == 'Approved') echo 'status-approved';
                    elseif ($row['status'] == 'Rejected') echo 'status-rejected';
                    else echo 'status-pending';
                ?>"><?= $row['status']; ?></td>
                <td><?= htmlspecialchars($row['admin_remark']); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
