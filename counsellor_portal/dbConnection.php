<?php
$host = "localhost";
$port = 4306;  // your custom MySQL port
$user = "root";
$pass = "";    // or your MySQL root password
$db   = "mental health";

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
