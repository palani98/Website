<?php
session_start();
require 'dbConnection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $notes = $_POST['notes'];

    // Combine date & time into a single DateTime object
    $appointment_datetime = strtotime("$date $time");
    $current_datetime = time();

    // ✅ Validation: prevent past date/time
    if ($appointment_datetime < $current_datetime) {
        $message = "<p class='error'>⚠ You cannot schedule an appointment in the past!</p>";
    } else {
        // Generate unique meeting link (Jitsi or similar)
        $room_id = uniqid("room_");
        $meeting_link = "https://meet.jit.si/" . $room_id;

        $stmt = $conn->prepare("INSERT INTO appointments (user_id, date, time, notes, session_link, created_at) 
                                VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("issss", $user_id, $date, $time, $notes, $meeting_link);

        if ($stmt->execute()) {
            $message = "<p class='success'>✅ Appointment booked for <b>$date</b> at <b>$time</b>.<br>
                        Meeting link: <a href='$meeting_link' target='_blank'>$meeting_link</a></p>";
        } else {
            $message = "<p class='error'>❌ Error booking appointment. Please try again.</p>";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
            width: 420px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #2c3e50;
            display: block;
            margin-top: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        textarea {
            resize: none;
            height: 80px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #2980b9;
        }

        .success {
            background: #e6ffed;
            color: #2e7d32;
            padding: 10px;
            border-left: 5px solid #2e7d32;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .error {
            background: #ffe6e6;
            color: #c62828;
            padding: 10px;
            border-left: 5px solid #c62828;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-align: center;
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Book an Appointment</h2>

        <?php if (!empty($message)) echo $message; ?>

        <form method="POST">
            <label>Date:</label>
            <input type="date" name="date" required>

            <label>Time:</label>
            <input type="time" name="time" required>

            <label>Notes:</label>
            <textarea name="notes"></textarea>

            <button type="submit">📅 Book Appointment</button>
        </form>

        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
