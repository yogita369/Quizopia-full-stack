<?php
require_once '../includes/db.php';

$quiz_id = $_GET['quiz_id'];

$stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$finalData = [];

foreach ($questions as $question) {
    $question_id = $question['id'];

    $stmt2 = $pdo->prepare("SELECT id, option_text, is_correct FROM options WHERE question_id = ?");
    $stmt2->execute([$question_id]);
    $options = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    $finalData[] = [
        'question_id' => $question['id'],
        'question_text' => $question['question_text'],
        'options' => $options
    ];
}
echo json_encode($finalData);
?>
