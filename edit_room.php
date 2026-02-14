<?php
$conn = new mysqli("localhost", "root", "", "example");
if ($conn->connect_error) {
    die("DB Connection Failed");
}

if (!isset($_GET['id'])) {
    die("Invalid Request");
}
$id = $_GET['id'];

$msg = "";
$msg_class = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_number = trim($_POST['room_number']);
    if (!empty($room_number)) {
        $stmt = $conn->prepare("UPDATE rooms SET room_number=? WHERE id=?");
        $stmt->bind_param("si", $room_number, $id);
        if ($stmt->execute()) {
            header("Location: add_room.php?msg=Room Updated Successfully");
            exit;
        } else {
            $msg = "❌ Update Failed!";
            $msg_class = "error";
        }
    }
}

$result = $conn->query("SELECT * FROM rooms WHERE id=$id");
$room = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Room</title>
  <style>
    body { font-family: 'Poppins'; background:#f4f7fb; display:flex; justify-content:center; align-items:center; min-height:100vh; }
    .container { background:#fff; padding:30px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.15); width:400px; text-align:center; }
    input { width:100%; padding:12px; margin:12px 0; border-radius:8px; border:1px solid #ccc; }
    button { padding:12px; background:#2a5298; color:white; border:none; border-radius:8px; cursor:pointer; }
  </style>
</head>
<body>
  <div class="container">
    <h2>✏ Edit Room</h2>
    <?php if($msg): ?><p class="<?= $msg_class ?>"><?= $msg ?></p><?php endif; ?>
    <form method="post">
      <input type="text" name="room_number" value="<?= htmlspecialchars($room['room_number']) ?>" required>
      <button type="submit">💾 Save</button>
    </form>
    <a href="add_room.php">⬅ Back</a>
  </div>
</body>
</html>
d