<?php include('includes/header.php'); include('includes/db.php'); ?>


<h2>Contact Us</h2>
<form method="post">
    <input type="text" name="name" placeholder="Your Name" required><br>
    <input type="email" name="email" placeholder="Your Email" required><br>
    <textarea name="message" placeholder="Your Inquiry" required></textarea><br>
    <button type="submit" name="submit">Send</button>
</form>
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
<?php
if (isset($_POST['submit'])) {
    $n=$_POST['name']; $e=$_POST['email']; $m=$_POST['message'];
    mysqli_query($conn, "INSERT INTO inquiries(name,email,message) VALUES('$n','$e','$m')");
    echo "<p style='color:green;'>Inquiry submitted!</p>";
}
?>

<?php include('includes/footer.php'); ?>
