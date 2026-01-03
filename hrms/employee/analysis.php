<?php
session_start();

// 1. DATABASE CONNECTION
// Change 'localhost', 'root', '', 'your_db_name' to your actual credentials
$conn = mysqli_connect("localhost", "root", "", "dayflow_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. GET CURRENT USER ID
// Ensure the user is logged in. If not, redirect them.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];


// --- DATA FETCHING LOGIC ---

// A. GET TOTAL PRESENT DAYS
// Counts how many rows in 'attendance' table have status 'Present' for this user
$sql_present = "SELECT COUNT(*) as total_present FROM attendance 
                WHERE user_id = '$user_id' AND status = 'Present'";
$result_present = mysqli_query($conn, $sql_present);
$row_present = mysqli_fetch_assoc($result_present);
$present_days = $row_present['total_present']; // Stores the real number (e.g., 18)


// B. GET TOTAL APPROVED LEAVES
// Counts how many rows in 'leave_requests' are 'Approved'
$sql_leaves = "SELECT COUNT(*) as total_leaves FROM leave_requests 
               WHERE user_id = '$user_id' AND status = 'Approved'";
$result_leaves = mysqli_query($conn, $sql_leaves);
$row_leaves = mysqli_fetch_assoc($result_leaves);
$approved_leaves = $row_leaves['total_leaves'];


// C. CALCULATE ABSENT DAYS
// We calculate this dynamically based on how many days have passed this month.
// Formula: (Days Passed in Month) - (Days Present + Approved Leaves)

$days_passed_so_far = date('d'); // Returns today's date (e.g., 15 if it's the 15th)

// Optional: You can subtract Sundays here if you want accurate working days
// For now, we will use the simple math:
$total_activity = $present_days + $approved_leaves;
$absent_days = $days_passed_so_far - $total_activity;

// Safety check: Prevent negative numbers (if user worked on weekends/extra days)
if ($absent_days < 0) {
    $absent_days = 0;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { background-color: #f4f6f9; }
        .chart-container {
            width: 80%;
            max-width: 500px; /* Limits size so it doesn't get too huge */
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .back-btn { margin-top: 20px; display: inline-block; }
        .back { display: inline-block; margin-top: 20px; color: #7f8c8d; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="chart-container">
        <h3>📊 Monthly Attendance Analysis</h3>
        <p class="text-muted">Visual breakdown of your activity</p>
        
        <canvas id="attendanceChart"></canvas>

        <div class="mt-4">
            <h5>Summary</h5>
            <ul class="list-group list-group-flush text-start">
                <li class="list-group-item">Present: <strong><?php echo $present_days; ?> days</strong></li>
                <li class="list-group-item">On Leave: <strong><?php echo $approved_leaves; ?> days</strong></li>
                <li class="list-group-item">Absent: <strong><?php echo $absent_days; ?> days</strong></li>
            </ul>
        </div>

        <a href="../dashboard.php" class="back">← Back to Dashboard</a>
    </div>
</div>

<script>
    // 3. JAVASCRIPT TO RENDER THE CHART
    // We pass PHP variables into JS using echo
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    
    const attendanceChart = new Chart(ctx, {
        type: 'doughnut', // You can change this to 'pie' or 'bar'
        data: {
            labels: ['Present', 'Approved Leave', 'Absent'],
            datasets: [{
                label: 'Days',
                data: [
                    <?php echo $present_days; ?>, 
                    <?php echo $approved_leaves; ?>, 
                    <?php echo $absent_days; ?>
                ],
                backgroundColor: [
                    '#28a745', // Green for Present
                    '#ffc107', // Yellow for Leave
                    '#dc3545'  // Red for Absent
                ],
                borderWidth: 1,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
</script>

</body>
</html>