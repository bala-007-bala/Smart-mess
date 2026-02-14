<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "example");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM food_requests ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Food Requests</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
        }
        .home-btn {
            display: block;
            width: fit-content;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .home-btn:hover {
            background-color: #0056b3;
        }
        table {
            border-collapse: collapse;
            width: 95%;
            margin: auto;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #007BFF;
            color: white;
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
        textarea {
            width: 95%;
            height: 50px;
            border-radius: 4px;
            padding: 6px;
        }
        .btn {
            padding: 6px 12px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
            font-weight: bold;
        }
        .approve {
            background-color: #4CAF50;
            color: white;
        }
        .reject {
            background-color: #f44336;
            color: white;
        }
        .form-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <h2>Admin - Food Change Requests</h2>
    <a href="admin_dashboard.php" class="home-btn">🏠 Back to dashboard</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Roll No</th>
            <th>Department</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Admin Remark</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['roll_number']) ?></td>
                <td><?= htmlspecialchars($row['department']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['reason'])) ?></td>
                <td class="status-<?= strtolower($row['status']) ?>">
                    <?= htmlspecialchars($row['status']) ?>
                </td>
                <td><?= nl2br(htmlspecialchars($row['admin_remark'])) ?></td>
                <td>
                    <?php if ($row['status'] === 'Pending'): ?>
                        <form action="food_request_status_update.php" method="POST">
                            <textarea name="admin_remark" placeholder="Add remark..." required></textarea>
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <div class="form-buttons">
                                <button type="submit" name="status" value="Approved" class="btn approve">✅ Approve</button>
                                <button type="submit" name="status" value="Rejected" class="btn reject">❌ Reject</button>
                            </div>
                        </form>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>

    </table>

</body>
</html>
