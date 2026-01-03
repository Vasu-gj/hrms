<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

// 1. Initialize Original Role (Tracks if you are actually an Admin)
if (!isset($_SESSION['original_role'])) {
    $_SESSION['original_role'] = $_SESSION['role'];
}

// 2. Handle the Mode Switch Logic
if (isset($_POST['switch_mode'])) {
    if ($_SESSION['role'] == 'admin') {
        $_SESSION['role'] = 'employee'; // Switch to Employee View
    } else {
        $_SESSION['role'] = 'admin';    // Switch back to Admin View
    }
    header("Location: dashboard.php"); // Refresh to apply changes
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dayflow Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f4f7f6; }
        .navbar { background: #2c3e50; padding: 15px 20px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; border: 1px solid white; padding: 5px 15px; border-radius: 4px; }
        
        .container { max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        h1 { color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        
        ul { list-style: none; padding: 0; }
        ul li { background: #fff; border-bottom: 1px solid #eee; }
        ul li a { display: block; padding: 15px; color: #34495e; text-decoration: none; font-size: 18px; transition: 0.2s; }
        ul li a:hover { background: #f8f9fa; color: #3498db; padding-left: 20px; }

        /* Switch Button Styling */
        .switch-btn {
            background-color: #f39c12; /* Orange for visibility */
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
        }
        .switch-btn:hover { background-color: #e67e22; }
    </style>
</head>
<body>
    <div class="navbar">
        <strong>Dayflow HRMS</strong>
        <div>
            <?php if ($_SESSION['original_role'] == 'admin'): ?>
                <form method="POST" style="display:inline;">
                    <button type="submit" name="switch_mode" class="switch-btn">
                        <?php echo ($_SESSION['role'] == 'admin') ? "👁️ View as Employee" : "🔙 Back to Admin"; ?>
                    </button>
                </form>
            <?php endif; ?>
            
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <h1>Welcome, <?php echo $_SESSION['name']; ?> 
            <span style="font-size: 0.6em; color: #777;">
                (<?php echo ucfirst($_SESSION['role']); ?> View)
            </span>
        </h1>
        
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <h3>Admin Controls</h3>
            <ul>
                <li><a href="admin/view_attendance.php">📋 View All Attendance</a></li>
                <li><a href="admin/manage_leaves.php">✅ Approve Leave Requests</a></li>
                <li><a href="admin/employee_list.php">👥 Employee List</a></li>
                <li><a href="admin/payroll_list.php">📄 View All Payroll</a></li>
                </ul>

        <?php else: ?>
            <h3>Employee Menu</h3>
            <ul>
                <li><a href="employee/profile.php">👤 My Profile</a></li>
                <li><a href="employee/attendance.php">🕒 My Attendance (Check-in/out)</a></li>
                <li><a href="employee/apply_leave.php">✈️ Apply for Leave</a></li>
                 <li><a href="employee/analysis.php">📊 View Total Attendance Analysis</a></li>
            </ul>
        <?php endif; ?>
    </div>
</body>
</html>