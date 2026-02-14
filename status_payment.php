<?php
session_start();
$conn = new mysqli("localhost", "root", "", "example");

$roll = $_SESSION['roll_number'];  // Student login roll number

$sql = "SELECT * FROM payments WHERE roll_number = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $roll);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Payment History</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fa;
            padding: 20px;
        }
        h2 {
            color: #1976d2;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: #212529;
            color: white;
        }
        .pending { color: orange; font-weight: bold; }
        .approved { color: green; font-weight: bold; }
        .rejected { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <h2>💳 My Payment History</h2>
    <p>Welcome <?php echo $_SESSION['student_name']; ?> (<?php echo $roll; ?>)</p>

    <table>
        <tr>
            <th>ID</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td>₹<?php echo $row['amount']; ?></td>
            <td>
                <?php if ($row['status'] == "Pending") { ?>
                    <span class="pending">⏳ Pending</span>
                <?php } elseif ($row['status'] == "Approved") { ?>
                    <span class="approved">✅ Approved</span>
                <?php } else { ?>
                    <span class="rejected">❌ Rejected</span>
                <?php } ?>
            </td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>