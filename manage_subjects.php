<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "Admin") {
    die("<h2 style='color:red;text-align:center;margin-top:20%;font-family:Segoe UI;'>Unauthorized access!</h2>");
}

$subjects = $conn->query("
    SELECT s.subject_id, s.name, s.faculty_id, f.name AS faculty_name
    FROM Subject s
    LEFT JOIN Faculty f ON s.faculty_id=f.faculty_id
    ORDER BY s.subject_id ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Subjects</title>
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
    <h2>Manage Subjects</h2>
    <a href="assign_subject.php" class="button">Assign / Change Faculty</a>
    <table>
        <tr><th>ID</th><th>Subject</th><th>Assigned Faculty</th><th>Action</th></tr>
        <?php while ($r = $subjects->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($r['subject_id']); ?></td>
                <td><?php echo htmlspecialchars($r['name']); ?></td>
                <td><?php echo htmlspecialchars($r['faculty_name'] ?: 'Unassigned'); ?></td>
                <td>
                    <a href="assign_subject.php?subject_id=<?php echo $r['subject_id']; ?>">Assign/Change</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
