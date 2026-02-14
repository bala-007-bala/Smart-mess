<?php
session_start();
if (!isset($_SESSION['admin_name'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "example");
$result = $conn->query("SELECT * FROM complaint_requests ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Complaint Requests</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #ece9e6, #ffffff);
            padding: 20px;
        }

        .top-bar {
            text-align: right;
            margin-bottom: 20px;
            margin-right: 40px;
        }

        .home-btn {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .home-btn:hover {
            background-color: #0056b3;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        table {
            border-collapse: collapse;
            width: 95%;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 12px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            overflow: hidden;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #007bff;
            color: white;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        tr:hover {
            background: rgba(0, 123, 255, 0.1);
            transition: 0.3s;
        }

        .status-accepted { color: #28a745; font-weight: bold; }
        .status-rejected { color: #dc3545; font-weight: bold; }
        .status-pending { color: orange; font-weight: bold; }

        textarea {
            width: 95%;
            padding: 6px;
            margin-bottom: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            resize: none;
            font-family: inherit;
        }

        .action-btn {
            padding: 6px 12px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            border-radius: 6px;
            margin: 2px;
            transition: 0.3s;
        }

        .approve-btn {
            background-color: #28a745;
            color: white;
        }

        .approve-btn:hover {
            background-color: #218838;
        }

        .reject-btn {
            background-color: #dc3545;
            color: white;
        }

        .reject-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<div class="top-bar">
    <a href="admin_dashboard.php" class="home-btn">🏠 Back to dashboard</a>
</div>

<h2>📋 Complaint Requests</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Roll No</th>
        <th>Department</th>
        <th>Complaint</th>
        <th>Submitted At</th>
        <th>Status</th>
        <th>Remark</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['roll_number']); ?></td>
            <td><?= htmlspecialchars($row['department']); ?></td>
            <td><?= nl2br(htmlspecialchars($row['complaint'])); ?></td>
            <td><?= $row['submitted_at']; ?></td>
            <td class="<?php 
                if ($row['status'] == 'Accepted') echo 'status-accepted';
                elseif ($row['status'] == 'Rejected') echo 'status-rejected';
                else echo 'status-pending';
            ?>"><?= htmlspecialchars($row['status']); ?></td>
            <td><?= htmlspecialchars($row['admin_remark']); ?></td>
            <td>
                <?php if ($row['status'] === 'Pending'): ?>
                    <form action="complaint_status_update.php" method="POST">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <textarea name="admin_remark" placeholder="Add remark..." required></textarea><br>
                        <button type="submit" name="status" value="Accepted" class="action-btn approve-btn">✅ Approve</button>
                        <button type="submit" name="status" value="Rejected" class="action-btn reject-btn">❌ Reject</button>
                    </form>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
