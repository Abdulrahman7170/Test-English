<?php
session_start();
include "inc/function.php";

if (!isset($_SESSION['userId'])) {
    echo "Niet ingelogd.";
    exit();
}

$db = db_connect();
$userId = $_SESSION['userId'];

// Verwijder alle scores van deze gebruiker
$stmt = $db->prepare("DELETE FROM scores WHERE userId = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();

// Terug naar mijn_scores.php met melding
header("Location: mijn_scores.php");
exit();
