<?php
require_once __DIR__ . '/config.php';

// Redirect function
function redirect($path) {
    // Handle absolute URLs
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        header('Location: ' . $path);
        exit();
    }

    // If path starts with '/', it's an absolute path from webroot.
    if (strpos($path, '/') === 0) {
        // If the path already contains BASE_URL at its start (e.g. '/ugf/...'),
        // send it as protocol+host + path to avoid duplicating BASE_URL.
        if (strpos($path, BASE_URL) === 0) {
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            header('Location: ' . $protocol . $host . $path);
        } else {
            // Path like '/staff/page.php' -> prepend SITE_URL
            header('Location: ' . SITE_URL . ltrim($path, '/'));
        }
    } else {
        // Relative path -> append to SITE_URL
        header('Location: ' . SITE_URL . $path);
    }
    exit();
}

// Escape/Sanitize function
function escape($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Sanitize input function
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Alert functions
function setAlert($message, $type = 'success') {
    $_SESSION['alert'] = ['message' => $message, 'type' => $type];
}

function getAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        unset($_SESSION['alert']);
        return $alert;
    }
    return null;
}

// Email validation helper
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// User role check
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function hasRole($roles) {
    if (!isLoggedIn()) return false;
    $roles = is_array($roles) ? $roles : [$roles];
    return in_array($_SESSION['user_role'], $roles);
}

// Notification functions
// Note: The notifications.type column is an enum with values:
// course_enrollment, course_completion, new_message, forum_reply,
// assessment_due, assessment_graded, announcement, certificate_issued
function addNotification($user_id, $title, $message, $type = 'announcement', $link = null) {
    try {
        $db = Database::getInstance();
        // Map generic types to valid enum values
        $validTypes = [
            'course_enrollment', 'course_completion', 'new_message',
            'forum_reply', 'assessment_due', 'assessment_graded',
            'announcement', 'certificate_issued'
        ];
        if (!in_array($type, $validTypes)) {
            $type = 'announcement';
        }
        $data = [
            'user_id' => $user_id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link,
            'created_at' => date('Y-m-d H:i:s')
        ];
        return $db->insert('notifications', $data);
    } catch (Exception $e) {
        return false;
    }
}

function getUnreadNotifications($user_id) {
    $db = Database::getInstance();
    return $db->fetchAll(
        "SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC LIMIT 10",
        [$user_id]
    );
}

// Progress functions
// Uses enrollments table (user_id, course_id, status, progress_percent, enrolled_at, completed_at)
// and module_progress table (enrollment_id, module_id, is_completed, completed_at, time_spent_minutes)
function getUserCourseProgress($user_id, $course_id) {
    $db = Database::getInstance();
    return $db->fetch(
        "SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?",
        [$user_id, $course_id]
    );
}

function updateCourseProgress($user_id, $course_id) {
    $db = Database::getInstance();
    
    // Get the enrollment record
    $enrollment = $db->fetch(
        "SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?",
        [$user_id, $course_id]
    );
    
    if (!$enrollment) return 0;
    
    $enrollment_id = $enrollment['id'];
    
    // Count total modules for the course
    $modules = $db->fetchAll("SELECT id FROM modules WHERE course_id = ?", [$course_id]);
    $total_modules = count($modules);
    
    if ($total_modules > 0) {
        // Count completed modules for this enrollment
        $completed = $db->fetchAll(
            "SELECT mp.* FROM module_progress mp 
             JOIN modules m ON mp.module_id = m.id 
             WHERE mp.enrollment_id = ? AND m.course_id = ? AND mp.is_completed = 1",
            [$enrollment_id, $course_id]
        );
        
        $completed_modules = count($completed);
        $progress = round(($completed_modules / $total_modules) * 100);
        $is_completed = ($progress >= 100) ? 1 : 0;
        
        $data = [
            'progress_percent' => $progress,
        ];
        
        if ($is_completed) {
            $data['status'] = 'completed';
            $data['completed_at'] = date('Y-m-d H:i:s');
        } else {
            $data['status'] = 'in_progress';
        }
        
        $db->update('enrollments', $data, 'id = ?', [$enrollment_id]);
        
        return $progress;
    }
    return 0;
}

