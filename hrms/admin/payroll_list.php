<?php
// admin/payroll_list.php
session_start();
$conn = mysqli_connect("localhost", "root", "", "dayflow_db");

// Fetch Payroll linked with Employee Names
$sql = "SELECT payroll.*, full_name as employee_name 
        FROM payroll 
        JOIN users ON payroll.user_id = users.id 
        ORDER BY payroll.year DESC, payroll.id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Payroll</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-add { background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; }
        
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #343a40; color: white; }
        .status-paid { color: green; font-weight: bold; }
        .status-pending { color: orange; font-weight: bold; }
        .btn-edit { color: #007bff; text-decoration: none; margin-right: 10px; }
    </style>
</head>
<body>

<div class="header">
    <h2>Payroll Management</h2>
    <a href="manage_payroll.php" class="btn-add">+ Generate New Payroll</a>
</div>

<table>
    <thead>
        <tr>
            <th>Employee</th>
            <th>Month/Year</th>
            <th>Basic</th>
            <th>Allowance</th>
            <th>Deductions</th>
            <th>Net Salary</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['employee_name']; ?></td>
            <td><?php echo $row['month'] . " " . $row['year']; ?></td>
            <td><?php echo number_format($row['basic_salary']); ?></td>
            <td><?php echo number_format($row['allowance']); ?></td>
            <td><?php echo number_format($row['deductions']); ?></td>
            <td><strong><?php echo number_format($row['net_salary']); ?></strong></td>
            <td>
                <span class="<?php echo ($row['status'] == 'Paid') ? 'status-paid' : 'status-pending'; ?>">
                    <?php echo $row['status']; ?>
                </span>
            </td>
            <td>
                <a href="manage_payroll.php?edit_id=<?php echo $row['id']; ?>" class="btn-edit">Edit/Update</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>