<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "Student") {
    die("<h2 style='color:red;text-align:center;margin-top:20%;font-family:Segoe UI;'>Unauthorized access!</h2>");
}

$student_id = intval($_SESSION['user']['student_id']);
$sql = "SELECT sub.name, COUNT(*) AS total_classes,
        SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) AS presents
        FROM Attendance a
        JOIN Subject sub ON a.subject_id=sub.subject_id
        WHERE a.student_id=$student_id
        GROUP BY sub.subject_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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
            width: 85%;
            max-width: 950px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        h2, h3 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #5563DE;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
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
        <h2>Welcome <?php echo htmlspecialchars($_SESSION['user']['name']); ?> (Student)</h2>
        <h3>Your Attendance Report</h3>
        <table>
            <tr><th>Subject</th><th>Total</th><th>Present</th><th>Percentage</th></tr>
            <?php while($row = $result->fetch_assoc()) {
                $percent = ($row['total_classes'] > 0)
                    ? ($row['presents'] / $row['total_classes']) * 100
                    : 0;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo $row['total_classes']; ?></td>
                    <td><?php echo $row['presents']; ?></td>
                    <td><?php echo round($percent, 2); ?>%</td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
