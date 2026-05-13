<?php
include('../includes/db.php');
include('../includes/header.php');

if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// Add Notice
if(isset($_POST['add_notice'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['notice_date'];
    mysqli_query($conn,"INSERT INTO notices (title,description,notice_date) VALUES ('$title','$desc','$date')");
}

// Delete Notice
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM notices WHERE notice_id='$id'");
}

// Fetch Notices
$notices = mysqli_query($conn,"SELECT * FROM notices ORDER BY notice_date DESC");
?>

<h2>Manage Notices</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Notice Title" required>
    <textarea name="description" placeholder="Notice Description" required></textarea>
    <input type="date" name="notice_date" required>
    <input type="submit" name="add_notice" value="Add Notice">
</form>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Date</th>
        <th>Action</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($notices)){ ?>
    <tr>
        <td><?php echo $row['notice_id']; ?></td>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['description']; ?></td>
        <td><?php echo $row['notice_date']; ?></td>
        <td>
            <a href="?delete=<?php echo $row['notice_id']; ?>" onclick="return confirm('Delete this notice?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<?php include('../includes/footer.php'); ?>
