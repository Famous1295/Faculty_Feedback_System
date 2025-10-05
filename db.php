<?php
// db.php
// Database connection - include this file where needed
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "faculty_feedback_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
