<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Please login as admin to access Gate Pass'); window.location.href = 'admin_login.php';</script>";
    exit();
}

$conn = new mysqli("localhost", "root", "", "example");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM gatepass_requests ORDER BY submitted_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Gate Pass View</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f2f5;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            background-color: #6c757d;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background-color: #007bff;
            color: white;
            padding: 12px;
            text-align: center;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .status-approved {
            color: green;
            font-weight: bold;
        }

        .status-rejected {
            color: red;
            font-weight: bold;
        }

        .status-pending {
            color: #ff9800;
            font-weight: bold;
        }

        textarea {
            resize: none;
            width: 140px;
            height: 50px;
            border-radius: 6px;
            border: 1px solid #ccc;
            padding: 6px;
            font-family: inherit;
        }

        .btn {
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            width: 90px;
        }

        .btn-approve {
            background-color: #28a745;
            color: white;
        }

        .btn-reject {
            background-color: #dc3545;
            color: white;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .form-buttons {
            display: flex;
            gap: 8px;
        }
    </style>
</head>
<body>

<!-- Back Button -->
<a href="admin_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

<h2>Gate Pass Requests</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Roll No</th>
        <th>Department</th>
        <th>From</th>
        <th>To</th>
        <th>Reason</th>
        <th>Status</th>
        <th>Admin Remark</th>
        <th>Action</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $statusClass = 'status-pending';
            if ($row['status'] === 'Approved') $statusClass = 'status-approved';
            elseif ($row['status'] === 'Rejected') $statusClass = 'status-rejected';

            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['roll_number']}</td>
                <td>{$row['department']}</td>
                <td>{$row['from_date']}</td>
                <td>{$row['to_date']}</td>
                <td>{$row['reason']}</td>
                <td class='$statusClass'>{$row['status']}</td>
                <td>{$row['admin_remark']}</td>
                <td>";

            if ($row['status'] === 'Pending') {
                echo "<form method='POST' action='gatepass_status_update.php'>
                        <input type='hidden' name='id' value='{$row['id']}'>
                        <textarea name='admin_remark' required placeholder='Remark...'></textarea>
                        <div class='form-buttons'>
                            <button type='submit' name='action' value='Approved' class='btn btn-approve'>Approve</button>
                            <button type='submit' name='action' value='Rejected' class='btn btn-reject'>Reject</button>
                        </div>
                      </form>";
            } else {
                echo "-";
            }

            echo "</td></tr>";
        }
    } else {
        echo "<tr><td colspan='10'>No requests found.</td></tr>";
    }

    $conn->close();
    ?>
</table>

</body>
</html>
