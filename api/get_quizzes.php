<?php
require_once '../includes/db.php';

header('Content-Type: application/json');

$class_id   = $_GET['class_id'] ?? null;
$subject_id = $_GET['subject_id'] ?? null;
$chapter_id = $_GET['chapter_id'] ?? null;
$topic_id   = $_GET['topic_id'] ?? null;

// Validate required params
if (!$class_id || !$subject_id) {
    echo json_encode(['error' => 'Missing class_id or subject_id']);
    exit;
}

$query = "SELECT * FROM quizzes WHERE subject_id = ? AND class_id = ?";
$params = [$subject_id, $class_id];

// Optional topic/chapter filter
if (!empty($topic_id)) {
    $query .= " AND topic_id = ?";
    $params[] = $topic_id;
} elseif (!empty($chapter_id)) {
    $query .= " AND chapter_id = ?";
    $params[] = $chapter_id;
}

try {
    $stmt = $pdo->prepare($query);   
    $stmt->execute($params);
    $quizzes = $stmt->fetchAll();

    echo json_encode($quizzes);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
