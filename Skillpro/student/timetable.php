<?php
session_start();
include('../includes/db.php'); 
include('../includes/header.php');

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student'){
    echo "<p>Please login first as student.</p>";
    exit;
}

$timetable = [
    ["Monday", "09:00 - 11:00", "ICT Fundamentals"],
    ["Tuesday", "10:00 - 12:00", "Plumbing Basics"],
    ["Wednesday", "13:00 - 15:00", "Welding Techniques"],
    ["Thursday", "09:00 - 11:00", "ICT Fundamentals"],
    ["Friday", "10:00 - 12:00", "Plumbing Basics"]
];
?>

<h2 style="text-align:center; color:#333; margin-top:20px;">My Timetable</h2>

<style>
    table.timetable {
        width: 80%;
        margin: 20px auto;
        border-collapse: separate; /* separate rows for spacing */
        border-spacing: 0 10px;    /* vertical spacing between rows */
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }
    table.timetable th, table.timetable td {
        padding: 15px 20px; /* increased padding */
        text-align: center;
    }
    table.timetable th {
        background-color: #4CAF50;
        color: white;
        font-size: 16px;
        border-radius: 8px 8px 0 0; /* rounded top corners */
    }
    table.timetable td {
        background-color: #f9f9f9;
        font-size: 14px;
        border: 1px solid #ddd; /* border around each cell */
        border-radius: 4px;
    }
    table.timetable tr:nth-child(even) td {
        background-color: #e8f5e9;
    }
    table.timetable tr:hover td {
        background-color: #c8e6c9;
        transition: 0.3s;
    }
</style>


<table class="timetable">
    <tr>
        <th>Day</th>
        <th>Time</th>
        <th>Course</th>
    </tr>
    <?php foreach($timetable as $slot): ?>
    <tr>
        <td><?php echo $slot[0]; ?></td>
        <td><?php echo $slot[1]; ?></td>
        <td><?php echo $slot[2]; ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php
include('../includes/footer.php');
?>
