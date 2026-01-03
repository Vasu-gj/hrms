<?php
session_start();
include '../config.php';

// Security: Ensure only Admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
    header("Location: ../index.php"); 
    exit(); 
}

// Filter Logic (Default to Today)
$filter_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
?>

<!DOCTYPE html>
<html>
<head>
    <title>View All Attendance</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        /* Header & Filter Styles */
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #2c3e50; padding-bottom: 15px; margin-bottom: 20px; }
        h2 { color: #2c3e50; margin: 0; }
        
        .filter-form { display: flex; gap: 10px; align-items: center; }
        input[type="date"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-filter { background: #3498db; color: white; border: none; padding: 9px 15px; border-radius: 4px; cursor: pointer; }
        .btn-filter:hover { background: #2980b9; }

        /* Table Styles */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; text-transform: uppercase; font-size: 14px; }
        tr:hover { background: #f1f1f1; }

        /* Status Badges */
        .badge { padding: 5px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .Present { background: #d4edda; color: #155724; }
        .Absent { background: #f8d7da; color: #721c24; }
        .Half-day { background: #fff3cd; color: #856404; }
        .Leave { background: #cce5ff; color: #004085; }

        .back-link { display: inline-block; margin-top: 20px; color: #7f8c8d; text-decoration: none; }
        .back-link:hover { color: #2c3e50; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Attendance Records</h2>
            
            <form method="GET" class="filter-form">
                <label>Filter Date:</label>
                <input type="date" name="date" value="<?php echo $filter_date; ?>">
                <button type="submit" class="btn-filter">View</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Query: Join 'attendance' table with 'users' table to get names
                $sql = "SELECT attendance.*, users.full_name, users.employee_id 
                        FROM attendance 
                        JOIN users ON attendance.user_id = users.id 
                        WHERE attendance.date = '$filter_date' 
                        ORDER BY check_in ASC";
                
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // Check if Check-out is empty
                        $check_out = $row['check_out'] ? $row['check_out'] : '-';
                        
                        echo "<tr>
                                <td>
                                    <strong>{$row['full_name']}</strong><br>
                                    <span style='font-size:12px; color:#777;'>ID: {$row['employee_id']}</span>
                                </td>
                                <td>{$row['date']}</td>
                                <td>{$row['check_in']}</td>
                                <td>{$check_out}</td>
                                <td><span class='badge {$row['status']}'>{$row['status']}</span></td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; padding:20px;'>No attendance records found for this date.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <a href="../dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>
</body>
</html>