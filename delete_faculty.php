<?php
include "db_connect.php";

if (!isset($_GET['id'])) {
    header("Location: manage_faculty.php");
    exit;
}

$id = intval($_GET['id']);
$conn->query("DELETE FROM Faculty WHERE faculty_id=$id");
header("Location: manage_faculty.php");
exit;
