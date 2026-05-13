<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SkillPro Institute</title>
<style>
    body { font-family: Arial, sans-serif; margin:0; padding:0; background:#f5f5f5; color:#333; }
    header { background:#004080; color:#fff; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:100; }
    header .logo img { height:50px; }
    nav ul { list-style:none; margin:0; padding:0; display:flex; gap:20px; }
    nav ul li a { color:#fff; text-decoration:none; font-weight:bold; padding:5px 10px; }
    nav ul li a:hover { text-decoration:underline; }
    
</style>
</head>
<body>
<header>
    <div class="logo">
        <a href="index.php"><img src="assets/images/123.png" alt="SkillPro Logo"></a>
    </div>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="Courses.php">Courses</a></li>
            <li><a href="Contact.php">Contact</a></li>
            <li><a href="Events.php">Events</a></li>
            <li><a href="Notice.php">Notice</a></li>
           
            
                 
           

            <?php if(isset($_SESSION['user_id'])): 
                $role = $_SESSION['user_role'] ?? '';
                // User portals
                if($role == 'admin') {
                    echo '<li><a href="admin/index.php">Register</a></li>';
                } elseif($role == 'instructor') {
                    echo '<li><a href="instructor/index.php">Instructor Portal</a></li>';
                } elseif($role == 'admin') {
                    echo '<li><a href="admin/index.php">Admin Panel</a></li>';
                }

                // Logout link: Always last
                echo '<li><a href="logout.php">Logout</a></li>';
            else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="btn-register">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
