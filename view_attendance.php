<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['role'])) {
    die("<h2 style='color:red;text-align:center;margin-top:20%;'>Unauthorized access!</h2>");
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user'][$role == 'Faculty' ? 'faculty_id' : ($role=='Student'?'student_id':'user_id')];

$filter_student_id = $filter_subject_id = 0;

// Handle Admin / Faculty filtering
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $filter_student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
    $filter_subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : 0;
}

// Fetch lists for filters
$students = $conn->query("SELECT * FROM Student ORDER BY name ASC");
$subjects = ($role == 'Faculty')
    ? $conn->query("SELECT * FROM Subject WHERE faculty_id=$user_id ORDER BY name ASC")
    : $conn->query("SELECT * FROM Subject ORDER BY name ASC");

// Build attendance query
$query = "SELECT a.date, s.name AS subject_name, st.name AS student_name, a.status
          FROM Attendance a
          JOIN Subject s ON a.subject_id=s.subject_id
          JOIN Student st ON a.student_id=st.student_id
          WHERE 1";

if ($role == 'Student') {
    $query .= " AND a.student_id=$user_id";
} else {
    if ($filter_student_id) $query .= " AND a.student_id=$filter_student_id";
    if ($filter_subject_id) $query .= " AND a.subject_id=$filter_subject_id";
}

$query .= " ORDER BY a.date DESC";

$attendance = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Attendance</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #74ABE2, #5563DE);
    margin:0; padding:0; color:#333;
}
.container {
    background:#fff; margin:60px auto; padding:40px; border-radius:16px; width:90%; max-width:1000px;
    box-shadow:0 8px 25px rgba(0,0,0,0.2);
}
h2 { text-align:center; margin-bottom:20px; }
form { margin-bottom:20px; text-align:center; }
select {
    padding:10px; border-radius:8px; border:1px solid #ccc; font-size:15px; margin:0 5px;
}
input[type="submit"] {
    padding:10px 18px; border:none; border-radius:8px; background-color:#5563DE; color:white; cursor:pointer;
    font-size:15px; transition:0.3s;
}
input[type="submit"]:hover { background-color:#3542B0; }
table {
    width:100%; border-collapse:collapse; margin-top:10px;
}
th, td { padding:12px; border:1px solid #ccc; text-align:center; }
th { background-color:#5563DE; color:white; }
tr:nth-child(even) { background-color:#f9f9f9; }
.back-link { text-align:right; margin-bottom:10px; }
.back-link a { color:#5563DE; font-weight:bold; text-decoration:none; }
</style>
</head>
<body>
<div class="container">
    <div class="back-link">
        <?php if($role=='Admin') echo '<a href="admin_dashboard.php">← Back to Dashboard</a>'; ?>
        <?php if($role=='Faculty') echo '<a href="faculty_dashboard.php">← Back to Dashboard</a>'; ?>
        <?php if($role=='Student') echo '<a href="student_dashboard.php">← Back to Dashboard</a>'; ?>
    </div>
    <h2>View Attendance</h2>

    <?php if($role != 'Student'): ?>
    <form method="POST">
        <?php if($role == 'Admin'): ?>
        <select name="student_id">
            <option value="0">All Students</option>
            <?php while($s = $students->fetch_assoc()): ?>
                <option value="<?php echo $s['student_id']; ?>" <?php if($filter_student_id==$s['student_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($s['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <?php endif; ?>

        <select name="subject_id">
            <option value="0">All Subjects</option>
            <?php while($sub = $subjects->fetch_assoc()): ?>
                <option value="<?php echo $sub['subject_id']; ?>" <?php if($filter_subject_id==$sub['subject_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($sub['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="submit" value="Filter">
    </form>
    <?php endif; ?>

    <table>
        <tr>
            <th>Date</th>
            <th>Subject</th>
            <?php if($role != 'Student'): ?>
                <th>Student</th>
            <?php endif; ?>
            <th>Status</th>
        </tr>
        <?php while($row = $attendance->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['date']); ?></td>
            <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
            <?php if($role != 'Student'): ?>
                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
            <?php endif; ?>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
