<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "Faculty") {
    die("<h2 style='color:red;text-align:center;margin-top:20%;font-family:Segoe UI;'>Unauthorized access!</h2>");
}

$faculty_id = intval($_SESSION['user']['faculty_id']);
$subjects = $conn->query("SELECT * FROM Subject WHERE faculty_id=$faculty_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            background: #fff;
            margin: 60px auto;
            padding: 40px;
            border-radius: 16px;
            width: 80%;
            max-width: 900px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        h2, h3 {
            text-align: center;
            color: #333;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            background: #f9f9f9;
            margin: 10px 0;
            padding: 15px 20px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        a {
            background-color: #5563DE;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.3s;
        }
        a:hover {
            background-color: #3542B0;
        }
        .logout {
            text-align: right;
            margin-bottom: 10px;
        }
        .logout a {
            color: #5563DE;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
        <h2>Welcome <?php echo htmlspecialchars($_SESSION['user']['name']); ?> (Faculty)</h2>
        <h3>Your Subjects</h3>
        <ul>
            <?php while($row = $subjects->fetch_assoc()) { ?>
                <li>
                    <span><?php echo htmlspecialchars($row['name']); ?></span>
                    <a href="mark_attendance.php?subject_id=<?php echo $row['subject_id']; ?>">Mark Attendance</a>
                </li>
            <?php } ?>
        </ul>
    </div>
</body>
</html>
