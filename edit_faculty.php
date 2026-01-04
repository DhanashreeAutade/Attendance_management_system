<?php
include "db_connect.php";

if (!isset($_GET['id'])) {
    header("Location: manage_faculty.php");
    exit;
}

$id = intval($_GET['id']);
$faculty = $conn->query("SELECT * FROM Faculty WHERE faculty_id=$id")->fetch_assoc();

if (!$faculty) {
    die("<h2 style='color:red;text-align:center;'>Faculty not found!</h2>");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']); // Consider hashing

    $sql = "UPDATE Faculty SET name='$name', email='$email', password='$password' WHERE faculty_id=$id";
    if ($conn->query($sql)) {
        header("Location: manage_faculty.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Faculty</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #74ABE2, #5563DE);
    margin:0; padding:0; color:#333;
}
.container {
    background:#fff; margin:60px auto; padding:40px; border-radius:16px; width:400px;
    box-shadow:0 8px 25px rgba(0,0,0,0.2);
}
h2 { text-align:center; margin-bottom:20px; }
input[type="text"], input[type="email"], input[type="password"] {
    width:100%; padding:12px; margin:8px 0; border-radius:8px; border:1px solid #ccc; font-size:15px;
}
input[type="submit"] {
    width:100%; padding:12px; background-color:#5563DE; color:white; border:none; border-radius:8px;
    cursor:pointer; font-size:16px; margin-top:10px;
}
input[type="submit"]:hover { background-color:#3542B0; }
.back-link { text-align:center; margin-top:15px; }
.back-link a { text-decoration:none; color:#5563DE; }
.error { color:red; text-align:center; margin-bottom:10px; }
</style>
</head>
<body>
<div class="container">
<h2>Edit Faculty</h2>
<?php if($error) echo "<div class='error'>".htmlspecialchars($error)."</div>"; ?>
<form method="POST">
    <input type="text" name="name" value="<?php echo htmlspecialchars($faculty['name']); ?>" required>
    <input type="email" name="email" value="<?php echo htmlspecialchars($faculty['email']); ?>" required>
    <input type="password" name="password" value="<?php echo htmlspecialchars($faculty['password']); ?>" required>
    <input type="submit" value="Update">
</form>
<div class="back-link">
    <a href="manage_faculty.php">← Back to Manage Faculty</a>
</div>
</div>
</body>
</html>
