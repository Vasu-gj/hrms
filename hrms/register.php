<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dayflow - Register</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #e9ecef; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .reg-box { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        h2 { color: #2c3e50; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #219150; }
        a { color: #7f8c8d; text-decoration: none; display: block; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="reg-box">
        <h2>Register Employee</h2>
        <form method="POST">
            <input type="text" name="emp_id" placeholder="Employee ID" required>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role">
                <option value="employee">Employee</option>
                <option value="admin">HR / Admin</option>
            </select>
            <button type="submit" name="register">Sign Up</button>
        </form>
        <a href="index.php">Already have an account? Login</a>
    </div>
</body>
</html>

<?php
if (isset($_POST['register'])) {
    $emp_id = $_POST['emp_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (employee_id, full_name, email, password, role) VALUES ('$emp_id', '$name', '$email', '$pass', '$role')";
    if ($conn->query($sql)) { echo "<script>alert('Registered! Login now.'); window.location='index.php';</script>"; } 
    else { echo "Error: " . $conn->error; }
}
?>