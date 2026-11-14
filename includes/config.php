<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'ngo_elearning');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// URL Configuration
$doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
$config_dir = str_replace('\\', '/', __DIR__);
$project_dir = dirname($config_dir);

$relative = '';
if ($doc_root && strpos($project_dir, $doc_root) === 0) {
    $relative = substr($project_dir, strlen($doc_root));
}

$relative = trim($relative, '/');
define('BASE_URL', $relative ? '/' . $relative . '/' : '/');

// Site URL
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('SITE_URL', $protocol . $host . BASE_URL);

// Application
define('SITE_NAME', 'UNITED GIRLS FOUNDATION eLearning');
define('SITE_TIMEZONE', 'Africa/Kampala');

// Assets
define('ASSETS_URL', rtrim(BASE_URL, '/') . '/assets');
define('ASSETS_PATH', $project_dir . '/assets/');
define('UPLOADS_PATH', $project_dir . '/assets/uploads/');

// Security
define('PASSWORD_MIN_LENGTH', 8);
define('COURSE_UPLOADS', UPLOADS_PATH . 'courses/');
define('CERTIFICATE_UPLOADS', UPLOADS_PATH . 'certificates/');

// Timezone
date_default_timezone_set(SITE_TIMEZONE);

// Error Reporting - Production mode (suppress warnings/notices, log to file)
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', $project_dir . '/error.log');

// Session
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.cookie_samesite', 'Strict');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Directories
$directories = [UPLOADS_PATH, UPLOADS_PATH . 'courses/', UPLOADS_PATH . 'materials/', UPLOADS_PATH . 'certificates/', UPLOADS_PATH . 'profiles/'];
foreach ($directories as $dir) {
    if (!file_exists($dir)) {
        @mkdir($dir, 0777, true);
    }
}