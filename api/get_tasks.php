<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { http_response_code(401); exit; }

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY deadline ASC");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($tasks);