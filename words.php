<?php
session_start();
if (!isset($_SESSION['userId'])) {
    die("You must be logged in.");
}

$title = "Words";
include "inc/function.php"; 

HTMLhead($title);
displaynav();

$conn = db_connect();
$userId = $_SESSION['userId'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['word'])) {
        $word = trim($_POST['word']);
        if (!empty($word)) {
            $stmt = $conn->prepare("SELECT COUNT(*) FROM words WHERE userId = ? AND word = ?");
            $stmt->bind_param("is", $userId, $word);
            $stmt->execute();
            $stmt->bind_result($count);
            $stmt->fetch();
            $stmt->close();

            if ($count > 0) {
                $error = "You already saved this word.";
            } else {
                $stmt = $conn->prepare("INSERT INTO words (userId, word, clicked_at, notes) VALUES (?, ?, NOW(), '')");
                $stmt->bind_param("is", $userId, $word);
                $stmt->execute();
                $stmt->close();
            }
        }
    }

    if (isset($_POST['delete_id'])) {
        $deleteId = intval($_POST['delete_id']);
        $stmt = $conn->prepare("DELETE FROM words WHERE id = ? AND userId = ?");
        $stmt->bind_param("ii", $deleteId, $userId);
        $stmt->execute();
        $stmt->close();
    }

    if (isset($_POST['save_note'])) {
        $wordId = intval($_POST['word_id']);
        $note = trim($_POST['note']);
        $stmt = $conn->prepare("UPDATE words SET notes = ? WHERE id = ? AND userId = ?");
        $stmt->bind_param("sii", $note, $wordId, $userId);
        $stmt->execute();
        $stmt->close();
    }
}

$stmt = $conn->prepare("SELECT id, word, notes, clicked_at FROM words WHERE userId = ? ORDER BY clicked_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<body>
<div class="page-content">
  <h2 class="page-title">📘 Word Cards</h2>

  <?php if (isset($error)): ?>
    <p class="error-message"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="POST" class="add-word-form">
    <div class="input-container">
      <input type="text" name="word" placeholder="Enter a new word..." required>
      <button type="submit"><i class="fa-solid fa-plus"></i> Add</button>
    </div>
  </form>

  <div class="word-cards">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="flip-card">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <div class="word-text"><?= htmlspecialchars($row['word']) ?></div>
            </div>
            <div class="flip-card-back">
                 <button class="edit-button" onclick="showEditForm(<?= $row['id'] ?>)"><i class="fa-solid fa-pencil"></i></button>
              <div class="note-section" id="note-section-<?= $row['id'] ?>">
                <div class="note-text"><?= htmlspecialchars($row['notes'] ?: 'No note added.') ?></div>
               
              </div>

              <form method="POST" class="note-form" id="note-form-<?= $row['id'] ?>" style="display:none;">
                <input type="hidden" name="word_id" value="<?= $row['id'] ?>">
                <div class="input-container">
                    <input type="text" name="note" placeholder="Enter a note..." value="<?= htmlspecialchars($row['notes']) ?>" required>
                    <button type="submit" name="save_note">Save</button>
                </div>
              </form>

              <form method="POST" style="margin-top: 10px;">
                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                <button type="submit" class="delete-button">🗑️</button>
              </form>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>You have no saved words.</p>
    <?php endif; ?>
  </div>
</div>

<script>
function showEditForm(id) {
  document.getElementById('note-section-' + id).style.display = 'none';
  document.getElementById('note-form-' + id).style.display = 'block';
}
</script>

<?php
HTMLfooter();
$stmt->close();
$conn->close();
?>
</body>
</html>
