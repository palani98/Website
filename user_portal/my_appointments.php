<?php
session_start();
require 'dbConnection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, date, time, notes, session_link, created_at FROM appointments WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Appointments</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8; /* light gray background */
        margin: 0;
        padding: 20px;
        color: #333;
    }

    h2 {
        text-align: center;
        color: #1e3a8a; /* dark blue */
        margin-bottom: 20px;
    }

    table {
        width: 90%;
        margin: 0 auto;
        border-collapse: collapse;
        background: #fff;
        box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    th {
        background-color: #1e3a8a; /* dark blue header */
        color: white;
        padding: 12px;
        text-align: left;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9; /* subtle gray striping */
    }

    tr:hover {
        background-color: #e3f2fd; /* light blue hover */
    }

    a {
        color: #2563eb; /* blue link */
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }

    .back-link {
        display: block;
        width: fit-content;
        margin: 20px auto;
        color: #1e3a8a;
        font-weight: bold;
        text-decoration: none;
        padding: 8px 14px;
        background: #f1f5f9;
        border-radius: 6px;
        transition: 0.2s;
    }

    .back-link:hover {
        background: #dbeafe;
        color: #1e40af;
    }
</style>


</head>
<body>
    <h2>My Appointments</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Notes</th>
            <th>Meeting</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['date']); ?></td>
                <td><?php echo htmlspecialchars($row['time']); ?></td>
                <td><?php echo htmlspecialchars($row['notes']); ?></td>
                <td>
                    <a href="<?php echo htmlspecialchars($row['session_link']); ?>" target="_blank">Join</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <br>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>



