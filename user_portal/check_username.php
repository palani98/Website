<?php
require 'dbConnection.php';
session_start();

if (isset($_POST['username'])) {
    $username = trim($_POST['username']);

    // Determine if someone is logged in (profile.php)
    $currentUser = $_SESSION['username'] ?? null;

    if ($currentUser) {
        // Exclude current logged-in username
        $sql = "SELECT user_id FROM users WHERE username=? AND username != ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $currentUser);
    } else {
        // Check all users (register.php)
        $sql = "SELECT user_id FROM users WHERE username=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
    }

    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "unavailable";
    } else {
        echo "available";
    }

    $stmt->close();
}
?>
