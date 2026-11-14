<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$type = $_POST['type'] ?? 'materials';
$allowed_types = ['courses', 'materials', 'certificates'];

if (!in_array($type, $allowed_types)) {
    echo json_encode(['error' => 'Invalid upload type']);
    exit;
}

$upload_dir = UPLOADS_PATH . $type . '/';
$result = uploadFile($_FILES['file'], $upload_dir, ['pdf', 'docx', 'ppt', 'mp4', 'jpg', 'png'], 52428800);

if (isset($result['success'])) {
    echo json_encode(['success' => true, 'filename' => $result['filename'], 'path' => $result['path']]);
} else {
    echo json_encode(['error' => $result['error']]);
}
?>