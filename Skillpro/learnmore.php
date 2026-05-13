<?php
session_start();
include('includes/db.php');      // Database connection
include('includes/header.php');  // Header with nav and CSS
?>

<!-- About Section -->
<section style="padding:50px 20px; text-align:center;">
    <h2 style="color:#004080;">About SkillPro Institute</h2>
    <p style="max-width:800px; margin:0 auto; font-size:1.1rem; line-height:1.6;">
        SkillPro Institute is a leading vocational training institute in Sri Lanka, 
        registered under the Tertiary and Vocational Education Commission (TVEC). 
        With branches in Colombo, Kandy, and Matara, we aim to empower youth and adults 
        with job-oriented skills and certifications to build a competent workforce.
    </p>
</section>

<!-- Courses Overview -->
<section style="padding:50px 20px; text-align:center; margin-top:20px;">

    <h2 style="color:#004080;">Courses We Offer</h2>
    <div style="display:flex; justify-content:center; flex-wrap:wrap; gap:20px; margin-top:30px;">
        <?php
        // Fetch courses from database
        $query = "SELECT * FROM courses";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo "
                <div style='background:#fff; padding:20px; border-radius:5px; width:250px;
                            box-shadow:0 0 10px rgba(0,0,0,0.1);'>
                    <h3 style='color:#004080;'>{$row['title']}</h3>
                    <p>{$row['description']}</p>
                    <p><strong>Mode:</strong> {$row['mode']} | <strong>Fee:</strong> Rs. {$row['fee']}</p>
                    <a href='course_details.php?id={$row['course_id']}' 
                       style='padding:8px 15px; background:#004080; color:#fff; text-decoration:none; border-radius:5px; display:inline-block; margin-top:10px;'>
                       View Details
                    </a>
                </div>";
            }
        } else {
            echo "<p>No courses available right now.</p>";
        }
        ?>
    </div>
</section>

<!-- Why Choose Us -->
<section style="padding:0px 20px; text-align:center; margin-top:20px;">

    <h2 style="color:#004080;">Why Choose SkillPro?</h2>
    <ul style="list-style:none; max-width:600px; margin:20px auto; padding:0; text-align:left; font-size:1.1rem;">
        <li>✔ TVEC-recognized certifications</li>
        <li>✔ Online & On-site learning modes</li>
        <li>✔ Experienced and qualified instructors</li>
        <li>✔ Student portal with schedules, materials & notices</li>
    </ul>
</section>

<!-- Quick Links -->
<section style="padding:100px ; text-align:center; margin-top:20px;">

    <h2 style="color:#004080;">Get Started Today</h2>
    <p>Register online, explore our training programs, or get in touch with us.</p>
    <a href="register.php" style="padding:10px 20px; background:#004080; color:#fff; 
       text-decoration:none; border-radius:5px; margin-right:10px;">Register</a>
    <a href="contact.php" style="padding:10px 20px; background:#ff9900; color:#fff; 
       text-decoration:none; border-radius:5px;">Contact Us</a>
</section>

<?php include('includes/footer.php'); ?>


