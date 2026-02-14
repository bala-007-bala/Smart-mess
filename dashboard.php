<?php
session_start();
include 'db_connection.php';
$roll = $_SESSION['roll_number'];
$sql = "SELECT name, roll_number, department, image 
        FROM students 
        WHERE roll_number=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $roll);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body {
      background-color: #f1f1f1;
    }
    .navbar {
      background-color: #1976d2;
      color: white;
      padding: 15px 20px;
      font-size: 22px;
      font-weight: bold;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .menu-btn {
      font-size: 22px;
      background: none;
      border: none;
      color: white;
      cursor: pointer;
    }
    .profile {
      background: white;
      width: 80%;
      max-width: 700px;
      margin: 30px auto 20px;
      display: flex;
      align-items: center;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .avatar {
      width: 80px;
      height: 80px;
      background-color: #ccc;
      border-radius: 10px;
      margin-right: 20px;
      object-fit: cover;
    }
    .profile-info {
      font-size: 16px;
    }
    .profile-info strong {
      font-size: 18px;
      display: block;
      margin-bottom: 5px;
    }
    .grid {
      width: 90%;
      max-width: 1000px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }
    .grid a {
      text-decoration: none;
      color: inherit;
    }
    .box {
      background: white;
      padding: 20px;
      text-align: center;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
      cursor: pointer;
    }
    .box:hover {
      transform: scale(1.05);
    }
    .box i {
      font-size: 26px;
      margin-bottom: 10px;
      display: block;
    }
    footer {
      text-align: center;
      margin: 40px 0 20px;
      font-size: 14px;
      color: #666;
    }
    .sidebar {
      position: fixed;
      top: 0;
      right: -250px;
      width: 250px;
      height: 100%;
      background-color: #1565c0;
      color: white;
      overflow-x: hidden;
      transition: 0.3s;
      padding-top: 60px;
      z-index: 1000;
    }
    .sidebar a {
      padding: 15px 20px;
      text-decoration: none;
      color: white;
      display: flex;
      align-items: center;
      gap: 10px;
      transition: background 0.3s;
    }
    .sidebar a:hover {
      background-color: #0d47a1;
    }
    .sidebar i {
      width: 20px;
      text-align: center;
    }
    .close-btn {
      position: absolute;
      top: 15px;
      right: 20px;
      font-size: 24px;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <div class="navbar">
    Dashboard
    <button class="menu-btn" onclick="openSidebar()"><i class="fa fa-bars"></i></button>
  </div>

  <!-- Profile Info -->
  <div class="profile">
    <img class="avatar" 
         src="<?php echo !empty($result['image']) ? $result['image'] : 'uploads/default.png'; ?>" 
         alt="Profile Picture">
    <div class="profile-info">
      <strong>Name: <?php echo $result['name']; ?></strong>
      Roll No: <?php echo $result['roll_number']; ?><br>
      Department: <?php echo $result['department']; ?>
    </div>
  </div>

  <!-- Dashboard Tiles -->
  <div class="grid">
    <a href="leave.php">
      <div class="box">
        <i class="fa fa-pencil-alt" style="color: #1976d2;"></i>
        <p>Apply Leave</p>
      </div>
    </a>
    <a href="complaint.php">
      <div class="box">
        <i class="fa fa-file-alt" style="color: #e53935;"></i>
        <p>Submit Complaint</p>
      </div>
    </a>
    <a href="payment.php">
      <div class="box">
        <i class="fa fa-credit-card" style="color: #0288d1;"></i>
        <p>Pay Fees</p>
      </div>
    </a>
    <a href="menu.php">
      <div class="box">
        <i class="fa fa-utensils" style="color: #ff7043;"></i>
        <p>Food Menu</p>
      </div>
    </a>
   <a href="food_request.php">
      <div class="box">
        <i class="fa fa-plate-wheat" style="color: #1976d2;"></i>
        <p>Request Food Change</p>
      </div>
    </a>
    <a href="gatepass.php">
      <div class="box">
        <i class="fa fa-door-open" style="color: #a1887f;"></i>
        <p>Gate Pass</p>
      </div>
    </a>
    <a href="student_hostel.php">
      <div class="box">
        <i class="fa fa-bed" style="color: #43a047;"></i>
        <p>Hostel</p>
      </div>
    </a>
    <a href="contact.php">
      <div class="box">
        <i class="fa fa-address-book" style="color: #1976d2;"></i>
        <p>Contact</p>
      </div>
    </a>
    <a href="status.php">
      <div class="box">
        <i class="fa fa-info-circle" style="color: #6a1b9a;"></i>
        <p>Status</p>
      </div>
    </a>
    <a href="logout.php">
      <div class="box">
        <i class="fa fa-sign-out-alt" style="color: #1976d2;"></i>
        <p>Logout</p>
      </div>
    </a>
  </div>
  <div id="mySidebar" class="sidebar">
    <span class="close-btn" onclick="closeSidebar()">&times;</span>
    <a href="leave.php"><i class="fa fa-pencil-alt"></i> Apply Leave</a>
    <a href="complaint.php"><i class="fa fa-file-alt"></i> Submit Complaint</a>
    <a href="payment.php"><i class="fa fa-credit-card"></i> Pay Fees</a>
    <a href="menu.php"><i class="fa fa-utensils"></i> Food Menu</a>
    <a href="food_request.php"><i class="fa fa-plate-wheat"></i> Request Food Change</a>
    <a href="gatepass.php"><i class="fa fa-door-open"></i> Gate Pass</a>
    <a href="student_hostel.php"><i class="fa fa-bed"></i> Hostel</a>
    <a href="contact.php"><i class="fa fa-address-book"></i> Contact</a>
    <a href="status.php"><i class="fa fa-info-circle"></i> Status</a>
    <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
  </div>

  <footer>
    2025 © RAJAPALAYAM RAJUS COLLEGE
  </footer>

  <script>
    function openSidebar() {
      document.getElementById("mySidebar").style.right = "0";
    }
    function closeSidebar() {
      document.getElementById("mySidebar").style.right = "-250px";
    }
  </script>

</body>
</html>
