<?php
session_start();
include "db_connect.php";

if ($_SESSION['role'] != "Admin") {
    die("Unauthorized access!");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Welcome <?php echo $_SESSION['user']['username']; ?> (Admin)</h2>
    <ul>
        <li><a href="manage_students.php">Manage Students</a></li>
        <li><a href="manage_faculty.php">Manage Faculty</a></li>
    </ul>
</body>
</html>
