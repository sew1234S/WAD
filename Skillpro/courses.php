<?php
session_start();
include('includes/db.php');        
include('includes/header.php');    


$query = "
    SELECT c.*, u.first_name, u.last_name 
    FROM courses c
    LEFT JOIN users u ON c.instructor_id = u.user_id
";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<h1 style="text-align:center; margin-top:20px;">Available Courses</h1>

<style>
.course-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    margin: 20px;
}
.course-card {
    border: 1px solid #ccc;
    border-radius: 10px;
    width: 300px;
    padding: 15px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}
.course-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
.course-card h2 {
    color: #004080;
    margin-bottom: 10px;
}
.course-card p {
    font-size: 14px;
    margin: 5px 0;
}
.course-card a {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 15px;
    background: #004080;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: background 0.3s;
}
.course-card a:hover {
    background: #0066cc;
}
</style>

<div class="course-container">
<?php
if (mysqli_num_rows($result) > 0) {
    while ($course = mysqli_fetch_assoc($result)) {
        $instructor = !empty($course['first_name']) ? $course['first_name'].' '.$course['last_name'] : 'TBA';
        
        
        $description = strlen($course['description']) > 100 
            ? substr($course['description'], 0, 100) . '...' 
            : $course['description'];

        echo "<div class='course-card'>";
        echo "<h2>".htmlspecialchars($course['title'])."</h2>";
        echo "<p>$description</p>";
        echo "<p><b>Mode:</b> ".htmlspecialchars(ucfirst($course['mode']))."</p>";
        echo "<p><b>Duration:</b> ".htmlspecialchars($course['duration'])."</p>";
        echo "<p><b>Fee:</b> Rs. ".number_format($course['fee'],2)."</p>";
        echo "<p><b>Branch:</b> ".htmlspecialchars($course['branch'])."</p>";
        echo "<p><b>Instructor:</b> ".htmlspecialchars($instructor)."</p>";

        
        if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'student') {
            echo "<a href='student/enroll.php?course_id=".$course['course_id']."'>Enroll Now</a>";
        } else {
            echo "<a href='login.php?redirect=student/enroll.php?course_id=".$course['course_id']."'>Login to Enroll</a>";
        }

        echo "</div>";
    }
} else {
    echo "<p>No courses available currently.</p>";
}
?>
</div>

<?php
include('includes/footer.php');
?>
