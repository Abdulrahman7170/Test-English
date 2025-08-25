<?php
session_start();
include "inc/function.php";

$title = "Feedback";

HTMLhead($title);           
displaynav();
$conn = db_connect();

$error = '';
$success = '';

// Formulier verwerken
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    if (empty($username)) {
        $error = "Gebruikersnaam is verplicht.";
    } else if ($rating < 1 || $rating > 10) {
        $error = "Kies een beoordeling tussen 1 en 10.";
    } else {
        // Review opslaan
        $stmt = $conn->prepare("INSERT INTO reviews (username, rating, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $username, $rating, $comment);

        if ($stmt->execute()) {
            $success = "Bedankt voor je review!";
        } else {
            $error = "Er ging iets mis. Probeer opnieuw.";
        }

        
    }
}


?>

<body>
    <div class="feedback-container">
        <h2 class="feedback-title">Give us feedback!</h2>

        <?php if ($error): ?>
            <div class="feedback-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="feedback-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" class="feedback-form">
            <label class="feedback-label">Name:</label>
            <input type="text" name="username" class="feedback-input" required>

            <label class="feedback-label">Beoordeling 1-10:</label>
            <select name="rating" class="feedback-select" required>
                <option value="">Rate the website from 1-10</option>
                <?php for ($i = 1; $i <= 10; $i++): ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                <?php endfor; ?>
            </select>

            <label class="feedback-label">Write your feedback here:</label>
            <textarea name="comment" class="feedback-textarea test" required></textarea>

            <input type="submit" name="submit" value="Verstuur review" class="login-button">
        </form>
    </div>
    <?php HTMLfooter(); ?>
</body>
</html>