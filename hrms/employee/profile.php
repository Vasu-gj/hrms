<?php
session_start();
include '../config.php';

// Security: Ensure only Employees can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employee') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

// 1. HANDLE PROFILE UPDATE (Edit Address/Phone)
if (isset($_POST['update_profile'])) {
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $sql = "UPDATE users SET phone='$phone', address='$address' WHERE id='$user_id'";
    if ($conn->query($sql)) { $msg = "Profile updated successfully!"; } 
    else { $msg = "Error updating profile: " . $conn->error; }
}

// 2. FETCH USER DETAILS
$sql_user = "SELECT * FROM users WHERE id = '$user_id'";
$result_user = $conn->query($sql_user);
$user = $result_user->fetch_assoc();

// 3. FETCH TODAY'S ATTENDANCE STATUS
$today = date('Y-m-d');
$sql_att = "SELECT * FROM attendance WHERE user_id = '$user_id' AND date = '$today'";
$result_att = $conn->query($sql_att);

if ($result_att->num_rows > 0) {
    $att_row = $result_att->fetch_assoc();
    $today_status = $att_row['status'];
    $check_in_time = $att_row['check_in'];
    $check_out_time = $att_row['check_out'] ? $att_row['check_out'] : 'Active';
} else {
    $today_status = "Not Checked In";
    $check_in_time = "--:--";
    $check_out_time = "--:--";
}


// Ensure DB connection is included
// include 'db_connection.php'; 
// session_start(); 

$user_id = $_SESSION['user_id'];

// Query to get the 3 most recent leave requests
// Replace 'start_date' with whatever your actual column name is
// REPLACE THE SQL QUERY WITH THIS STRUCTURE:

// FIXED QUERY: Uses 'start_date' and sorts by 'id' instead of 'created_at'
$sql_leaves = "SELECT start_date, reason, status 
               FROM leave_requests 
               WHERE user_id = '$user_id' 
               ORDER BY id DESC 
               LIMIT 3";

$result_leaves = mysqli_query($conn, $sql_leaves);

// FETCH PAYROLL HISTORY
// We select the last 6 months of salary history
$sql_payroll = "SELECT * FROM payroll 
                WHERE user_id = '$user_id' 
                ORDER BY year DESC, FIELD(month, 'December', 'November', 'October', 'September', 'August', 'July', 'June', 'May', 'April', 'March', 'February', 'January') 
                LIMIT 6";
