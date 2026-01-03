<?php
session_start();
// 1. CONNECTION
$conn = mysqli_connect("localhost", "root", "", "dayflow_db");

// 2. SECURITY CHECK (Optional but recommended)
// Check if the logged-in user is actually an admin
// if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
//    header("Location: ../login.php");
//    exit();
// }

// 3. DELETE LOGIC (Optional: Place this at the top to handle deletions)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    header("Location: employee_list.php"); // Refresh page
}

// 4. FETCH EMPLOYEES
// We filter by role='employee' so we don't list other admins
$sql = "SELECT * FROM users WHERE role = 'employee' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee List</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #eee; padding-bottom: 10px; }
        
        .btn-add {
            float: right;
            background: #28a745;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; }
        tr:hover { background-color: #f1f1f1; }

        .btn-edit { color: #007bff; text-decoration: none; margin-right: 10px; }
        .btn-delete { color: #dc3545; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <a href="add_employee.php" class="btn-add">+ Add New Employee</a>
    <h2>All Employees</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
               <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['role']; ?></td> <td>
                    <a href="edit_employee.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                    
                    <a href="employee_list.php?delete_id=<?php echo $row['id']; ?>" 
                       class="btn-delete"
                       onclick="return confirm('Are you sure you want to delete this employee?');">
                       Delete
                    </a>
                </td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No employees found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>