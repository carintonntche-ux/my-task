<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Task Manager - Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <header>
            <h1>Task Manager</h1>
            <div class="user-info">
                Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </header>

        <div class="task-form-container">
            <h2>Add New Task</h2>
            <form id="taskForm">
                <input type="hidden" id="taskId" value="">
                <input type="text" id="title" placeholder="Task Title" required>
                <textarea id="description" placeholder="Description (optional)"></textarea>
                <input type="datetime-local" id="deadline" required>
                <button type="submit" id="submitBtn">Create Task</button>
            </form>
        </div>

        <div class="tasks-container">
            <h2>My Tasks</h2>
            <div id="tasksList" class="tasks-grid">
                <div class="loading">Loading tasks...</div>
            </div>
        </div>
    </div>

    <audio id="alarmSound" preload="auto">
        <source src="https://www.soundjay.com/misc/sounds/bell-ringing-05.mp3" type="audio/mpeg">
    </audio>

    <script src="script.js"></script>
</body>
</html>