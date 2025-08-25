<?php

session_start();
$title = "Grammer";

include "inc/function.php"; 
HTMLhead($title);           

displaynav();

?>
<body>
<div class="category-container">

  <a href="Exams-Listening-A1.php" class="category-link">  <!--Listening-A1-->
    <img src="img/exam1.png" alt="A1-Exams" class="category-image"> 
  </a>
   <a href="Exams-Listening-B1.php " class="category-link"> <!--Listening-B1-->
    <img src="img/exam2.png" alt="A1-Exams" class="category-image"> 
  </a>
  <a href="Exams-Grammar-A1.php" class="category-link"> <!--Grammar-A1-->
    <img src="img/exam3.png" alt="B1-Exams" class="category-image"> 
  </a>

  <a href="Exams-Grammar-B1.php" class="category-link"> <!--Grammar-B1--> 
    <img src="img/exam4.png" alt="B1-Exams" class="category-image"> 
  </a>

</div>
<?php HTMLfooter(); ?>
</body>
</html> 