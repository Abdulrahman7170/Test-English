<?php
require_once 'inc/function.php';
session_start();

HTMLhead("Mijn Scores");
displaynav();

$level = isset($_GET['level']) ? $_GET['level'] : '';
$books = getBooksByLevel($level);
?>

<body>


<form method="get" class="category-container" style="flex-direction: column; align-items: center;">
    <label style="font-weight: bold; margin-bottom: 10px;">Filter by Level:
        <select name="level" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="A1" <?= $level == 'A1' ? 'selected' : '' ?>>A1</option>
            <option value="A2" <?= $level == 'A2' ? 'selected' : '' ?>>A2</option>
            <option value="B1" <?= $level == 'B1' ? 'selected' : '' ?>>B1</option>
        </select>
    </label>
</form>


<div class="category-container">
    <?php foreach ($books as $book): ?>
        <a href="book.php?id=<?= $book['id'] ?>" class="category-link">
            <img src="<?= htmlspecialchars($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="category-image">
            <div style="text-align:center; font-weight: 600; margin-top: 10px; color: #2d3a4a;">
                <?= htmlspecialchars($book['title']) ?> (<?= $book['level'] ?>)
            </div>
        </a>
    <?php endforeach; ?>
</div>
<?php HTMLfooter(); ?>
</body>
</html>
