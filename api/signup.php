<?php
require_once '../includes/db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if (!$data || !isset($data->name) || !isset($data->email) || !isset($data->username) || !isset($data->password)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit;
}

$name = $data->name;
$email = $data->email;
$username = $data->username;
$password = password_hash($data->password, PASSWORD_DEFAULT);

// Check if username or email already exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->execute([$username, $email]);
if ($stmt->fetch()) {
    echo json_encode(['status' => 'error', 'message' => 'Username or email already exists']);
    exit;
}

// Insert user
$stmt = $pdo->prepare("INSERT INTO users (name, email, username, password, created_at) VALUES (?, ?, ?, ?, NOW())");
if ($stmt->execute([$name, $email, $username, $password])) {
    echo json_encode(['status' => 'success', 'message' => 'User registered successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Registration failed']);
}
?>
