<?php
session_start();
include('includes/db.php');      
include('includes/header.php');  
?>

<style>
body { font-family: Arial, sans-serif; margin:0; padding:0; background:#f9f9f9; }
h1 { color: #004080; text-align:center; margin-top:20px; }
.notice-container { max-width: 900px; margin: 20px auto; }
.notice-card { border: 1px solid #ccc; border-radius: 10px; padding: 15px; background:white; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: transform 0.2s; }
.notice-card:hover { transform: translateY(-3px); box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
.notice-card h2 { color: #004080; margin-bottom: 5px; }
.notice-card p { font-size: 14px; margin: 5px 0; }
.notice-card .meta { font-size: 12px; color: gray; margin-top: 5px; }
.notice-card .meta b { color:#333; }
footer { background: #004080; color: white; text-align: center; padding: 15px 0; margin-top: 20px; }

body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.notice-container {
    flex: 1; 
}

</style>

<h1>Notices & Announcements</h1>
<div class="notice-container">
<?php

$query = "SELECT n.*, u.first_name, u.last_name 
          FROM notices n
          LEFT JOIN users u ON n.author_id = u.user_id
          WHERE n.status='active' AND (n.expires_at >= CURDATE() OR n.expires_at IS NULL)
          ORDER BY n.published_at DESC";

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    while ($notice = mysqli_fetch_assoc($result)) {
        $author = !empty($notice['first_name']) ? $notice['first_name'].' '.$notice['last_name'] : 'Admin';
        $expires = !empty($notice['expires_at']) ? $notice['expires_at'] : 'No expiry';

        echo "<div class='notice-card'>";
        echo "<h2>".htmlspecialchars($notice['title'])."</h2>";
        echo "<p>".htmlspecialchars($notice['content'])."</p>";
        echo "<p class='meta'>
                <b>Category:</b> ".htmlspecialchars($notice['category'])." | 
                <b>Branch:</b> ".htmlspecialchars($notice['branch'])." | 
                <b>Published:</b> ".htmlspecialchars($notice['published_at'])." | 
                <b>Expires:</b> $expires
              </p>";
        echo "<p class='meta'><b>Author:</b> ".htmlspecialchars($author)."</p>";
        echo "</div>";
    }
} else {
    echo "<p style='text-align:center;'>No active notices available currently.</p>";
}
?>
</div>

<?php
include('includes/footer.php');
?>
