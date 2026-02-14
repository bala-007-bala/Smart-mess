<?php
$conn = new mysqli("localhost", "root", "", "example");
$query = "SELECT * FROM leave_requests ORDER BY submitted_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Leave Requests</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f7f9fc;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .back-btn {
            display: inline-block;
            margin: 10px 0 20px 20px;
            padding: 10px 18px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        table {
            width: 95%;
            margin: auto;
            border-collapse: separate;
            border-spacing: 0;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #eaf3ff;
            transition: 0.3s;
        }

        .approved {
            color: green;
            font-weight: bold;
        }

        .rejected {
            color: red;
            font-weight: bold;
        }

        .pending {
            color: orange;
            font-weight: bold;
        }

        textarea {
            width: 90%;
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            resize: none;
        }

        button {
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            margin-top: 5px;
            cursor: pointer;
            color: white;
            font-weight: bold;
        }

        button[name="action"][value="approve"] {
            background-color: #28a745;
        }

        button[name="action"][value="reject"] {
            background-color: #dc3545;
        }

        button:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

    <h2>📋 Leave Requests</h2>

    <!-- Back Button -->
    <a href="admin_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Roll No</th>
            <th>Department</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Admin Remark</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                <td><?php echo htmlspecialchars($row['roll_number']); ?></td>
                <td><?php echo htmlspecialchars($row['department']); ?></td>
                <td><?php echo $row['from_date']; ?></td>
                <td><?php echo $row['to_date']; ?></td>
                <td><?php echo nl2br(htmlspecialchars($row['reason'])); ?></td>
                <td>
                    <?php
                        if ($row['status'] == 'Approved') {
                            echo "<span class='approved'>Approved</span>";
                        } elseif ($row['status'] == 'Rejected') {
                            echo "<span class='rejected'>Rejected</span>";
                        } else {
                            echo "<span class='pending'>Pending</span>";
                        }
                    ?>
                </td>
                <td><?php echo nl2br(htmlspecialchars($row['admin_remark'])); ?></td>
                <td>
                    <?php if ($row['status'] === 'Pending') { ?>
                        <form method="POST" action="leave_status_update.php">
                            <input type="hidden" name="leave_id" value="<?php echo $row['id']; ?>">
                            <textarea name="remark" placeholder="Add remark..." required></textarea><br>
                            <button type="submit" name="action" value="approve">✅ Approve</button>
                            <button type="submit" name="action" value="reject">❌ Reject</button>
                        </form>
                    <?php } else {
                        echo "-";
                    } ?>
                </td>
            </tr>
        <?php } ?>
    </table>

</body>
</html>
