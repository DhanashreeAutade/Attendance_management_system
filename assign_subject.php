<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "Admin") {
    die("<h2 style='color:red;text-align:center;margin-top:20%;font-family:Segoe UI;'>Unauthorized access!</h2>");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_id = intval($_POST['subject_id']);
    $faculty_id = intval($_POST['faculty_id']);

    $sql = "UPDATE Subject SET faculty_id = $faculty_id WHERE subject_id = $subject_id";
    if ($conn->query($sql)) {
        $message = "✅ Subject assigned successfully!";
    } else {
        $message = "Error: " . htmlspecialchars($conn->error);
    }
}

$subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;
$subjects = $conn->query("SELECT * FROM Subject ORDER BY name ASC");
$faculty = $conn->query("SELECT * FROM Faculty ORDER BY name ASC");

$current = $subject_id ? $conn->query("SELECT * FROM Subject WHERE subject_id=$subject_id")->fetch_assoc() : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Assign Faculty to Subject</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #74ABE2, #5563DE);
        margin:0; padding:0; color:#333;
    }
    .container {
        background:#fff; margin:60px auto; padding:40px; border-radius:16px;
        width:400px; box-shadow:0 8px 25px rgba(0,0,0,0.2);
    }
    h2 { text-align:center; margin-bottom:20px; }
    select { width:100%; padding:12px; border-radius:8px; border:1px solid #ccc; font-size:15px; margin-bottom:15px; }
    input[type="submit"] {
        width:100%; padding:12px; background-color:#5563DE; color:white; border:none; border-radius:8px;
        cursor:pointer; font-size:16px; transition:0.3s;
    }
    input[type="submit"]:hover { background-color:#3542B0; }
    .back-link { text-align:center; margin-top:15px; }
    .back-link a { text-decoration:none; color:#5563DE; }
    .message { text-align:center; margin-top:15px; color:green; font-weight:bold; }
</style>
</head>
<body>
<div class="container">
    <h2>Assign Faculty to Subject</h2>
    <?php if($message) echo "<div class='message'>".htmlspecialchars($message)."</div>"; ?>
    <form method="POST">
        <label>Subject:</label>
        <select name="subject_id" required>
            <?php while($s = $subjects->fetch_assoc()) { ?>
                <option value="<?php echo $s['subject_id']; ?>" <?php if($current && $current['subject_id']==$s['subject_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($s['name']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Faculty:</label>
        <select name="faculty_id" required>
            <?php while($f = $faculty->fetch_assoc()) { ?>
                <option value="<?php echo $f['faculty_id']; ?>" <?php if($current && $current['faculty_id']==$f['faculty_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($f['name']); ?>
                </option>
            <?php } ?>
        </select>

        <input type="submit" value="Assign">
    </form>
    <div class="back-link">
        <a href="manage_subjects.php">← Back to Manage Subjects</a>
    </div>
</div>
</body>
</html>
