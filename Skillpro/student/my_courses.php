<?php
session_start();
include('../includes/db.php');
include('../includes/header.php');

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
?>

<div class="container">
    <h2>My Registered Courses</h2>

    <?php if(mysqli_num_rows($result) > 0){ ?>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Course Title</th>
                    <th>Mode</th>
                    <th>Duration</th>
                    <th>Batch Code</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['mode']; ?></td>
                        <td><?php echo $row['duration']; ?></td>
                        <td><?php echo $row['batch_code']; ?></td>
                        <td><?php echo $row['start_date']; ?></td>
                        <td><?php echo $row['end_date']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p>You have not registered for any courses yet.</p>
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
