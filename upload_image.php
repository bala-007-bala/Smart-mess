<?php
session_start();
$conn = new mysqli("localhost", "root", "", "example");

$roll = $_SESSION['roll_number'];

if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
    $target_dir = "uploads/";
    $file_name = time() . "_" . basename($_FILES["profile_image"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        $sql = "UPDATE students SET profile_image=? WHERE roll_number=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $target_file, $roll);
        $stmt->execute();
        echo "✅ Profile picture uploaded successfully!";
    } else {
        echo "❌ Error uploading file!";
    }
}
?>
