<?php
require_once '../includes/db.php';

header('Content-Type: application/json');

$subject_id = $_GET['subject_id'] ?? null;
$class_id = $_GET['class_id'] ?? null;

if (!$subject_id || !$class_id) {
    echo json_encode(['error' => 'Missing subject_id or class_id']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM chapters WHERE subject_id = ? AND class_id = ?");
$stmt->execute([$subject_id, $class_id]);
$chapters = $stmt->fetchAll();

echo json_encode($chapters);
?>
