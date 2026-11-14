<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/certificate-generator.php';

$auth->requireLogin();

$db = Database::getInstance();
$certificate_id = (int)($_GET['id'] ?? 0);
$user_role = $_SESSION['user_role'] ?? '';

// Build query - admins can download any certificate, users can only download their own
if ($user_role == 'super_admin') {
    $certificate = $db->fetch("
        SELECT c.*, CONCAT(u.first_name, ' ', u.last_name) as full_name, u.email, co.title as course_title
        FROM certificates c
        JOIN users u ON c.user_id = u.id
        JOIN courses co ON c.course_id = co.id
        WHERE c.id = ?
    ", [$certificate_id]);
} else {
    $certificate = $db->fetch("
        SELECT c.*, CONCAT(u.first_name, ' ', u.last_name) as full_name, u.email, co.title as course_title
        FROM certificates c
        JOIN users u ON c.user_id = u.id
        JOIN courses co ON c.course_id = co.id
        WHERE c.id = ? AND c.user_id = ?
    ", [$certificate_id, $_SESSION['user_id']]);
}

if (!$certificate) {
    redirect('/staff/certificates.php');
}

// Generate PDF certificate
$generator = new CertificateGenerator();
$pdf_file = $generator->generateCertificate($certificate_id);

// Simple HTML version for download
header('Content-Type: text/html');
header('Content-Disposition: attachment; filename="certificate_' . $certificate['certificate_number'] . '.html"');

echo $generator->getCertificateHTML($certificate);
exit;
?>