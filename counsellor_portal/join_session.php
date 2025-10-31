<?php
session_start();
require 'dbConnection.php';

// Check if counselor is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'counselor') {
    header("Location: index.php");
    exit();
}

$counselor_id = $_SESSION['user_id'];

// Fetch sessions created within the past 1 hour
$query = "
    SELECT s.id, s.session_link, u.username AS patient_name, s.created_at
    FROM sessions s
    JOIN users u ON s.user_id = u.user_id
    WHERE s.created_at >= (NOW() - INTERVAL 1 HOUR)
    ORDER BY s.created_at DESC
";

$result = $conn->query($query);
$sessions = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Handle Join action
if (isset($_GET['join'])) {
    $session_id = (int)$_GET['join'];

    // Check if already joined
    $check = $conn->prepare("SELECT id FROM counselor_attendance WHERE counselor_id=? AND session_type='instant' AND session_id=?");
    $check->bind_param("ii", $counselor_id, $session_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        $insert = $conn->prepare("INSERT INTO counselor_attendance (counselor_id, session_type, session_id) VALUES (?, 'instant', ?)");
        $insert->bind_param("ii", $counselor_id, $session_id);
        $insert->execute();
        $insert->close();
    }
    $check->close();

    // Redirect to the Jitsi session link
    $stmt = $conn->prepare("SELECT session_link FROM sessions WHERE id=?");
    $stmt->bind_param("i", $session_id);
    $stmt->execute();
    $stmt->bind_result($link);
    $stmt->fetch();
    $stmt->close();

    header("Location: " . $link);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join Session</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #e0f7fa, #f3e5f5);
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            background: #ffffff;
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 25px;
        }

        ul {
            list-style-type: none;
            padding-left: 0;
        }

        li {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f3e5f5;
            border-radius: 10px;
        }

        li strong {
            color: #4a148c;
        }

        a {
            display: inline-block;
            margin-top: 8px;
            padding: 8px 12px;
            background-color: #66bb6a;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }

        a:hover {
            background-color: #388e3c;
        }

        a.back {
            display: inline-block;
            margin-top: 20px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        a.back:hover {
            text-decoration: underline;
        }

        hr {
            border: 0;
            border-top: 1px solid #b39ddb;
            margin: 15px 0;
        }

        p {
            color: #4a148c;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Available Instant Sessions (Past 1 Hour)</h2>

        <?php if (count($sessions) > 0): ?>
            <ul>
                <?php foreach ($sessions as $session): ?>
                    <li>
                        <strong>Patient:</strong> <?= htmlspecialchars($session['patient_name']) ?><br>
                        <strong>Created at:</strong> <?= date("d-m-Y H:i", strtotime($session['created_at'])) ?><br>
                        <a href="?join=<?= $session['id'] ?>">Join Session</a>
                    </li>
                    <hr>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No recent sessions available.</p>
        <?php endif; ?>

        <a class="back" href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>

