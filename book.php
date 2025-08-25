<?php
include 'inc/function.php'; 
$conn = db_connect();
session_start();
HTMLhead($title);
displaynav();

if (isset($_GET['id'])) {
    $book_id = intval($_GET['id']);
    $conn = db_connect();

    $stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();

    $conn->close();
} else {
    $book = null;
}
?>

<body>

<div class="book-detail">
    <?php if ($book): ?>
        <h1><?php echo htmlspecialchars($book['title']); ?></h1>
        <p><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
       <?php echo splitContentToSpans($book['content']); ?>

    <?php else: ?>
        <p>Book not found or ID missing.</p>
    <?php endif; ?>
</div>


<script>
function saveWord(span) {
    const word = span.innerText;

    fetch('words.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'word=' + encodeURIComponent(word)
    }).then(response => {
        if (response.ok) {
            console.log("the word saved:", word);
        } else {
            console.error("Failed to save the word..");
        }
    });
}

</script>
<?php HTMLfooter(); ?>

</body>
</html>
</body>