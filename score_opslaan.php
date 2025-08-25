<?php
session_start();
include "inc/function.php";

if (!isset($_SESSION['userId'])) {
    http_response_code(401);
    echo "Niet ingelogd";
    exit();
}

$db = db_connect();
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo "Geen gegevens ontvangen";
    exit();
}

$userId = $_SESSION['userId'];
$name = $data['name'];
$subject = $data['subject'];
$score = $data['score'];
$date = $data['date'];

$stmt = $db->prepare("INSERT INTO scores (userId, name, subject, score, scoreDate) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issis", $userId, $name, $subject, $score, $date);
$stmt->execute();

echo "Score opgeslagen!";
