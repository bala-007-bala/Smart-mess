<?php
$conn = new mysqli("localhost", "root", "", "example"); 
if ($conn->connect_error) die("DB Fail");

// Get students
$result = $conn->query("SELECT * FROM students");

// Get total count
$count_result = $conn->query("SELECT COUNT(*) AS total FROM students");
$count_row = $count_result->fetch_assoc();
$total_students = $count_row['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Students</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        h2 {
            text-align: center;
            margin: 0;
            color: #333;
            flex: 1;
        }
        .back-btn {
            background: #2a5298;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }
        .back-btn:hover {
            background: #1e3c72;
        }
        .count {
            font-size: 16px;
            font-weight: bold;
            color: #2a5298;
            background: #fff;
            padding: 8px 14px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: auto;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            padding: 20px;
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.2);
        }
        .card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #4CAF50;
            margin-bottom: 15px;
        }
        .card h3 {
            margin: 10px 0 5px;
            color: #333;
        }
        .card p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="admin_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
        <h2>🎓 Hostel Students</h2>
        <div class="count">Total Students: <?= $total_students ?></div>
    </div>

    <div class="grid">
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="card">
                <?php if (!empty($row['image'])) { ?>
                    <img src="http://localhost/text/<?= htmlspecialchars($row['image']) ?>" alt="Profile">
                <?php } else { ?>
                    <img src="http://localhost/text/uploads/default.jpg" alt="No Image">
                <?php } ?>
                <h3><?= htmlspecialchars($row['name']) ?></h3>
                <p><b>Roll:</b> <?= htmlspecialchars($row['roll_number']) ?></p>
                <p><b>Dept:</b> <?= htmlspecialchars($row['department']) ?></p>
                <p><b>DOB:</b> <?= htmlspecialchars($row['dob']) ?></p>
            </div>
        <?php } ?>
    </div>
</body>
</html>
