<?php
include "db_connect.php";

if (!isset($_GET['id'])) {
    header("Location: manage_students.php");
    exit;
}

$id = intval($_GET['id']);
$conn->query("DELETE FROM Student WHERE student_id=$id");
header("Location: manage_students.php");
exit;
