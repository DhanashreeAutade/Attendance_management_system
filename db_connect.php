<?php
$servername = "localhost";
$username = "root";       // default username for XAMPP
$password = "";           // default password for XAMPP (leave empty)
$dbname = "student_attendance_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Graceful error message
    die("<h3 style='color:red; text-align:center; margin-top:20%; font-family:Segoe UI;'>Database Connection Failed: " 
        . htmlspecialchars($conn->connect_error) . "</h3>");
}
?>
