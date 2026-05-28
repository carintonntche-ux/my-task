<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { http_response_code(401); exit; }

$data = json_decode(file_get_contents('php://input'), true);
$task_id = $data['id'];
$user_id = $_SESSION['user_id'];

$fields = [];
$params = [];
if (isset($data['title'])) { $fields[] = "title = ?"; $params[] = $data['title']; }
if (isset($data['description'])) { $fields[] = "description = ?"; $params[] = $data['description']; }
if (isset($data['deadline'])) { $fields[] = "deadline = ?"; $params[] = $data['deadline']; $fields[] = "reminder_sent = 0"; } // reset reminder
if (isset($data['status'])) { $fields[] = "status = ?"; $params[] = $data['status']; }

$params[] = $task_id;
$params[] = $user_id;
$sql = "UPDATE tasks SET " . implode(", ", $fields) . " WHERE id = ? AND user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
echo json_encode(['success' => true]);