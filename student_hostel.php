<?php
session_start();
include 'db_connection.php';

// Session check
if (!isset($_SESSION['student_name']) || !isset($_SESSION['roll_number']) || !isset($_SESSION['department'])) {
    echo "<script>alert('Please login first'); window.location.href='student_login.php';</script>";
    exit();
}

$student_name = $_SESSION['student_name'];
$roll_number  = $_SESSION['roll_number'];
$department   = $_SESSION['department'];

// Student room fetch
$sql = "SELECT r.room_number, r.capacity 
        FROM room_assignments ra
        JOIN rooms r ON ra.room_id = r.id
        JOIN students s ON ra.student_id = s.id
        WHERE s.roll_number = '$roll_number'";

$result = mysqli_query($conn, $sql);

$room = null;
if (mysqli_num_rows($result) > 0) {
    $room = mysqli_fetch_assoc($result);

    // roommates fetch
   $roommates_sql = "SELECT s.name, s.roll_number, s.department
                  FROM room_assignments ra
                  JOIN students s ON ra.student_id = s.id
                  WHERE ra.room_id = (
                      SELECT ra2.room_id 
                      FROM room_assignments ra2
                      JOIN students s2 ON ra2.student_id = s2.id
                      WHERE s2.roll_number = '$roll_number'
                  ) AND s.roll_number != '$roll_number'";

    $roommates_result = mysqli_query($conn, $roommates_sql);
} else {
    $roommates_result = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Hostel Room</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
    }
    header {
      background: linear-gradient(135deg, #4e54c8, #8f94fb);
      padding: 20px;
      text-align: center;
      color: white;
      border-radius: 0 0 25px 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    header h2 {
      margin: 0;
      font-size: 26px;
    }
    .container {
      max-width: 700px;
      margin: 30px auto;
      padding: 20px;
    }
    .card {
      background: white;
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }
    .card:hover {
      transform: translateY(-4px);
    }
    .student-info p {
      margin: 8px 0;
      font-size: 15px;
      color: #444;
    }
    .room-info {
      background: #eef2ff;
      padding: 15px;
      border-radius: 10px;
      text-align: center;
    }
    .room-info h3 {
      margin: 0;
      font-size: 20px;
      color: #333;
    }
    .roommates h3 {
      color: #4e54c8;
      margin-bottom: 10px;
    }
    .roommates ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .roommates li {
      background: #fafafa;
      padding: 12px;
      margin-bottom: 8px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    .roommates li i {
      color: #4e54c8;
      margin-right: 10px;
      font-size: 18px;
    }
    .back-btn {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 25px;
      background: #4e54c8;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      transition: 0.3s;
    }
    .back-btn:hover {
      background: #373bb6;
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <header>
    <h2>🏠 Hostel Room Details</h2>
  </header>
  <div class="container">

    <div class="card student-info">
      <p><strong>👤 Name:</strong> <?php echo $student_name; ?></p>
      <p><strong>🆔 Roll No:</strong> <?php echo $roll_number; ?></p>
      <p><strong>🏫 Department:</strong> <?php echo $department; ?></p>
    </div>

    <?php if ($room) { ?>
      <div class="card room-info">
        <h3>Room Number: <?php echo $room['room_number']; ?></h3>
        <p>Capacity: <?php echo $room['capacity']; ?> Students</p>
      </div>

      <div class="card roommates">
        <h3>👥 Roommates</h3>
        <ul>
          <?php if ($roommates_result && mysqli_num_rows($roommates_result) > 0) {
              while ($rm = mysqli_fetch_assoc($roommates_result)) {
                  echo "<li><i class='fa-solid fa-user'></i> <strong>{$rm['name']}</strong> ({$rm['roll_number']} - {$rm['department']})</li>";
              }
          } else {
              echo "<li><i class='fa-solid fa-user-slash'></i> No roommates assigned yet.</li>";
          } ?>
        </ul>
      </div>
    <?php } else { ?>
      <div class="card" style="text-align:center; color:red;">
        ❌ You have not been assigned a room yet.
      </div>
    <?php } ?>

    <center>
      <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
    </center>
  </div>
</body>
</html>
