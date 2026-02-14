<?php
$conn = new mysqli("localhost", "root", "", "example");
if ($conn->connect_error) die("DB Fail");

$search_room = isset($_GET['room']) ? trim($_GET['room']) : "";

// Base SQL
$sql = "
SELECT r.room_number, s.name, s.roll_number
FROM room_assignments ra
JOIN rooms r ON ra.room_id = r.id
JOIN students s ON ra.student_id = s.id
";

// If searching, filter by room number
if ($search_room !== "") {
    $sql .= " WHERE r.room_number = '" . $conn->real_escape_string($search_room) . "'";
}

$sql .= " ORDER BY r.room_number";
$result = $conn->query($sql);

$rooms = [];
while ($row = $result->fetch_assoc()) {
    $rooms[$row['room_number']][] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Roommates</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 90%;
            max-width: 1200px;
            margin-bottom: 20px;
        }
        h2 {
            color: #fff;
            font-size: 32px;
            margin: 0;
            letter-spacing: 2px;
            animation: fadeIn 1.2s ease;
        }
        .search-box {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 6px 12px;
        }
        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            color: #fff;
            font-size: 14px;
            padding: 6px;
            width: 140px;
        }
        .search-box button {
            background: none;
            border: none;
            color: #00f7ff;
            font-size: 18px;
            cursor: pointer;
            margin-left: 5px;
            transition: 0.3s;
        }
        .search-box button:hover {
            color: #fff;
            transform: scale(1.2);
        }
        .room-card {
            backdrop-filter: blur(12px);
            background: rgba(255,255,255,0.08);
            border-radius: 15px;
            padding: 20px;
            margin: 15px;
            width: 350px;
            color: #fff;
            box-shadow: 0 8px 25px rgba(0,0,0,0.4);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: slideUp 0.8s ease;
        }
        .room-card:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 12px 35px rgba(0, 255, 200, 0.3);
        }
        .room-card h3 {
            margin: 0 0 15px;
            font-size: 22px;
            color: #00f7ff;
            text-shadow: 0 0 10px #00f7ff;
        }
        .student {
            background: rgba(255,255,255,0.1);
            border-left: 4px solid #00f7ff;
            padding: 10px;
            border-radius: 8px;
            margin: 8px 0;
            font-size: 16px;
            transition: 0.3s;
        }
        .student:hover {
            background: rgba(0,247,255,0.2);
            transform: scale(1.02);
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            max-width: 1200px;
        }
        .no-record {
            color: #ff8080;
            font-size: 18px;
            margin-top: 30px;
            font-weight: bold;
        }
        .back-btn {
            margin-top: 30px;
            text-decoration: none;
            background: linear-gradient(135deg, #00f7ff, #0072ff);
            color: #fff;
            padding: 12px 25px;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: bold;
            box-shadow: 0 5px 20px rgba(0, 247, 255, 0.3);
        }
        .back-btn:hover {
            background: linear-gradient(135deg, #0072ff, #00f7ff);
            transform: scale(1.08);
            box-shadow: 0 8px 30px rgba(0, 247, 255, 0.5);
        }
        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }
        @keyframes slideUp {
            from {transform: translateY(30px); opacity:0;}
            to {transform: translateY(0); opacity:1;}
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <h2>🏠 Roommates</h2>
        <form method="GET" class="search-box">
            <input type="number" name="room" placeholder="Enter Room No..." 
                   value="<?= htmlspecialchars($search_room) ?>" min="0">
            <button type="submit">🔍</button>
        </form>
    </div>

    <div class="container">
        <?php if (!empty($rooms)) { ?>
            <?php foreach ($rooms as $room => $students) { ?>
                <div class="room-card">
                    <h3>Room <?= $room ?></h3>
                    <?php foreach ($students as $stu) { ?>
                        <div class="student">👤 <?= $stu['name'] ?> (<?= $stu['roll_number'] ?>)</div>
                    <?php } ?>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="no-record">❌ No record for this room</div>
        <?php } ?>
    </div>

    <a href="add_rooms.php" class="back-btn">⬅ Back</a>
</body>
</html>
