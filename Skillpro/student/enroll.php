<?php
session_start();
include('../includes/db.php');include('includes/header.php');


$student_id = $_SESSION['user_id'] ?? 0;

if(!$student_id){
    echo "<p>Please login first to view your courses.</p>";
    exit;
}

$query = "
SELECT c.title, c.mode, c.duration, b.batch_code, b.start_date, b.end_date
FROM enrollments e
INNER JOIN batches b ON e.batch_id = b.batch_id
INNER JOIN courses c ON b.course_id = c.course_id
WHERE e.student_id = $student_id
";

$result = mysqli_query($conn, $query);

echo "<h2>My Registered Courses</h2>";

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<p><strong>".$row['title']."</strong> | Mode: ".$row['mode']." | Duration: ".$row['duration']." months | Batch: ".$row['batch_code']." (".$row['start_date']." to ".$row['end_date'].")</p>";
    }
} else {
    echo "<p>You have not registered for any courses yet.</p>";
}
?>


if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student'){
    $course_id = $_GET['course_id'] ?? '';
    header("Location: ../login.php?redirect=student/enroll.php?course_id=$course_id");
    exit();
}

$student_id = $_SESSION['user_id'];
$course_id = intval($_GET['course_id']);

// Check course exists
$course_check = mysqli_query($conn, "SELECT * FROM courses WHERE course_id='$course_id' AND status='active'");
if(mysqli_num_rows($course_check)==0){
    echo "<p>❌ Course not found or inactive.</p>";
    include('../includes/footer.php'); exit();
}

// Get upcoming batches
$batch_result = mysqli_query($conn, "SELECT * FROM batches WHERE course_id='$course_id' AND status='upcoming'");
if(mysqli_num_rows($batch_result)==0){
    echo "<p>😢 No batch available for this course yet.</p>";
    include('../includes/footer.php'); exit();
}

echo "<h2>Available Batches</h2>";
while($batch = mysqli_fetch_assoc($batch_result)){
    $batch_id = $batch['batch_id'];
    $check = mysqli_query($conn, "SELECT * FROM enrollments WHERE student_id='$student_id' AND batch_id='$batch_id'");
    if(mysqli_num_rows($check) > 0){
        echo "<p>✅ Already enrolled in batch <strong>".htmlspecialchars($batch['batch_code'])."</strong></p>";
    } else {
        echo "<div style='border:1px solid #ccc; padding:10px; margin:10px; border-radius:5px;'>";
        echo "<p><strong>Batch Code:</strong> ".htmlspecialchars($batch['batch_code'])."</p>";
        echo "<p><strong>Start Date:</strong> ".htmlspecialchars($batch['start_date'])."</p>";
        echo "<p><strong>End Date:</strong> ".htmlspecialchars($batch['end_date'])."</p>";
        echo "<a href='enroll_confirm.php?batch_id=$batch_id' style='padding:8px 12px; background:#004080; color:white;'>Enroll</a>";
        echo "</div>";
    }
}
include('../includes/footer.php');
?>