// Get pending courses (courses the user is enrolled in but hasn't completed)
function getMandatoryPendingCourses($user_id) {
    $db = Database::getInstance();
    return $db->fetchAll("
        SELECT c.*, e.progress_percent, e.status as enrollment_status,
               e.completed_at
        FROM courses c
        INNER JOIN enrollments e ON c.id = e.course_id AND e.user_id = ?
        WHERE c.status = 'published'
        AND (e.status != 'completed' OR e.status IS NULL)
        ORDER BY e.enrolled_at DESC
    ", [$user_id]);
}

// Activity logging
function logActivity($user_id, $action, $description = null) {
    try {
        $db = Database::getInstance();
        $data = [
            'user_id' => $user_id,
            'action' => $action,
            'details' => $description,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'created_at' => date('Y-m-d H:i:s')
        ];
        return $db->insert('activity_log', $data);
    } catch (Exception $e) {
        // Silently fail if activity_log table doesn't exist
        return false;
    }
}

// Role badge function
function getRoleBadge($role) {
    $badges = [
        'super_admin' => '<span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">Super Admin</span>',
        'training_manager' => '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Training Manager</span>',
        'staff' => '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Staff</span>',
        'volunteer' => '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Volunteer</span>',
        'student' => '<span class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800">Student</span>'
    ];
    return $badges[$role] ?? '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">' . $role . '</span>';
}

function getStatusBadge($status) {
    $badges = [
        'active' => '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>',
        'inactive' => '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Inactive</span>',
        'suspended' => '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Suspended</span>',
        'published' => '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Published</span>',
        'draft' => '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Draft</span>',
        'archived' => '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Archived</span>'
    ];
    return $badges[$status] ?? '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">' . $status . '</span>';
}

// File upload function
function uploadFile($file, $target_dir, $allowed_types = ['jpg', 'jpeg', 'png', 'pdf'], $max_size = 5242880) {
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_extension, $allowed_types)) {
        return ['error' => 'File type not allowed'];
    }
    
    if ($file['size'] > $max_size) {
        return ['error' => 'File too large'];
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'Upload failed'];
    }
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'filename' => $new_filename];
    }
    
    return ['error' => 'Failed to move file'];
}

// Time ago function
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    
    return date('M d, Y', $time);
}

// Generate certificate function
// Note: certificates table has columns: user_id, course_id, certificate_number, issue_date
// (no expiry_date column). Courses table has no has_certificate column, so we issue
// certificates for any completed course.
function generateCertificate($user_id, $course_id) {
    $db = Database::getInstance();
    
    // Check if certificate already exists
    $existing = $db->fetch(
        "SELECT id FROM certificates WHERE user_id = ? AND course_id = ?",
        [$user_id, $course_id]
    );
    
    if ($existing) return false;
    
    $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$user_id]);
    $course = $db->fetch("SELECT * FROM courses WHERE id = ?", [$course_id]);
    
    if ($user && $course) {
        $cert_number = 'UGF-' . strtoupper(uniqid()) . '-' . date('Ymd');
        
        $data = [
            'user_id' => $user_id,
            'course_id' => $course_id,
            'certificate_number' => $cert_number,
            'issue_date' => date('Y-m-d H:i:s')
        ];
        
        $cert_id = $db->insert('certificates', $data);
        
        // Add notification
        addNotification(
            $user_id,
            'Certificate Awarded! 🎉',
            "Congratulations! You've earned a certificate for completing '{$course['title']}'.",
            'certificate_issued',
            BASE_URL . 'staff/certificates.php'
        );
        
        return $cert_id;
    }
    return false;
}

// CSRF Token functions
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>