<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Room Management</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@500;700&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Nunito', sans-serif;
      background: linear-gradient(135deg, #a8edea, #fed6e3, #dcecfb, #f6e6fa);
      background-size: 400% 400%;
      animation: gradientBG 12s ease infinite;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      padding-top: 30px; /* box ku space venum */
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* 🔹 Back Button Top */
    .back-btn {
      align-self: flex-start;
      margin: 0 0 20px 20px; /* left side gap */
      background: linear-gradient(45deg, #ff5858, #f09819);
      border: none;
      padding: 10px 18px;
      border-radius: 10px;
      color: #fff;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: all 0.3s ease;
    }

    .back-btn:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .container {
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(16px);
      border-radius: 20px;
      padding: 40px;
      width: 420px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.15);
      text-align: center;
      animation: fadeIn 1s ease;
    }

    h2 {
      color: #333;
      font-size: 26px;
      margin-bottom: 25px;
      font-weight: 700;
    }

    .btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      width: 100%;
      padding: 15px;
      margin: 12px 0;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      color: #fff;
      transition: all 0.3s ease;
    }

    .btn-assign { background: linear-gradient(45deg, #42e695, #3bb2b8); }
    .btn-view   { background: linear-gradient(45deg, #667eea, #764ba2); }
    .btn-add    { background: linear-gradient(45deg, #f7971e, #ffd200); color: #333; }

    .btn:hover { transform: translateY(-3px) scale(1.02); }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  

  <button class="back-btn" onclick="window.location.href='admin_dashboard.php'">
    <i class="fa-solid fa-arrow-left"></i> Back
  </button>

  <div class="container">
    <h2>🏠 Room Management</h2>

    <button class="btn btn-assign" onclick="window.location.href='assign_room.php'">
      <i class="fa-solid fa-user-plus"></i> Assign Room
    </button>

    <button class="btn btn-view" onclick="window.location.href='view_roommates.php'">
      <i class="fa-solid fa-users"></i> View Roommates
    </button>

    <button class="btn btn-add" onclick="window.location.href='add_room.php'">
      <i class="fa-solid fa-building"></i> Add Room
    </button>
  </div>

</body>
</html>
