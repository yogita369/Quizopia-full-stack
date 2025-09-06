<?php
require_once '../includes/db.php';

header('Content-Type: application/json');

$quiz_id = $_GET['quiz_id'] ?? null;

if (!$quiz_id) {
    echo json_encode(['error' => 'Missing quiz_id']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll();

echo json_encode($questions);
?>
