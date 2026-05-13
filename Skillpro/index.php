<?php
session_start();
include('includes/db.php');
include('includes/header.php');
?>

<!-- Hero Section with overlay text -->
<section class="hero-banner" style="position:relative; text-align:center; color:#fff; height:500px; background:url('assets/images/11.jpg') no-repeat center center/cover;">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%);">
        <h1 style="font-size:48px; color:#fff; text-shadow: 2px 2px 4px rgba(0,0,0,0.7);">Welcome to SkillPro Institute</h1>
        <p style="font-size:18px; color:#fff; text-shadow: 1px 1px 3px rgba(0,0,0,0.7);">
            Empowering Sri Lankan youth through Technical and Vocational Education
        </p>
        <a href="learnmore.php" 
           style="padding:10px 20px; background:#004080; color:#fff; text-decoration:none; border-radius:5px;">
           Learn More
        </a>
    </div>
</section>

<!-- About Section with dark background and spacing -->
<section class="about-skillpro" style="padding:60px 20px; background:#333; text-align:center; color:#fff; min-height:300px;">
    <h2 style="color:#ffcc00;">About SkillPro</h2>
    <p style="max-width:700px; margin:20px auto 0 auto; line-height:1.6;">
        SkillPro Institute is a reputed vocational training institute registered under TVEC Sri Lanka. </p>
      <p>  We offer ICT, Plumbing, Welding, Hotel Management and many more job-oriented programs.</p>
    </p>
    <p> Branches - Colombo | Kandy | Mathara
</p>
</section>



<?php include('includes/footer.php'); ?>
