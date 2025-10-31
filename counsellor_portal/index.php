<?php
session_start();
require "dbConnection.php"; // database connection

// If already logged in, redirect to dashboard
if (isset($_SESSION["user_id"]) && $_SESSION["role"] === "counselor") {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (!empty($username) && !empty($password)) {
        // Include email in SELECT
        $sql = "SELECT user_id, username, name, email, password, role 
                FROM users 
                WHERE username = ? AND role = 'counselor'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($user_id, $db_username, $full_name, $db_email, $hashed_password, $role);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                // Store session variables (including email)
                $_SESSION["user_id"] = $user_id;
                $_SESSION["username"] = $db_username;
                $_SESSION["name"] = $full_name;
                $_SESSION["email"] = $db_email;
                $_SESSION["role"] = $role;

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "No counselor found with that username.";
        }
        $stmt->close();
    } else {
        $error = "Please enter username and password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CareBridge - Counselor Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #e0f7fa, #f3e5f5);
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .main-container {
            max-width: 400px;
            margin: 40px auto; /* center horizontally with top/bottom margin */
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

        p.error {
            text-align: center;
            font-weight: bold;
            color: red;
            margin-bottom: 15px;
        }

        p a {
            color: #7e57c2;
            text-decoration: none;
        }

        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <h2>CareBridge - Counselor Login</h2>

        <?php if (!empty($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="post" action="index.php">
            <label>Username:</label>
            <input type="text" name="username" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <p>Don’t have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>
