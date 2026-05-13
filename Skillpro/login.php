<?php
session_start();
include('includes/db.php');
include('includes/header.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); 
    $role = mysqli_real_escape_string($conn, $_POST['role']); // ✅ Role එක POST එකෙන් ගන්නවා

    // DB query එකේ role එකත් check කරන්න
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='$role'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // Set session variables
        $_SESSION['user_id'] = $user['user_id'];  
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['success'] = "✅ Login successful!";

        // Redirect based on role
        if ($user['role'] == 'admin') {
            header("Location: admin/index.php");
        } elseif ($user['role'] == 'instructor') {
            header("Location: instructor/index.php");
        } else {
            header("Location: student/index.php");
        }
        exit();
    } else {
        echo "<p style='color:red;'>Invalid login credentials or role!</p>";
    }
}

// Display success message if redirected from login
if(isset($_SESSION['success'])) {
    echo "<p style='color:green;'>{$_SESSION['success']}</p>";
    unset($_SESSION['success']);
}
?>

<h2>Login</h2>
<form method="post">
  Email: <input type="email" name="email" required><br><br>
  Password: <input type="password" name="password" required><br><br>

  Role: 
  <select name="role" required>
    <option value="">-- Select Role --</option>
    <option value="admin">Admin</option>
    <option value="instructor">Instructor</option>
    <option value="student">Student</option>
  </select>
  <br><br>

  <button type="submit">Login</button>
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
