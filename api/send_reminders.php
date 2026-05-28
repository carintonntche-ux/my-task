<?php
require_once '../config.php';
require_once '../vendor/autoload.php';  // PHPMailer
require_once '../email_config.php';      // Our email settings

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user's email and name
$stmt = $pdo->prepare("SELECT email, name FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo json_encode(['error' => 'User not found']);
    exit;
}

// Find tasks due within next hour that haven't had reminders sent
$now = date('Y-m-d H:i:s');
$oneHourLater = date('Y-m-d H:i:s', strtotime('+1 hour'));

$stmt = $pdo->prepare("
    SELECT * FROM tasks 
    WHERE user_id = ? 
    AND deadline BETWEEN ? AND ? 
    AND status != 'completed' 
    AND reminder_sent = 0
");
$stmt->execute([$user_id, $now, $oneHourLater]);
$tasks = $stmt->fetchAll();

$sentCount = 0;
$errors = [];

foreach ($tasks as $task) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = SMTP_ENCRYPTION;
        $mail->Port       = SMTP_PORT;
        
        // Optional: Disable SSL verification for testing only
        // $mail->SMTPOptions = array(
        //     'ssl' => array(
        //         'verify_peer' => false,
        //         'verify_peer_name' => false,
        //         'allow_self_signed' => true
        //     )
        // );
        
        // Recipients
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($user['email'], $user['name']);
        
        // Format deadline nicely
        $deadlineFormatted = date('F j, Y \a\t g:i A', strtotime($task['deadline']));
        
        // Email content
        $mail->isHTML(false);  // Plain text email
        $mail->Subject = "🔔 Reminder: Task '{$task['title']}' is due soon";
        $mail->Body    = "Hello {$user['name']},\n\n";
        $mail->Body   .= "This is a reminder that your task is due soon.\n\n";
        $mail->Body   .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $mail->Body   .= "📌 TASK DETAILS:\n";
        $mail->Body   .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $mail->Body   .= "Title: {$task['title']}\n";
        $mail->Body   .= "Due Date: {$deadlineFormatted}\n";
        $mail->Body   .= "Description: " . ($task['description'] ?: 'No description provided') . "\n";
        $mail->Body   .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        $mail->Body   .= "Log in to manage your tasks:\n";
        $mail->Body   .= SITE_URL . "\n\n";
        $mail->Body   .= "Good luck! 🚀\n";
        $mail->Body   .= "— Task Manager System";
        
        $mail->send();
        
        // Mark reminder as sent
        $update = $pdo->prepare("UPDATE tasks SET reminder_sent = 1 WHERE id = ?");
        $update->execute([$task['id']]);
        
        $sentCount++;
        
        // Log success (optional)
        error_log("Reminder sent for task ID: {$task['id']} to {$user['email']}");
        
    } catch (Exception $e) {
        $errors[] = "Task ID {$task['id']}: " . $mail->ErrorInfo;
        error_log("Email failed for task {$task['id']}: " . $mail->ErrorInfo);
    }
}

// Return response
echo json_encode([
    'success' => true,
    'processed' => count($tasks),
    'sent' => $sentCount,
    'errors' => $errors
]);