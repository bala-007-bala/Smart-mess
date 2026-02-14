<?php
session_start();
if (!isset($_SESSION['admin_name'])) {
    header("Location: admin_login.php");
    exit();
}
$admin_name = $_SESSION['admin_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * { box-sizing:border-box; margin:0; padding:0; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background:#f1f1f1; }
    .navbar { background:#1976d2; color:#fff; padding:15px 20px; font-size:22px; font-weight:bold; display:flex; justify-content:space-between; align-items:center; }
    .menu-btn { font-size:22px; cursor:pointer; }
    .profile { background:#fff; width:80%; max-width:700px; margin:30px auto 20px; display:flex; align-items:center; padding:20px; border-radius:10px;
               box-shadow:0 2px 4px rgba(0,0,0,0.1); }
    .avatar { width:80px; height:80px; background:#ccc; border-radius:10px; margin-right:20px; }
    .profile-info { font-size:16px; }
    .profile-info strong { font-size:18px; display:block; }
    .grid { width:90%; max-width:1000px; margin:0 auto; display:grid; grid-template-columns:repeat(auto-fit, minmax(200px,1fr)); gap:20px; margin-top:30px; }
    .box { background:#fff; padding:20px; text-align:center; border-radius:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1); transition:transform 0.2s ease; cursor:pointer; }
    .box:hover { transform:scale(1.05); }
    .box i { font-size:28px; margin-bottom:10px; display:block; }
    .box span { display:block; margin-top:5px; font-size:14px; color:#555; }
    footer { text-align:center; margin:40px 0 20px; font-size:14px; color:#666; }
    a { text-decoration:none; color:inherit; }

    /* Sidebar */
    .sidebar {
      height:100%;
      width:0;
      position:fixed;
      top:0;
      right:0;
      background-color:#1976d2;
      overflow-x:hidden;
      transition:0.3s;
      padding-top:60px;
      z-index:1000;
    }
    .sidebar a {
      padding:15px 25px;
      text-decoration:none;
      font-size:18px;
      color:#fff;
      display:block;
      transition:0.2s;
    }
    .sidebar a:hover {
      background-color:rgba(255,255,255,0.1);
    }
    .sidebar .closebtn {
      position:absolute;
      top:15px;
      left:20px;
      font-size:28px;
      cursor:pointer;
    }
  </style>
</head>
<body>
  <div class="navbar">
    Admin Dashboard
    <span class="menu-btn" onclick="openNav()"><i class="fa fa-bars"></i></span>
  </div>

  <div class="profile">
    <div class="avatar"></div>
    <div class="profile-info">
      <strong>Name: <?php echo htmlspecialchars($admin_name); ?></strong>
       Admin (Staff)
    </div>
  </div>

  <div class="grid">
    <a href="admin_leave.php">
      <div class="box">
        <i class="fa fa-envelope-open-text" style="color:#1976d2;"></i>
        <p>Leave Requests</p>
      </div>
    </a>

    <a href="admin_gatepass_view.php">
      <div class="box">
        <i class="fa fa-door-open" style="color:#a1887f;"></i>
        <p>Gate Pass Requests</p>
      </div>
    </a>
    
    <a href="admin_payment_view.php">
      <div class="box">
        <i class="fa fa-credit-card" style="color:#4caf50;"></i>
        <p>Payments</p>
      </div>
    </a>

    <a href="admin_food_view.php">
      <div class="box">
        <i class="fa fa-utensils" style="color:#ff7043;"></i>
        <p>Food Change Requests</p>
      </div>
    </a>

    <a href="admin_complaint_view.php">
      <div class="box">
        <i class="fa fa-comments" style="color:#e53935;"></i>
        <p>Student Complaints</p>
      </div>
    </a>

    <a href="hostel_students.php">
      <div class="box">
        <i class="fa fa-users" style="color:#673ab7;"></i>
        <p>Hostel Students</p>
      </div>
    </a>

    <a href="add_student.php">
      <div class="box">
        <i class="fa fa-user-plus" style="color:#009688;"></i>
        <p>Add Student</p>
      </div>
    </a>

  
    <a href="add_rooms.php">
      <div class="box">
        <i class="fa fa-bed" style="color:#ff9800;"></i>
        <p>Add Rooms</p>
      </div>
    </a>

    <a href="admin_logout.php" onclick="return confirm('Are you sure you want to logout?');">
      <div class="box">
        <i class="fa fa-sign-out-alt" style="color:#1976d2;"></i>
        <p>Logout</p>
      </div>
    </a>
  </div>

  <footer>2025 © RAJAPALAYAM RAJUS COLLEGE</footer>

  <!-- Sidebar -->
  <div id="mySidebar" class="sidebar">
    <span class="closebtn" onclick="closeNav()">&times;</span>
    <a href="admin_leave.php"><i class="fa fa-envelope-open-text"></i> Leave Request</a>
    <a href="admin_gatepass_view.php"><i class="fa fa-door-open"></i> Gate Pass Request</a>
    <a href="admin_payment_view.php"><i class="fa fa-credit-card"></i> Payments</a>
    <a href="admin_food_view.php"><i class="fa fa-utensils"></i> Food Change Request</a>
    <a href="admin_complaint_view.php"><i class="fa fa-comments"></i> Student Complaint</a>
    <a href="hostel_students.php"><i class="fa fa-users"></i> Hostel Students</a>
    <a href="add_student.php"><i class="fa fa-user-plus"></i> Add Student</a>
    <a href="add_rooms.php"><i class="fa fa-bed"></i> Add Rooms</a>
    <a href="admin_logout.php" onclick="return confirm('Are you sure you want to logout?');"><i class="fa fa-sign-out-alt"></i> Logout</a>
  </div>

  <script>
    function openNav() {
      document.getElementById("mySidebar").style.width = "250px";
    }
    function closeNav() {
      document.getElementById("mySidebar").style.width = "0";
    }
  </script>
</body>
</html>
