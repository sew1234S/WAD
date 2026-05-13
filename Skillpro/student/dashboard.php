<?php
session_start();
include('../includes/db.php');
include('../includes/header.php');

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student'){
    echo "<p>Please login first as student.</p>";
    exit;
}

$student_id = $_SESSION['user_id'];
?>

<h2>Student Dashboard</h2>
<ul>
    <li><a href="my_courses.php">My Courses</a></li>
    <li><a href="timetable.php">View Timetable</a></li>
</ul>

<h3>My Registered Courses</h3>

<?php
// Fetch registered courses from registrations table
$query = "SELECT r.reg_date, c.title, c.description, c.mode, c.fee, c.branch
          FROM registrations r
          JOIN courses c ON r.course_id = c.course_id
          WHERE r.student_id='$student_id'
          ORDER BY r.reg_date DESC";

$result = mysqli_query($conn, $query);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}

if(mysqli_num_rows($result) == 0){
    echo "<p>❌ You have not registered for any courses yet.</p>";
} else {
    echo "<ul>";
    while($row = mysqli_fetch_assoc($result)){
        echo "<li>";
        echo "<strong>".htmlspecialchars($row['title'])."</strong> - ";
        echo htmlspecialchars(ucfirst($row['mode']))." | ";
        echo "Fee: Rs. ".number_format($row['fee'],2)." | ";
        echo "Branch: ".htmlspecialchars($row['branch'])." | ";
        echo "Registered on: ".htmlspecialchars($row['reg_date']);
        echo "</li>";
    }
    echo "</ul>";
}
?>

<?php include('../includes/footer.php'); ?>
