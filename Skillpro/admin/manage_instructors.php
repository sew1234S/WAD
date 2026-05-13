<?php
include('../includes/db.php');
include('../includes/header.php');

if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// Add Instructor
if(isset($_POST['add_instructor'])){
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn,"INSERT INTO users (fullname,email,password,role) VALUES ('$name','$email','$password','instructor')");
}

// Delete Instructor
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM users WHERE user_id='$id' AND role='instructor'");
}

$instructors = mysqli_query($conn,"SELECT * FROM users WHERE role='instructor'");
?>

<h2>Manage Instructors</h2>

<form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="submit" name="add_instructor" value="Add Instructor">
</form>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Action</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($instructors)){ ?>
    <tr>
        <td><?php echo $row['user_id']; ?></td>
        <td><?php echo $row['fullname']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td>
            <a href="?delete=<?php echo $row['user_id']; ?>" onclick="return confirm('Delete this instructor?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<?php include('../includes/footer.php'); ?>
