<?php

session_start();
$title = "Grammer";

include "inc/function.php"; 
HTMLhead($title);           

displaynav();

?>
<body>
<div class="category-container">

  <a href="A1-English1-Grammar.php" class="category-link">
    <img src="img/a1grammer1.png" alt="A1-Grammar" class="category-image"> 
  </a>

  <a href="A1-English2-Grammar.php" class="category-link">
    <img src="img/a1grammer2.png" alt="A1-Grammar" class="category-image"> 
  </a>

  <a href="A1-English3-Grammar.php" class="category-link">
    <img src="img/a1grammer3.png" alt="A1-Grammar" class="category-image"> 
  </a>

   <a href="B1-English1-Grammar.php" class="category-link">
    <img src="img/b1grammer1.png" alt="B1-Grammar" class="category-image"> 
  </a>

 <a href="B1-English2-Grammar.php" class="category-link">
    <img src="img/b1grammer2.png" alt="B1-Grammar" class="category-image"> 
  </a>

 <a href="B1-English3-Grammar.php" class="category-link">
    <img src="img/b1grammer3.png" alt="B1-Grammar" class="category-image"> 
  </a>

</div>
<?php HTMLfooter(); ?>
</body>
</html>  