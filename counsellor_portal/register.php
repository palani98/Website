<?php
require "dbConnection.php"; // your connection file
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);

    if (empty($name) || empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";
    } else {
        // check if username or email exists
        $check = $conn->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
        $check->bind_param("ss", $username, $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Username or email already exists.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = "counselor";
            $stmt = $conn->prepare("INSERT INTO users (name, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $username, $email, $hashedPassword, $role);

            if ($stmt->execute()) {
                $message = "<span style='color:green;'>Registration successful! <a href='index.php'>Login here</a>.</span>";
            } else {
                $message = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CareBridge Counselor Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #e0f7fa, #f3e5f5);
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .main-container {
            max-width: 450px;
            margin: 40px auto;
            background: #ffffff;
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #4a148c;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #b39ddb;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background-color: #66bb6a;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #388e3c;
        }

        p[style*="color:red"] {
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
        }

        p a {
            color: #7e57c2;
            text-decoration: none;
        }

        p a:hover {
            text-decoration: underline;
        }

        /* Add spacing for bottom link */
        .main-container p:last-child {
            margin-top: 15px;
            text-align: center;
        }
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
<div class="main-container">
    <h2>CareBridge - Counselor Registration</h2>
    <?php if ($message) echo "<p>$message</p>"; ?>

    <form method="post" action="register.php">
        <label>Username:</label>
        <input type="text" name="username" id="username" onkeyup="checkUsername()" required>
        <span id="username-status"></span>

        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="index.php">Login here</a></p>
</div>
</body>
</html>
