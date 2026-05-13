<?php
session_start();
include('../includes/db.php');
include('../includes/header.php');

// ✅ Check if instructor is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'instructor') {
    header("Location: ../login.php");
    exit;
}

$instructor_id = $_SESSION['user_id'];

// ✅ Fetch instructor's batches and schedule
$sql = "SELECT b.batch_id, c.title AS course_title, b.day, b.start_time, b.end_time, b.location
        FROM batches b
        JOIN courses c ON b.course_id = c.course_id
        WHERE b.instructor_id='$instructor_id'
        ORDER BY FIELD(b.day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), b.start_time";

$result = mysqli_query($conn, $sql);
?>

<h2 style="text-align:center;">My Timetable</h2>

<table border="1" cellpadding="10" cellspacing="0" style="margin:auto; border-collapse:collapse;">
    <tr style="background:#007bff; color:white;">
        <th>Course</th>
        <th>Day</th>
        <th>Start Time</th>
        <th>End Time</th>
        <th>Location</th>
    </tr>

    <?php
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['course_title']}</td>
                    <td>{$row['day']}</td>
                    <td>{$row['start_time']}</td>
                    <td>{$row['end_time']}</td>
                    <td>{$row['location']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5' style='text-align:center; padding:10px;'>No timetable assigned yet.</td></tr>";
    }
    ?>
</table>

<style>
    body { font-family: Arial, sans-serif; background-color:#f9f9f9; }
    table { width: 80%; margin-top: 30px; }
    th, td { text-align: center; padding: 8px; }
    th { background-color: #007bff; color: white; }
    tr:nth-child(even) { background-color: #f2f2f2; }
    h2 { margin-top: 20px; color: #007bff; }
</style>

<?php include('../includes/footer.php'); ?>
