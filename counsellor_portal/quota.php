<?php
session_start();
require 'dbConnection.php';

// Check if counselor is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'counselor') {
    header("Location: index.php");
    exit();
}

$counselor_id = $_SESSION['user_id'];
$interval = '1 WEEK'; // default filter
$label = 'Past Week';

// Handle filter selection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filter = $_POST['filter'] ?? 'week';
    switch ($filter) {
        case 'month':
            $interval = '1 MONTH';
            $label = 'Past Month';
            break;
        case 'year':
            $interval = '1 YEAR';
            $label = 'Past Year';
            break;
        default:
            $interval = '1 WEEK';
            $label = 'Past Week';
    }
}

// Query to count sessions attended by counselor within selected timeframe
$stmt = $conn->prepare("
    SELECT COUNT(*) 
    FROM counselor_attendance
    WHERE counselor_id = ? 
      AND joined_at >= (NOW() - INTERVAL $interval)
");
$stmt->bind_param("i", $counselor_id);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CareBridge - Counselor Quota</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(to right, #e0f7fa, #f3e5f5);
        margin: 0;
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 100vh;
        box-sizing: border-box;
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

    form {
        margin-bottom: 25px;
        text-align: center;
    }

    select {
        padding: 10px;
        font-size: 14px;
        border-radius: 8px;
        border: 1px solid #b39ddb;
    }

    .quota {
        font-size: 26px;
        font-weight: bold;
        color: #388e3c;
    }

    p {
        text-align: center;
        font-weight: bold;
        font-size: 16px;
        margin-bottom: 20px;
    }

    a {
        display: block;
        text-align: center;
        color: #7e57c2;
        text-decoration: none;
        font-weight: bold;
        margin-top: 15px;
    }

    a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
<div class="container">
    <h2>My Quota</h2>

    <form method="POST">
        <label for="filter">Select timeframe:</label><br>
        <select name="filter" id="filter" onchange="this.form.submit()">
            <option value="week" <?= ($interval == '1 WEEK') ? 'selected' : '' ?>>Past Week</option>
            <option value="month" <?= ($interval == '1 MONTH') ? 'selected' : '' ?>>Past Month</option>
            <option value="year" <?= ($interval == '1 YEAR') ? 'selected' : '' ?>>Past Year</option>
        </select>
    </form>

    <p>Number of sessions attended in <strong><?= $label ?></strong>: <span class="quota"><?= $count ?></span></p>

    <a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
