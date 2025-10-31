<?php
require 'dbConnection.php';
session_start();

$message = "";
$msgType = ""; // success or error

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);
    $role = "patient";

    if (!empty($username) && !empty($name) && !empty($email) && !empty($password) && !empty($confirmPassword)) {
        if ($password !== $confirmPassword) {
            $message = "⚠️ Passwords do not match.";
            $msgType = "error";
        } else {
            // Check if username or email exists
            $stmt = $conn->prepare("SELECT user_id FROM users WHERE username=? OR email=?");
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $message = "⚠️ Username or Email already taken.";
                $msgType = "error";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmtInsert = $conn->prepare("INSERT INTO users (name, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
                $stmtInsert->bind_param("sssss", $name, $username, $email, $hashedPassword, $role);
                if ($stmtInsert->execute()) {
                    $message = "✅ Registration successful. <a href='index.php'>Login here</a>";
                    $msgType = "success";
                } else {
                    $message = "❌ Error: " . $stmtInsert->error;
                    $msgType = "error";
                }
                $stmtInsert->close();
            }
            $stmt->close();
        }
    } else {
        $message = "⚠️ Please fill in all fields.";
        $msgType = "error";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #dfe9f3, #ffffff);
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.register-container {
    background: #fff;
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    width: 100%;
    max-width: 400px;
}
h2 {
    text-align: center;
    color: #1E3A8A;
    margin-bottom: 25px;
}
.form-group {
    margin-bottom: 18px;
}
label {
    display: block;
    margin-bottom: 6px;
    color: #333;
    font-weight: bold;
}
input[type="text"], 
input[type="email"], 
input[type="password"] {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    box-sizing: border-box;
}
.btn {
    background: #1a73e8;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 15px;
    transition: 0.3s;
    width: 100%;
}
.btn:hover {
    background: #155bb5;
}
.link {
    text-align: center;
    margin-top: 15px;
}
.link a {
    color: #1E3A8A;
    text-decoration: none;
}
.link a:hover {
    text-decoration: underline;
}
#username-status {
    font-size: 13px;
    font-weight: bold;
}
.success { color: green; }
.error { color: red; }
</style>
<script>
function checkUsername() {
    const username = document.getElementById("username").value.trim();
    const status = document.getElementById("username-status");

    if (username.length === 0) {
        status.textContent = "";
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "check_username.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
        if (xhr.responseText === "available") {
            status.style.color = "green";
            status.textContent = "✅ Username available";
        } else {
            status.style.color = "red";
            status.textContent = "❌ Username already taken";
        }
    };
    xhr.send("username=" + encodeURIComponent(username));
}
</script>
</head>
<body>
<div class="register-container">
    <h2>Create Account</h2>
    <?php if($message) echo "<p class='".($msgType==="success"?"success":"error")."'>$message</p>"; ?>
    <form method="POST" action="register.php">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required onkeyup="checkUsername()">
            <span id="username-status"></span>
        </div>
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn">Register</button>
    </form>
    <div class="link">
        <p>Already have an account? <a href="index.php">Login</a></p>
    </div>
</div>
</body>
</html>
