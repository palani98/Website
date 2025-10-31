<?php
session_start();
require 'dbConnection.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];
$successMessage = "";
$errorMessage = "";

// 🔹 Fetch current profile info
$stmt = $conn->prepare("SELECT user_id, username, name, password FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found!");
}

$user_id = $user['user_id'];
$currentUsername = $user['username'];
$currentName = $user['name'];

// 🔹 Handle form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newUsername = trim($_POST['username']);
    $newName = trim($_POST['name']);
    $newPassword = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);

    // ✅ Check username uniqueness if changed
    if ($newUsername !== $currentUsername) {
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE username=? AND user_id != ?");
        $stmt->bind_param("si", $newUsername, $user_id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errorMessage .= "❌ Username already taken!<br>";
        } else {
            $stmt = $conn->prepare("UPDATE users SET username=? WHERE user_id=?");
            $stmt->bind_param("si", $newUsername, $user_id);
            $stmt->execute();
            $_SESSION['username'] = $newUsername; // update session
            $currentUsername = $newUsername;
            $successMessage .= "✅ Username updated successfully!<br>";
        }
        $stmt->close();
    }

    // ✅ Update full name
    if (!empty($newName) && $newName !== $currentName) {
        $stmt = $conn->prepare("UPDATE users SET name=? WHERE user_id=?");
        $stmt->bind_param("si", $newName, $user_id);
        $stmt->execute();
        $stmt->close();
        $currentName = $newName;
        $successMessage .= "✅ Name updated successfully!<br>";
    }

    // ✅ Update password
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
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }
        .container {
            background: #fff;
            padding: 30px 40px;
            margin-top: 60px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            display: block;
            margin: 12px 0 6px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 10px;
            transition: border-color 0.3s;
        }
        input:focus {
            border-color: #007bff;
            outline: none;
        }
        .disabled-fields input {
            opacity: 0.5;
            cursor: not-allowed;
        }
        #username-status {
            font-weight: bold;
            font-size: 13px;
        }
        button {
            padding: 10px 18px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
            transition: background 0.3s;
        }
        button:hover {
            background: #0056b3;
        }
        #confirmCancel {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        p {
            margin: 10px 0;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            color: #555;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            color: #000;
        }
    </style>
    <script>
        function enableEdit() {
            if (confirm("Are you sure you want to edit your profile?")) {
                document.querySelectorAll("input").forEach(el => el.disabled = false);
                document.querySelectorAll("input").forEach(el => el.style.opacity = "1");
                document.getElementById("updateBtn").style.display = "none";
                document.getElementById("confirmCancel").style.display = "flex";
            }
        }

        function cancelEdit() {
            document.querySelectorAll("input").forEach(el => {
                el.disabled = true;
                el.style.opacity = "0.5";
            });
            document.getElementById("updateBtn").style.display = "block";
            document.getElementById("confirmCancel").style.display = "none";
            document.getElementById("username-status").textContent = ""; // reset username check
        }

        // ✅ AJAX Username Availability Check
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
    <div class="container">
        <h2>My Profile</h2>

        <?php
            if (!empty($successMessage)) echo "<p style='color:green;'>$successMessage</p>";
            if (!empty($errorMessage)) echo "<p style='color:red;'>$errorMessage</p>";
        ?>

        <form method="POST" id="profileForm" class="disabled-fields">
            <label>Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($currentUsername); ?>" disabled onkeyup="checkUsername()">
            <span id="username-status"></span>

            <label>Full Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($currentName); ?>" disabled>

            <label>New Password:</label>
            <input type="password" name="password" placeholder="Enter new password" disabled>

            <label>Confirm New Password:</label>
            <input type="password" name="confirm_password" placeholder="Confirm new password" disabled>

            <!-- Update Button -->
            <button type="button" id="updateBtn" onclick="enableEdit()">Update Profile</button>

            <!-- Confirm/Cancel Buttons -->
            <div id="confirmCancel" style="display:none;">
                <button type="submit">Confirm</button>
                <button type="button" onclick="cancelEdit()">Cancel</button>
            </div>
        </form>

        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
