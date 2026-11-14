<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (!$auth->isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$module_id = $input['module_id'] ?? 0;
$course_id = $input['course_id'] ?? 0;

$db = Database::getInstance();

// Mark lesson as completed
$exists = $db->fetch("SELECT id FROM module_progress WHERE user_id = ? AND module_id = ?", [$_SESSION['user_id'], $module_id]);

if (!$exists) {
    $db->insert('module_progress', [
        'user_id' => $_SESSION['user_id'],
        'module_id' => $module_id,
        'is_completed' => 1,
        'completed_at' => date('Y-m-d H:i:s')
    ]);
}

// Update course progress
updateCourseProgress($_SESSION['user_id'], $course_id);
$progress = getUserCourseProgress($_SESSION['user_id'], $course_id);

echo json_encode(['success' => true, 'progress' => $progress['progress_percentage']]);
?>