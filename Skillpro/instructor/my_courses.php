<?php
session_start();
include('../includes/db.php');
include('../includes/header.php');

// ✅ Instructor login check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'instructor') {
    header("Location: ../my_courses.php");
    exit;
}

$instructor_id = $_SESSION['user_id'];

// ✅ Fetch instructor's courses
$query = "SELECT * FROM courses WHERE instructor_id = $instructor_id";
$result = mysqli_query($conn, $query);
?>

<div class="container">
    <h2>My Courses</h2>

    <?php if($result && mysqli_num_rows($result) > 0){ ?>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Course Title</th>
                    <th>Mode</th>
                    <th>Duration</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['mode']); ?></td>
                        <td><?php echo htmlspecialchars($row['duration']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p style="text-align:center; color:red;">No courses assigned yet.</p>
    <?php } ?>
</div>

<style>
.container {
    max-width: 900px;
    margin: 40px auto;
    font-family: Arial, sans-serif;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

.custom-table {
    width: 100%;
    border-collapse: collapse;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.custom-table th, .custom-table td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: left;
}

.custom-table thead {
    background-color: #4CAF50;
    color: white;
    font-weight: bold;
}

.custom-table tbody tr:nth-child(even) {
    background-color: #f2f2f2;
}

.custom-table tbody tr:hover {
    background-color: #d1e7dd;
    cursor: pointer;
}
</style>

<?php include('../includes/footer.php'); ?>
