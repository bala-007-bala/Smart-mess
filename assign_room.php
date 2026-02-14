<?php
$conn = new mysqli("localhost", "root", "", "example");
if ($conn->connect_error) die("DB Fail");

// All Students
$students = $conn->query("SELECT id, name, roll_number FROM students");

// Rooms -> only available ( <2 assigned )
$rooms = $conn->query("
    SELECT r.id, r.room_number, COUNT(a.id) as assigned 
    FROM rooms r 
    LEFT JOIN room_assignments a ON r.id=a.room_id 
    GROUP BY r.id 
    HAVING assigned < 2
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $room_id = $_POST['room_id'];

    // Check student already assigned ah?
    $check = $conn->query("SELECT * FROM room_assignments WHERE student_id='$student_id'");
    if ($check->num_rows > 0) {
        $msg = "❌ Already this student has a room!";
        $msg_class = "error";
    } else {
        $conn->query("INSERT INTO room_assignments (student_id, room_id) VALUES ('$student_id', '$room_id')");
        $msg = "✅ Room Assigned!";
        $msg_class = "success";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Assign Room</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            animation: bgMove 10s infinite alternate;
        }
        @keyframes bgMove {
            0% { background-position: left; }
            100% { background-position: right; }
        }
        .card {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            text-align: center;
            opacity: 0;
            transform: translateY(-30px);
            animation: fadeIn 1s forwards;
        }
        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
            font-weight: 600;
            color: #555;
        }
        select, button {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            box-sizing: border-box;
            transition: 0.3s;
        }
        select:focus, button:focus {
            outline: none;
            border-color: #66a6ff;
            box-shadow: 0 0 5px #66a6ff;
        }
        button {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            transform: scale(1.05);
        }
        .msg {
            font-weight: bold;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .footer a {
            display: inline-block;
            text-decoration: none;
            background: #444;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
        }
        .footer a:hover {
            background: #222;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>🏠 Assign Room</h2>

        <?php if(!empty($msg)) echo "<p class='msg $msg_class'>$msg</p>"; ?>

        <form method="post">
            <label>Student:</label>
            <select name="student_id" required>
                <option value="">-- Choose Student --</option>
                <?php while($s = $students->fetch_assoc()) { ?>
                    <option value="<?= $s['id'] ?>"><?= $s['name'] ?> (<?= $s['roll_number'] ?>)</option>
                <?php } ?>
            </select>

            <label>Room:</label>
            <select name="room_id" required>
                <option value="">-- Choose Room --</option>
                <?php while($r = $rooms->fetch_assoc()) { ?>
                    <option value="<?= $r['id'] ?>">Room <?= $r['room_number'] ?></option>
                <?php } ?>
            </select>

            <button type="submit">✅ Assign</button>
        </form>

        <div class="footer">
            <a href="add_rooms.php">⬅ Back</a>
        </div>
    </div>
</body>
</html>