$result_payroll = mysqli_query($conn, $sql_payroll);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        h2 { color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .section-title { color: #3498db; margin-top: 20px; font-size: 18px; font-weight: bold; }
        
        /* Status Card Styles */
        .status-card { display: flex; justify-content: space-between; align-items: center; background: #f8f9fa; padding: 15px; border-radius: 6px; border-left: 5px solid #ccc; margin-bottom: 20px; }
        .status-Present { border-left-color: #27ae60; background: #eafaf1; color: #27ae60; }
        .status-Absent { border-left-color: #c0392b; background: #fdedec; color: #c0392b; }
        .status-Leave { border-left-color: #f39c12; background: #fef5e7; color: #d35400; }
        .status-Not { border-left-color: #7f8c8d; color: #7f8c8d; } /* Not Checked In */

        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; color: #555; margin-bottom: 5px; }
        input[readonly] { background-color: #e9ecef; border: 1px solid #ced4da; color: #495057; cursor: not-allowed; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        
        button { background: #27ae60; color: white; border: none; padding: 12px 20px; margin-top: 20px; cursor: pointer; border-radius: 4px; font-size: 16px; }
        button:hover { background: #219150; }
        .alert { color: green; font-weight: bold; margin-bottom: 15px; }
        .back-link { display: inline-block; margin-top: 20px; color: #7f8c8d; text-decoration: none; }
        <style>
    /* Section Container */
    .profile-section {
        background: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    /* Header with 'New Request' button */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        border-bottom: 2px solid #f4f4f4;
        padding-bottom: 10px;
    }
    .section-header h3 { margin: 0; font-size: 1.2rem; color: #333; }
    
    .btn-small {
        background-color: #007bff;
        color: white;
        text-decoration: none;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 0.8rem;
    }

    /* List Items */
    .leave-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .leave-item:last-child { border-bottom: none; }

    .leave-info { display: flex; flex-direction: column; }
    .leave-date { font-weight: bold; color: #555; font-size: 0.95rem; }
    .leave-reason { font-size: 0.85rem; color: #888; }

    /* Status Badges */
    .badge {
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    .badge-approved { background-color: #d4edda; color: #155724; } /* Green */
    .badge-rejected { background-color: #f8d7da; color: #721c24; } /* Red */
    .badge-pending  { background-color: #fff3cd; color: #856404; } /* Yellow */

    /* Footer Link */
    .view-all { margin-top: 15px; text-align: center; font-size: 0.9rem; }
    .view-all a { color: #007bff; text-decoration: none; }
    .no-data { color: #999; font-style: italic; }
    /* Payroll Table Styles */
.payroll-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.payroll-table th {
    text-align: left;
    background-color: #f8f9fa;
    color: #666;
    font-size: 0.85rem;
    padding: 10px;
    border-bottom: 2px solid #eee;
}

.payroll-table td {
    padding: 12px 10px;
    border-bottom: 1px solid #eee;
    font-size: 0.9rem;
    color: #333;
}

.btn-view-slip {
    background-color: #17a2b8;
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 0.75rem;
    cursor: pointer;
    transition: background 0.2s;
}

.btn-view-slip:hover {
    background-color: #138496;
}
</style>
    </style>
</head>
<body>
    <div class="container">
        <h2>My Profile</h2>
        <?php if($msg) echo "<p class='alert'>$msg</p>"; ?>

        <div class="status-card status-<?php echo substr($today_status, 0, 3); ?>">
            <div>
                <strong>Today's Status:</strong> 
                <span style="font-size: 1.2em; font-weight:bold;"><?php echo $today_status; ?></span>
            </div>
            <div style="text-align: right; font-size: 0.9em; color: #555;">
                In: <?php echo $check_in_time; ?> <br>
                Out: <?php echo $check_out_time; ?>
            </div>
        </div>
        <div class="profile-section">
    <div class="section-header">
        <h3>Latest Leave Status</h3>
        <a href="apply_leave.php" class="btn-small">New Request +</a>
    </div>

    <div class="status-list">
        <?php 
        if (mysqli_num_rows($result_leaves) > 0) {
            while ($row = mysqli_fetch_assoc($result_leaves)) { 
                
                // Color Coding Logic
                $status_class = 'badge-pending'; // Default
                if ($row['status'] == 'Approved') { $status_class = 'badge-approved'; }
                if ($row['status'] == 'Rejected') { $status_class = 'badge-rejected'; }
                
                // Format Date
                $leave_date = date('M d, Y', strtotime($row['start_date']));
        ?>
            <div class="leave-item">
                <div class="leave-info">
                    <span class="leave-date"><?php echo $leave_date; ?></span>
                    <span class="leave-reason"><?php echo htmlspecialchars($row['reason']); ?></span>
                </div>
                <div class="leave-status">
                    <span class="badge <?php echo $status_class; ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </div>
            </div>
        <?php 
            } 
        } else {
            echo "<p class='no-data'>No recent leave history.</p>";
        }
        ?>
    </div>
    <div class="profile-section">
    <div class="section-header">
        <h3>My Payroll History</h3>
        <span class="text-muted" style="font-size:0.8rem;">Last 6 Months</span>
    </div>

    <table class="payroll-table">
        <thead>
            <tr>
                <th>Month/Year</th>
                <th>Net Salary</th>
                <th>Payment Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($result_payroll) > 0) {
                while ($pay = mysqli_fetch_assoc($result_payroll)) { 
                    
                    // Status Color
                    $pay_status_color = ($pay['status'] == 'Paid') ? 'green' : 'orange';
            ?>
            <tr>
                <td>
                    <strong><?php echo $pay['month'] . ' ' . $pay['year']; ?></strong>
                </td>
                <td>$<?php echo number_format($pay['net_salary']); ?></td>
                <td>
                    <?php 
                    echo ($pay['payment_date']) ? date('M d, Y', strtotime($pay['payment_date'])) : '-'; 
                    ?>
                </td>
                <td>
                    <span style="color: <?php echo $pay_status_color; ?>; font-weight:bold;">
                        <?php echo $pay['status']; ?>
                    </span>
                </td>
                <td>
                    <button class="btn-view-slip" onclick="alert('Payslip Details:\nBasic: <?php echo $pay['basic_salary']; ?>\nAllowance: <?php echo $pay['allowance']; ?>\nDeductions: <?php echo $pay['deductions']; ?>\n\nNet Pay: <?php echo $pay['net_salary']; ?>')">
                        View Slip
                    </button>
                </td>
            </tr>
            <?php 
                } 
            } else {
                echo "<tr><td colspan='5' class='no-data'>No payroll records found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
    

</div>
        <form method="POST">
            <div class="section-title">Job Details</div>
            
            
            <div class="form-group">
                <label>Employee ID</label>
                <input type="text" value="<?php echo $user['employee_id']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" value="<?php echo $user['full_name']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" value="<?php echo $user['email']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Role</label>
                <input type="text" value="<?php echo ucfirst($user['role']); ?>" readonly>
            </div>

            <div class="form-group">
                <label>Salary</label>
                <input type="text" value="$<?php echo number_format($user['salary'], 2); ?>" readonly>
            </div>

            <div class="section-title">Personal Details (Editable)</div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" value="<?php echo $user['phone']; ?>" placeholder="Enter phone number" required>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3" placeholder="Enter full address" required><?php echo $user['address']; ?></textarea>
            </div>

            <button type="submit" name="update_profile">Save Changes</button>
        </form>

        <a href="../dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>
</body>
</html>