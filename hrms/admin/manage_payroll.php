<?php
// admin/manage_payroll.php
session_start();
$conn = mysqli_connect("localhost", "root", "", "dayflow_db");

// Initialize variables for the form
$id = "";
$user_id = "";
$month = date('F'); // Default to current month
$year = date('Y');
$basic = "";
$allowance = "";
$deductions = "";
$status = "Pending";
$is_edit = false;

// 1. CHECK IF EDITING
if (isset($_GET['edit_id'])) {
    $is_edit = true;
    $id = $_GET['edit_id'];
    $sql_fetch = "SELECT * FROM payroll WHERE id = '$id'";
    $query_fetch = mysqli_query($conn, $sql_fetch);
    $data = mysqli_fetch_assoc($query_fetch);
    
    // Fill variables with existing data
    $user_id = $data['user_id'];
    $month = $data['month'];
    $year = $data['year'];
    $basic = $data['basic_salary'];
    $allowance = $data['allowance'];
    $deductions = $data['deductions'];
    $status = $data['status'];
}

// 2. HANDLE FORM SUBMISSION
if (isset($_POST['save_payroll'])) {
    $user_id = $_POST['user_id'];
    $month = $_POST['month'];
    $year = $_POST['year'];
    $basic = $_POST['basic_salary'];
    $allowance = $_POST['allowance'];
    $deductions = $_POST['deductions'];
    $status = $_POST['status'];
    
    // SERVER-SIDE CALCULATION (Double-check for accuracy)
    $net_salary = ($basic + $allowance) - $deductions;
    $payment_date = date('Y-m-d'); // Today's date

    if ($is_edit) {
        // Update Query
        $sql = "UPDATE payroll SET 
                basic_salary='$basic', allowance='$allowance', deductions='$deductions', 
                net_salary='$net_salary', status='$status' 
                WHERE id='$id'";
    } else {
        // Insert Query
        $sql = "INSERT INTO payroll (user_id, month, year, basic_salary, allowance, deductions, net_salary, payment_date, status)
                VALUES ('$user_id', '$month', '$year', '$basic', '$allowance', '$deductions', '$net_salary', '$payment_date', '$status')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: payroll_list.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Payroll</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; display: flex; justify-content: center; padding-top: 50px; }
        .form-card { background: white; padding: 30px; border-radius: 8px; width: 400px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn-save { width: 100%; background: #007bff; color: white; padding: 10px; border: none; cursor: pointer; border-radius: 4px; }
        .readonly-field { background-color: #e9ecef; cursor: not-allowed; }
    </style>
</head>
<body>

<div class="form-card">
    <h2><?php echo $is_edit ? 'Update Payroll' : 'Generate Payroll'; ?></h2>
    
    <form method="POST">
        
        <div class="form-group">
            <label>Employee</label>
            <select name="user_id" <?php echo $is_edit ? 'disabled' : ''; ?> required>
                <?php 
                $users = mysqli_query($conn, "SELECT id, name FROM users WHERE role='employee'");
                while ($u = mysqli_fetch_assoc($users)) {
                    $selected = ($u['id'] == $user_id) ? 'selected' : '';
                    echo "<option value='{$u['id']}' $selected>{$u['name']}</option>";
                }
                ?>
            </select>
            <?php if($is_edit) { echo "<input type='hidden' name='user_id' value='$user_id'>"; } ?>
        </div>

        <div class="form-group">
            <label>Month</label>
            <input type="text" name="month" value="<?php echo $month; ?>" required>
        </div>

        <div class="form-group">
            <label>Year</label>
            <input type="number" name="year" value="<?php echo $year; ?>" required>
        </div>

        <div class="form-group">
            <label>Basic Salary</label>
            <input type="number" id="basic" name="basic_salary" value="<?php echo $basic; ?>" required oninput="calculateNet()">
        </div>

        <div class="form-group">
            <label>Allowance (Bonus/Transport)</label>
            <input type="number" id="allowance" name="allowance" value="<?php echo $allowance; ?>" required oninput="calculateNet()">
        </div>

        <div class="form-group">
            <label>Deductions (Tax/Leave)</label>
            <input type="number" id="deductions" name="deductions" value="<?php echo $deductions; ?>" required oninput="calculateNet()">
        </div>

        <div class="form-group">
            <label>Net Salary (Auto-Calculated)</label>
            <input type="number" id="net_salary" class="readonly-field" readonly>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="Pending" <?php echo ($status == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="Paid" <?php echo ($status == 'Paid') ? 'selected' : ''; ?>>Paid</option>
            </select>
        </div>

        <button type="submit" name="save_payroll" class="btn-save">
            <?php echo $is_edit ? 'Update Record' : 'Save Payroll'; ?>
        </button>
    </form>
</div>

<script>
    function calculateNet() {
        // Get values (default to 0 if empty)
        let basic = parseFloat(document.getElementById('basic').value) || 0;
        let allowance = parseFloat(document.getElementById('allowance').value) || 0;
        let deductions = parseFloat(document.getElementById('deductions').value) || 0;

        // Formula
        let net = (basic + allowance) - deductions;

        // Display Result
        document.getElementById('net_salary').value = net;
    }
    
    // Run calculation immediately on page load (for Edit mode)
    calculateNet();
</script>

</body>
</html>