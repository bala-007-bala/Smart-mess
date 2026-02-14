<?php
session_start();  
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin & Student Login</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #d9afd9, #97d9e1);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .box {
      background: white;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      text-align: center;
    }

    h2 {
      margin-bottom: 15px;
      color: #333;
    }

    p {
      margin-bottom: 20px;
      color: #555;
    }

    .login-button {
      padding: 10px 25px;
      margin: 10px;
      border: none;
      border-radius: 8px;
      background-color: #3498db;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
      text-decoration: none;
    }

    .login-button:hover {
      background-color: #2c80b4;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>Login</h2>
    <p>Please choose your login</p>
    <a href="admin_login.php" class="login-button">Admin Login</a>
    <a href="student_login.php" class="login-button">Student Login</a>
  </div>
</body>
</html>

