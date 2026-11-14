<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['volunteer', 'staff', 'student']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . 'volunteer/my-courses.php');
}

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];
$course_id = (int)($_POST['course_id'] ?? 0);
$module_id = (int)($_POST['module_id'] ?? 0);

if (!$course_id || !$module_id) {
    setAlert('Invalid request.', 'error');
    redirect(BASE_URL . 'volunteer/course-learn.php?id=' . $course_id);
}

// Verify lesson belongs to this course
$lesson = $db->fetch("SELECT * FROM modules WHERE id = ? AND course_id = ?", [$module_id, $course_id]);
if (!$lesson) {
    setAlert('Lesson not found in this course.', 'error');
    redirect(BASE_URL . 'volunteer/course-learn.php?id=' . $course_id);
}

// Get or create the enrollment record (needed for module_progress.enrollment_id)
$enrollment = $db->fetch("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?", [$user_id, $course_id]);
if (!$enrollment) {
    $enrollment_id = $db->insert('enrollments', [
        'user_id' => $user_id,
        'course_id' => $course_id,
        'progress_percent' => 0,
        'enrolled_at' => date('Y-m-d H:i:s')
    ]);
} else {
    $enrollment_id = $enrollment['id'];
}

// Mark lesson as complete (insert or update)
// module_progress columns: enrollment_id, module_id, is_completed, completed_at, time_spent_minutes
$existing = $db->fetch("SELECT * FROM module_progress WHERE enrollment_id = ? AND module_id = ?", [$enrollment_id, $module_id]);
if ($existing) {
    $db->update('module_progress', [
        'is_completed' => 1,
        'completed_at' => date('Y-m-d H:i:s')
    ], 'id = ?', [$existing['id']]);
} else {
    $db->insert('module_progress', [
        'enrollment_id' => $enrollment_id,
        'module_id' => $module_id,
        'is_completed' => 1,
        'completed_at' => date('Y-m-d H:i:s')
    ]);
}

// ===== CRITICAL: Recalculate overall progress =====
$total_lessons = $db->fetch("SELECT COUNT(*) as count FROM modules WHERE course_id = ?", [$course_id])['count'] ?? 0;
$completed_lessons = $db->fetch("
    SELECT COUNT(*) as count FROM module_progress lp
    JOIN modules l ON lp.module_id = l.id
    WHERE lp.enrollment_id = ? AND l.course_id = ? AND lp.is_completed = 1
", [$enrollment_id, $course_id])['count'] ?? 0;

$progress_percent = ($total_lessons > 0) ? round(($completed_lessons / $total_lessons) * 100) : 0;

// Update enrollments
$update_data = [
    'progress_percent' => $progress_percent
];
if ($progress_percent >= 100 && empty($enrollment['status'])) {
    $update_data['status'] = 'completed';
    $update_data['completed_at'] = date('Y-m-d H:i:s');
}
$db->update('enrollments', $update_data, 'id = ?', [$enrollment['id']]);

setAlert('Lesson completed! Course progress: ' . $progress_percent . '%', 'success');
redirect(BASE_URL . 'volunteer/course-learn.php?id=' . $course_id . '&lesson=' . $module_id);
