<?php
session_start();
include '../config.php';
if ($_SESSION['role'] != 'employee') { header("Location: ../index.php"); exit(); }

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');
$msg = "";

if (isset($_POST['check_in'])) {
    $time = date('H:i:s');
    $sql = "INSERT INTO attendance (user_id, date, check_in, status) VALUES ('$user_id', '$today', '$time', 'Present')";
    $conn->query($sql);
    $msg = "Checked In at $time";
}
if (isset($_POST['check_out'])) {
    $time = date('H:i:s');
    $sql = "UPDATE attendance SET check_out='$time' WHERE user_id='$user_id' AND date='$today'";
    $conn->query($sql);
    $msg = "Checked Out at $time";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Attendance</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; }
        .actions { margin-bottom: 20px; padding: 20px; background: #eef2f3; border-radius: 5px; text-align: center; }
        button { padding: 10px 20px; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin: 5px; }
        .btn-in { background: #27ae60; } .btn-out { background: #c0392b; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        .back { display: inline-block; margin-top: 20px; color: #7f8c8d; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Daily Attendance</h2>
        <?php if($msg) echo "<p style='color:green; font-weight:bold;'>$msg</p>"; ?>
        
        <div class="actions">
            <form method="POST">
                <button type="submit" name="check_in" class="btn-in">Check In</button>
                <button type="submit" name="check_out" class="btn-out">Check Out</button>
            </form>
        </div>

        <h3>History</h3>
        <table>
            <tr><th>Date</th><th>In</th><th>Out</th><th>Status</th></tr>
            
            <?php
            $res = $conn->query("SELECT * FROM attendance WHERE user_id='$user_id' ORDER BY date DESC");
            while ($row = $res->fetch_assoc()) {
                echo "<tr><td>{$row['date']}</td><td>{$row['check_in']}</td><td>{$row['check_out']}</td><td>{$row['status']}</td></tr>";
            }
            ?>
        </table>
        <a href="../dashboard.php" class="back">← Back to Dashboard</a>
    </div>
</body>
</html>