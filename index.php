<?php

session_start();
$title = "JAP Homepagina";

include "inc/function.php"; 
HTMLhead($title);           

displaynav();

?>
<body>
  

    <section class="hero">
        <div class="hero-text">
            <h1>Learn languages in a fun and easy way!</h1>
           <div class="hero-buttons">
    <?php if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] !== true): ?>
        <button class="begin-btn" onclick="window.location.href='register.php'">Start Now!</button>
    <?php endif; ?>
    <a href="contact.php"><button class="free-btn">Contact</button></a>
</div>

             
        </div>
        <img src="img/banner.png" alt="student learning language">
    </section>

    <section class="features">
        <div class="feature">
            <img src="img/1.png" alt="interactive lessons" class="feature-icon">
            <h3>Interactive lessen</h3>
            <p>Improve your listening, reading, writing, and speaking skills with interactive exercises.</p>
        </div>
        <div class="feature2">
            <img src="img/2.png" alt="Learning through play" class="feature-icon">
            <h3>Learning through play</h3>
            <p>Our fun activities and games help you learn languages in a natural way.</p>
        </div>
        <div class="feature3">
            <img src="img/3.png" alt="Made for all ages" class="feature-icon">
            <h3>Made for all ages</h3>
            <p>Our lessons are suitable for children, teenagers, and adults alike</p>
        </div>
    </section>
  
 <?php HTMLfooter(); ?>
  
</body>
</html> 
