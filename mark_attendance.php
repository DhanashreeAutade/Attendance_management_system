<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "Faculty") {
    die("<h2 style='color:red;text-align:center;margin-top:20%;font-family:Segoe UI;'>Unauthorized access!</h2>");
}

if (!isset($_GET['subject_id'])) {
    die("<h3 style='color:red;text-align:center;margin-top:20%;font-family:Segoe UI;'>Invalid subject ID!</h3>");
}

$subject_id = intval($_GET['subject_id']);
$students = $conn->query("SELECT * FROM Student ORDER BY name ASC");

$message = "";

if (isset($_POST['submit'])) {
    $date = date("Y-m-d");
    foreach ($_POST['status'] as $student_id => $status) {
        $student_id = intval($student_id);
        $status = $conn->real_escape_string($status);

        $sql = "INSERT INTO Attendance (student_id, subject_id, date, status) 
                VALUES ($student_id, $subject_id, '$date', '$status')
                ON DUPLICATE KEY UPDATE status='$status'";
        $conn->query($sql);
    }
    $message = "✅ Attendance saved successfully for $date!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>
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
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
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
        select {
            padding: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        input[type="submit"] {
            margin-top: 25px;
            width: 100%;
            padding: 12px;
            background-color: #5563DE;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        input[type="submit"]:hover {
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
        .message {
            margin-top: 15px;
            text-align: center;
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logout">
            <a href="faculty_dashboard.php">← Back to Dashboard</a> | 
            <a href="logout.php">Logout</a>
        </div>
        <h2>Mark Attendance for Subject ID: <?php echo htmlspecialchars($subject_id); ?></h2>

        <form method="POST" action="">
            <table>
                <tr><th>Student</th><th>Status</th></tr>
                <?php while ($s = $students->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($s['name']); ?></td>
                        <td>
                            <select name="status[<?php echo $s['student_id']; ?>]">
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                            </select>
                        </td>
                    </tr>
                <?php } ?>
            </table>
            <input type="submit" name="submit" value="Save Attendance">
        </form>

        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
