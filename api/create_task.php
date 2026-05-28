<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { http_response_code(401); exit; }

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION['user_id'];
$title = $data['title'];
$description = $data['description'] ?? '';
$deadline = $data['deadline'];

$stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description, deadline) VALUES (?, ?, ?, ?)");
$stmt->execute([$user_id, $title, $description, $deadline]);
echo json_encode(['success' => true, 'task_id' => $pdo->lastInsertId()]);