<?php
session_start();
include('includes/db.php');
include('includes/header.php');

$created_by = $_SESSION['user_id'] ?? 1; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $event_type  = mysqli_real_escape_string($conn, $_POST['event_type']);
    $event_date  = mysqli_real_escape_string($conn, $_POST['event_date']);
    $event_time  = mysqli_real_escape_string($conn, $_POST['event_time']);
    $batch_id    = !empty($_POST['batch_id']) ? mysqli_real_escape_string($conn, $_POST['batch_id']) : NULL;
    $branch      = mysqli_real_escape_string($conn, $_POST['branch']);
    $status      = mysqli_real_escape_string($conn, $_POST['status']);

    if(isset($_POST['add_event'])){
        $sql = "INSERT INTO events (title, description, event_type, event_date, event_time, batch_id, branch, created_by, status)
                VALUES ('$title','$description','$event_type','$event_date','$event_time','$batch_id','$branch','$created_by','$status')";
        if(!mysqli_query($conn, $sql)){
            die("Insert failed: " . mysqli_error($conn));
        }
    }

    if(isset($_POST['update_event'])){
        $event_id = mysqli_real_escape_string($conn, $_POST['event_id']);
        $sql = "UPDATE events SET title='$title', description='$description', event_type='$event_type',
                event_date='$event_date', event_time='$event_time', batch_id='$batch_id', branch='$branch', status='$status'
                WHERE event_id='$event_id'";
        if(!mysqli_query($conn, $sql)){
            die("Update failed: " . mysqli_error($conn));
        }
    }
}


if(isset($_GET['delete'])){
    $event_id = mysqli_real_escape_string($conn, $_GET['delete']);
    if(!mysqli_query($conn, "DELETE FROM events WHERE event_id='$event_id'")){
        die("Delete failed: " . mysqli_error($conn));
    }
}


$edit_title = $edit_description = $edit_type = $edit_date = $edit_time = $edit_batch = $edit_branch = $edit_status = "";
$edit_id = 0;
if(isset($_GET['edit'])){
    $edit_id = mysqli_real_escape_string($conn, $_GET['edit']);
    $res = mysqli_query($conn, "SELECT * FROM events WHERE event_id='$edit_id'");
    if(!$res){
        die("Edit query failed: " . mysqli_error($conn));
    }
    if($row = mysqli_fetch_assoc($res)){
        $edit_title = $row['title'] ?? '';
        $edit_description = $row['description'] ?? '';
        $edit_type = $row['event_type'] ?? '';
        $edit_date = $row['event_date'] ?? '';
        $edit_time = $row['event_time'] ?? '';
        $edit_batch = $row['batch_id'] ?? '';
        $edit_branch = $row['branch'] ?? '';
        $edit_status = $row['status'] ?? '';
    }
}


$events = mysqli_query($conn, "SELECT e.*, u.username FROM events e LEFT JOIN users u ON e.created_by=u.user_id ORDER BY e.event_date DESC");
if(!$events){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<h2>Manage Events</h2>
<form method="post">
    <input type="hidden" name="event_id" value="<?= $edit_id ?>">
    Title: <input type="text" name="title" value="<?= htmlspecialchars($edit_title) ?>" required><br><br>
    Description: <textarea name="description"><?= htmlspecialchars($edit_description) ?></textarea><br><br>
    Type:
    <select name="event_type" required>
        <?php foreach(['class','exam','workshop','holiday','seminar','job_fair'] as $t): ?>
            <option value="<?= $t ?>" <?= ($edit_type==$t)?'selected':'' ?>><?= $t ?></option>
        <?php endforeach; ?>
    </select><br><br>
    Date: <input type="date" name="event_date" value="<?= $edit_date ?>" required><br><br>
    Time: <input type="time" name="event_time" value="<?= $edit_time ?>"><br><br>
    Batch ID: <input type="number" name="batch_id" value="<?= $edit_batch ?>"><br><br>
    Branch:
    <select name="branch" required>
        <?php foreach(['Colombo','Kandy','Matara','all'] as $b): ?>
            <option value="<?= $b ?>" <?= ($edit_branch==$b)?'selected':'' ?>><?= $b ?></option>
        <?php endforeach; ?>
    </select><br><br>
    Status:
    <select name="status" required>
        <?php foreach(['upcoming','ongoing','completed'] as $s): ?>
            <option value="<?= $s ?>" <?= ($edit_status==$s)?'selected':'' ?>><?= $s ?></option>
        <?php endforeach; ?>
    </select><br><br>
    <button type="submit" name="<?= ($edit_id>0)?'update_event':'add_event' ?>">
        <?= ($edit_id>0)?'Update Event':'Add Event' ?>
    </button>
</form>

<h3>All Events</h3>
<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>ID</th><th>Title</th><th>Type</th><th>Date</th><th>Time</th><th>Batch</th><th>Branch</th><th>Status</th><th>Created By</th><th>Action</th>
</tr>
<?php while($row = mysqli_fetch_assoc($events)): ?>
<tr>
    <td><?= $row['event_id'] ?? '' ?></td>
    <td><?= htmlspecialchars($row['title'] ?? '') ?></td>
    <td><?= htmlspecialchars($row['event_type'] ?? '') ?></td>
    <td><?= $row['event_date'] ?? '' ?></td>
    <td><?= $row['event_time'] ?? '' ?></td>
    <td><?= $row['batch_id'] ?? '' ?></td>
    <td><?= htmlspecialchars($row['branch'] ?? '') ?></td>
    <td><?= htmlspecialchars($row['status'] ?? '') ?></td>
    <td><?= htmlspecialchars($row['username'] ?? '') ?></td>
    <td>
        <a href="?edit=<?= $row['event_id'] ?? '' ?>">Edit</a> | 
        <a href="?delete=<?= $row['event_id'] ?? '' ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
<style>
    body {
       
    
        background-size: cover;  
        background-repeat: no-repeat;
        background-attachment: fixed; 
        font-family: Arial, sans-serif;
    }

    form {
        background: rgba(255, 255, 255, 0.8); 
        padding: 20px;
        max-width: 500px;
        margin: 50px auto;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }

    input, textarea, button {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    button {
        background-color: #28a745;
        color: white;
        border: none;
        cursor: pointer;
    }

    button:hover {
        background-color: #218838;
    }
    </style>

<?php include('includes/footer.php'); ?>
