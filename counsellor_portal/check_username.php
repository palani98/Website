<?php
require 'dbConnection.php';
session_start();

if (isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $currentUser = $_SESSION['username'] ?? null; // logged-in username

    if ($currentUser) {
        // Exclude current logged-in user
        $sql = "SELECT user_id FROM users WHERE username=? AND username!=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $currentUser);
    } else {
        // Registration: check all usernames
        $sql = "SELECT user_id FROM users WHERE username=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
    }

    $stmt->execute();
    $stmt->store_result();

    echo ($stmt->num_rows > 0) ? "unavailable" : "available";

    $stmt->close();
}
?>
