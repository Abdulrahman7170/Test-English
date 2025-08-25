<?php
session_start();
include "inc/function.php";
HTMLhead("Mijn Scores");
displaynav();

// Check of gebruiker is ingelogd
if (!isset($_SESSION['userId']) || !isset($_SESSION['user'])) {
    echo "Je bent niet ingelogd.";
    exit();
}

$db = db_connect();
$userId = $_SESSION['userId'];
$userName = $_SESSION['user'];

// ✅ Verwerk verwijderen van score
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_score_id'])) {
    $scoreId = intval($_POST['delete_score_id']);
    $stmt = $db->prepare("DELETE FROM scores WHERE id = ? AND userId = ?");
    $stmt->bind_param("ii", $scoreId, $userId);
    $stmt->execute();
}

// ✅ Scores opnieuw ophalen na eventuele verwijdering
$stmt = $db->prepare("SELECT id, name, subject, score, scoreDate FROM scores WHERE userId = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="myscores-container">
    <h2 class="myscores-title">Mijn Scores</h2>
    <p class="myscores-welcome">Welkom terug, <strong><?= htmlspecialchars($userName) ?></strong>!</p>

    <table class="myscores-table" border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Testnaam</th>
            <th>Vak</th>
            <th>Score</th>
            <th>Datum</th>
            <th>Verwijder</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= htmlspecialchars($row['score']) ?></td>
            <td><?= htmlspecialchars($row['scoreDate']) ?></td>
            <td>
                <form method="POST" onsubmit="return confirm('Weet je zeker dat je deze score wilt verwijderen?');" style="display:inline;">
                    <input type="hidden" name="delete_score_id" value="<?= $row['id'] ?>">
                    <button type="submit" style="border:none;background:none;color:red;cursor:pointer;">❌</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<form method="POST" action="verwijder_scores.php" onsubmit="return confirm('Weet je zeker dat je alle scores wilt verwijderen?');">
    <button type="submit" class="myscores-delete-button">Verwijder al mijn scores</button>
</form>

<?php HTMLfooter(); ?>
