<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mental Health Resources</title>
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
            max-width: 600px;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        ul li {
            margin: 12px 0;
        }
        ul li a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            transition: color 0.3s;
        }
        ul li a:hover {
            color: #0056b3;
        }
        a.back-link {
            display: inline-block;
            margin-top: 25px;
            color: #555;
            text-decoration: none;
            font-weight: bold;
        }
        a.back-link:hover {
            color: #000;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Mental Health Resources</h2>
        <ul>
            <li><a href="https://www.who.int/mental_health/en/" target="_blank">WHO Mental Health Resources</a></li>
            <li><a href="https://www.nimh.nih.gov/health/topics" target="_blank">NIMH – Mental Health Topics</a></li>
            <li><a href="https://www.verywellmind.com/" target="_blank">VeryWell Mind – Articles on Wellness</a></li>
        </ul>

        <a href="dashboard.php" class="back-link">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
