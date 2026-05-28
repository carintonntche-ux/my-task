<?php
session_start();
date_default_timezone_set('UTC');

$host = 'localhost';
$dbname = 'task_system';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Email configuration (adjust for your mail server)
define('EMAIL_FROM', 'noreply@tasksystem.com');
define('SITE_URL', 'http://localhost/task_system/');
?>