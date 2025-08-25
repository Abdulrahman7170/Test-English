<?php

session_start();
$title = "Categories";

include "inc/function.php"; 
HTMLhead($title);           

displaynav();

?>
<body>
<div class="category-container">

  <a href="A1-English1-Listening.php" class="category-link">
    <img src="img/listeningpracticea1.png" alt="A1-Listening" class="category-image"> 
  </a>

  <a href="A1-English2-Listening.php" class="category-link">
    <img src="img/Englishlisteninga1.png" alt="A1-Listening" class="category-image"> 
  </a>

  <a href="A1-English3-Listening.php" class="category-link">
    <img src="img/listeningtest.png" alt="A1-Listening" class="category-image"> 
  </a>

  <a href="B1-English1-Listening.php" class="category-link">
    <img src="img/b1listening.png" alt="B1-Listening" class="category-image"> 
  </a>

 <a href="B1-English2-Listening.php" class="category-link">
    <img src="img/b1listening2.png" alt="B1-Listening" class="category-image"> 
 </a>

<a href="B1-English3-Listening.php" class="category-link">
    <img src="img/b1listening3.png" alt="B1-Listening" class="category-image"> 
</a>

</div>
<?php HTMLfooter(); ?>

</body>
</html>  