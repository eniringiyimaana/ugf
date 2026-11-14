<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

if (!$auth->isLoggedIn()) {
    redirect(BASE_URL . 'auth/login.php');
}

$role = $_SESSION['user_role'] ?? '';
if ($role === 'super_admin') {
    redirect(BASE_URL . 'admin/settings.php');
} else {
    redirect(BASE_URL . 'profile.php');
}
?>