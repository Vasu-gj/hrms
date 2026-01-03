<?php
session_start();
include '../config.php';
if ($_SESSION['role'] != 'employee') { header("Location: ../index.php"); exit(); }

if (isset($_POST['apply'])) {
    $user_id = $_SESSION['user_id'];
    $type = $_POST['leave_type'];
    $start = $_POST['start'];
    $end = $_POST['end'];
    $reason = $_POST['reason'];
    
    $sql = "INSERT INTO leave_requests (user_id, leave_type, start_date, end_date, reason) VALUES ('$user_id', '$type', '$start', '$end', '$reason')";
    if($conn->query($sql)) echo "<script>alert('Leave Applied!'); window.location='../dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply Leave</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        label { display: block; margin-top: 15px; font-weight: bold; color: #555; }
        input, select, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #3498db; color: white; border: none; padding: 12px 20px; margin-top: 20px; cursor: pointer; border-radius: 4px; font-size: 16px; width: 100%; }
        button:hover { background: #2980b9; }
        .back { display: block; text-align: center; margin-top: 15px; color: #777; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Apply for Leave</h2>
        <form method="POST">
            <label>Leave Type</label>
            <select name="leave_type">
                <option value="Paid">Paid Leave</option>
                <option value="Sick">Sick Leave</option>
                <option value="Unpaid">Unpaid Leave</option>
            </select>

            <label>Start Date</label>
            <input type="date" name="start" required>

            <label>End Date</label>
            <input type="date" name="end" required>

            <label>Reason</label>
            <textarea name="reason" rows="3" required></textarea>

            <button type="submit" name="apply">Submit Application</button>
        </form>
        <a href="../dashboard.php" class="back">Cancel</a>
    </div>
</body>
</html>