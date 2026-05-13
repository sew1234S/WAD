<?php
include('includes/db.php');
include('includes/header.php');

// Validate course id
if (!isset($_GET['id'])) {
    echo "<p>Invalid course selection.</p>";
    include('includes/footer.php');
    exit();
}

$course_id = (int) $_GET['id'];

// Fetch course details
$sql = "
    SELECT c.*, u.first_name, u.last_name
    FROM courses c
    LEFT JOIN users u ON c.instructor_id = u.user_id
    WHERE c.course_id = $course_id
";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<p>Course not found.</p>";
    include('includes/footer.php');
    exit();
}

$course = mysqli_fetch_assoc($result);
?>

<div class="course-details">
    <h2><?php echo htmlspecialchars($course['title']); ?></h2>
    <p><?php echo htmlspecialchars($course['description']); ?></p>
    <p><b>Mode:</b> <?php echo htmlspecialchars($course['mode']); ?></p>
    <p><b>Duration:</b> <?php echo htmlspecialchars($course['duration']); ?> months</p>
    <p><b>Fee:</b> Rs. <?php echo number_format($course['fee'], 2); ?></p>
    <p><b>Branch:</b> <?php echo htmlspecialchars($course['branch']); ?></p>
    <p><b>Instructor:</b> 
        <?php echo !empty($course['first_name']) ? htmlspecialchars($course['first_name'] . ' ' . $course['last_name']) : "TBA"; ?>
    </p>

   
    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'student'): ?>
        <a href="student/enroll.php?course_id=<?php echo $course['course_id']; ?>" 
           style="padding:10px ; background:#ff9900; color:white; border-radius:px; text-decoration:none;">
           Enroll Now
        </a>
    <?php else: ?>
        <a href="login.php?redirect=course_details.php?id=<?php echo $course['course_id']; ?>" 
           style="padding:10px ; background:#004080; color:white; border-radius:5px; text-decoration:none;">
           Login to Enroll
        </a>
    <?php endif; ?>
</div>

<?php include('includes/footer.php'); ?>
