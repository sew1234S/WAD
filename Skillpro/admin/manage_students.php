<?php
include('../includes/db.php');
include('../includes/header.php');

if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// Fetch students
$students = mysqli_query($conn,"SELECT * FROM users WHERE role='student'");
?>

<h2>Manage Students</h2>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Registered Courses</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($students)){ 
        $student_id = $row['user_id'];
        $courses = mysqli_query($conn,"SELECT courses.course_name FROM registrations 
                                       JOIN courses ON registrations.course_id=courses.course_id
                                       WHERE registrations.student_id='$student_id'");
        $course_names = [];
        while($c = mysqli_fetch_assoc($courses)){
            $course_names[] = $c['course_name'];
        }
    ?>
    <tr>
        <td><?php echo $row['user_id']; ?></td>
        <td><?php echo $row['fullname']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo implode(', ', $course_names); ?></td>
    </tr>
    <?php } ?>
</table>

<?php include('../includes/footer.php'); ?>
