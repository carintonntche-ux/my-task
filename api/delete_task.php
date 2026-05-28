<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { http_response_code(401); exit; }

$data = json_decode(file_get_contents('php://input'), true);
$task_id = $data['id'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$task_id, $user_id]);
echo json_encode(['success' => true]);