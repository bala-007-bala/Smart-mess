<?php
$conn = new mysqli("localhost", "root", "", "example");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['leave_id'], $_POST['remark'], $_POST['action'])) {
        $leave_id = intval($_POST['leave_id']);
        $remark = $conn->real_escape_string($_POST['remark']);
        $status = ($_POST['action'] === 'approve') ? 'Approved' : 'Rejected';

        $query = "UPDATE leave_requests SET status='$status', admin_remark='$remark' WHERE id=$leave_id";

        if ($conn->query($query)) {
            header("Location: admin_leave.php");
            exit();
        } else {
            echo "Error updating: " . $conn->error;
        }
    } else {
        echo "Missing data in POST.";
    }
} else {
    echo "Invalid request.";
}
?>
