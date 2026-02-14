<?php
session_start();
if (!isset($_SESSION['admin'])) {
    $_SESSION['admin'] = "admin"; 
}

$conn = new mysqli("localhost", "root", "", "example");
if ($conn->connect_error) {
    die("DB Connection Failed");
}

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $roll = trim($_POST['roll_number']);
    $dept = trim($_POST['department']);
    $dob = $_POST['dob'];

    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $profile_image = "uploads/default.png";
    if (!empty($_FILES['profile_image']['name'])) {
        $img_name = time() . "_" . basename($_FILES['profile_image']['name']);
        $target = $upload_dir . $img_name;
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
            $profile_image = $target;
        }
    }

    $stmt = $conn->prepare("INSERT INTO students (name, roll_number, department, dob, image) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $name, $roll, $dept, $dob, $profile_image);

    if ($stmt->execute()) {
        $msg = "✅ Student Added Successfully!";
    } else {
        $msg = "❌ Error: " . $conn->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #dbe6f6, #c5796d);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .container {
            width: 470px;
            padding: 40px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            color: #333;
            animation: fadeIn 0.8s ease;
            position: relative;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 700;
            font-size: 24px;
            color: #2a5298;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        input, select {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
            background: #fafafa;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }
        input:focus, select:focus {
            border-color: #2a5298;
            box-shadow: 0 0 6px rgba(42,82,152,0.3);
            background: #fff;
        }
        input::placeholder { color: #888; }
        select { color: #333; }
        label { font-weight: 500; font-size: 14px; color: #444; }
        button {
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            background: #2a5298;
            color: white;
            transition: all 0.3s ease;
        }
        button:hover {
            background: #1e3c72;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(0,0,0,0.2);
        }
        .msg {
            text-align:center;
            margin-bottom:15px;
            font-weight: bold;
            font-size: 15px;
        }
        .success { color: green; }
        .error { color: red; }

        /* 🔙 Back button */
        .back-btn {
            position: absolute;
            top: 15px;
            left: 15px;
            text-decoration: none;
            padding: 10px 15px;
            background: #f44336;
            color: white;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }
        .back-btn:hover {
            background: #d32f2f;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- Back button -->
        <a href="admin_dashboard.php" class="back-btn">⬅ Back</a>

        <h2>➕ Add Student</h2>
        <?php if(!empty($msg)): ?>
            <p class="msg <?= strpos($msg, '✅') !== false ? 'success' : 'error' ?>">
                <?= $msg ?>
            </p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="roll_number" placeholder="Roll Number" required>
            
            <select name="department" required>
                <option value="">Select Department</option>
                <option value="Computer Science">Computer Science</option>
                <option value="ECE">ECE</option>
                <option value="MECH">MECH</option>
            </select>
            
            <label>Date of Birth:</label>
            <input type="date" name="dob" required>
            
            <label>Profile Image:</label>
            <input type="file" name="profile_image">
            
            <button type="submit">✅ Add Student</button>
        </form>
    </div>
</body>
</html>
