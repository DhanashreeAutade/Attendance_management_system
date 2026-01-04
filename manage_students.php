<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "Admin") {
    die("<h2 style='color:red;text-align:center;margin-top:20%;font-family:Segoe UI;'>Unauthorized access!</h2>");
}

$students = $conn->query("SELECT * FROM Student ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            margin: 0; padding: 0; color: #333;
        }
        .container {
            background: #fff;
            margin: 60px auto;
            padding: 40px;
            border-radius: 16px;
            width: 85%;
            max-width: 950px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        h2 { text-align: center; color: #333; }
        a.button {
            display: inline-block;
            background-color: #5563DE;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 20px;
            transition: background 0.3s;
        }
        a.button:hover { background-color: #3542B0; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th { background-color: #5563DE; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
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
        <a href="admin_dashboard.php">← Back to Dashboard</a> |
        <a href="logout.php">Logout</a>
    </div>
    <h2>Manage Students</h2>
    <a href="add_student.php" class="button">+ Add Student</a>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Class</th><th>Actions</th></tr>
        <?php while ($row = $students->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['class']); ?></td>
                <td>
                    <a href="edit_student.php?id=<?php echo $row['student_id']; ?>">Edit</a> |
                    <a href="delete_student.php?id=<?php echo $row['student_id']; ?>" onclick="return confirm('Delete student?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
