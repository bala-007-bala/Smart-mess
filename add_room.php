<?php
$conn = new mysqli("localhost", "root", "", "example");
if ($conn->connect_error) {
    die("DB Connection Failed");
}

$msg = "";
$msg_class = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['room_number'])) {
    $room_number = trim($_POST['room_number']); 

    if (!empty($room_number)) {
        $check = $conn->prepare("SELECT * FROM rooms WHERE room_number = ?");
        $check->bind_param("s", $room_number);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $msg = "⚠️ Room Already Exists!";
            $msg_class = "error";
        } else {
            $stmt = $conn->prepare("INSERT INTO rooms (room_number) VALUES (?)");
            $stmt->bind_param("s", $room_number);
            if ($stmt->execute()) {
                $msg = "✅ Room Added Successfully!";
                $msg_class = "success";
            } else {
                $msg = "❌ Error: " . $conn->error;
                $msg_class = "error";
            }
            $stmt->close();
        }
        $check->close();
    }
}

$rooms = $conn->query("SELECT * FROM rooms ORDER BY room_number ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Room</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #667eea, #764ba2);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .container {
      background: #fff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      width: 500px;
      text-align: center;
      position: relative;
      animation: fadeIn 0.7s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }
    h2 { margin-bottom: 20px; color: #333; }
    input {
      width: 100%;
      padding: 12px;
      margin: 12px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
      outline: none;
      font-size: 15px;
      transition: all 0.3s;
    }
    input:focus {
      border-color: #667eea;
      box-shadow: 0 0 5px rgba(102,126,234,0.6);
    }
    button {
      padding: 12px 18px;
      background: #667eea;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      cursor: pointer;
      transition: 0.3s;
      margin: 5px;
    }
    button:hover { background: #5a67d8; }
    .msg { margin-bottom: 15px; font-weight: bold; }
    .success { color: green; }
    .error { color: red; }
    table {
      width: 100%;
      margin-top: 20px;
      border-collapse: collapse;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    th {
      background: #667eea;
      color: white;
    }
    .edit-btn, .delete-btn {
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      color: white;
    }
    .edit-btn { background: #ff9800; }
    .delete-btn { background: #e53935; }
    .edit-btn:hover { background: #e68900; }
    .delete-btn:hover { background: #c62828; }
    #roomList { display: none; }

    .back-btn {
      position: absolute;
      top: 15px;
      left: 15px;
      background: #764ba2;
      color: white;
      border: none;
      padding: 8px 14px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      transition: 0.3s;
    }
    .back-btn:hover {
      background: #5a3d8a;
    }
  </style>
</head>
<body>
  <div class="container">
    <a href="add_rooms.php"><button class="back-btn">⬅ Back</button></a>

    <h2>🏢 Add Room</h2>
    <?php if(!empty($msg)): ?>
      <p class="msg <?= $msg_class ?>"><?= $msg ?></p>
    <?php endif; ?>
    
    <form method="post">
      <input type="text" name="room_number" placeholder="Enter Room Number" required>
      <button type="submit">➕ Add Room</button>
    </form>

    <button onclick="showList()">📋 Room List</button>
    <button onclick="hideList()">⬅ Hide List</button>

    <div id="roomList">
      <h3 style="margin-top:20px;">📋 Room List</h3>
      <table>
        <tr>
          <th>ID</th>
          <th>Room Number</th>
          <th>Actions</th>
        </tr>
        <?php while($row = $rooms->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['room_number']) ?></td>
          <td>
            <a href="edit_room.php?id=<?= $row['id'] ?>"><button type="button" class="edit-btn">✏ Edit</button></a>
            <a href="delete_room.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')"><button type="button" class="delete-btn">🗑 Delete</button></a>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </div>

  <script>
    function showList() {
      document.getElementById("roomList").style.display = "block";
    }
    function hideList() {
      document.getElementById("roomList").style.display = "none";
    }
  </script>
</body>
</html>
