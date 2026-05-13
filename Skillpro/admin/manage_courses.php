<?php
include('../includes/db.php');
include('../includes/header.php');

if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// Add Course
if(isset($_POST['add_course'])){
    $name = $_POST['course_name'];
    $category = $_POST['category'];
    $location = $_POST['location'];
    $mode = $_POST['mode'];
    $duration = $_POST['duration'];
    $fees = $_POST['fees'];
    $description = $_POST['description'];
    $instructor_id = $_POST['instructor_id'];

    $sql = "INSERT INTO courses (course_name, category, location, mode, duration, fees, description, instructor_id) 
            VALUES ('$name','$category','$location','$mode','$duration','$fees','$description','$instructor_id')";
    mysqli_query($conn,$sql);
}

// Delete Course
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM courses WHERE course_id='$id'");
}

// Fetch courses
$courses = mysqli_query($conn,"SELECT courses.*, users.fullname AS instructor_name 
                               FROM courses LEFT JOIN users ON courses.instructor_id = users.user_id");
?>

<h2>Manage Courses</h2>

<!-- Add Course Form -->
<form method="POST">
    <input type="text" name="course_name" placeholder="Course Name" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="text" name="location" placeholder="Location" required>
    <select name="mode" required>
        <option value="Online">Online</option>
        <option value="On-site">On-site</option>
    </select>
    <input type="text" name="duration" placeholder="Duration" required>
    <input type="number" name="fees" placeholder="Fees" required>
    <textarea name="description" placeholder="Description" required></textarea>
    <select name="instructor_id" required>
        <option value="">Select Instructor</option>
        <?php
        $instructors = mysqli_query($conn,"SELECT * FROM users WHERE role='instructor'");
        while($i = mysqli_fetch_assoc($instructors)){
            echo "<option value='".$i['user_id']."'>".$i['fullname']."</option>";
        }
        ?>
    </select>
    <input type="submit" name="add_course" value="Add Course">
</form>

<!-- List Courses -->
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Location</th>
        <th>Mode</th>
        <th>Duration</th>
        <th>Fees</th>
        <th>Instructor</th>
        <th>Action</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($courses)){ ?>
    <tr>
        <td><?php echo $row['course_id']; ?></td>
        <td><?php echo $row['course_name']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td><?php echo $row['location']; ?></td>
        <td><?php echo $row['mode']; ?></td>
        <td><?php echo $row['duration']; ?></td>
        <td><?php echo $row['fees']; ?></td>
        <td><?php echo $row['instructor_name']; ?></td>
        <td>
            <a href="?delete=<?php echo $row['course_id']; ?>" onclick="return confirm('Delete this course?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<?php include('../includes/footer.php'); ?>
