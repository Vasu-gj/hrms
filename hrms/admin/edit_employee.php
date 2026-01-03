<?php
// 1. CONNECTION & SESSION
session_start();
// Change these credentials to match your setup
$conn = mysqli_connect("localhost", "root", "", "dayflow_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. GET ID FROM URL
// When clicking "Edit" from the list, we pass ?id=1, so we catch it here.
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Fetch user data
    $sql = "SELECT * FROM users WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        die("Employee not found!");
    }
} else {
    // If no ID is provided, redirect back to list
    header("Location: employee_list.php");
    exit();
}

// 3. UPDATE LOGIC (When Form is Submitted)
if (isset($_POST['update_employee'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    // $department = $_POST['department']; // Uncomment if you have a department column
    
    // Add other fields if you have them (phone, salary, etc.)

    $update_sql = "UPDATE users SET 
                   name='$name', 
                   email='$email'
                   WHERE id='$id'";
                   
    // If you have a department column, use this query instead:
    // $update_sql = "UPDATE users SET name='$name', email='$email', department='$department' WHERE id='$id'";

    if (mysqli_query($conn, $update_sql)) {
        echo "<script>alert('Employee details updated successfully!'); window.location='employee_list.php';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Employee</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 30px; }
        .form-container { 
            max-width: 500px; 
            margin: 0 auto; 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
        }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input[type="text"], input[type="email"] { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            box-sizing: border-box; /* Ensures padding doesn't break width */
        }

        .btn-save { 
            width: 100%; 
            background: #007bff; 
            color: white; 
            padding: 10px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 16px; 
        }
        .btn-save:hover { background: #0056b3; }
        
        .btn-cancel { 
            display: block; 
            text-align: center; 
            margin-top: 15px; 
            color: #666; 
            text-decoration: none; 
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Edit Employee Details</h2>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo $user['full_name']; ?>" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
        </div>

        <button type="submit" name="update_employee" class="btn-save">Save Changes</button>
        
        <a href="employee_list.php" class="btn-cancel">Cancel</a>
    </form>
</div>

</body>
</html>