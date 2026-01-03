<?php
session_start();
include '../config.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../index.php"); exit(); }

if (isset($_POST['update'])) {
    $id = $_POST['req_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE leave_requests SET status='$status' WHERE id='$id'");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Leaves</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        tr:hover { background: #f1f1f1; }
        .btn { padding: 5px 10px; border: none; cursor: pointer; border-radius: 3px; color: white; margin-right: 5px; }
        .approve { background: #27ae60; }
        .reject { background: #c0392b; }
        .status-badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .Pending { background: #fff3cd; color: #856404; }
        .Approved { background: #d4edda; color: #155724; }
        .Rejected { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Leave Requests</h2>
        <table>
            <tr><th>Employee</th><th>Type</th><th>Dates</th><th>Reason</th><th>Status</th><th>Action</th></tr>
            <?php
            $sql = "SELECT leave_requests.*, users.full_name FROM leave_requests JOIN users ON leave_requests.user_id = users.id ORDER BY status DESC";
            $res = $conn->query($sql);
            while ($row = $res->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['full_name']}</td>
                    <td>{$row['leave_type']}</td>
                    <td>{$row['start_date']} to {$row['end_date']}</td>
                    <td>{$row['reason']}</td>
                    <td><span class='status-badge {$row['status']}'>{$row['status']}</span></td>
                    <td>";
                if ($row['status'] == 'Pending') {
                    echo "<form method='POST' style='display:inline;'>
                            <input type='hidden' name='req_id' value='{$row['id']}'>
                            <button type='submit' name='status' value='Approved' class='btn approve'>✔</button>
                            <button type='submit' name='status' value='Rejected' class='btn reject'>✖</button>
                            <input type='hidden' name='update' value='1'>
                          </form>";
                } else { echo "Done"; }
                echo "</td></tr>";
            }
            ?>
        </table>
        <a href="../dashboard.php" style="display:block; margin-top:20px;">← Back to Dashboard</a>
    </div>
</body>
</html>