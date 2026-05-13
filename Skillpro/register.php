<?php
session_start();
include('includes/db.php');
include('includes/header.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name  = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $password   = $_POST['password'];
    $confirm_pw = $_POST['confirm_password'];
    $role       = mysqli_real_escape_string($conn, $_POST['role']); // ✅ Role capture

    // Password match
    if ($password !== $confirm_pw) {
        echo "<p style='color:red;'>❌ Passwords do not match!</p>";
        exit;
    }

    $password_hashed = md5($password);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<p style='color:red;'>❌ Email already registered!</p>";
        exit;
    }

    // Insert user with role
    $sql = "INSERT INTO users (username, password, email, role, first_name, last_name)
            VALUES ('{$first_name}_{$last_name}', '$password_hashed', '$email', '$role', '$first_name', '$last_name')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "✅ Registration successful! You can now login.";
        header("Location: login.php");
        exit;
    } else {
        echo "<p style='color:red;'>❌ Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<h2>Register</h2>
<form method="post">
  First Name: <input type="text" name="first_name" required><br><br>
  Last Name: <input type="text" name="last_name" required><br><br>
  Email: <input type="email" name="email" required><br><br>
  Password: <input type="password" name="password" required><br><br>
  Confirm Password: <input type="password" name="confirm_password" required><br><br>

  Select Role:
  <select name="role" required>
    <option value="">--Select Role--</option>
    <option value="student">Student</option>
    <option value="instructor">Instructor</option>
    <option value="admin">Admin</option>
  </select><br><br>

  <button type="submit">Register</button>
</form>

<style>
    body {
        background-size: cover;  
        background-repeat: no-repeat;
        background-attachment: fixed; 
        font-family: Arial, sans-serif;
    }

    form {
        background: rgba(255, 255, 255, 0.8); 
        padding: 20px;
        max-width: 500px;
        margin: 50px auto;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }

    input, textarea, button, select {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    button {
        background-color: #28a745;
        color: white;
        border: none;
        cursor: pointer;
    }

    button:hover {
        background-color: #218838;
    }
</style>

<?php include('includes/footer.php'); ?>
