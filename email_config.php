<?php
// email_config.php - Email configuration settings

// Choose ONE option below and comment out the other

// ==============================================
// OPTION A: Gmail SMTP (For real emails)
// ==============================================
/*
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');        // Your Gmail address
define('SMTP_PASS', 'your-16-character-app-password'); // App password (not regular password)
define('SMTP_FROM', 'your-email@gmail.com');
define('SMTP_FROM_NAME', 'Task Manager System');
define('SMTP_ENCRYPTION', 'tls');
*/

// ==============================================
// OPTION B: Mailtrap (For testing - no real emails)
// ==============================================
define('SMTP_HOST', 'sandbox.smtp.mailtrap.io');
define('SMTP_PORT', 2525);
define('SMTP_USER', 'your-mailtrap-username');     // From Mailtrap dashboard
define('SMTP_PASS', 'your-mailtrap-password');     // From Mailtrap dashboard
define('SMTP_FROM', 'noreply@tasksystem.com');
define('SMTP_FROM_NAME', 'Task Manager System');
define('SMTP_ENCRYPTION', 'tls');
?>