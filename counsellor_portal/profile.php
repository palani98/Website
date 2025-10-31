<?php
session_start();
require 'dbConnection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'counselor') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$successMessage = "";
$errorMessage = "";

// Fetch current user info
$stmt = $conn->prepare("SELECT username, name, email, password, role FROM users WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found!");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newUsername = trim($_POST['username']);
    $newName     = trim($_POST['name']);
    $newEmail    = trim($_POST['email']);
    $newPassword = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);

    // Update username if changed and unique
    if ($newUsername !== $user['username']) {
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE username=? AND user_id!=?");
        $stmt->bind_param("si", $newUsername, $user_id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errorMessage .= "❌ Username already taken!<br>";
        } else {
            $stmtUpdate = $conn->prepare("UPDATE users SET username=? WHERE user_id=?");
            $stmtUpdate->bind_param("si", $newUsername, $user_id);
            $stmtUpdate->execute();
            $stmtUpdate->close();
            $_SESSION['username'] = $newUsername;
            $user['username'] = $newUsername;
            $successMessage .= "✅ Username updated successfully!<br>";
        }
        $stmt->close();
    }

    // Update full name
    if (!empty($newName) && $newName !== $user['name']) {
        $stmt = $conn->prepare("UPDATE users SET name=? WHERE user_id=?");
        $stmt->bind_param("si", $newName, $user_id);
        $stmt->execute();
        $stmt->close();
        $user['name'] = $newName;
        $successMessage .= "✅ Name updated successfully!<br>";
    }

    // Update email if changed
    if (!empty($newEmail) && $newEmail !== $user['email']) {
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email=? AND user_id!=?");
        $stmt->bind_param("si", $newEmail, $user_id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errorMessage .= "❌ Email already in use!<br>";
        } else {
            $stmtUpdate = $conn->prepare("UPDATE users SET email=? WHERE user_id=?");
            $stmtUpdate->bind_param("si", $newEmail, $user_id);
            $stmtUpdate->execute();
            $stmtUpdate->close();
            $_SESSION['email'] = $newEmail;
            $user['email'] = $newEmail;
            $successMessage .= "✅ Email updated successfully!<br>";
        }
        $stmt->close();
    }

    // Update password
    if (!empty($newPassword)) {
        if ($newPassword === $confirmPassword) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE user_id=?");
            $stmt->bind_param("si", $hashedPassword, $user_id);
            $stmt->execute();
            $stmt->close();
            $successMessage .= "✅ Password updated successfully!<br>";
        } else {
            $errorMessage .= "❌ Passwords do not match!<br>";
        }
    }
}
?>

<!-- Keep all your existing PHP logic for session, fetching user info, and updating profile -->

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CareBridge - Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #e0f7fa, #f3e5f5);
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 25px;
        }

        form label {
            display: block;
            font-weight: bold;
            color: #4a148c;
            margin-bottom: 5px;
        }

        form input[type="text"],
        form input[type="email"],
        form input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #b39ddb;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
            opacity: 0.5;
        }

        form input:enabled {
            opacity: 1;
        }

        button {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            background-color: #66bb6a;
            color: #ffffff;
            font-weight: bold;
            cursor: pointer;
            margin-right: 8px;
            transition: 0.3s;
        }

        button:hover {
            background-color: #388e3c;
        }

        #confirmCancel {
            margin-top: 10px;
        }

        p {
            font-weight: bold;
            margin-bottom: 15px;
        }

        p[style*="color:green"] {
            color: #2e7d32;
        }

        p[style*="color:red"] {
            color: #c62828;
        }

        a {
            color: #7e57c2;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>

<script>
// Enable editing
function enableEdit() {
    if(confirm("Are you sure you want to edit your profile?")) {
        document.querySelectorAll("input").forEach(el => {
            if(el.name !== "role") el.disabled = false;
        });
        document.getElementById("updateBtn").style.display = "none";
        document.getElementById("confirmCancel").style.display = "block";
    }
}

// Cancel editing
function cancelEdit() {
    document.querySelectorAll("input").forEach(el => {
        if(el.name !== "role") el.disabled = true;
    });
    document.getElementById("updateBtn").style.display = "block";
    document.getElementById("confirmCancel").style.display = "none";
    document.getElementById("username-status").textContent = ""; // reset username check
}

// ✅ Real-time username availability check
function checkUsername() {
    const username = document.getElementById("username").value.trim();
    const status = document.getElementById("username-status");

    if(username.length === 0) {
        status.textContent = "";
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "check_username.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
        if(xhr.responseText === "available") {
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
<div class="container">
<h2>My Profile</h2>

<?php
if(!empty($successMessage)) echo "<p style='color:green;'>$successMessage</p>";
if(!empty($errorMessage)) echo "<p style='color:red;'>$errorMessage</p>";
?>

<form method="POST" id="profileForm">
    <label>Username:</label>
    <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" disabled onkeyup="checkUsername()">
    <span id="username-status"></span>

    <label>Full Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" disabled>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>

    <label>Role:</label>
    <input type="text" name="role" value="<?= htmlspecialchars($user['role']) ?>" disabled>

    <label>New Password:</label>
    <input type="password" name="password" placeholder="Enter new password" disabled>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password" placeholder="Confirm new password" disabled>

    <button type="button" id="updateBtn" onclick="enableEdit()">Update Profile</button>

    <div id="confirmCancel" style="display:none;">
        <button type="submit">Confirm</button>
        <button type="button" onclick="cancelEdit()">Cancel</button>
    </div>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
