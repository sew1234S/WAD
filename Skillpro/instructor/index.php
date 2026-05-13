<?php
include('../includes/db.php');
include('../includes/header.php');

if($_SESSION['user_role'] != 'instructor'){
    header("Location: ../login.php");
    exit();
}
?>
<h2>Instructor Dashboard</h2>
<ul>
  <li><a href="my_courses.php">My Courses</a></li>
  <li><a href="timetable.php">View Timetable</a></li>
</ul>
<?php include('../includes/footer.php'); ?>
