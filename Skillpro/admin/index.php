<?php
session_start();
include('../includes/db.php'); // Adjust path if needed
include('../includes/header.php');

// Check if admin is logged in
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// Fetch counts for dashboard
$total_courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM courses"))['total'];
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='student'"))['total'];
$total_instructors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='instructor'"))['total'];
$total_batches = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM batches"))['total'];
?>

<h1 style="color:#004080; text-align:center; margin-top:20px;">Admin Dashboard</h1>

<div style="display:flex; flex-wrap:wrap; justify-content:center; margin:40px;">
    <div style="background:#f0f8ff; padding:20px; margin:10px; border-radius:5px; width:200px; text-align:center;">
        <h2><?php echo $total_courses; ?></h2>
        <p>Total Courses</p>
    </div>
    <div style="background:#f0f8ff; padding:20px; margin:10px; border-radius:5px; width:200px; text-align:center;">
        <h2><?php echo $total_students; ?></h2>
        <p>Total Students</p>
    </div>
    <div style="background:#f0f8ff; padding:20px; margin:10px; border-radius:5px; width:200px; text-align:center;">
        <h2><?php echo $total_instructors; ?></h2>
        <p>Total Instructors</p>
    </div>
    <div style="background:#f0f8ff; padding:20px; margin:10px; border-radius:5px; width:200px; text-align:center;">
        <h2><?php echo $total_batches; ?></h2>
        <p>Total Batches</p>
    </div>
</div>

<div style="text-align:center; margin-top:30px;">
    <a href="manage_courses.php" style="padding:10px 20px; background:#004080; color:#fff; text-decoration:none; border-radius:5px;">Manage Courses</a>
    <a href="manage_students.php" style="padding:10px 20px; background:#004080; color:#fff; text-decoration:none; border-radius:5px; margin-left:10px;">Manage Students</a>
    <a href="manage_instructors.php" style="padding:10px 20px; background:#004080; color:#fff; text-decoration:none; border-radius:5px; margin-left:10px;">Manage Instructors</a>
    <a href="manage_batches.php" style="padding:10px 20px; background:#004080; color:#fff; text-decoration:none; border-radius:5px; margin-left:10px;">Manage Batches</a>
</div>

<?php include('../includes/footer.php'); ?>
