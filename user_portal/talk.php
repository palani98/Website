<?php
session_start();
require 'dbConnection.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Get current user
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT user_id FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($user_id);
$stmt->fetch();
$stmt->close();

// Generate a unique Jitsi room name
$uniqueCode = bin2hex(random_bytes(8)); // 16-char random hex
$sessionLink = "https://meet.jit.si/" . $uniqueCode;

// Save to DB (user_id, username, session_link)
$stmt = $conn->prepare("INSERT INTO sessions (user_id, session_link) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $sessionLink);
$stmt->execute();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Talk with Counselor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 80px auto;
            background: #fff;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #1e3a8a; /* dark blue */
        }

        p {
            font-size: 16px;
            margin-bottom: 20px;
            color: #374151; /* gray */
        }

        a {
            display: inline-block;
            margin-top: 10px;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s ease;
        }

        a[href*="jitsi"] {
            background-color: #2563eb; /* blue */
            color: white;
        }

        a[href*="jitsi"]:hover {
            background-color: #1e40af; /* darker blue */
        }

        a[href="dashboard.php"] {
            margin-top: 20px;
            background-color: #6b7280; /* gray */
            color: white;
        }

        a[href="dashboard.php"]:hover {
            background-color: #4b5563; /* darker gray */
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Your Counseling Session</h2>
        <p>Here's your unique session link (click to join):</p>
        <a href="<?php echo $sessionLink; ?>" target="_blank"><?php echo $sessionLink; ?></a>
        <br><br>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
