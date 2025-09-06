<?php
require_once '../includes/db.php';

header('Content-Type: application/json');

$question_id = $_GET['question_id'] ?? null;

if (!$question_id) {
    echo json_encode(['error' => 'Missing question_id']);
    exit;
}

$stmt = $pdo->prepare("SELECT id, option_text, is_correct FROM options WHERE question_id = ?");
$stmt->execute([$question_id]);
$options = $stmt->fetchAll();

echo json_encode($options);
?>
