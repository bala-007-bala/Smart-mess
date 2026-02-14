<?php
$conn = new mysqli("localhost", "root", "", "example");
if ($conn->connect_error) {
    die("DB Connection Failed");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM rooms WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: add_room.php?msg=Room Deleted");
exit;
?>
