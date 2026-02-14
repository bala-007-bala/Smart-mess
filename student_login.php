<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <style>
        body {
            background-color: black;
            color: white;
            font-family: Arial, sans-serif;
        }
        .login-box {
            width: 400px;
            margin: 100px auto;
            background: #111;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px red;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 12px 0;
            border: none;
            border-radius: 5px;
        }
        button {
            background: red;
            color: white;
            border: none;
            padding: 10px;
            font-weight: bold;
            width: 100%;
            border-radius: 5px;
            margin-top: 10px;
        }
        h2 {
            color: red;
            text-align: center;
        }
        .back-btn {
            background: #333;
            color: white;
            text-align: center;
            display: block;
            padding: 10px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 10px;
        }
        .back-btn:hover {
            background: red;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>STUDENT LOGIN</h2>
    <form action="login_backend.php" method="POST">
        <input type="text" name="name" placeholder="Name" required />
        <input type="text" name="roll_number" placeholder="Roll Number" required />
        <select name="department" required>
            <option value="">Select Department</option>
            <option value="Computer Science">Computer Science</option>
            <option value="ECE">ECE</option>
            <option value="MECH">MECH</option>
        </select>
        <input type="date" name="dob" required />
        <button type="submit">Login</button>
    </form>
    
    <!-- Back Button -->
    <a href="login.php" class="back-btn">⬅ Back</a>
</div>

</body>
</html>
