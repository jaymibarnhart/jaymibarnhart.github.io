<!DOCTYPE html>
<html lang="en">

<!--Name: Jaymi Barnhart
Date: December 6th, 2026
Course: ISLT 7355 
Description: About -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" href="about.css">
    <link rel="shortcut icon" type="images/icon.png" href="icons8-maracas-48.png">
    <!-- Custom font used here -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">
    
</head>

<body>
    <?php include 'header.php'; ?>
 <h1>Who Am I?</h1>
    <main>
        <section id="hero">

    <div class="grid-container">
        <img src="jaymiheadshot.jpg" alt="Jaymi Barnhart Headshot" class="headshot-img grid-photo"
             srcset="jaymiheadshot.jpg 240w"
             sizes="(max-width: 600px) 240px, 480px">

        <div class="about-text grid-about">
            <h3>About Me</h3>
            <p>Hi I'm Jaymi! I am currently in my 6th year of teaching Middle School Spanish in the Lee's Summit area. I am currently working towards my Master's degree in "Technology In Schools" to learn more about the tech world and for more job flexibility within the school district. I also work part time at my church as our Worship Minister so I love to sing and play guitar but also use a lot of technology through that role as well.</p>
            <p>I love to read, craft, workout, drink coffee, play video games, and be around people! I am an extrovert through and through. My Spanish background comes from me being able to attend a bilingual elementary school from Kindergarten to 6th grade and I wouldn't trade it for the world. I grew up and attended this school in Iowa, but moved to Missouri for college, met my husband of seven years, and have been here ever since!</p>
        </div>

    
        <div class="video-wrapper grid-video">
            <video controls preload="metadata" class="resume-video">
                <source src="ResumeVideo.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>

        <div class="education-text grid-edu">
            <h3>Education</h3>
            <ul>
                <li>Bilingual from Elementary School and on</li>
                <li>East Marshall High School; 2016</li>
                <li>BSE Spanish Education; Missouri Western State University; 2020</li>
                <li>MS Technology in Schools; University of Missouri; will complete by 2027</li>
            </ul>
            <a href="Barnhartresume.pdf" class="resume-btn" target="_blank" rel="noopener noreferrer">Resume</a>
        </div>
    </div>
    </section>
</main>
<!-- Footer with Red Background Image -->
   <?php include 'footer.php'; ?>

</body>
</html> 