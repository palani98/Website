<?php
session_start();
require 'dbConnection.php';

// Check if counselor is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'counselor') {
    header("Location: index.php");
    exit();
}

$counselor_id = $_SESSION['user_id'];

// Handle Join action
if (isset($_GET['join'])) {
    $appointment_id = (int)$_GET['join'];

    // Check if already joined
    $check = $conn->prepare("SELECT id FROM counselor_attendance WHERE counselor_id=? AND session_type='scheduled' AND session_id=?");
    $check->bind_param("ii", $counselor_id, $appointment_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        $insert = $conn->prepare("INSERT INTO counselor_attendance (counselor_id, session_type, session_id) VALUES (?, 'scheduled', ?)");
        $insert->bind_param("ii", $counselor_id, $appointment_id);
        $insert->execute();
        $insert->close();
    }
    $check->close();

    // Redirect to the Jitsi session link
    $stmt = $conn->prepare("SELECT session_link FROM appointments WHERE id=?");
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $stmt->bind_result($link);
    $stmt->fetch();
    $stmt->close();

    header("Location: " . $link);
    exit();
}

// Handle filter by date
$date_filter = $_POST['date'] ?? date('Y-m-d');

$query = "
    SELECT a.id, a.date, a.time, a.notes, a.session_link, u.username AS patient_name
    FROM appointments a
    JOIN users u ON a.user_id = u.user_id
    WHERE a.date = ?
    ORDER BY a.time ASC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $date_filter);
$stmt->execute();
$result = $stmt->get_result();
$appointments = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upcoming Sessions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #e0f7fa, #f3e5f5);
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .container {
            max-width: 800px;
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

        form {
            margin-bottom: 25px;
            text-align: center;
        }

        label {
            font-weight: bold;
            color: #4a148c;
            margin-right: 10px;
        }

        input[type="date"] {
            padding: 8px;
            border: 1px solid #b39ddb;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            background-color: #66bb6a;
            color: #ffffff;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #388e3c;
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
        <h2>Scheduled Sessions</h2>

        <form method="POST">
            <label>Select date:</label>
            <input type="date" name="date" value="<?= htmlspecialchars($date_filter) ?>">
            <button type="submit">Filter</button>
        </form>

        <?php if (count($appointments) > 0): ?>
            <ul>
                <?php foreach ($appointments as $appointment): ?>
                    <li>
                        <strong>Patient:</strong> <?= htmlspecialchars($appointment['patient_name']) ?><br>
                        <strong>Date:</strong> <?= date("d-m-Y", strtotime($appointment['date'])) ?><br>
                        <strong>Time:</strong> <?= htmlspecialchars($appointment['time']) ?><br>
                        <strong>Notes:</strong> <?= htmlspecialchars($appointment['notes']) ?><br>
                        <a href="?join=<?= $appointment['id'] ?>">Join Session</a>
                    </li>
                    <hr>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No scheduled sessions for this date.</p>
        <?php endif; ?>

        <a class="back" href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
