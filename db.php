<?php
$host = "localhost";   // change if different
$user = "root";        // change to your MySQL username
$pass = "";            // change to your MySQL password
$db   = "printpalace";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
