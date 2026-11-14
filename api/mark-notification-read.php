<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$notif_id = (int)($_GET['id'] ?? 0);

if ($notif_id) {
    $db = Database::getInstance();
    $db->update('notifications', ['is_read' => 1], 'id = ? AND user_id = ?', [$notif_id, $_SESSION['user_id']]);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid notification ID']);
}
?>